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
 * Copyright (c) 2022-2026 by Marc Anton Dahmen
 * https://marcdahmen.de
 *
 * See LICENSE.md for license information.
 */

namespace Automad\System;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * A simple cURL wrapper class.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2022-2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 */
class Fetch {
	/**
	 * Only allow HTTP and HTTPS for requests and redirects in order to prevent
	 * reading local files or talking to other services using file://, gopher:// etc.
	 */
	const PROTOCOLS = CURLPROTO_HTTP | CURLPROTO_HTTPS;

	/**
	 * Download a file.
	 *
	 * @param string $url
	 * @param string $file
	 * @param int $errno is set to the cURL error number, for example CURLE_FILESIZE_EXCEEDED
	 * @return bool
	 */
	public static function download(string $url, string $file, int &$errno = 0): bool {
		set_time_limit(0);

		$fp = fopen($file, 'w+');

		if (!$fp) {
			return false;
		}

		$options = array(
			CURLOPT_TIMEOUT => 300,
			CURLOPT_FILE => $fp,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_FRESH_CONNECT => 1,
			CURLOPT_MAXFILESIZE => intval(AM_CURL_MAX_FILESIZE * 1024 * 1024),
			CURLOPT_PROTOCOLS => self::PROTOCOLS,
			CURLOPT_REDIR_PROTOCOLS => self::PROTOCOLS,
			CURLOPT_URL => $url
		);

		$curl = curl_init();

		if (!$curl) {
			return false;
		}

		curl_setopt_array($curl, $options);
		curl_exec($curl);
		$errno = curl_errno($curl);
		fclose($fp);

		if (curl_getinfo($curl, CURLINFO_HTTP_CODE) != 200 || $errno) {
			unlink($file);

			return false;
		}

		return true;
	}

	/**
	 * A generic curl request.
	 *
	 * @param string $url
	 * @param array $headers
	 * @param array|null $data
	 * @return string The output from the cURL post request
	 */
	public static function request(string $url, array $headers = array(), array|null $data = null): string {
		$responseData = '';

		$options = array(
			CURLOPT_HTTPHEADER => $headers,
			CURLOPT_HEADER => 0,
			CURLOPT_RETURNTRANSFER => 1,
			CURLOPT_TIMEOUT => 300,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_FRESH_CONNECT => 1,
			CURLOPT_MAXFILESIZE => intval(AM_CURL_MAX_FILESIZE * 1024 * 1024),
			CURLOPT_PROTOCOLS => self::PROTOCOLS,
			CURLOPT_REDIR_PROTOCOLS => self::PROTOCOLS,
			CURLOPT_URL => $url
		);

		if (is_array($data)) {
			$options[CURLOPT_POST] = true;
			$options[CURLOPT_POSTFIELDS] = json_encode($data);
		}

		$curl = curl_init();

		if (!$curl) {
			return '';
		}

		curl_setopt_array($curl, $options);
		$output = curl_exec($curl);

		if (curl_getinfo($curl, CURLINFO_HTTP_CODE) == 200 && !curl_errno($curl) && is_string($output)) {
			$responseData = $output;
		}

		return $responseData;
	}
}
