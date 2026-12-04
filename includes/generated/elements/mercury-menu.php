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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'A row with a link follows it when chosen.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
				'href' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'newTab' => [
					'label' => 'Open link in new tab',
					'type' => 'checkbox',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Heading',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-text',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'Image',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-image',
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'Gallery',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-gallery',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Quote',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-quote-left',
					],
				],
				[
					'id' => 'rbb4',
					'label' => 'Divider',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-line-dashed',
					],
				],
			],
		],
		'defaultOpen' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default open',
			'description' => 'Open on mount when uncontrolled.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button icon',
			'description' => 'Glyph on the trigger. Throws 135° into a cross as the menu opens.',
			'type' => 'icon',
		],
		'panelWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Panel width',
			'description' => 'Panel width in 32px-trigger units - the squircle needs a fixed one.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 168,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Rendered width of the trigger, px. Everything scales off it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 80,
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Names the menu for a screen reader.',
			'type' => 'text',
			'default' => 'Insert block',
		],
		'menu' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'WordPress menu',
			'description' => 'Its top-level items replace the rows below.',
			'type' => 'select',
			'options' => [],
			'rbbMenus' => true,
			'placeholder' => '—',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'icon' => [
					'type' => 'icon',
				],
				'href' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Heading',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-text',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'Image',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-image',
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'Gallery',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-gallery',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Quote',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-quote-left',
					],
				],
				[
					'id' => 'rbb4',
					'label' => 'Divider',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-line-dashed',
					],
				],
			],
		],
		'defaultOpen' => [
			'kind' => 'bool',
		],
		'icon' => [
			'kind' => 'icon',
		],
		'panelWidth' => [
			'kind' => 'number',
		],
		'size' => [
			'kind' => 'number',
		],
		'label' => [
			'kind' => 'text',
		],
		'menu' => [
			'kind' => 'menu',
		],
	],
	'palette' => [
		'background',
		'foreground',
		'muted',
		'border',
	],
	'parts' => [
		[
			'key' => 'item',
			'label' => 'Menu item',
			'type' => 'text',
		],
		[
			'key' => 'trigger',
			'label' => 'Button icon',
			'type' => 'text',
		],
		[
			'key' => 'itemIcon',
			'label' => 'Item icon',
			'type' => 'text',
		],
		[
			'key' => 'itemLabel',
			'label' => 'Item label',
			'type' => 'text',
		],
	],
];
