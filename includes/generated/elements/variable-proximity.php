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
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'The text content to display.',
			'type' => 'textarea',
			'default' => 'Move your cursor across this text',
		],
		'fromFontVariationSettings' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'From font variation settings',
			'description' => 'The variation settings letters rest at, away from the cursor.',
			'type' => 'text',
		],
		'toFontVariationSettings' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'To font variation settings',
			'description' => 'The variation settings to reach at cursor proximity.',
			'type' => 'text',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Proximity radius to influence the effect.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'falloff' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Falloff',
			'description' => 'Type of falloff for the effect.',
			'type' => 'select',
			'options' => [
				'linear' => 'Linear',
				'exponential' => 'Exponential',
				'gaussian' => 'Gaussian',
			],
			'inline' => true,
			'default' => 'linear',
		],
		'smoothing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smoothing',
			'description' => 'How gently letters ease toward their new settings, from 0 (instant) to 1 (a slow, trailing wake).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'fromColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'From color',
			'description' => 'Color letters rest at. Leave unset to keep the text color.',
			'type' => 'color',
			'inline' => true,
		],
		'toColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'To color',
			'description' => 'Color letters shift toward as the cursor gets close. Leave unset to keep the text color.',
			'type' => 'color',
			'inline' => true,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size a letter grows to right under the cursor. 1 keeps letters at their normal size.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'lift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lift',
			'description' => 'How far, in em, a letter right under the cursor rises.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'idleWave' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle wave',
			'description' => 'While the cursor is away, a gentle wave of weight travels across the text. It fades out as the cursor comes near.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Font size of the text. Numbers are pixels. Inherits the surrounding size when unset. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '64',
		],
	],
	'props' => [
		'label' => [
			'kind' => 'textarea',
		],
		'fromFontVariationSettings' => [
			'kind' => 'text',
		],
		'toFontVariationSettings' => [
			'kind' => 'text',
		],
		'radius' => [
			'kind' => 'number',
		],
		'falloff' => [
			'kind' => 'select',
		],
		'smoothing' => [
			'kind' => 'number',
		],
		'fromColor' => [
			'kind' => 'color',
		],
		'toColor' => [
			'kind' => 'color',
		],
		'scale' => [
			'kind' => 'number',
		],
		'lift' => [
			'kind' => 'number',
		],
		'idleWave' => [
			'kind' => 'bool',
		],
		'fontSize' => [
			'kind' => 'smart',
		],
	],
	'parts' => [
		[
			'key' => 'letter',
			'label' => 'Letters',
			'type' => 'text',
			'selector' => '.variable-proximity [data-word] > span',
		],
	],
];
