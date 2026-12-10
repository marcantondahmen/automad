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

namespace Automad\Ai\Mcp\Tools;

use Automad\Ai\Mcp\Schema\SharedSchema;
use Automad\Ai\Mcp\Transformer\SharedTransformer;
use Automad\Api\EditLock;
use Automad\Core\Messenger;
use Automad\Models\Shared;
use Automad\Stores\DataStore;
use Automad\Stores\PublicationState;
use Automad\System\ThemeCollection;
use Mcp\Exception\ToolCallException;
use Mcp\Schema\ToolAnnotations;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The shared data update tool.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 */
class SharedUpdate extends AbstractTool {
	/**
	 * The tool's behavioral hints for clients (read-only, destructive, idempotent, open-world).
	 *
	 * @return ToolAnnotations|null
	 */
	public function getAnnotations(): ToolAnnotations|null {
		return new ToolAnnotations(
			readOnlyHint: false,
			destructiveHint: true,
			idempotentHint: true,
			openWorldHint: false
		);
	}

	/**
	 * The tool's description.
	 *
	 * @return string
	 */
	public function getDescription(): string {
		return <<< TXT
			Update the shared data that is used by all pages of the site.

			Changes affect the whole site. In order to only change a single page, use
			the `theme` and `css` properties of the `page_update` tool instead.

			Properties that are omitted or `null` keep their current value.

			- `theme`: the theme of all pages that do not define their own theme. Note that those
			  pages can only be displayed if the theme includes the templates they use.
			- `sitename`: the name of the site
			- `css`: the global custom CSS that is added to all pages. It replaces the whole global CSS.
			  Use the `shared_read` tool first and include the rules that should be kept.
			  Classes that are defined here can be assigned to blocks by using the
			  `attributes.class` property of a block in the `page_create` and `page_update` tools.

			Note that updates will be saved as drafts. Use the `shared_publish` tool in order to
			make changes publicly visible. This step allows the user to review the changes before
			going live. Ask the user first before publishing.

			This tool returns the updated shared data.
			TXT;
	}

	/**
	 * The tool's main handler. Its parameters are reflected on to derive the tool's input schema
	 * and to map incoming call arguments by name.
	 *
	 * @return callable
	 */
	public function getHandler(): callable {
		return function (
			?string $theme = null,
			?string $sitename = null,
			?string $css = null
		) {
			$ThemeCollection = new ThemeCollection();

			// An empty or missing theme would break the whole site.
			if ($theme !== null && !$ThemeCollection->getThemeByKey($theme)) {
				$themes = join(', ', array_map(fn (string $t): string => "`$t`", array_keys($ThemeCollection->getThemes())));

				throw new ToolCallException("Theme [$theme] not found. Available themes: $themes.");
			}

			$SharedTransformer = new SharedTransformer();
			$Messenger = new Messenger();

			// Saving replaces the whole draft, therefore the current data has to be included.
			$data = $SharedTransformer->updateFromAgent(
				(new DataStore())->getState(PublicationState::DRAFT) ?? array(),
				$theme,
				$sitename,
				$css
			);

			(new Shared())->save($data, $Messenger);

			if ($Messenger->getError()) {
				throw new ToolCallException($Messenger->getError());
			}

			// See also automad/src/client/admin/components/Forms/Form.ts
			// in order to match the lock handle style.
			EditLock::set('shared', 'mcp');

			return $SharedTransformer->toAgent(new Shared());
		};
	}

	/**
	 * The tool's input schema.
	 *
	 * @return array|null
	 */
	public function getInputSchema(): array|null {
		return SharedSchema::inputUpdate();
	}

	/**
	 * The tool's name, as used by MCP clients to call it.
	 *
	 * @return string
	 */
	public function getName(): string {
		return 'shared_update';
	}

	/**
	 * The tool's output schema.
	 *
	 * @return array|null
	 */
	public function getOutputSchema(): array|null {
		return SharedSchema::output();
	}

	/**
	 * The tool's human-readable title.
	 *
	 * @return string
	 */
	public function getTitle(): string {
		return 'Shared: Update';
	}

	/**
	 * Return true in order to make the tool private.
	 *
	 * @return bool
	 */
	public static function requiresAuth(): bool {
		return true;
	}
}
