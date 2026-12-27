<?php

namespace Automad\System;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PackageTest extends TestCase {
	public static function dataForTestIsAllowedPackageName(): array {
		return array(
			array('automad/standard-lite', true),
			array('dahmen/package', true),
			array('revitron/package', true),
			array('vendor/package', false),
			array('automad-other/package', false),
			array('automad/package --dev', false)
		);
	}

	public static function dataForTestIsValidPackageNameRejectsShellAndOptionInput(): array {
		return array(
			array('automad/standard-lite', true),
			array('vendor/my-package.name', true),
			array('a/b; rm -rf /', false),
			array('a/b && x', false),
			array('--help', false),
			array('a/b --dev', false),
			array('a b/c', false),
			array('$(x)/y', false),
			array('vendor', false)
		);
	}

	#[DataProvider('dataForTestIsAllowedPackageName')]
	public function testIsAllowedPackageName(string $name, bool $expected): void {
		/** @disregard */
		$this->assertSame($expected, Package::isAllowedPackageName($name));
	}

	#[DataProvider('dataForTestIsValidPackageNameRejectsShellAndOptionInput')]
	public function testIsValidPackageNameRejectsShellAndOptionInput(string $name, bool $expected): void {
		/** @disregard */
		$this->assertSame($expected, Package::isValidPackageName($name));
	}
}
