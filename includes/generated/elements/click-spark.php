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
						'text' => 'Click anywhere in here',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'sparkColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spark color',
			'description' => 'Color of the sparks. Pass a list to mix colors through each burst.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#fff',
			],
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Look of each spark: a short dash, a comet with a fading tail, a round dot, or a twinkling star.',
			'type' => 'select',
			'options' => [
				'line' => 'Line',
				'streak' => 'Streak',
				'dot' => 'Dot',
				'star' => 'Star',
			],
			'inline' => true,
			'default' => 'line',
		],
		'sparkCount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spark count',
			'description' => 'Number of sparks in each burst.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 8,
		],
		'sparkSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spark size',
			'description' => 'Length of each spark, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'sparkWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spark width',
			'description' => 'Thickness of each spark, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'sparkRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spark radius',
			'description' => 'How far the sparks travel from the click, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 30,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Length of a burst, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 500,
		],
		'easing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Easing',
			'description' => 'How the sparks slow down as they fly out. Spring overshoots a little and settles back.',
			'type' => 'select',
			'options' => [
				'linear' => 'Linear',
				'ease-in' => 'Ease in',
				'ease-out' => 'Ease out',
				'ease-in-out' => 'Ease in out',
				'spring' => 'Spring',
			],
			'inline' => true,
			'default' => 'ease-out',
		],
		'randomness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Randomness',
			'description' => 'Varies the angle, length and speed of each spark, from 0 to 1. 0 gives a perfect star.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'gravity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Gravity',
			'description' => 'Pulls the sparks down as they fly, from 0 to 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'Angle the sparks fan across, in degrees. 360 is a full circle.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 360,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Where a partial spread points, in degrees. 0 is up and 90 is right.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Soft light around each spark, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'ring' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ring',
			'description' => 'Adds a thin ring that expands from the click.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'layer' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Layer',
			'description' => 'Draws the sparks over your content, or behind it so they burst out around buttons and cards.',
			'type' => 'select',
			'options' => [
				'front' => 'Front',
				'back' => 'Back',
			],
			'inline' => true,
			'default' => 'back',
		],
		'extraScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Extra scale',
			'description' => 'Multiplies how far the sparks travel.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Stops new bursts.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'sparkColor' => [
			'kind' => 'color',
		],
		'shape' => [
			'kind' => 'select',
		],
		'sparkCount' => [
			'kind' => 'number',
		],
		'sparkSize' => [
			'kind' => 'number',
		],
		'sparkWidth' => [
			'kind' => 'number',
		],
		'sparkRadius' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'easing' => [
			'kind' => 'select',
		],
		'randomness' => [
			'kind' => 'number',
		],
		'gravity' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'ring' => [
			'kind' => 'bool',
		],
		'layer' => [
			'kind' => 'select',
		],
		'extraScale' => [
			'kind' => 'number',
		],
		'disabled' => [
			'kind' => 'bool',
		],
	],
];
