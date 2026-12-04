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
			'description' => 'Images shown in the spiral. Objects may also include alt, href, target, label and id.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'src' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
				'href' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'target' => [
					'label' => 'Link target',
					'type' => 'select',
					'options' => [
						'' => '—',
						'_blank' => 'Blank',
					],
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Image 1',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb61/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'Image 2',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb62/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'Image 3',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb63/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Image 4',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb64/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb4',
					'label' => 'Image 5',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb65/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb5',
					'label' => 'Image 6',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb66/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb6',
					'label' => 'Image 7',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb67/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb7',
					'label' => 'Image 8',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb68/800/800',
						'external' => true,
					],
				],
			],
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Automatic travel speed in cards per second and the sensitivity of scroll-controlled motion.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.55,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Vertical travel direction.',
			'type' => 'select',
			'options' => [
				'up' => 'Up',
				'down' => 'Down',
			],
			'inline' => true,
			'default' => 'up',
		],
		'animationMode' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation mode',
			'description' => 'Selects automatic motion, pointer dragging, page-scroll control or all interactions.',
			'type' => 'select',
			'options' => [
				'auto' => 'Auto',
				'drag' => 'Drag',
				'scroll' => 'Scroll',
				'all' => 'All',
			],
			'inline' => true,
			'default' => 'auto',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Depth radius of the helix in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 170,
		],
		'cardWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card width',
			'description' => 'Card width in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'cardHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card height',
			'description' => 'Card height in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'verticalSpacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Vertical spacing',
			'description' => 'Vertical distance between neighboring cards.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 60,
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Perspective',
			'description' => 'CSS perspective applied to the 3D stage.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1000,
		],
		'cardsPerTurn' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Cards per turn',
			'description' => 'Number of cards used for one complete revolution.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 7,
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'Global angular offset in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'cardTilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Card tilt',
			'description' => 'Additional clockwise card tilt in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'cardRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card radius',
			'description' => 'Card corner radius in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'centerScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Center scale',
			'description' => 'Scale multiplier for cards nearest the center.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.2,
		],
		'edgeFade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Edge fade',
			'description' => 'Fraction of the outer travel range used for fading.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'edgeBlur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Edge blur',
			'description' => 'Maximum blur applied near the edges.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Smoothly eases automatic motion to a stop while the gallery is hovered.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'imageFit' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image fit',
			'description' => 'Object fit used by every image.',
			'type' => 'select',
			'options' => [
				'cover' => 'Cover',
				'contain' => 'Contain',
				'fill' => 'Fill',
				'none' => 'None',
				'scale-down' => 'Scale down',
			],
			'inline' => true,
			'default' => 'cover',
		],
		'grayscale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grayscale',
			'description' => 'Grayscale amount applied to every image, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aria label',
			'type' => 'text',
			'default' => 'Infinite spiral gallery',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'src' => [
					'type' => 'image',
				],
				'label' => [
					'type' => 'text',
				],
				'alt' => [
					'type' => 'text',
				],
				'href' => [
					'type' => 'link',
				],
				'target' => [
					'type' => 'select',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Image 1',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb61/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'Image 2',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb62/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'Image 3',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb63/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Image 4',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb64/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb4',
					'label' => 'Image 5',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb65/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb5',
					'label' => 'Image 6',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb66/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb6',
					'label' => 'Image 7',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb67/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb7',
					'label' => 'Image 8',
					'src' => [
						'url' => 'https://picsum.photos/seed/rbb68/800/800',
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
		'animationMode' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
		'cardWidth' => [
			'kind' => 'number',
		],
		'cardHeight' => [
			'kind' => 'number',
		],
		'verticalSpacing' => [
			'kind' => 'number',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'cardsPerTurn' => [
			'kind' => 'number',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'cardTilt' => [
			'kind' => 'number',
		],
		'cardRadius' => [
			'kind' => 'number',
		],
		'centerScale' => [
			'kind' => 'number',
		],
		'edgeFade' => [
			'kind' => 'number',
		],
		'edgeBlur' => [
			'kind' => 'number',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
		'imageFit' => [
			'kind' => 'select',
		],
		'grayscale' => [
			'kind' => 'number',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'box',
			'selector' => '.infinite-spiral__item',
		],
	],
];
