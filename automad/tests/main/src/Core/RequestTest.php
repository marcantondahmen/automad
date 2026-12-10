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
			array('*/*', array(), 'html')
		);
	}

	public static function dataForTestPageIsSame() {
		return array(
			array('/', '/'),
			array('/blog/my-page.html', '/blog/my-page.html'),
			array('/"><b>page', '/bpage'),
			array("/blog'/<i>page", '/blog/ipage')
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
	public function testNegotiateResponseFormatIsSame(string $accept, array $query, string $expected) {
		$server = $_SERVER;
		$get = $_GET;

		$_SERVER['HTTP_ACCEPT'] = $accept;
		$_GET = $query;

		$format = Request::negotiateResponseFormat();

		$_SERVER = $server;
		$_GET = $get;

		/** @disregard */
		$this->assertSame($expected, $format);
	}

	#[DataProvider('dataForTestPageIsSame')]
	public function testPageIsSame(string $path, string $expected) {
		$server = $_SERVER;

		$_SERVER['QUERY_STRING'] = '';
		$_SERVER['PATH_INFO'] = $path;

		$page = Request::page();

		$_SERVER = $server;

		/** @disregard */
		$this->assertSame($expected, $page);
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
