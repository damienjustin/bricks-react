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
			'name' => 'image',
			'label' => 'Card 1',
			'settings' => [
				'image' => [
					'url' => 'https://picsum.photos/seed/rbb21/800/800',
					'external' => true,
				],
				'_width' => '100%',
			],
		],
		[
			'name' => 'image',
			'label' => 'Card 2',
			'settings' => [
				'image' => [
					'url' => 'https://picsum.photos/seed/rbb22/800/800',
					'external' => true,
				],
				'_width' => '100%',
			],
		],
		[
			'name' => 'image',
			'label' => 'Card 3',
			'settings' => [
				'image' => [
					'url' => 'https://picsum.photos/seed/rbb23/800/800',
					'external' => true,
				],
				'_width' => '100%',
			],
		],
		[
			'name' => 'image',
			'label' => 'Card 4',
			'settings' => [
				'image' => [
					'url' => 'https://picsum.photos/seed/rbb24/800/800',
					'external' => true,
				],
				'_width' => '100%',
			],
		],
	],
	'groups' => [
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'cards' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Cards',
			'description' => 'The cards in the stack, top first. Images fill the card automatically, any other content works too.',
			'type' => 'textarea',
		],
		'layout' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Layout',
			'description' => 'How the cards behind sit. Fan tilts them out from a corner, cascade offsets them diagonally, deck stacks them upward and pile scatters them like loose photos.',
			'type' => 'select',
			'options' => [
				'fan' => 'Fan',
				'cascade' => 'Cascade',
				'deck' => 'Deck',
				'pile' => 'Pile',
			],
			'inline' => true,
			'default' => 'fan',
		],
		'visible' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Visible',
			'description' => 'How many cards show, counting the top one. The rest wait hidden at the back.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 4,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'How far the cards behind fan, offset or scatter, from 0 for a neat stack to 1 for a wide one.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'How much smaller and darker each card behind gets, from 0 for none to 1 for a strong recede.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the cards in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'frame' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Frame',
			'description' => 'Width of a border around each card in pixels, like the edge of a printed photo.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'frameColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Frame color',
			'description' => 'Color of the frame around each card.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'shadow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow',
			'description' => 'Gives every card a soft drop shadow.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'How far the top card leans in 3D while it is dragged, in degrees. It tilts around the point you hold and leans into fast moves. Use 0 to keep it flat.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 30,
		],
		'threshold' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Threshold',
			'description' => 'How far in pixels the top card has to be dragged before it goes to the back. A quick flick works too.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 90,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of every animation, from 0.5 for slow and soft to 2 for fast and snappy.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'sendToBackOnClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Send to back on click',
			'description' => 'Clicking the top card also sends it to the back.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'autoplay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay',
			'description' => 'Cycles through the cards on its own.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'autoplayDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay delay',
			'description' => 'Time in milliseconds between automatic cycles.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 3000,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Pauses autoplay while the pointer is over the stack.',
			'type' => 'checkbox',
			'inline' => true,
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
		'cards' => [
			'kind' => 'html',
		],
		'layout' => [
			'kind' => 'select',
		],
		'visible' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'frame' => [
			'kind' => 'number',
		],
		'frameColor' => [
			'kind' => 'color',
		],
		'shadow' => [
			'kind' => 'bool',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'threshold' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'sendToBackOnClick' => [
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
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'surface',
			'selector' => '.stack-card',
		],
	],
];
