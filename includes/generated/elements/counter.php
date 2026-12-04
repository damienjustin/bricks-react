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
		'value' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Value',
			'description' => 'The number to show. Digits roll to every new value.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1284,
		],
		'locale' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Locale',
			'description' => 'Locale used for separators, symbols and numerals.',
			'type' => 'text',
			'default' => 'en-US',
		],
		'decimals' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Decimals',
			'description' => 'Fixed number of decimal places. Leave it out to use the format defaults.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 0,
		],
		'minDigits' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Min digits',
			'description' => 'Pads the whole part with leading zeros.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'prefix' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Prefix',
			'description' => 'Content shown before the number.',
			'type' => 'text',
		],
		'suffix' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Suffix',
			'description' => 'Content shown after the number.',
			'type' => 'text',
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way digits roll. Auto rolls up as the number grows and down as it shrinks.',
			'type' => 'select',
			'options' => [
				'auto' => 'Auto',
				'up' => 'Up',
				'down' => 'Down',
				'shortest' => 'Shortest',
			],
			'inline' => true,
			'default' => 'auto',
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Roughly how long a roll takes, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.7,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How much digits overshoot before settling, from 0 to 0.9.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Delay in seconds between neighbouring digits, so changes ripple from the right.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.04,
		],
		'motionBlur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Motion blur',
			'description' => 'Blurs digits along their path while they spin fast.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Spins every digit once and lands it when the counter first scrolls into view.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'How far in em digits roll beyond the text before fading out. 0 clips them at the edge.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Font size in px, or any CSS size such as inherit. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '120',
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Font weight of the number. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '600',
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Color of the number.',
			'type' => 'color',
			'inline' => true,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between digits and symbols in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'padding' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Padding',
			'description' => 'Extra height in px added to each digit, which also spaces out rolling digits.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'tabular' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Tabular',
			'description' => 'Keeps every digit the same width. When off, widths ease between digits as they roll.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'value' => [
			'kind' => 'number',
		],
		'locale' => [
			'kind' => 'text',
		],
		'decimals' => [
			'kind' => 'number',
		],
		'minDigits' => [
			'kind' => 'number',
		],
		'prefix' => [
			'kind' => 'text',
		],
		'suffix' => [
			'kind' => 'text',
		],
		'direction' => [
			'kind' => 'select',
		],
		'duration' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'motionBlur' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'fade' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'smart',
		],
		'fontWeight' => [
			'kind' => 'smart',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'gap' => [
			'kind' => 'number',
		],
		'padding' => [
			'kind' => 'number',
		],
		'tabular' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'digits',
			'label' => 'Digits',
			'type' => 'text',
			'selector' => '.counter__digit, .counter__symbol',
		],
		[
			'key' => 'affix',
			'label' => 'Prefix and suffix',
			'type' => 'text',
			'selector' => '.counter__affix',
		],
	],
];
