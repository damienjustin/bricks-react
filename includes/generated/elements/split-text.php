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
		'tag' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Tag',
			'description' => 'HTML tag to render: "h1", "h2", "h3", "h4", "h5", "h6", "p" or "span".',
			'type' => 'select',
			'options' => [
				'h1' => 'H1',
				'h2' => 'H2',
				'h3' => 'H3',
				'h4' => 'H4',
				'h5' => 'H5',
				'h6' => 'H6',
				'p' => 'P',
				'span' => 'Span',
			],
			'inline' => true,
			'default' => 'p',
		],
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'The text content to animate.',
			'type' => 'text',
			'default' => 'Hello, you!',
		],
		'effect' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Effect',
			'description' => 'Reveal style. Rise slides pieces up, fade dissolves them in, blur pulls them into focus, flip swings them up in 3D, pop scales them in with a soft overshoot, skew slides them in leaning and wave lets a crest travel across. Ignored when from or to is set.',
			'type' => 'select',
			'options' => [
				'rise' => 'Rise',
				'fade' => 'Fade',
				'blur' => 'Blur',
				'flip' => 'Flip',
				'pop' => 'Pop',
				'skew' => 'Skew',
				'wave' => 'Wave',
			],
			'inline' => true,
			'default' => 'rise',
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'When the reveal plays. View waits until the text scrolls into view, load plays right away, hover and click play it in view and replay it on every hover or click.',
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
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Animates the pieces out and back in again, over and over.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'loopDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop delay',
			'description' => 'Pause in seconds between the end of a reveal and the next loop.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'hoverEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover effect',
			'description' => 'Interaction after the reveal. Lift raises the pieces near the cursor with a soft falloff, wave sends a ripple through the text from where the cursor enters.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'lift' => 'Lift',
				'wave' => 'Wave',
			],
			'inline' => true,
			'default' => 'lift',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Text color. Follows the surrounding text color when not set.',
			'type' => 'color',
			'inline' => true,
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Color each piece passes through while it reveals before settling on the text color.',
			'type' => 'color',
			'inline' => true,
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Delay',
			'description' => 'Delay between animations for each letter (in ms).',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Duration of each letter animation (in seconds).',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.25,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'GSAP easing for the reveal. Each effect brings its own ease when not set.',
			'type' => 'text',
		],
		'splitType' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Split type',
			'description' => 'Split type: "chars", "words", "lines", or "words, chars".',
			'type' => 'select',
			'options' => [
				'chars' => 'Chars',
				'words' => 'Words',
				'lines' => 'Lines',
				'words, chars' => 'Words, chars',
			],
			'inline' => true,
			'default' => 'chars',
		],
		'staggerFrom' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger from',
			'description' => 'Where the stagger starts, so pieces can ripple out from the middle, the ends or in random order.',
			'type' => 'select',
			'options' => [
				'start' => 'Start',
				'center' => 'Center',
				'end' => 'End',
				'edges' => 'Edges',
				'random' => 'Random',
			],
			'inline' => true,
			'default' => 'start',
		],
		'mask' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Mask',
			'description' => 'Clips each piece to its own box so it slides out from behind an edge instead of floating in.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'threshold' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Threshold',
			'description' => 'Intersection threshold to trigger the animation (0-1).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'rootMargin' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Root margin',
			'description' => 'Root margin for the ScrollTrigger.',
			'type' => 'text',
			'default' => '-100px',
		],
		'textAlign' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text align',
			'description' => 'Text alignment: \'left\', \'center\', \'right\', etc.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'center' => 'Center',
				'right' => 'Right',
				'justify' => 'Justify',
			],
			'inline' => true,
			'default' => 'center',
		],
	],
	'props' => [
		'tag' => [
			'kind' => 'select',
		],
		'text' => [
			'kind' => 'text',
		],
		'effect' => [
			'kind' => 'select',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'loopDelay' => [
			'kind' => 'number',
		],
		'hoverEffect' => [
			'kind' => 'select',
		],
		'color' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'delay' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'text',
		],
		'splitType' => [
			'kind' => 'select',
		],
		'staggerFrom' => [
			'kind' => 'select',
		],
		'mask' => [
			'kind' => 'bool',
		],
		'threshold' => [
			'kind' => 'number',
		],
		'rootMargin' => [
			'kind' => 'text',
		],
		'textAlign' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'char',
			'label' => 'Letters',
			'type' => 'text',
			'selector' => '.split-char',
		],
		[
			'key' => 'word',
			'label' => 'Words',
			'type' => 'text',
			'selector' => '.split-word',
		],
		[
			'key' => 'line',
			'label' => 'Lines',
			'type' => 'text',
			'selector' => '.split-line',
		],
	],
];
