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
		'hx_style' => 'Style',
		'hx_motion' => 'Motion',
	],
	'controls' => [
		'theme' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Theme',
			'description' => 'Colour palette for the track, thumb, marks and focus ring. Primary uses its primary colour; Green, Blue, Orange and Rose use its success, info, warning and destructive colours.',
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
			'default' => 'valorant',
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
		'variant' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Switch type',
			'description' => 'Elastic stretches the thumb as it moves; Apple copies the iOS switch.',
			'type' => 'select',
			'options' => [
				'elastic' => 'Elastic',
				'apple' => 'Apple',
			],
			'inline' => true,
			'default' => 'elastic',
		],
		'size' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Size',
			'description' => 'Size of the switch.',
			'type' => 'select',
			'options' => [
				'md' => 'md',
				'lg' => 'lg',
				'xl' => 'xl',
			],
			'inline' => true,
			'default' => 'xl',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'On colour',
			'description' => 'Track colour when the switch is on.',
			'type' => 'select',
			'options' => [
				'primary' => 'Primary',
				'foreground' => 'Foreground',
				'green' => 'Green',
				'blue' => 'Blue',
				'orange' => 'Orange',
				'rose' => 'Rose',
			],
			'inline' => true,
			'default' => 'primary',
		],
		'appleGreen' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Apple green',
			'description' => 'Uses iOS green for the on track. Only for the Apple type with On colour set to Foreground.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'rounded' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Roundness',
			'description' => 'Corner radius of the track and thumb.',
			'type' => 'select',
			'options' => [
				'sm' => 'sm',
				'md' => 'md',
				'lg' => 'lg',
				'xl' => 'xl',
				'full' => 'Full',
			],
			'inline' => true,
			'default' => 'full',
		],
		'showMarks' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Show marks',
			'description' => 'Shows on and off marks inside the track.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'labelPosition' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Label position',
			'description' => 'Where the label sits relative to the switch.',
			'type' => 'select',
			'options' => [
				'top' => 'Above',
				'bottom' => 'Below',
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'top',
		],
		'pressSqueeze' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Press squeeze',
			'description' => 'How much the thumb squashes when pressed (Elastic) or widens (Apple, which stops changing above about 0.27).',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.4,
			'inline' => true,
			'default' => 0.24,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'How long the thumb takes to move, in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 1,
			'inline' => true,
			'default' => 0.35,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Bounce',
			'description' => 'Springiness of the thumb when it lands. 0 means no overshoot.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 0.7,
			'inline' => true,
			'default' => 0.3,
		],
	],
	'props' => [
		'theme' => [
			'kind' => 'select',
		],
		'mode' => [
			'kind' => 'select',
		],
		'variant' => [
			'kind' => 'select',
		],
		'size' => [
			'kind' => 'select',
		],
		'color' => [
			'kind' => 'select',
		],
		'appleGreen' => [
			'kind' => 'bool',
		],
		'rounded' => [
			'kind' => 'select',
		],
		'showMarks' => [
			'kind' => 'bool',
		],
		'labelPosition' => [
			'kind' => 'select',
		],
		'pressSqueeze' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
	],
];
