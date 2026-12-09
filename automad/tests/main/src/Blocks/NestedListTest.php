<?php

namespace Automad\Blocks;

use Automad\Test\Block;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class NestedListTest extends TestCase {
	public static function dataForTestSearchAndReplaceIsSame() {
		return array(
			array(
				'te.t',
				'replaced',
				true,
				false,
				<<< JSON
				{
					"id": "1",
					"type": "nestedList",
					"data": {
						"style": "unordered",
						"items": [
							{
								"content": "First level item",
								"items": [
									{
										"content": "Second level test item",
										"items": []
									},
									{
										"content": "Another one",
										"items": []
									}
								]
							},
							{
								"content": "Another first level test item",
								"items": []
							}
						]
					},
					"tunes": []
				}
				JSON,
				<<< JSON
				{
					"id": "1",
					"type": "nestedList",
					"data": {
						"style": "unordered",
						"items": [
							{
								"content": "First level item",
								"items": [
									{
										"content": "Second level replaced item",
										"items": []
									},
									{
										"content": "Another one",
										"items": []
									}
								]
							},
							{
								"content": "Another first level replaced item",
								"items": []
							}
						]
					},
					"tunes": []
				}
				JSON,
				'First level item Second level test item Another one Another first level test item'
			)
		);
	}

	public static function dataForTestToAgentIsSame() {
		return array(
			array(
				<<< JSON
				{
					"id": "1",
					"type": "nestedList",
					"data": {
						"style": "unordered",
						"items": [
							{
								"content": "Item 1",
								"items": [
									{
										"content": "Subitem 1",
										"items": []
									},
									{
										"content": "Subitem 2",
										"items": []
									}
								]
							}
						]
					},
					"tunes": []
				}
				JSON,
				<<< JSON
				{
					"id": "1",
					"type": "nestedList",
					"data": {
						"items": [
							{
								"content": "Item 1",
								"items": [
									{
										"content": "Subitem 1",
										"items": []
									},
									{
										"content": "Subitem 2",
										"items": []
									}
								]
							}
						],
						"style": "unordered"
					}
				}
				JSON,
			)
		);
	}

	public static function dataForTestToMarkdownIsSame() {
		return array(
			array(
				<<< JSON
				{
					"id": "1",
					"type": "nestedList",
					"data": {
						"style": "unordered",
						"items": [
							{"content": "One", "items": [{"content": "One <b>A</b>", "items": []}]},
							{"content": "Two", "items": []}
						]
					},
					"tunes": []
				}
				JSON,
				"- One\n   - One **A**\n- Two"
			),
			array(
				<<< JSON
				{
					"id": "2",
					"type": "nestedList",
					"data": {
						"style": "ordered",
						"items": [
							{"content": "One", "items": [{"content": "One A", "items": []}, {"content": "One B", "items": []}]},
							{"content": "Two", "items": []}
						]
					},
					"tunes": []
				}
				JSON,
				"1. One\n   1. One A\n   2. One B\n2. Two"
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
			'NestedList',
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
		Block::testToAgent($this, 'NestedList', $blockJson, $expectedAgentJson);
	}

	#[DataProvider('dataForTestToMarkdownIsSame')]
	public function testToMarkdownIsSame(string $blockJson, string $expectedMarkdown) {
		Block::testToMarkdown($this, 'NestedList', $blockJson, $expectedMarkdown);
	}
}
