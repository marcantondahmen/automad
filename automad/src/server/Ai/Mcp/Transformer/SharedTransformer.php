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

namespace Automad\Ai\Mcp\Transformer;

use Automad\Models\Shared;
use Automad\System\Fields;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The transformer class for shared data.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 */
class SharedTransformer {
	/**
	 * Transform shared data into an agent optimized representation.
	 *
	 * @param Shared $Shared
	 * @return array
	 */
	public function toAgent(Shared $Shared): array {
		return array(
			'theme' => $Shared->get(Fields::THEME),
			'sitename' => $Shared->get(Fields::SITENAME),
			'css' => $Shared->get(Fields::CUSTOM_CSS),
			'publicationState' => $Shared->publicationState
		);
	}

	/**
	 * Update shared data with incoming agent data.
	 *
	 * All values are optional. A value that is `null` keeps the current value.
	 * All fields that are not exposed to agents are kept as they are.
	 *
	 * @param array $data
	 * @param string|null $theme
	 * @param string|null $sitename
	 * @param string|null $css
	 * @return array
	 */
	public function updateFromAgent(
		array $data,
		?string $theme = null,
		?string $sitename = null,
		?string $css = null
	): array {
		$updates = array(
			Fields::THEME => $theme,
			Fields::SITENAME => $sitename,
			Fields::CUSTOM_CSS => $css
		);

		return array_merge($data, array_filter($updates, fn (?string $value): bool => $value !== null));
	}
}
