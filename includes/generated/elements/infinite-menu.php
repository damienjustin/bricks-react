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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'Items to show. They repeat around the sphere when there are fewer items than tiles.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'text',
				],
				'link' => [
					'label' => 'Link',
					'type' => 'link',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb60/800/800',
						'external' => true,
					],
					'title' => 'Studio',
					'description' => 'Drag the sphere to explore.',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb61/800/800',
						'external' => true,
					],
					'title' => 'Journal',
					'description' => 'Drag the sphere to explore.',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb62/800/800',
						'external' => true,
					],
					'title' => 'Atelier',
					'description' => 'Drag the sphere to explore.',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb63/800/800',
						'external' => true,
					],
					'title' => 'Archive',
					'description' => 'Drag the sphere to explore.',
				],
			],
		],
		'count' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Count',
			'description' => 'Number of tiles on the sphere.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 160,
		],
		'tileSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tile size',
			'description' => 'Tile size relative to the space around it. Lower values leave wider gaps.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.63,
		],
		'roundness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Roundness',
			'description' => 'Tile shape, from 0 for squares to 1 for circles.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'zoom' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Zoom',
			'description' => 'How close the camera sits to the active tile when the sphere is at rest.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.65,
		],
		'pullBack' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pull back',
			'description' => 'How far the camera pulls back while you drag. 0 keeps it still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'stretch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stretch',
			'description' => 'How much the tiles stretch with fast motion.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'inertia' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Inertia',
			'description' => 'How long the sphere keeps spinning after you let go, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'autoplay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay',
			'description' => 'Seconds between automatic steps to the next tile. 0 turns it off. Pauses on hover and focus.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'grayscale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grayscale',
			'description' => 'Shows every tile except the active one in grayscale.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'dim' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dim',
			'description' => 'Fades the tiles around the active one toward the background once the sphere settles, which keeps the text readable. From 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Spins the sphere into place when it loads.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showInfo' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show info',
			'description' => 'Shows the title, description and link button of the active item.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Colors of the text, the button and the placeholder tiles.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Background of the link button.',
			'type' => 'color',
			'inline' => true,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Background behind the sphere. Transparent by default.',
			'type' => 'color',
			'inline' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aria label',
			'type' => 'text',
			'default' => 'Infinite menu',
		],
		'actionLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Button aria label',
			'description' => 'Read before the item title, e.g. "Open Studio".',
			'type' => 'text',
			'default' => 'Open',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'image' => [
					'type' => 'image',
				],
				'title' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'text',
				],
				'link' => [
					'type' => 'link',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb60/800/800',
						'external' => true,
					],
					'title' => 'Studio',
					'description' => 'Drag the sphere to explore.',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb61/800/800',
						'external' => true,
					],
					'title' => 'Journal',
					'description' => 'Drag the sphere to explore.',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb62/800/800',
						'external' => true,
					],
					'title' => 'Atelier',
					'description' => 'Drag the sphere to explore.',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb63/800/800',
						'external' => true,
					],
					'title' => 'Archive',
					'description' => 'Drag the sphere to explore.',
				],
			],
		],
		'count' => [
			'kind' => 'number',
		],
		'tileSize' => [
			'kind' => 'number',
		],
		'roundness' => [
			'kind' => 'number',
		],
		'zoom' => [
			'kind' => 'number',
		],
		'pullBack' => [
			'kind' => 'number',
		],
		'stretch' => [
			'kind' => 'number',
		],
		'inertia' => [
			'kind' => 'number',
		],
		'autoplay' => [
			'kind' => 'number',
		],
		'grayscale' => [
			'kind' => 'bool',
		],
		'dim' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'showInfo' => [
			'kind' => 'bool',
		],
		'theme' => [
			'kind' => 'select',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'actionLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'info',
			'label' => 'Info block',
			'type' => 'surface',
			'selector' => '.infinite-menu__info',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
			'selector' => '.infinite-menu__title',
		],
		[
			'key' => 'description',
			'label' => 'Description',
			'type' => 'text',
			'selector' => '.infinite-menu__description',
		],
		[
			'key' => 'action',
			'label' => 'Button',
			'type' => 'button',
			'selector' => '.infinite-menu__action',
		],
	],
];
