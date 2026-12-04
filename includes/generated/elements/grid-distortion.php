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
		'imageSrc' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image src',
			'description' => 'Image to distort. It covers the container.',
			'type' => 'image',
		],
		'grid' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grid',
			'description' => 'Number of cells across. Rows follow the container so cells stay square.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 15,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Reach of the pointer as a fraction of the container width.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.18,
		],
		'strength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Strength',
			'description' => 'How far the pointer throws the cells. 0 turns the pointer off.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.15,
		],
		'relaxation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Relaxation',
			'description' => 'How much displacement each cell keeps per frame. Higher values settle more slowly.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.96,
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mode',
			'description' => 'Drag pulls cells along with the pointer, push throws them outward and swirl spins them around it.',
			'type' => 'select',
			'options' => [
				'drag' => 'Drag',
				'push' => 'Push',
				'swirl' => 'Swirl',
			],
			'inline' => true,
			'default' => 'drag',
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'Blends the crisp blocks into a smooth liquid warp, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'chroma' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Chroma',
			'description' => 'Splits the color channels on displaced cells, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'idle' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle',
			'description' => 'A slow wandering distortion that keeps the image alive while the pointer rests. 0 turns it off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'clickRipple' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click ripple',
			'description' => 'Sends a ring of displaced cells out from every click.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Scrambles the cells when the image loads and lets them settle into place.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'imageSrc' => [
			'kind' => 'image',
			'fallback' => 'https://picsum.photos/seed/rbb41/800/800',
		],
		'grid' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'strength' => [
			'kind' => 'number',
		],
		'relaxation' => [
			'kind' => 'number',
		],
		'mode' => [
			'kind' => 'select',
		],
		'softness' => [
			'kind' => 'number',
		],
		'chroma' => [
			'kind' => 'number',
		],
		'idle' => [
			'kind' => 'number',
		],
		'clickRipple' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
	],
];
