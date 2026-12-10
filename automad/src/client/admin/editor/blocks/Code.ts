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

import {
	App,
	Attr,
	collectFieldData,
	create,
	createSelect,
	CSS,
	html,
	uniqueId,
} from '@/admin/core';
import { CodeEditor } from '@/admin/core/code';
import { CodeLanguage, supportedLanguages } from '@/prism/prism';
import { BaseBlock } from './BaseBlock';

interface CodeBlockData {
	code: string;
	language: CodeLanguage;
	lineNumbers: boolean;
}

export class CodeBlock extends BaseBlock<CodeBlockData> {
	/**
	 * The code editor.
	 */
	private editor: CodeEditor;

	/**
	 * Allow to press Enter inside the Quote
	 *
	 * @returns boolean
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
			title: App.text('code'),
			icon: '<i class="bi bi-code-slash"></i>',
		};
	}

	/**
	 * Prepare the data that is passed to the constructor.
	 *
	 * @param data
	 * @return the prepared data
	 */
	protected prepareData(data: CodeBlockData): CodeBlockData {
		return {
			code: data.code ?? '',
			language: data.language ?? 'none',
			lineNumbers: data.lineNumbers ?? false,
		};
	}

	/**
	 * Render the block.
	 *
	 * @return the rendered element
	 */
	render(): HTMLElement {
		this.wrapper.classList.add(CSS.flex, CSS.flexColumn, CSS.flexGap);

		if (!this.readOnly) {
			create(
				'span',
				[CSS.textMuted, CSS.userSelectNone],
				{},
				this.wrapper,
				html`
					<am-icon-text
						${Attr.icon}="code-slash"
						${Attr.text}="${CodeBlock.toolbox.title}"
					></am-icon-text>
				`
			);
		}

		const container = create(
			'div',
			[CSS.flex, CSS.flexColumn, CSS.flexGap],
			{},
			this.wrapper
		);

		if (!this.readOnly) {
			const settings = create(
				'div',
				[CSS.grid, CSS.gridAuto, CSS.flexGap],
				{},
				container
			);

			createSelect(
				supportedLanguages.map((lang) => ({
					value: lang,
				})),
				this.data.language,
				settings,
				'language'
			);

			const toggleId = uniqueId();

			create(
				'div',
				[CSS.toggle, CSS.toggleButton],
				{},
				settings,
				html`
					<input
						id="${toggleId}"
						type="checkbox"
						name="lineNumbers"
						value="1"
						${this.data.lineNumbers ? 'checked' : ''}
					/>
					<label for="${toggleId}">
						<i class="bi"></i>
						<span>${App.text('codeBlockLineNumbers')}</span>
					</label>
				`
			);

			this.listen(settings, 'change', () => {
				const { language, lineNumbers } = collectFieldData(settings);

				this.data.lineNumbers = lineNumbers;
				this.data.language =
					language as unknown as (typeof supportedLanguages)[number];

				this.initEditor(container);
			});
		}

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

		this.initEditor(container);

		return this.wrapper;
	}

	/**
	 * Create a fresh editor instance since the language is fixed per editor.
	 *
	 * @param container
	 */
	private initEditor(container: HTMLElement): void {
		this.editor?.destroy();

		this.editor = new CodeEditor({
			parent: container,
			value: this.data.code,
			language: this.data.language,
			onChange: (code) => {
				this.data.code = code;
			},
			readonly: this.readOnly,
			label: CodeBlock.toolbox.title,
		});
	}

	/**
	 * Save the block data.
	 *
	 * @return the saved data
	 */
	getData(): CodeBlockData {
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
