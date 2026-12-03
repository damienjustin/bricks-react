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
			'description' => 'Color of the snow.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'variant' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Variant',
			'description' => 'Shape of the flakes: pixel crystals, square pixels or round pixels.',
			'type' => 'select',
			'options' => [
				'snowflake' => 'Snowflake',
				'square' => 'Square',
				'round' => 'Round',
			],
			'inline' => true,
			'default' => 'snowflake',
		],
		'density' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Density',
			'description' => 'How much snow is falling, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the snow falls. Negative values make it rise.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'wind' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wind',
			'description' => 'Sideways drift. Negative values blow to the left.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'sway' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sway',
			'description' => 'How much each flake swings as it falls.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'flakeSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Flake size',
			'description' => 'Size of the flakes, from 0 for mostly tiny specks to 2 for mostly large crystals.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'pixelSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pixel size',
			'description' => 'Size of one snow pixel in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'How strongly far flakes fall slower and dimmer than near ones, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Overall brightness of the snow.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Strength of the soft light around each flake.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'twinkle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Twinkle',
			'description' => 'How often flakes catch the light and sparkle, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'accumulate' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accumulate',
			'description' => 'Lets the snow pile up in soft drifts along the bottom edge.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'Lets the cursor brush the snow aside and stir it as it moves.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Lets the snow drift in from the top on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Fades the edges into the page, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Opacity of the whole effect.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Draws the snow as colored pixels for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the snow in place.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'dpr' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dpr',
			'description' => 'Maximum device pixel ratio, capped at 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
	],
	'props' => [
		'color' => [
			'kind' => 'color',
		],
		'variant' => [
			'kind' => 'select',
		],
		'density' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'wind' => [
			'kind' => 'number',
		],
		'sway' => [
			'kind' => 'number',
		],
		'flakeSize' => [
			'kind' => 'number',
		],
		'pixelSize' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'twinkle' => [
			'kind' => 'number',
		],
		'accumulate' => [
			'kind' => 'bool',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'fade' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'paused' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
