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
		'hx_content' => 'Content',
		'hx_colors' => 'Colors',
		'hx_motion' => 'Motion',
	],
	'controls' => [
		'phrases' => [
			'tab' => 'content',
			'group' => 'hx_content',
			'label' => 'Phrases',
			'description' => 'Phrases that cycle through the perspective flip.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'text' => 'Hyperiux Vault ships faster',
				],
				[
					'id' => 'rbb1',
					'text' => 'Premium UI for modern teams',
				],
				[
					'id' => 'rbb2',
					'text' => 'Built to launch beautifully',
				],
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Background color',
			'description' => 'Background color behind the effect.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f6f5f2',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Text color',
			'description' => 'Text color for both the current and incoming phrase.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Loop',
			'description' => 'Restarts the phrase sequence after the last entry.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'holdDuration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Hold duration',
			'description' => 'Delay before each phrase begins its flip transition.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 0.4,
		],
		'transitionDuration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Transition duration',
			'description' => 'Duration of the flip animation.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 3,
			'inline' => true,
			'default' => 1.4,
		],
		'charStagger' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Char stagger',
			'description' => 'Delay between each character beginning its motion.',
			'type' => 'number',
			'step' => 0.005,
			'min' => 0,
			'max' => 0.12,
			'inline' => true,
			'default' => 0.02,
		],
		'useOpacityTransition' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Use opacity transition',
			'description' => 'Fades outgoing and incoming characters during the flip.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'scrub' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Scrub',
			'description' => 'Links the first flip transition to scroll progress instead of autoplay.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'scrollStart' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Scroll start',
			'description' => 'ScrollTrigger start value used when scrub is enabled.',
			'type' => 'text',
			'default' => 'top 80%',
		],
		'scrollEnd' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Scroll end',
			'description' => 'ScrollTrigger end value used when scrub is enabled.',
			'type' => 'text',
			'default' => 'bottom 20%',
		],
	],
	'props' => [
		'phrases' => [
			'kind' => 'strings',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'holdDuration' => [
			'kind' => 'number',
		],
		'transitionDuration' => [
			'kind' => 'number',
		],
		'charStagger' => [
			'kind' => 'number',
		],
		'useOpacityTransition' => [
			'kind' => 'bool',
		],
		'scrub' => [
			'kind' => 'bool',
		],
		'scrollStart' => [
			'kind' => 'text',
		],
		'scrollEnd' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'phrase',
			'label' => 'Phrases',
			'type' => 'text',
			'selector' => 'h2, h1, p.m-0.w-full',
		],
	],
];
