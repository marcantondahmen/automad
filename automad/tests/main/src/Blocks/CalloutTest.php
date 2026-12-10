<?php

namespace Automad\Blocks;

use Automad\Test\Block;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CalloutTest extends TestCase {
	public static function dataForTestSearchAndReplaceIsSame() {
		return array(
			array(
				'important',
				'test',
				false,
				false,
				<<< JSON
				{
					"id": "1",
					"type": "callout",
					"data": {
						"title": "Important",
						"text": "Some important callout text is here."
					},
					"tunes": []
				}
				JSON,
				<<< JSON
				{
					"id": "1",
					"type": "callout",
					"data": {
						"title": "test",
						"text": "Some test callout text is here."
					},
					"tunes": []
				}
				JSON,
				'Important Some important callout text is here.'
			),
			array(
				'important',
				'test',
				false,
				true,
				<<< JSON
				{
					"id": "1",
					"type": "callout",
					"data": {
						"title": "Important",
						"text": "Some important callout text is here."
					},
					"tunes": []
				}
				JSON,
				<<< JSON
				{
					"id": "1",
					"type": "callout",
					"data": {
						"title": "Important",
						"text": "Some test callout text is here."
					},
					"tunes": []
				}
				JSON,
				'Important Some important callout text is here.'
			)
		);
	}

	public static function dataForTestToAgentIsSame() {
		return array(
			array(
				<<< JSON
				{
					"id": "1",
					"type": "callout",
					"data": {
						"text": "Callout text",
						"title": "Important"
					},
					"tunes": []
				}
				JSON,
				<<< JSON
				{
					"id": "1",
					"type": "callout",
					"data": {
						"text": "Callout text",
						"title": "Important"
					}
				}
				JSON
			)
		);
	}

	public static function dataForTestToMarkdownIsSame() {
		return array(
			array(
				'{"id": "1", "type": "callout", "data": {"title": "Note", "text": "Some <b>text</b>"}, "tunes": []}',
				"Note:\nSome **text**"
			),
			array(
				'{"id": "2", "type": "callout", "data": {"title": "", "text": "Only text"}, "tunes": []}',
				'Only text'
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
			'Callout',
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
		Block::testToAgent($this, 'Callout', $blockJson, $expectedAgentJson);
	}

	#[DataProvider('dataForTestToMarkdownIsSame')]
	public function testToMarkdownIsSame(string $blockJson, string $expectedMarkdown) {
		Block::testToMarkdown($this, 'Callout', $blockJson, $expectedMarkdown);
	}
}
