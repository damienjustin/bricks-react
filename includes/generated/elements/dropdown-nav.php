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
	],
	'controls' => [
		'logo' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo',
			'description' => 'Replaces the logo text when set.',
			'type' => 'image',
		],
		'logoHeight' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo height (px)',
			'description' => 'Image height. The width follows. Style: Logo image sets it per breakpoint.',
			'type' => 'number',
			'step' => 1,
			'min' => 12,
			'max' => 300,
			'inline' => true,
			'default' => 28,
		],
		'logoText' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo text',
			'type' => 'text',
			'default' => 'Studio',
		],
		'logoLink' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo link',
			'description' => 'Empty: the home page.',
			'type' => 'link',
		],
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
				'sub' => [
					'label' => 'Sub-links (one per line: Label | URL)',
					'type' => 'textarea',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Services',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
					'sub' => 'Websites | #
Online shops | #
E-learning | #
Maintenance | #',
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
					'sub' => 'Story | #
Process | #',
				],
				[
					'id' => 'rbb3',
					'label' => 'Journal',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
			],
		],
		'ctaLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button text',
			'description' => 'Empty: no button.',
			'type' => 'text',
			'default' => 'Get in touch',
		],
		'ctaLink' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button link',
			'type' => 'link',
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Bar background',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'accent' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Button color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'accentText' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Button text color',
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
			'min' => 40,
			'max' => 200,
			'inline' => true,
			'default' => 72,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text size (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 10,
			'max' => 40,
			'inline' => true,
			'default' => 15,
		],
		'maxWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Content max width (px)',
			'description' => '0: full width.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 3000,
			'inline' => true,
			'default' => 1280,
		],
		'paddingX' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Side padding (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 200,
			'inline' => true,
			'default' => 24,
		],
		'position' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Position',
			'description' => 'Over the page: the bar floats over the first section (hero). In the builder it always stays in the page flow.',
			'type' => 'select',
			'options' => [
				'fixed' => 'Fixed, keeps its space',
				'overlay' => 'Fixed, over the page',
				'static' => 'In the page flow',
			],
			'inline' => true,
			'default' => 'fixed',
		],
		'hideOnScroll' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hide while scrolling down',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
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
		'menuLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Menu label',
			'type' => 'text',
			'default' => 'Menu',
		],
		'closeLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Close label',
			'type' => 'text',
			'default' => 'Close',
		],
		'dropdownBackground' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dropdown background',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'dropdownColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dropdown text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Links stagger (s)',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.5,
			'inline' => true,
			'default' => 0.06,
		],
	],
	'props' => [
		'logo' => [
			'kind' => 'image',
		],
		'logoHeight' => [
			'kind' => 'number',
		],
		'logoText' => [
			'kind' => 'text',
		],
		'logoLink' => [
			'kind' => 'link',
		],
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
				'sub' => [
					'type' => 'linklist',
					'as' => 'href',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Services',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
					'sub' => 'Websites | #
Online shops | #
E-learning | #
Maintenance | #',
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
					'sub' => 'Story | #
Process | #',
				],
				[
					'id' => 'rbb3',
					'label' => 'Journal',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
			],
		],
		'ctaLabel' => [
			'kind' => 'text',
		],
		'ctaLink' => [
			'kind' => 'link',
		],
		'background' => [
			'kind' => 'color',
		],
		'color' => [
			'kind' => 'color',
		],
		'accent' => [
			'kind' => 'color',
		],
		'accentText' => [
			'kind' => 'color',
		],
		'height' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'maxWidth' => [
			'kind' => 'number',
		],
		'paddingX' => [
			'kind' => 'number',
		],
		'position' => [
			'kind' => 'select',
		],
		'hideOnScroll' => [
			'kind' => 'bool',
		],
		'breakpoint' => [
			'kind' => 'number',
		],
		'menuLabel' => [
			'kind' => 'text',
		],
		'closeLabel' => [
			'kind' => 'text',
		],
		'dropdownBackground' => [
			'kind' => 'color',
		],
		'dropdownColor' => [
			'kind' => 'color',
		],
		'stagger' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'bar',
			'label' => 'Bar',
			'type' => 'surface',
			'selector' => '.bm-bar',
		],
		[
			'key' => 'logo',
			'label' => 'Logo',
			'type' => 'box',
			'selector' => '.bm-logo',
		],
		[
			'key' => 'logoImage',
			'label' => 'Logo image',
			'type' => 'box',
			'selector' => '.bm-logo img',
		],
		[
			'key' => 'links',
			'label' => 'Links',
			'type' => 'box',
			'selector' => '.dn-list > li > a, .dn-list > li > button',
		],
		[
			'key' => 'dropdown',
			'label' => 'Dropdown card',
			'type' => 'surface',
			'selector' => '.dn-drop',
		],
		[
			'key' => 'dropdownLinks',
			'label' => 'Dropdown links',
			'type' => 'box',
			'selector' => '.dn-drop a',
		],
		[
			'key' => 'cta',
			'label' => 'Button',
			'type' => 'box',
			'selector' => '.bm-cta',
		],
		[
			'key' => 'burger',
			'label' => 'Menu button',
			'type' => 'box',
			'selector' => '.bm-burger',
		],
		[
			'key' => 'panel',
			'label' => 'Mobile menu',
			'type' => 'surface',
			'selector' => '.dn-panel',
		],
		[
			'key' => 'panelRows',
			'label' => 'Mobile menu links',
			'type' => 'box',
			'selector' => '.dn-row',
		],
	],
];
