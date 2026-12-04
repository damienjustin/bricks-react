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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'value' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Value',
			'description' => 'Controlled value.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'defaultValue' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default value',
			'description' => 'Initial value when uncontrolled.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'min' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Min',
			'description' => 'Lowest value.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'max' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max',
			'description' => 'Highest value.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'step' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Step',
			'description' => 'Snapping grid. Large steps move the handle in notches, and the wake pulses per notch.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'bars' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Bars',
			'description' => 'How many bars draw the track.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 32,
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Full bar height in pixels, the ceiling of the wake.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 56,
		],
		'restHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Rest height',
			'description' => 'Bar height at rest in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between bars in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'fillColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fill color',
			'description' => 'Lit bars, up to the value.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'trackColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Track color',
			'description' => 'Unlit bars.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'crestColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Crest color',
			'description' => 'Optional tint the raised bars take on by their lift. Empty renders no tint layer.',
			'type' => 'color',
			'inline' => true,
		],
		'sensitivity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sensitivity',
			'description' => 'How easily speed raises the wake. Low needs a flick; high lifts it on a stroll.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'reach' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reach',
			'description' => 'Half-width of the wake at full speed, in bars.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'skew' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Skew',
			'description' => 'How much wider the wake is behind the handle than ahead. 0 is symmetric.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'glide' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glide',
			'description' => 'Seconds the handle takes to settle. Short hugs the finger; long floats behind it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'smoothing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smoothing',
			'description' => 'Milliseconds of velocity lag. Low twitches with every change of speed; high lingers.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'showValue' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show value',
			'description' => 'Shows the value beside the track.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Fades the slider and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accessible name',
			'description' => 'Accessible name of the slider.',
			'type' => 'text',
			'default' => 'Value',
		],
	],
	'props' => [
		'value' => [
			'kind' => 'number',
		],
		'defaultValue' => [
			'kind' => 'number',
		],
		'min' => [
			'kind' => 'number',
		],
		'max' => [
			'kind' => 'number',
		],
		'step' => [
			'kind' => 'number',
		],
		'bars' => [
			'kind' => 'number',
		],
		'height' => [
			'kind' => 'number',
		],
		'restHeight' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'fillColor' => [
			'kind' => 'color',
		],
		'trackColor' => [
			'kind' => 'color',
		],
		'crestColor' => [
			'kind' => 'color',
		],
		'sensitivity' => [
			'kind' => 'number',
		],
		'reach' => [
			'kind' => 'number',
		],
		'skew' => [
			'kind' => 'number',
		],
		'glide' => [
			'kind' => 'number',
		],
		'smoothing' => [
			'kind' => 'number',
		],
		'showValue' => [
			'kind' => 'bool',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'bar',
			'label' => 'Bars',
			'type' => 'surface',
			'selector' => '.wake-slider__bar',
		],
		[
			'key' => 'value',
			'label' => 'Value',
			'type' => 'text',
			'selector' => '.wake-slider__value',
		],
		[
			'key' => 'handle',
			'label' => 'Handle',
			'type' => 'surface',
			'selector' => '.wake-slider__handle',
		],
	],
];
