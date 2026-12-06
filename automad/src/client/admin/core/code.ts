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
 * Copyright (c) 2023-2026 by Marc Anton Dahmen
 * https://marcdahmen.de
 *
 * See LICENSE.md for license information.
 */

import { create, CSS, listen } from '@/admin/core';
import type { Listener } from '@/admin/types';
import { Prism, type CodeLanguage } from '@/prism/prism';

interface CodeEditorOptions {
	parent: HTMLElement;
	value: string;
	language: CodeLanguage;
	onChange?: (value: string) => void;
	placeholder?: string;
	readonly?: boolean;
	label?: string;
}

/**
 * The string that is inserted when pressing Tab.
 * Note that the build minifies whitespace in string literals, so the
 * spaces can't be written as a literal.
 */
const indentUnit = ' '.repeat(2);

/**
 * Opening characters and their closing counterparts.
 */
const pairs: Record<string, string> = {
	'(': ')',
	'[': ']',
	'{': '}',
	'"': '"',
	"'": "'",
};

/**
 * Quotes only auto-close when their neighbours are not word characters.
 */
const quotes = ['"', "'"];

/**
 * A minimal code editor that overlays a native textarea on top of
 * a pre element that is highlighted with the shared Prism instance.
 *
 * The textarea is the actual form control. It is transparent and only its caret
 * and selection are visible. Both layers share the same font metrics and the
 * highlighted pre sizes a scrolling wrapper that the textarea fills.
 */
export class CodeEditor {
	/**
	 * The actual textarea control.
	 */
	readonly textarea: HTMLTextAreaElement;

	/**
	 * The editor root element.
	 */
	private root: HTMLElement;

	/**
	 * The code element that contains the highlighted code.
	 */
	private code: HTMLElement;

	/**
	 * The editor language.
	 */
	private language: CodeLanguage;

	/**
	 * The Prism grammar or undefined for plain text.
	 */
	private grammar: Prism.Grammar | undefined;

	/**
	 * The change callback.
	 */
	private onChange: (value: string) => void;

	/**
	 * The pending animation frame id.
	 */
	private frame = 0;

	/**
	 * True during IME composition.
	 */
	private isComposing = false;

	/**
	 * True while a programmatic edit is applied.
	 */
	private isEditing = false;

	/**
	 * The editor listeners.
	 */
	private listeners: Listener[] = [];

	/**
	 * Get the current value.
	 */
	get value(): string {
		return this.textarea.value;
	}

	/**
	 * Set a new value and highlight it immediately.
	 */
	set value(value: string) {
		this.textarea.value = value;
		this.render();
		this.highlight();
	}

	/**
	 * The constructor.
	 *
	 * @param options
	 * @param options.parent
	 * @param options.value
	 * @param options.language
	 * @param [options.onChange]
	 * @param [options.placeholder]
	 * @param [options.readonly]
	 * @param [options.label]
	 */
	constructor({
		parent,
		value,
		language,
		onChange = () => {},
		placeholder,
		readonly = false,
		label,
	}: CodeEditorOptions) {
		this.language = language;
		this.grammar = Prism.languages[language];
		this.onChange = onChange;

		this.root = create('div', [CSS.codeEditor], {}, parent);

		const stack = create('div', [CSS.codeEditorStack], {}, this.root);
		const pre = create(
			'pre',
			[CSS.codeEditorHighlight, `language-${language}`],
			{ 'aria-hidden': 'true' },
			stack
		);

		this.code = create('code', [`language-${language}`], {}, pre);
		this.textarea = create(
			'textarea',
			[CSS.codeEditorInput],
			{
				spellcheck: 'false',
				autocomplete: 'off',
				autocorrect: 'off',
				autocapitalize: 'off',
				placeholder: placeholder || undefined,
				readonly: readonly ? '' : undefined,
				'aria-label': label || undefined,
			},
			stack
		);

		this.value = value;

		this.listeners.push(
			listen(this.textarea, 'input', this.onInput.bind(this)),
			listen(this.textarea, 'beforeinput', this.onBeforeInput.bind(this)),
			listen(this.textarea, 'keydown', this.onKeyDown.bind(this)),
			listen(this.textarea, 'compositionstart', () => {
				this.isComposing = true;
			}),
			listen(this.textarea, 'compositionend', () => {
				this.isComposing = false;
				this.scheduleHighlight();
			})
		);
	}

	/**
	 * Remove all listeners, cancel a pending frame and remove the editor from the DOM.
	 */
	destroy(): void {
		cancelAnimationFrame(this.frame);

		this.listeners.forEach((listener) => {
			listener.remove();
		});

		this.listeners = [];
		this.root.remove();
	}

	/**
	 * Update the plain text layer immediately and schedule highlighting.
	 */
	private onInput(): void {
		this.render();

		if (!this.isComposing) {
			this.scheduleHighlight();
		}

		this.onChange(this.textarea.value);
	}

	/**
	 * Render the plain text layer. The trailing newline makes a last empty line visible.
	 */
	private render(): void {
		this.code.textContent = `${this.textarea.value}\n`;
	}

	/**
	 * Highlight once per animation frame in order to coalesce input bursts.
	 */
	private scheduleHighlight(): void {
		if (this.frame) {
			return;
		}

		this.frame = requestAnimationFrame(() => {
			this.frame = 0;
			this.highlight();
		});
	}

	/**
	 * Highlight the current value.
	 */
	private highlight(): void {
		if (!this.grammar || this.isComposing) {
			return;
		}

		this.code.innerHTML = `${Prism.highlight(
			this.textarea.value,
			this.grammar,
			this.language
		)}\n`;
	}

	/**
	 * Handle auto-closing, newline indentation and deleting empty pairs.
	 * The beforeinput event also works with mobile software keyboards.
	 *
	 * @param event
	 */
	private onBeforeInput(event: InputEvent): void {
		if (
			this.isEditing ||
			this.isComposing ||
			event.isComposing ||
			this.textarea.readOnly
		) {
			return;
		}

		const {
			selectionStart: start,
			selectionEnd: end,
			value,
		} = this.textarea;
		const before = value[start - 1] ?? '';
		const after = value[end] ?? '';

		switch (event.inputType) {
			case 'insertText':
				this.insertCharacter(event, start, end, before, after);
				break;
			case 'insertLineBreak':
			case 'insertParagraph':
				event.preventDefault();
				this.insertNewLine(start, end, before, after);
				break;
			case 'deleteContentBackward':
				if (start === end && pairs[before] && pairs[before] === after) {
					event.preventDefault();
					this.edit(start - 1, start + 1, '', start - 1);
				}
				break;
		}
	}

	/**
	 * Wrap selections, type over closing characters and auto-close pairs.
	 *
	 * @param event
	 * @param start
	 * @param end
	 * @param before
	 * @param after
	 */
	private insertCharacter(
		event: InputEvent,
		start: number,
		end: number,
		before: string,
		after: string
	): void {
		const char = event.data;
		const close = pairs[char];

		if (start !== end) {
			if (close) {
				event.preventDefault();

				const selected = this.textarea.value.substring(start, end);

				this.edit(
					start,
					end,
					`${char}${selected}${close}`,
					start + 1,
					end + 1
				);
			}

			return;
		}

		if (char === after && Object.values(pairs).includes(char)) {
			event.preventDefault();
			this.textarea.setSelectionRange(start + 1, start + 1);

			return;
		}

		if (!close) {
			return;
		}

		if (quotes.includes(char) && (/\w/.test(before) || /\w/.test(after))) {
			return;
		}

		event.preventDefault();
		this.edit(start, end, `${char}${close}`, start + 1);
	}

	/**
	 * Insert a new line that keeps the indentation of the current line.
	 * Between brackets an indented middle line is created.
	 *
	 * @param start
	 * @param end
	 * @param before
	 * @param after
	 */
	private insertNewLine(
		start: number,
		end: number,
		before: string,
		after: string
	): void {
		const value = this.textarea.value;
		const lineStart = value.lastIndexOf('\n', start - 1) + 1;
		const indent = value.substring(lineStart, start).match(/^[ \t]*/)[0];

		if (
			start === end &&
			!quotes.includes(before) &&
			pairs[before] === after
		) {
			const middle = `\n${indent}${indentUnit}`;

			this.edit(
				start,
				end,
				`${middle}\n${indent}`,
				start + middle.length
			);

			return;
		}

		const text = `\n${indent}`;

		this.edit(start, end, text, start + text.length);
	}

	/**
	 * Indent with Tab and unindent with Shift+Tab. There is no beforeinput event for Tab.
	 *
	 * @param event
	 */
	private onKeyDown(event: KeyboardEvent): void {
		if (
			event.key !== 'Tab' ||
			event.ctrlKey ||
			event.metaKey ||
			event.altKey ||
			event.isComposing ||
			this.textarea.readOnly
		) {
			return;
		}

		event.preventDefault();

		const {
			selectionStart: start,
			selectionEnd: end,
			value,
		} = this.textarea;

		if (start === end && !event.shiftKey) {
			this.edit(start, end, indentUnit, start + indentUnit.length);

			return;
		}

		// A selection that ends at the beginning of a line doesn't include that line.
		const lastLineEnd =
			end > start && value[end - 1] === '\n' ? end - 1 : end;
		const lineStart = value.lastIndexOf('\n', start - 1) + 1;
		const nextBreak = value.indexOf('\n', lastLineEnd);
		const lineEnd = nextBreak === -1 ? value.length : nextBreak;
		const lines = value.substring(lineStart, lineEnd).split('\n');

		const updated = lines
			.map((line) => {
				if (event.shiftKey) {
					return line.replace(/^(\t| {1,2})/, '');
				}

				return line ? `${indentUnit}${line}` : line;
			})
			.join('\n');

		if (updated === lines.join('\n')) {
			return;
		}

		if (start === end) {
			const removed = lines[0].length - updated.length;

			this.edit(
				lineStart,
				lineEnd,
				updated,
				Math.max(lineStart, start - removed)
			);

			return;
		}

		this.edit(
			lineStart,
			lineEnd,
			updated,
			lineStart,
			lineStart + updated.length
		);
	}

	/**
	 * Replace a range of text using execCommand in order to keep the native undo stack.
	 *
	 * @param start
	 * @param end
	 * @param text
	 * @param selectionStart
	 * @param [selectionEnd]
	 */
	private edit(
		start: number,
		end: number,
		text: string,
		selectionStart: number,
		selectionEnd: number = selectionStart
	): void {
		this.textarea.setSelectionRange(start, end);
		this.isEditing = true;

		const success = document.execCommand(
			text ? 'insertText' : 'delete',
			false,
			text
		);

		this.isEditing = false;

		if (!success) {
			this.textarea.setRangeText(text, start, end);
			this.textarea.dispatchEvent(new Event('input', { bubbles: true }));
		}

		this.textarea.setSelectionRange(selectionStart, selectionEnd);
	}
}
