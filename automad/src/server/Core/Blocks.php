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

namespace Automad\Core;

use Automad\Blocks\Utils\Attr;
use Automad\Engine\Document\Head;
use Automad\Models\ComponentCollection;
use Automad\System\Asset;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The Blocks class.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2020-2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 *
 * @psalm-import-type BlockData from \Automad\Blocks\AbstractBlock
 */
class Blocks {
	const BASE_CLASS = 'am-block';

	/**
	 * A static state property that is true when rendering is in process.
	 */
	private static bool $isRendering = false;

	/**
	 * Return an array of blocks that are converted from agent data.
	 *
	 * @param array $agentBlocks
	 * @param BlockData[] $savedBlocks
	 * @return BlockData[]
	 */
	public static function fromAgent(array $agentBlocks, array $savedBlocks = array()): array {
		$blocks = array();
		$savedBlocksMap = array();

		foreach ($savedBlocks as $saved) {
			if ($saved['id']) {
				$savedBlocksMap[$saved['id']] = $saved;
			}
		}

		foreach ($agentBlocks as $agentBlock) {
			$savedBlock = null;

			if (!empty($agentBlock['id']) && $savedBlocks) {
				$savedBlock = $savedBlocksMap[$agentBlock['id']] ?? null;
			}

			try {
				$block = call_user_func_array(
					'\\Automad\\Blocks\\' . ucfirst($agentBlock['type']) . '::fromAgent',
					array($agentBlock, $savedBlock)
				);

				if ($block) {
					$blocks[] = $block;
				}
			} catch (\Exception $e) {
			}
		}

		return $blocks;
	}

	/**
	 * Inject block assets into the header of a page.
	 *
	 * @param string $str
	 * @return string the processed HTML
	 */
	public static function injectAssets(string $str): string {
		if (!preg_match('/\sclass="[^"]*' . Blocks::BASE_CLASS . '[^"]*"/', $str)) {
			return $str;
		}

		$assets = Asset::css('dist/build/blocks/index.css', false) .
				  Asset::js('dist/build/blocks/index.js', false);

		return Head::prepend($str, $assets);
	}

	/**
	 * Render blocks created by the EditorJS block editor.
	 *
	 * @param BlockData[] $data
	 * @param Automad $Automad
	 * @return string the rendered HTML
	 */
	public static function render(array $data, Automad $Automad): string {
		if (!isset($data['blocks'])) {
			return '';
		}

		$isSection = self::$isRendering;

		if (!$isSection) {
			self::$isRendering = true;
			Attr::resetUniqueIds();
		}

		$flexOpen = false;
		$html = '';

		foreach ($data['blocks'] as $block) {
			$blockIsFlexItem = false;
			$stretched = false;
			$width = '';

			if (isset($block['tunes']['layout'])) {
				/** @var bool */
				$stretched = $block['tunes']['layout']['stretched'] ?? false;
				$width = $block['tunes']['layout']['width'] ?? '';

				$blockIsFlexItem = ($width != '' && !$stretched);
			}

			if (!$flexOpen && $blockIsFlexItem) {
				$html .= '<am-flex>';
				$flexOpen = true;
			}

			if ($flexOpen && !$blockIsFlexItem) {
				$html .= '</am-flex>';
				$flexOpen = false;
			}

			$blockHtml = self::generateBlockHtml($block, $Automad);

			// Stretch block.
			if ($stretched) {
				$blockHtml = "<am-stretched>$blockHtml</am-stretched>";
			} elseif ($width != '') {
				/** @var string */
				$w = str_replace('/', '-', $width);
				$blockHtml = "<am-$w>$blockHtml</am-$w>";
			}

			$html .= $blockHtml;
		}

		if ($flexOpen) {
			$html .= '</am-flex>';
		}

		if (!$isSection) {
			self::$isRendering = false;
		}

		return $html;
	}

	/**
	 * Search and replace in blocks.
	 *
	 * @param BlockData[] $blocks
	 * @param ComponentCollection $ComponentCollection
	 * @param string $searchRegex
	 * @param string $replace
	 * @param bool $replaceInPublishedComponent
	 * @return BlockData[]
	 */
	public static function replace(
		array $blocks,
		ComponentCollection $ComponentCollection,
		string $searchRegex,
		string $replace,
		bool $replaceInPublishedComponent
	): array {
		if (empty($blocks)) {
			return array();
		}

		$replaceInBlock = function (array $block) use ($ComponentCollection, $searchRegex, $replace, $replaceInPublishedComponent): array {
			return call_user_func_array(
				'\\Automad\\Blocks\\' . ucfirst($block['type']) . '::replace',
				array($block, $ComponentCollection, $searchRegex, $replace, $replaceInPublishedComponent)
			);
		};

		return array_map(fn (array $block): array => $replaceInBlock($block), $blocks);
	}

	/**
	 * Return an array of blocks that are optimized for agents.
	 *
	 * @param BlockData[] $blocks
	 * @param ComponentCollection $ComponentCollection
	 * @return array
	 */
	public static function toAgent(array $blocks, ComponentCollection $ComponentCollection): array {
		if (empty($blocks)) {
			return array();
		}

		return self::convert($blocks, $ComponentCollection, 'toAgent');
	}

	/**
	 * Return the markdown representation of an array of blocks. Blocks are separated by
	 * an empty line, blocks without any output are skipped.
	 *
	 * @param BlockData[] $blocks
	 * @param Automad $Automad
	 * @return string
	 */
	public static function toMarkdown(array $blocks, Automad $Automad): string {
		if (empty($blocks)) {
			return '';
		}

		$content = array_map(fn (mixed $md): string => trim(strval($md)), self::convert($blocks, $Automad, 'toMarkdown'));

		return join("\n\n", array_filter($content, 'strlen'));
	}

	/**
	 * Return the string representation of an array of blocks.
	 *
	 * @param BlockData[] $blocks
	 * @param ComponentCollection $ComponentCollection
	 * @return string
	 */
	public static function toString(array $blocks, ComponentCollection $ComponentCollection): string {
		if (empty($blocks)) {
			return '';
		}

		$content = self::convert($blocks, $ComponentCollection, 'toString');

		return preg_replace('/\s+/', ' ', join(' ', $content)) ?? '';
	}

	/**
	 * Return the converted representation of an array of blocks.
	 *
	 * @param BlockData[] $blocks
	 * @param Automad|ComponentCollection $context
	 * @param string $method
	 * @return array
	 */
	private static function convert(array $blocks, Automad|ComponentCollection $context, string $method): array {
		$fn = function (array $block) use ($context, $method): mixed {
			return call_user_func_array(
				'\\Automad\\Blocks\\' . ucfirst($block['type']) . '::' . $method,
				array($block, $context)
			);
		};

		$content = array();

		foreach ($blocks as $block) {
			if (!empty($block['type'])) {
				if (empty($block['data'])) {
					$block['data'] = array();
				}

				try {
					$content[] = $fn($block);
				} catch (\TypeError $e) {
					$block = self::unknownBlockHandler($block);

					try {
						$content[] = $fn($block);
					} catch (\Exception $e) {
					}
				} catch (\Exception $e) {
				}
			}
		}

		return $content;
	}

	/**
	 * Generate HTML for a single block.
	 *
	 * @param BlockData $block
	 * @param Automad $Automad
	 * @return string
	 */
	private static function generateBlockHtml(array $block, Automad $Automad): string {
		try {
			return self::renderBlock($block, $Automad);
		} catch (\TypeError $e) {
			$block = self::unknownBlockHandler($block);

			try {
				return self::renderBlock($block, $Automad);
			} catch (\Exception $e) {
				return '';
			}
		} catch (\Exception $e) {
			return '';
		}
	}

	/**
	 * Render a single block.
	 *
	 * @param array $block
	 * @param Automad $Automad
	 * @return string the rendered output
	 */
	private static function renderBlock(array $block, Automad $Automad): string {
		return call_user_func_array(
			'\\Automad\\Blocks\\' . ucfirst($block['type']) . '::render',
			array($block, $Automad)
		);
	}

	/**
	 * Handle unknown blocks.
	 *
	 * @param BlockData $block
	 * @return BlockData
	 */
	private static function unknownBlockHandler(array $block): array {
		if ($block['type'] == 'section') {
			$block['type'] = 'layoutSection';
		}

		return $block;
	}
}
