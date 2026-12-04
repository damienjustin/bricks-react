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
		'hx_motion' => 'Motion',
		'hx_layout' => 'Layout',
		'hx_style' => 'Style',
	],
	'controls' => [
		'closeDelay' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Close delay',
			'description' => 'Delay before closing the menu.',
			'type' => 'number',
			'step' => 10,
			'min' => 0,
			'max' => 540,
			'inline' => true,
			'default' => 80,
		],
		'panelGap' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Panel gap',
			'description' => 'Gap between trigger and submenu panel.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 100,
			'inline' => true,
			'default' => 20,
		],
		'activeColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Active color',
			'description' => 'Color for active menu state.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'inactiveColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Inactive color',
			'description' => 'Color for inactive menu state.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Menu transition duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 1.5,
			'inline' => true,
			'default' => 0.35,
		],
		'menuBgColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Menu bg color',
			'description' => 'Background color of the menu dropdown panels.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
	],
	'props' => [
		'closeDelay' => [
			'kind' => 'number',
		],
		'panelGap' => [
			'kind' => 'number',
		],
		'activeColor' => [
			'kind' => 'color',
		],
		'inactiveColor' => [
			'kind' => 'color',
		],
		'duration' => [
			'kind' => 'number',
		],
		'menuBgColor' => [
			'kind' => 'color',
		],
	],
];
