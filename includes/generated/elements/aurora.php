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
		'colorStops' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color stops',
			'description' => 'Two to five colors that blend across the aurora from left to right.',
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
						'hex' => '#5227ff',
					],
					'label' => '#5227FF',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#7cff67',
					],
					'label' => '#7cff67',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#5227ff',
					],
					'label' => '#5227FF',
				],
			],
		],
		'amplitude' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Amplitude',
			'description' => 'How tall the waves along the edge are.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'blend' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Blend',
			'description' => 'How softly the edge fades out, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'How far the aurora reaches into the container, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.45,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of the flowing motion.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the waves. Lower values make broader, calmer shapes.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'How far the light spills softly past the edge.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Overall brightness of the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'layers' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Layers',
			'description' => 'Number of curtains, from 1 to 3. Extra ones glow fainter behind for depth.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Whether the aurora hangs from the top or rises from the bottom.',
			'type' => 'select',
			'options' => [
				'top' => 'Top',
				'bottom' => 'Bottom',
			],
			'inline' => true,
			'default' => 'top',
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'The light gently reaches toward the cursor.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Fades the aurora in as it unfurls on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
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
			'description' => 'Draws the aurora as soft pastel light for white backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'time' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Time',
			'description' => 'Drives the animation from your own clock, for example scroll progress, instead of real time.',
			'type' => 'number',
			'step' => 0.1,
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
		'colorStops' => [
			'kind' => 'colors',
		],
		'amplitude' => [
			'kind' => 'number',
		],
		'blend' => [
			'kind' => 'number',
		],
		'height' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'layers' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'time' => [
			'kind' => 'number',
		],
		'paused' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
