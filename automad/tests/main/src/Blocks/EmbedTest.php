<?php

namespace Automad\Blocks\Utils;

use Automad\Test\Block;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class EmbedTest extends TestCase {
	public static function dataForTestSearchAndReplaceIsSame() {
		return array(
			array(
				'caption test',
				'test caption',
				false,
				true,
				<<< JSON
				{
					"id": "1",
					"type": "embed",
					"data": {
						"service": "youtube",
						"source": "https://www.youtube.com/watch?v=jMyfnN_gu5w",
						"embed": "https://www.youtube.com/embed/jMyfnN_gu5w",
						"width": 16,
						"height": 9,
						"caption": "Video caption test"
					},
					"tunes": {
						"layout": {
							"stretched": false,
							"width": null
						}
					}
				}
				JSON,
				<<< JSON
				{
					"id": "1",
					"type": "embed",
					"data": {
						"service": "youtube",
						"source": "https://www.youtube.com/watch?v=jMyfnN_gu5w",
						"embed": "https://www.youtube.com/embed/jMyfnN_gu5w",
						"width": 16,
						"height": 9,
						"caption": "Video test caption"
					},
					"tunes": {
						"layout": {
							"stretched": false,
							"width": null
						}
					}
				}
				JSON,
				'Video caption test'
			),
			array(
				'caption test',
				'test caption',
				false,
				true,
				<<< JSON
				{
					"id": "2",
					"type": "embed",
					"data": {
						"source": "https://www.youtube.com/watch?v=jMyfnN_gu5w",
						"caption": "Video caption test"
					},
					"tunes": {
						"layout": {
							"stretched": false,
							"width": null
						}
					}
				}
				JSON,
				<<< JSON
				{
					"id": "2",
					"type": "embed",
					"data": {
						"source": "https://www.youtube.com/watch?v=jMyfnN_gu5w",
						"caption": "Video test caption"
					},
					"tunes": {
						"layout": {
							"stretched": false,
							"width": null
						}
					}
				}
				JSON,
				'Video caption test'
			)
		);
	}

	public static function dataForTestToAgentIsSame() {
		return array(
			array(
				<<< JSON
				{
					"id": "1",
					"type": "embed",
					"data": {
						"source": "https://www.youtube.com/watch?v=abcdef",
						"caption": "Some caption text"
					},
					"tunes": {
						"layout": {
							"stretched": true
						}
					}
				}
				JSON,
				<<< JSON
				{
					"id": "1",
					"type": "embed",
					"stretched": true,
					"data": {
						"source": "https://www.youtube.com/watch?v=abcdef",
						"caption": "Some caption text"
					}
				}
				JSON
			)
		);
	}

	public static function dataForTestToMarkdownIsSame() {
		return array(
			array(
				'{"id": "1", "type": "embed", "data": {"source": "https://www.youtube.com/watch?v=abcdef"}, "tunes": []}',
				'Embed: [https://www.youtube.com/watch?v=abcdef](https://www.youtube.com/watch?v=abcdef)'
			),
			array(
				'{"id": "2", "type": "embed", "data": {"source": "https://www.youtube.com/watch?v=abcdef", "caption": "A <b>bold</b> caption"}, "tunes": []}',
				"Embed: [https://www.youtube.com/watch?v=abcdef](https://www.youtube.com/watch?v=abcdef)\nA **bold** caption"
			),
			array(
				'{"id": "3", "type": "embed", "data": {"source": "", "caption": "Caption"}, "tunes": []}',
				''
			)
		);
	}

	#[DataProvider('dataForTestSearchAndReplaceIsSame')]
	public function testSearchAndReplaceIsSame(
		string $search,
		string $replace,
		bool $isRegex,
		bool $isCaseInsensitive,
		string $blockJson,
		string $expectedReplacedJson,
		string $expectedString
	) {
		Block::testSearchReplace(
			$this,
			'Embed',
			$search,
			$replace,
			$isRegex,
			$isCaseInsensitive,
			$blockJson,
			$expectedReplacedJson,
			$expectedString
		);
	}

	#[DataProvider('dataForTestToAgentIsSame')]
	public function testToAgentIsSame(
		string $blockJson,
		string $expectedAgentJson
	) {
		Block::testToAgent($this, 'Embed', $blockJson, $expectedAgentJson);
	}

	#[DataProvider('dataForTestToMarkdownIsSame')]
	public function testToMarkdownIsSame(string $blockJson, string $expectedMarkdown) {
		Block::testToMarkdown($this, 'Embed', $blockJson, $expectedMarkdown);
	}
}
