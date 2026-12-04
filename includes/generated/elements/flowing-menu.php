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
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'Menu rows. marquee changes the text that scrolls in the band and meta adds a note at the end of the row.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
				'link' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'marquee' => [
					'label' => 'Marquee text',
					'type' => 'text',
				],
				'meta' => [
					'label' => 'Meta',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'text' => 'Mojave',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb50/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'text' => 'Sonoma',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb51/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'text' => 'Monterey',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb52/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'text' => 'Sequoia',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb53/800/800',
						'external' => true,
					],
				],
			],
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Marquee speed in px per second.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 60,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way the marquee runs. Alternate flips every other row.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
				'alternate' => 'Alternate',
			],
			'inline' => true,
			'default' => 'left',
		],
		'followCursor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Follow cursor',
			'description' => 'How much moving the cursor sideways speeds up or reverses the marquee, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Time in seconds the band takes to glide to a row.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'stretch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stretch',
			'description' => 'How much the band stretches like liquid while it moves, from 0 for rigid to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'magnet' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Magnet',
			'description' => 'How much the band leans toward the cursor inside a row, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'bandInset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Band inset',
			'description' => 'Gap in px between the band and the row edges.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'carryContent' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Carry content',
			'description' => 'Moves the marquee with the band instead of keeping it fixed in each row.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'bandRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Band radius',
			'description' => 'Corner radius of the band in px. Use a large value for a pill.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Color of the menu text.',
			'type' => 'color',
			'inline' => true,
		],
		'bgColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Bg color',
			'description' => 'Background color of the menu.',
			'type' => 'color',
			'inline' => true,
		],
		'marqueeBgColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Marquee bg color',
			'description' => 'Background color of the band.',
			'type' => 'color',
			'inline' => true,
		],
		'marqueeTextColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Marquee text color',
			'description' => 'Text color inside the band.',
			'type' => 'color',
			'inline' => true,
		],
		'borderColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border color',
			'description' => 'Color of the lines between rows.',
			'type' => 'color',
			'inline' => true,
		],
		'dividers' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dividers',
			'description' => 'Draws lines between rows.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'dimInactive' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dim inactive',
			'description' => 'Fades the other rows while the band is on one.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'align' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Align',
			'description' => 'Alignment of the row labels.',
			'type' => 'select',
			'options' => [
				'center' => 'Center',
				'left' => 'Left',
			],
			'inline' => true,
			'default' => 'center',
		],
		'showIndex' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show index',
			'description' => 'Numbers each row.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'showArrow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show arrow',
			'description' => 'Adds an arrow to the end of each row.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'imageShape' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image shape',
			'description' => 'Shape of the images in the band.',
			'type' => 'select',
			'options' => [
				'pill' => 'Pill',
				'rounded' => 'Rounded',
				'circle' => 'Circle',
			],
			'inline' => true,
			'default' => 'pill',
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Rows rise in, the lines draw and the band sweeps once down the menu on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'activeIndex' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Active index',
			'description' => 'Marks the current page row.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Navigation aria label',
			'description' => 'Accessible name of the navigation.',
			'type' => 'text',
			'default' => 'Menu',
		],
		'menu' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'WordPress menu',
			'description' => 'Its items replace the items below.',
			'type' => 'select',
			'options' => [],
			'rbbMenus' => true,
			'placeholder' => '—',
		],
		'menuImages' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Images (for a WordPress menu)',
			'description' => 'One per link, in order, shown in the marquee when the links come from a WordPress menu.',
			'type' => 'image-gallery',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'text' => [
					'type' => 'text',
				],
				'link' => [
					'type' => 'link',
				],
				'image' => [
					'type' => 'image',
				],
				'marquee' => [
					'type' => 'text',
				],
				'meta' => [
					'type' => 'text',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'text' => 'Mojave',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb50/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'text' => 'Sonoma',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb51/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'text' => 'Monterey',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb52/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'text' => 'Sequoia',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb53/800/800',
						'external' => true,
					],
				],
			],
		],
		'speed' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'followCursor' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'stretch' => [
			'kind' => 'number',
		],
		'magnet' => [
			'kind' => 'number',
		],
		'bandInset' => [
			'kind' => 'number',
		],
		'carryContent' => [
			'kind' => 'bool',
		],
		'bandRadius' => [
			'kind' => 'number',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'bgColor' => [
			'kind' => 'color',
		],
		'marqueeBgColor' => [
			'kind' => 'color',
		],
		'marqueeTextColor' => [
			'kind' => 'color',
		],
		'borderColor' => [
			'kind' => 'color',
		],
		'dividers' => [
			'kind' => 'bool',
		],
		'dimInactive' => [
			'kind' => 'bool',
		],
		'align' => [
			'kind' => 'select',
		],
		'showIndex' => [
			'kind' => 'bool',
		],
		'showArrow' => [
			'kind' => 'bool',
		],
		'imageShape' => [
			'kind' => 'select',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'activeIndex' => [
			'kind' => 'number',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'menu' => [
			'kind' => 'menu',
		],
		'menuImages' => [
			'kind' => 'images',
		],
	],
	'parts' => [
		[
			'key' => 'item',
			'label' => 'Rows',
			'type' => 'surface',
			'selector' => '.flowing-menu__item',
		],
		[
			'key' => 'link',
			'label' => 'Links',
			'type' => 'box',
			'selector' => '.flowing-menu__link',
		],
		[
			'key' => 'label',
			'label' => 'Labels',
			'type' => 'text',
			'selector' => '.flowing-menu__label-text',
		],
		[
			'key' => 'index',
			'label' => 'Numbers',
			'type' => 'text',
			'selector' => '.flowing-menu__index',
		],
		[
			'key' => 'meta',
			'label' => 'Meta texts',
			'type' => 'text',
			'selector' => '.flowing-menu__meta',
		],
		[
			'key' => 'arrow',
			'label' => 'Arrows',
			'type' => 'text',
			'selector' => '.flowing-menu__arrow',
		],
		[
			'key' => 'divider',
			'label' => 'Dividers',
			'type' => 'surface',
			'selector' => '.flowing-menu__divider',
		],
		[
			'key' => 'band',
			'label' => 'Marquee band',
			'type' => 'surface',
			'selector' => '.flowing-menu__band',
		],
		[
			'key' => 'marquee',
			'label' => 'Marquee text',
			'type' => 'text',
			'selector' => '.flowing-menu__part-text',
		],
		[
			'key' => 'image',
			'label' => 'Marquee images',
			'type' => 'box',
			'selector' => '.flowing-menu__image',
		],
	],
];
