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
			'description' => 'The text content to shuffle.',
			'type' => 'text',
			'default' => 'React Bits',
		],
		'effect' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Effect',
			'description' => 'How each letter cycles: a reel that slides past, a card that flips in 3D through random glyphs, or glyphs that spin in place with motion blur and settle sharp.',
			'type' => 'select',
			'options' => [
				'slide' => 'Slide',
				'flip' => 'Flip',
				'blur' => 'Blur',
			],
			'inline' => true,
			'default' => 'slide',
		],
		'shuffleDirection' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Shuffle direction',
			'description' => 'Direction letters travel. Flip turns around the matching axis.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
				'up' => 'Up',
				'down' => 'Down',
			],
			'inline' => true,
			'default' => 'right',
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Duration (s) of each letter’s shuffle.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'maxDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Random delay (max)',
			'description' => 'Longest random delay (s) before a letter starts, when animationMode is "random".',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'GSAP ease for the motion and color shift. Back eases make letters overshoot as they land.',
			'type' => 'text',
			'default' => 'power3.out',
		],
		'threshold' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Threshold',
			'description' => 'Portion of the element that must enter view before starting.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'rootMargin' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Root margin',
			'description' => 'ScrollTrigger start offset (px, %, etc.).',
			'type' => 'text',
			'default' => '-100px',
		],
		'tag' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Tag',
			'description' => 'HTML tag to render for the text container.',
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
		'textAlign' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text align',
			'description' => 'Text alignment applied via inline style.',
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
		'shuffleTimes' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Shuffle times',
			'description' => 'How many interim glyphs each letter passes through before it lands.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'animationMode' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation mode',
			'description' => 'Order the letters start in: odd letters then even ones, left to right, outward from the middle, or after random delays.',
			'type' => 'select',
			'options' => [
				'evenodd' => 'Evenodd',
				'sequence' => 'Sequence',
				'center' => 'Center',
				'random' => 'Random',
			],
			'inline' => true,
			'default' => 'evenodd',
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Repeat the shuffle indefinitely.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'loopDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop delay',
			'description' => 'Delay (s) between loop repeats.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Delay (s) between letters starting, in every mode except "random".',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.03,
		],
		'scrambleCharset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scramble charset',
			'description' => 'Characters to use for interim scrambles; empty keeps original copies.',
			'type' => 'text',
		],
		'motionBlur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Motion blur',
			'description' => 'Smears the sliding reel along its direction while it moves fast, then lands sharp. Slide effect only.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Text color. Follows the surrounding text color when unset.',
			'type' => 'color',
			'inline' => true,
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Color of the interim glyphs while letters are in flight. Settled letters keep the text color.',
			'type' => 'color',
			'inline' => true,
		],
		'colorFrom' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color from',
			'description' => 'Color each letter starts in, fading to its final color as it lands.',
			'type' => 'color',
			'inline' => true,
		],
		'colorTo' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color to',
			'description' => 'Color each letter fades to as it lands, and keeps afterwards.',
			'type' => 'color',
			'inline' => true,
		],
		'triggerOnce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger once',
			'description' => 'Auto-run only on first scroll into view.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'respectReducedMotion' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Respect reduced motion',
			'description' => 'Shows the text right away, without shuffling, if the user prefers reduced motion.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'triggerOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Trigger on hover',
			'description' => 'Allow re-playing the animation on hover after it completes.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hoverRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover radius',
			'description' => 'With hover replay on, only letters within this distance (px) of the cursor reshuffle, closer ones longer and through more glyphs. 0 replays the whole text.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'effect' => [
			'kind' => 'select',
		],
		'shuffleDirection' => [
			'kind' => 'select',
		],
		'duration' => [
			'kind' => 'number',
		],
		'maxDelay' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'text',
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
		'textAlign' => [
			'kind' => 'select',
		],
		'shuffleTimes' => [
			'kind' => 'number',
		],
		'animationMode' => [
			'kind' => 'select',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'loopDelay' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'scrambleCharset' => [
			'kind' => 'text',
		],
		'motionBlur' => [
			'kind' => 'bool',
		],
		'color' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'colorFrom' => [
			'kind' => 'color',
		],
		'colorTo' => [
			'kind' => 'color',
		],
		'triggerOnce' => [
			'kind' => 'bool',
		],
		'respectReducedMotion' => [
			'kind' => 'bool',
		],
		'triggerOnHover' => [
			'kind' => 'bool',
		],
		'hoverRadius' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'char',
			'label' => 'Letters',
			'type' => 'text',
			'selector' => '.shuffle-char',
		],
	],
];
