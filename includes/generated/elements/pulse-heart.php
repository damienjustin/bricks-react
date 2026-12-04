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
		'defaultLiked' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Liked at first',
			'description' => 'Initial state when uncontrolled.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'count' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Count',
			'description' => 'The number shown; a press adds or removes one. Rolls one glyph per press. For a multi-digit odometer with places and decimals, use Counter.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1204,
		],
		'showCount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show count',
			'description' => 'Shows the count; off collapses the pill to a circle.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Preset icon',
			'description' => 'Built-in glyph, or a custom element.',
			'type' => 'select',
			'options' => [
				'heart' => 'Heart',
				'star' => 'Star',
				'thumb' => 'Thumb',
			],
			'inline' => true,
			'default' => 'heart',
		],
		'idleOutline' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle outline',
			'description' => 'Draws the idle glyph as an outline. Off draws it as a muted solid.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Glyph size in pixels; padding, gap and count size derive from it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'corner' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Corner',
			'description' => 'Pill corner radius in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 32,
		],
		'likedColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Liked color',
			'description' => 'Colour after the flip, and of the hover tint and focus ring.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff4d6d',
			],
		],
		'idleColor' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle color',
			'description' => 'Colour before the flip.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#8b8b93',
			],
		],
		'pillColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pill color',
			'description' => 'Background of the pill that beats under the glyph.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#232326',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Colour of the count.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Length of the whole run in milliseconds; the flip is always at 40% of it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 560,
		],
		'dotSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dot size',
			'description' => 'How small the glyph gets at the flip, as a fraction of its size.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'overshoot' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Overshoot',
			'description' => 'How far the glyph rebounds past rest on the way back. 0 lands without a rebound.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.7,
		],
		'beat' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Beat',
			'description' => 'Percent the pill dips at the flip.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'rollDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Roll duration',
			'description' => 'How long the changed glyph of the count takes to roll, in milliseconds.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 350,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dims the button and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Accessible name',
			'description' => 'Accessible name; the count is appended to it.',
			'type' => 'text',
			'default' => 'Like',
		],
		'customIcon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Custom icon',
			'description' => 'Replaces the preset icon (no draw animation).',
			'type' => 'icon',
		],
	],
	'props' => [
		'defaultLiked' => [
			'kind' => 'bool',
		],
		'count' => [
			'kind' => 'number',
		],
		'showCount' => [
			'kind' => 'bool',
		],
		'icon' => [
			'kind' => 'select',
		],
		'idleOutline' => [
			'kind' => 'bool',
		],
		'size' => [
			'kind' => 'number',
		],
		'corner' => [
			'kind' => 'number',
		],
		'likedColor' => [
			'kind' => 'color',
		],
		'idleColor' => [
			'kind' => 'color',
		],
		'pillColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'duration' => [
			'kind' => 'number',
		],
		'dotSize' => [
			'kind' => 'number',
		],
		'overshoot' => [
			'kind' => 'number',
		],
		'beat' => [
			'kind' => 'number',
		],
		'rollDuration' => [
			'kind' => 'number',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'label' => [
			'kind' => 'text',
		],
		'customIcon' => [
			'kind' => 'icon',
		],
	],
	'parts' => [
		[
			'key' => 'pill',
			'label' => 'Pill',
			'type' => 'box',
			'selector' => '.pulse-heart__pill',
		],
		[
			'key' => 'icon',
			'label' => 'Icon',
			'type' => 'text',
			'selector' => '.pulse-heart__heart',
		],
		[
			'key' => 'count',
			'label' => 'Count',
			'type' => 'text',
			'selector' => '.pulse-heart__count',
		],
	],
];
