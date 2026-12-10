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

namespace Automad\Ai\Mcp\Schema;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The shared data schema.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 */
class SharedSchema {
	/**
	 * The shared data update schema.
	 *
	 * @return array
	 */
	public static function inputUpdate(): array {
		$optionalString = array(
			array('type' => 'string'),
			array('type' => 'null')
		);

		return array(
			'$schema' => 'https://json-schema.org/draft/2020-12/schema',
			'title' => 'Automad Shared Data Update Schema',
			'description' => 'The input schema for updating the shared data of an Automad website.',
			'type' => 'object',
			'properties' => array(
				'theme' => array(
					'anyOf' => $optionalString,
					'description' => 'The theme that is used by all pages that do not define their own theme. Use the `page_template_list` tool to get a list of available themes. Skip it in order to keep the current theme.'
				),
				'sitename' => array(
					'anyOf' => $optionalString,
					'description' => 'The name of the website. Skip it in order to keep the current name or use an empty string in order to fall back to the server name.'
				),
				'css' => array(
					'anyOf' => $optionalString,
					'description' => 'Custom CSS that is added to all pages. The CSS must be human-readable, with one declaration per line and an indentation of 2 spaces, and never be minified. It replaces the current global CSS. Skip it in order to keep the current CSS or use an empty string in order to remove it.'
				)
			)
		);
	}

	/**
	 * The output schema of the shared data.
	 *
	 * @return array
	 */
	public static function output(): array {
		return array(
			'$schema' => 'https://json-schema.org/draft/2020-12/schema',
			'title' => 'Automad Shared Data Output Schema',
			'description' => 'The shared data of the website.',
			'type' => 'object',
			'properties' => array(
				'theme' => array(
					'type' => 'string',
					'description' => 'The theme that is used by all pages that do not define their own theme.'
				),
				'sitename' => array(
					'type' => 'string',
					'description' => 'The name of the website.'
				),
				'css' => array(
					'type' => 'string',
					'description' => 'Custom CSS that is added to all pages.'
				),
				'publicationState' => array(
					'type' => 'string',
					'enum' => array('published', 'draft')
				)
			),
			'required' => array('theme', 'sitename', 'css', 'publicationState')
		);
	}
}
