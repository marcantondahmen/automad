<?php

namespace Automad\Blocks;

use Automad\Test\Block;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class QuoteTest extends TestCase {
	public static function dataForTestSearchAndReplaceIsSame() {
		return array(
			array(
				'Test',
				'Replaced',
				false,
				false,
				<<< JSON
				{
					"id": "1",
					"type": "quote",
					"data": {
						"text": "Test quote content",
						"caption": "Test author"
					},
					"tunes": []
				}
				JSON,
				<<< JSON
				{
					"id": "1",
					"type": "quote",
					"data": {
						"text": "Replaced quote content",
						"caption": "Replaced author"
					},
					"tunes": []
				}
				JSON,
				'Test quote content Test author'
			)
		);
	}

	public static function dataForTestToAgentIsSame() {
		return array(
			array(
				<<< JSON
				{
					"id": "1",
					"type": "quote",
					"data": {
						"caption": "caption",
						"text": "quote text"
					},
					"tunes": []
				}
				JSON,
				<<< JSON
				{
					"id": "1",
					"type": "quote",
					"data": {
						"text": "quote text",
						"caption": "caption"
					}
				}
				JSON,
			)
		);
	}

	public static function dataForTestToMarkdownIsSame() {
		return array(
			array(
				'{"id": "1", "type": "quote", "data": {"text": "First line<br>Second line", "caption": "Author"}, "tunes": []}',
				"> First line\n> Second line\n>\n> - Author"
			),
			array(
				'{"id": "2", "type": "quote", "data": {"text": "Quote", "caption": ""}, "tunes": []}',
				'> Quote'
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
			'Quote',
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
		Block::testToAgent($this, 'Quote', $blockJson, $expectedAgentJson);
	}

	#[DataProvider('dataForTestToMarkdownIsSame')]
	public function testToMarkdownIsSame(string $blockJson, string $expectedMarkdown) {
		Block::testToMarkdown($this, 'Quote', $blockJson, $expectedMarkdown);
	}
}
