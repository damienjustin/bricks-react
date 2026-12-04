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
		'hx_style' => 'Style',
		'hx_shader' => 'Shader',
		'rbbContent' => 'Content',
	],
	'controls' => [
		'bgColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Bg color',
			'description' => 'Page background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f0',
			],
		],
		'gridSize' => [
			'tab' => 'content',
			'group' => 'hx_shader',
			'label' => 'Grid size',
			'description' => 'Pixel-dissolve shader\'s grid cell size, in px.',
			'type' => 'number',
			'step' => 1,
			'min' => 2,
			'max' => 64,
			'inline' => true,
			'default' => 16,
		],
		'numSlices' => [
			'tab' => 'content',
			'group' => 'hx_shader',
			'label' => 'Num slices',
			'description' => 'Number of horizontal slices the pixel-wipe transition is split into.',
			'type' => 'number',
			'step' => 1,
			'min' => 2,
			'max' => 128,
			'inline' => true,
			'default' => 32,
		],
		'canvasSize' => [
			'tab' => 'content',
			'group' => 'hx_shader',
			'label' => 'Canvas size',
			'description' => 'Size (px) of the central transitioning canvas panel on desktop - mobile/tablet sizes scale proportionally.',
			'type' => 'number',
			'step' => 1,
			'min' => 200,
			'max' => 900,
			'inline' => true,
			'default' => 599,
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Sections',
			'description' => 'The pixel image of each section is drawn in the middle; PNG with a transparent background works best.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'number' => [
					'label' => 'Number',
					'type' => 'text',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'textarea',
				],
				'image' => [
					'label' => 'Pixel image',
					'type' => 'image',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'number' => '01',
					'title' => 'Design that feels alive',
					'description' => 'Every component in Hyperiux Vault is built to react, transition, and guide attention naturally-making interfaces feel intentional instead of static.',
					'image' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/banana.png',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'number' => '02',
					'title' => 'Motion with meaning',
					'description' => 'Animations should explain, not distract. Interactions are designed to create clarity, rhythm, and confidence across every screen.',
					'image' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/cherry.png',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'number' => '03',
					'title' => 'Built for shipping',
					'description' => 'Reusable structures, clean APIs, and production-ready patterns help ideas move from prototype to launch without rebuilding everything.',
					'image' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/mango.png',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'number' => '04',
					'title' => 'Expressive by default',
					'description' => 'Create visual identity through layout, typography, transitions, and composition-without sacrificing usability or performance.',
					'image' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/pineapple.png',
						'external' => true,
					],
				],
				[
					'id' => 'rbb4',
					'number' => '05',
					'title' => 'Human over interface',
					'description' => 'Technology disappears when experiences feel effortless. The goal is simple: make products people enjoy returning to.',
					'image' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/watermelon.png',
						'external' => true,
					],
				],
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
	],
	'props' => [
		'bgColor' => [
			'kind' => 'color',
		],
		'gridSize' => [
			'kind' => 'number',
		],
		'numSlices' => [
			'kind' => 'number',
		],
		'canvasSize' => [
			'kind' => 'number',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'number' => [
					'type' => 'text',
				],
				'title' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'textarea',
				],
				'image' => [
					'type' => 'image',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'number' => '01',
					'title' => 'Design that feels alive',
					'description' => 'Every component in Hyperiux Vault is built to react, transition, and guide attention naturally-making interfaces feel intentional instead of static.',
					'image' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/banana.png',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'number' => '02',
					'title' => 'Motion with meaning',
					'description' => 'Animations should explain, not distract. Interactions are designed to create clarity, rhythm, and confidence across every screen.',
					'image' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/cherry.png',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'number' => '03',
					'title' => 'Built for shipping',
					'description' => 'Reusable structures, clean APIs, and production-ready patterns help ideas move from prototype to launch without rebuilding everything.',
					'image' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/mango.png',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'number' => '04',
					'title' => 'Expressive by default',
					'description' => 'Create visual identity through layout, typography, transitions, and composition-without sacrificing usability or performance.',
					'image' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/pineapple.png',
						'external' => true,
					],
				],
				[
					'id' => 'rbb4',
					'number' => '05',
					'title' => 'Human over interface',
					'description' => 'Technology disappears when experiences feel effortless. The goal is simple: make products people enjoy returning to.',
					'image' => [
						'url' => 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/watermelon.png',
						'external' => true,
					],
				],
			],
		],
		'textColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'section',
			'label' => 'Sections',
			'type' => 'surface',
		],
		[
			'key' => 'number',
			'label' => 'Number',
			'type' => 'text',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'description',
			'label' => 'Description',
			'type' => 'text',
		],
		[
			'key' => 'descriptionMobile',
			'label' => 'Description (mobile)',
			'type' => 'text',
		],
	],
];
