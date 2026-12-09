import { CodeEditor } from '@/admin/core/code';

/**
 * Create an editor from a value where "|" marks the caret
 * and two "|" mark a selection.
 *
 * @param marked
 * @param onChange
 */
const setup = (
	marked: string,
	onChange: (value: string) => void = () => {}
) => {
	const parts = marked.split('|');
	const start = parts[0].length;
	const end = parts.length === 3 ? start + parts[1].length : start;
	const editor = new CodeEditor({
		parent: document.body,
		value: parts.join(''),
		language: 'javascript',
		onChange,
	});

	editor.textarea.focus();
	editor.textarea.setSelectionRange(start, end);

	return editor;
};

/**
 * Get the editor value with "|" marking the caret or selection.
 *
 * @param editor
 */
const state = (editor: CodeEditor) => {
	const { value, selectionStart, selectionEnd } = editor.textarea;

	if (selectionStart === selectionEnd) {
		return `${value.substring(0, selectionStart)}|${value.substring(selectionStart)}`;
	}

	return `${value.substring(0, selectionStart)}|${value.substring(
		selectionStart,
		selectionEnd
	)}|${value.substring(selectionEnd)}`;
};

/**
 * Dispatch a beforeinput event and apply the default action
 * in case it is not prevented, like a browser would.
 *
 * @param editor
 * @param inputType
 * @param [data]
 */
const input = (editor: CodeEditor, inputType: string, data: string = null) => {
	const { textarea } = editor;
	const event = new InputEvent('beforeinput', {
		inputType,
		data,
		bubbles: true,
		cancelable: true,
	});

	if (!textarea.dispatchEvent(event)) {
		return;
	}

	const { selectionStart: start, selectionEnd: end } = textarea;

	if (inputType === 'deleteContentBackward') {
		textarea.setRangeText('', start === end ? start - 1 : start, end, 'end');
	} else {
		textarea.setRangeText(data, start, end, 'end');
	}

	textarea.dispatchEvent(new Event('input', { bubbles: true }));
};

/**
 * Dispatch a Tab keydown event.
 *
 * @param editor
 * @param [shiftKey]
 */
const tab = (editor: CodeEditor, shiftKey = false) => {
	editor.textarea.dispatchEvent(
		new KeyboardEvent('keydown', {
			key: 'Tab',
			shiftKey,
			bubbles: true,
			cancelable: true,
		})
	);
};

afterEach(() => {
	document.body.innerHTML = '';
});

test('auto-close brackets and quotes', () => {
	const editor = setup('a = |');

	input(editor, 'insertText', '(');
	expect(state(editor)).toBe('a = (|)');

	input(editor, 'insertText', '"');
	expect(state(editor)).toBe('a = ("|")');
});

test('no auto-close for quotes next to word characters', () => {
	const editor = setup('don|');

	input(editor, 'insertText', "'");
	expect(state(editor)).toBe("don'|");
});

test('type over closing characters', () => {
	const editor = setup('(a|)');

	input(editor, 'insertText', ')');
	expect(state(editor)).toBe('(a)|');
});

test('wrap selection', () => {
	const editor = setup('a |b| c');

	input(editor, 'insertText', '(');
	expect(state(editor)).toBe('a (|b|) c');
});

test('delete empty pair', () => {
	const editor = setup('a(|)');

	input(editor, 'deleteContentBackward');
	expect(state(editor)).toBe('a|');
});

test('enter keeps indentation', () => {
	const editor = setup('  a|');

	input(editor, 'insertLineBreak');
	expect(state(editor)).toBe('  a\n  |');
});

test('enter between brackets', () => {
	const editor = setup('  a {|}');

	input(editor, 'insertLineBreak');
	expect(state(editor)).toBe('  a {\n    |\n  }');
});

test('tab inserts two spaces', () => {
	const editor = setup('a|');

	tab(editor);
	expect(state(editor)).toBe('a  |');
});

test('tab and shift+tab indent selected lines', () => {
	const editor = setup('|a\n\nb|');

	tab(editor);
	expect(state(editor)).toBe('|  a\n\n  b|');

	tab(editor, true);
	expect(state(editor)).toBe('|a\n\nb|');
});

test('shift+tab unindents the current line', () => {
	const editor = setup('    a|');

	tab(editor, true);
	expect(state(editor)).toBe('  a|');
});

test('onChange and highlighting', async () => {
	const changes: string[] = [];
	const editor = setup('const a = |', (value) => changes.push(value));

	input(editor, 'insertText', '[');

	expect(changes).toEqual(['const a = []']);

	await new Promise((resolve) => requestAnimationFrame(resolve));

	const code = document.querySelector('code');

	expect(code.textContent).toBe('const a = []\n');
	expect(code.querySelector('.token.keyword').textContent).toBe('const');
});
