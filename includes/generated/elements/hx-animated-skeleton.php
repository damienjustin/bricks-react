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
		'hx_skeleton_appearance' => 'Skeleton appearance',
		'hx_content_transition' => 'Content transition',
		'hx_loading_preview' => 'Loading preview',
	],
	'controls' => [
		'theme' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Theme',
			'description' => 'Colour palette for the placeholders, their shimmer and the loaded content.',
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
		'animation' => [
			'tab' => 'content',
			'group' => 'hx_skeleton_appearance',
			'label' => 'Animation',
			'description' => 'Loading effect drawn across the placeholders.',
			'type' => 'select',
			'options' => [
				'shimmer' => 'Shimmer',
				'wave' => 'Wave',
				'pulse' => 'Pulse',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'shimmer',
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_skeleton_appearance',
			'label' => 'Duration',
			'description' => 'Length of one loading cycle, in seconds. Not used when Animation is None.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0.6,
			'max' => 3,
			'inline' => true,
			'default' => 1.6,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'hx_skeleton_appearance',
			'label' => 'Stagger',
			'description' => 'Offset between placeholders so they don\'t pulse in sync, in seconds. Not used when Animation is None.',
			'type' => 'number',
			'step' => 0.02,
			'min' => 0,
			'max' => 0.4,
			'inline' => true,
			'default' => 0.12,
		],
		'rounded' => [
			'tab' => 'content',
			'group' => 'hx_skeleton_appearance',
			'label' => 'Roundness',
			'description' => 'Corner radius of the placeholders.',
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
		'swapAnimation' => [
			'tab' => 'content',
			'group' => 'hx_content_transition',
			'label' => 'Swap animation',
			'description' => 'How the real content appears when loading finishes.',
			'type' => 'select',
			'options' => [
				'rise' => 'Rise',
				'scale' => 'Scale',
				'fade' => 'Fade',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'scale',
		],
		'swapDuration' => [
			'tab' => 'content',
			'group' => 'hx_content_transition',
			'label' => 'Content entrance duration',
			'description' => 'How long the real content takes to appear, in seconds. Not used when Swap animation is None.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 1,
			'inline' => true,
			'default' => 0.5,
		],
		'swapStagger' => [
			'tab' => 'content',
			'group' => 'hx_content_transition',
			'label' => 'Delay between content items',
			'description' => 'Delay between content items appearing, in seconds. Not used when Swap animation is None.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.2,
			'inline' => true,
			'default' => 0.06,
		],
		'loadTime' => [
			'tab' => 'content',
			'group' => 'hx_loading_preview',
			'label' => 'Skeleton loading time',
			'description' => 'How long the Replay button pretends to load before showing the content, in seconds. The first load always takes 3 s.',
			'type' => 'number',
			'step' => 0.5,
			'min' => 0.5,
			'max' => 5,
			'inline' => true,
			'default' => 3,
		],
	],
	'props' => [
		'theme' => [
			'kind' => 'select',
		],
		'mode' => [
			'kind' => 'select',
		],
		'animation' => [
			'kind' => 'select',
		],
		'duration' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'rounded' => [
			'kind' => 'select',
		],
		'swapAnimation' => [
			'kind' => 'select',
		],
		'swapDuration' => [
			'kind' => 'number',
		],
		'swapStagger' => [
			'kind' => 'number',
		],
		'loadTime' => [
			'kind' => 'number',
		],
	],
];
