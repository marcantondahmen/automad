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
use Automad\Engine\Document\Minify;
use Automad\Models\ComponentCollection;
use Automad\Models\Search\Replacement;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The image block.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2020-2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 *
 * @psalm-import-type AgentSchema from AbstractBlock
 * @psalm-import-type BlockData from AbstractBlock
 */
class Image extends AbstractBlock {
	/**
	 * The block description.
	 *
	 * @return string
	 */
	public static function getDescription(): string {
		return <<< TXT
			A single responsive image with alternative text. Use it for a standalone photo,
			illustration or diagram. For multiple images, use the "gallery" block (grid or masonry
			layout with lightbox) or the "imageSlideshow" block (carousel) instead.
			TXT;
	}

	/**
	 * Render an image block.
	 *
	 * @param BlockData $block
	 * @param Automad $Automad
	 * @return string the rendered HTML
	 */
	public static function render(array $block, Automad $Automad): string {
		$data = $block['data'];

		if (empty($data['url'])) {
			return '';
		}

		$src = $data['url'];
		$alt = $data['alt'] ?? '';
		$ImgLoaderSet = new ImgLoaderSet($src, $Automad);

		// Note that the "src" attribute must be included in order to be able
		// to find the original source using Str::findFirstImage.
		$img = <<<HTML
			<am-img-loader 
				src="$src" 
				alt="$alt"
				width="{$ImgLoaderSet->width}" 
				height="{$ImgLoaderSet->height}" 
				image="{$ImgLoaderSet->image}" 
				preload="{$ImgLoaderSet->preload}"
			><noscript><img src="$src" alt="$alt" loading="lazy"></noscript></am-img-loader>
			HTML;
		$caption = '';

		if (!empty($data['caption'])) {
			$caption = "<figcaption>{$data['caption']}</figcaption>";
		}

		if (!empty($data['link'])) {
			$target = $data['openInNewTab'] ? ' target="_blank"' : '';
			$img = "<a href=\"{$data['link']}\"{$target}>$img</a>";
		}

		$styles = '';
		$classes = array();

		if (
			!empty($data['breakpoints'])
			&& is_array($data['breakpoints'])
		) {
			$uniqueName = "image-{$block['id']}";
			$classes[] = $uniqueName;
			$styles = <<<HTML
				.{$uniqueName} {
					container-type: inline-size;
					container-name: {$uniqueName};
				}

				HTML;

			$focalPoint = array_merge(
				array('x' => '50', 'y' => '50'),
				$data['focalPoint'] ?? array()
			);

			krsort($data['breakpoints'], SORT_NATURAL);

			foreach ($data['breakpoints'] as $maxWidth => $breakpoint) {
				// Note that "& *" is here used as selector for both,
				// the img as well as the am-img-loader tags.
				$styles .= <<<HTML
					@container $uniqueName (max-width: {$maxWidth}px) {
						.{$uniqueName} * {
							aspect-ratio: {$breakpoint['aspectRatio']};
							object-fit: cover;
							object-position: {$focalPoint['x']}% {$focalPoint['y']}%;	
							background-size: cover;
							background-repeat: no-repeat;	
							background-position: {$focalPoint['x']}% {$focalPoint['y']}%;	
						}	
					}

					HTML;
			}

			$styles = Minify::css($styles);
			$styles = "<style>$styles</style>";
		}

		$attr = Attr::render($block['tunes'], $classes);

		return <<< HTML
			<figure $attr>
				$img 
				$styles
				$caption
			</figure>
		HTML;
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
		$block['data'] = Replacement::replaceInBlockFields(
			$block['data'],
			array('url', 'alt', 'caption'),
			$searchRegex,
			$replace
		);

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
		$data = $block['data'];

		if (empty($data['url'])) {
			return '';
		}

		$image = Markdown::image(strval($data['alt'] ?? ''), strval($data['url']), $Page);

		if (!empty($data['link'])) {
			$image = Markdown::link($image, strval($data['link']), $Page);
		}

		return trim("$image\n" . Markdown::inline(strval($data['caption'] ?? ''), $Page));
	}

	/**
	 * Return a searchable string representation of a block.
	 *
	 * @param BlockData $block
	 * @param ComponentCollection $ComponentCollection
	 * @return string
	 */
	public static function toString(array $block, ComponentCollection $ComponentCollection): string {
		if (!isset($block['data'])) {
			return '';
		}

		return trim(($block['data']['url'] ?? '') . ' ' . ($block['data']['alt'] ?? '') . ' ' . ($block['data']['caption'] ?? ''));
	}

	/**
	 * The collection of data fields that are passed on too the schema.
	 *
	 * @return array<string, AgentFieldSchema>
	 */
	protected static function agentDataSchema(): array {
		return array(
			'alt' => new AgentFieldSchema(
				'string',
				<<< TXT
					A short description of the image content for screen readers and search engines that is
					rendered as the HTML "alt" attribute.
					TXT
			),
			'url' => new AgentFieldSchema(
				'string',
				<<< TXT
					The image source. Either the file name of an image that is attached to the current page, a
					path that starts with a slash and is relative to the Automad base directory, or a full
					remote image URL. In order to use an image from a URL, import it to the page first using
					the `file_import` tool and use the returned `link`.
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
