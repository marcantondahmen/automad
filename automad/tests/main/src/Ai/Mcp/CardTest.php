<?php

namespace Automad\Ai\Mcp;

use PHPUnit\Framework\TestCase;

class CardTest extends TestCase {
	public function testCatalogIsSame() {
		/** @disregard */
		$this->assertSame(
			array(
				'specVersion' => '0.9',
				'entries' => array(
					array(
						'identifier' => 'urn:air:localhost:automad:mcp',
						'type' => 'application/mcp-server-card+json',
						'url' => 'http://localhost/index.php/mcp/server-card'
					)
				)
			),
			Card::catalog()
		);
	}

	public function testGetIsValid() {
		$card = Card::get();

		/** @disregard */
		$this->assertMatchesRegularExpression('#^[a-zA-Z0-9.-]+/[a-zA-Z0-9._-]+$#', $card['name']);
		/** @disregard */
		$this->assertSame('localhost/automad', $card['name']);
		/** @disregard */
		$this->assertSame(AM_VERSION, $card['version']);
		/** @disregard */
		$this->assertSame('Automad (localhost)', $card['title']);
		/** @disregard */
		$this->assertLessThanOrEqual(100, strlen($card['description']));
	}

	public function testGetRemote() {
		$remote = Card::get()['remotes'][0];

		/** @disregard */
		$this->assertSame('streamable-http', $remote['type']);
		/** @disregard */
		$this->assertSame(AM_SERVER . AM_BASE_INDEX . AM_MCP_SERVER_URL, $remote['url']);
		/** @disregard */
		$this->assertFalse($remote['headers'][0]['isRequired']);
		/** @disregard */
		$this->assertSame(
			array('2024-11-05', '2025-03-26', '2025-06-18', '2025-11-25', '2026-07-28'),
			$remote['supportedProtocolVersions']
		);
	}

	public function testHtmlContent() {
		$html = Card::html();
		$card = Card::get();

		/** @disregard */
		$this->assertStringStartsWith('<!DOCTYPE html>', $html);
		/** @disregard */
		$this->assertStringContainsString(htmlspecialchars($card['title'], ENT_QUOTES), $html);
		/** @disregard */
		$this->assertStringContainsString(htmlspecialchars($card['remotes'][0]['url'], ENT_QUOTES), $html);
		/** @disregard */
		$this->assertStringContainsString('/mcp/server-card', $html);
	}
}
