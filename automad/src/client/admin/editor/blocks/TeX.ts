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
 * Copyright (c) 2025-2026 by Marc Anton Dahmen
 * https://marcdahmen.de
 *
 * See LICENSE.md for license information.
 */

import { create, CSS, debounce, html } from '@/admin/core';
import { CodeEditor } from '@/admin/core/code';
import { BaseBlock } from './BaseBlock';

interface TeXBlockData {
	code: string;
}

export class TeXBlock extends BaseBlock<TeXBlockData> {
	/**
	 * The code editor.
	 */
	private editor: CodeEditor;

	/**
	 * Allow to press Enter inside the Quote
	 *
	 * @return boolean
	 * @static
	 */
	static get enableLineBreaks() {
		return true;
	}

	/**
	 * Sanitizer rules
	 *
	 * @static
	 */
	static get sanitize() {
		return {
			code: true,
		};
	}

	/**
	 * Toolbox settings.
	 *
	 * @static
	 */
	static get toolbox() {
		return {
			title: html`
				Math / TeX
				<span class="${CSS.displayNone}">latex,katex</span>
			`,
			icon: '<small><strong>∑</strong></small>',
		};
	}

	/**
	 * Prepare the data that is passed to the constructor.
	 *
	 * @param data
	 * @return the prepared data
	 */
	protected prepareData(data: TeXBlockData): TeXBlockData {
		return { code: data.code ?? '' };
	}

	/**
	 * Render the block.
	 *
	 * @return the rendered element
	 */
	render(): HTMLElement {
		this.wrapper.classList.add(CSS.flex, CSS.flexColumn, CSS.flexGap);
		this.init();

		return this.wrapper;
	}

	/**
	 * The async init funtion.
	 */
	private async init(): Promise<void> {
		const { katex } = await import('@/vendor/katex');
		const placeholder = 'x = \\frac{-b \\pm \\sqrt{b^2 - 4ac}}{2a}';

		if (!this.readOnly) {
			create(
				'span',
				[CSS.textMuted, CSS.userSelectNone],
				{},
				this.wrapper,
				html`
					<span class="${CSS.iconText}">
						<strong>∑</strong>
						<span>${TeXBlock.toolbox.title}</span>
					</span>
				`
			);
		}

		let preview: HTMLDivElement;

		const container = create(
			'div',
			[
				CSS.flex,
				CSS.flexColumn,
				CSS.editorBlockTex,
				...(this.readOnly ? [CSS.editorBlockTexReadOnly] : []),
			],
			{},
			this.wrapper
		);

		const renderPreview = debounce(async (): Promise<void> => {
			preview = preview ?? create('figure', [], {}, container);

			container.classList.toggle(
				CSS.editorBlockTexPlaceholder,
				!this.data.code
			);

			katex.render(this.data.code || placeholder, preview, {
				throwOnError: false,
				output: 'html',
				displayMode: true,
				errorColor: 'var(--am-clr-text-danger)',
			});
		}, 500);

		if (!this.readOnly) {
			this.editor = new CodeEditor({
				parent: container,
				value: this.data.code,
				language: 'latex',
				onChange: (code) => {
					this.data.code = code;

					renderPreview();
				},
				placeholder,
				label: 'TeX',
			});

			this.listen(
				container,
				'keydown',
				(event: KeyboardEvent) => {
					// Let undo and redo reach Automad's undo handler.
					if (
						(event.metaKey || event.ctrlKey) &&
						/^[yz]$/i.test(event.key)
					) {
						return;
					}

					event.stopImmediatePropagation();
				},
				'textarea'
			);
		}

		renderPreview();
	}

	/**
	 * Save the block data.
	 *
	 * @return the saved data
	 */
	getData() {
		return this.data;
	}

	/**
	 * Destroy the editor and remove listeners.
	 */
	destroy(): void {
		this.editor?.destroy();
		super.destroy();
	}
}
