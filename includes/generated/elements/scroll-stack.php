<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [
		[
			'name' => 'block',
			'label' => 'Card 1',
			'children' => [
				[
					'name' => 'heading',
					'settings' => [
						'text' => 'Card 1',
					],
				],
			],
		],
		[
			'name' => 'block',
			'label' => 'Card 2',
			'children' => [
				[
					'name' => 'heading',
					'settings' => [
						'text' => 'Card 2',
					],
				],
			],
		],
		[
			'name' => 'block',
			'label' => 'Card 3',
			'children' => [
				[
					'name' => 'heading',
					'settings' => [
						'text' => 'Card 3',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'itemDistance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Item distance',
			'description' => 'Gap between cards before they stack, in px. Larger gaps mean more scrolling between cards.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'itemStackDistance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Item stack distance',
			'description' => 'How far each card rests below the one before it in the stack, in px. 0 piles them exactly.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 22,
		],
		'stackPosition' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stack position',
			'description' => 'Where the stack pins, from the top of the viewport or container. A number is px, or use a % string. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '12',
		],
		'itemScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Item scale',
			'description' => 'How much a card shrinks for each card stacked on top of it.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'baseScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Base scale',
			'description' => 'The smallest a buried card can shrink to.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'dimAmount' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dim amount',
			'description' => 'How much a card darkens for each card stacked on top of it, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'blurAmount' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur amount',
			'description' => 'Blur added for each card stacked on top, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'tiltAmount' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt amount',
			'description' => 'How far buried cards lean back in 3D, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'rotationAmount' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation amount',
			'description' => 'How far buried cards turn, alternating left and right like a loose pile, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'holdDistance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hold distance',
			'description' => 'How long the finished stack stays pinned before it scrolls away, in px of scrolling.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'smoothScroll' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smooth scroll',
			'description' => 'Glides mouse wheel scrolling smoothly. Touch, keyboard and scrollbar scrolling stay native. With useWindowScroll it smooths the whole page while the stack is mounted.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'snap' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Snap',
			'description' => 'When scrolling stops near a card, glides it the rest of the way onto the stack.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'useWindowScroll' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Use window scroll',
			'description' => 'Stacks the cards as the page scrolls instead of scrolling inside its own container. Avoid overflow: hidden on parent elements, which stops cards from pinning.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'itemDistance' => [
			'kind' => 'number',
		],
		'itemStackDistance' => [
			'kind' => 'number',
		],
		'stackPosition' => [
			'kind' => 'smart',
		],
		'itemScale' => [
			'kind' => 'number',
		],
		'baseScale' => [
			'kind' => 'number',
		],
		'dimAmount' => [
			'kind' => 'number',
		],
		'blurAmount' => [
			'kind' => 'number',
		],
		'tiltAmount' => [
			'kind' => 'number',
		],
		'rotationAmount' => [
			'kind' => 'number',
		],
		'holdDistance' => [
			'kind' => 'number',
		],
		'smoothScroll' => [
			'kind' => 'bool',
		],
		'snap' => [
			'kind' => 'bool',
		],
		'useWindowScroll' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'surface',
			'selector' => '.scroll-stack-card',
		],
	],
];
