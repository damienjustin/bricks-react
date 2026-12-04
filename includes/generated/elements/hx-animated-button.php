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
		'hx_effect' => 'Effect',
		'hx_state' => 'State',
		'hx_icon' => 'Icon',
		'hx_style' => 'Style',
		'hx_motion' => 'Motion',
	],
	'controls' => [
		'theme' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Theme',
			'description' => 'Colour palette. The Primary colour option takes the theme\'s primary colour.',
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
			'default' => 'spotify',
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Mode',
			'description' => 'Light or dark version of the chosen palette.',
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
			'group' => 'hx_effect',
			'label' => 'Hover effect',
			'description' => 'What happens on hover: a dot that fills, letters that stagger or scramble, a drawn underline, or a drawn border.',
			'type' => 'select',
			'options' => [
				'dot-fill' => 'Dot fill',
				'char-stagger' => 'Char stagger',
				'scramble' => 'Scramble',
				'link' => 'Link (line draw)',
				'border-draw' => 'Border draw',
			],
			'inline' => true,
			'default' => 'dot-fill',
		],
		'surface' => [
			'tab' => 'content',
			'group' => 'hx_effect',
			'label' => 'Background',
			'description' => 'Filled or outlined background. Not used by Link; with Border draw both look the same.',
			'type' => 'select',
			'options' => [
				'filled' => 'Filled',
				'outline' => 'Outline',
			],
			'inline' => true,
			'default' => 'filled',
		],
		'tone' => [
			'tab' => 'content',
			'group' => 'hx_effect',
			'label' => 'Colour',
			'description' => 'Colour of the button: the theme\'s primary, a status colour, or a gradient.',
			'type' => 'select',
			'options' => [
				'primary' => 'Primary',
				'muted' => 'Muted',
				'destructive' => 'Destructive',
				'success' => 'Success',
				'warning' => 'Warning',
				'info' => 'Info',
				'gradient' => 'Gradient',
			],
			'inline' => true,
			'default' => 'primary',
		],
		'rollingText' => [
			'tab' => 'content',
			'group' => 'hx_effect',
			'label' => 'Rolling text',
			'description' => 'The label rolls up to a copy of itself on hover. Not used by Char stagger or Scramble.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'shimmerText' => [
			'tab' => 'content',
			'group' => 'hx_effect',
			'label' => 'Shimmer text',
			'description' => 'A light sweeps across the label. Not used by Char stagger or Scramble.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'pressFeedback' => [
			'tab' => 'content',
			'group' => 'hx_effect',
			'label' => 'Press feedback',
			'description' => 'The button presses in slightly when clicked.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'magnetic' => [
			'tab' => 'content',
			'group' => 'hx_effect',
			'label' => 'Magnetic',
			'description' => 'The button leans towards the mouse as it gets close. Off on touch screens.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'showLoadingState' => [
			'tab' => 'content',
			'group' => 'hx_state',
			'label' => 'Show loading state',
			'description' => 'Clicking shows a loading spinner, then a check, then resets.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'hx_icon',
			'label' => 'Icon',
			'description' => 'Icon shown beside the label, or none.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'arrow' => 'Arrow',
				'search' => 'Search',
				'settings' => 'Settings',
			],
			'inline' => true,
			'default' => 'arrow',
		],
		'iconPosition' => [
			'tab' => 'content',
			'group' => 'hx_icon',
			'label' => 'Icon position',
			'description' => 'Puts the icon before or after the label. Needs an icon.',
			'type' => 'select',
			'options' => [
				'end' => 'End',
				'start' => 'Start',
			],
			'inline' => true,
			'default' => 'end',
		],
		'rounded' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Roundness',
			'description' => 'Corner radius of the button. Not used by Link.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'sm' => 'sm',
				'md' => 'md',
				'lg' => 'lg',
				'xl' => 'xl',
				'2xl' => '2xl',
				'full' => 'Full',
			],
			'inline' => true,
			'default' => 'full',
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'How long the hover effect takes, in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 1.2,
			'inline' => true,
			'default' => 0.4,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Stagger',
			'description' => 'Gap between each letter\'s move, in seconds. Needs the Char stagger effect.',
			'type' => 'number',
			'step' => 0.005,
			'min' => 0,
			'max' => 0.08,
			'inline' => true,
			'default' => 0.02,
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
		'surface' => [
			'kind' => 'select',
		],
		'tone' => [
			'kind' => 'select',
		],
		'rollingText' => [
			'kind' => 'bool',
		],
		'shimmerText' => [
			'kind' => 'bool',
		],
		'pressFeedback' => [
			'kind' => 'bool',
		],
		'magnetic' => [
			'kind' => 'bool',
		],
		'showLoadingState' => [
			'kind' => 'bool',
		],
		'icon' => [
			'kind' => 'select',
		],
		'iconPosition' => [
			'kind' => 'select',
		],
		'rounded' => [
			'kind' => 'select',
		],
		'duration' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
	],
];
