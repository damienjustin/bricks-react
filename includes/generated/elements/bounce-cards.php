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
		'images' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Images',
			'description' => 'Images for the cards, from left to right. Leave empty to show the demo images.',
			'type' => 'image-gallery',
		],
		'containerWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Container width',
			'description' => 'Width of the container in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 400,
		],
		'containerHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Container height',
			'description' => 'Height of the container in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 400,
		],
		'cardSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card size',
			'description' => 'Width and height of each card in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'Horizontal distance between cards in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 85,
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'Largest tilt in degrees. Each card leans by a different share of it, like a loose pile.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'arc' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Arc',
			'description' => 'Drops the outer cards by this many pixels so the fan curves. Negative values curve it up.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'pushDistance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Push distance',
			'description' => 'How far the other cards slide away from the hovered one, in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 160,
		],
		'hoverScale' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover scale',
			'description' => 'Scale of the hovered card as it straightens and comes to the front.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.06,
		],
		'bounciness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Bounciness',
			'description' => 'How much the cards overshoot as they pop in, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'animationDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation delay',
			'description' => 'Seconds before the first card pops in.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'animationStagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation stagger',
			'description' => 'Seconds between cards popping in.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.06,
		],
		'enableHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Enable hover',
			'description' => 'Spreads the cards apart on hover.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'borderWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border width',
			'description' => 'Width of the card border in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'borderColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border color',
			'description' => 'Color of the card border.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the cards in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 25,
		],
		'shadow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow',
			'description' => 'Soft drop shadow that deepens on hover.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'transformStyles' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Card transforms',
			'description' => 'Optional custom positions such as "rotate(5deg) translate(-150px)". Overrides spread, rotation and arc.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
		],
		'links' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Card links',
			'description' => 'One URL per card, in the order of the images. A card with a link opens it when clicked.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
		],
	],
	'props' => [
		'images' => [
			'kind' => 'images',
			'demo' => [
				'images' => [
					[
						'url' => 'https://picsum.photos/seed/rbb31/800/800',
					],
					[
						'url' => 'https://picsum.photos/seed/rbb32/800/800',
					],
					[
						'url' => 'https://picsum.photos/seed/rbb33/800/800',
					],
					[
						'url' => 'https://picsum.photos/seed/rbb34/800/800',
					],
					[
						'url' => 'https://picsum.photos/seed/rbb35/800/800',
					],
				],
			],
		],
		'containerWidth' => [
			'kind' => 'number',
		],
		'containerHeight' => [
			'kind' => 'number',
		],
		'cardSize' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'arc' => [
			'kind' => 'number',
		],
		'pushDistance' => [
			'kind' => 'number',
		],
		'hoverScale' => [
			'kind' => 'number',
		],
		'bounciness' => [
			'kind' => 'number',
		],
		'animationDelay' => [
			'kind' => 'number',
		],
		'animationStagger' => [
			'kind' => 'number',
		],
		'enableHover' => [
			'kind' => 'bool',
		],
		'borderWidth' => [
			'kind' => 'number',
		],
		'borderColor' => [
			'kind' => 'color',
		],
		'radius' => [
			'kind' => 'number',
		],
		'shadow' => [
			'kind' => 'bool',
		],
		'transformStyles' => [
			'kind' => 'strings',
		],
		'links' => [
			'kind' => 'strings',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'box',
			'selector' => '.bounce-cards__card',
		],
	],
];
