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
		'hx_button' => 'Button',
		'hx_drawer' => 'Drawer',
		'hx_motion' => 'Motion',
	],
	'controls' => [
		'theme' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Theme',
			'description' => 'Colour palette, drawer included. Its primary colour fills the main button and the hover fill.',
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
			'description' => 'Light or dark version of the palette. Starts dark.',
			'type' => 'select',
			'options' => [
				'light' => 'Light',
				'dark' => 'Dark',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'rollingText' => [
			'tab' => 'content',
			'group' => 'hx_button',
			'label' => 'Rolling text',
			'description' => 'The trigger and button labels roll to a second copy on hover.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'fillOnHover' => [
			'tab' => 'content',
			'group' => 'hx_button',
			'label' => 'Fill on hover',
			'description' => 'Buttons fill with colour from the edge on hover.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'side' => [
			'tab' => 'content',
			'group' => 'hx_drawer',
			'label' => 'Side',
			'description' => 'Which edge of the screen the drawer slides in from.',
			'type' => 'select',
			'options' => [
				'bottom' => 'Bottom',
				'top' => 'Top',
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'bottom',
		],
		'showSwipeHandle' => [
			'tab' => 'content',
			'group' => 'hx_drawer',
			'label' => 'Swipe handle',
			'description' => 'Shows a handle you can grab to swipe the drawer away.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'openAnimation' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Opens with',
			'description' => 'How the drawer arrives: slides in or fades in.',
			'type' => 'select',
			'options' => [
				'slide' => 'Slide',
				'fade' => 'Fade',
			],
			'inline' => true,
			'default' => 'slide',
		],
		'elastic' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Elastic',
			'description' => 'The drawer springs in with a slight overshoot.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'How long the open animation takes, in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 1.2,
			'inline' => true,
			'default' => 0.5,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Bounce',
			'description' => 'How much the drawer overshoots and settles. 0 is no bounce.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 0.6,
			'inline' => true,
			'default' => 0.2,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Stagger',
			'description' => 'Delay between each piece of drawer content appearing, in seconds.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.15,
			'inline' => true,
			'default' => 0.04,
		],
		'tiltOnSwipe' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Tilt on swipe',
			'description' => 'The drawer tilts slightly as you swipe it.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'scaleBackground' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Shrink page behind',
			'description' => 'The page behind shrinks a little while the drawer is open.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'theme' => [
			'kind' => 'select',
		],
		'mode' => [
			'kind' => 'select',
		],
		'rollingText' => [
			'kind' => 'bool',
		],
		'fillOnHover' => [
			'kind' => 'bool',
		],
		'side' => [
			'kind' => 'select',
		],
		'showSwipeHandle' => [
			'kind' => 'bool',
		],
		'openAnimation' => [
			'kind' => 'select',
		],
		'elastic' => [
			'kind' => 'bool',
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
		'tiltOnSwipe' => [
			'kind' => 'bool',
		],
		'scaleBackground' => [
			'kind' => 'bool',
		],
	],
];
