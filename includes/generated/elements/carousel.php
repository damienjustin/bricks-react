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
			'description' => 'Cards to show. Objects with image, icon, title, description and alt get the built-in card, strings are used as image URLs and React elements are rendered as they are.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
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
			],
		],
		'baseWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Base width',
			'description' => 'Width of the carousel in px, or any CSS width. It never grows past its container. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '300',
		],
		'aspectRatio' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Aspect ratio',
			'description' => 'Width of a card divided by its height.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.25,
		],
		'peek' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Peek',
			'description' => 'Space on each side of the active card where the neighbours show, in px. Works with slide and scale.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between the cards in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the cards in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'frame' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Frame',
			'description' => 'Holds the cards and controls in a panel that masks the cards as they slide out. Without it the cards fade out at the edges.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'effect' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Effect',
			'description' => 'How the cards move from one to the next.',
			'type' => 'select',
			'options' => [
				'tilt' => 'Tilt',
				'slide' => 'Slide',
				'scale' => 'Scale',
				'fade' => 'Fade',
				'cube' => 'Cube',
			],
			'inline' => true,
			'default' => 'tilt',
		],
		'indicator' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Indicator',
			'description' => 'Navigation under the cards. Bars fill up with the autoplay timer.',
			'type' => 'select',
			'options' => [
				'dots' => 'Dots',
				'bars' => 'Bars',
				'counter' => 'Counter',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'dots',
		],
		'arrows' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Arrows',
			'description' => 'Shows previous and next buttons.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'autoplay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay',
			'description' => 'Moves to the next card on a timer.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'autoplayDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay delay',
			'description' => 'Time on each card in ms while autoplay is on.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 3000,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Pauses autoplay while the pointer is over the carousel.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Wraps around from the last card to the first and back.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Lets people drag, swipe or scroll sideways through the cards.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'round' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Round',
			'description' => 'Turns the cards into circles.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'initialIndex' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Initial index',
			'description' => 'Card shown first.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 0,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color scheme of the cards, frame and controls.',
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
			'default' => 'Carousel',
		],
		'prevLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Previous button aria label',
			'type' => 'text',
			'default' => 'Previous slide',
		],
		'nextLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Next button aria label',
			'type' => 'text',
			'default' => 'Next slide',
		],
		'slideLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Indicator aria label',
			'description' => 'Read before the slide number.',
			'type' => 'text',
			'default' => 'Go to slide',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'title' => [
					'type' => 'text',
				],
				'description' => [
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
			],
		],
		'baseWidth' => [
			'kind' => 'smart',
		],
		'aspectRatio' => [
			'kind' => 'number',
		],
		'peek' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'frame' => [
			'kind' => 'bool',
		],
		'effect' => [
			'kind' => 'select',
		],
		'indicator' => [
			'kind' => 'select',
		],
		'arrows' => [
			'kind' => 'bool',
		],
		'autoplay' => [
			'kind' => 'bool',
		],
		'autoplayDelay' => [
			'kind' => 'number',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'round' => [
			'kind' => 'bool',
		],
		'initialIndex' => [
			'kind' => 'number',
		],
		'theme' => [
			'kind' => 'select',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'prevLabel' => [
			'kind' => 'text',
		],
		'nextLabel' => [
			'kind' => 'text',
		],
		'slideLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Slides',
			'type' => 'surface',
			'selector' => '.carousel-card',
		],
		[
			'key' => 'icon',
			'label' => 'Icons',
			'type' => 'text',
			'selector' => '.carousel-icon',
		],
		[
			'key' => 'title',
			'label' => 'Titles',
			'type' => 'text',
			'selector' => '.carousel-title',
		],
		[
			'key' => 'description',
			'label' => 'Descriptions',
			'type' => 'text',
			'selector' => '.carousel-description',
		],
		[
			'key' => 'arrow',
			'label' => 'Arrows',
			'type' => 'button',
			'selector' => '.carousel-arrow',
		],
		[
			'key' => 'dot',
			'label' => 'Dots',
			'type' => 'button',
			'selector' => '.carousel-dot-mark',
		],
		[
			'key' => 'bar',
			'label' => 'Progress bars',
			'type' => 'surface',
			'selector' => '.carousel-bar-track',
		],
		[
			'key' => 'counter',
			'label' => 'Counter',
			'type' => 'text',
			'selector' => '.carousel-counter',
		],
	],
];
