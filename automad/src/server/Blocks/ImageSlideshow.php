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
use Automad\Blocks\Utils\ImgLoaderSet;
use Automad\Blocks\Utils\Markdown;
use Automad\Core\Automad;
use Automad\Core\Resolve;
use Automad\Core\Str;
use Automad\Models\ComponentCollection;
use Automad\Models\Search\Replacement;
use Automad\System\FileUtils;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The slider block.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2020-2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 *
 * @psalm-import-type AgentSchema from AbstractBlock
 * @psalm-import-type BlockData from AbstractBlock
 */
class ImageSlideshow extends AbstractBlock {
	/**
	 * The block description.
	 *
	 * @return string
	 */
	public static function getDescription(): string {
		return <<< TXT
			A responsive carousel or slider that shows a set of images one at a time. Use it for hero
			sliders or image sequences where space is limited. Use the "gallery" block to show all
			images at once instead.
			TXT;
	}

	/**
	 * Render a slider block.
	 *
	 * @param BlockData $block
	 * @param Automad $Automad
	 * @return string the rendered HTML
	 */
	public static function render(array $block, Automad $Automad): string {
		if (empty($block['data']['files'])) {
			return '';
		}

		$data = $block['data'];
		$files = $data['files'];

		$settings = array(
			'imageWidthPx' => $data['imageWidthPx'] ?? 1200,
			'imageHeightPx' => $data['imageHeightPx'] ?? 780,
			'gapPx' => $data['gapPx'] ?? 0,
			'slidesPerView' => $data['slidesPerView'] ?? 1,
			'loop' => $data['loop'] ?? true,
			'autoplay' => $data['autoplay'] ?? false,
			'effect' => $data['effect'] ?? 'slide',
			'delay' => $data['delay'] ?? 3000,
			'hideControls' => $data['hideControls'] ?? false,
			'breakpoints' => $data['breakpoints'] ?? array()
		);

		$imageSets = array();
		$fallback = '';

		// The $first image is used for the Str::findFirstImage() method.
		$first = $files[0];

		foreach ($files as $file) {
			$ImgLoaderSet = new ImgLoaderSet($file, $Automad, $settings['imageWidthPx'], $settings['imageHeightPx'], true);
			$imageSets[] = array(
				'imageSet' => $ImgLoaderSet,
				'caption' => Str::markdown(FileUtils::caption(Resolve::filePath($Automad->Context->get()->path, $file)))
			);

			if ($ImgLoaderSet->image) {
				// The base URL is added again when URLs are resolved.
				$src = Str::stripStart($ImgLoaderSet->image, AM_BASE_URL);
				$fallback .= '<img src="' . $src . '" alt="' . basename($file) . '" loading="lazy">';
			}
		}

		$imageSets = array_filter($imageSets, fn ($imageSet) => !empty($imageSet['imageSet']->image));

		$json = rawurlencode(strval(json_encode(array('imageSets' => $imageSets, 'settings' => $settings), JSON_UNESCAPED_SLASHES)));
		$attr = Attr::render($block['tunes']);

		return "<am-image-slideshow first=\"$first\" $attr data=\"$json\"><noscript>$fallback</noscript></am-image-slideshow>";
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
		if (empty($block['data']['files'])) {
			return $block;
		}

		$block['data']['files'] = array_map(fn (string $file) => Replacement::replace($file, $searchRegex, $replace), $block['data']['files']);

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
		$files = $block['data']['files'] ?? array();

		return join(
			"\n",
			array_map(fn (mixed $file): string => '- ' . Markdown::image(basename(strval($file)), strval($file), $Page), $files)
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
		return join(' ', $block['data']['files'] ?? array());
	}

	/**
	 * The collection of data fields that are passed on too the schema.
	 *
	 * @return array<string, AgentFieldSchema>
	 */
	protected static function agentDataSchema(): array {
		return array(
			'files' => new AgentFieldSchema(
				'array',
				<<< TXT
					The list of images that are shown in the slideshow. Each item is either the file name of
					an image that is attached to the current page, a path that starts with a slash and is
					relative to the Automad base directory, or a full remote image URL. In order to use images
					from URLs, import them to the page first using the `file_import` tool and use the
					returned `link` values.
					TXT,
				items: array('type' => 'string')
			),
			'imageHeightPx' => new AgentFieldSchema(
				'number',
				<<< TXT
					The height in pixels that all images are cropped to, e.g. 780. Together with
					"imageWidthPx" it defines the aspect ratio of the slides.
					TXT
			),
			'imageWidthPx' => new AgentFieldSchema(
				'number',
				<<< TXT
					The width in pixels that all images are cropped to, e.g. 1200. Together with
					"imageHeightPx" it defines the aspect ratio of the slides.
					TXT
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
}
