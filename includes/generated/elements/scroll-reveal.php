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
			'description' => 'The text to reveal. Plain text is split into words, characters or lines, anything else is revealed as one piece.',
			'type' => 'textarea',
			'default' => 'When does a man die? When he is hit by a bullet? No! When he suffers a disease? No! When he ate a soup made out of a poisonous mushroom? No! A man dies when he is forgotten!',
		],
		'highlightColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Highlight color',
			'description' => 'Accent each word lights up to while it is being revealed, before it settles to the text color. Leave empty for no highlight.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5a1f',
			],
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mode',
			'description' => '\'scrub\' ties the reveal to the scroll position, \'enter\' plays it once when the text scrolls into view.',
			'type' => 'select',
			'options' => [
				'scrub' => 'Scrub',
				'enter' => 'Enter',
			],
			'inline' => true,
			'default' => 'scrub',
		],
		'splitBy' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Split by',
			'description' => 'What each step of the reveal is. \'lines\' groups the words of each rendered line and regroups on resize.',
			'type' => 'select',
			'options' => [
				'words' => 'Words',
				'chars' => 'Chars',
				'lines' => 'Lines',
			],
			'inline' => true,
			'default' => 'words',
		],
		'effect' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Effect',
			'description' => 'How each piece appears. \'fade\' brightens in place, \'rise\' slides up from behind its own baseline, \'flip\' stands up from flat and \'scale\' pops up from small.',
			'type' => 'select',
			'options' => [
				'fade' => 'Fade',
				'rise' => 'Rise',
				'flip' => 'Flip',
				'scale' => 'Scale',
			],
			'inline' => true,
			'default' => 'fade',
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Spacing between pieces. Higher values reveal them one at a time instead of in a soft wave. In enter mode it is in seconds.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Seconds each piece takes to appear when mode is \'enter\'.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'smoothing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smoothing',
			'description' => 'Seconds the reveal takes to catch up with the scroll. 0 ties it to the scroll directly.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'enableBlur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Enable blur',
			'description' => 'Starts each piece out of focus and sharpens it as it appears.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'blurStrength' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur strength',
			'description' => 'How blurred the pieces start, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'baseOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Base opacity',
			'description' => 'Opacity of the pieces before they are revealed, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'baseRotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Base rotation',
			'description' => 'Tilt of the whole block before it levels out, in degrees. 0 keeps it level.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'baseOffset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Base offset',
			'description' => 'How far below its place each piece starts, in px. Pieces rise into place as they appear.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'rotationEnd' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation end',
			'description' => 'Scroll position where the block finishes leveling out in scrub mode, in ScrollTrigger syntax.',
			'type' => 'text',
			'default' => 'bottom bottom',
		],
		'wordAnimationEnd' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Word animation end',
			'description' => 'Scroll position where every piece is fully revealed in scrub mode. Text near the end of the page still finishes.',
			'type' => 'text',
			'default' => 'bottom bottom',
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
		'highlightColor' => [
			'kind' => 'color',
		],
		'mode' => [
			'kind' => 'select',
		],
		'splitBy' => [
			'kind' => 'select',
		],
		'effect' => [
			'kind' => 'select',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'smoothing' => [
			'kind' => 'number',
		],
		'enableBlur' => [
			'kind' => 'bool',
		],
		'blurStrength' => [
			'kind' => 'number',
		],
		'baseOpacity' => [
			'kind' => 'number',
		],
		'baseRotation' => [
			'kind' => 'number',
		],
		'baseOffset' => [
			'kind' => 'number',
		],
		'rotationEnd' => [
			'kind' => 'text',
		],
		'wordAnimationEnd' => [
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
			'selector' => '.scroll-reveal-text',
		],
		[
			'key' => 'piece',
			'label' => 'Words / letters',
			'type' => 'text',
			'selector' => '.scroll-reveal-piece',
		],
	],
];
