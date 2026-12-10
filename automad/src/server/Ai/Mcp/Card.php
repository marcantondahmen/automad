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

namespace Automad\Ai\Mcp;

use Automad\System\Asset;
use Mcp\Schema\Enum\ProtocolVersion;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The MCP server card. Provides the card data as described in SEP-2127 and the AI catalog that links to it
 * for MCP clients and a self-contained, human readable HTML representation for browsers.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 *
 * @see https://modelcontextprotocol.io/seps/2127-mcp-server-cards
 * @see https://github.com/Agent-Card/ai-catalog
 */
class Card {
	/**
	 * The path of the AI catalog.
	 */
	public const CATALOG_PATH = '/.well-known/ai-catalog.json';

	/**
	 * The media type of the AI catalog.
	 */
	public const CATALOG_TYPE = 'application/ai-catalog+json';

	/**
	 * The path of the JSON server card.
	 */
	public const JSON_PATH = AM_MCP_SERVER_URL . '/server-card';

	/**
	 * The media type of the JSON server card.
	 */
	public const JSON_TYPE = 'application/mcp-server-card+json';

	/**
	 * The system monospace font stack used on the HTML card.
	 */
	private const FONT_STACK = 'ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace';

	/**
	 * Build the AI catalog data that is used to find the server card.
	 *
	 * @return array
	 */
	public static function catalog(): array {
		list($namespace, $name) = explode('/', Server::getId());
		$host = join('.', array_reverse(explode('.', $namespace)));

		return array(
			'specVersion' => '0.9',
			'entries' => array(
				array(
					'identifier' => "urn:air:$host:$name:mcp",
					'type' => self::JSON_TYPE,
					'url' => AM_SERVER . AM_BASE_INDEX . self::JSON_PATH
				)
			)
		);
	}

	/**
	 * Build the server card data.
	 *
	 * @return array
	 */
	public static function get(): array {
		return array(
			'$schema' => 'https://static.modelcontextprotocol.io/schemas/v1/server-card.schema.json',
			'name' => Server::getId(),
			'version' => AM_VERSION,
			'title' => Server::getTitle(),
			'description' => 'Read, search and manage the content of this website.',
			'websiteUrl' => AM_SERVER . AM_BASE_INDEX . '/',
			'remotes' => array(
				array(
					'type' => 'streamable-http',
					'url' => AM_SERVER . AM_BASE_INDEX . AM_MCP_SERVER_URL,
					'headers' => array(
						array(
							'name' => 'Authorization',
							'description' => 'An access token in the format "Bearer <token>". Public tools work without a token.',
							'isRequired' => false,
							'isSecret' => true
						)
					),
					'supportedProtocolVersions' => array_column(
						array(...ProtocolVersion::handshakeVersions(), ProtocolVersion::V2026_07_28),
						'value'
					)
				)
			)
		);
	}

	/**
	 * Render the server card as a fully self-contained HTML page for humans.
	 * All CSS is inlined in the head and no external assets are required.
	 *
	 * @return string
	 */
	public static function html(): string {
		$card = self::get();
		$remote = $card['remotes'][0];
		$serverName = Server::getName();
		$title = self::escape($card['title']);
		$name = self::escape($card['name']);
		$version = self::escape($card['version']);
		$protocol = self::escape(join(', ', $remote['supportedProtocolVersions']));
		$transport = self::escape($remote['type']);
		$endpoint = self::escape($remote['url']);
		$jsonUrl = self::escape(AM_SERVER . AM_BASE_INDEX . self::JSON_PATH);
		$font = self::FONT_STACK;

		$cliSnippet = self::escape(
			'claude mcp add --transport http \ ' . "\n  " .
				$serverName . " \ \n  " .
				$remote['url'] . " \ \n  " .
				'--header "Authorization: Bearer <token>"'
		);

		$jsonSnippet = self::escape(
			str_replace('    ', '  ', strval(json_encode(
				array(
					'mcpServers' => array(
						$serverName => array(
							'type' => 'http',
							'url' => $remote['url'],
							'headers' => array('Authorization' => 'Bearer <token>')
						)
					)
				),
				JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
			)))
		);

		$favicons = Asset::favicons();
		$styles = Asset::css('dist/build/mcp/index.css');

		return <<< HTML
			<!DOCTYPE html>
			<html lang="en">
				<head>
					<meta charset="utf-8">
					<meta name="viewport" content="width=device-width, initial-scale=1">
					<meta name="robots" content="noindex">
					<title>MCP Server | Automad</title>
					$favicons
					$styles
				</head>
				<body>
					<main>
						<h1>MCP Server</h1>
						<div>
							<span class="badge"><span>●</span> $title</span>
						</div>
						<p>
							This is a Model Context Protocol (MCP) endpoint.
							It is meant to be used by an MCP client and not by a web browser.
						</p>

						<hr>
						<h2>Server</h2>
						<dl>
							<dt>name</dt>
							<dd>$name</dd>
							<dt>version</dt>
							<dd>$version</dd>
							<dt>protocol</dt>
							<dd>$protocol</dd>
							<dt>transport</dt>
							<dd>$transport</dd>
							<dt>endpoint</dt>
							<dd>$endpoint</dd>
							<dt>capabilities</dt>
							<dd>tools</dd>
						</dl>

						<hr>
						<h2>Authentication</h2>
						<p>
							Public tools are available without authentication.
							To get access to all tools, send an access token using the bearer scheme
							in the <code>Authorization</code> header.
							Access tokens can be created in the dashboard.
						</p>

						<hr>
						<h2>Connect</h2>
						<p>Add the server to Claude Code:</p>
						<pre><code>$cliSnippet</code></pre>
						<p>Or add it to the <code>.mcp.json</code> of a project:</p>
						<pre><code>$jsonSnippet</code></pre>

						<hr>
						<h2>Server card</h2>
						<p><a href="$jsonUrl">$jsonUrl</a></p>
					</main>
				</body>
			</html>
			HTML;
	}

	/**
	 * Escape a value for the use in HTML.
	 *
	 * @param string $value
	 * @return string
	 */
	private static function escape(string $value): string {
		return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
	}
}
