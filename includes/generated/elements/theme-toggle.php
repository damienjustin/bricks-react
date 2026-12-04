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
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'variant' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Variant',
			'description' => 'Shape of the theme reveal animation.',
			'type' => 'select',
			'options' => [
				'circle' => 'Circle',
				'circle-blur' => 'Circle blur',
				'rectangle' => 'Rectangle',
				'polygon' => 'Polygon',
				'gif' => 'Gif',
			],
			'inline' => true,
			'default' => 'circle',
		],
		'start' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Start',
			'description' => 'Where the reveal originates. "center" expands from the button.',
			'type' => 'select',
			'options' => [
				'center' => 'Center',
				'top-down' => 'Top down',
				'bottom-up' => 'Bottom up',
				'left-right' => 'Left right',
				'right-left' => 'Right left',
			],
			'inline' => true,
			'default' => 'center',
		],
		'blur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur',
			'description' => 'Add a soft fading blur to the incoming theme for a dreamy bloom.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Reveal duration in milliseconds.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 700,
		],
		'easing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Easing',
			'description' => 'CSS easing function for the reveal.',
			'type' => 'text',
			'default' => 'ease-in-out',
		],
		'gifUrl' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Mask GIF URL',
			'description' => 'For the GIF variant. Leave empty to use a circle.',
			'type' => 'text',
		],
	],
	'props' => [
		'variant' => [
			'kind' => 'select',
		],
		'start' => [
			'kind' => 'select',
		],
		'blur' => [
			'kind' => 'bool',
		],
		'duration' => [
			'kind' => 'number',
		],
		'easing' => [
			'kind' => 'text',
		],
		'gifUrl' => [
			'kind' => 'text',
		],
	],
	'palette' => [
		'background',
		'foreground',
		'border',
	],
	'parts' => [
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'button',
		],
	],
];
