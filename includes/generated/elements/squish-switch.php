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
		'defaultChecked' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'On at first',
			'description' => 'Initial state when uncontrolled.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'A label beside the switch, wired to it.',
			'type' => 'text',
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dimmed and inert.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'trackColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Track color',
			'description' => 'The track while off.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'trackOnColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Track on color',
			'description' => 'The track while on.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'thumbColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thumb color',
			'description' => 'The thumb while off. Empty mixes the on colour faintly into the track.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#4e4e51',
			],
		],
		'thumbOnColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thumb on color',
			'description' => 'The thumb while on. Empty uses the off track colour.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Track width in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 76,
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Track height in px. The thumb and its inset follow.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 38,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Track corner radius in px, capped at half the height.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 19,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Stiffness of the settle spring, 0 to 100. Low is lazy, high is snappy.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'stretch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stretch',
			'description' => 'How much the thumb lengthens with speed, 0 to 100. It narrows to keep its area.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 36,
		],
		'hoverScale' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover scale',
			'description' => 'The thumb swells to this on hover.',
			'type' => 'number',
			'step' => 0.001,
			'inline' => true,
			'default' => 1.035,
		],
		'colorDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Color duration',
			'description' => 'The colour cross-fade, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 320,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accessible name',
			'description' => 'Read by screen readers. Empty: the label.',
			'type' => 'text',
		],
		'id' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Id',
			'description' => 'Id for the switch button; the label uses it.',
			'type' => 'text',
		],
	],
	'props' => [
		'defaultChecked' => [
			'kind' => 'bool',
		],
		'label' => [
			'kind' => 'text',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'trackColor' => [
			'kind' => 'color',
		],
		'trackOnColor' => [
			'kind' => 'color',
		],
		'thumbColor' => [
			'kind' => 'color',
		],
		'thumbOnColor' => [
			'kind' => 'color',
		],
		'width' => [
			'kind' => 'number',
		],
		'height' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'stretch' => [
			'kind' => 'number',
		],
		'hoverScale' => [
			'kind' => 'number',
		],
		'colorDuration' => [
			'kind' => 'number',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'id' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'track',
			'label' => 'Track',
			'type' => 'box',
			'selector' => '.squish-switch__track',
		],
		[
			'key' => 'thumb',
			'label' => 'Thumb',
			'type' => 'surface',
			'selector' => '.squish-switch__thumb',
		],
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
			'selector' => '.squish-switch__label',
		],
	],
];
