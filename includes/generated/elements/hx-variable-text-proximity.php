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
		'hx_colors' => 'Colors',
		'hx_type' => 'Type',
		'rbbContent' => 'Content',
	],
	'controls' => [
		'radius' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Radius',
			'description' => 'Pointer influence radius.',
			'type' => 'number',
			'step' => 1,
			'min' => 24,
			'max' => 240,
			'inline' => true,
			'default' => 100,
		],
		'falloff' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Falloff',
			'description' => 'How quickly the font variation fades with distance.',
			'type' => 'select',
			'options' => [
				'linear' => 'Linear',
				'exponential' => 'Exponential',
				'gaussian' => 'Gaussian',
			],
			'inline' => true,
			'default' => 'linear',
		],
		'baseWeight' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Base weight',
			'description' => 'Font weight away from the pointer.',
			'type' => 'number',
			'step' => 10,
			'min' => 100,
			'max' => 900,
			'inline' => true,
			'default' => 300,
		],
		'hoverWeight' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Hover weight',
			'description' => 'Font weight nearest the pointer.',
			'type' => 'number',
			'step' => 10,
			'min' => 100,
			'max' => 1000,
			'inline' => true,
			'default' => 800,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Background color',
			'description' => 'Demo background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#080808',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Text color',
			'description' => 'Text color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Font size',
			'description' => 'Paragraph font size in pixels.',
			'type' => 'number',
			'step' => 1,
			'min' => 24,
			'max' => 88,
			'inline' => true,
			'default' => 55,
		],
		'lineHeight' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Line height',
			'description' => 'Paragraph line height.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.9,
			'max' => 1.7,
			'inline' => true,
			'default' => 1.18,
		],
		'width' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Width',
			'description' => 'Paragraph width as a percentage of its container.',
			'type' => 'number',
			'step' => 1,
			'min' => 10,
			'max' => 100,
			'inline' => true,
			'default' => 80,
		],
		'italic' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Italic',
			'description' => 'Slant nearby letters toward italic on pointer proximity.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'type' => 'textarea',
			'default' => 'Every letter keeps its own distance from the cursor. Drift across the paragraph and the nearest glyphs gain weight first, then the surrounding words settle back into place.',
		],
	],
	'props' => [
		'radius' => [
			'kind' => 'number',
		],
		'falloff' => [
			'kind' => 'select',
		],
		'baseWeight' => [
			'kind' => 'number',
		],
		'hoverWeight' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'lineHeight' => [
			'kind' => 'number',
		],
		'width' => [
			'kind' => 'number',
		],
		'italic' => [
			'kind' => 'bool',
		],
		'text' => [
			'kind' => 'textarea',
		],
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
			'selector' => '.hv-variable-heading',
		],
	],
];
