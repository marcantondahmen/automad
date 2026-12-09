<?php

namespace Automad\Core;

use Automad\Test\Mock;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class BlocksTest extends TestCase {
	public static function dataForTestToAgentIsSame() {
		return array(
			array(
				<<< JSON
				[
					{
						"id": "1",
						"type": "paragraph",
						"data": {
							"text": "Test paragraph text",
							"large": false
						},
						"tunes": []
					},
					{
						"id": "2",
						"type": "buttons",
						"data": {
							"gap": "1rem",
							"justify": "start",
							"primaryLink": "https://domain.com",
							"primaryOpenInNewTab": true,
							"primaryText": "First Button",
							"secondaryOpenInNewTab": true
						},
						"tunes": []
					}
				]
				JSON,
				<<< JSON
				[
					{
						"id": "1",
						"type": "paragraph",
						"data": {
							"text": "Test paragraph text"
						}
					},
					{
						"id": "2",
						"type": "buttons",
						"data": {
							"primaryLink": "https://domain.com",
							"primaryText": "First Button"
						}
					}
				]
				JSON,
			),
		);
	}

	public static function dataForTestToMarkdownIsSame() {
		return array(
			array(
				<<< JSON
				[
					{"id": "1", "type": "header", "data": {"level": 2, "text": "Title"}, "tunes": []},
					{"id": "2", "type": "tableOfContents", "data": {}, "tunes": []},
					{"id": "3", "type": "snippet", "data": {}, "tunes": []},
					{"id": "4", "type": "paragraph", "data": {"text": "Text"}, "tunes": []},
					{"id": "5", "type": "component", "data": {"id": "fV1gSH5wHXJcRjlPxyfxJskhzYCYvQdb"}, "tunes": []},
					{"id": "6", "type": "delimiter", "data": {}, "tunes": []},
					{"id": "7", "type": "pagelist", "data": {"type": "children"}, "tunes": []}
				]
				JSON,
				"## Title\n\nText\n\nComponent test\n\n---\n\n- [Subpage](http://localhost/index.php/page/subpage?format=md)"
			),
			array('[]', '')
		);
	}

	#[DataProvider('dataForTestToAgentIsSame')]
	public function testToAgentIsSame($blocksJson, $expectedToAgentJson) {
		$Mock = new Mock();
		$Automad = $Mock->createAutomad();

		/** @disregard */
		$this->assertSame(
			Blocks::toAgent(json_decode($blocksJson, true), $Automad->ComponentCollection),
			json_decode($expectedToAgentJson, true)
		);
	}

	#[DataProvider('dataForTestToMarkdownIsSame')]
	public function testToMarkdownIsSame($blocksJson, $expectedMarkdown) {
		$Mock = new Mock();
		$Automad = $Mock->createAutomad();

		/** @disregard */
		$this->assertSame($expectedMarkdown, Blocks::toMarkdown(json_decode($blocksJson, true), $Automad));
	}
}
