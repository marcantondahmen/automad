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

namespace Automad\Admin;

use Automad\Ai\Assistance\ProviderCollection;
use Automad\Ai\Mcp\Card;
use Automad\Ai\Mcp\Server;
use Automad\Auth\Token\AccessTokenConfig;
use Automad\Auth\User;
use Automad\Core\Automad;
use Automad\Core\Cache;
use Automad\Core\Parse;
use Automad\Models\MailConfig;
use Automad\Models\UserCollection;
use Automad\System\Fields;
use Automad\System\FileUtils;
use Automad\System\PackageCollection;
use Automad\System\Theme;
use Automad\System\ThemeCollection;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The State class contains all functionality to create the application state.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2023-2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 */
class State {
	/**
	 * The state data.
	 */
	private array $data;

	/**
	 * The constructor
	 */
	public function __construct() {
		$this->data = $this->create();
	}

	/**
	 * Return the current state array.
	 *
	 * @return array the state array
	 */
	public function get(): array {
		return $this->data;
	}

	/**
	 * Create a fresh state.
	 *
	 * @return array the state data
	 */
	private function create(): array {
		$Automad = Automad::fromCache();
		$ProviderCollection = new ProviderCollection();
		$UserCollection = new UserCollection();
		$ThemeCollection = new ThemeCollection();
		$themes = $ThemeCollection->getThemes();
		$Cache = new Cache();
		$MailConfig = new MailConfig();
		$AccessTokenConfig = AccessTokenConfig::load();
		$Automad->Pagelist->config(array('excludeHidden' => false));
		$User = User::getCurrent();

		$data = array(
			'allowedFileTypes' => FileUtils::allowedFileTypes(),
			'uploadMaxFilesize' => AM_UPLOAD_MAX_FILESIZE,
			'contentFields' => $this->getContentFields($themes),
			'mainTheme' => $Automad->Shared->get(Fields::THEME),
			'pages' => $Automad->getNavigationMetaData(),
			'siteMTime' => date(DATE_ATOM, $Cache->getSiteMTime()),
			'sitename' => $Automad->Shared->get(Fields::SITENAME),
			'sharedPublicationState' => $Automad->Shared->publicationState,
			'componentsPublicationState' => $Automad->ComponentCollection->publicationState,
			'components' => $Automad->ComponentCollection->get(),
			'files' => array(
				'pagelist' => PackageCollection::getPackagesDirectoryPagelistTemplates(),
				'filelist' => PackageCollection::getPackagesDirectoryFilelistTemplates(),
				'snippets' => PackageCollection::getPackagesDirectorySnippets(),
			),
			'system' => array(
				'accessTokens' => array(
					'count' => count($AccessTokenConfig->tokens)
				),
				'aiAssistance' => array(
					'enabled' => AM_AI_ASSISTANCE_ENABLED,
					'instructions' => AM_AI_ASSISTANCE_INSTRUCTIONS,
					'activeProviderId' => AM_AI_PROVIDER_ID,
					'providers' => $ProviderCollection->getPublicDetails()
				),
				'cache' => array(
					'enabled' => AM_CACHE_ENABLED,
					'lifetime' => AM_CACHE_LIFETIME,
					'monitorDelay' => AM_CACHE_MONITOR_DELAY
				),
				'debug' => array(
					'enabled' => AM_DEBUG_ENABLED,
					'browser' => AM_DEBUG_BROWSER
				),
				'feed' => array(
					'enabled' => AM_FEED_ENABLED,
					'fields' => Parse::csv(AM_FEED_FIELDS),
					'url' => AM_SERVER . AM_BASE_INDEX . AM_FEED_URL
				),
				'i18n' => AM_I18N_ENABLED,
				'mail' => array(
					'transport' => $MailConfig->transport,
					'from' => $MailConfig->from,
					'fromDefault' => $MailConfig->getDefaultFrom(),
					'smtpServer' => $MailConfig->smtpServer,
					'smtpUsername' => $MailConfig->smtpUsername,
					'smtpPort' => $MailConfig->smtpPort,
					'smtpPasswordIsSet' => strlen($MailConfig->smtpPassword) > 0
				),
				'mcp' => array(
					'enabled' => AM_MCP_SERVER_ENABLED,
					'name' => Server::getName(),
					'serverCardUrl' => AM_SERVER . AM_BASE_INDEX . Card::JSON_PATH,
					'url' => AM_SERVER . AM_BASE_INDEX . AM_MCP_SERVER_URL
				),
				'translation' => AM_FILE_UI_TRANSLATION,
				'users'=> array_values($UserCollection->getCollection())
			),
			'tags' => $Automad->Pagelist->getTags(),
			'themes' => $themes,
			'user' =>  array(
				'name' => $User->name ?? '',
				'email' => $User->email ?? '',
				'totpIsConfigured' => !empty($User) ? $User->totpIsConfigured() : false
			)
		);

		return $data;
	}

	/**
	 * Get all relevant text based fields from all themes.
	 *
	 * @param array<int, Theme> $themes
	 * @return array the fields array
	 */
	private function getContentFields(array $themes): array {
		$fields = array();

		foreach ($themes as $Theme) {
			foreach ($Theme->templates as $file) {
				$fields = array_merge($fields, Fields::inTemplate($file));
			}
		}

		$fields = array_unique($fields);
		$fields = array_filter($fields, function ($field) {
			return preg_match('/^(\+|text)/', $field);
		});

		return array_values($fields);
	}
}
