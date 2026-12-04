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
		'words' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Words',
			'description' => 'Phrases to cycle through like a departure board.',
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
					'text' => 'LAUNCH READY',
				],
				[
					'id' => 'rbb1',
					'text' => 'SYNC ONLINE',
				],
				[
					'id' => 'rbb2',
					'text' => 'SIGNAL LIVE',
				],
			],
		],
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'Optional single phrase. When set, it takes precedence over words, and changing it flips the board.',
			'type' => 'text',
		],
		'flipDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Flip duration',
			'description' => 'Duration, in seconds, of each individual flap turn.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.12,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Delay, in seconds, between each tile starting its cascade.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.06,
		],
		'cycleDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Cycle delay',
			'description' => 'Hold time, in milliseconds, before cycling to the next phrase.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 2400,
		],
		'charset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Charset',
			'description' => 'Characters used for the intermediate flip glyphs.',
			'type' => 'select',
			'options' => [
				'alpha' => 'Alpha',
				'alphanumeric' => 'Alphanumeric',
				'numeric' => 'Numeric',
			],
			'inline' => true,
			'default' => 'alphanumeric',
		],
		'flipsPerChar' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flips per char',
			'description' => 'Number of intermediate glyphs each changed tile flips through.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'align' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Align',
			'description' => 'Where phrases shorter than the board sit on it.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'center' => 'Center',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'left',
		],
		'tileColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tile color',
			'description' => 'Base color of each mechanical tile.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111827',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Color of the glyphs on every flap. "currentColor" follows the surrounding text, handy for the minimal style.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f8fafc',
			],
		],
		'tileRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tile radius',
			'description' => 'Corner radius for each tile. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '8',
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between adjacent flap tiles. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '6',
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Tile type size. Numeric values are treated as pixels. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '52',
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Whether the phrase array repeats after the final phrase.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'padTo' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pad to',
			'description' => 'Fixed tile count used to keep the board width stable.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Starts the board blank and flips it to the first phrase on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'order' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Order',
			'description' => 'Where the cascade starts: from the left, from the right, out from the middle, or in a random order.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
				'center' => 'Center',
				'random' => 'Random',
			],
			'inline' => true,
			'default' => 'left',
		],
		'tileStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tile style',
			'description' => 'Mechanical tiles, or bare characters that flip on their own, split by a hinge line.',
			'type' => 'select',
			'options' => [
				'board' => 'Board',
				'minimal' => 'Minimal',
			],
			'inline' => true,
			'default' => 'board',
		],
		'glare' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glare',
			'description' => 'Strength, from 0 to 1, of the soft light sheen that sweeps down each tile as its flap falls.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'How physical the board feels, from 0 (flat) to 1: hinge shadow, flap shading as it turns, the shadow a falling flap casts and the thickness of its edge.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
	],
	'props' => [
		'words' => [
			'kind' => 'strings',
		],
		'text' => [
			'kind' => 'text',
		],
		'flipDuration' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'cycleDelay' => [
			'kind' => 'number',
		],
		'charset' => [
			'kind' => 'select',
		],
		'flipsPerChar' => [
			'kind' => 'number',
		],
		'align' => [
			'kind' => 'select',
		],
		'tileColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'tileRadius' => [
			'kind' => 'smart',
		],
		'gap' => [
			'kind' => 'smart',
		],
		'fontSize' => [
			'kind' => 'smart',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'padTo' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'order' => [
			'kind' => 'select',
		],
		'tileStyle' => [
			'kind' => 'select',
		],
		'glare' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'tile',
			'label' => 'Tiles',
			'type' => 'surface',
			'selector' => '.split-flap-text__tile',
		],
		[
			'key' => 'char',
			'label' => 'Characters',
			'type' => 'text',
			'selector' => '.split-flap-text__char',
		],
	],
];
