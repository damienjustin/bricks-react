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
		'hx_controls' => 'Controls',
		'hx_motion' => 'Motion',
		'hx_style' => 'Style',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'maxValue' => [
			'tab' => 'content',
			'group' => 'hx_controls',
			'label' => 'Max value',
			'description' => 'Upper bound of the looping 0..maxValue count sequence.',
			'type' => 'number',
			'step' => 1,
			'min' => 2,
			'max' => 100,
			'inline' => true,
			'default' => 100,
		],
		'gridSize' => [
			'tab' => 'content',
			'group' => 'hx_controls',
			'label' => 'Grid size',
			'description' => 'Number of grid columns used by the morphing counter.',
			'type' => 'number',
			'step' => 1,
			'min' => 12,
			'max' => 50,
			'inline' => true,
			'default' => 22,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Pace multiplier for the count/morph animation (1 = default speed).',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0.2,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'roundedness' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Roundedness',
			'description' => 'Corner rounding for each gooey grid cell.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0,
		],
		'blobColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Blob color',
			'description' => 'Color of the gooey animated blocks.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Background color',
			'description' => 'Background color behind the counter.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#d1d1d1',
			],
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'type' => 'text',
			'default' => 'Gooey Counter',
		],
		'description' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Description',
			'description' => '{max} stands for the last number.',
			'type' => 'textarea',
			'default' => 'Gooey Counter is a morphing counter which counts from 0 to {max}',
		],
		'showHeader' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show title and description',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'buttonLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Button label',
			'type' => 'text',
			'default' => 'Reset',
		],
		'showButton' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show button',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'gridColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grid color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'rgb' => 'rgba(255,255,255,0.55)',
			],
		],
	],
	'props' => [
		'maxValue' => [
			'kind' => 'number',
		],
		'gridSize' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'roundedness' => [
			'kind' => 'number',
		],
		'blobColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'title' => [
			'kind' => 'text',
		],
		'description' => [
			'kind' => 'text',
		],
		'showHeader' => [
			'kind' => 'bool',
		],
		'buttonLabel' => [
			'kind' => 'text',
		],
		'showButton' => [
			'kind' => 'bool',
		],
		'gridColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'header',
			'label' => 'Header',
			'type' => 'text',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'description',
			'label' => 'Description',
			'type' => 'text',
		],
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
		],
	],
];
