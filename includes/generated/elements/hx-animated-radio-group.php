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
		'hx_choosing' => 'Choosing',
		'hx_radio' => 'Radio',
		'hx_group' => 'Group',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'theme' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Theme',
			'description' => 'Colour palette. The selected radio and its dot take its primary colour; the selected card too when Card fill color is Accent.',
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
			'default' => 'valorant',
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Mode',
			'description' => 'Light or dark version of the palette. Starts dark.',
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
			'description' => 'Inline radios or bordered cards.',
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
			'description' => 'Fill of the selected card: a muted tint or the solid accent. Needs Style set to Cards.',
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
			'description' => 'Show the radio circle next to each label.',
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
		'slideDot' => [
			'tab' => 'content',
			'group' => 'hx_choosing',
			'label' => 'Slide dot',
			'description' => 'The dot glides from the old choice to the new one. Needs Icon on, and not used by the Full look.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'slideCard' => [
			'tab' => 'content',
			'group' => 'hx_choosing',
			'label' => 'Slide card',
			'description' => 'The card highlight glides between cards. Needs Style set to Cards.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'elastic' => [
			'tab' => 'content',
			'group' => 'hx_choosing',
			'label' => 'Elastic',
			'description' => 'The radio squashes and springs back when picked. Needs Icon on.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'appearance' => [
			'tab' => 'content',
			'group' => 'hx_radio',
			'label' => 'Look',
			'description' => 'Radio look: an outline ring, a filled ring or one solid circle. Needs Icon on.',
			'type' => 'select',
			'options' => [
				'outline' => 'Outline',
				'filled' => 'Filled',
				'full' => 'Full',
			],
			'inline' => true,
			'default' => 'outline',
		],
		'reorder' => [
			'tab' => 'content',
			'group' => 'hx_group',
			'label' => 'Drag to reorder',
			'description' => 'Drag options up and down to reorder them.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'colorful' => [
			'tab' => 'content',
			'group' => 'hx_group',
			'label' => 'Colour per option',
			'description' => 'Use each option\'s own accent colour.',
			'type' => 'checkbox',
			'inline' => true,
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
				'checked' => [
					'label' => 'Selected when the page loads',
					'type' => 'checkbox',
				],
				'disabled' => [
					'label' => 'Disabled',
					'type' => 'checkbox',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Standard',
					'description' => '3–5 working days. Free.',
					'accent' => [
						'hex' => '#3b82f6',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'Express',
					'description' => 'Next working day. £4.99.',
					'accent' => [
						'hex' => '#f59e0b',
					],
					'checked' => true,
				],
				[
					'id' => 'rbb2',
					'label' => 'Same day',
					'description' => 'Order before noon. £9.99.',
					'accent' => [
						'hex' => '#ef4444',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Collect',
					'description' => 'Pick up in store tomorrow.',
					'accent' => [
						'hex' => '#22c55e',
					],
				],
			],
		],
		'groupLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Group name (screen readers)',
			'type' => 'text',
			'default' => 'Options',
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'onAccentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text on accent color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'mutedTextColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Muted text color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'borderColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'mutedColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Muted color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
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
		'slideDot' => [
			'kind' => 'bool',
		],
		'slideCard' => [
			'kind' => 'bool',
		],
		'elastic' => [
			'kind' => 'bool',
		],
		'appearance' => [
			'kind' => 'select',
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
				'checked' => [
					'type' => 'checkbox',
				],
				'disabled' => [
					'type' => 'checkbox',
				],
			],
			'autoId' => 'value',
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Standard',
					'description' => '3–5 working days. Free.',
					'accent' => [
						'hex' => '#3b82f6',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'Express',
					'description' => 'Next working day. £4.99.',
					'accent' => [
						'hex' => '#f59e0b',
					],
					'checked' => true,
				],
				[
					'id' => 'rbb2',
					'label' => 'Same day',
					'description' => 'Order before noon. £9.99.',
					'accent' => [
						'hex' => '#ef4444',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Collect',
					'description' => 'Pick up in store tomorrow.',
					'accent' => [
						'hex' => '#22c55e',
					],
				],
			],
		],
		'groupLabel' => [
			'kind' => 'text',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'onAccentColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'mutedTextColor' => [
			'kind' => 'color',
		],
		'borderColor' => [
			'kind' => 'color',
		],
		'mutedColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'list',
			'label' => 'List',
			'type' => 'surface',
		],
		[
			'key' => 'option',
			'label' => 'Option',
			'type' => 'box',
		],
		[
			'key' => 'highlight',
			'label' => 'Selected highlight',
			'type' => 'surface',
			'selector' => '[data-hx-part=highlight]',
		],
		[
			'key' => 'control',
			'label' => 'Radio',
			'type' => 'surface',
		],
		[
			'key' => 'dot',
			'label' => 'Dot',
			'type' => 'surface',
			'selector' => '[data-hx-part=dot]',
		],
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
		],
		[
			'key' => 'description',
			'label' => 'Description',
			'type' => 'text',
		],
	],
];
