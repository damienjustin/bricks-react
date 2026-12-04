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
			'description' => 'Button label or any content.',
			'type' => 'textarea',
			'default' => 'Get started',
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Padding and font size of the button.',
			'type' => 'select',
			'options' => [
				'sm' => 'Sm',
				'md' => 'Md',
				'lg' => 'Lg',
			],
			'inline' => true,
			'default' => 'lg',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in px. Values past half the height make a pill.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 18,
		],
		'tint' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tint',
			'description' => 'Color of the glass body.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'tintOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tint opacity',
			'description' => 'How strongly the tint fills the body, from 0 for clear glass to 1 for a solid button.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.04,
		],
		'blur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur',
			'description' => 'Blur of whatever sits behind the button, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Color of the label.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'lineColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line color',
			'description' => 'Color of the light on the edge.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'baseColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Base color',
			'description' => 'Color of the thin edge line that stays visible under the light.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#525252',
			],
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'Brightness of the light on the edge.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'idleIntensity' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle intensity',
			'description' => 'How much of the light stays on when the cursor is away, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'shineSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shine size',
			'description' => 'How much of the edge the light covers at full strength, in degrees around the button.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'shineFade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shine fade',
			'description' => 'How far the light fades out past that, in degrees around the button.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 34,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Width of the lit edge in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.2,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Soft light around the lit edge and inside the glass. 0 keeps only the crisp line.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'followMouse' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Follow mouse',
			'description' => 'Moves the light to the part of the edge nearest the cursor.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'proximity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Proximity',
			'description' => 'Distance in px at which the light starts to follow the cursor and brighten.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 250,
		],
		'autoAnimate' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Auto animate',
			'description' => 'Keeps the light on and circling the edge whenever the cursor is away.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the light circles when autoAnimate is on.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Disables the button.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'type' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Type',
			'description' => 'Native button type.',
			'type' => 'select',
			'options' => [
				'button' => 'Button',
				'submit' => 'Submit',
				'reset' => 'Reset',
			],
			'inline' => true,
			'default' => 'button',
		],
	],
	'props' => [
		'children' => [
			'kind' => 'text',
		],
		'size' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
		'tint' => [
			'kind' => 'color',
		],
		'tintOpacity' => [
			'kind' => 'number',
		],
		'blur' => [
			'kind' => 'number',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'lineColor' => [
			'kind' => 'color',
		],
		'baseColor' => [
			'kind' => 'color',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'idleIntensity' => [
			'kind' => 'number',
		],
		'shineSize' => [
			'kind' => 'number',
		],
		'shineFade' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'followMouse' => [
			'kind' => 'bool',
		],
		'proximity' => [
			'kind' => 'number',
		],
		'autoAnimate' => [
			'kind' => 'bool',
		],
		'speed' => [
			'kind' => 'number',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'type' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
			'selector' => '.specular-button',
		],
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
			'selector' => '.specular-button__label',
		],
	],
];
