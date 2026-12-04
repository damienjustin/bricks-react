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
		'hx_theme' => 'Theme',
		'hx_input' => 'Input',
		'hx_typing' => 'Typing',
		'hx_result' => 'Result',
		'hx_style' => 'Style',
	],
	'controls' => [
		'theme' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Theme',
			'description' => 'Colour palette. Any theme but Default also tints the active box, the gliding ring and the caret.',
			'type' => 'select',
			'options' => [
				'default' => 'Default',
				'caffeine' => 'Caffeine',
				'claude' => 'Claude',
				'ghibli' => 'Ghibli',
				'spotify' => 'Spotify',
				'valorant' => 'Valorant',
				'vscode' => 'Vscode',
			],
			'inline' => true,
			'default' => 'ghibli',
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Mode',
			'description' => 'Light or dark version of the palette. Starts dark.',
			'type' => 'select',
			'options' => [
				'light' => 'Light',
				'dark' => 'Dark',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'allowedCharacters' => [
			'tab' => 'content',
			'group' => 'hx_input',
			'label' => 'Allowed characters',
			'description' => 'Which characters the boxes accept; anything else is ignored as you type or paste.',
			'type' => 'select',
			'options' => [
				'mixed' => 'Mixed',
				'numbers' => 'Numbers',
				'letters' => 'Letters',
				'symbols' => 'Special characters',
			],
			'inline' => true,
			'default' => 'mixed',
		],
		'glideRing' => [
			'tab' => 'content',
			'group' => 'hx_typing',
			'label' => 'Glide ring',
			'description' => 'One ring that slides from box to box as you type or move with the arrow keys. When off, each box just lights up on its own.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'charAnimation' => [
			'tab' => 'content',
			'group' => 'hx_typing',
			'label' => 'Character in',
			'description' => 'How each character appears in its box.',
			'type' => 'select',
			'options' => [
				'pop' => 'Pop',
				'roll' => 'Roll',
				'fade' => 'Fade',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'pop',
		],
		'pasteStagger' => [
			'tab' => 'content',
			'group' => 'hx_typing',
			'label' => 'Paste stagger',
			'description' => 'Delay between characters when a whole code is pasted, in seconds. Needs Character in set to anything but None.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.15,
			'inline' => true,
			'default' => 0.05,
		],
		'shakeOnError' => [
			'tab' => 'content',
			'group' => 'hx_result',
			'label' => 'Shake on error',
			'description' => 'Shakes the boxes when the code is wrong or a blocked character is entered.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'successWave' => [
			'tab' => 'content',
			'group' => 'hx_result',
			'label' => 'Success wave',
			'description' => 'A wave of the theme\'s success colour runs across the boxes when the code is right.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'boxSize' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Box size',
			'description' => 'Size of each box, on Tailwind\'s spacing scale.',
			'type' => 'select',
			'options' => [
				'8' => '8',
				'9' => '9',
				'10' => '10',
				'11' => '11',
				'12' => '12',
				'14' => '14',
				'16' => '16',
				'18' => '18',
				'20' => '20',
				'24' => '24',
			],
			'inline' => true,
			'default' => '16',
		],
		'joined' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Joined boxes',
			'description' => 'Joins the boxes into one bar with shared borders.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'rounded' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Roundness',
			'description' => 'Corner radius of the boxes. With Joined boxes on, only the outer corners round.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'sm' => 'sm',
				'md' => 'md',
				'lg' => 'lg',
				'xl' => 'xl',
				'full' => 'Full',
			],
			'inline' => true,
			'default' => 'md',
		],
	],
	'props' => [
		'theme' => [
			'kind' => 'select',
		],
		'mode' => [
			'kind' => 'select',
		],
		'allowedCharacters' => [
			'kind' => 'select',
		],
		'glideRing' => [
			'kind' => 'bool',
		],
		'charAnimation' => [
			'kind' => 'select',
		],
		'pasteStagger' => [
			'kind' => 'number',
		],
		'shakeOnError' => [
			'kind' => 'bool',
		],
		'successWave' => [
			'kind' => 'bool',
		],
		'boxSize' => [
			'kind' => 'select',
		],
		'joined' => [
			'kind' => 'bool',
		],
		'rounded' => [
			'kind' => 'select',
		],
	],
];
