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
		'rbbAnimation' => 'Animation',
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'A click on an open panel follows its Link.',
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
				'meta' => [
					'label' => 'Meta',
					'type' => 'text',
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
					'title' => 'Atlas',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb140/800/800',
						'external' => true,
					],
					'meta' => '01',
				],
				[
					'id' => 'rbb1',
					'title' => 'Bloom',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb141/800/800',
						'external' => true,
					],
					'meta' => '02',
				],
				[
					'id' => 'rbb2',
					'title' => 'Cinder',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb142/800/800',
						'external' => true,
					],
					'meta' => '03',
				],
				[
					'id' => 'rbb3',
					'title' => 'Delta',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb143/800/800',
						'external' => true,
					],
					'meta' => '04',
				],
				[
					'id' => 'rbb4',
					'title' => 'Echo',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb144/800/800',
						'external' => true,
					],
					'meta' => '05',
				],
				[
					'id' => 'rbb5',
					'title' => 'Fable',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb145/800/800',
						'external' => true,
					],
					'meta' => '06',
				],
				[
					'id' => 'rbb6',
					'title' => 'Grove',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb146/800/800',
						'external' => true,
					],
					'meta' => '07',
				],
				[
					'id' => 'rbb7',
					'title' => 'Harbor',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb147/800/800',
						'external' => true,
					],
					'meta' => '08',
				],
				[
					'id' => 'rbb8',
					'title' => 'Iris',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb148/800/800',
						'external' => true,
					],
					'meta' => '09',
				],
			],
		],
		'defaultIndex' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default index',
			'description' => 'Open panel on mount when uncontrolled.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 7,
		],
		'spine' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Spine',
			'description' => 'Thickness of a closed spine - its width in a row, its height in a stack. Any CSS length; also sets the gutter the open panel\'s art is inset by.',
			'type' => 'text',
			'default' => '4rem',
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
				'meta' => [
					'type' => 'text',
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
					'title' => 'Atlas',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb140/800/800',
						'external' => true,
					],
					'meta' => '01',
				],
				[
					'id' => 'rbb1',
					'title' => 'Bloom',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb141/800/800',
						'external' => true,
					],
					'meta' => '02',
				],
				[
					'id' => 'rbb2',
					'title' => 'Cinder',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb142/800/800',
						'external' => true,
					],
					'meta' => '03',
				],
				[
					'id' => 'rbb3',
					'title' => 'Delta',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb143/800/800',
						'external' => true,
					],
					'meta' => '04',
				],
				[
					'id' => 'rbb4',
					'title' => 'Echo',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb144/800/800',
						'external' => true,
					],
					'meta' => '05',
				],
				[
					'id' => 'rbb5',
					'title' => 'Fable',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb145/800/800',
						'external' => true,
					],
					'meta' => '06',
				],
				[
					'id' => 'rbb6',
					'title' => 'Grove',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb146/800/800',
						'external' => true,
					],
					'meta' => '07',
				],
				[
					'id' => 'rbb7',
					'title' => 'Harbor',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb147/800/800',
						'external' => true,
					],
					'meta' => '08',
				],
				[
					'id' => 'rbb8',
					'title' => 'Iris',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb148/800/800',
						'external' => true,
					],
					'meta' => '09',
				],
			],
		],
		'defaultIndex' => [
			'kind' => 'number',
		],
		'spine' => [
			'kind' => 'text',
		],
	],
	'palette' => [
		'background',
		'foreground',
		'muted-foreground',
		'muted',
		'border',
	],
	'parts' => [
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'meta',
			'label' => 'Meta',
			'type' => 'text',
		],
		[
			'key' => 'panel',
			'label' => 'Panel',
			'type' => 'surface',
		],
		[
			'key' => 'art',
			'label' => 'Picture frame',
			'type' => 'surface',
		],
		[
			'key' => 'spineText',
			'label' => 'Spine text',
			'type' => 'text',
		],
	],
];
