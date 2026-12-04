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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'children' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'The text to animate. Plain text is split into letters or words, anything else moves in as one piece.',
			'type' => 'textarea',
			'default' => 'React Bits',
		],
		'effect' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Effect',
			'description' => 'How the pieces arrive. Float stretches them up out of a slot, flip rolls them in on a drum, scatter assembles them from random spots, blur pulls them into focus and wave makes them swell in on a rolling wave.',
			'type' => 'select',
			'options' => [
				'float' => 'Float',
				'flip' => 'Flip',
				'scatter' => 'Scatter',
				'blur' => 'Blur',
				'wave' => 'Wave',
			],
			'inline' => true,
			'default' => 'float',
		],
		'splitBy' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Split by',
			'description' => 'Animate each letter on its own or each word as one piece.',
			'type' => 'select',
			'options' => [
				'chars' => 'Chars',
				'words' => 'Words',
			],
			'inline' => true,
			'default' => 'chars',
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Whether the pieces come in from below or from above.',
			'type' => 'select',
			'options' => [
				'up' => 'Up',
				'down' => 'Down',
			],
			'inline' => true,
			'default' => 'up',
		],
		'order' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Order',
			'description' => 'Which pieces go first. The order is fixed, so random looks the same on every visit.',
			'type' => 'select',
			'options' => [
				'start' => 'Start',
				'end' => 'End',
				'center' => 'Center',
				'edges' => 'Edges',
				'random' => 'Random',
			],
			'inline' => true,
			'default' => 'start',
		],
		'fromColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'From color',
			'description' => 'Color the pieces start in before they settle into the text color. Keep currentColor for no color change.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'currentColor',
			],
		],
		'animationDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation duration',
			'description' => 'Length of each piece\'s move compared to the stagger. Higher values move the pieces more together.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'Any GSAP ease, such as \'power3.out\', \'elastic.out(1, 0.45)\' or \'none\'.',
			'type' => 'text',
			'default' => 'back.inOut(2)',
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Delay between pieces. Higher values make the text form one piece at a time.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.03,
		],
		'distance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Distance',
			'description' => 'How far the pieces travel, as a percentage of their height. For flip it sets the size of the drum they roll around, for scatter how widely they start apart.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 120,
		],
		'stretch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stretch',
			'description' => 'How tall the pieces are stretched while they rise in the float and wave effects. 1 keeps their shape.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.3,
		],
		'smoothing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smoothing',
			'description' => 'Seconds the pieces take to catch up with the scroll. 0 ties them to it directly.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'scrollStart' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll start',
			'description' => 'Scroll position where the animation starts, in ScrollTrigger syntax.',
			'type' => 'text',
			'default' => 'center bottom+=50%',
		],
		'scrollEnd' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll end',
			'description' => 'Scroll position where the pieces settle. Text near the end of the page still settles fully.',
			'type' => 'text',
			'default' => 'bottom bottom-=40%',
		],
		'tag' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'HTML tag',
			'description' => 'Element the text renders as, for SEO and document outline.',
			'type' => 'select',
			'options' => [
				'h1' => 'H1',
				'h2' => 'H2',
				'h3' => 'H3',
				'h4' => 'H4',
				'h5' => 'H5',
				'h6' => 'H6',
				'p' => 'P',
				'div' => 'Div',
				'span' => 'Span',
			],
			'inline' => true,
			'default' => 'h2',
		],
	],
	'props' => [
		'children' => [
			'kind' => 'text',
		],
		'effect' => [
			'kind' => 'select',
		],
		'splitBy' => [
			'kind' => 'select',
		],
		'direction' => [
			'kind' => 'select',
		],
		'order' => [
			'kind' => 'select',
		],
		'fromColor' => [
			'kind' => 'color',
		],
		'animationDuration' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'text',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'distance' => [
			'kind' => 'number',
		],
		'stretch' => [
			'kind' => 'number',
		],
		'smoothing' => [
			'kind' => 'number',
		],
		'scrollStart' => [
			'kind' => 'text',
		],
		'scrollEnd' => [
			'kind' => 'text',
		],
		'tag' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
			'selector' => '.scroll-float-text',
		],
		[
			'key' => 'char',
			'label' => 'Letters',
			'type' => 'text',
			'selector' => '.scroll-float-char',
		],
		[
			'key' => 'word',
			'label' => 'Words',
			'type' => 'text',
			'selector' => '.scroll-float-word',
		],
	],
];
