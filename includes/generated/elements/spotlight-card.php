<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [
		[
			'name' => 'block',
			'label' => 'Content',
			'children' => [
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'Spotlight Card',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'spotlightColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spotlight color',
			'description' => 'Color of the light. Any CSS color works and its alpha is respected. Defaults to white on dark cards and near black on light ones.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'Brightness of the light on the card surface, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.15,
		],
		'spotlightSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spotlight size',
			'description' => 'Radius of the light in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 240,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'How gradually the light fades out. 0 gives a crisp disc, 1 a soft glow that fades from the center.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.7,
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Circle is a round spotlight around the pointer. Beam pours light down from the top edge toward it, like a stage light.',
			'type' => 'select',
			'options' => [
				'circle' => 'Circle',
				'beam' => 'Beam',
			],
			'inline' => true,
			'default' => 'circle',
		],
		'borderGlow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border glow',
			'description' => 'How much the card edge catches the light near the pointer, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'proximity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Proximity',
			'description' => 'Distance in px outside the card at which the light starts to reach it. Cards placed together share one light this way. 0 lights a card only while hovered.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 80,
		],
		'smoothing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smoothing',
			'description' => 'How far the light floats behind the pointer. 0 sticks to it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'ambient' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ambient',
			'description' => 'Lets the light drift slowly across the card while nothing points at it, which keeps cards alive on touch screens.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'flare' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flare',
			'description' => 'The light swells and brightens while the card is pressed.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain',
			'description' => 'Film grain inside the light, from 0 to 1. A little removes banding from large soft gradients.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Surface, border and light treatment for dark or light pages. Override the colors with the --spotlight-card-surface and --spotlight-card-border CSS variables.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
	],
	'props' => [
		'spotlightColor' => [
			'kind' => 'color',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'spotlightSize' => [
			'kind' => 'number',
		],
		'softness' => [
			'kind' => 'number',
		],
		'shape' => [
			'kind' => 'select',
		],
		'borderGlow' => [
			'kind' => 'number',
		],
		'proximity' => [
			'kind' => 'number',
		],
		'smoothing' => [
			'kind' => 'number',
		],
		'ambient' => [
			'kind' => 'bool',
		],
		'flare' => [
			'kind' => 'bool',
		],
		'grain' => [
			'kind' => 'number',
		],
		'theme' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Card',
			'type' => 'box',
			'selector' => '.spotlight-card',
		],
	],
];
