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
		'hx_theme' => 'Theme',
		'hx_style' => 'Style',
		'hx_ticking' => 'Ticking',
		'hx_box' => 'Box',
		'hx_label' => 'Label',
		'hx_multiple' => 'Multiple select',
		'rbbContent' => 'Content',
	],
	'controls' => [
		'theme' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Theme',
			'description' => 'Colour palette. Any theme but Default also puts ticked labels in its accent colour.',
			'type' => 'select',
			'options' => [
				'default' => 'Default',
				'caffeine' => 'Caffeine',
				'claude' => 'Claude',
				'ghibli' => 'Ghibli',
				'spotify' => 'Spotify',
				'valorant' => 'Valorant',
				'vscode' => 'Vscode',
			],
			'inline' => true,
			'default' => 'vscode',
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Mode',
			'description' => 'Light or dark version of the chosen palette.',
			'type' => 'select',
			'options' => [
				'light' => 'Light',
				'dark' => 'Dark',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'variant' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Style',
			'description' => 'Inline checkboxes or bordered cards.',
			'type' => 'select',
			'options' => [
				'default' => 'Inline',
				'card' => 'Cards',
			],
			'inline' => true,
			'default' => 'card',
		],
		'cardFillColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Card fill color',
			'description' => 'Fill of ticked cards: muted tint or solid accent. Needs the Cards style.',
			'type' => 'select',
			'options' => [
				'muted' => 'Muted',
				'accent' => 'Accent',
			],
			'inline' => true,
			'default' => 'accent',
		],
		'showIcon' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Icon',
			'description' => 'Show the box next to each label.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showDescription' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Description',
			'description' => 'Show each option\'s description line.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'fill' => [
			'tab' => 'content',
			'group' => 'hx_ticking',
			'label' => 'Fill from centre',
			'description' => 'Box and card fill grow from the centre.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'elastic' => [
			'tab' => 'content',
			'group' => 'hx_ticking',
			'label' => 'Elastic',
			'description' => 'Springy squash when a box is ticked. Needs Icon on.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mark' => [
			'tab' => 'content',
			'group' => 'hx_box',
			'label' => 'Mark',
			'description' => 'What appears in a ticked box. Needs Icon on.',
			'type' => 'select',
			'options' => [
				'check' => 'Check',
				'circle-filled' => 'Filled circle',
				'circle-outline' => 'Outline circle',
			],
			'inline' => true,
			'default' => 'check',
		],
		'appearance' => [
			'tab' => 'content',
			'group' => 'hx_box',
			'label' => 'Look',
			'description' => 'Filled or outline box when ticked. Needs Icon on.',
			'type' => 'select',
			'options' => [
				'filled' => 'Filled',
				'outline' => 'Outline',
			],
			'inline' => true,
			'default' => 'filled',
		],
		'rounded' => [
			'tab' => 'content',
			'group' => 'hx_box',
			'label' => 'Roundness',
			'description' => 'Box corner radius. Needs Icon on.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'xs' => 'XS',
				'sm' => 'SM',
				'md' => 'MD',
				'lg' => 'LG',
				'full' => 'Full',
			],
			'inline' => true,
			'default' => 'md',
		],
		'strike' => [
			'tab' => 'content',
			'group' => 'hx_label',
			'label' => 'Strike-through',
			'description' => 'Strike through ticked labels.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showSelectAll' => [
			'tab' => 'content',
			'group' => 'hx_multiple',
			'label' => 'Show select all',
			'description' => 'Show the Select all button.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showDeselectAll' => [
			'tab' => 'content',
			'group' => 'hx_multiple',
			'label' => 'Show deselect all',
			'description' => 'Show the Deselect all button.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showCounter' => [
			'tab' => 'content',
			'group' => 'hx_multiple',
			'label' => 'Show counter',
			'description' => 'Show the rolling selected counter.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'rangeSelect' => [
			'tab' => 'content',
			'group' => 'hx_multiple',
			'label' => 'Shift-click ranges',
			'description' => 'Shift-click ticks a range of options.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'min' => [
			'tab' => 'content',
			'group' => 'hx_multiple',
			'label' => 'At least',
			'description' => 'Fewest options that should be ticked: below this it shows an error and shakes, but doesn\'t stop unticking. Capped at At most.',
			'type' => 'select',
			'options' => [
				'0' => 'None',
				'1' => '1',
				'2' => '2',
				'3' => '3',
			],
			'inline' => true,
			'default' => '0',
		],
		'max' => [
			'tab' => 'content',
			'group' => 'hx_multiple',
			'label' => 'At most',
			'description' => 'Most options that can be ticked; 0 means no limit.',
			'type' => 'select',
			'options' => [
				'0' => 'Any',
				'1' => '1',
				'2' => '2',
				'3' => '3',
				'4' => '4',
				'5' => '5',
			],
			'inline' => true,
			'default' => '0',
		],
		'reorder' => [
			'tab' => 'content',
			'group' => 'hx_multiple',
			'label' => 'Drag to reorder',
			'description' => 'Drag options up and down to reorder them.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'colorful' => [
			'tab' => 'content',
			'group' => 'hx_multiple',
			'label' => 'Colour per option',
			'description' => 'Use each option\'s own accent colour. In Cards this replaces the Card fill colour\'s muted tint.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'options' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Options',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'text',
				],
				'accent' => [
					'label' => 'Accent',
					'type' => 'color',
				],
				'disabled' => [
					'label' => 'Disabled',
					'type' => 'checkbox',
				],
			],
		],
	],
	'props' => [
		'theme' => [
			'kind' => 'select',
		],
		'mode' => [
			'kind' => 'select',
		],
		'variant' => [
			'kind' => 'select',
		],
		'cardFillColor' => [
			'kind' => 'select',
		],
		'showIcon' => [
			'kind' => 'bool',
		],
		'showDescription' => [
			'kind' => 'bool',
		],
		'fill' => [
			'kind' => 'bool',
		],
		'elastic' => [
			'kind' => 'bool',
		],
		'mark' => [
			'kind' => 'select',
		],
		'appearance' => [
			'kind' => 'select',
		],
		'rounded' => [
			'kind' => 'select',
		],
		'strike' => [
			'kind' => 'bool',
		],
		'showSelectAll' => [
			'kind' => 'bool',
		],
		'showDeselectAll' => [
			'kind' => 'bool',
		],
		'showCounter' => [
			'kind' => 'bool',
		],
		'rangeSelect' => [
			'kind' => 'bool',
		],
		'min' => [
			'kind' => 'select',
			'numeric' => true,
		],
		'max' => [
			'kind' => 'select',
			'numeric' => true,
		],
		'reorder' => [
			'kind' => 'bool',
		],
		'colorful' => [
			'kind' => 'bool',
		],
		'options' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'text',
				],
				'accent' => [
					'type' => 'color',
				],
				'disabled' => [
					'type' => 'checkbox',
				],
			],
			'autoId' => 'value',
		],
	],
];
