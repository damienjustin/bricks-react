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
		'baseColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Base color',
			'description' => 'Color of the dots at rest.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#3a3446',
			],
		],
		'activeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Active color',
			'description' => 'Color the dots light up to while they move or sit near the cursor.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Shape of each dot.',
			'type' => 'select',
			'options' => [
				'circle' => 'Circle',
				'square' => 'Square',
			],
			'inline' => true,
			'default' => 'circle',
		],
		'dotSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dot size',
			'description' => 'Size of each dot, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between dots, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 18,
		],
		'proximity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Proximity',
			'description' => 'Radius around the cursor that pushes the dots and lights them up, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 140,
		],
		'strength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Strength',
			'description' => 'How hard a moving cursor pushes the dots.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How much the dots overshoot and wobble as they settle, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'tension' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Tension',
			'description' => 'How strongly each dot pulls on its neighbours, so a push travels through the grid like jelly. 0 keeps every dot independent.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'returnDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Return duration',
			'description' => 'Roughly how long the dots take to settle back into place, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'shockRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shock radius',
			'description' => 'How far a click shockwave travels, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 320,
		],
		'shockStrength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shock strength',
			'description' => 'How hard a click shockwave pushes the dots.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'swell' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Swell',
			'description' => 'How much the dots grow while they are lit.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'stretch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stretch',
			'description' => 'How much moving dots stretch into short streaks along their motion.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Soft halo around lit dots.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Fades the grid out toward the edges, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Overall opacity of the grid.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Pops the dots in from the center when the grid first appears.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'Lets the cursor push the dots and light them up.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'clickShock' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click shock',
			'description' => 'Sends a shockwave out from each click.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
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
		'baseColor' => [
			'kind' => 'color',
		],
		'activeColor' => [
			'kind' => 'color',
		],
		'shape' => [
			'kind' => 'select',
		],
		'dotSize' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'proximity' => [
			'kind' => 'number',
		],
		'strength' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'tension' => [
			'kind' => 'number',
		],
		'returnDuration' => [
			'kind' => 'number',
		],
		'shockRadius' => [
			'kind' => 'number',
		],
		'shockStrength' => [
			'kind' => 'number',
		],
		'swell' => [
			'kind' => 'number',
		],
		'stretch' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'fade' => [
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
		'clickShock' => [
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
