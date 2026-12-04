<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [
		[
			'name' => 'block',
			'label' => 'Content',
			'children' => [
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'Refine me',
					],
				],
			],
		],
	],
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
			'description' => 'The stage. Each change tweens the media to that stage.',
			'type' => 'select',
			'options' => [
				'queued' => 'Queued',
				'generating' => 'Generating',
				'refining' => 'Refining',
				'complete' => 'Complete',
				'error' => 'Error',
			],
			'inline' => true,
			'default' => 'queued',
		],
		'aspectRatio' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Aspect ratio',
			'description' => 'The box reserved before and during generation, so nothing shifts.',
			'type' => 'text',
			'default' => '4 / 3',
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Frame width in px, capped at the parent.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 320,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'description' => 'The paper behind the media, and the chip surface.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'The ink: chip text, the sweep and the retry pill.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'stageDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stage duration',
			'description' => 'Each stage tween, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 400,
		],
		'sweep' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sweep',
			'description' => 'A soft band crosses the frame while it works.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showStatus' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show status',
			'description' => 'The chip with the mark and the stage label.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hideAfter' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hide after',
			'description' => 'Ms after completion before the chip fades. 0 keeps it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1200,
		],
		'labels__queued' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Queued',
			'type' => 'text',
			'default' => 'Queued',
			'inline' => true,
		],
		'labels__generating' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Generating',
			'type' => 'text',
			'default' => 'Generating',
			'inline' => true,
		],
		'labels__refining' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Refining',
			'type' => 'text',
			'default' => 'Refining',
			'inline' => true,
		],
		'labels__complete' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Complete',
			'type' => 'text',
			'default' => 'Ready',
			'inline' => true,
		],
		'labels__error' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Error',
			'type' => 'text',
			'default' => 'Failed',
			'inline' => true,
		],
	],
	'props' => [
		'status' => [
			'kind' => 'select',
		],
		'aspectRatio' => [
			'kind' => 'text',
		],
		'width' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'background' => [
			'kind' => 'color',
		],
		'color' => [
			'kind' => 'color',
		],
		'stageDuration' => [
			'kind' => 'number',
		],
		'sweep' => [
			'kind' => 'bool',
		],
		'showStatus' => [
			'kind' => 'bool',
		],
		'hideAfter' => [
			'kind' => 'number',
		],
		'labels' => [
			'kind' => 'struct',
			'fields' => [
				'queued' => 'text',
				'generating' => 'text',
				'refining' => 'text',
				'complete' => 'text',
				'error' => 'text',
			],
		],
	],
	'parts' => [
		[
			'key' => 'frame',
			'label' => 'Frame',
			'type' => 'surface',
			'selector' => '.refine-frame',
		],
		[
			'key' => 'chip',
			'label' => 'Status chip',
			'type' => 'box',
			'selector' => '.refine-frame__chip',
		],
		[
			'key' => 'label',
			'label' => 'Status label',
			'type' => 'text',
			'selector' => '.refine-frame__label',
		],
	],
];
