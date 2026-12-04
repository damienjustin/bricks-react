<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'groups' => [
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbInteraction' => 'Interaction',
	],
	'controls' => [
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label (screen readers)',
			'type' => 'text',
			'default' => 'Back to top',
		],
		'showAfter' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Show after (px scrolled)',
			'type' => 'number',
			'step' => 10,
			'min' => 0,
			'max' => 5000,
			'inline' => true,
			'default' => 400,
		],
		'side' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Corner',
			'type' => 'select',
			'options' => [
				'right' => 'Bottom right',
				'left' => 'Bottom left',
			],
			'inline' => true,
			'default' => 'right',
		],
		'offset' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Distance from the edges (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 200,
			'inline' => true,
			'default' => 24,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 32,
			'max' => 120,
			'inline' => true,
			'default' => 52,
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Arrow color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'ring' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Progress ring',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'ringColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ring color',
			'description' => 'Empty: the arrow color.',
			'type' => 'color',
			'inline' => true,
		],
	],
	'props' => [
		'label' => [
			'kind' => 'text',
		],
		'showAfter' => [
			'kind' => 'number',
		],
		'side' => [
			'kind' => 'select',
		],
		'offset' => [
			'kind' => 'number',
		],
		'size' => [
			'kind' => 'number',
		],
		'background' => [
			'kind' => 'color',
		],
		'color' => [
			'kind' => 'color',
		],
		'ring' => [
			'kind' => 'bool',
		],
		'ringColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'button',
			'selector' => '.bb',
		],
		[
			'key' => 'arrow',
			'label' => 'Arrow',
			'type' => 'box',
			'selector' => '.bb-arrow',
		],
	],
];
