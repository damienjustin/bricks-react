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
		'options' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Options',
			'description' => 'The rows. A string is both value and label; a tag shows muted at the right.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'value' => [
					'label' => 'Value (optional, defaults to the label)',
					'type' => 'text',
				],
				'tag' => [
					'label' => 'Tag',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'One',
				],
				[
					'id' => 'rbb1',
					'label' => 'Two',
				],
				[
					'id' => 'rbb2',
					'label' => 'Three',
				],
			],
		],
		'value' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Value',
			'description' => 'Controlled value. Outside changes never animate.',
			'type' => 'text',
		],
		'defaultValue' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Selected at first',
			'description' => 'Value (or label) of the option selected at first. Empty: the placeholder.',
			'type' => 'text',
		],
		'placeholder' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Placeholder',
			'description' => 'Chip text while nothing is selected.',
			'type' => 'text',
			'default' => 'Select…',
		],
		'showTags' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show tags',
			'description' => 'Shows each row\'s tag.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'The check on the selected row.',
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
			'description' => 'Chip and menu background.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'highlightColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Highlight color',
			'description' => 'The gliding pill. The selected row rests on it at 60%, and the chip tint derives from it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#3f3f46',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Labels. Tags and the chevron derive from it.',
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
			'description' => 'Chip 28, 32 or 44 pixels with matching rows. Large is the touch-first size.',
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
			'description' => 'Menu corner in pixels. Chip, rows and pill use 4 less so they stay concentric.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'menuWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Menu width',
			'description' => 'Menu width in pixels, never narrower than the chip.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 176,
		],
		'placement' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Placement',
			'description' => 'Which side the menu grows on. It flips when the chosen side would leave the viewport.',
			'type' => 'select',
			'options' => [
				'top' => 'Top',
				'bottom' => 'Bottom',
			],
			'inline' => true,
			'default' => 'bottom',
		],
		'align' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Align',
			'description' => 'Which chip edge the menu shares.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'left',
		],
		'popDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Pop duration',
			'description' => 'Milliseconds the menu takes to grow out of its corner. It leaves in two thirds of that.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 180,
		],
		'glideDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Glide duration',
			'description' => 'Milliseconds the pill takes to travel between rows. 0 is a conventional hover.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 220,
		],
		'rememberPosition' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Remember position',
			'description' => 'The highlight stays on the row the pointer left, so re-entry glides from there. Off, it clears on leave and the selected row shows again.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dims the chip and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accessible name',
			'description' => 'Accessible name of the chip and list.',
			'type' => 'text',
			'default' => 'Select',
		],
	],
	'props' => [
		'options' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'value' => [
					'type' => 'text',
				],
				'tag' => [
					'type' => 'text',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'One',
				],
				[
					'id' => 'rbb1',
					'label' => 'Two',
				],
				[
					'id' => 'rbb2',
					'label' => 'Three',
				],
			],
		],
		'value' => [
			'kind' => 'text',
		],
		'defaultValue' => [
			'kind' => 'text',
		],
		'placeholder' => [
			'kind' => 'text',
		],
		'showTags' => [
			'kind' => 'bool',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'surfaceColor' => [
			'kind' => 'color',
		],
		'highlightColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'size' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
		'menuWidth' => [
			'kind' => 'number',
		],
		'placement' => [
			'kind' => 'select',
		],
		'align' => [
			'kind' => 'select',
		],
		'popDuration' => [
			'kind' => 'number',
		],
		'glideDuration' => [
			'kind' => 'number',
		],
		'rememberPosition' => [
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
			'key' => 'trigger',
			'label' => 'Trigger',
			'type' => 'box',
			'selector' => '.glide-select__trigger',
		],
		[
			'key' => 'value',
			'label' => 'Selected label',
			'type' => 'text',
			'selector' => '.glide-select__label',
		],
		[
			'key' => 'chevron',
			'label' => 'Chevron',
			'type' => 'text',
			'selector' => '.glide-select__chevron',
		],
		[
			'key' => 'menu',
			'label' => 'Menu',
			'type' => 'surface',
			'selector' => '.glide-select__menu',
		],
		[
			'key' => 'option',
			'label' => 'Options',
			'type' => 'box',
			'selector' => '.glide-select__option',
		],
		[
			'key' => 'tag',
			'label' => 'Tags',
			'type' => 'box',
			'selector' => '.glide-select__tag',
		],
		[
			'key' => 'highlight',
			'label' => 'Highlight',
			'type' => 'surface',
			'selector' => '.glide-select__pill',
		],
		[
			'key' => 'check',
			'label' => 'Check',
			'type' => 'text',
			'selector' => '.glide-select__check',
		],
	],
];
