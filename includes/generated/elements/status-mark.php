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
		'status' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Status',
			'description' => 'The lifecycle state. Every change morphs the glyph in place.',
			'type' => 'select',
			'options' => [
				'pending' => 'Pending',
				'running' => 'Running',
				'done' => 'Done',
				'failed' => 'Failed',
				'cancelled' => 'Cancelled',
			],
			'inline' => true,
			'default' => 'running',
		],
		'progress' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Progress',
			'description' => '0 to 1 while running. Leave it out for an indeterminate spinning arc.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.62,
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Text beside the glyph. It dims and gets struck.',
			'type' => 'text',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Ring, arc, cancelled cross and label.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'doneColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Done color',
			'description' => 'Ring, wash and check when done.',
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
			'description' => 'Ring, wash and cross when failed.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ef4444',
			],
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Glyph size in pixels. The label gap is half of it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 28,
		],
		'strokeWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Stroke width',
			'description' => 'Stroke width in the 24-unit box. The ring shrinks to keep its margin.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'dashes' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dashes',
			'description' => 'Dashes in the idle ring, the ones that fuse into the arc.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Label size in pixels. The strike scales with it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'spinDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Spin duration',
			'description' => 'Milliseconds per turn of the indeterminate arc.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1100,
		],
		'arcLength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Arc length',
			'description' => 'Share of the ring the indeterminate arc covers.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.68,
		],
		'drawDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Draw duration',
			'description' => 'Milliseconds the check or cross takes to draw.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 240,
		],
		'fillOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fill opacity',
			'description' => 'The wash inside a finished ring.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.06,
		],
		'strike' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Strike',
			'description' => 'Strikes the label through when done.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'strikeDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Strike delay',
			'description' => 'Milliseconds after the check starts before the strike wipes in.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 60,
		],
	],
	'props' => [
		'status' => [
			'kind' => 'select',
		],
		'progress' => [
			'kind' => 'number',
		],
		'label' => [
			'kind' => 'text',
		],
		'color' => [
			'kind' => 'color',
		],
		'doneColor' => [
			'kind' => 'color',
		],
		'errorColor' => [
			'kind' => 'color',
		],
		'size' => [
			'kind' => 'number',
		],
		'strokeWidth' => [
			'kind' => 'number',
		],
		'dashes' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'spinDuration' => [
			'kind' => 'number',
		],
		'arcLength' => [
			'kind' => 'number',
		],
		'drawDuration' => [
			'kind' => 'number',
		],
		'fillOpacity' => [
			'kind' => 'number',
		],
		'strike' => [
			'kind' => 'bool',
		],
		'strikeDelay' => [
			'kind' => 'number',
		],
	],
];
