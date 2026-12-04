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
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'children' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Label shown while idle and holding.',
			'type' => 'textarea',
			'default' => 'Hold to confirm',
		],
		'doneLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Done label',
			'description' => 'Label that blurs in when the hold completes.',
			'type' => 'text',
			'default' => 'Deleted',
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'description' => 'Optional icon rendered before the idle label.',
			'type' => 'icon',
		],
		'doneIcon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Done icon',
			'description' => 'Optional icon rendered before the done label.',
			'type' => 'icon',
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Button body colour.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'fillColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fill color',
			'description' => 'Colour of the liquid fill, its wave, the glow and the focus ring.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#5227ff',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Label colour outside the fill.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'fillTextColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fill text color',
			'description' => 'Label colour inside the fill; the ink inverts as the edge crosses it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Height, padding and font size preset.',
			'type' => 'select',
			'options' => [
				'sm' => 'Sm',
				'md' => 'Md',
				'lg' => 'Lg',
			],
			'inline' => true,
			'default' => 'md',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in pixels of the body, the fill and the focus ring.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'fillDirection' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Fill direction',
			'description' => 'Whether the liquid sweeps left to right or rises from the bottom.',
			'type' => 'select',
			'options' => [
				'right' => 'Right',
				'up' => 'Up',
			],
			'inline' => true,
			'default' => 'right',
		],
		'holdTime' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Hold time',
			'description' => 'How long the press must last, in milliseconds. The fill moves at constant speed.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 2000,
		],
		'releaseTime' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Release time',
			'description' => 'How fast the fill snaps back on an early release or a reset, in milliseconds.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'pressScale' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Press scale',
			'description' => 'Squash of the button while a pointer holds it. 1 disables it.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.97,
		],
		'wave' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wave',
			'description' => 'Scrolling meniscus on the leading edge of the fill.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'waveAmplitude' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wave amplitude',
			'description' => 'Height of the wave crests in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Glow that charges with the hold and pulses once on completion.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'resetAfter' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reset after',
			'description' => 'Milliseconds the done state stays before the button resets. 0 keeps it done.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1200,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dims the button and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'hint' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Screen reader hint',
			'description' => '{seconds} is replaced by the hold time.',
			'type' => 'textarea',
			'default' => 'Press and hold for {seconds} seconds to confirm',
		],
	],
	'props' => [
		'children' => [
			'kind' => 'text',
		],
		'doneLabel' => [
			'kind' => 'text',
		],
		'icon' => [
			'kind' => 'icon',
		],
		'doneIcon' => [
			'kind' => 'icon',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'fillColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'fillTextColor' => [
			'kind' => 'color',
		],
		'size' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
		'fillDirection' => [
			'kind' => 'select',
		],
		'holdTime' => [
			'kind' => 'number',
		],
		'releaseTime' => [
			'kind' => 'number',
		],
		'pressScale' => [
			'kind' => 'number',
		],
		'wave' => [
			'kind' => 'bool',
		],
		'waveAmplitude' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'bool',
		],
		'resetAfter' => [
			'kind' => 'number',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'hint' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
			'selector' => '.hold-button',
		],
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
			'selector' => '.hold-button__label',
		],
		[
			'key' => 'icon',
			'label' => 'Icons',
			'type' => 'text',
			'selector' => '.hold-button__icon',
		],
		[
			'key' => 'fill',
			'label' => 'Fill',
			'type' => 'surface',
			'selector' => '.hold-button__fill',
		],
	],
];
