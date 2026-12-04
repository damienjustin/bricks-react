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
		'hx_metal' => 'Metal',
		'hx_chromatic' => 'Chromatic',
		'hx_motion' => 'Motion',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
	],
	'controls' => [
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Button label text.',
			'type' => 'text',
			'default' => 'Get Started',
		],
		'viewMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Show',
			'description' => 'Renders the label or a single sparkle icon.',
			'type' => 'select',
			'options' => [
				'text' => 'Label',
				'icon' => 'Icon',
			],
			'inline' => true,
			'default' => 'text',
		],
		'baseColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Base color',
			'description' => 'Dark base the metal sits on.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'sheenColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Sheen color',
			'description' => 'Overlay tint; sets how warm or cold the chrome reads.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'bandCount' => [
			'tab' => 'content',
			'group' => 'hx_metal',
			'label' => 'Band count',
			'description' => 'Density of the stripe bands.',
			'type' => 'number',
			'step' => 0.5,
			'min' => 1,
			'max' => 10,
			'inline' => true,
			'default' => 4,
		],
		'edgeBlur' => [
			'tab' => 'content',
			'group' => 'hx_metal',
			'label' => 'Edge blur',
			'description' => 'Colour transition sharpness: 0 is a hard edge, 1 a smooth gradient.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0.5,
		],
		'flowAngle' => [
			'tab' => 'content',
			'group' => 'hx_metal',
			'label' => 'Flow angle',
			'description' => 'Direction the pattern flows, in degrees.',
			'type' => 'number',
			'step' => 5,
			'min' => 0,
			'max' => 360,
			'inline' => true,
			'default' => 45,
		],
		'zoom' => [
			'tab' => 'content',
			'group' => 'hx_metal',
			'label' => 'Zoom',
			'description' => 'Zoom into the pattern; higher reads as brighter chrome.',
			'type' => 'number',
			'step' => 0.5,
			'min' => 1,
			'max' => 12,
			'inline' => true,
			'default' => 8,
		],
		'warp' => [
			'tab' => 'content',
			'group' => 'hx_metal',
			'label' => 'Warp',
			'description' => 'Noise warp over the stripe pattern.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0,
		],
		'redFringe' => [
			'tab' => 'content',
			'group' => 'hx_chromatic',
			'label' => 'Red fringe',
			'description' => 'Red-channel dispersion; drives the warm edge fringing.',
			'type' => 'number',
			'step' => 0.05,
			'min' => -1,
			'max' => 1,
			'inline' => true,
			'default' => 0.3,
		],
		'blueFringe' => [
			'tab' => 'content',
			'group' => 'hx_chromatic',
			'label' => 'Blue fringe',
			'description' => 'Blue-channel dispersion; drives the cool edge fringing.',
			'type' => 'number',
			'step' => 0.05,
			'min' => -1,
			'max' => 1,
			'inline' => true,
			'default' => 0.3,
		],
		'idleSpeed' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Idle speed',
			'description' => 'Sweep speed at rest.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 0.6,
		],
		'hoverSpeed' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Hover speed',
			'description' => 'Sweep speed while hovered.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0,
			'max' => 4,
			'inline' => true,
			'default' => 1,
		],
		'clickSpeed' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Click speed',
			'description' => 'Sweep speed kicked on click, before settling back.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0,
			'max' => 6,
			'inline' => true,
			'default' => 2.4,
		],
		'labelColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#666666',
			],
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'description' => 'Shown in icon mode instead of the sparkles.',
			'type' => 'icon',
		],
	],
	'props' => [
		'label' => [
			'kind' => 'text',
		],
		'viewMode' => [
			'kind' => 'select',
		],
		'baseColor' => [
			'kind' => 'color',
		],
		'sheenColor' => [
			'kind' => 'color',
		],
		'bandCount' => [
			'kind' => 'number',
		],
		'edgeBlur' => [
			'kind' => 'number',
		],
		'flowAngle' => [
			'kind' => 'number',
		],
		'zoom' => [
			'kind' => 'number',
		],
		'warp' => [
			'kind' => 'number',
		],
		'redFringe' => [
			'kind' => 'number',
		],
		'blueFringe' => [
			'kind' => 'number',
		],
		'idleSpeed' => [
			'kind' => 'number',
		],
		'hoverSpeed' => [
			'kind' => 'number',
		],
		'clickSpeed' => [
			'kind' => 'number',
		],
		'labelColor' => [
			'kind' => 'color',
		],
		'icon' => [
			'kind' => 'icon',
		],
	],
	'parts' => [
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
		],
	],
];
