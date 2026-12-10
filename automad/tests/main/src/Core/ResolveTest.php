<?php

namespace Automad\Core;

use Automad\Routes;
use Automad\Test\Mock;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ResolveTest extends TestCase {
	public static function dataForTestMarkdownUrlIsSame() {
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

	#[DataProvider('dataForTestMarkdownUrlIsSame')]
	public function testMarkdownUrlIsSame(string $url, string $expected) {
		Routes::init(new Router());

		$Mock = new Mock();
		$Automad = $Mock->createAutomad();

		/** @disregard */
		$this->assertSame($expected, Resolve::markdownUrl($url, $Automad->Context->get()));
	}
}
