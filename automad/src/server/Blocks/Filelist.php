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

use Automad\Blocks\Schema\AgentFieldSchema;
use Automad\Blocks\Utils\Attr;
use Automad\Blocks\Utils\Markdown;
use Automad\Core\Automad;
use Automad\Models\ComponentCollection;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The filelist block.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2020-2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 *
 * @psalm-import-type AgentSchema from AbstractBlock
 * @psalm-import-type BlockData from AbstractBlock
 */
class Filelist extends AbstractBlock {
	/**
	 * The block description.
	 *
	 * @return string
	 */
	public static function getDescription(): string {
		return <<< TXT
			A dynamic list of files that are matched by a glob pattern, e.g. downloadable PDFs or
			other documents that are attached to a page. Each file is rendered using a filelist
			template. Read the `filelist_template_list` tool before choosing one. Use the
			"gallery" block to display images visually instead.
			TXT;
	}

	/**
	 * Render a filelist block.
	 *
	 * @param BlockData $block
	 * @param Automad $Automad
	 * @return string the rendered HTML
	 */
	public static function render(array $block, Automad $Automad): string {
		self::configureFilelist($block['data'], $Automad);

		$file = AM_DIR_PACKAGES . ($block['data']['file'] ?? '');

		if (!is_file(AM_BASE_DIR . $file)) {
			$file = '/automad/src/server/Blocks/Templates/Filelist.php';
		}

		$attr = Attr::render($block['tunes']);
		$html = Snippet::render(
			array(
				'id' => '',
				'type' => '',
				'data' => array(
					'file' => $file,
					'snippet' => ''
				),
				'tunes' => array(
					'id' => '',
					'className' => '',
					'layout' => null,
					'spacing'=> array()
				)
			),
			$Automad
		);

		return "<am-filelist $attr>$html</am-filelist>";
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
		self::configureFilelist($block['data'], $Automad);

		$Page = $Automad->Context->get();

		return join(
			"\n",
			array_map(
				fn (string $file): string => '- ' . Markdown::link(basename($file), $file, $Page),
				$Automad->Filelist->getFiles()
			)
		);
	}

	/**
	 * Return a searchable string representation of a block.
	 *
	 * @param BlockData $block
	 * @param ComponentCollection $ComponentCollection
	 * @return string
	 */
	public static function toString(array $block, ComponentCollection $ComponentCollection): string {
		return '';
	}

	/**
	 * The collection of data fields that are passed on too the schema.
	 *
	 * @return array<string, AgentFieldSchema>
	 */
	protected static function agentDataSchema(): array {
		return array(
			'file' => new AgentFieldSchema(
				'string',
				<<< TXT
					The Automad template that is used to render each file of the list. Before selecting a
					template, read the available filelist templates from the `filelist_template_list`
					tool and use one of the returned template files.
					TXT
			),
			'glob' => new AgentFieldSchema(
				'string',
				<<< TXT
					One or more comma-separated glob patterns that select the listed files, e.g. "*.pdf" or
					"*.pdf, *.zip". Patterns are resolved relative to the directory of the current page,
					unless they start with a slash, in which case they are resolved relative to the Automad
					base directory.
					TXT
			),
			'sortOrder' => new AgentFieldSchema(
				'string',
				<<< TXT
					The sort order of the files by their path, either "asc" for ascending or "desc" for
					descending.
					TXT,
				enum: array('asc', 'desc')
			)
		);
	}

	/**
	 * Defines whether a block can be stretched.
	 *
	 * @return bool
	 */
	protected static function isStretchable(): bool {
		return true;
	}

	/**
	 * Configure the shared filelist instance according to the block data.
	 *
	 * @param array $data
	 * @param Automad $Automad
	 */
	private static function configureFilelist(array $data, Automad $Automad): void {
		$Automad->Filelist->config(
			array(
				'glob' => $data['glob'] ?? '*.*',
				'sort' => $data['sortOrder'] ?? 'asc'
			)
		);
	}
}
