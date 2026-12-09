<?php

namespace Automad\Blocks;

use Automad\Test\Block;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TableTest extends TestCase {
	public static function dataForTestSearchAndReplaceIsSame() {
		return array(
			array(
				'\b(te.t)\b',
				'replaced [$1]',
				true,
				false,
				<<< JSON
				{
					"id": "1",
					"type": "table",
					"data": {
						"withHeadings": false,
						"content": [
							[
								"Test content",
								"test content"
							],
							[
								"tEsT content",
								"tE-t content"
							]
						]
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
					"type": "table",
					"data": {
						"withHeadings": false,
						"content": [
							[
								"replaced [Test] content",
								"replaced [test] content"
							],
							[
								"replaced [tEsT] content",
								"replaced [tE-t] content"
							]
						]
					},
					"tunes": {
						"layout": {
							"stretched": false,
							"width": null
						}
					}
				}
				JSON,
				'Test content test content tEsT content tE-t content'
			)
		);
	}

	public static function dataForTestToAgentIsSame() {
		return array(
			array(
				<<< JSON
				{
					"id": "1",
					"type": "table",
					"data": {
						"withHeadings": false,
						"content": [
							[
								"header a",
								"header b"
							],
							[
								"row a",
								"row b"
							]
						]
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
					"type": "table",
					"stretched": true,
					"data": {
						"content": [
							[
								"header a",
								"header b"
							],
							[
								"row a",
								"row b"
							]
						]
					}
				}
				JSON,
			)
		);
	}

	public static function dataForTestToMarkdownIsSame() {
		return array(
			array(
				'{"id": "1", "type": "table", "data": {"withHeadings": true, "content": [["Name", "Value"], ["<b>A</b>", "1|2"], ["B", "3"]]}, "tunes": []}',
				"| Name | Value |\n| --- | --- |\n| **A** | 1\\|2 |\n| B | 3 |"
			),
			array(
				'{"id": "2", "type": "table", "data": {"withHeadings": false, "content": [["A", "1"], ["B", "2"]]}, "tunes": []}',
				"|  |  |\n| --- | --- |\n| A | 1 |\n| B | 2 |"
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
			'Table',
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
		Block::testToAgent($this, 'Table', $blockJson, $expectedAgentJson);
	}

	#[DataProvider('dataForTestToMarkdownIsSame')]
	public function testToMarkdownIsSame(string $blockJson, string $expectedMarkdown) {
		Block::testToMarkdown($this, 'Table', $blockJson, $expectedMarkdown);
	}
}
