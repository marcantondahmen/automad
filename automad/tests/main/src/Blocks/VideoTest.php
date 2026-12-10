<?php

namespace Automad\Blocks;

use Automad\Test\Block;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class VideoTest extends TestCase {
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
					"type": "video",
					"data": {
						"url": "test-video.mp4",
						"autoplay": false,
						"loop": false,
						"muted": false,
						"controls": true,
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
					"type": "video",
					"data": {
						"url": "replaced-video.mp4",
						"autoplay": false,
						"loop": false,
						"muted": false,
						"controls": true,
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
				'test-video.mp4 test caption'
			)
		);
	}

	public static function dataForTestToAgentIsSame() {
		return array(
			array(
				<<< JSON
				{
					"id": "1",
					"type": "video",
					"data": {
						"autoplay": false,
						"controls": true,
						"loop": false,
						"muted": false,
						"url": "https://filesamples.com/samples/video/mp4/sample_1280x720.mp4"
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
					"type": "video",
					"stretched": true,
					"data": {
						"url": "https://filesamples.com/samples/video/mp4/sample_1280x720.mp4"
					}
				}
				JSON,
			)
		);
	}

	public static function dataForTestToMarkdownIsSame() {
		return array(
			array(
				'{"id": "1", "type": "video", "data": {"url": "https://domain.com/video.mp4"}, "tunes": []}',
				'Video: [https://domain.com/video.mp4](https://domain.com/video.mp4)'
			),
			array(
				'{"id": "2", "type": "video", "data": {"url": "https://domain.com/video.mp4", "caption": "A <b>bold</b> caption"}, "tunes": []}',
				"Video: [https://domain.com/video.mp4](https://domain.com/video.mp4)\nA **bold** caption"
			),
			array(
				'{"id": "3", "type": "video", "data": {"url": "", "caption": "Caption"}, "tunes": []}',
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
			'Video',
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
		Block::testToAgent($this, 'Video', $blockJson, $expectedAgentJson);
	}

	#[DataProvider('dataForTestToMarkdownIsSame')]
	public function testToMarkdownIsSame(string $blockJson, string $expectedMarkdown) {
		Block::testToMarkdown($this, 'Video', $blockJson, $expectedMarkdown);
	}
}
