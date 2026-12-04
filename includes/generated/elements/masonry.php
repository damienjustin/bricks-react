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
			'description' => 'Tiles to show. Give width and height to lay out instantly, otherwise the image is measured. span makes a tile cover more columns.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'img' => [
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
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
				'url' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'sameTab' => [
					'label' => 'Open the link in the same tab',
					'type' => 'checkbox',
				],
				'height' => [
					'label' => 'Height',
					'type' => 'number',
					'step' => 0.1,
				],
				'span' => [
					'label' => 'Column span',
					'type' => 'number',
					'step' => 0.1,
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'title' => 'Image 1',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb70/800/800',
						'external' => true,
					],
					'height' => 400,
				],
				[
					'id' => 'rbb1',
					'title' => 'Image 2',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb71/800/800',
						'external' => true,
					],
					'height' => 250,
				],
				[
					'id' => 'rbb2',
					'title' => 'Image 3',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb72/800/800',
						'external' => true,
					],
					'height' => 600,
				],
				[
					'id' => 'rbb3',
					'title' => 'Image 4',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb73/800/800',
						'external' => true,
					],
					'height' => 350,
				],
				[
					'id' => 'rbb4',
					'title' => 'Image 5',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb74/800/800',
						'external' => true,
					],
					'height' => 500,
				],
				[
					'id' => 'rbb5',
					'title' => 'Image 6',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb75/800/800',
						'external' => true,
					],
					'height' => 300,
				],
				[
					'id' => 'rbb6',
					'title' => 'Image 7',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb76/800/800',
						'external' => true,
					],
					'height' => 450,
				],
				[
					'id' => 'rbb7',
					'title' => 'Image 8',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb77/800/800',
						'external' => true,
					],
					'height' => 280,
				],
				[
					'id' => 'rbb8',
					'title' => 'Image 9',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb78/800/800',
						'external' => true,
					],
					'height' => 520,
				],
			],
		],
		'columns' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Columns',
			'description' => 'Column count. Auto fits as many columns of columnWidth as the container allows. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
		],
		'columnWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Column width',
			'description' => 'Target column width in px for auto columns.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 240,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between tiles in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the tiles in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'animateFrom' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animate from',
			'description' => 'Where tiles come from as they appear.',
			'type' => 'select',
			'options' => [
				'bottom' => 'Bottom',
				'top' => 'Top',
				'left' => 'Left',
				'right' => 'Right',
				'center' => 'Center',
				'random' => 'Random',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'bottom',
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Delay in seconds between tiles appearing.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Length in seconds of the springs that move tiles in and between places.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How much the tiles overshoot as they settle, from 0 to 0.9.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.15,
		],
		'blurToFocus' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur to focus',
			'description' => 'Tiles sharpen from a blur as they appear.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'revealOnScroll' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Reveal on scroll',
			'description' => 'Tiles appear as they scroll into view instead of all at once.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hoverEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover effect',
			'description' => 'Zoom the image, lift the tile, or tilt it toward the cursor.',
			'type' => 'select',
			'options' => [
				'zoom' => 'Zoom',
				'lift' => 'Lift',
				'tilt' => 'Tilt',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'zoom',
		],
		'focusOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Focus on hover',
			'description' => 'Fades the other tiles while one is hovered.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'captions' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Captions',
			'description' => 'When the title and description show over a tile.',
			'type' => 'select',
			'options' => [
				'hover' => 'Hover',
				'always' => 'Always',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'hover',
		],
		'parallax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax',
			'description' => 'How far images drift inside their tiles as the page scrolls, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'lightbox' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lightbox',
			'description' => 'Clicking a tile opens it full size. Arrow keys move between images and Escape closes.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Drag tiles with a mouse to reorder them. The grid reflows around the tile as it moves.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'openLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Lightbox link text',
			'type' => 'text',
			'default' => 'Open',
		],
		'closeLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lightbox close aria label',
			'type' => 'text',
			'default' => 'Close',
		],
		'prevLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lightbox previous aria label',
			'type' => 'text',
			'default' => 'Previous',
		],
		'nextLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lightbox next aria label',
			'type' => 'text',
			'default' => 'Next',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'img' => [
					'type' => 'image',
				],
				'title' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'text',
				],
				'alt' => [
					'type' => 'text',
				],
				'url' => [
					'type' => 'link',
				],
				'sameTab' => [
					'type' => 'checkbox',
				],
				'height' => [
					'type' => 'number',
				],
				'span' => [
					'type' => 'number',
				],
			],
			'autoId' => 'id',
			'demo' => [
				[
					'id' => 'rbb0',
					'title' => 'Image 1',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb70/800/800',
						'external' => true,
					],
					'height' => 400,
				],
				[
					'id' => 'rbb1',
					'title' => 'Image 2',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb71/800/800',
						'external' => true,
					],
					'height' => 250,
				],
				[
					'id' => 'rbb2',
					'title' => 'Image 3',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb72/800/800',
						'external' => true,
					],
					'height' => 600,
				],
				[
					'id' => 'rbb3',
					'title' => 'Image 4',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb73/800/800',
						'external' => true,
					],
					'height' => 350,
				],
				[
					'id' => 'rbb4',
					'title' => 'Image 5',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb74/800/800',
						'external' => true,
					],
					'height' => 500,
				],
				[
					'id' => 'rbb5',
					'title' => 'Image 6',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb75/800/800',
						'external' => true,
					],
					'height' => 300,
				],
				[
					'id' => 'rbb6',
					'title' => 'Image 7',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb76/800/800',
						'external' => true,
					],
					'height' => 450,
				],
				[
					'id' => 'rbb7',
					'title' => 'Image 8',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb77/800/800',
						'external' => true,
					],
					'height' => 280,
				],
				[
					'id' => 'rbb8',
					'title' => 'Image 9',
					'img' => [
						'url' => 'https://picsum.photos/seed/rbb78/800/800',
						'external' => true,
					],
					'height' => 520,
				],
			],
		],
		'columns' => [
			'kind' => 'smart',
		],
		'columnWidth' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'animateFrom' => [
			'kind' => 'select',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'blurToFocus' => [
			'kind' => 'bool',
		],
		'revealOnScroll' => [
			'kind' => 'bool',
		],
		'hoverEffect' => [
			'kind' => 'select',
		],
		'focusOnHover' => [
			'kind' => 'bool',
		],
		'captions' => [
			'kind' => 'select',
		],
		'parallax' => [
			'kind' => 'number',
		],
		'lightbox' => [
			'kind' => 'bool',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'openLabel' => [
			'kind' => 'text',
		],
		'closeLabel' => [
			'kind' => 'text',
		],
		'prevLabel' => [
			'kind' => 'text',
		],
		'nextLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'surface',
			'selector' => '.masonry__card',
		],
		[
			'key' => 'caption',
			'label' => 'Captions',
			'type' => 'surface',
			'selector' => '.masonry__caption',
		],
		[
			'key' => 'title',
			'label' => 'Titles',
			'type' => 'text',
			'selector' => '.masonry__title',
		],
		[
			'key' => 'text',
			'label' => 'Descriptions',
			'type' => 'text',
			'selector' => '.masonry__text',
		],
	],
];
