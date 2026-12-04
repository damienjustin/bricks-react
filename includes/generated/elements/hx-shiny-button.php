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
		'hx_content' => 'Content',
		'hx_colors' => 'Colors',
		'hx_motion' => 'Motion',
		'hx_border' => 'Border',
		'hx_effects' => 'Effects',
	],
	'controls' => [
		'label' => [
			'tab' => 'content',
			'group' => 'hx_content',
			'label' => 'Label',
			'description' => 'Button label text.',
			'type' => 'text',
			'default' => 'Get Started',
		],
		'fillColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Fill color',
			'description' => 'Button fill colour inside the animated border.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'labelColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Label color',
			'description' => 'Label colour.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Accent color',
			'description' => 'Colour of the rotating border arc, inner shimmer, and hover glow.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5f00',
			],
		],
		'accentSoftColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Accent soft color',
			'description' => 'Shine colour the border eases into while hovered.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff9253',
			],
		],
		'sweepDuration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Sweep duration',
			'description' => 'Seconds for one full rotation of the border gradient.',
			'type' => 'number',
			'step' => 0.5,
			'min' => 0.5,
			'max' => 10,
			'inline' => true,
			'default' => 3,
		],
		'easeDuration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Ease duration',
			'description' => 'Seconds for the hover ease into the wider, brighter border.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0.1,
			'max' => 2,
			'inline' => true,
			'default' => 0.8,
		],
		'arcWidth' => [
			'tab' => 'content',
			'group' => 'hx_border',
			'label' => 'Arc width',
			'description' => 'Resting width of the bright border arc, as a percentage.',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 30,
			'inline' => true,
			'default' => 5,
		],
		'cornerRadius' => [
			'tab' => 'content',
			'group' => 'hx_border',
			'label' => 'Corner radius',
			'description' => 'Corner radius in pixels; 32 and above render as a full pill at the default height.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 32,
			'inline' => true,
			'default' => 32,
		],
		'showSpeckle' => [
			'tab' => 'content',
			'group' => 'hx_effects',
			'label' => 'Show speckle',
			'description' => 'Shows the masked dot pattern layer.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showSheen' => [
			'tab' => 'content',
			'group' => 'hx_effects',
			'label' => 'Show sheen',
			'description' => 'Shows the rotating inner sheen.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'speckleOpacity' => [
			'tab' => 'content',
			'group' => 'hx_effects',
			'label' => 'Speckle opacity',
			'description' => 'Strength of the dot pattern layer.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0.4,
		],
	],
	'props' => [
		'label' => [
			'kind' => 'text',
		],
		'fillColor' => [
			'kind' => 'color',
		],
		'labelColor' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'accentSoftColor' => [
			'kind' => 'color',
		],
		'sweepDuration' => [
			'kind' => 'number',
		],
		'easeDuration' => [
			'kind' => 'number',
		],
		'arcWidth' => [
			'kind' => 'number',
		],
		'cornerRadius' => [
			'kind' => 'number',
		],
		'showSpeckle' => [
			'kind' => 'bool',
		],
		'showSheen' => [
			'kind' => 'bool',
		],
		'speckleOpacity' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
		],
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
			'selector' => 'button > span',
		],
	],
];
