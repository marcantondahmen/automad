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
 * Copyright (c) 2014-2026 by Marc Anton Dahmen
 * https://marcdahmen.de
 *
 * See LICENSE.md for license information.
 */

namespace Automad\Core;

use Automad\Models\MailConfig;
use Automad\System\ConfigFile;
use Automad\System\Encryption;
use Automad\System\FileSystem;
use Automad\System\Server;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The Config class.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2014-2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 */
class Config {
	/**
	 * All keys that can be define as environment variable on the server.
	 */
	const ENV_VARS = array(
		'AM_ALLOWED_FILE_TYPES',
		'AM_CACHE_ENABLED',
		'AM_CACHE_LIFETIME',
		'AM_CACHE_MONITOR_DELAY',
		'AM_CURL_MAX_FILESIZE',
		'AM_DEBUG_BROWSER',
		'AM_DEBUG_ENABLED',
		'AM_DEBUG_LOG_MAX_SIZE',
		'AM_DEBUG_LOG_PATH',
		'AM_DISK_QUOTA',
		'AM_IMG_PROCESSOR',
		'AM_MAIL_FROM',
		'AM_MAIL_SMTP_PASSWORD',
		'AM_MAIL_SMTP_PORT',
		'AM_MAIL_SMTP_SERVER',
		'AM_MAIL_SMTP_USERNAME',
		'AM_MAIL_TRANSPORT',
		'AM_MAINTENANCE_MODE_ENABLED',
		'AM_MAINTENANCE_MODE_TEXT',
		'AM_MCP_SERVER_ENABLED',
		'AM_MCP_SERVER_URL',
		'AM_OPEN_BASEDIR_ENABLED',
		'AM_PACKAGE_FILTER_REGEX',
		'AM_PACKAGE_REPOSITORIES_ENABLED',
		'AM_PASSWORD_MIN_LENGTH',
		'AM_PASSWORD_REQUIRED_CHARS',
		'AM_UPLOAD_MAX_FILESIZE'
	);

	/**
	 * The configuration file.
	 */
	const FILE = AM_BASE_DIR . '/config/config.php';

	/**
	 * All config keys that are defined outside the config.php files
	 * in the server's environment are tracked here.
	 */
	public static array $envKeys = array();

	/**
	 * Cast an environment variable value. The strings "true" and "false" (case-insensitive)
	 * are cast to booleans and numeric strings are cast to floats. Other values are not modified.
	 *
	 * @param string $value
	 * @return bool|float|string
	 */
	public static function castEnvValue(string $value): bool|float|string {
		$lower = strtolower($value);

		if ($lower === 'true' || $lower === 'false') {
			return $lower === 'true';
		}

		if (is_numeric($value)) {
			return floatval($value);
		}

		return $value;
	}

	/**
	 * Initialize the main config by merging all available sources.
	 */
	public static function init(): void {
		self::fromEnv();
		// Load the encryption key after the .env file has been parsed and before reading config files.
		// That also makes sure, that the key file is read before the open_basedir restriction is applied.
		Encryption::loadKey();
		self::fromFile();
		self::fromDefaults();
	}

	/**
	 * Parse the content of an .env file. The raw scanner mode is used in order to take all values
	 * literally. That way, values can contain characters like "=", "!" or "&" without breaking
	 * the entire file and are never expanded to constants or interpolated. Like in a shell,
	 * one pair of surrounding double or single quotes is removed.
	 *
	 * @param string $content
	 * @return array<string, string>
	 */
	public static function parseEnv(string $content): array {
		$env = @parse_ini_string($content, false, INI_SCANNER_RAW);

		if (!is_array($env)) {
			return array();
		}

		$parsed = array();

		foreach ($env as $key => $value) {
			$value = strval($value);

			if (strlen($value) >= 2 && str_starts_with($value, "'") && str_ends_with($value, "'")) {
				$value = substr($value, 1, -1);
			}

			$parsed[strval($key)] = $value;
		}

		return $parsed;
	}

	/**
	 * Define constant, if not defined already.
	 *
	 * @param string $name
	 * @param mixed $value
	 */
	public static function set(string $name, mixed $value): void {
		if (!defined($name)) {
			define($name, $value);
		}
	}

	/**
	 * Define default values for all constants that are not overriden.
	 */
	private static function fromDefaults(): void {
		// First define permsissions and temp directory since they are required for logging.
		self::set('AM_PERM_DIR', 0755);
		self::set('AM_PERM_FILE', 0644);

		// Note that self::set() can't be used alone here, since its arguments are evaluated before it checks
		// whether the constant is defined. FileSystem::getTmpDir() would then always create and verify the default
		// system temp directory and throw in case it can't be made private, e.g. because another user on a shared
		// host created it first, even if a custom AM_DIR_TMP is configured to avoid exactly that.
		if (!defined('AM_DIR_TMP')) {
			self::set('AM_DIR_TMP', FileSystem::getTmpDir());
		}

		// Define debugging already here to be available when parsing the request.
		self::set('AM_DEBUG_ENABLED', false);
		self::set('AM_DEBUG_BROWSER', false);
		self::set('AM_DEBUG_LOG_PATH', AM_DIR_TMP . '/debug_log');
		self::set('AM_DEBUG_LOG_MAX_SIZE', 10000);

		// The server protocol, port and name.
		self::set('AM_SERVER', Server::getHost());

		// Set base URL for all URLs relative to the root.
		// Change this only if needed, for example when running behind a proxy.
		self::set('AM_BASE_URL', Server::getBaseUrl());

		// Change this only if needed, for example when running behind a proxy and the automatic configuration is not working.
		// Example: https://domain.com:8000/site-2 is forwarded to https://domain.com:3000/path/site-2 using a reverse proxy.
		// Both constants would then be configured as follows:
		// AM_BASE_URL = '/site-2' (the base URL that is visible to the internet outside)
		// AM_BASE_PROXY = '/path/site-2' (the base URL behind the proxy)
		self::set('AM_BASE_PROXY', Server::getProxyBaseUrl());

		// Check whether pretty URLs are enabled.
		self::set('AM_INDEX', self::getIndex());

		// Define AM_BASE_INDEX as the prefix for all page URLs.
		self::set('AM_BASE_INDEX', AM_BASE_URL . AM_INDEX);

		// An optional base protocol/domain combination for the sitemap.xml and robots.txt in case of being behind a proxy.
		// It also pins the host of the URLs in both files, which otherwise is taken from the current request.
		self::set('AM_BASE_SITEMAP', '');

		// Session cookie name salt that can be used to trigger a sign-out-all.
		self::set('AM_SESSION_COOKIE_SALT', '');

		// Define all constants which are not defined yet by the config file.
		// DIR
		self::set('AM_DIR_PAGES', '/pages');
		// Note that the shared directory is not configurable. The "/shared" path is also hardcoded in the dashboard
		// and in the server rules. The constant is only overridden in tests.
		self::set('AM_DIR_SHARED', '/shared');
		self::set('AM_DIR_PACKAGES', '/packages');
		self::set('AM_DIR_CACHE', '/cache');
		self::set('AM_DIRNAME_MAX_LEN', 60); // Max dirname length when creating/moving pages with the UI.

		// FILE
		self::set('AM_FILE_ACCOUNTS', AM_BASE_DIR . '/config/accounts.php');
		self::set('AM_FILE_UI_TRANSLATION', ''); // Base dir will be added automatically to enable external configuration.
		self::set(
			'AM_ALLOWED_FILE_TYPES',
			// Archives
			'dmg, iso, rar, tar, zip, ' .
			// Audio
			'aiff, m4a, mp3, ogg, wav, ' .
			// Graphics
			'ai, dxf, eps, gif, ico, jpg, jpeg, png, psd, svg, tga, tiff, webp, ' .
			// Video
			'avi, flv, mov, mp4, mpeg, webm, ' .
			// Other
			'css, js, md, pdf'
		);

		// PAGE
		self::set('AM_PAGE_DASHBOARD', '/dashboard');

		// FEED
		self::set('AM_FEED_ENABLED', true);
		self::set('AM_FEED_URL', '/feed');
		self::set('AM_FEED_FIELDS', '+hero, +main');

		// CACHE
		self::set('AM_CACHE_ENABLED', true);
		self::set('AM_CACHE_MONITOR_DELAY', 120);
		self::set('AM_CACHE_LIFETIME', 43200);

		// IMAGE
		self::set('AM_IMG_PROCESSOR', extension_loaded('imagick') ? Image::IMAGICK : Image::GD);
		// https://www.php.net/manual/en/function.imagejpeg.php
		self::set('AM_IMG_JPG_QUALITY', 80);
		// https://www.php.net/manual/en/function.imagepng.php
		self::set('AM_IMG_PNG_QUALITY', 9);
		// https://www.php.net/manual/en/function.imagewebp.php
		self::set('AM_IMG_WEBP_QUALITY', 80);

		// UPDATE
		self::set('AM_UPDATE_ITEMS', '/automad, /lib, /index.php');
		self::set('AM_UPDATE_TEMP', AM_BASE_DIR . AM_DIR_CACHE . '/update');

		// Packagist
		self::set('AM_PACKAGE_REGISTRY', 'https://registry.automad.org/2.0.0-alpha.43.json');

		// Only allow public packages with a matching name. Private repositories are not filtered.
		self::set('AM_PACKAGE_FILTER_REGEX', '^(automad|dahmen|revitron)/');

		// Allow installing packages from private GitHub or GitLab repositories.
		self::set('AM_PACKAGE_REPOSITORIES_ENABLED', true);

		// I18n
		self::set('AM_I18N_ENABLED', false);

		// Mail address obfuscation
		self::set('AM_MAIL_OBFUSCATION_ENABLED', true);

		// HTML minification
		self::set('AM_HTML_MINIFICATION_ENABLED', true);

		// Enable open_basedir restriction
		self::set('AM_OPEN_BASEDIR_ENABLED', true);

		// Enable maintenance mode
		// During maintenance, all content is accessible for visitors but read-only.
		// This allows for server maintenance or moving a site to another server in a safe way.
		self::set('AM_MAINTENANCE_MODE_ENABLED', false);
		self::set('AM_MAINTENANCE_MODE_TEXT', Text::get('maintenanceModeText'));

		// Mail
		self::set('AM_MAIL_TRANSPORT', MailConfig::DEFAULT_TRANSPORT);
		self::set('AM_MAIL_FROM', MailConfig::getDefaultFrom());
		self::set('AM_MAIL_SMTP_SERVER', '');
		self::set('AM_MAIL_SMTP_USERNAME', '');
		self::set('AM_MAIL_SMTP_PASSWORD', '');
		self::set('AM_MAIL_SMTP_PORT', MailConfig::DEFAULT_PORT);

		// Password requirements
		self::set('AM_PASSWORD_REQUIRED_CHARS', '@#%^~+=*$&! A-Z a-z 0-9');
		self::set('AM_PASSWORD_MIN_LENGTH', '8');

		// Disk quota in MB
		self::set('AM_DISK_QUOTA', 0);

		// Maximum size in MB for files that are uploaded using the dashboard. Use 0 to disable the limit.
		self::set('AM_UPLOAD_MAX_FILESIZE', 512);

		// Maximum size in MB for files and responses that are fetched using cURL. Use 0 to disable the limit.
		self::set('AM_CURL_MAX_FILESIZE', AM_UPLOAD_MAX_FILESIZE);

		// Disable cookie consent banner.
		self::set('AM_CONSENT_CHECK_ENABLED', true);

		// AI assistance.
		self::set('AM_AI_ASSISTANCE_ENABLED', true);
		self::set('AM_AI_ASSISTANCE_INSTRUCTIONS', '');
		self::set('AM_AI_PROVIDER_ID', '');

		// MCP server.
		self::set('AM_MCP_SERVER_ENABLED', true);
		self::set('AM_MCP_SERVER_URL', '/mcp');

		// The path where rate limiter data is stored.
		self::set('AM_LOGIN_RATE_LIMITER_PATH', AM_DIR_TMP . '/login_rate_limiter');
	}

	/**
	 * Merge settings that can be defined as environment variables with config.
	 * Note that the .env file is only meant for development.
	 *
	 * @see parseEnv()
	 * @see castEnvValue()
	 */
	private static function fromEnv(): void {
		$envFile = AM_BASE_DIR . '/.env';

		if (is_readable($envFile)) {
			foreach (self::parseEnv(strval(file_get_contents($envFile))) as $key => $value) {
				putenv("$key=$value");
			}
		}

		foreach (self::ENV_VARS as $key) {
			$value = strval(getenv($key));

			if (strlen($value)) {
				self::set($key, self::castEnvValue($value));
				self::$envKeys[] = $key;
			}
		}
	}

	/**
	 * Merge default constants with overrides that are saved in config files
	 * such as "config.php" and "config.mail.php".
	 */
	private static function fromFile(): void {
		$files = FileSystem::glob(AM_BASE_DIR . '/config/config.*');

		foreach ($files as $file) {
			// Strip filename until it is an empty string (main config)
			// or the name of the config such as "mail" (config.mail.php).
			$configName = Str::stripStart($file, AM_BASE_DIR . '/config/config');
			$configName = Str::stripEnd($configName, 'php');
			$configName = trim($configName, '.');

			foreach (ConfigFile::read($configName) as $name => $value) {
				self::set($name, $value);
			}
		}
	}

	/**
	 * Get the index filename in case pretty URLs are disabled.
	 *
	 * @return string
	 */
	private static function getIndex(): string {
		$serverSoftware = strtolower($_SERVER['SERVER_SOFTWARE'] ?? '');
		$htaccess = file_exists(AM_BASE_DIR . '/.htaccess');

		$hasPrettyUrls = (
			(strpos($serverSoftware, 'apache') !== false && $htaccess) ||
			(strpos($serverSoftware, 'litespeed') !== false && $htaccess) ||
			strpos($serverSoftware, 'nginx') !== false ||
			strpos($serverSoftware, 'caddy') !== false ||
			strpos($serverSoftware, 'frankenphp') !== false ||
			php_sapi_name() === 'cli-server'
		);

		return $hasPrettyUrls ? '' : '/index.php';
	}
}
