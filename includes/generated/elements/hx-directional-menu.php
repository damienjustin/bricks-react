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
		'hx_motion' => 'Motion',
		'hx_layout' => 'Layout',
		'hx_style' => 'Style',
		'rbbContent' => 'Content',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'closeDelay' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Close delay',
			'description' => 'Delay before closing the menu.',
			'type' => 'number',
			'step' => 10,
			'min' => 0,
			'max' => 540,
			'inline' => true,
			'default' => 80,
		],
		'panelGap' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Panel gap',
			'description' => 'Gap between trigger and submenu panel.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 100,
			'inline' => true,
			'default' => 20,
		],
		'activeColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Active color',
			'description' => 'Color for active menu state.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'inactiveColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Inactive color',
			'description' => 'Color for inactive menu state.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Menu transition duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 1.5,
			'inline' => true,
			'default' => 0.35,
		],
		'menuBgColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Menu bg color',
			'description' => 'Background color of the menu dropdown panels.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'logo' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo',
			'description' => 'Replaces the Hyperiux logo.',
			'type' => 'image',
		],
		'logoText' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo text',
			'description' => 'Shown instead of the Hyperiux logo when no logo image is set. Also the alt text of the logo image.',
			'type' => 'text',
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
			'group' => 'rbbSettings',
			'label' => 'WordPress menu',
			'description' => 'Its items replace the menu items below: items with sub-items open a panel of links.',
			'type' => 'select',
			'options' => [],
			'rbbMenus' => true,
			'placeholder' => '—',
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Menu items',
			'description' => 'Panel: list (links with descriptions and up to two images), cards (a grid of cards) or columns (link columns with headings). None: the item is a plain link.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'link' => [
					'label' => 'Link (items without a panel)',
					'type' => 'link',
				],
				'newTab' => [
					'label' => 'Open in new tab',
					'type' => 'checkbox',
				],
				'panel' => [
					'label' => 'Panel',
					'type' => 'select',
					'options' => [
						'none' => 'None',
						'list' => 'List',
						'cards' => 'Cards',
						'columns' => 'Columns',
					],
				],
				'eyebrow' => [
					'label' => 'Panel small heading',
					'type' => 'text',
				],
				'title' => [
					'label' => 'Panel title',
					'type' => 'text',
				],
				'entries' => [
					'label' => 'Panel links, one per line: Label | URL | Description. Columns: a line without | starts a column (its heading).',
					'type' => 'textarea',
				],
				'image1' => [
					'label' => 'Image 1 (list panel)',
					'type' => 'image',
				],
				'image1Alt' => [
					'label' => 'Image 1 alt text',
					'type' => 'text',
				],
				'image2' => [
					'label' => 'Image 2 (list panel)',
					'type' => 'image',
				],
				'image2Alt' => [
					'label' => 'Image 2 alt text',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Products',
					'panel' => 'list',
					'eyebrow' => 'Product Navigation',
					'title' => 'Explore the product suite',
					'entries' => 'Overview | # | Learn more about overview.
Pricing | # | Learn more about pricing.
Integrations | # | Learn more about integrations.
Documentation | # | Learn more about documentation.',
					'image1' => [
						'url' => 'https://picsum.photos/seed/h09/1600/1200',
						'external' => true,
					],
					'image1Alt' => 'Dashboard preview',
					'image2' => [
						'url' => 'https://picsum.photos/seed/h07/1600/1200',
						'external' => true,
					],
					'image2Alt' => 'Product showcase',
				],
				[
					'id' => 'rbb1',
					'label' => 'Solutions',
					'panel' => 'cards',
					'eyebrow' => 'Solutions',
					'title' => 'Built for different teams',
					'entries' => 'Startups | # | Launch faster with flexible infrastructure, simple onboarding, and scalable workflows.
Enterprise | # | Bring governance, performance, and operational control to complex digital systems.
Agencies | # | Build repeatable client delivery with modular systems, collaboration, and speed.',
				],
				[
					'id' => 'rbb2',
					'label' => 'Developers',
					'panel' => 'columns',
					'entries' => 'Documentation
API Reference | #
Guides | #
Examples | #
Resources
Changelog | #
Community | #
Support | #
Company
About | #
Careers | #
Contact | #',
				],
				[
					'id' => 'rbb3',
					'label' => 'About',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
					'panel' => 'none',
				],
			],
		],
		'ctaLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button text',
			'description' => 'Button at the right of the bar (and at the end of the small-screen menu). Empty: no button.',
			'type' => 'text',
		],
		'ctaLink' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button link',
			'type' => 'link',
		],
		'ctaNewTab' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button opens in a new tab',
			'type' => 'checkbox',
			'inline' => true,
		],
		'labelOpen' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Open menu label (screen readers)',
			'type' => 'text',
			'default' => 'Open menu',
		],
		'labelClose' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Close menu label (screen readers)',
			'type' => 'text',
			'default' => 'Close menu',
		],
	],
	'props' => [
		'closeDelay' => [
			'kind' => 'number',
		],
		'panelGap' => [
			'kind' => 'number',
		],
		'activeColor' => [
			'kind' => 'color',
		],
		'inactiveColor' => [
			'kind' => 'color',
		],
		'duration' => [
			'kind' => 'number',
		],
		'menuBgColor' => [
			'kind' => 'color',
		],
		'logo' => [
			'kind' => 'image',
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
		'items' => [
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
				'panel' => [
					'type' => 'select',
				],
				'eyebrow' => [
					'type' => 'text',
				],
				'title' => [
					'type' => 'text',
				],
				'entries' => [
					'type' => 'lines',
				],
				'image1' => [
					'type' => 'image',
				],
				'image1Alt' => [
					'type' => 'text',
				],
				'image2' => [
					'type' => 'image',
				],
				'image2Alt' => [
					'type' => 'text',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Products',
					'panel' => 'list',
					'eyebrow' => 'Product Navigation',
					'title' => 'Explore the product suite',
					'entries' => 'Overview | # | Learn more about overview.
Pricing | # | Learn more about pricing.
Integrations | # | Learn more about integrations.
Documentation | # | Learn more about documentation.',
					'image1' => [
						'url' => 'https://picsum.photos/seed/h09/1600/1200',
						'external' => true,
					],
					'image1Alt' => 'Dashboard preview',
					'image2' => [
						'url' => 'https://picsum.photos/seed/h07/1600/1200',
						'external' => true,
					],
					'image2Alt' => 'Product showcase',
				],
				[
					'id' => 'rbb1',
					'label' => 'Solutions',
					'panel' => 'cards',
					'eyebrow' => 'Solutions',
					'title' => 'Built for different teams',
					'entries' => 'Startups | # | Launch faster with flexible infrastructure, simple onboarding, and scalable workflows.
Enterprise | # | Bring governance, performance, and operational control to complex digital systems.
Agencies | # | Build repeatable client delivery with modular systems, collaboration, and speed.',
				],
				[
					'id' => 'rbb2',
					'label' => 'Developers',
					'panel' => 'columns',
					'entries' => 'Documentation
API Reference | #
Guides | #
Examples | #
Resources
Changelog | #
Community | #
Support | #
Company
About | #
Careers | #
Contact | #',
				],
				[
					'id' => 'rbb3',
					'label' => 'About',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
					'panel' => 'none',
				],
			],
		],
		'ctaLabel' => [
			'kind' => 'text',
		],
		'ctaLink' => [
			'kind' => 'link',
		],
		'ctaNewTab' => [
			'kind' => 'bool',
		],
		'labelOpen' => [
			'kind' => 'text',
		],
		'labelClose' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'background',
			'label' => 'Background',
			'type' => 'surface',
		],
		[
			'key' => 'bar',
			'label' => 'Bar',
			'type' => 'surface',
		],
		[
			'key' => 'logo',
			'label' => 'Logo',
			'type' => 'box',
			'selector' => '[data-logo], [data-logo-mobile]',
		],
		[
			'key' => 'logoImage',
			'label' => 'Logo image',
			'type' => 'box',
			'selector' => '[data-logo-image]',
		],
		[
			'key' => 'logoText',
			'label' => 'Logo text',
			'type' => 'text',
			'selector' => '[data-logo-text]',
		],
		[
			'key' => 'navItem',
			'label' => 'Menu items',
			'type' => 'box',
		],
		[
			'key' => 'navItemActive',
			'label' => 'Menu item (open)',
			'type' => 'text',
			'selector' => '[data-rbb-part=navItem][data-active]',
		],
		[
			'key' => 'chevron',
			'label' => 'Menu item arrows',
			'type' => 'text',
		],
		[
			'key' => 'panel',
			'label' => 'Dropdown panel',
			'type' => 'surface',
		],
		[
			'key' => 'eyebrow',
			'label' => 'Panel small heading',
			'type' => 'text',
		],
		[
			'key' => 'panelTitle',
			'label' => 'Panel title',
			'type' => 'text',
		],
		[
			'key' => 'listLink',
			'label' => 'List links',
			'type' => 'box',
		],
		[
			'key' => 'listLabel',
			'label' => 'List link labels',
			'type' => 'text',
		],
		[
			'key' => 'listText',
			'label' => 'List link descriptions',
			'type' => 'text',
		],
		[
			'key' => 'image',
			'label' => 'Panel images',
			'type' => 'surface',
		],
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'box',
		],
		[
			'key' => 'cardTitle',
			'label' => 'Card titles',
			'type' => 'text',
		],
		[
			'key' => 'cardText',
			'label' => 'Card texts',
			'type' => 'text',
		],
		[
			'key' => 'columnHeading',
			'label' => 'Column headings',
			'type' => 'text',
		],
		[
			'key' => 'columnLink',
			'label' => 'Column links',
			'type' => 'box',
		],
		[
			'key' => 'cta',
			'label' => 'Button',
			'type' => 'box',
		],
		[
			'key' => 'toggle',
			'label' => 'Menu button (small screens)',
			'type' => 'button',
		],
		[
			'key' => 'mobilePanel',
			'label' => 'Menu panel (small screens)',
			'type' => 'surface',
		],
		[
			'key' => 'mobileLink',
			'label' => 'Links (small screens)',
			'type' => 'box',
		],
		[
			'key' => 'mobileSection',
			'label' => 'Sections (small screens)',
			'type' => 'box',
		],
		[
			'key' => 'mobileSectionLabel',
			'label' => 'Section labels (small screens)',
			'type' => 'text',
		],
		[
			'key' => 'mobileCta',
			'label' => 'Button (small screens)',
			'type' => 'box',
		],
	],
];
