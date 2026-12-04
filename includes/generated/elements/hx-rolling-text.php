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
		'hx_content' => 'Content',
		'hx_colors' => 'Colors',
		'hx_motion' => 'Motion',
		'rbbAppearance' => 'Appearance',
	],
	'controls' => [
		'text' => [
			'tab' => 'content',
			'group' => 'hx_content',
			'label' => 'Text',
			'description' => 'The word rendered by the reel.',
			'type' => 'text',
			'default' => 'HYPERIUX',
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Text color',
			'description' => 'Letter color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'minCycles' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Min cycles',
			'description' => 'Minimum whole letter-heights a character travels before landing.',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 8,
			'inline' => true,
			'default' => 3,
		],
		'cycleVariance' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Cycle variance',
			'description' => 'Extra random cycles added on top of minCycles.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 8,
			'inline' => true,
			'default' => 3,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Base spin duration in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0.5,
			'max' => 5,
			'inline' => true,
			'default' => 2.4,
		],
		'durationVariance' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration variance',
			'description' => 'Extra random duration added per character, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 1.2,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#0a0a0a',
			],
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'type' => 'textarea',
			'default' => 'Helvetica Neue, Arial Narrow, system-ui, sans-serif',
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'minCycles' => [
			'kind' => 'number',
		],
		'cycleVariance' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'durationVariance' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
		],
	],
];
