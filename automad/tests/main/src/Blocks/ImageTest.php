<?php

namespace Automad\Blocks;

use Automad\Test\Block;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ImageTest extends TestCase {
	public static function dataForTestSearchAndReplaceIsSame() {
		return array(
			array(
				'test',
				'replaced',
				false,
				true,
				<<< JSON
				{
					"id": "1",
					"type": "image",
					"data": {
						"url": "test-image.png",
						"alt": "test alt",
						"link": "",
						"openInNewTab": false,
						"caption": "test caption"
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
					"type": "image",
					"data": {
						"url": "replaced-image.png",
						"alt": "replaced alt",
						"link": "",
						"openInNewTab": false,
						"caption": "replaced caption"
					},
					"tunes": {
						"layout": {
							"stretched": false,
							"width": null
						}
					}
				}
				JSON,
				'test-image.png test alt test caption'
			)
		);
	}

	public static function dataForTestToAgentIsSame() {
		return array(
			array(
				<<< JSON
				{
					"id": "1",
					"type": "image",
					"data": {
						"alt": "Alt text",
						"url": "image.webp"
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
					"type": "image",
					"stretched": true,
					"data": {
						"alt": "Alt text",
						"url": "image.webp"
					}
				}
				JSON
			)
		);
	}

	public static function dataForTestToMarkdownIsSame() {
		return array(
			array(
				'{"id": "1", "type": "image", "data": {"url": "image.jpg", "alt": "Alt", "caption": "Caption", "focalPoint": "50% 50%"}, "tunes": []}',
				"![Alt](http://localhost/automad/tests/main/data/page-slug/image.jpg)\nCaption"
			),
			array(
				'{"id": "2", "type": "image", "data": {"url": "/shared/image.jpg", "alt": "", "link": "/blog", "openInNewTab": true}, "tunes": []}',
				'[![](http://localhost/shared/image.jpg)](http://localhost/index.php/blog?format=md)'
			),
			array(
				'{"id": "3", "type": "image", "data": {"url": "/shared/image.jpg", "alt": "", "link": "/blog", "caption": "A <b>bold</b> caption"}, "tunes": []}',
				"[![](http://localhost/shared/image.jpg)](http://localhost/index.php/blog?format=md)\nA **bold** caption"
			),
			array(
				'{"id": "4", "type": "image", "data": {"url": "", "caption": "Caption"}, "tunes": []}',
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
			'Image',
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
		Block::testToAgent($this, 'Image', $blockJson, $expectedAgentJson);
	}

	#[DataProvider('dataForTestToMarkdownIsSame')]
	public function testToMarkdownIsSame(string $blockJson, string $expectedMarkdown) {
		Block::testToMarkdown($this, 'Image', $blockJson, $expectedMarkdown);
	}
}
