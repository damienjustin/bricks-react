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
		'hx_colors' => 'Colors',
		'hx_type' => 'Type',
		'rbbContent' => 'Content',
	],
	'controls' => [
		'baseTextColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Base text color',
			'description' => 'Color of the front/base text layer.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'firstTextColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'First text color',
			'description' => 'Color of the red chromatic depth layer.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffb200',
			],
		],
		'secondTextColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Second text color',
			'description' => 'Color of the blue chromatic depth layer.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#eb5b00',
			],
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Font size',
			'description' => 'Font size in vw units shared by every text layer.',
			'type' => 'number',
			'step' => 0.25,
			'min' => 4,
			'max' => 18,
			'inline' => true,
			'default' => 10,
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Font weight',
			'description' => 'Font weight shared by every text layer.',
			'type' => 'number',
			'step' => 100,
			'min' => 100,
			'max' => 900,
			'inline' => true,
			'default' => 500,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Background color',
			'description' => 'Background color for the scroll section.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'type' => 'textarea',
			'default' => 'Scroll to See Chromatic Effect',
		],
	],
	'props' => [
		'baseTextColor' => [
			'kind' => 'color',
		],
		'firstTextColor' => [
			'kind' => 'color',
		],
		'secondTextColor' => [
			'kind' => 'color',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'fontWeight' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'text' => [
			'kind' => 'textarea',
		],
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Text (all three layers)',
			'type' => 'text',
			'selector' => 'section p',
		],
	],
];
