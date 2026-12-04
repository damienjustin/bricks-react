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
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'src' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'description' => 'Image URL the ripples distort. Cover fitted to the container.',
			'type' => 'image',
			'default' => [
				'url' => 'https://images.unsplash.com/photo-1782977389500-dd7adad33ebe?q=80&w=3416&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
				'external' => true,
			],
		],
		'brushSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brush size',
			'description' => 'Diameter of each ripple the pointer lays down, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 150,
		],
		'strength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Strength',
			'description' => 'How far the image is pushed, as a fraction of its size.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'swirl' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Swirl',
			'description' => 'Full turns the push direction sweeps through as a ripple builds. 0 gives a flat push, higher folds the image into caustics.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'rings' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rings',
			'description' => 'Concentric swells inside each ripple. 0 is a single plain blob.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'How many times its own size a ripple grows to before it dies.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'How long a ripple survives, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'spacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spacing',
			'description' => 'Pointer travel between ripples, in px. Higher leaves a sparser trail.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 15,
		],
		'dispersion' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dispersion',
			'description' => 'Chromatic split between the red and blue channels as they refract.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'glint' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glint',
			'description' => 'Sheen riding the shoulders of each ripple.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'tint' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tint',
			'description' => 'Colour the disturbed water takes on.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a855f7',
			],
		],
		'tintAmount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Tint amount',
			'description' => 'How strongly the tint colours the disturbed water.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'highlightColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Highlight color',
			'description' => 'Colour of the sheen.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'grayscale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grayscale',
			'description' => 'Drain the colour out of the image so the folds read on tone alone.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'What disturbs the surface: motion, clicks, or both.',
			'type' => 'select',
			'options' => [
				'hover' => 'Hover',
				'click' => 'Click',
				'both' => 'Both',
			],
			'inline' => true,
			'default' => 'hover',
		],
		'clickStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click strength',
			'description' => 'How much larger a click ripple starts than a hover one.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'quality' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Quality',
			'description' => 'Resolution of the displacement buffer. Lower trades crispness for fill rate.',
			'type' => 'select',
			'options' => [
				'low' => 'Low',
				'medium' => 'Medium',
				'high' => 'High',
			],
			'inline' => true,
			'default' => 'low',
		],
		'enabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Enabled',
			'description' => 'Toggle the effect on or off.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'src' => [
			'kind' => 'image',
		],
		'brushSize' => [
			'kind' => 'number',
		],
		'strength' => [
			'kind' => 'number',
		],
		'swirl' => [
			'kind' => 'number',
		],
		'rings' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'number',
		],
		'spacing' => [
			'kind' => 'number',
		],
		'dispersion' => [
			'kind' => 'number',
		],
		'glint' => [
			'kind' => 'number',
		],
		'tint' => [
			'kind' => 'color',
		],
		'tintAmount' => [
			'kind' => 'number',
		],
		'highlightColor' => [
			'kind' => 'color',
		],
		'grayscale' => [
			'kind' => 'bool',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'clickStrength' => [
			'kind' => 'number',
		],
		'quality' => [
			'kind' => 'select',
		],
		'enabled' => [
			'kind' => 'bool',
		],
	],
];
