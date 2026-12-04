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
		'hx_colors' => 'Colors',
		'hx_type' => 'Type',
		'hx_motion' => 'Motion',
		'hx_behavior' => 'Behavior',
		'rbbContent' => 'Content',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Background color',
			'description' => 'Background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Text color',
			'description' => 'Text color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Font size',
			'description' => 'Text size in vw units.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 2,
			'max' => 8,
			'inline' => true,
			'default' => 4.5,
		],
		'characterStagger' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Character stagger',
			'description' => 'Delay between each character reveal.',
			'type' => 'number',
			'step' => 0.005,
			'min' => 0.01,
			'max' => 0.12,
			'inline' => true,
			'default' => 0.05,
		],
		'revealDuration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Reveal duration',
			'description' => 'Duration of each character reveal.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 1.5,
			'inline' => true,
			'default' => 3.2,
		],
		'startScale' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Start scale',
			'description' => 'Starting scale before characters settle.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.2,
			'max' => 1,
			'inline' => true,
			'default' => 0.4,
		],
		'blurAmount' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Blur amount',
			'description' => 'Initial blur amount in pixels.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 30,
			'inline' => true,
			'default' => 18,
		],
		'holdDuration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Hold duration',
			'description' => 'Pause duration after the full reveal completes.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 1.2,
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Loop',
			'description' => 'Automatically replay the animation on a loop.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'scrub' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Scrub',
			'description' => 'Links the reveal to scroll progress instead of playing on mount. Disables looping and the replay button.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'scrollStart' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Scroll start',
			'description' => 'ScrollTrigger start value used when scrub is enabled.',
			'type' => 'text',
			'default' => 'top 80%',
		],
		'scrollEnd' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Scroll end',
			'description' => 'ScrollTrigger end value used when scrub is enabled.',
			'type' => 'text',
			'default' => 'bottom 20%',
		],
		'showReplayButton' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Show replay button',
			'description' => 'Shows the built-in replay button inside the component.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'Text to reveal; \\n starts a new line.',
			'type' => 'textarea',
			'default' => 'Built for seamless interactions.
Designed with thoughtful motion.
Made to feel unforgettable.',
		],
		'replayLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Replay button',
			'type' => 'text',
			'default' => 'Replay animation',
		],
	],
	'props' => [
		'backgroundColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'characterStagger' => [
			'kind' => 'number',
		],
		'revealDuration' => [
			'kind' => 'number',
		],
		'startScale' => [
			'kind' => 'number',
		],
		'blurAmount' => [
			'kind' => 'number',
		],
		'holdDuration' => [
			'kind' => 'number',
		],
		'loop' => [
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
		'showReplayButton' => [
			'kind' => 'bool',
		],
		'text' => [
			'kind' => 'textarea',
		],
		'replayLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
		],
		[
			'key' => 'replay',
			'label' => 'Replay button',
			'type' => 'box',
		],
	],
];
