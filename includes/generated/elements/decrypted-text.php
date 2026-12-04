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
			'description' => 'The text to decrypt.',
			'type' => 'text',
			'default' => 'Hover me to decrypt!',
		],
		'effect' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Effect',
			'description' => 'How letters decode. Scramble swaps glyphs in place, flip rolls each glyph in vertically and lands the real letter with a soft bounce, fade keeps scrambled glyphs faint and brightens them as they resolve.',
			'type' => 'select',
			'options' => [
				'scramble' => 'Scramble',
				'flip' => 'Flip',
				'fade' => 'Fade',
			],
			'inline' => true,
			'default' => 'scramble',
		],
		'scrambleColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scrambled letters color',
			'description' => 'Color of letters while they are scrambled. Each letter eases back to the text color as it decodes. Leave empty to keep the text color.',
			'type' => 'color',
			'inline' => true,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Time between steps, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 60,
		],
		'maxIterations' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max iterations',
			'description' => 'How many steps the letters scramble before settling when not sequential. Also sets how long letters keep scrambling after the cursor passes with hoverRadius.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'sequential' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sequential',
			'description' => 'Reveals one letter per step instead of all at once.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'revealDirection' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Reveal direction',
			'description' => 'Where the sequential reveal starts. Random uncovers the letters in a shuffled order.',
			'type' => 'select',
			'options' => [
				'start' => 'Start',
				'end' => 'End',
				'center' => 'Center',
				'random' => 'Random',
			],
			'inline' => true,
			'default' => 'start',
		],
		'useOriginalCharsOnly' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scramble with the text’s own letters',
			'description' => 'Scrambles using only the letters already in the text.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'characters' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Characters',
			'description' => 'The pool of characters used while scrambling.',
			'type' => 'textarea',
			'default' => 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz!@#$%^&*()_+',
		],
		'animateOn' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animate on',
			'description' => 'What starts the decryption. View and click start scrambled, so the real text never flashes first.',
			'type' => 'select',
			'options' => [
				'view' => 'View',
				'hover' => 'Hover',
				'inViewHover' => 'In view hover',
				'click' => 'Click',
			],
			'inline' => true,
			'default' => 'inViewHover',
		],
		'clickMode' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click mode',
			'description' => 'With click, decrypt once or toggle back and forth. Only applies when animateOn is \'click\'.',
			'type' => 'select',
			'options' => [
				'once' => 'Once',
				'toggle' => 'Toggle',
			],
			'inline' => true,
			'default' => 'once',
		],
		'hoverRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover radius',
			'description' => 'With hover, only letters within this many px of the cursor scramble, fading out toward the edge, and they settle once it passes. 0 decrypts the whole text on hover.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'After decrypting, holds, scrambles the text again and repeats. Pauses while off screen.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'loopDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop delay',
			'description' => 'How long the decrypted text holds before scrambling again when looping, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 2000,
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'effect' => [
			'kind' => 'select',
		],
		'scrambleColor' => [
			'kind' => 'color',
		],
		'speed' => [
			'kind' => 'number',
		],
		'maxIterations' => [
			'kind' => 'number',
		],
		'sequential' => [
			'kind' => 'bool',
		],
		'revealDirection' => [
			'kind' => 'select',
		],
		'useOriginalCharsOnly' => [
			'kind' => 'bool',
		],
		'characters' => [
			'kind' => 'text',
		],
		'animateOn' => [
			'kind' => 'select',
		],
		'clickMode' => [
			'kind' => 'select',
		],
		'hoverRadius' => [
			'kind' => 'number',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'loopDelay' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'letter',
			'label' => 'Letters',
			'type' => 'text',
		],
		[
			'key' => 'glyph',
			'label' => 'Scrambled letters',
			'type' => 'text',
		],
	],
];
