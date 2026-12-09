<?php

namespace Automad\Blocks;

use Automad\Test\Block;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CollapsibleSectionTest extends TestCase {
	public static function dataForTestSearchAndReplaceIsSame() {
		return array(
			array(
				'Collapsible',
				'Test',
				false,
				true,
				<<< JSON
				{
					"id": "1",
					"type": "collapsibleSection",
					"data": {
						"title": "Collapsible Section Title",
						"content": {
							"blocks": [
								{
									"id": "2",
									"type": "layoutSection",
									"data": {
										"content": {
											"blocks": [
												{
													"id": "3",
													"type": "paragraph",
													"data": {
														"text": "Collapsible test content inside a layout section.",
														"large": false
													},
													"tunes": {
														"layout": {
															"stretched": false,
															"width": null
														},
														"spacing": null,
														"className": "",
														"id": ""
													}
												}
											]
										},
										"style": [],
										"justify": "start",
										"align": "start"
									},
									"tunes": {
										"layout": {
											"stretched": false,
											"width": null
										},
										"spacing": null,
										"className": "",
										"id": ""
									}
								}
							]
						},
						"group": "Test",
						"collapsed": false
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
					"type": "collapsibleSection",
					"data": {
						"title": "Test Section Title",
						"content": {
							"blocks": [
								{
									"id": "2",
									"type": "layoutSection",
									"data": {
										"content": {
											"blocks": [
												{
													"id": "3",
													"type": "paragraph",
													"data": {
														"text": "Test test content inside a layout section.",
														"large": false
													},
													"tunes": {
														"layout": {
															"stretched": false,
															"width": null
														},
														"spacing": null,
														"className": "",
														"id": ""
													}
												}
											]
										},
										"style": [],
										"justify": "start",
										"align": "start"
									},
									"tunes": {
										"layout": {
											"stretched": false,
											"width": null
										},
										"spacing": null,
										"className": "",
										"id": ""
									}
								}
							]
						},
						"group": "Test",
						"collapsed": false
					},
					"tunes": {
						"layout": {
							"stretched": false,
							"width": null
						}
					}
				}
				JSON,
				'Collapsible Section Title Collapsible test content inside a layout section.'
			)
		);
	}

	public static function dataForTestToAgentIsSame() {
		return array(
			array(
				<<< JSON
				{
					"id": "1",
					"type": "collapsibleSection",
					"data": {
						"collapsed": true,
						"content": {
							"blocks": [
								{
									"id": "2",
									"type": "paragraph",
									"data": {
										"large": false,
										"text": "Collapsible content"
									},
									"tunes": {
										"layout": {
											"stretched": false
										}
									}
								}
							]
						},
						"group": "faq",
						"title": "Collapsible Title"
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
					"type": "collapsibleSection",
					"stretched": true,
					"data": {
						"collapsed": true,
						"content": [
							{
								"id": "2",
								"type": "paragraph",
								"data": {
									"text": "Collapsible content"
								}
							}
						],
						"group": "faq",
						"title": "Collapsible Title"
					}
				}
				JSON
			)
		);
	}

	public static function dataForTestToMarkdownIsSame() {
		return array(
			array(
				<<< JSON
				{
					"id": "1",
					"type": "collapsibleSection",
					"data": {
						"title": "Details",
						"collapsed": true,
						"content": {
							"blocks": [
								{"id": "a", "type": "paragraph", "data": {"text": "First"}, "tunes": []},
								{"id": "b", "type": "tableOfContents", "data": {}, "tunes": []},
								{"id": "c", "type": "paragraph", "data": {"text": "Second"}, "tunes": []}
							]
						}
					},
					"tunes": []
				}
				JSON,
				"<details>\n<summary>Details</summary>\n\nFirst\n\nSecond\n\n</details>"
			),
			array(
				<<< JSON
				{
					"id": "2",
					"type": "collapsibleSection",
					"data": {
						"title": "",
						"content": {
							"blocks": [
								{"id": "a", "type": "paragraph", "data": {"text": "First"}, "tunes": []}
							]
						}
					},
					"tunes": []
				}
				JSON,
				'First'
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
			'CollapsibleSection',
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
		Block::testToAgent($this, 'CollapsibleSection', $blockJson, $expectedAgentJson);
	}

	#[DataProvider('dataForTestToMarkdownIsSame')]
	public function testToMarkdownIsSame(string $blockJson, string $expectedMarkdown) {
		Block::testToMarkdown($this, 'CollapsibleSection', $blockJson, $expectedMarkdown);
	}
}
