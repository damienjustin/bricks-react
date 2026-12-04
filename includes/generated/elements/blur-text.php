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
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'The text content to animate.',
			'type' => 'text',
			'default' => 'Isn\'t this so cool?!',
		],
		'effect' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Effect',
			'description' => 'How each piece comes in. Blur slides in from a side, zoom shrinks down from large, tilt swings in on a slight 3D angle, focus sharpens in place like a camera focus pull and drift glides in sideways with a lean that relaxes.',
			'type' => 'select',
			'options' => [
				'blur' => 'Blur',
				'zoom' => 'Zoom',
				'tilt' => 'Tilt',
				'focus' => 'Focus',
				'drift' => 'Drift',
			],
			'inline' => true,
			'default' => 'blur',
		],
		'animateBy' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animate by',
			'description' => 'Whether each word or each letter comes into focus on its own.',
			'type' => 'select',
			'options' => [
				'words' => 'Words',
				'letters' => 'Letters',
			],
			'inline' => true,
			'default' => 'words',
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Side the words or letters move in from. Drift always glides sideways, from the right only when set to right.',
			'type' => 'select',
			'options' => [
				'top' => 'Top',
				'bottom' => 'Bottom',
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'top',
		],
		'staggerFrom' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger from',
			'description' => 'Where the stagger starts: the first piece, the middle, the last piece or a shuffled order.',
			'type' => 'select',
			'options' => [
				'start' => 'Start',
				'center' => 'Center',
				'end' => 'End',
				'random' => 'Random',
			],
			'inline' => true,
			'default' => 'start',
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'When the text comes in. View waits until it scrolls into view and load starts right away. Hover and click show the text and replay it each time it is hovered or clicked.',
			'type' => 'select',
			'options' => [
				'view' => 'View',
				'load' => 'Load',
				'hover' => 'Hover',
				'click' => 'Click',
			],
			'inline' => true,
			'default' => 'view',
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Delay',
			'description' => 'Delay between animations for each word/letter (in ms).',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'stepDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Step duration',
			'description' => 'The time taken for each step of the animation (in seconds).',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Keeps replaying: the text holds, blurs back out and comes in again.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'loopDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop delay',
			'description' => 'How long the text stays sharp before it blurs out again when looping, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'blur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur',
			'description' => 'How blurred each word or letter starts, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'distance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Distance',
			'description' => 'How far each word or letter travels into place, in px. 0 keeps them still so they only come into focus.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text color',
			'description' => 'Color of the text. Follows the surrounding text color by default.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'currentColor',
			],
		],
		'fromColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Start color',
			'description' => 'Color each word or letter starts from before it settles to the text color.',
			'type' => 'color',
			'inline' => true,
		],
		'focusOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Focus on hover',
			'description' => 'Hovering a word keeps it sharp while the other words soften and dim.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'threshold' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Threshold',
			'description' => 'Intersection threshold for triggering the animation.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'rootMargin' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Root margin',
			'description' => 'Root margin for the intersection observer.',
			'type' => 'text',
			'default' => '0px',
		],
		'tag' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'HTML tag',
			'description' => 'Element the text renders as, for SEO and document outline.',
			'type' => 'select',
			'options' => [
				'p' => 'P',
				'div' => 'Div',
				'span' => 'Span',
				'h1' => 'H1',
				'h2' => 'H2',
				'h3' => 'H3',
				'h4' => 'H4',
				'h5' => 'H5',
				'h6' => 'H6',
			],
			'inline' => true,
			'default' => 'p',
		],
		'align' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Alignment',
			'description' => 'Alignment of the words. They sit in a flexible row, which the text alignment of Typography does not move.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'center' => 'Center',
				'right' => 'Right',
			],
			'inline' => true,
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'effect' => [
			'kind' => 'select',
		],
		'animateBy' => [
			'kind' => 'select',
		],
		'direction' => [
			'kind' => 'select',
		],
		'staggerFrom' => [
			'kind' => 'select',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'delay' => [
			'kind' => 'number',
		],
		'stepDuration' => [
			'kind' => 'number',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'loopDelay' => [
			'kind' => 'number',
		],
		'blur' => [
			'kind' => 'number',
		],
		'distance' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
		'fromColor' => [
			'kind' => 'color',
		],
		'focusOnHover' => [
			'kind' => 'bool',
		],
		'threshold' => [
			'kind' => 'number',
		],
		'rootMargin' => [
			'kind' => 'text',
		],
		'tag' => [
			'kind' => 'select',
		],
		'align' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'word',
			'label' => 'Words',
			'type' => 'text',
		],
		[
			'key' => 'piece',
			'label' => 'Animated pieces',
			'type' => 'text',
			'selector' => '[data-blur-piece]',
		],
	],
];
