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
			'label' => 'Sentences',
			'description' => 'A sentence, or a list of sentences typed one after another.',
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
					'text' => 'Text typing effect',
				],
				[
					'id' => 'rbb1',
					'text' => 'for your websites',
				],
				[
					'id' => 'rbb2',
					'text' => 'Happy coding!',
				],
			],
		],
		'as' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'As',
			'description' => 'The element to render, such as h1 or span.',
			'type' => 'select',
			'options' => [
				'div' => 'Div',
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
			'default' => 'div',
		],
		'prefix' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Prefix',
			'description' => 'Static text shown before the typed part, such as "We build " in front of rotating words.',
			'type' => 'text',
		],
		'prefixColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Prefix color',
			'description' => 'Color of the prefix. Follows the surrounding text color by default.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'currentColor',
			],
		],
		'typingSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Typing speed',
			'description' => 'Delay between typed characters, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 75,
		],
		'initialDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Initial delay',
			'description' => 'Wait before a sentence starts typing, in ms.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'pauseDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Pause duration',
			'description' => 'How long a finished sentence stays before it is cleared, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1500,
		],
		'deletingSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Deleting speed',
			'description' => 'Delay between deleted characters, in ms. In select mode, how fast the highlight grows.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'deleteMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Delete mode',
			'description' => 'How a sentence is cleared: erased one character at a time, or highlighted like selected text and then removed at once.',
			'type' => 'select',
			'options' => [
				'backspace' => 'Backspace',
				'select' => 'Select',
			],
			'inline' => true,
			'default' => 'backspace',
		],
		'typeEffect' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Type effect',
			'description' => 'How each character appears as it is typed: instantly, fading in, sharpening from a blur, or rising into place.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'fade' => 'Fade',
				'blur' => 'Blur',
				'rise' => 'Rise',
			],
			'inline' => true,
			'default' => 'none',
		],
		'mistakes' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Mistakes',
			'description' => 'From 0 to 1. How often a wrong key is hit. The typo is noticed after a beat, erased, and corrected, like a person typing.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'variableSpeed__min' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Random typing delay min (ms)',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'variableSpeed__max' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Random typing delay max (ms)',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Starts over after the last sentence. When off, the last sentence stays.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showCursor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Show cursor',
			'description' => 'Shows a blinking cursor at the typing position.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'cursorStyle' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor style',
			'description' => 'Shape of the cursor. Bar, block and underscore are drawn to fit the font. Character uses cursorCharacter.',
			'type' => 'select',
			'options' => [
				'character' => 'Character',
				'bar' => 'Bar',
				'block' => 'Block',
				'underscore' => 'Underscore',
			],
			'inline' => true,
			'default' => 'underscore',
		],
		'cursorCharacter' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor character',
			'description' => 'Character or React node used as the cursor when cursorStyle is character.',
			'type' => 'text',
		],
		'cursorColor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor color',
			'description' => 'Color of the cursor. Follows the surrounding text color by default.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'currentColor',
			],
		],
		'cursorBlinkDuration' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor blink duration',
			'description' => 'Half the length of one blink, in seconds. The cursor fades softly and stays solid while typing.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'cursorGlide' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor glide',
			'description' => 'Glides the cursor smoothly to each new position instead of jumping.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hideCursorWhileTyping' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hide cursor while typing',
			'description' => 'Fades the cursor out while characters are being typed or cleared.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'textColors' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text colors',
			'description' => 'Colors for the sentences, used in turn.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'color' => [
					'label' => 'Color',
					'type' => 'color',
				],
				'label' => [
					'label' => 'Name (optional)',
					'type' => 'text',
				],
			],
		],
		'startOnVisible' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Start on visible',
			'description' => 'Waits until the text scrolls into view before typing.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'reverseMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Reverse mode',
			'description' => 'Reveals each sentence from its last character back to its first.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'text' => [
			'kind' => 'strings',
		],
		'as' => [
			'kind' => 'select',
		],
		'prefix' => [
			'kind' => 'text',
		],
		'prefixColor' => [
			'kind' => 'color',
		],
		'typingSpeed' => [
			'kind' => 'number',
		],
		'initialDelay' => [
			'kind' => 'number',
		],
		'pauseDuration' => [
			'kind' => 'number',
		],
		'deletingSpeed' => [
			'kind' => 'number',
		],
		'deleteMode' => [
			'kind' => 'select',
		],
		'typeEffect' => [
			'kind' => 'select',
		],
		'mistakes' => [
			'kind' => 'number',
		],
		'variableSpeed' => [
			'kind' => 'struct',
			'fields' => [
				'min' => 'number',
				'max' => 'number',
			],
		],
		'loop' => [
			'kind' => 'bool',
		],
		'showCursor' => [
			'kind' => 'bool',
		],
		'cursorStyle' => [
			'kind' => 'select',
		],
		'cursorCharacter' => [
			'kind' => 'text',
		],
		'cursorColor' => [
			'kind' => 'color',
		],
		'cursorBlinkDuration' => [
			'kind' => 'number',
		],
		'cursorGlide' => [
			'kind' => 'bool',
		],
		'hideCursorWhileTyping' => [
			'kind' => 'bool',
		],
		'textColors' => [
			'kind' => 'colors',
		],
		'startOnVisible' => [
			'kind' => 'bool',
		],
		'reverseMode' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'prefix',
			'label' => 'Prefix',
			'type' => 'text',
			'selector' => '.text-type__prefix',
		],
		[
			'key' => 'char',
			'label' => 'Typed text',
			'type' => 'text',
			'selector' => '.text-type__char',
		],
		[
			'key' => 'selected',
			'label' => 'Selected letters',
			'type' => 'box',
			'selector' => '.text-type__char--selected',
		],
		[
			'key' => 'cursor',
			'label' => 'Cursor',
			'type' => 'box',
			'selector' => '.text-type__cursor',
		],
	],
];
