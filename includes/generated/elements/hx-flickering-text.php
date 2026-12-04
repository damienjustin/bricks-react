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
		'hx_colors' => 'Colors',
		'hx_motion' => 'Motion',
		'hx_type' => 'Type',
		'rbbContent' => 'Content',
	],
	'controls' => [
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Background color',
			'description' => 'Background color behind the text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#0a0a0a',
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
		'glowColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Glow color',
			'description' => 'Glow color when bloom is enabled.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'wigglesPerSecond' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Wiggles per second',
			'description' => 'Noise samples per second that drive the flicker.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0.2,
			'max' => 8,
			'inline' => true,
			'default' => 2,
		],
		'correlation' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Correlation',
			'description' => 'How much each character follows the shared flicker lane.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0.5,
		],
		'minOpacity' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Min opacity',
			'description' => 'Lowest opacity characters can dip to.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0,
		],
		'minAmount' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Min amount',
			'description' => 'Lower bound of the flicker selector.',
			'type' => 'number',
			'step' => 0.01,
			'min' => -1,
			'max' => 1,
			'inline' => true,
			'default' => -1,
		],
		'maxAmount' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Max amount',
			'description' => 'Upper bound of the flicker selector.',
			'type' => 'number',
			'step' => 0.01,
			'min' => -1,
			'max' => 1,
			'inline' => true,
			'default' => 1,
		],
		'glowIntensity' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Glow intensity',
			'description' => 'Glow strength when bloom is enabled.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 1,
		],
		'glowRadius' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Glow radius',
			'description' => 'Glow spread multiplier.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.25,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Font size',
			'description' => 'Font size for the text. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '10vw',
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Font weight',
			'description' => 'Font weight for the text. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '600',
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Glow',
			'description' => 'Turns the extra glow effect on or off.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lines' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Lines',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'text' => 'FLICKERING',
				],
				[
					'id' => 'rbb1',
					'text' => 'TEXT',
				],
			],
		],
	],
	'props' => [
		'backgroundColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'glowColor' => [
			'kind' => 'color',
		],
		'wigglesPerSecond' => [
			'kind' => 'number',
		],
		'correlation' => [
			'kind' => 'number',
		],
		'minOpacity' => [
			'kind' => 'number',
		],
		'minAmount' => [
			'kind' => 'number',
		],
		'maxAmount' => [
			'kind' => 'number',
		],
		'glowIntensity' => [
			'kind' => 'number',
		],
		'glowRadius' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'smart',
		],
		'fontWeight' => [
			'kind' => 'smart',
		],
		'glow' => [
			'kind' => 'bool',
		],
		'lines' => [
			'kind' => 'strings',
		],
	],
	'parts' => [
		[
			'key' => 'line',
			'label' => 'Lines',
			'type' => 'text',
		],
	],
];
