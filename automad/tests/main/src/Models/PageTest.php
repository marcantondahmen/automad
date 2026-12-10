<?php

namespace Automad\Models;

use Automad\System\Fields;
use Automad\Test\Mock;
use PHPUnit\Framework\TestCase;

class PageTest extends TestCase {
	private string $revision = '0e24687af5246c807eddacd450da844febc029a5';

	public function testCheckoutAdminIsEqual() {
		$Mock = new Mock();
		$Automad = $Mock->createAutomad();
		$Page = $Automad->getPage('/history');

		/** @disregard */
		$this->assertEquals($Page->get(Fields::META_TITLE), 'History Changed');

		$_SESSION['username'] = 'test';
		$Page->checkout($this->revision);
		unset($_SESSION['username']);

		/** @disregard */
		$this->assertEquals($Page->get(Fields::META_TITLE), 'History Old Revision');
	}

	public function testCheckoutIsEqual() {
		$Mock = new Mock();
		$Automad = $Mock->createAutomad();
		$Page = $Automad->getPage('/history');

		/** @disregard */
		$this->assertEquals($Page->get(Fields::META_TITLE), 'History Changed');

		unset($_SESSION['username']);
		$Page->checkout($this->revision);

		/** @disregard */
		$this->assertEquals($Page->get(Fields::META_TITLE), 'History Changed');
	}

	public function testSharedBlocksDefaultIsEqual() {
		$Mock = new Mock();
		$Automad = $Mock->createAutomad();
		$Page = $Automad->Context->get();
		$default = $Page->get('+default', true);

		/** @disregard */
		$this->assertEquals($default['blocks'][0]['data']['text'], 'test');
	}

	public function testToMarkdown404IsSame() {
		$Mock = new Mock();
		$Automad = $Mock->createAutomad();
		$Page = new Page(
			array(
				Fields::TEMPLATE => Page::TEMPLATE_NAME_404,
				Fields::TITLE => '404'
			),
			$Automad->Shared
		);

		$mcp = 'http://localhost/index.php/mcp/server-card';
		$expected = <<< MD
			---
			title: "404"
			---

			---

			This page could not be found. Go to the [homepage](http://localhost/?format=md).

			---

			This site provides an MCP server for structured access to its content. Server card: [$mcp]($mcp)

			MD;

		/** @disregard */
		$this->assertSame($expected, $Page->toMarkdown($Automad));
	}

	public function testToMarkdownIsSame() {
		$Mock = new Mock();
		$Automad = $Mock->createAutomad();
		$Page = $Automad->Context->get();

		foreach (array_keys($Page->data) as $key) {
			if (str_starts_with($key, '+') || str_starts_with($key, 'text')) {
				unset($Page->data[$key]);
			}
		}

		$paragraph = fn (string $text): array => array('blocks' => array(array('id' => $text, 'type' => 'paragraph', 'data' => array('text' => $text), 'tunes' => array())));

		$Page->data[Fields::THEME] = 'markdown';
		$Page->data[Fields::TITLE] = 'Page Title';
		$Page->data[Fields::DATE] = '2026-01-01';
		$Page->data[Fields::META_DESCRIPTION] = 'Q&A: Test';
		$Page->data[Fields::TIME_LAST_MODIFIED] = '2026-01-02T10:00:00+00:00';
		$Automad->getPage('/page/subpage')->data[Fields::META_DESCRIPTION] = "First\nSecond";
		$Page->data['+aside'] = $paragraph('Aside');
		$Page->data['+main'] = $paragraph('Main');
		$Page->data['+empty'] = array('blocks' => array());
		$Page->data['textTeaser'] = 'Teaser *md*';

		$mcp = 'http://localhost/index.php/mcp/server-card';
		$expected = <<< MD
			---
			title: "Page Title"
			url: "http://localhost/index.php/page"
			description: "Q&A: Test"
			date: "2026-01-01"
			lastModified: "2026-01-02T10:00:00+00:00"
			tags: ["test"]
			---

			Main

			Teaser *md*

			Aside

			---

			## Parent pages:

			- [Home](http://localhost/?format=md)

			---

			## Related pages:

			- [Home](http://localhost/?format=md)
			- [Subpage](http://localhost/index.php/page/subpage?format=md): First Second

			---

			## More:

			- [Subpage](http://localhost/index.php/page/subpage?format=md): First Second

			---

			This site provides an MCP server for structured access to its content. Server card: [$mcp]($mcp)

			MD;

		/** @disregard */
		$this->assertSame($expected, $Page->toMarkdown($Automad));
	}
}
