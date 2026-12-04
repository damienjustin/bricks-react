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
			'description' => 'Gradient the metal heats through, from the dim glow to the hot body. Up to five colors.',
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
						'hex' => '#ff9ffc',
					],
					'label' => '#FF9FFC',
				],
			],
		],
		'coreColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Core color',
			'description' => 'Color of the white-hot cores at the end of the gradient.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Fills the canvas behind the metal. Transparent lets the page show through.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Draws the flow as colored ink for light pages. Pair it with mid-tone colors that deepen toward the core.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the metal flows.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Zoom of the flow. Higher fits more of it on screen.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'detail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Detail',
			'description' => 'Layers of folded filaments, from 1 to 8. Fractions blend between layers.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'How much heat the filaments carry.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.6,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Width of the filaments and their white-hot cores.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'swirl' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Swirl',
			'description' => 'How tightly the flow spirals.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'turbulence' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Turbulence',
			'description' => 'How strongly each layer folds the flow.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'haze' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Haze',
			'description' => 'Soft glow between the filaments. 0 leaves only the filaments.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.75,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Overall brightness.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.3,
		],
		'colorMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color mode',
			'description' => 'Balance of the gradient. Ember runs hotter, frost stays cooler.',
			'type' => 'select',
			'options' => [
				'molten' => 'Molten',
				'ember' => 'Ember',
				'frost' => 'Frost',
			],
			'inline' => true,
			'default' => 'molten',
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'Rotation of the whole flow in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'offsetX' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Offset x',
			'description' => 'Moves the flow sideways, as a fraction of the width.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'offsetY' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Offset y',
			'description' => 'Moves the flow up or down, as a fraction of the height.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'drift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Drift',
			'description' => 'How far the flow drifts as the cursor moves. 0 keeps it still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain',
			'description' => 'Film grain in the glow. 0 turns it off.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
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
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Ignites the metal from its hottest cores outward the first time it comes into view.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'The cursor heats the filaments it passes over, leaving a trail that slowly cools.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse strength',
			'description' => 'How hot the cursor runs.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'flareOnClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Flare on click',
			'description' => 'Clicking flares the nearby filaments white-hot before they cool back down.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the flow.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'dpr' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dpr',
			'description' => 'Maximum device pixel ratio of the canvas.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
	],
	'props' => [
		'colors' => [
			'kind' => 'colors',
		],
		'coreColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'speed' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'detail' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'swirl' => [
			'kind' => 'number',
		],
		'turbulence' => [
			'kind' => 'number',
		],
		'haze' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'colorMode' => [
			'kind' => 'select',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'offsetX' => [
			'kind' => 'number',
		],
		'offsetY' => [
			'kind' => 'number',
		],
		'drift' => [
			'kind' => 'number',
		],
		'grain' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'mouseStrength' => [
			'kind' => 'number',
		],
		'flareOnClick' => [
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
