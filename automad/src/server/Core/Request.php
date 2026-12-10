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

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The Request class.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2020-2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 */
class Request {
	/**
	 * Merge posted JSON formatted data with the $_POST global.
	 */
	public static function mergeInputStream(): void {
		if (!str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
			return;
		}

		$data = json_decode(strval(file_get_contents('php://input')), true);

		if (!empty($data) && is_array($data)) {
			$_POST = array_merge($_POST, $data);
		}
	}

	/**
	 * Negotiate the response format of a page request. Markdown is returned when the Accept header
	 * ranks text/markdown above text/html, when the user agent is curl and text/html is not explicitly
	 * accepted, or as a fallback when the query string contains format=md, format=markdown or md.
	 *
	 * @return 'html'|'md'
	 */
	public static function negotiateResponseFormat(): string {
		$accepted = array();

		foreach (explode(',', strval($_SERVER['HTTP_ACCEPT'] ?? '')) as $position => $range) {
			$parts = explode(';', $range);
			$type = strtolower(trim($parts[0]));
			$quality = 1.0;

			foreach (array_slice($parts, 1) as $param) {
				if (preg_match('/^\s*q\s*=\s*([\d.]+)\s*$/i', $param, $matches)) {
					$quality = floatval($matches[1]);
				}
			}

			if (!isset($accepted[$type])) {
				$accepted[$type] = array('quality' => $quality, 'position' => $position);
			}
		}

		$md = $accepted['text/markdown'] ?? null;
		$html = $accepted['text/html'] ?? null;

		if ($md && $md['quality'] > 0) {
			if (!$html || $md['quality'] > $html['quality'] || ($md['quality'] == $html['quality'] && $md['position'] < $html['position'])) {
				return 'md';
			}
		}

		// Return markdown to curl by default, unless HTML is explicitly requested.
		if (!$html && str_starts_with(strtolower(strval($_SERVER['HTTP_USER_AGENT'] ?? '')), 'curl/')) {
			return 'md';
		}

		if (isset($_GET['md']) || in_array($_GET['format'] ?? '', array('md', 'markdown'), true)) {
			return 'md';
		}

		return 'html';
	}

	/**
	 * Return the URL of the currently requested page.
	 *
	 * @return string The requested URL
	 */
	public static function page(): string {
		$request = '';

		if (!isset($_SERVER['QUERY_STRING'])) {
			$_SERVER['QUERY_STRING'] = '';
		}

		// Check if the query string starts with a '/'.
		// That is the case if the requested page gets passed as part of the query string when rewriting is enabled (.htaccess or nginx.conf).
		if (strncmp($_SERVER['QUERY_STRING'], '/', 1) === 0) {
			// The requested page gets passed as part of the query string when pretty URLs are enabled and requests get rewritten like:
			// domain.com/page -> domain.com/index.php?/page
			// Or with a query string:
			// domain.com/page?key=value -> domain.com/index.php?/page&key=value
			$query = explode('&', $_SERVER['QUERY_STRING'], 2);
			$request = $query[0];
			Debug::log($query, 'Getting request from QUERY_STRING ' . $_SERVER['QUERY_STRING']);

			// In case there is no real query string except the requested page.
			if (!isset($query[1])) {
				$query[1] = '';
			}

			// Remove request from QUERY_STRING.
			$_SERVER['QUERY_STRING'] = $query[1];

			// Remove request from global arrays.
			unset($_GET[$request]);
			unset($_REQUEST[$request]);
			Debug::log($_GET, '$_GET');
		} else {
			// The requested page gets passed 'index.php/page/path'.
			// That can be the case if rewriting is disabled and AM_BASE_INDEX ends with '/index.php'.
			if (!empty($_SERVER['PATH_INFO'])) {
				$request = $_SERVER['PATH_INFO'];
				Debug::log('Getting request from PATH_INFO');
			} elseif (!empty($_SERVER['ORIG_PATH_INFO'])) {
				$request = $_SERVER['ORIG_PATH_INFO'];
				Debug::log('Getting request from ORIG_PATH_INFO');
			} elseif (isset($_SERVER['REQUEST_URI'])) {
				$request = Str::stripEnd($_SERVER['REQUEST_URI'], '?' . $_SERVER['QUERY_STRING']);
				$request = Str::stripStart($request, AM_BASE_PROXY);
				$request = Str::stripStart($request, AM_BASE_URL);
				Debug::log('Getting request from REQUEST_URI');
			} elseif (isset($_SERVER['REDIRECT_URL'])) {
				$request = $_SERVER['REDIRECT_URL'];
				$request = Str::stripStart($request, AM_BASE_PROXY);
				$request = Str::stripStart($request, AM_BASE_URL);
				Debug::log('Getting request from REDIRECT_URL');
			}

			Debug::log($_SERVER['REQUEST_URI'] ?? '', 'REQUEST_URI');

			$request = Str::stripStart($request, '/index.php');
		}

		// Remove trailing slash from URL to keep relative links consistent.
		if (substr($request, -1) == '/' && $request != '/') {
			header('Location: ' . self::trailingSlashRedirect($request), false, 301);
			die;
		}

		$request = '/' . trim($request, '/');

		// The path is part of the rendered HTML. Since page URLs never contain quotes or angle brackets,
		// those are removed in order to prevent injecting markup.
		$request = str_replace(array('"', "'", '<', '>'), '', $request);

		Debug::log($request, 'Requested page');

		return $request;
	}

	/**
	 * Return value by key in the $_POST array or any empty string, if that key doesn't exist.
	 * Note: Since this method always returns at least a string, it should not be used to test whether a key exists in $_POST.
	 *
	 * @param string $key
	 * @return mixed The value for the requested key
	 */
	public static function post(string $key): mixed {
		if (isset($_POST[$key])) {
			return $_POST[$key];
		}

		return '';
	}

	/**
	 * Return a sanitized value of a query string parameter or any empty string, if that parameter doesn't exist.
	 * Note: Since this method always returns a string, it should not be used to test whether a parameter exists in the query string,
	 * because a non-existing parameter and an empty string as a parameter's value will return the same.
	 *
	 * @param string $key
	 * @return mixed The value for the requested query key
	 */
	public static function query(string $key): mixed {
		if (isset($_GET[$key]) && is_string($_GET[$key])) {
			return htmlspecialchars($_GET[$key]);
		}

		return '';
	}

	/**
	 * Return the URL to redirect a request with a trailing slash to.
	 * Leading slashes, backslashes and whitespace are stripped, since browsers treat "//host",
	 * "/\host" and "/<tab>/host" as scheme-relative URLs pointing to another host.
	 *
	 * @param string $request
	 * @return string The local redirect URL
	 */
	public static function trailingSlashRedirect(string $request): string {
		return AM_BASE_INDEX . '/' . rtrim(ltrim($request, "/\\ \t\n\r\0\x0B"), '/');
	}
}
