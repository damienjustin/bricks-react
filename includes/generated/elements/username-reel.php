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
		'names' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Names',
			'description' => 'Names that scroll past in the reel.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
		],
		'finalName' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Final name',
			'description' => 'The handle the reel lands on.',
			'type' => 'text',
			'default' => 'username',
		],
		'prefix' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Prefix',
			'description' => 'Static prefix shown before the reel, e.g. a domain.',
			'type' => 'text',
			'default' => 'bento.me/',
		],
		'rows' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rows',
			'description' => 'Visible rows in the reel viewport (odd numbers center cleanly).',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 7,
		],
		'cycles' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Cycles',
			'description' => 'How many times `names` repeats before the final handle (more = longer scroll).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'spinDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Spin duration',
			'description' => 'Scroll duration in seconds before it settles.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4.5,
		],
		'highlightColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Highlight color',
			'description' => 'Color the final handle pulses to as it lands (any CSS color).',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#6366f1',
			],
		],
		'placeholderColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Placeholder color',
			'description' => 'Color of the names while scrolling.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'var(--muted-foreground)',
			],
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Replay the whole scroll on a loop (great for previews).',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'loopDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop delay',
			'description' => 'Pause in ms on the final handle before replaying when `loop`.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 2000,
		],
	],
	'props' => [
		'names' => [
			'kind' => 'strings',
		],
		'finalName' => [
			'kind' => 'text',
		],
		'prefix' => [
			'kind' => 'text',
		],
		'rows' => [
			'kind' => 'number',
		],
		'cycles' => [
			'kind' => 'number',
		],
		'spinDuration' => [
			'kind' => 'number',
		],
		'highlightColor' => [
			'kind' => 'color',
		],
		'placeholderColor' => [
			'kind' => 'color',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'loopDelay' => [
			'kind' => 'number',
		],
	],
	'palette' => [
		'background',
		'foreground',
		'muted-foreground',
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
		],
		[
			'key' => 'prefix',
			'label' => 'Prefix',
			'type' => 'text',
		],
		[
			'key' => 'name',
			'label' => 'Names',
			'type' => 'text',
		],
		[
			'key' => 'fadeTop',
			'label' => 'Top fade',
			'type' => 'surface',
		],
		[
			'key' => 'fadeBottom',
			'label' => 'Bottom fade',
			'type' => 'surface',
		],
	],
];
