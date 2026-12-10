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
 * Copyright (c) 2026 by Marc Anton Dahmen
 * https://marcdahmen.de
 *
 * See LICENSE.md for license information.
 */

namespace Automad\Blocks\Utils;

use Automad\Core\Resolve;
use Automad\Models\Page;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The Markdown class contains utilities for converting block content into markdown.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 */
class Markdown {
	/**
	 * Create a markdown image.
	 *
	 * @param string $alt
	 * @param string $url
	 * @param Page $Page
	 * @return string
	 */
	public static function image(string $alt, string $url, Page $Page): string {
		return '![' . $alt . '](' . Resolve::markdownUrl($url, $Page) . ')';
	}

	/**
	 * Convert inline HTML into markdown. Links, bold, italic and code text are converted,
	 * all other tags are stripped.
	 *
	 * @param string $html
	 * @param Page $Page
	 * @return string
	 */
	public static function inline(string $html, Page $Page): string {
		$md = preg_replace('#</?(b|strong)\b[^>]*>#i', '**', $html) ?? '';
		$md = preg_replace('#</?(i|em)\b[^>]*>#i', '_', $md) ?? '';
		$md = preg_replace('#</?code\b[^>]*>#i', '`', $md) ?? '';
		$md = preg_replace('#<br\s*/?>#i', "\n", $md) ?? '';

		$md = preg_replace_callback(
			'#<a\b[^>]*\bhref="([^"]*)"[^>]*>(.*?)</a>#is',
			fn (array $match): string => self::link($match[2], html_entity_decode($match[1]), $Page),
			$md
		) ?? '';

		return trim(html_entity_decode(strip_tags($md)));
	}

	/**
	 * Create a markdown link.
	 *
	 * @param string $text
	 * @param string $url
	 * @param Page $Page
	 * @return string
	 */
	public static function link(string $text, string $url, Page $Page): string {
		return '[' . $text . '](' . Resolve::markdownUrl($url, $Page) . ')';
	}
}
