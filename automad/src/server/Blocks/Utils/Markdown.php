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
use Automad\Routes;
use Automad\System\FileSystem;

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
	 * The query parameter that is appended to internal page links.
	 */
	const FORMAT_PARAM = 'format=md';

	/**
	 * Create a markdown image.
	 *
	 * @param string $alt
	 * @param string $url
	 * @param Page $Page
	 * @return string
	 */
	public static function image(string $alt, string $url, Page $Page): string {
		return '![' . $alt . '](' . self::url($url, $Page) . ')';
	}

	/**
	 * Convert inline HTML into markdown. Links, bold and italic text are converted,
	 * all other tags are stripped.
	 *
	 * @param string $html
	 * @param Page $Page
	 * @return string
	 */
	public static function inline(string $html, Page $Page): string {
		$md = preg_replace('#</?(b|strong)\b[^>]*>#i', '**', $html) ?? '';
		$md = preg_replace('#</?(i|em)\b[^>]*>#i', '_', $md) ?? '';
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
		return '[' . $text . '](' . self::url($url, $Page) . ')';
	}

	/**
	 * Resolve a URL to be absolute. Internal links to pages get the format query parameter
	 * appended. External URLs, files, reserved routes such as the dashboard, anchors and other
	 * protocols such as mailto are not modified.
	 *
	 * @param string $url
	 * @param Page $Page
	 * @return string
	 */
	public static function url(string $url, Page $Page): string {
		$url = trim($url);

		if ($url === '' || str_starts_with($url, '#') || str_starts_with($url, '//') || preg_match('/(:\/\/|^[a-z]+:)/i', $url)) {
			return $url;
		}

		$isFile = FileSystem::isAllowedFileType($url);
		$url = Resolve::relativeUrlToBase($url, $Page);
		$path = strval(preg_replace('/[?#].*$/', '', $url));
		$isReserved = in_array('/' . explode('/', trim($path, '/'))[0], Routes::getReserved());
		$url = str_replace(' ', '%20', Resolve::absoluteUrlToDomain($url));

		if ($isFile || $isReserved) {
			return $url;
		}

		$parts = explode('#', $url, 2);
		$separator = str_contains($parts[0], '?') ? '&' : '?';
		$fragment = isset($parts[1]) ? '#' . $parts[1] : '';

		return $parts[0] . $separator . self::FORMAT_PARAM . $fragment;
	}
}
