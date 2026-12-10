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

use Automad\Ai\Mcp\Schema\PageSchema;
use Automad\Ai\Mcp\Transformer\PageIdTransformer;
use Automad\Ai\Mcp\Transformer\PageTransformer;
use Automad\Ai\Mcp\Validator\TemplateValidator;
use Automad\Core\Automad;
use Automad\Core\Blocks;
use Automad\Core\Cache;
use Automad\Models\Page;
use Automad\System\Fields;
use Automad\System\ThemeCollection;
use Mcp\Exception\ToolCallException;
use Mcp\Schema\ToolAnnotations;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The page create tool.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 */
class PageCreate extends AbstractTool {
	/**
	 * The tool's behavioral hints for clients (read-only, destructive, idempotent, open-world).
	 *
	 * @return ToolAnnotations|null
	 */
	public function getAnnotations(): ToolAnnotations|null {
		return new ToolAnnotations(
			readOnlyHint: false,
			destructiveHint: false,
			idempotentHint: false,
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
			Create a new Automad page.

			Before creating the page:

			1. Use the `page_tree` tool and select the page that should be the parent that 
			   contains the new page. Use the `id` property of that parent page for the `parent` field.
			2. Use the `page_template_list` tool and select an appropriate installed `template` and the related `theme`.
			3. Inspect the selected template's available content fields and their descriptions.
			4. Place the page's primary content in the field that is intended for the main content. 
			   Use other fields such as hero or footer only when appropriate.
			5. Use only fields provided by the selected template.
			6. Use the available block types defined by the input schema to construct the page content.

			The `parent`, `title`, `template`, and `theme` properties are required. Content fields are template-specific 
			and are provided through the `content` property.

			`templates` belong to `themes` and always go together. Use the `page_template_list` tool to find templates and their themes.

			The `tags` field is used to tag a page with some common labels. Pages that share tags are considered "related".
			Use the `tag_list` tool to get a list of all existing tags that are used across pages. Always reuse
			existing tags as values here when possible, since only an identical tag makes pages related. Only use
			new tags if no similar existing tag can be found.

			Do not add any `<h1>` tag with the page title. The title is already handled by the `title` property
			and must not be added as part of the `content` field.

			Example: create a page "Team" below /about with one heading and one paragraph. The 
			heading will be automatically created with the `title`. 
			{
				"parent": "/about",
				"title": "Team",
				"template": "page_sidebar",
				"theme": "automad/standard-lite",
				"content": {
					"+main": [
						{"type": "paragraph", "data": {"text": "Meet the people behind the project."}}
					]
				}
			}

			Images that should be displayed in `image`, `gallery` or `imageSlideshow` blocks and that are not
			attached to a page yet can not be linked by file name when creating the page, since the page
			does not exist yet. Create the page first, then use the `file_import` tool with the `id` of the
			new page for each image and finally use the `page_update` tool in order to set the returned `link`
			values in the blocks. Remote image URLs can also be linked directly, but those images are not
			imported into the page.

			Blocks can be styled with custom CSS classes. Set the `attributes.class` property of a block and define
			the rules for that class in the `css` property, which is only added to this page. Use the global `css` of
			the `shared_update` tool instead for rules that are used on multiple pages. The `attributes.id` property
			is the HTML id of a block, for example for anchor links. It is not related to the `id` of the block itself.

			New pages are saved as drafts. Use the `page_publish` tool in order to make a page
			publicly visible. This step allows the user to review a new page before going live.
			Ask the user for confirmation before publishing a new page.

			This tool returns the newly created page data.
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
			string $parent,
			string $title,
			string $template,
			string $theme,
			string|false $date = '',
			bool $private = false,
			bool $hidden = false,
			array $tags = array(),
			array $content = array(),
			string $css = ''
		) {
			$parent = (new PageIdTransformer())->fromInput($parent);
			$Automad = Automad::fromCache();
			$Parent = $Automad->getPage($parent);
			$PageTransformer = new PageTransformer($Automad);

			if (!$Parent) {
				throw new ToolCallException("Parent page [$parent] not found.");
			}

			TemplateValidator::fromThemeCollection(new ThemeCollection())->assertValid($theme, $template);

			$data = array_map(
				fn ($blocks): array => array('blocks' => Blocks::fromAgent($blocks)),
				$content
			);

			// An empty date would override the default date that is the current time.
			// Only an explicit `false` creates a page without a date.
			if ($date === false) {
				$data[Fields::DATE] = '';
			} elseif ($date !== '') {
				$data[Fields::DATE] = $date;
			}

			$data[Fields::HIDDEN] = $hidden;
			$data[Fields::TAGS] = join(', ', $tags);
			$data[Fields::CUSTOM_CSS] = $css;

			$Page = Page::add($Parent, $title, "$theme/$template", $private, $data);

			if (!$Page) {
				throw new ToolCallException('The new page was not created.');
			}

			Cache::clear();

			return $PageTransformer->toAgent($Page);
		};
	}

	/**
	 * The tool's input schema.
	 *
	 * @return array|null
	 */
	public function getInputSchema(): array|null {
		return PageSchema::inputCreate();
	}

	/**
	 * The tool's name, as used by MCP clients to call it.
	 *
	 * @return string
	 */
	public function getName(): string {
		return 'page_create';
	}

	/**
	 * The tool's output schema.
	 *
	 * @return array|null
	 */
	public function getOutputSchema(): array|null {
		return PageSchema::outputCreate();
	}

	/**
	 * The tool's human-readable title.
	 *
	 * @return string
	 */
	public function getTitle(): string {
		return 'Page: Create';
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
