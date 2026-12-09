import { getCaret, setCaret } from '@/admin/core';

const markup = `
	<div>
		<p contenteditable="true">Hello <b>bold <i>world</i></b> and <a href="#">link</a>!</p>
	</div>
	<div>
		<textarea>line 1\nline 2</textarea>
	</div>
`;

/**
 * Render the test markup into a new root element.
 *
 * @return the root element
 */
const render = () => {
	document.body.innerHTML = '';

	const root = document.createElement('div');

	root.innerHTML = markup;
	document.body.appendChild(root);

	return root;
};

beforeAll(() => {
	Element.prototype.scrollIntoView = () => {};
});

test('textarea selection', () => {
	let root = render();
	const textarea = root.querySelector('textarea');

	textarea.focus();
	textarea.setSelectionRange(2, 9);

	const caret = getCaret(root);

	expect(caret).toEqual({ path: [1, 0], start: 2, end: 9 });

	root = render();
	setCaret(root, caret);

	const restored = root.querySelector('textarea');

	expect(document.activeElement).toBe(restored);
	expect(restored.selectionStart).toBe(2);
	expect(restored.selectionEnd).toBe(9);
});

test('contenteditable caret and selection', () => {
	let root = render();
	const italic = root.querySelector('i').firstChild;
	const link = root.querySelector('a').firstChild;
	const range = document.createRange();

	range.setStart(italic, 2);
	range.setEnd(link, 3);
	window.getSelection().removeAllRanges();
	window.getSelection().addRange(range);

	const caret = getCaret(root);

	expect(caret).toEqual({ path: [0, 0], start: 13, end: 24 });

	root = render();
	setCaret(root, caret);

	const restored = window.getSelection().getRangeAt(0);

	expect(restored.toString()).toBe('rld and lin');
	expect(getCaret(root)).toEqual(caret);
});

test('caret outside of root', () => {
	const root = render();
	const outside = document.createElement('textarea');

	document.body.appendChild(outside);
	outside.focus();

	expect(getCaret(root)).toBeNull();
});

test('path that does not resolve', () => {
	const root = render();
	const active = document.activeElement;

	expect(() => {
		setCaret(root, { path: [5, 2, 1], start: 0, end: 0 });
		setCaret(root, { path: [0], start: 0, end: 0 });
	}).not.toThrow();

	expect(document.activeElement).toBe(active);
});
