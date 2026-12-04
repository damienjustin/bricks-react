<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [
		[
			'name' => 'block',
			'label' => 'Content',
			'children' => [
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'Move your cursor',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the light where it is freshly drawn.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#5f8bff',
			],
		],
		'secondaryColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Secondary color',
			'description' => 'Color the light cools to as it drifts. Leave it out for a deeper shade of the main color.',
			'type' => 'color',
			'inline' => true,
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'Brightness of the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.3,
		],
		'trailWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Trail width',
			'description' => 'Thickness of the light where it is drawn, in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'linger' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Linger',
			'description' => 'Seconds the light stays visible before it fades.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.4,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Strength of the soft glow around the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.2,
		],
		'hotspot' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hotspot',
			'description' => 'Strength of the white-hot core near the cursor.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'followSpeed' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Follow speed',
			'description' => 'How tightly the light follows the cursor, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain',
			'description' => 'Amount of film grain in the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'clickBurst' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click burst',
			'description' => 'Releases a burst of light when you click.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'quality' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Quality',
			'description' => 'Resolution of the simulation. Lower it for weaker devices.',
			'type' => 'select',
			'options' => [
				'low' => 'Low',
				'medium' => 'Medium',
				'high' => 'High',
			],
			'inline' => true,
			'default' => 'high',
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Use light on light backgrounds for an ink-like look.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'blendMode' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Blend mode',
			'description' => 'CSS blend mode of the canvas. Defaults to screen in dark and normal in light.',
			'type' => 'select',
			'options' => [
				'normal' => 'Normal',
				'multiply' => 'Multiply',
				'screen' => 'Screen',
				'overlay' => 'Overlay',
				'darken' => 'Darken',
				'lighten' => 'Lighten',
				'color-dodge' => 'Color dodge',
				'color-burn' => 'Color burn',
				'hard-light' => 'Hard light',
				'soft-light' => 'Soft light',
				'difference' => 'Difference',
				'exclusion' => 'Exclusion',
				'hue' => 'Hue',
				'saturation' => 'Saturation',
				'color' => 'Color',
				'luminosity' => 'Luminosity',
			],
			'inline' => true,
		],
		'maxDevicePixelRatio' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max device pixel ratio',
			'description' => 'Maximum pixel density of the canvas.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'enabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Enabled',
			'description' => 'Stops drawing new light while keeping what is already there.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'color' => [
			'kind' => 'color',
		],
		'secondaryColor' => [
			'kind' => 'color',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'trailWidth' => [
			'kind' => 'number',
		],
		'linger' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'hotspot' => [
			'kind' => 'number',
		],
		'followSpeed' => [
			'kind' => 'number',
		],
		'grain' => [
			'kind' => 'number',
		],
		'clickBurst' => [
			'kind' => 'bool',
		],
		'quality' => [
			'kind' => 'select',
		],
		'theme' => [
			'kind' => 'select',
		],
		'blendMode' => [
			'kind' => 'select',
		],
		'maxDevicePixelRatio' => [
			'kind' => 'number',
		],
		'enabled' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'content',
			'label' => 'Content area',
			'type' => 'box',
			'selector' => '.glow-cursor__content',
		],
	],
];
