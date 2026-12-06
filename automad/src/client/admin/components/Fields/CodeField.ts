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
 * Copyright (c) 2024-2026 by Marc Anton Dahmen
 * https://marcdahmen.de
 *
 * See LICENSE.md for license information.
 */

import { EventName, FieldTag, type UndoValue } from '@/admin/core';
import { CodeEditor } from '@/admin/core/code';
import { BaseFieldComponent } from './BaseField';

/**
 * A code field with a label.
 *
 * @extends BaseFieldComponent
 */
class CodeFieldComponent extends BaseFieldComponent {
	/**
	 * The editor that provides the actual textarea input.
	 */
	private editor: CodeEditor;

	/**
	 * Get the language based on the field name.
	 *
	 * @param name
	 */
	private getLanguageFromName = (name: string) => {
		const sanitized = name.replace(/\W+/g, '');

		if (sanitized.match(/html/i)) {
			return 'html';
		}

		if (sanitized.match(/js/i)) {
			return 'javascript';
		}

		return 'css';
	};

	/**
	 * Destroy the editor when disconnecting.
	 */
	disconnectedCallback(): void {
		this.editor?.destroy();
		super.disconnectedCallback();
	}

	/**
	 * Render the field.
	 */
	protected createInput(): void {
		const { name, id, value, placeholder } = this._data;

		this.editor = new CodeEditor({
			parent: this,
			value: value as string,
			language: this.getLanguageFromName(name),
			placeholder: placeholder as string,
		});

		const { textarea } = this.editor;

		textarea.name = name;
		textarea.id = id;

		this.listen(textarea, EventName.changeByBinding, () => {
			this.editor.value = textarea.value;
		});
	}

	/**
	 * A function that can be used to mutate the field value.
	 *
	 * @param value
	 */
	mutate(value: UndoValue): void {
		this.editor.value = value;
	}
}

customElements.define(FieldTag.code, CodeFieldComponent);
