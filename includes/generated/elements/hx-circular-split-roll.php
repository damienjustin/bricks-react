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
		'hx_layout' => 'Layout',
		'hx_text' => 'Text',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
	],
	'controls' => [
		'radius' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Radius',
			'description' => 'Radius of both rotating rings.',
			'type' => 'number',
			'step' => 10,
			'min' => 100,
			'max' => 900,
			'inline' => true,
			'default' => 500,
		],
		'cardSize' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card size',
			'description' => 'Size of the right-rail image cards.',
			'type' => 'number',
			'step' => 1,
			'min' => 80,
			'max' => 420,
			'inline' => true,
			'default' => 205,
		],
		'textSideScale' => [
			'tab' => 'content',
			'group' => 'hx_text',
			'label' => 'Text side scale',
			'description' => 'Title scale away from the center.',
			'type' => 'number',
			'step' => 0.02,
			'min' => 0.1,
			'max' => 1.5,
			'inline' => true,
			'default' => 0.68,
		],
		'textSideOpacity' => [
			'tab' => 'content',
			'group' => 'hx_text',
			'label' => 'Text side opacity',
			'description' => 'Title opacity away from the center.',
			'type' => 'number',
			'step' => 0.02,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0.18,
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'title' => 'Vuelta',
					'image' => [
						'url' => 'https://picsum.photos/seed/v01/1600/1200',
						'external' => true,
					],
					'alt' => 'Vuelta lamp',
				],
				[
					'id' => 'rbb1',
					'title' => 'JH42',
					'image' => [
						'url' => 'https://picsum.photos/seed/v02/1600/1200',
						'external' => true,
					],
					'alt' => 'JH42 lamp',
				],
				[
					'id' => 'rbb2',
					'title' => 'Hay',
					'image' => [
						'url' => 'https://picsum.photos/seed/v03/1600/1200',
						'external' => true,
					],
					'alt' => 'Hay product',
				],
				[
					'id' => 'rbb3',
					'title' => 'Teresa',
					'image' => [
						'url' => 'https://picsum.photos/seed/h08/1600/1200',
						'external' => true,
					],
					'alt' => 'Teresa lamp',
				],
				[
					'id' => 'rbb4',
					'title' => 'Tahiti',
					'image' => [
						'url' => 'https://picsum.photos/seed/h14/1600/1200',
						'external' => true,
					],
					'alt' => 'Tahiti lamp',
				],
				[
					'id' => 'rbb5',
					'title' => 'Akari 1A',
					'image' => [
						'url' => 'https://picsum.photos/seed/v06/1600/1200',
						'external' => true,
					],
					'alt' => 'Akari 1A lamp',
				],
				[
					'id' => 'rbb6',
					'title' => 'Nessino',
					'image' => [
						'url' => 'https://picsum.photos/seed/v07/1600/1200',
						'external' => true,
					],
					'alt' => 'Nessino lamp',
				],
				[
					'id' => 'rbb7',
					'title' => 'Panthella',
					'image' => [
						'url' => 'https://picsum.photos/seed/v08/1600/1200',
						'external' => true,
					],
					'alt' => 'Panthella lamp',
				],
				[
					'id' => 'rbb8',
					'title' => 'Bellhop',
					'image' => [
						'url' => 'https://picsum.photos/seed/h01/1600/1200',
						'external' => true,
					],
					'alt' => 'Bellhop lamp',
				],
				[
					'id' => 'rbb9',
					'title' => 'Flowerpot',
					'image' => [
						'url' => 'https://picsum.photos/seed/h06/1600/1200',
						'external' => true,
					],
					'alt' => 'Flowerpot lamp',
				],
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'titleSize' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title size',
			'description' => 'Any CSS size. Leave empty to keep the default.',
			'placeholder' => 'clamp(28px, 3vw, 56px)',
			'type' => 'text',
		],
		'sectionHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scroll length per item (vh)',
			'type' => 'number',
			'step' => 5,
			'min' => 20,
			'max' => 300,
			'inline' => true,
			'default' => 100,
		],
	],
	'props' => [
		'radius' => [
			'kind' => 'number',
		],
		'cardSize' => [
			'kind' => 'number',
		],
		'textSideScale' => [
			'kind' => 'number',
		],
		'textSideOpacity' => [
			'kind' => 'number',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'title' => [
					'type' => 'text',
				],
				'image' => [
					'type' => 'image',
				],
				'alt' => [
					'type' => 'text',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'title' => 'Vuelta',
					'image' => [
						'url' => 'https://picsum.photos/seed/v01/1600/1200',
						'external' => true,
					],
					'alt' => 'Vuelta lamp',
				],
				[
					'id' => 'rbb1',
					'title' => 'JH42',
					'image' => [
						'url' => 'https://picsum.photos/seed/v02/1600/1200',
						'external' => true,
					],
					'alt' => 'JH42 lamp',
				],
				[
					'id' => 'rbb2',
					'title' => 'Hay',
					'image' => [
						'url' => 'https://picsum.photos/seed/v03/1600/1200',
						'external' => true,
					],
					'alt' => 'Hay product',
				],
				[
					'id' => 'rbb3',
					'title' => 'Teresa',
					'image' => [
						'url' => 'https://picsum.photos/seed/h08/1600/1200',
						'external' => true,
					],
					'alt' => 'Teresa lamp',
				],
				[
					'id' => 'rbb4',
					'title' => 'Tahiti',
					'image' => [
						'url' => 'https://picsum.photos/seed/h14/1600/1200',
						'external' => true,
					],
					'alt' => 'Tahiti lamp',
				],
				[
					'id' => 'rbb5',
					'title' => 'Akari 1A',
					'image' => [
						'url' => 'https://picsum.photos/seed/v06/1600/1200',
						'external' => true,
					],
					'alt' => 'Akari 1A lamp',
				],
				[
					'id' => 'rbb6',
					'title' => 'Nessino',
					'image' => [
						'url' => 'https://picsum.photos/seed/v07/1600/1200',
						'external' => true,
					],
					'alt' => 'Nessino lamp',
				],
				[
					'id' => 'rbb7',
					'title' => 'Panthella',
					'image' => [
						'url' => 'https://picsum.photos/seed/v08/1600/1200',
						'external' => true,
					],
					'alt' => 'Panthella lamp',
				],
				[
					'id' => 'rbb8',
					'title' => 'Bellhop',
					'image' => [
						'url' => 'https://picsum.photos/seed/h01/1600/1200',
						'external' => true,
					],
					'alt' => 'Bellhop lamp',
				],
				[
					'id' => 'rbb9',
					'title' => 'Flowerpot',
					'image' => [
						'url' => 'https://picsum.photos/seed/h06/1600/1200',
						'external' => true,
					],
					'alt' => 'Flowerpot lamp',
				],
			],
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'titleSize' => [
			'kind' => 'text',
		],
		'sectionHeight' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'title',
			'label' => 'Titles',
			'type' => 'text',
		],
		[
			'key' => 'card',
			'label' => 'Image cards',
			'type' => 'surface',
		],
		[
			'key' => 'gridCard',
			'label' => 'Image cards (tablet and mobile)',
			'type' => 'surface',
		],
		[
			'key' => 'gridTitle',
			'label' => 'Titles (tablet and mobile)',
			'type' => 'text',
		],
	],
];
