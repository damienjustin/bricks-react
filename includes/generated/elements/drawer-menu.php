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
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Work',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'About',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'Services',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Journal',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb4',
					'label' => 'Contact',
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
		'panelBackground' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Menu background',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'panelColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Menu text color',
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
		'footerText' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Note under the links',
			'type' => 'textarea',
			'default' => 'hello@studio.com
Lausanne, Switzerland',
		],
		'side' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Side',
			'type' => 'select',
			'options' => [
				'right' => 'From the right',
				'left' => 'From the left',
			],
			'inline' => true,
			'default' => 'right',
		],
		'panelWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Panel width (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 240,
			'max' => 1200,
			'inline' => true,
			'default' => 480,
		],
		'numbers' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Numbers',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'barCta' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Button in the bar too',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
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
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Work',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'About',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'Services',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Journal',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb4',
					'label' => 'Contact',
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
		'menuLabel' => [
			'kind' => 'text',
		],
		'closeLabel' => [
			'kind' => 'text',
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
		'panelBackground' => [
			'kind' => 'color',
		],
		'panelColor' => [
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
		'stagger' => [
			'kind' => 'number',
		],
		'footerText' => [
			'kind' => 'textarea',
		],
		'side' => [
			'kind' => 'select',
		],
		'panelWidth' => [
			'kind' => 'number',
		],
		'numbers' => [
			'kind' => 'bool',
		],
		'barCta' => [
			'kind' => 'bool',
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
			'key' => 'burger',
			'label' => 'Menu button',
			'type' => 'box',
			'selector' => '.bm-burger',
		],
		[
			'key' => 'panel',
			'label' => 'Drawer',
			'type' => 'surface',
			'selector' => '.dm-panel',
		],
		[
			'key' => 'head',
			'label' => 'Drawer header',
			'type' => 'surface',
			'selector' => '.dm-head',
		],
		[
			'key' => 'close',
			'label' => 'Close button',
			'type' => 'button',
			'selector' => '.dm-close',
		],
		[
			'key' => 'links',
			'label' => 'Links',
			'type' => 'box',
			'selector' => '.dm-nav a',
		],
		[
			'key' => 'foot',
			'label' => 'Drawer footer',
			'type' => 'box',
			'selector' => '.dm-foot',
		],
		[
			'key' => 'cta',
			'label' => 'Button',
			'type' => 'box',
			'selector' => '.dm-cta, .dm-bar-cta',
		],
		[
			'key' => 'scrim',
			'label' => 'Overlay',
			'type' => 'surface',
			'selector' => '.bm-scrim',
		],
	],
];
