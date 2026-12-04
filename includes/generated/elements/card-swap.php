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
			'description' => 'Cards to show when no children are passed. Each item takes title, image, icon and alt.',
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
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
				'link' => [
					'label' => 'Link (opened from the front card)',
					'type' => 'link',
				],
			],
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Width of each card, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 460,
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Height of each card, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 340,
		],
		'cardDistance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Card distance',
			'description' => 'Horizontal step between stacked cards, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 60,
		],
		'verticalDistance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Vertical distance',
			'description' => 'Vertical step between stacked cards, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 70,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'How far back each card sits, in px. More depth makes the cards behind smaller.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 90,
		],
		'skewAmount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Skew amount',
			'description' => 'Slant of the cards, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'visibleCards' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Visible cards',
			'description' => 'How many cards show in the stack. Extra cards wait hidden at the back.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 4,
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Delay',
			'description' => 'Time between swaps, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 4000,
		],
		'autoplay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay',
			'description' => 'Sends the front card to the back on a timer.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Pauses the timer while the cursor is over a card.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Lets people drag or fling the front card to send it to the back.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of the swap animation.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How much the cards overshoot as they settle, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'parallax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax',
			'description' => 'How much the stack shifts in depth as the cursor moves, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'hoverSpread' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover spread',
			'description' => 'How much the stack fans out while hovered.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.12,
		],
		'dim' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dim',
			'description' => 'How much the cards behind fade back, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'cardRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card radius',
			'description' => 'Corner radius of the cards, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 18,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Fans the cards out from the front one on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color theme of the cards.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aria label',
			'type' => 'text',
			'default' => 'Card stack',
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
				'icon' => [
					'type' => 'icon',
				],
				'alt' => [
					'type' => 'text',
				],
				'link' => [
					'type' => 'link',
				],
			],
		],
		'width' => [
			'kind' => 'number',
		],
		'height' => [
			'kind' => 'number',
		],
		'cardDistance' => [
			'kind' => 'number',
		],
		'verticalDistance' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'skewAmount' => [
			'kind' => 'number',
		],
		'visibleCards' => [
			'kind' => 'number',
		],
		'delay' => [
			'kind' => 'number',
		],
		'autoplay' => [
			'kind' => 'bool',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'speed' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'parallax' => [
			'kind' => 'number',
		],
		'hoverSpread' => [
			'kind' => 'number',
		],
		'dim' => [
			'kind' => 'number',
		],
		'cardRadius' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'theme' => [
			'kind' => 'select',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'surface',
			'selector' => '.card-swap-item',
		],
		[
			'key' => 'head',
			'label' => 'Card headers',
			'type' => 'surface',
			'selector' => '.card-swap-head',
		],
		[
			'key' => 'icon',
			'label' => 'Icons',
			'type' => 'text',
			'selector' => '.card-swap-icon',
		],
		[
			'key' => 'title',
			'label' => 'Titles',
			'type' => 'text',
			'selector' => '.card-swap-title',
		],
		[
			'key' => 'media',
			'label' => 'Images',
			'type' => 'box',
			'selector' => '.card-swap-media',
		],
	],
];
