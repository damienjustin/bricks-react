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
			'description' => 'Its top-level items replace the links below.',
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
			'label' => 'Mobile menu label',
			'type' => 'text',
			'default' => 'Menu',
		],
		'closeLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Mobile close label',
			'type' => 'text',
			'default' => 'Close',
		],
		'barStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Style',
			'type' => 'select',
			'options' => [
				'bar' => 'Full-width bar',
				'floating' => 'Floating, rounded',
			],
			'inline' => true,
			'default' => 'bar',
		],
		'mobileMenu' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mobile menu',
			'type' => 'select',
			'options' => [
				'fullscreen' => 'Full screen',
				'dropdown' => 'Dropdown card',
			],
			'inline' => true,
			'default' => 'fullscreen',
		],
		'floatGap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Floating gap (px)',
			'description' => 'Space around the floating bar.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 80,
			'inline' => true,
			'default' => 12,
		],
		'barRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Corner radius (px)',
			'description' => 'Floating bar and dropdown card.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 100,
			'inline' => true,
			'default' => 16,
		],
		'align' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Links position',
			'type' => 'select',
			'options' => [
				'left' => 'After the logo',
				'center' => 'Centered',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'center',
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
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
			'label' => 'Mobile menu background',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'panelColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mobile menu text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'blur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Frosted glass',
			'description' => 'Blurs the page behind the bar. Pair it with a semi-transparent background.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'border' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Bottom border',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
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
			'label' => 'Links size (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 10,
			'max' => 40,
			'inline' => true,
			'default' => 15,
		],
		'panelFontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mobile links size (px)',
			'description' => 'Largest size; it shrinks on narrow screens.',
			'type' => 'number',
			'step' => 1,
			'min' => 20,
			'max' => 160,
			'inline' => true,
			'default' => 56,
		],
		'ctaRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Button radius (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 999,
			'inline' => true,
			'default' => 999,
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
			'description' => 'Fixed keeps its space in the page. In the builder, the bar always stays in the page flow.',
			'type' => 'select',
			'options' => [
				'fixed' => 'Fixed to the top',
				'static' => 'In the page flow',
			],
			'inline' => true,
			'default' => 'fixed',
		],
		'hideOnScroll' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hide while scrolling down',
			'description' => 'Comes back as soon as the visitor scrolls up.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'breakpoint' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mobile menu below (px)',
			'description' => 'Window width under which the links move into the full-screen menu.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 2000,
			'inline' => true,
			'default' => 900,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Mobile links stagger (s)',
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
		'barStyle' => [
			'kind' => 'select',
		],
		'mobileMenu' => [
			'kind' => 'select',
		],
		'floatGap' => [
			'kind' => 'number',
		],
		'barRadius' => [
			'kind' => 'number',
		],
		'align' => [
			'kind' => 'select',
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
		'blur' => [
			'kind' => 'bool',
		],
		'border' => [
			'kind' => 'bool',
		],
		'height' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'panelFontSize' => [
			'kind' => 'number',
		],
		'ctaRadius' => [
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
		'stagger' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'bar',
			'label' => 'Bar',
			'type' => 'surface',
			'selector' => '.bn-bar',
		],
		[
			'key' => 'logo',
			'label' => 'Logo',
			'type' => 'box',
			'selector' => '.bn-logo',
		],
		[
			'key' => 'logoImage',
			'label' => 'Logo image',
			'type' => 'box',
			'selector' => '.bn-logo img',
		],
		[
			'key' => 'links',
			'label' => 'Links',
			'type' => 'box',
			'selector' => '.bn-links a',
		],
		[
			'key' => 'cta',
			'label' => 'Button',
			'type' => 'box',
			'selector' => '.bn-cta',
		],
		[
			'key' => 'toggle',
			'label' => 'Menu button',
			'type' => 'box',
			'selector' => '.bn-toggle',
		],
		[
			'key' => 'panel',
			'label' => 'Mobile menu',
			'type' => 'surface',
			'selector' => '.bn-panel',
		],
		[
			'key' => 'panelLinks',
			'label' => 'Mobile menu links',
			'type' => 'box',
			'selector' => '.bn-panel a:not(.bn-cta)',
		],
	],
];
