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
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Colors of the two waves of plasma.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'color' => [
					'label' => 'Color',
					'type' => 'color',
				],
				'label' => [
					'label' => 'Name (optional)',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'color' => [
						'hex' => '#a855f7',
					],
					'label' => '#A855F7',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#06b6d4',
					],
					'label' => '#06B6D4',
				],
			],
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Overall speed of the animation.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'speed1' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed1',
			'description' => 'How fast the first wave travels.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'speed2' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed2',
			'description' => 'How fast the second wave travels.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'dir2' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dir2',
			'description' => 'Direction of the second wave. Use -1 to make it travel against the first.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'bend1' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bend1',
			'description' => 'How far the first wave curls around its path.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'bend2' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bend2',
			'description' => 'How far the second wave curls around its path.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Thickness of the plasma ribbons.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'focalLength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Focal length',
			'description' => 'Camera lens. Lower values give a wider, deeper view.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.25,
		],
		'rotationDeg' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation deg',
			'description' => 'Rotation of the whole effect, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'xOffset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'X offset',
			'description' => 'Horizontal shift of the view, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'yOffset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Y offset',
			'description' => 'Vertical shift of the view, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Brightness of the plasma.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Strength of the soft light spilling around the plasma.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'core' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Core',
			'description' => 'How white-hot the brightest parts of the plasma get, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain',
			'description' => 'Strength of the film grain.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.03,
		],
		'quality' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Quality',
			'description' => 'Detail of the plasma, from 0.25 to 1. Lower values render faster on slow devices.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'Swells and brightens the plasma near the cursor.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Unfolds the plasma and fades it in on mount.',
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
			'description' => 'Draws the plasma as glowing glass with white cores for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the animation.',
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
		'colors' => [
			'kind' => 'colors',
		],
		'speed' => [
			'kind' => 'number',
		],
		'speed1' => [
			'kind' => 'number',
		],
		'speed2' => [
			'kind' => 'number',
		],
		'dir2' => [
			'kind' => 'number',
		],
		'bend1' => [
			'kind' => 'number',
		],
		'bend2' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'focalLength' => [
			'kind' => 'number',
		],
		'rotationDeg' => [
			'kind' => 'number',
		],
		'xOffset' => [
			'kind' => 'number',
		],
		'yOffset' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'core' => [
			'kind' => 'number',
		],
		'grain' => [
			'kind' => 'number',
		],
		'quality' => [
			'kind' => 'number',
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
