/*
 *                    ....
 *                  .:   '':.
 *                  ::::     ':..
 *                  ::.         ''..
 *       .:'.. ..':.:::'    . :.   '':.
 *      :.   ''     ''     '. ::::.. ..:
 *      ::::.        ..':.. .''':::::  .
 *      :::::::..    '..::::  :. ::::  :
 *      ::'':::::::.    ':::.'':.::::  :
 *      :..   ''::::::....':     ''::  :
 *      :::::.    ':::::   :     .. '' .
 *   .''::::::::... ':::.''   ..''  :.''''.
 *   :..:::'':::::  :::::...:''        :..:
 *   ::::::. '::::  ::::::::  ..::        .
 *   ::::::::.::::  ::::::::  :'':.::   .''
 *   ::: '::::::::.' '':::::  :.' '':  :
 *   :::   :::::::::..' ::::  ::...'   .
 *   :::  .::::::::::   ::::  ::::  .:'
 *    '::'  '':::::::   ::::  : ::  :
 *              '::::   ::::  :''  .:
 *               ::::   ::::    ..''
 *               :::: ..:::: .:''
 *                 ''''  '''''
 *
 *
 * AUTOMAD
 *
 * Copyright (c) 2026 by Marc Anton Dahmen
 * https://marcdahmen.de
 *
 * See LICENSE.md for license information.
 */

/**
 * A caret or selection that can be restored after the DOM has been rendered again.
 * The path contains the child indices from the root to the focused element
 * and start and end are text offsets inside that element.
 */
export interface Caret {
	path: number[];
	start: number;
	end: number;
}

/**
 * Get the path of child indices from the root to an element.
 *
 * @param root
 * @param element
 * @return the path
 */
const getPath = (root: Element, element: Element): number[] => {
	const path: number[] = [];

	while (element !== root) {
		const parent = element.parentElement;

		path.unshift(Array.from(parent.children).indexOf(element));
		element = parent;
	}

	return path;
};

/**
 * Get the text offset of a DOM position inside an element.
 *
 * @param element
 * @param node
 * @param offset
 * @return the text offset
 */
const getTextOffset = (
	element: Element,
	node: Node,
	offset: number
): number => {
	if (!element.contains(node)) {
		return element.textContent.length;
	}

	const range = document.createRange();

	range.selectNodeContents(element);
	range.setEnd(node, offset);

	return range.toString().length;
};

/**
 * Find the DOM position of a text offset inside an element.
 *
 * @param element
 * @param offset
 * @return the node and the offset inside that node
 */
const getPosition = (element: Element, offset: number): [Node, number] => {
	const walker = document.createTreeWalker(element, NodeFilter.SHOW_TEXT);
	let node: Node;

	while ((node = walker.nextNode())) {
		const length = node.textContent.length;

		if (offset <= length) {
			return [node, offset];
		}

		offset -= length;
	}

	return [element, element.childNodes.length];
};

/**
 * Test whether an element is a text input or textarea that has a selection.
 *
 * @param element
 * @return true for text inputs and textareas
 */
const isTextControl = (
	element: Element
): element is HTMLInputElement | HTMLTextAreaElement => {
	return (
		(element instanceof HTMLInputElement ||
			element instanceof HTMLTextAreaElement) &&
		element.selectionStart !== null
	);
};

/**
 * Get the caret inside a root element.
 *
 * @param root
 * @return the caret or null in case the caret is not inside the root element
 */
export const getCaret = (root: HTMLElement): Caret | null => {
	const active = document.activeElement;

	if (isTextControl(active)) {
		if (!root.contains(active)) {
			return null;
		}

		return {
			path: getPath(root, active),
			start: active.selectionStart,
			end: active.selectionEnd,
		};
	}

	const selection = window.getSelection();

	if (!selection?.rangeCount) {
		return null;
	}

	const range = selection.getRangeAt(0);
	const node = range.startContainer;
	const element = (
		node instanceof Element ? node : node.parentElement
	)?.closest('[contenteditable="true"]');

	if (!element || !root.contains(element)) {
		return null;
	}

	return {
		path: getPath(root, element),
		start: getTextOffset(element, range.startContainer, range.startOffset),
		end: getTextOffset(element, range.endContainer, range.endOffset),
	};
};

/**
 * Restore a caret inside a root element. Nothing happens in case the path
 * doesn't lead to a text input, textarea or contenteditable element anymore.
 *
 * @param root
 * @param caret
 */
export const setCaret = (root: HTMLElement, caret: Caret | null): void => {
	if (!caret) {
		return;
	}

	const element = caret.path.reduce<Element>(
		(parent, index) => parent?.children[index],
		root
	);

	if (!(element instanceof HTMLElement)) {
		return;
	}

	if (isTextControl(element)) {
		element.focus({ preventScroll: true });
		element.setSelectionRange(caret.start, caret.end);
	} else if (element.matches('[contenteditable="true"]')) {
		const range = document.createRange();
		const selection = window.getSelection();

		range.setStart(...getPosition(element, caret.start));
		range.setEnd(...getPosition(element, caret.end));

		element.focus({ preventScroll: true });
		selection.removeAllRanges();
		selection.addRange(range);
	} else {
		return;
	}

	element.scrollIntoView({ block: 'nearest' });
};
