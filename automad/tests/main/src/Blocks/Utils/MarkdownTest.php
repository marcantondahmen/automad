<?php

namespace Automad\Blocks\Utils;

use Automad\Test\Mock;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MarkdownTest extends TestCase {
	public static function dataForTestInlineIsSame() {
		return array(
			array('Plain text', 'Plain text'),
			array('<b>Bold</b> and <strong>strong</strong>', '**Bold** and **strong**'),
			array('<i>Italic</i> and <em>emphasis</em>', '_Italic_ and _emphasis_'),
			array('Line<br>break', "Line\nbreak"),
			array('<mark class="x">Marked</mark> <u>under</u> <code>code</code>', 'Marked under `code`'),
			array('The <code class="x">&lt;head&gt;</code> section', 'The `<head>` section'),
			array('Fish &amp; Chips', 'Fish & Chips'),
			array('<a href="/blog" target="_blank">Blog</a>', '[Blog](http://localhost/index.php/blog?format=md)'),
			array('<a href="https://external.com/page">External</a>', '[External](https://external.com/page)'),
			array('<a href="file.pdf"><b>File</b></a>', '[**File**](http://localhost/automad/tests/main/data/page-slug/file.pdf)')
		);
	}

	#[DataProvider('dataForTestInlineIsSame')]
	public function testInlineIsSame(string $html, string $expected) {
		$Mock = new Mock();
		$Automad = $Mock->createAutomad();

		/** @disregard */
		$this->assertSame($expected, Markdown::inline($html, $Automad->Context->get()));
	}
}
