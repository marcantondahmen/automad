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
 * Copyright (c) 2023-2026 by Marc Anton Dahmen
 * https://marcdahmen.de
 *
 * See LICENSE.md for license information.
 */

namespace Automad\System;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The Package class contains a collection of helper methods for handling package data.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2023-2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 */
class Package {
	/**
	 * Get the contaning composer package info by a path somewhere below the package directory.
	 *
	 * @param string $path
	 * @return array the composer package object
	 */
	public static function getPackageForPath(string $path): array {
		$dir = $path;
		$composerJsonPath = $dir . '/composer.json';

		while ($dir != AM_BASE_DIR . AM_DIR_PACKAGES && !is_readable($composerJsonPath)) {
			$dir = strval(realpath($dir . '/..'));
			$composerJsonPath = $dir . '/composer.json';
		}

		if (!is_readable($composerJsonPath)) {
			return array();
		}

		return FileSystem::readJson($composerJsonPath);
	}

	/**
	 * Check whether a public package is allowed, i.e. its name is valid and matches the filter regex in the config.
	 *
	 * @param string $name
	 * @return bool
	 */
	public static function isAllowedPackageName(string $name): bool {
		return self::isValidPackageName($name) && preg_match('#' . AM_PACKAGE_FILTER_REGEX . '#', $name) == 1;
	}

	/**
	 * Check whether a package name is a valid Composer package name.
	 *
	 * @param string $name
	 * @return bool
	 */
	public static function isValidPackageName(string $name): bool {
		return preg_match('#^[a-z0-9]([_.-]?[a-z0-9]+)*/[a-z0-9](([_.]|-{1,2})?[a-z0-9]+)*$#', $name) == 1;
	}
}
