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
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'The field name. Drag anywhere on the chip to scrub; click without moving to type.',
			'type' => 'text',
			'default' => 'Radius',
		],
		'suffix' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Suffix',
			'description' => 'Unit shown after the value.',
			'type' => 'text',
			'default' => 'px',
		],
		'value' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Value',
			'description' => 'Controlled value; changes from outside land without motion.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'defaultValue' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default value',
			'description' => 'Initial value and the dirty baseline: the ring turns off exactly here.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 24,
		],
		'min' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Min',
			'description' => 'Lower bound; the rubber band starts here.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'max' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max',
			'description' => 'Upper bound; the rubber band starts here.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'step' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Step',
			'description' => 'Granularity of drag and arrows; sets the decimals shown.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Chip height 28, 34 or 44 pixels.',
			'type' => 'select',
			'options' => [
				'sm' => 'Sm',
				'md' => 'Md',
				'lg' => 'Lg',
			],
			'inline' => true,
			'default' => 'lg',
		],
		'sensitivity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sensitivity',
			'description' => 'Pixels of travel per step. 1 is twitchy, 6 is precise.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'rubberReach' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rubber reach',
			'description' => 'How far past a bound the number can be pushed, as a percent of the range. 0 is a hard stop.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'returnDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Return duration',
			'description' => 'Duration in milliseconds of the critically damped snap back to the bound.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 300,
		],
		'coarseMultiplier' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Coarse multiplier',
			'description' => 'Step multiplier while Shift is held, and for Page Up and Page Down.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'fineMultiplier' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fine multiplier',
			'description' => 'Step multiplier while Alt or Option is held; adds a decimal.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'showDelta' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show delta',
			'description' => 'Shows the signed change in a pill riding the pointer.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showDirty' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show dirty',
			'description' => 'Rings the chip while the value differs from the default.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'showFill' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show fill',
			'description' => 'Fills the chip from the left in proportion to where the value sits in the range.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'accent' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent',
			'description' => 'Fill band, dirty ring and delta pill.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'chipColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Chip color',
			'description' => 'Chip surface. Text inherits from the page.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dims the chip and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'label' => [
			'kind' => 'text',
		],
		'suffix' => [
			'kind' => 'text',
		],
		'value' => [
			'kind' => 'number',
		],
		'defaultValue' => [
			'kind' => 'number',
		],
		'min' => [
			'kind' => 'number',
		],
		'max' => [
			'kind' => 'number',
		],
		'step' => [
			'kind' => 'number',
		],
		'size' => [
			'kind' => 'select',
		],
		'sensitivity' => [
			'kind' => 'number',
		],
		'rubberReach' => [
			'kind' => 'number',
		],
		'returnDuration' => [
			'kind' => 'number',
		],
		'coarseMultiplier' => [
			'kind' => 'number',
		],
		'fineMultiplier' => [
			'kind' => 'number',
		],
		'showDelta' => [
			'kind' => 'bool',
		],
		'showDirty' => [
			'kind' => 'bool',
		],
		'showFill' => [
			'kind' => 'bool',
		],
		'accent' => [
			'kind' => 'color',
		],
		'chipColor' => [
			'kind' => 'color',
		],
		'disabled' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'chip',
			'label' => 'Field',
			'type' => 'box',
			'selector' => '.scrub-field',
		],
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
			'selector' => '.scrub-field__handle',
		],
		[
			'key' => 'input',
			'label' => 'Value',
			'type' => 'text',
			'selector' => '.scrub-field__input',
		],
		[
			'key' => 'suffix',
			'label' => 'Suffix',
			'type' => 'text',
			'selector' => '.scrub-field__suffix',
		],
		[
			'key' => 'fill',
			'label' => 'Fill',
			'type' => 'surface',
			'selector' => '.scrub-field__fill',
		],
	],
];
