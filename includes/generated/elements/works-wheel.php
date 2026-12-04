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
	],
	'controls' => [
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
				'href' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'newTab' => [
					'label' => 'Open link in new tab',
					'type' => 'checkbox',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'title' => 'Lumen',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb160/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'title' => 'Parallel',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb161/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'title' => 'Fieldnotes',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb162/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'title' => 'Monolith',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb163/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb4',
					'title' => 'Kinfolk',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb164/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb5',
					'title' => 'Overcast',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb165/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb6',
					'title' => 'Tidal',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb166/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb7',
					'title' => 'Arcadia',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb167/800/800',
						'external' => true,
					],
				],
			],
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Sits in the middle of the ring.',
			'type' => 'text',
			'default' => 'Works \'26',
		],
		'action' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Action',
			'description' => 'Label on the card\'s hover affordance. Omit to drop it.',
			'type' => 'text',
			'default' => 'View',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'title' => [
					'type' => 'text',
				],
				'image' => [
					'type' => 'image',
				],
				'href' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'title' => 'Lumen',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb160/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'title' => 'Parallel',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb161/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'title' => 'Fieldnotes',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb162/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'title' => 'Monolith',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb163/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb4',
					'title' => 'Kinfolk',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb164/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb5',
					'title' => 'Overcast',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb165/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb6',
					'title' => 'Tidal',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb166/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb7',
					'title' => 'Arcadia',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb167/800/800',
						'external' => true,
					],
				],
			],
		],
		'label' => [
			'kind' => 'text',
		],
		'action' => [
			'kind' => 'text',
		],
	],
	'palette' => [
		'background',
		'foreground',
		'muted-foreground',
		'muted',
	],
	'parts' => [
		[
			'key' => 'label',
			'label' => 'Center label',
			'type' => 'text',
		],
		[
			'key' => 'title',
			'label' => 'Active title',
			'type' => 'text',
		],
		[
			'key' => 'list',
			'label' => 'Title list',
			'type' => 'text',
		],
		[
			'key' => 'badge',
			'label' => 'Link badge',
			'type' => 'surface',
		],
		[
			'key' => 'card',
			'label' => 'Card',
			'type' => 'surface',
		],
		[
			'key' => 'image',
			'label' => 'Image',
			'type' => 'surface',
		],
		[
			'key' => 'listItem',
			'label' => 'List item',
			'type' => 'text',
		],
	],
];
