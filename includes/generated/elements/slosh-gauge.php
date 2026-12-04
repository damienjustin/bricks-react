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
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'value' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Value',
			'description' => 'The level, 0 to 100, controlled. Every change launches the liquid toward it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 60,
		],
		'defaultValue' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default value',
			'description' => 'The starting level when uncontrolled.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 60,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Press or drag the tank to set the level, arrows to step. A marker appears at the level.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showValue' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show value',
			'description' => 'A readout whose colour flips at the surface.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dimmed and inert. Value changes still animate.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'liquidColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Liquid color',
			'description' => 'The liquid. The readout over it picks dark or light by itself.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'glassColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glass color',
			'description' => 'The tank.',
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
			'description' => 'Tank width in px. The readout scales with it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 88,
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Tank height in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 180,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in px, capped at half the smaller side.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 20,
		],
		'ticks' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ticks',
			'description' => 'Lines etched on the right of the glass. 0 hides them.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 4,
		],
		'viscosity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Viscosity',
			'description' => '0 is a rigid gauge. Higher is slower to answer, longer to settle, and overshoots more.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.15,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'How far the surface leans per unit of speed. 0 keeps it flat.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.45,
		],
		'splash' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Splash',
			'description' => 'How much of a slam the top and bottom give back. 0 swallows it, 0.8 nearly bounces.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.42,
		],
		'unit' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Unit',
			'description' => 'Shown after the value.',
			'type' => 'text',
			'default' => '%',
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accessible name',
			'description' => 'Accessible name of the meter or slider.',
			'type' => 'text',
			'default' => 'Level',
		],
	],
	'props' => [
		'value' => [
			'kind' => 'number',
		],
		'defaultValue' => [
			'kind' => 'number',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'showValue' => [
			'kind' => 'bool',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'liquidColor' => [
			'kind' => 'color',
		],
		'glassColor' => [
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
		'ticks' => [
			'kind' => 'number',
		],
		'viscosity' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'splash' => [
			'kind' => 'number',
		],
		'unit' => [
			'kind' => 'text',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'glass',
			'label' => 'Glass',
			'type' => 'surface',
			'selector' => '.slosh-gauge',
		],
		[
			'key' => 'liquid',
			'label' => 'Liquid',
			'type' => 'surface',
			'selector' => '.slosh-gauge__liquid',
		],
		[
			'key' => 'value',
			'label' => 'Value',
			'type' => 'text',
			'selector' => '.slosh-gauge__value',
		],
		[
			'key' => 'ticks',
			'label' => 'Ticks',
			'type' => 'text',
			'selector' => '.slosh-gauge__ticks',
		],
	],
];
