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
		'beamPosition' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Beam position',
			'description' => 'Horizontal position of the beam, from 0 at the left edge to 1 at the right edge.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'surfaceLevel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Surface level',
			'description' => 'Where the beam lands when no surfaceRef is given, from 0 at the top to 1 at the bottom.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the light. Every other tone is derived from it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#3847ff',
			],
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'Overall brightness of the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.8,
		],
		'beamWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Beam width',
			'description' => 'Thickness of the beam and its glow.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'flare' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flare',
			'description' => 'Size of the splash where the beam meets the surface.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'How far the light travels along the surface.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'spill' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spill',
			'description' => 'How much light pours over the corners of the surface.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'fog' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fog',
			'description' => 'Amount of smoke lit up by the beam. 0 turns it off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'dust' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dust',
			'description' => 'Amount of glittering dust flowing with the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.6,
		],
		'streaks' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Streaks',
			'description' => 'Brightness of the fine lines flowing along the splash.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'dots' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dots',
			'description' => 'Strength of the fine dot texture in the glow.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'pulse' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pulse',
			'description' => 'How much the splash breathes over time.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Animation speed. 0 holds the light still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'seed' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Seed',
			'description' => 'Changes the shape of the smoke.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'Brightens the light, smoke and dust softly around the cursor.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'revealImage' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Reveal image',
			'description' => 'Image revealed through the light around the cursor, such as a screenshot of your UI.',
			'type' => 'text',
		],
		'revealRadius' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Reveal radius',
			'description' => 'Radius of the reveal around the cursor, in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 220,
		],
		'revealOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Reveal opacity',
			'description' => 'Strength of the revealed image. 0 hides it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Drops the beam in and lets the light run along the surface on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Use light for light page backgrounds.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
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
			'label' => 'Pixel ratio',
			'description' => 'Resolution of the canvas. Leave empty to follow the screen (capped for speed).',
			'type' => 'number',
			'step' => 0.25,
			'min' => 0.5,
			'max' => 3,
			'inline' => true,
		],
	],
	'props' => [
		'beamPosition' => [
			'kind' => 'number',
		],
		'surfaceLevel' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'beamWidth' => [
			'kind' => 'number',
		],
		'flare' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'spill' => [
			'kind' => 'number',
		],
		'fog' => [
			'kind' => 'number',
		],
		'dust' => [
			'kind' => 'number',
		],
		'streaks' => [
			'kind' => 'number',
		],
		'dots' => [
			'kind' => 'number',
		],
		'pulse' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'seed' => [
			'kind' => 'number',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'revealImage' => [
			'kind' => 'text',
		],
		'revealRadius' => [
			'kind' => 'number',
		],
		'revealOpacity' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'theme' => [
			'kind' => 'select',
		],
		'paused' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
