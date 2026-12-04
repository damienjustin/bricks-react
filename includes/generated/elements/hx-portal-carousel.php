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
		'hx_preview' => 'Preview',
		'hx_motion' => 'Motion',
		'rbbContent' => 'Content',
	],
	'controls' => [
		'images' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Images',
			'description' => 'Images shown in order and looping: { src, alt?, title? }. Needs at least two.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'src' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
			],
		],
		'label' => [
			'tab' => 'content',
			'group' => 'hx_preview',
			'label' => 'Label',
			'description' => 'Text on the tag that sits at the cursor.',
			'type' => 'text',
			'default' => 'Next',
		],
		'thumbWidth' => [
			'tab' => 'content',
			'group' => 'hx_preview',
			'label' => 'Thumb width',
			'description' => 'Size of the square preview, in px. Capped at 42vw.',
			'type' => 'number',
			'step' => 10,
			'min' => 80,
			'max' => 400,
			'inline' => true,
			'default' => 200,
		],
		'followSpeed' => [
			'tab' => 'content',
			'group' => 'hx_preview',
			'label' => 'Follow speed',
			'description' => 'How quickly the preview chases the cursor, from 0.02 (lazy) to 1 (locked on).',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.02,
			'max' => 1,
			'inline' => true,
			'default' => 0.14,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Time for the preview to expand to fullscreen, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0.3,
			'max' => 3,
			'inline' => true,
			'default' => 1.2,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Ease',
			'description' => 'GSAP ease for the expansion.',
			'type' => 'select',
			'options' => [
				'expo.out' => 'expo.out',
				'power4.out' => 'power4.out',
				'power2.inOut' => 'power2.inOut',
				'circ.out' => 'circ.out',
				'back.out(1.4)' => 'back.out(1.4)',
				'none' => 'none',
			],
			'inline' => true,
			'default' => 'expo.out',
		],
	],
	'props' => [
		'images' => [
			'kind' => 'items',
			'fields' => [
				'src' => [
					'type' => 'image',
				],
				'title' => [
					'type' => 'text',
				],
				'alt' => [
					'type' => 'text',
				],
			],
		],
		'label' => [
			'kind' => 'text',
		],
		'thumbWidth' => [
			'kind' => 'number',
		],
		'followSpeed' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'select',
		],
	],
];
