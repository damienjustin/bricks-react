<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [],
	'groups' => [
		'hx_pixels' => 'Pixels',
		'hx_motion' => 'Motion',
		'rbbContent' => 'Content',
		'rbbAnimation' => 'Animation',
	],
	'controls' => [
		'imageSrc' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'description' => 'Image to reveal. Or pass your own content as children.',
			'type' => 'image',
		],
		'gridSize' => [
			'tab' => 'content',
			'group' => 'hx_pixels',
			'label' => 'Grid size',
			'description' => 'Size of each pixel cell, in px.',
			'type' => 'number',
			'step' => 1,
			'min' => 6,
			'max' => 60,
			'inline' => true,
			'default' => 24,
		],
		'edgeHeight' => [
			'tab' => 'content',
			'group' => 'hx_pixels',
			'label' => 'Edge height',
			'description' => 'How wide the scattered pixel edge is, from 0 (clean line) to 1.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0.3,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Direction',
			'description' => 'Which way the reveal travels across the image.',
			'type' => 'select',
			'options' => [
				'down' => 'Down',
				'up' => 'Up',
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'down',
		],
		'parallax' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Parallax',
			'description' => 'Demo only: strength of the scroll parallax on each image. 0 turns it off.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 0.5,
		],
		'scrub' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Scrub',
			'description' => 'Tie the reveal to scroll position. Off plays it once on enter.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Length of the reveal in seconds when not scrubbing.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0.3,
			'max' => 4,
			'inline' => true,
			'default' => 1.4,
		],
		'start' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Start',
			'description' => 'ScrollTrigger start position.',
			'type' => 'text',
			'default' => 'top 90%',
		],
		'end' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'End',
			'description' => 'ScrollTrigger end position, used when scrubbing.',
			'type' => 'text',
			'default' => 'top 40%',
		],
	],
	'props' => [
		'imageSrc' => [
			'kind' => 'image',
		],
		'gridSize' => [
			'kind' => 'number',
		],
		'edgeHeight' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'parallax' => [
			'kind' => 'number',
		],
		'scrub' => [
			'kind' => 'bool',
		],
		'duration' => [
			'kind' => 'number',
		],
		'start' => [
			'kind' => 'text',
		],
		'end' => [
			'kind' => 'text',
		],
	],
];
