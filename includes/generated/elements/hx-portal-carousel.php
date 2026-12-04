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
			'default' => [
				[
					'id' => 'rbb0',
					'src' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/portal-carousel/crimson-drift.jpg',
						'external' => true,
					],
					'title' => 'Crimson Drift',
					'alt' => 'Woman tossing her hair in red and amber light, motion-blurred',
				],
				[
					'id' => 'rbb1',
					'src' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/portal-carousel/night-rider.jpg',
						'external' => true,
					],
					'title' => 'Night Rider',
					'alt' => 'Cyclist in an orange jacket panning past city lights at night',
				],
				[
					'id' => 'rbb2',
					'src' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/portal-carousel/light-trails.jpg',
						'external' => true,
					],
					'title' => 'Light Trails',
					'alt' => 'Dark SUV streaking past with headlight trails',
				],
				[
					'id' => 'rbb3',
					'src' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/portal-carousel/ember-motion.jpg',
						'external' => true,
					],
					'title' => 'Ember Motion',
					'alt' => 'Dancers blurred mid-movement in an orange-lit room',
				],
				[
					'id' => 'rbb4',
					'src' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/portal-carousel/platform-wind.jpg',
						'external' => true,
					],
					'title' => 'Platform Wind',
					'alt' => 'Woman on a subway platform, hair swept by a passing train',
				],
			],
		],
		'label' => [
			'tab' => 'content',
			'group' => 'hx_preview',
			'label' => 'Cursor label',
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
			'demo' => [
				[
					'id' => 'rbb0',
					'src' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/portal-carousel/crimson-drift.jpg',
						'external' => true,
					],
					'title' => 'Crimson Drift',
					'alt' => 'Woman tossing her hair in red and amber light, motion-blurred',
				],
				[
					'id' => 'rbb1',
					'src' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/portal-carousel/night-rider.jpg',
						'external' => true,
					],
					'title' => 'Night Rider',
					'alt' => 'Cyclist in an orange jacket panning past city lights at night',
				],
				[
					'id' => 'rbb2',
					'src' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/portal-carousel/light-trails.jpg',
						'external' => true,
					],
					'title' => 'Light Trails',
					'alt' => 'Dark SUV streaking past with headlight trails',
				],
				[
					'id' => 'rbb3',
					'src' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/portal-carousel/ember-motion.jpg',
						'external' => true,
					],
					'title' => 'Ember Motion',
					'alt' => 'Dancers blurred mid-movement in an orange-lit room',
				],
				[
					'id' => 'rbb4',
					'src' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/portal-carousel/platform-wind.jpg',
						'external' => true,
					],
					'title' => 'Platform Wind',
					'alt' => 'Woman on a subway platform, hair swept by a passing train',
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
	'parts' => [
		[
			'key' => 'tag',
			'label' => 'Cursor label',
			'type' => 'box',
		],
		[
			'key' => 'thumb',
			'label' => 'Next image preview',
			'type' => 'box',
		],
		[
			'key' => 'caption',
			'label' => 'Counter and title',
			'type' => 'box',
		],
		[
			'key' => 'counter',
			'label' => 'Counter',
			'type' => 'text',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
			'selector' => '[data-rbb-part=caption] > span:nth-child(2)',
		],
	],
];
