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
		'hx_grid' => 'Grid',
		'hx_interaction' => 'Interaction',
		'hx_appearance' => 'Appearance',
		'hx_content' => 'Content',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'spacing' => [
			'tab' => 'content',
			'group' => 'hx_grid',
			'label' => 'Spacing',
			'description' => 'Controls the distance between dots.',
			'type' => 'number',
			'step' => 1,
			'min' => 12,
			'max' => 48,
			'inline' => true,
			'default' => 24,
		],
		'baseRadius' => [
			'tab' => 'content',
			'group' => 'hx_grid',
			'label' => 'Base radius',
			'description' => 'Sets the base dot size.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 2,
			'max' => 14,
			'inline' => true,
			'default' => 7.2,
		],
		'mouseRadius' => [
			'tab' => 'content',
			'group' => 'hx_interaction',
			'label' => 'Mouse radius',
			'description' => 'Sets the dark cursor influence radius.',
			'type' => 'number',
			'step' => 10,
			'min' => 80,
			'max' => 700,
			'inline' => true,
			'default' => 380,
		],
		'trailLength' => [
			'tab' => 'content',
			'group' => 'hx_interaction',
			'label' => 'Trail length',
			'description' => 'Limits how many cursor trail samples are kept.',
			'type' => 'number',
			'step' => 8,
			'min' => 40,
			'max' => 800,
			'inline' => true,
			'default' => 456,
		],
		'trailRadius' => [
			'tab' => 'content',
			'group' => 'hx_interaction',
			'label' => 'Trail radius',
			'description' => 'Controls the width of the cursor trail influence.',
			'type' => 'number',
			'step' => 10,
			'min' => 60,
			'max' => 460,
			'inline' => true,
			'default' => 230,
		],
		'trailFadeMs' => [
			'tab' => 'content',
			'group' => 'hx_interaction',
			'label' => 'Trail fade ms',
			'description' => 'Sets how long trail marks remain visible.',
			'type' => 'number',
			'step' => 50,
			'min' => 200,
			'max' => 2600,
			'inline' => true,
			'default' => 1200,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Background color',
			'description' => 'Colors the canvas background.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'showDesktopHint' => [
			'tab' => 'content',
			'group' => 'hx_content',
			'label' => 'Show the desktop hint',
			'description' => 'Shows or hides the desktop hint.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'desktopHint' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Desktop hint',
			'description' => 'Desktop hint text.',
			'type' => 'text',
			'default' => 'Click anywhere to change the pattern.',
		],
		'mobileHint' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Mobile hint',
			'description' => 'Mobile hint text shown above the touch instruction.',
			'type' => 'text',
			'default' => 'Works best on desktop',
		],
		'mobileHintDetail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Mobile hint, second line',
			'type' => 'text',
			'default' => 'Here, tap & drag to explore',
		],
		'hideMobileHint' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hide the mobile hint',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'spacing' => [
			'kind' => 'number',
		],
		'baseRadius' => [
			'kind' => 'number',
		],
		'mouseRadius' => [
			'kind' => 'number',
		],
		'trailLength' => [
			'kind' => 'number',
		],
		'trailRadius' => [
			'kind' => 'number',
		],
		'trailFadeMs' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'showDesktopHint' => [
			'kind' => 'bool',
		],
		'desktopHint' => [
			'kind' => 'text',
		],
		'mobileHint' => [
			'kind' => 'text',
		],
		'mobileHintDetail' => [
			'kind' => 'text',
		],
		'hideMobileHint' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'desktopHint',
			'label' => 'Desktop hint',
			'type' => 'box',
		],
		[
			'key' => 'mobileHint',
			'label' => 'Mobile hint',
			'type' => 'box',
		],
	],
];
