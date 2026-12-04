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
		'sentence' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Sentence',
			'description' => 'The text to display with the focus animation.',
			'type' => 'text',
			'default' => 'True Focus',
		],
		'separator' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Word separator',
			'description' => 'Splits the sentence into the pieces that take focus in turn. A space by default.',
			'type' => 'text',
			'default' => ' ',
		],
		'focusStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Focus style',
			'description' => 'How the focused word is marked: corner brackets, a full outline, a bar underneath, or a soft filled block behind the word.',
			'type' => 'select',
			'options' => [
				'brackets' => 'Brackets',
				'box' => 'Box',
				'underline' => 'Underline',
				'highlight' => 'Highlight',
			],
			'inline' => true,
			'default' => 'brackets',
		],
		'borderColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border color',
			'description' => 'Color of the brackets, box or underline.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#5227ff',
			],
		],
		'highlightColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Highlight color',
			'description' => 'Color of the block in the highlight style, drawn softly so the text stays readable. Uses the border color when not set.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#5227ff',
			],
		],
		'glowColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow color',
			'description' => 'Color of a soft glow around the brackets, box or underline. No glow by default.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
		],
		'focusScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Focus scale',
			'description' => 'Scales up the focused word, for example 1.06. The frame grows with it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'blurAmount' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur amount',
			'description' => 'Blur on the words that are out of focus, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'unfocusedOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Unfocused opacity',
			'description' => 'Opacity of the words that are out of focus, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'easing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Easing',
			'description' => 'How the frame moves between words: a smooth glide, or a spring that slightly overshoots and settles.',
			'type' => 'select',
			'options' => [
				'smooth' => 'Smooth',
				'spring' => 'Spring',
			],
			'inline' => true,
			'default' => 'smooth',
		],
		'order' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Order',
			'description' => 'Moves the focus to the next word in reading order, or to a random other word.',
			'type' => 'select',
			'options' => [
				'sequential' => 'Sequential',
				'random' => 'Random',
			],
			'inline' => true,
			'default' => 'sequential',
		],
		'manualMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Manual mode',
			'description' => 'Moves the focus to the hovered word instead of cycling on its own.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'animationDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation duration',
			'description' => 'How long the frame takes to move to the next word, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'pauseBetweenAnimations' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Pause between animations',
			'description' => 'How long the focus rests on each word before moving on, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'cornerSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Corner size',
			'description' => 'Length of each corner bracket, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'borderWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border width',
			'description' => 'Thickness of the brackets, box or underline, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'align' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Alignment',
			'description' => 'Alignment of the words. Centered by default.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'center' => 'Center',
				'right' => 'Right',
			],
			'inline' => true,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Space between words',
			'description' => 'Any CSS length; a number is in pixels.',
			'placeholder' => '1em',
			'type' => 'text',
		],
	],
	'props' => [
		'sentence' => [
			'kind' => 'text',
		],
		'separator' => [
			'kind' => 'text',
		],
		'focusStyle' => [
			'kind' => 'select',
		],
		'borderColor' => [
			'kind' => 'color',
		],
		'highlightColor' => [
			'kind' => 'color',
		],
		'glowColor' => [
			'kind' => 'color',
		],
		'focusScale' => [
			'kind' => 'number',
		],
		'blurAmount' => [
			'kind' => 'number',
		],
		'unfocusedOpacity' => [
			'kind' => 'number',
		],
		'easing' => [
			'kind' => 'select',
		],
		'order' => [
			'kind' => 'select',
		],
		'manualMode' => [
			'kind' => 'bool',
		],
		'animationDuration' => [
			'kind' => 'number',
		],
		'pauseBetweenAnimations' => [
			'kind' => 'number',
		],
		'cornerSize' => [
			'kind' => 'number',
		],
		'borderWidth' => [
			'kind' => 'number',
		],
		'align' => [
			'kind' => 'select',
		],
		'gap' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'word',
			'label' => 'Words',
			'type' => 'text',
			'selector' => '.focus-word',
		],
		[
			'key' => 'active',
			'label' => 'Focused word',
			'type' => 'text',
			'selector' => '.focus-word.active',
		],
		[
			'key' => 'corner',
			'label' => 'Brackets',
			'type' => 'surface',
			'selector' => '.focus-frame .corner',
		],
		[
			'key' => 'box',
			'label' => 'Box / underline',
			'type' => 'surface',
			'selector' => '.focus-box, .focus-underline',
		],
		[
			'key' => 'highlight',
			'label' => 'Highlight',
			'type' => 'surface',
			'selector' => '.focus-highlight',
		],
	],
];
