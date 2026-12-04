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
		'texts' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Words',
			'description' => 'The texts to rotate through.',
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
					'text' => 'React',
				],
				[
					'id' => 'rbb1',
					'text' => 'Bits',
				],
				[
					'id' => 'rbb2',
					'text' => 'Is',
				],
				[
					'id' => 'rbb3',
					'text' => 'Cool!',
				],
			],
		],
		'effect' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Effect',
			'description' => 'How letters swap. Flip rolls them over like a drum, blur dissolves them, scale zooms through and drop lets them fall in with a small bounce.',
			'type' => 'select',
			'options' => [
				'slide' => 'Slide',
				'flip' => 'Flip',
				'blur' => 'Blur',
				'scale' => 'Scale',
				'drop' => 'Drop',
			],
			'inline' => true,
			'default' => 'slide',
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way letters travel. Drop always falls from above.',
			'type' => 'select',
			'options' => [
				'up' => 'Up',
				'down' => 'Down',
			],
			'inline' => true,
			'default' => 'up',
		],
		'highlight' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Highlight',
			'description' => 'Puts the rotating text on a colored block that smoothly resizes to fit each new text, with a text color picked for contrast.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'highlightColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Highlight color',
			'description' => 'Color of the highlight block. Hex or rgb colors also set a readable text color automatically.',
			'type' => 'color',
			'inline' => true,
		],
		'rotationInterval' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation interval',
			'description' => 'Time each text stays on screen, in milliseconds.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 2000,
		],
		'blur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur',
			'description' => 'Blurs letters as they come and go, in px. The blur effect uses 10 when this is 0.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'staggerDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger duration',
			'description' => 'Delay between letters, in seconds.',
			'type' => 'number',
			'step' => 0.001,
			'inline' => true,
			'default' => 0.025,
		],
		'staggerFrom' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger from',
			'description' => 'Which letter moves first. A number starts from that letter, random shuffles the order.',
			'type' => 'select',
			'options' => [
				'first' => 'First',
				'last' => 'Last',
				'center' => 'Center',
				'random' => 'Random',
			],
			'inline' => true,
			'default' => 'last',
		],
		'splitBy' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Split by',
			'description' => 'How each text is split into moving pieces. Any other string is used as the separator.',
			'type' => 'select',
			'options' => [
				'characters' => 'Characters',
				'words' => 'Words',
				'lines' => 'Lines',
			],
			'inline' => true,
			'default' => 'characters',
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Goes back to the first text after the last one.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'auto' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Auto',
			'description' => 'Rotates on its own. Turn off to drive it with the ref methods.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Holds the current text while the pointer is over it.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'animatePresenceMode' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Swap mode',
			'description' => '\'wait\' lets the old text leave before the new one enters, \'sync\' runs both at once.',
			'type' => 'select',
			'options' => [
				'wait' => 'One after the other',
				'sync' => 'At the same time',
			],
			'inline' => true,
			'default' => 'wait',
		],
		'animatePresenceInitial' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animate the first text',
			'description' => 'Animates the first text in on mount.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'texts' => [
			'kind' => 'strings',
		],
		'effect' => [
			'kind' => 'select',
		],
		'direction' => [
			'kind' => 'select',
		],
		'highlight' => [
			'kind' => 'bool',
		],
		'highlightColor' => [
			'kind' => 'color',
		],
		'rotationInterval' => [
			'kind' => 'number',
		],
		'blur' => [
			'kind' => 'number',
		],
		'staggerDuration' => [
			'kind' => 'number',
		],
		'staggerFrom' => [
			'kind' => 'select',
		],
		'splitBy' => [
			'kind' => 'select',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'auto' => [
			'kind' => 'bool',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
		'animatePresenceMode' => [
			'kind' => 'select',
		],
		'animatePresenceInitial' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'box',
			'label' => 'Highlight block',
			'type' => 'box',
			'selector' => '.text-rotate-highlight',
		],
		[
			'key' => 'letter',
			'label' => 'Letters',
			'type' => 'text',
			'selector' => '.text-rotate-element',
		],
		[
			'key' => 'word',
			'label' => 'Words',
			'type' => 'text',
			'selector' => '.text-rotate-word',
		],
	],
];
