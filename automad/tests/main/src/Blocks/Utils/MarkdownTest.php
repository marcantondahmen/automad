<?php

namespace Automad\Blocks\Utils;

use Automad\Core\Router;
use Automad\Routes;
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
			array('<mark class="x">Marked</mark> <u>under</u> <code>code</code>', 'Marked under code'),
			array('Fish &amp; Chips', 'Fish & Chips'),
			array('<a href="/blog" target="_blank">Blog</a>', '[Blog](http://localhost/index.php/blog?format=md)'),
			array('<a href="https://external.com/page">External</a>', '[External](https://external.com/page)'),
			array('<a href="file.pdf"><b>File</b></a>', '[**File**](http://localhost/automad/tests/main/data/page-slug/file.pdf)')
		);
	}

	public static function dataForTestUrlIsSame() {
		return array(
			array('', ''),
			array('#anchor', '#anchor'),
			array('mailto:test@test.com', 'mailto:test@test.com'),
			array('tel:+123', 'tel:+123'),
			array('//cdn.com/image.jpg', '//cdn.com/image.jpg'),
			array('https://external.com/page', 'https://external.com/page'),
			array('/', 'http://localhost/?format=md'),
			array('/blog', 'http://localhost/index.php/blog?format=md'),
			array('/blog?page=2', 'http://localhost/index.php/blog?page=2&format=md'),
			array('/blog#section', 'http://localhost/index.php/blog?format=md#section'),
			array('subpage', 'http://localhost/index.php/page/subpage?format=md'),
			array('image.jpg', 'http://localhost/automad/tests/main/data/page-slug/image.jpg'),
			array('/shared/my image.jpg', 'http://localhost/shared/my%20image.jpg'),
			array('/dashboard', 'http://localhost/index.php/dashboard'),
			array('/dashboard/home?x=1#top', 'http://localhost/index.php/dashboard/home?x=1#top'),
			array('/mcp', 'http://localhost/index.php/mcp'),
			array('/dashboard-page', 'http://localhost/index.php/dashboard-page?format=md')
		);
	}

	#[DataProvider('dataForTestInlineIsSame')]
	public function testInlineIsSame(string $html, string $expected) {
		$Mock = new Mock();
		$Automad = $Mock->createAutomad();

		/** @disregard */
		$this->assertSame($expected, Markdown::inline($html, $Automad->Context->get()));
	}

	#[DataProvider('dataForTestUrlIsSame')]
	public function testUrlIsSame(string $url, string $expected) {
		Routes::init(new Router());

		$Mock = new Mock();
		$Automad = $Mock->createAutomad();

		/** @disregard */
		$this->assertSame($expected, Markdown::url($url, $Automad->Context->get()));
	}
}
