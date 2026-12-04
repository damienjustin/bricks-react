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
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'Text to inflate. Use \\n for more lines.',
			'type' => 'text',
			'default' => 'Squish',
		],
		'src' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Shape image (SVG or PNG)',
			'description' => 'URL of an SVG or PNG to inflate instead of text. Its transparent pixels define the shape.',
			'type' => 'image',
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'Font used for the text. Heavy, rounded faces inflate best.',
			'type' => 'text',
			'default' => 'system-ui, sans-serif',
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Weight of the text.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 900,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Base color of the material.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#3b5bff',
			],
		],
		'imageColors' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image colors',
			'description' => 'Keeps the colors of the image passed to src instead of using color.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'material' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Material',
			'description' => 'Surface finish: glossy balloon, mirror chrome, glowing jelly or soft matte clay.',
			'type' => 'select',
			'options' => [
				'balloon' => 'Balloon',
				'chrome' => 'Chrome',
				'jelly' => 'Jelly',
				'clay' => 'Clay',
			],
			'inline' => true,
			'default' => 'balloon',
		],
		'inflate' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Inflate',
			'description' => 'How puffy the shape is. 1 gives round tubes.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'stiffness' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stiffness',
			'description' => 'How firm the material feels, from 0 for soft and stretchy to 1 for firm and quick.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'wobble' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Wobble',
			'description' => 'How long it jiggles after a poke or a pull, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'grabRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Grab radius',
			'description' => 'Size of the area the cursor grabs and presses, in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 70,
		],
		'stretch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stretch',
			'description' => 'How far the material can be pulled, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'press' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Press',
			'description' => 'Depth of the dent under the cursor and of a poke.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'shadow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow',
			'description' => 'Strength of the soft drop shadow.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Inflates the shape letter by letter on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Lighting setup for dark or light pages.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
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
		'text' => [
			'kind' => 'text',
		],
		'src' => [
			'kind' => 'image',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
		'fontWeight' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
		'imageColors' => [
			'kind' => 'bool',
		],
		'material' => [
			'kind' => 'select',
		],
		'inflate' => [
			'kind' => 'number',
		],
		'stiffness' => [
			'kind' => 'number',
		],
		'wobble' => [
			'kind' => 'number',
		],
		'grabRadius' => [
			'kind' => 'number',
		],
		'stretch' => [
			'kind' => 'number',
		],
		'press' => [
			'kind' => 'number',
		],
		'shadow' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'theme' => [
			'kind' => 'select',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
