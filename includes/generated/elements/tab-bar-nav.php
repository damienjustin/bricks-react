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
		'rbbInteraction' => 'Interaction',
	],
	'controls' => [
		'menu' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'WordPress menu',
			'description' => 'Its items replace the links below.',
			'type' => 'select',
			'options' => [],
			'rbbMenus' => true,
			'placeholder' => '—',
		],
		'links' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Links',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'link' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'newTab' => [
					'label' => 'Open in new tab',
					'type' => 'checkbox',
				],
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Home',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'Work',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'About',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Contact',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
			],
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#9a9a9a',
			],
		],
		'accent' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Active bubble',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'rgb' => 'rgba(255,255,255,.12)',
			],
		],
		'breakpoint' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Small screens below (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 2000,
			'inline' => true,
			'default' => 900,
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'activeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Current page color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 44,
			'max' => 120,
			'inline' => true,
			'default' => 64,
		],
		'barStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Style',
			'type' => 'select',
			'options' => [
				'floating' => 'Floating',
				'full' => 'Full width',
			],
			'inline' => true,
			'default' => 'floating',
		],
		'labels' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Labels',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showOn' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Show on',
			'type' => 'select',
			'options' => [
				'mobile' => 'Small screens only',
				'always' => 'Always',
			],
			'inline' => true,
			'default' => 'mobile',
		],
	],
	'props' => [
		'menu' => [
			'kind' => 'menu',
		],
		'links' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'link' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
				'icon' => [
					'type' => 'icon',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Home',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'Work',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'About',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Contact',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
			],
		],
		'color' => [
			'kind' => 'color',
		],
		'accent' => [
			'kind' => 'color',
		],
		'breakpoint' => [
			'kind' => 'number',
		],
		'background' => [
			'kind' => 'color',
		],
		'activeColor' => [
			'kind' => 'color',
		],
		'height' => [
			'kind' => 'number',
		],
		'barStyle' => [
			'kind' => 'select',
		],
		'labels' => [
			'kind' => 'bool',
		],
		'showOn' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'bar',
			'label' => 'Bar',
			'type' => 'surface',
			'selector' => '.tbn-bar',
		],
		[
			'key' => 'tabs',
			'label' => 'Tabs',
			'type' => 'box',
			'selector' => '.tbn-bar a',
		],
		[
			'key' => 'icon',
			'label' => 'Icons',
			'type' => 'box',
			'selector' => '.tbn-icon',
		],
		[
			'key' => 'label',
			'label' => 'Labels',
			'type' => 'text',
			'selector' => '.tbn-label',
		],
	],
];
