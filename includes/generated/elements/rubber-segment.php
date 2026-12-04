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
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'The slots, in order. A string is both value and label.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'value' => [
					'label' => 'Value',
					'type' => 'text',
				],
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'value' => 'day',
					'label' => 'Day',
				],
				[
					'id' => 'rbb1',
					'value' => 'week',
					'label' => 'Week',
				],
				[
					'id' => 'rbb2',
					'value' => 'month',
					'label' => 'Month',
				],
				[
					'id' => 'rbb3',
					'value' => 'year',
					'label' => 'Year',
				],
			],
		],
		'value' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Value',
			'description' => 'Controlled value. A change from outside jumps the thumb without animation.',
			'type' => 'text',
		],
		'defaultValue' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default value',
			'description' => 'Initial value when uncontrolled; the first item if omitted.',
			'type' => 'text',
			'default' => 'week',
		],
		'trackColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Track color',
			'description' => 'The well behind the slots.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'thumbColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thumb color',
			'description' => 'The rubber thumb, and the focus ring.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#fafafa',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Idle labels, drawn at 70%.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#fafafa',
			],
		],
		'activeTextColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Active text color',
			'description' => 'The label revealed inside the thumb.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#18181b',
			],
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Track height 28, 36 or 44 pixels; font and padding follow.',
			'type' => 'select',
			'options' => [
				'sm' => 'Sm',
				'md' => 'Md',
				'lg' => 'Lg',
			],
			'inline' => true,
			'default' => 'md',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Track corner radius in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'inset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Inset',
			'description' => 'Gap between the thumb and the track edge; the thumb corner is radius minus inset.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'equalSlots' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Equal slots',
			'description' => 'Every slot the same width. Off, slots hug their labels and the thumb changes width per slot.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'stretch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stretch',
			'description' => 'How far a tap dilates the thumb across old and new slot before it contracts. 0 is a plain slide.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'squash' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Squash',
			'description' => 'Pixels the trailing edge lands past the slot edge before relaxing. 0 removes the squash.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Scales every phase together; 0.25 is slow motion.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'glide' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glide',
			'description' => 'How far a flick carries the thumb before it snaps. 0 always lands on the nearest slot.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 75,
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Lets the thumb be grabbed, dragged and flicked.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dims the control and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'aria-label' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accessible name',
			'description' => 'Accessible name of the radio group.',
			'type' => 'text',
			'default' => 'Segmented control',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'value' => [
					'type' => 'text',
				],
				'label' => [
					'type' => 'text',
				],
				'icon' => [
					'type' => 'icon',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'value' => 'day',
					'label' => 'Day',
				],
				[
					'id' => 'rbb1',
					'value' => 'week',
					'label' => 'Week',
				],
				[
					'id' => 'rbb2',
					'value' => 'month',
					'label' => 'Month',
				],
				[
					'id' => 'rbb3',
					'value' => 'year',
					'label' => 'Year',
				],
			],
		],
		'value' => [
			'kind' => 'text',
		],
		'defaultValue' => [
			'kind' => 'text',
		],
		'trackColor' => [
			'kind' => 'color',
		],
		'thumbColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'activeTextColor' => [
			'kind' => 'color',
		],
		'size' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
		'inset' => [
			'kind' => 'number',
		],
		'equalSlots' => [
			'kind' => 'bool',
		],
		'stretch' => [
			'kind' => 'number',
		],
		'squash' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'glide' => [
			'kind' => 'number',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'aria-label' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'track',
			'label' => 'Track',
			'type' => 'surface',
			'selector' => '.rubber-segment',
		],
		[
			'key' => 'item',
			'label' => 'Items',
			'type' => 'text',
			'selector' => '.rubber-segment__item',
		],
		[
			'key' => 'thumb',
			'label' => 'Thumb',
			'type' => 'surface',
			'selector' => '.rubber-segment__thumb',
		],
	],
];
