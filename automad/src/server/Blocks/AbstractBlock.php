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
 * Copyright (c) 2021-2026 by Marc Anton Dahmen
 * https://marcdahmen.de
 *
 * See LICENSE.md for license information.
 */

namespace Automad\Blocks;

use Automad\Blocks\Schema\AgentFieldSchema;
use Automad\Blocks\Utils\Id;
use Automad\Core\Automad;
use Automad\Core\Blocks;
use Automad\Models\ComponentCollection;

defined('AUTOMAD') or die('Direct access not permitted!');

/**
 * The abstract base block.
 *
 * @author Marc Anton Dahmen
 * @copyright Copyright (c) 2021-2026 by Marc Anton Dahmen - https://marcdahmen.de
 * @license See LICENSE.md for license information
 *
 * @psalm-type Tunes = array{
 *		id: string,
 *		className: string,
 *		layout: array|null,
 *		spacing: array{
 *			top?: string,
 *			right?: string,
 *			bottom?: string,
 *			left?: string
 *		}
 *	}
 *
 * @psalm-type BlockData = array{
 *		id: string,
 *		type: string,
 *		data: array,
 *		tunes: Tunes
 *	}
 *
 * @psalm-type AgentSchema = array{
 *		width?: AgentFieldSchema,
 *		stretched?: AgentFieldSchema,
 *		attributes?: array{
 *			type: 'object',
 *			description: string,
 *			properties: array<string, AgentFieldSchema>,
 *			additionalProperties: false
 *		},
 *		data?: array{
 *			type: 'object',
 *			properties: array<string, AgentFieldSchema>,
 *			additionalProperties: false,
 *			required?: string[]
 *		}
 *	}
 */
abstract class AbstractBlock {
	/**
	 * Convert agent-provided data into the Editor.js block data structure.
	 * Exsisting block data that is not exposed to MCP will be merged
	 * with incoming updates.
	 *
	 * @param array $data
	 * @param BlockData|null $savedBlock
	 * @return BlockData|null
	 */
	public static function fromAgent(array $data, ?array $savedBlock = null): array|null {
		if (empty($data['type'])) {
			return null;
		}

		$savedBlock = $savedBlock ?? array();

		/** @var BlockData */
		$block = array(
			'id' => $data['id'] ?? Id::generate(),
			'type' => $data['type'],
			'data' => $savedBlock['data'] ?? array(),
			'tunes' => static::hasTunes() ? self::tunesFromAgent($data, $savedBlock['tunes'] ?? array()) : array()
		);

		$schema = static::agentDataSchema();

		foreach (($data['data'] ?? array()) as $key => $value) {
			if (isset($schema[$key])) {
				$fieldSchema = $schema[$key];

				if ($fieldSchema->hasBlocks === true) {
					$savedChildren = $savedBlock['data']['content']['blocks'] ?? array();

					$value = array('blocks' => Blocks::fromAgent($value, $savedChildren));
				}
			}

			$block['data'][$key] = $value;
		}

		return $block;
	}

	/**
	 * Return the JSON schema describing the block's data shape for AI agents.
	 *
	 * @return AgentSchema
	 */
	public static function getAgentSchema(): array {
		$properties = array();

		if (static::hasTunes()) {
			$properties['width'] = new AgentFieldSchema(
				'string',
				<<< TXT
					The block width as a fraction in the form of 1/2. 
					This property is only used when the block is located inside a layoutSection block.
					Skip this in order to use the default theme defined width.
					TXT,
				true,
				array('1/4', '1/3', '1/2', '2/3', '3/4', '1/1')
			);

			if (static::isStretchable()) {
				$properties['stretched'] = new AgentFieldSchema(
					'boolean',
					'If true the section will be stretched to the full width.',
					true
				);
			}

			$properties['attributes'] = array(
				'type' => 'object',
				'description' => 'HTML attributes of the block. Omitted ones keep their value, an empty string removes them.',
				'properties' => array(
					'class' => new AgentFieldSchema('string', 'Space-separated CSS classes.', true),
					'id' => new AgentFieldSchema('string', 'The unique HTML id. Not related to the block ID.', true)
				),
				'additionalProperties' => false
			);
		}

		$dataSchema = static::agentDataSchema();

		if (!empty($dataSchema)) {
			$required = static::getRequiredFromAgentDataSchema();

			$properties['data'] = array(
				'type' => 'object',
				'properties' => $dataSchema,
				'additionalProperties' => false
			);

			if (!empty($required)) {
				$properties['data']['required'] = $required;
			}
		}

		return $properties;
	}

	/**
	 * The block description.
	 */
	abstract public static function getDescription(): string;

	/**
	 * Render a paragraph block.
	 *
	 * @param BlockData $block
	 * @param Automad $Automad
	 * @return string the rendered HTML
	 */
	abstract public static function render(array $block, Automad $Automad): string;

	/**
	 * Search and replace inside a block.
	 *
	 * @param BlockData $block
	 * @param ComponentCollection $ComponentCollection
	 * @param string $searchRegex
	 * @param string $replace
	 * @param bool $replaceInPublishedComponent
	 * @return BlockData
	 */
	abstract public static function replace(
		array $block,
		ComponentCollection $ComponentCollection,
		string $searchRegex,
		string $replace,
		bool $replaceInPublishedComponent
	): array;

	/**
	 * Convert block data into an agent-optimized representation.
	 *
	 * @param BlockData $block
	 * @param ComponentCollection $ComponentCollection
	 * @return array
	 */
	public static function toAgent(array $block, ComponentCollection $ComponentCollection): array {
		$data = array('id' => $block['id'], 'type' => $block['type']);

		if (static::hasTunes()) {
			$width = $block['tunes']['layout']['width'] ?? '';

			if ($width) {
				$data['width'] = $width;
			}

			if (static::isStretchable()) {
				$stretched = $block['tunes']['layout']['stretched'] ?? false;

				if ($stretched) {
					$data['stretched'] = $stretched;
				}
			}

			$attributes = array_filter(array(
				'class' => $block['tunes']['className'] ?? '',
				'id' => $block['tunes']['id'] ?? ''
			), 'strlen');

			if (!empty($attributes)) {
				$data['attributes'] = $attributes;
			}
		}

		$dataValues = array();

		foreach (static::agentDataSchema() as $key => $fieldSchema) {
			$value = self::getAgentValue($fieldSchema, $block, $key, $ComponentCollection);

			if (!is_null($value)) {
				$dataValues[$key] = $value;
			}
		}

		if (!empty($dataValues)) {
			$data['data'] = $dataValues;
		}

		return $data;
	}

	/**
	 * Return a markdown representation of a block that is optimized for agents and LLMs.
	 *
	 * @param BlockData $block
	 * @param Automad $Automad
	 * @return string
	 */
	abstract public static function toMarkdown(array $block, Automad $Automad): string;

	/**
	 * Return a searchable string representation of a block.
	 *
	 * @param BlockData $block
	 * @param ComponentCollection $ComponentCollection
	 * @return string
	 */
	abstract public static function toString(array $block, ComponentCollection $ComponentCollection): string;

	/**
	 * The collection of data fields that are passed on too the schema.
	 *
	 * @return array<string, AgentFieldSchema>
	 */
	protected static function agentDataSchema(): array {
		return array();
	}

	/**
	 * Defines whether a block has tunes, such as the layout, a class or an id.
	 *
	 * @return bool
	 */
	protected static function hasTunes(): bool {
		return true;
	}

	/**
	 * Defines whether a block can be stretched.
	 *
	 * @return bool
	 */
	protected static function isStretchable(): bool {
		return false;
	}

	/**
	 * Get a block value by name according to schema.
	 *
	 * @param AgentFieldSchema $schema
	 * @param BlockData $block
	 * @param string $key
	 * @param ComponentCollection $ComponentCollection
	 * @return mixed
	 */
	private static function getAgentValue(AgentFieldSchema $schema, array $block, string $key, ComponentCollection $ComponentCollection): mixed {
		$value = $schema->hasBlocks
			? Blocks::toAgent(
				$block['data']['content']['blocks'] ?? array(),
				$ComponentCollection
			)
			: ($block['data'][$key] ?? $schema->getDefault());

		// Empty values of optional fields are skipped in order to keep the output small.
		// Required fields always have to be part of the output, even when they are empty,
		// since the agent output must be valid input for the update schema, where those fields are required.
		if (!$value && $schema->optional) {
			$value = null;
		}

		return $value;
	}

	/**
	 * Get the properties that are required for a block.
	 *
	 * @return string[]
	 */
	private static function getRequiredFromAgentDataSchema(): array {
		$required = array();

		foreach (static::agentDataSchema() as $key => $prop) {
			if (!$prop->optional) {
				$required[] = $key;
			}
		}

		return $required;
	}

	/**
	 * Merge the layout and the attributes provided by an agent into the saved tunes.
	 *
	 * @param array $data
	 * @param array $tunes
	 * @return array
	 */
	private static function tunesFromAgent(array $data, array $tunes): array {
		// The layout is always rebuilt from the incoming data, since `toAgent()` only exposes
		// `stretched` and `width` when they are set. Omitting them has to clear the saved layout.
		// All other tunes are kept as they are, unless they are explicitly set.
		$layout = array();

		if (!empty($data['stretched'])) {
			$layout['stretched'] = true;
		}

		if (!empty($data['width'])) {
			$layout['width'] = $data['width'];
		}

		if (!empty($layout)) {
			$tunes['layout'] = $layout;
		} else {
			unset($tunes['layout']);
		}

		// Values are sanitized the same way as in the dashboard,
		// see automad/src/client/admin/editor/tunes/Class.ts and Id.ts.
		if (isset($data['attributes']['class'])) {
			$tunes['className'] = trim(preg_replace('/[^\w\s-]+/', '-', strval($data['attributes']['class'])) ?? '');
		}

		if (isset($data['attributes']['id'])) {
			$tunes['id'] = preg_replace('/[^\w-]+/', '-', trim(strval($data['attributes']['id']))) ?? '';
		}

		return array_filter($tunes, fn (mixed $value): bool => $value !== '');
	}
}
