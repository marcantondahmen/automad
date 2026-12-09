<?php
/*
 *                    ....
 *                  .:   '':.
 *                  ::::     ':..
 *                  ::.         ''..
 *       .:'.. ..':.:::'    . :.   '':.
 *      :.   ''     ''     '. ::::.. ..:
 *      ::::.        ..':.. .''':::::  .
 *      :::::::..    '..::::  :. ::::  :
 *      ::'':::::::.    ':::.'':.::::  :
 *      :..   ''::::::....':     ''::  :
 *      :::::.    ':::::   :     .. '' .
 *   .''::::::::... ':::.''   ..''  :.''''.
 *   :..:::'':::::  :::::...:''        :..:
 *   ::::::. '::::  ::::::::  ..::        .
 *   ::::::::.::::  ::::::::  :'':.::   .''
 *   ::: '::::::::.' '':::::  :.' '':  :
 *   :::   :::::::::..' ::::  ::...'   .
 *   :::  .::::::::::   ::::  ::::  .:'
 *    '::'  '':::::::   ::::  : ::  :
 *              '::::   ::::  :''  .:
 *               ::::   ::::    ..''
 *               :::: ..:::: .:''
 *                 ''''  '''''
 *
 *
 * AUTOMAD
 *
 * Copyright (c) 2020-2026 by Marc Anton Dahmen
 * https://marcdahmen.de
 *
 * See LICENSE.md for license information.
 */

namespace Automad\Blocks;

use Automad\Ai\Mcp\Schema\PageSchema;
use Automad\Blocks\Schema\AgentFieldSchema;
use Automad\Blocks\Utils\Attr;
use Automad\Blocks\Utils\Markdown;
use Automad\Core\Automad;
use Automad\Models\ComponentCollection;
use Automad\Models\Search\Replacement;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The list block.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2020-2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 *
 * @psalm-import-type AgentSchema from AbstractBlock
 * @psalm-import-type BlockData from AbstractBlock
 */
class NestedList extends AbstractBlock {
	/**
	 * The list type tag
	 */
	private static string $tag;

	/**
	 * The block description.
	 *
	 * @return string
	 */
	public static function getDescription(): string {
		return <<< TXT
			An ordered (<ol>) or unordered (<ul>) list whose items can contain nested sub-lists. Use
			it for bullet points, numbered steps, feature lists or outlines.
			TXT;
	}

	/**
	 * Render a list block.
	 *
	 * @param BlockData $block
	 * @param Automad $Automad
	 * @return string the rendered HTML
	 */
	public static function render(array $block, Automad $Automad): string {
		if ($block['data']['style'] == 'ordered') {
			self::$tag = 'ol';
		} else {
			self::$tag = 'ul';
		}

		$html = self::renderItems((array) $block['data']['items']);
		$attr = Attr::render($block['tunes']);

		return "<am-list $attr>$html</am-list>";
	}

	/**
	 * Search and replace inside block data.
	 *
	 * @param BlockData $block
	 * @param ComponentCollection $ComponentCollection
	 * @param string $searchRegex
	 * @param string $replace
	 * @param bool $replaceInPublishedComponent
	 * @return BlockData
	 */
	public static function replace(
		array $block,
		ComponentCollection $ComponentCollection,
		string $searchRegex,
		string $replace,
		bool $replaceInPublishedComponent
	): array {
		$replaceInItem = function (array $item) use (&$replaceInItem, $searchRegex, $replace): array {
			if (isset($item['content'])) {
				$item['content'] = Replacement::replace($item['content'], $searchRegex, $replace);

				if (!empty($item['items'])) {
					foreach ($item['items'] as $index => $value) {
						$item['items'][$index] = $replaceInItem($value);
					}
				}
			}

			return $item;
		};

		$block['data']['items'] = array_map(fn (array $item) => $replaceInItem($item), $block['data']['items']);

		return $block;
	}

	/**
	 * Return a markdown representation of a block that is optimized for agents and LLMs.
	 *
	 * @param BlockData $block
	 * @param Automad $Automad
	 * @return string
	 */
	public static function toMarkdown(array $block, Automad $Automad): string {
		$Page = $Automad->Context->get();
		$ordered = ($block['data']['style'] ?? '') == 'ordered';

		$itemsToMarkdown = function (array $items, int $depth) use (&$itemsToMarkdown, $ordered, $Page): array {
			$lines = array();
			$number = 1;

			foreach ($items as $item) {
				$marker = $ordered ? ($number++) . '.' : '-';
				$content = Markdown::inline(strval($item['content'] ?? ''), $Page);
				$lines[] = str_repeat('   ', $depth) . $marker . ' ' . str_replace("\n", ' ', $content);

				if (!empty($item['items']) && is_array($item['items'])) {
					$lines = array_merge($lines, $itemsToMarkdown($item['items'], $depth + 1));
				}
			}

			return $lines;
		};

		return join("\n", $itemsToMarkdown($block['data']['items'] ?? array(), 0));
	}

	/**
	 * Return a searchable string representation of a block.
	 *
	 * @param BlockData $block
	 * @param ComponentCollection $ComponentCollection
	 * @return string
	 */
	public static function toString(array $block, ComponentCollection $ComponentCollection): string {
		$itemToString = function (array $item) use (&$itemToString): string {
			$strings = array();

			if (isset($item['content']) && strlen($item['content'])) {
				$strings[] = $item['content'];

				if (!empty($item['items'])) {
					foreach ($item['items'] as $child) {
						$strings[] = $itemToString($child);
					}
				}
			}

			return join(' ', $strings);
		};

		$strings = array();

		foreach (($block['data']['items'] ?? array()) as $item) {
			$strings[] = $itemToString($item);
		}

		return join(' ', $strings);
	}

	/**
	 * The collection of data fields that are passed on too the schema.
	 *
	 * @return array<string, AgentFieldSchema>
	 */
	protected static function agentDataSchema(): array {
		return array(
			'items' => new AgentFieldSchema(
				'array',
				<<< TXT
					The list items. Each item has a "content" string that supports inline HTML formatting and
					an optional "items" array that contains a nested sub-list.
					TXT,
				items: array('$ref' => PageSchema::NESTED_LIST_ITEM)
			),
			'style' => new AgentFieldSchema(
				'string',
				<<< TXT
					The list style. "ordered" renders a numbered <ol> list and "unordered" renders a bulleted
					<ul> list.
					TXT,
				enum: array('ordered', 'unordered')
			)
		);
	}

	/**
	 * Render list items.
	 *
	 * @param array|null $items
	 * @return string the rendered item
	 */
	private static function renderItems(array|null $items): string {
		if (empty($items)) {
			return '';
		}

		$tag = self::$tag;
		$html = "<$tag>";

		foreach ($items as $item) {
			$content = $item['content'];
			$children = self::renderItems($item['items']);
			$html .= "<li><span>$content</span>$children</li>";
		}

		$html .= "</$tag>";

		return $html;
	}
}
