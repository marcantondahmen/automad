<?php

namespace Automad\Core;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RequestTest extends TestCase {
	public static function dataForTestNegotiateResponseFormatIsSame() {
		return array(
			array('', array(), 'html'),
			array('text/markdown', array(), 'md'),
			array('text/markdown, text/html;q=0.9', array(), 'md'),
			array('text/html;q=0.5, text/markdown;q=0.8', array(), 'md'),
			array('text/html, text/markdown', array(), 'html'),
			array('text/markdown, text/html', array(), 'md'),
			array('text/markdown;q=0.5, text/html', array(), 'html'),
			array('text/markdown;q=0, */*', array(), 'html'),
			array('text/markdown, */*', array(), 'md'),
			array('text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8', array(), 'html'),
			array('text/html', array('format' => 'md'), 'md'),
			array('', array('format' => 'markdown'), 'md'),
			array('', array('md' => ''), 'md'),
			array('', array('format' => 'html'), 'html'),
			array('', array('format' => array('md')), 'html'),
			array('*/*', array(), 'md', 'curl/8.7.1'),
			array('', array(), 'md', 'curl/8.7.1'),
			array('text/html', array(), 'html', 'curl/8.7.1'),
			array('*/*', array(), 'html', 'Mozilla/5.0 (X11; Linux x86_64; rv:140.0) Gecko/20100101 Firefox/140.0')
		);
	}

	public static function dataForTestTrailingSlashRedirectIsLocal() {
		return array(
			array('/page/', '/page'),
			array('/a/b/', '/a/b'),
			array('//evil.com/', '/evil.com'),
			array('/\\evil.com/', '/evil.com'),
			array("/\t/evil.com/", '/evil.com'),
			array('///evil.com//', '/evil.com'),
			array('///', '/')
		);
	}

	#[DataProvider('dataForTestNegotiateResponseFormatIsSame')]
	public function testNegotiateResponseFormatIsSame(string $accept, array $query, string $expected, string $userAgent = '') {
		$server = $_SERVER;
		$get = $_GET;

		$_SERVER['HTTP_ACCEPT'] = $accept;
		$_SERVER['HTTP_USER_AGENT'] = $userAgent;
		$_GET = $query;

		$format = Request::negotiateResponseFormat();

		$_SERVER = $server;
		$_GET = $get;

		/** @disregard */
		$this->assertSame($expected, $format);
	}

	#[DataProvider('dataForTestTrailingSlashRedirectIsLocal')]
	public function testTrailingSlashRedirectIsLocal(string $request, string $expected) {
		$url = Request::trailingSlashRedirect($request);

		/** @disregard */
		$this->assertEquals(AM_BASE_INDEX . $expected, $url);
		/** @disregard */
		$this->assertFalse(str_starts_with($url, '//'));
		/** @disregard */
		$this->assertFalse(str_starts_with($url, '/\\'));
	}
}
