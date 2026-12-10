<?php

namespace Automad\Ai\Mcp\Transformer;

use Automad\Models\Shared;
use Automad\System\Fields;
use PHPUnit\Framework\TestCase;

class SharedTransformerTest extends TestCase {
	public function testToAgent() {
		/** @disregard */
		$this->assertSame(
			array(
				'theme' => 'automad/standard-v1/light',
				'sitename' => 'My Test Site',
				'css' => 'custom css',
				'publicationState' => 'published'
			),
			(new SharedTransformer())->toAgent(new Shared())
		);
	}

	public function testUpdateFromAgent() {
		$SharedTransformer = new SharedTransformer();
		$data = array(
			Fields::THEME => 'theme',
			Fields::SITENAME => 'Site',
			Fields::CUSTOM_CSS => '.a {}',
			Fields::CUSTOM_JS_HEAD => 'js',
			'custom' => 'value'
		);

		/** @disregard */
		$this->assertSame($data, $SharedTransformer->updateFromAgent($data));

		/** @disregard */
		$this->assertSame(
			array(...$data, Fields::SITENAME => 'New', Fields::CUSTOM_CSS => ''),
			$SharedTransformer->updateFromAgent($data, sitename: 'New', css: '')
		);

		/** @disregard */
		$this->assertSame(
			array(...$data, Fields::THEME => 'new-theme'),
			$SharedTransformer->updateFromAgent($data, theme: 'new-theme')
		);
	}
}
