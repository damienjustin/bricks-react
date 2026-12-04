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
		'value' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Value',
			'description' => 'Controlled rating, from 0 to count.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'defaultValue' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default value',
			'description' => 'Initial rating when uncontrolled.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'count' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Count',
			'description' => 'Number of glyphs.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 5,
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Built-in glyph shape.',
			'type' => 'select',
			'options' => [
				'star' => 'Star',
				'heart' => 'Heart',
				'bolt' => 'Bolt',
			],
			'inline' => true,
			'default' => 'star',
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'description' => 'Custom glyph that replaces the built-in shape.',
			'type' => 'icon',
		],
		'labels' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Labels',
			'description' => 'One per star, shown in the tip on hover (e.g. Poor, Fair, Good, Great, Superb). Empty: the number.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
		],
		'activeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Active color',
			'description' => 'Colour of lit glyphs and of the focus ring.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5b400',
			],
		],
		'idleColor' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle color',
			'description' => 'Colour of unlit glyphs.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#52525b',
			],
		],
		'tipColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tip color',
			'description' => 'Background of the tip that follows the pointer.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'tipTextColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tip text color',
			'description' => 'Text colour of the tip.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Glyph size in pixels; spacing and the tip scale with it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'lift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lift',
			'description' => 'How far previewed glyphs rise, in pixels. 0 makes the preview colour-only.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'magnify' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Magnify',
			'description' => 'Scale of the glyph under the pointer.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.15,
		],
		'riseDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rise duration',
			'description' => 'Duration in milliseconds of each glyph’s rise and fall, and of the tip’s hop.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 320,
		],
		'popScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pop scale',
			'description' => 'Peak scale of the pop on the committed glyph. 1 disables it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.3,
		],
		'showTip' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show tip',
			'description' => 'Shows the tip above the pointer glyph while previewing.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'allowClear' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Allow clear',
			'description' => 'Clicking the current rating again, or Backspace, clears it to 0.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'readOnly' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Read only',
			'description' => 'Display only: no preview, no pop, announced as an image.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dims the control and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accessible name',
			'description' => 'Accessible name of the radio group.',
			'type' => 'text',
			'default' => 'Rating',
		],
	],
	'props' => [
		'value' => [
			'kind' => 'number',
		],
		'defaultValue' => [
			'kind' => 'number',
		],
		'count' => [
			'kind' => 'number',
		],
		'shape' => [
			'kind' => 'select',
		],
		'icon' => [
			'kind' => 'icon',
		],
		'labels' => [
			'kind' => 'strings',
		],
		'activeColor' => [
			'kind' => 'color',
		],
		'idleColor' => [
			'kind' => 'color',
		],
		'tipColor' => [
			'kind' => 'color',
		],
		'tipTextColor' => [
			'kind' => 'color',
		],
		'size' => [
			'kind' => 'number',
		],
		'lift' => [
			'kind' => 'number',
		],
		'magnify' => [
			'kind' => 'number',
		],
		'riseDuration' => [
			'kind' => 'number',
		],
		'popScale' => [
			'kind' => 'number',
		],
		'showTip' => [
			'kind' => 'bool',
		],
		'allowClear' => [
			'kind' => 'bool',
		],
		'readOnly' => [
			'kind' => 'bool',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'star',
			'label' => 'Stars',
			'type' => 'text',
			'selector' => '.peek-rating__glyph',
		],
		[
			'key' => 'tip',
			'label' => 'Tip',
			'type' => 'box',
			'selector' => '.peek-rating__tip',
		],
	],
];
