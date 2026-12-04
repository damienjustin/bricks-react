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
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Preset icon',
			'description' => 'The tool glyph. It rolls out when the call resolves.',
			'type' => 'select',
			'options' => [
				'terminal' => 'Terminal',
				'file' => 'File',
				'search' => 'Search',
				'edit' => 'Edit',
			],
			'inline' => true,
			'default' => 'terminal',
		],
		'name' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Tool name',
			'description' => 'The tool name.',
			'type' => 'text',
			'default' => 'bash',
		],
		'argument' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Argument',
			'description' => 'The argument.',
			'type' => 'text',
			'default' => 'npm test',
		],
		'status' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Status',
			'description' => 'Running wipes the fill across and ticks the counter. Done completes it with a wash. Error stops it, tints and shakes.',
			'type' => 'select',
			'options' => [
				'idle' => 'Idle',
				'running' => 'Running',
				'done' => 'Done',
				'error' => 'Error',
			],
			'inline' => true,
			'default' => 'running',
		],
		'expectedMs' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Expected ms',
			'description' => 'Milliseconds the fill takes to reach its 90% park, the time you expect the call to take.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 2500,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Chip height in pixels. Font, padding and glyph follow.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 34,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in pixels. Half the height is a pill.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Ink for the text and the tool glyph.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'surfaceColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Surface color',
			'description' => 'The chip surface.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'progressColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Progress color',
			'description' => 'The fill that wipes across while running.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'progressOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Progress opacity',
			'description' => 'How strong that fill is.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.08,
		],
		'doneColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Done color',
			'description' => 'The success wash and the check.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#22c55e',
			],
		],
		'errorColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Error color',
			'description' => 'The stopped fill and the retry glyph on error.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ef4444',
			],
		],
		'washOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Wash opacity',
			'description' => 'Strength of the success wash and of the error tint.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.14,
		],
		'shake' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shake',
			'description' => 'Error shake amplitude in pixels. 0 tints only.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'showTimer' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Show timer',
			'description' => 'Shows the millisecond counter.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'customIcon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Custom icon',
			'description' => 'Replaces the preset icon.',
			'type' => 'icon',
		],
	],
	'props' => [
		'icon' => [
			'kind' => 'select',
		],
		'name' => [
			'kind' => 'text',
		],
		'argument' => [
			'kind' => 'text',
		],
		'status' => [
			'kind' => 'select',
		],
		'expectedMs' => [
			'kind' => 'number',
		],
		'size' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
		'surfaceColor' => [
			'kind' => 'color',
		],
		'progressColor' => [
			'kind' => 'color',
		],
		'progressOpacity' => [
			'kind' => 'number',
		],
		'doneColor' => [
			'kind' => 'color',
		],
		'errorColor' => [
			'kind' => 'color',
		],
		'washOpacity' => [
			'kind' => 'number',
		],
		'shake' => [
			'kind' => 'number',
		],
		'showTimer' => [
			'kind' => 'bool',
		],
		'customIcon' => [
			'kind' => 'icon',
		],
	],
	'parts' => [
		[
			'key' => 'chip',
			'label' => 'Chip',
			'type' => 'box',
			'selector' => '.call-chip',
		],
		[
			'key' => 'icon',
			'label' => 'Icon',
			'type' => 'text',
			'selector' => '.call-chip__slot',
		],
		[
			'key' => 'name',
			'label' => 'Tool name',
			'type' => 'text',
			'selector' => '.call-chip__name',
		],
		[
			'key' => 'argument',
			'label' => 'Argument',
			'type' => 'text',
			'selector' => '.call-chip__arg',
		],
		[
			'key' => 'timer',
			'label' => 'Timer',
			'type' => 'text',
			'selector' => '.call-chip__timer',
		],
		[
			'key' => 'progress',
			'label' => 'Progress fill',
			'type' => 'surface',
			'selector' => '.call-chip__fill',
		],
	],
];
