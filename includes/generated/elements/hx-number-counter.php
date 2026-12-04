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
		'hx_motion' => 'Motion',
		'hx_style' => 'Style',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Digit roll duration in seconds for all three counters.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 4,
			'inline' => true,
			'default' => 1.5,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Stagger',
			'description' => 'Delay between digit columns in seconds for all three counters.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.5,
			'inline' => true,
			'default' => 0.1,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Text color',
			'description' => 'Counter text color for all three counters.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#021a54',
			],
		],
		'heading' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Heading',
			'type' => 'textarea',
			'default' => 'Numbers That Speak for Themselves',
		],
		'headingColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Heading color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'firstValue' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'First number',
			'description' => 'Digits roll; other characters stay still.',
			'type' => 'text',
			'default' => '936',
		],
		'firstSuffix' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'First number suffix',
			'placeholder' => '+',
			'type' => 'text',
		],
		'secondValue' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Second number',
			'type' => 'text',
			'default' => '594',
		],
		'thirdValue' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Third number',
			'type' => 'text',
			'default' => '246',
		],
		'thirdSuffix' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Third number suffix',
			'placeholder' => '%',
			'type' => 'text',
		],
		'replayLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Replay buttons',
			'type' => 'text',
			'default' => 'Replay',
		],
		'hideReplay' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hide the replay buttons',
			'type' => 'checkbox',
			'inline' => true,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
	],
	'props' => [
		'duration' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'heading' => [
			'kind' => 'textarea',
		],
		'headingColor' => [
			'kind' => 'color',
		],
		'firstValue' => [
			'kind' => 'text',
		],
		'firstSuffix' => [
			'kind' => 'text',
		],
		'secondValue' => [
			'kind' => 'text',
		],
		'thirdValue' => [
			'kind' => 'text',
		],
		'thirdSuffix' => [
			'kind' => 'text',
		],
		'replayLabel' => [
			'kind' => 'text',
		],
		'hideReplay' => [
			'kind' => 'bool',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'heading',
			'label' => 'Heading',
			'type' => 'text',
		],
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'surface',
			'selector' => '.rounded-md.shadow-sm',
		],
		[
			'key' => 'value',
			'label' => 'Numbers',
			'type' => 'text',
			'selector' => '.hx-counter-value',
		],
		[
			'key' => 'replay',
			'label' => 'Replay buttons',
			'type' => 'box',
			'selector' => '.rounded-md.shadow-sm button',
		],
	],
];
