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
		'hx_appearance' => 'Appearance',
		'hx_motion' => 'Motion',
		'hx_dropdown' => 'Dropdown',
		'rbbContent' => 'Content',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Background color',
			'description' => 'Page background behind the navbar.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#d8b4fe',
			],
		],
		'ctaBackground' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Cta background',
			'description' => 'CTA button background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'ctaHoverBackground' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Cta hover background',
			'description' => 'CTA button hover background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'activeColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Active color',
			'description' => 'Active and focused nav link color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'inactiveColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Inactive color',
			'description' => 'Dimmed nav link color while another item is active.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'rgb' => 'rgba(255,255,255,0.5)',
			],
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Nav, dropdown, and mobile accordion animation duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 1.5,
			'inline' => true,
			'default' => 0.35,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Ease',
			'description' => 'GSAP easing used for nav and dropdown transitions.',
			'type' => 'select',
			'options' => [
				'power2.out' => 'Power 2 Out',
				'power3.out' => 'Power 3 Out',
				'power4.out' => 'Power 4 Out',
				'expo.out' => 'Expo Out',
			],
			'inline' => true,
			'default' => 'power2.out',
		],
		'staggerItems' => [
			'tab' => 'content',
			'group' => 'hx_dropdown',
			'label' => 'Stagger items',
			'description' => 'Reveals dropdown items one by one.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'menu' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'WordPress menu',
			'description' => 'Its items replace the menu items below; their sub-items become the dropdowns (without images).',
			'type' => 'select',
			'options' => [],
			'rbbMenus' => true,
			'placeholder' => '—',
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Menu items',
			'description' => 'Items get a dropdown when dropdown items name them as their menu item.',
			'type' => 'repeater',
			'titleProperty' => 'name',
			'fields' => [
				'name' => [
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
					'name' => 'Effects',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb1',
					'name' => 'Tech',
					'link' => [
						'type' => 'external',
						'url' => '/tech',
					],
				],
				[
					'id' => 'rbb2',
					'name' => 'Extras',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb3',
					'name' => 'Docs',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
			],
		],
		'dropdownItems' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Dropdown items',
			'description' => 'Each one goes in the dropdown of the menu item whose label is in "Menu item".',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'parent' => [
					'label' => 'Menu item (its label)',
					'type' => 'text',
				],
				'title' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'img' => [
					'label' => 'Image',
					'type' => 'image',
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
					'parent' => 'Effects',
					'title' => 'All Effects',
					'img' => [
						'url' => 'https://picsum.photos/seed/h09/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb1',
					'parent' => 'Effects',
					'title' => 'Components',
					'img' => [
						'url' => 'https://picsum.photos/seed/h10/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb2',
					'parent' => 'Effects',
					'title' => 'WebGL',
					'img' => [
						'url' => 'https://picsum.photos/seed/h11/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb3',
					'parent' => 'Tech',
					'title' => 'React Effects',
					'img' => [
						'url' => 'https://picsum.photos/seed/h01/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb4',
					'parent' => 'Tech',
					'title' => 'GSAP Effects',
					'img' => [
						'url' => 'https://picsum.photos/seed/h02/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb5',
					'parent' => 'Tech',
					'title' => 'Three.js Effects',
					'img' => [
						'url' => 'https://picsum.photos/seed/h03/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb6',
					'parent' => 'Docs',
					'title' => 'Introduction',
					'img' => [
						'url' => 'https://picsum.photos/seed/h05/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb7',
					'parent' => 'Docs',
					'title' => 'Installation',
					'img' => [
						'url' => 'https://picsum.photos/seed/h06/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb8',
					'parent' => 'Docs',
					'title' => 'CLI',
					'img' => [
						'url' => 'https://picsum.photos/seed/h07/1600/1200',
						'external' => true,
					],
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
			'type' => 'text',
			'default' => 'BUILT W/ HYPERIUX',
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
		'logoText' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Brand (small screens)',
			'description' => 'Shown in the small-screen bar.',
			'type' => 'text',
			'default' => 'Hyperiux',
		],
		'logo' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo (small screens)',
			'description' => 'Replaces the brand text in the small-screen bar.',
			'type' => 'image',
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Page heading',
			'description' => 'Demo heading behind the bar.',
			'type' => 'text',
			'default' => 'Elevate Navbar',
		],
		'description' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Page text',
			'type' => 'textarea',
			'default' => 'Hover over the navbar to see the effect. Resize the window to see the responsive design in action.',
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
		'contentHidden' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Hide',
			'description' => 'Pieces left out of the design.',
			'type' => 'select',
			'options' => [
				'heading' => 'Page heading and text',
				'cta' => 'Button',
			],
			'inline' => false,
			'multiple' => true,
		],
	],
	'props' => [
		'backgroundColor' => [
			'kind' => 'color',
		],
		'ctaBackground' => [
			'kind' => 'color',
		],
		'ctaHoverBackground' => [
			'kind' => 'color',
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
		'ease' => [
			'kind' => 'select',
		],
		'staggerItems' => [
			'kind' => 'bool',
		],
		'menu' => [
			'kind' => 'menu',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'name' => [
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
					'name' => 'Effects',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb1',
					'name' => 'Tech',
					'link' => [
						'type' => 'external',
						'url' => '/tech',
					],
				],
				[
					'id' => 'rbb2',
					'name' => 'Extras',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb3',
					'name' => 'Docs',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
			],
		],
		'dropdownItems' => [
			'kind' => 'items',
			'fields' => [
				'parent' => [
					'type' => 'text',
				],
				'title' => [
					'type' => 'text',
				],
				'img' => [
					'type' => 'image',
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
					'parent' => 'Effects',
					'title' => 'All Effects',
					'img' => [
						'url' => 'https://picsum.photos/seed/h09/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb1',
					'parent' => 'Effects',
					'title' => 'Components',
					'img' => [
						'url' => 'https://picsum.photos/seed/h10/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb2',
					'parent' => 'Effects',
					'title' => 'WebGL',
					'img' => [
						'url' => 'https://picsum.photos/seed/h11/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb3',
					'parent' => 'Tech',
					'title' => 'React Effects',
					'img' => [
						'url' => 'https://picsum.photos/seed/h01/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb4',
					'parent' => 'Tech',
					'title' => 'GSAP Effects',
					'img' => [
						'url' => 'https://picsum.photos/seed/h02/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb5',
					'parent' => 'Tech',
					'title' => 'Three.js Effects',
					'img' => [
						'url' => 'https://picsum.photos/seed/h03/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb6',
					'parent' => 'Docs',
					'title' => 'Introduction',
					'img' => [
						'url' => 'https://picsum.photos/seed/h05/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb7',
					'parent' => 'Docs',
					'title' => 'Installation',
					'img' => [
						'url' => 'https://picsum.photos/seed/h06/1600/1200',
						'external' => true,
					],
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb8',
					'parent' => 'Docs',
					'title' => 'CLI',
					'img' => [
						'url' => 'https://picsum.photos/seed/h07/1600/1200',
						'external' => true,
					],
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
		'ctaNewTab' => [
			'kind' => 'bool',
		],
		'logoText' => [
			'kind' => 'text',
		],
		'logo' => [
			'kind' => 'image',
		],
		'title' => [
			'kind' => 'text',
		],
		'description' => [
			'kind' => 'textarea',
		],
		'labelOpen' => [
			'kind' => 'text',
		],
		'labelClose' => [
			'kind' => 'text',
		],
		'contentHidden' => [
			'kind' => 'select',
			'multiple' => true,
		],
	],
	'parts' => [
		[
			'key' => 'background',
			'label' => 'Background',
			'type' => 'surface',
		],
		[
			'key' => 'heading',
			'label' => 'Page heading',
			'type' => 'text',
		],
		[
			'key' => 'text',
			'label' => 'Page text',
			'type' => 'text',
		],
		[
			'key' => 'dim',
			'label' => 'Dim overlay (dropdown open)',
			'type' => 'surface',
		],
		[
			'key' => 'bar',
			'label' => 'Bar',
			'type' => 'surface',
		],
		[
			'key' => 'navItem',
			'label' => 'Menu items',
			'type' => 'box',
		],
		[
			'key' => 'chevron',
			'label' => 'Menu item arrows',
			'type' => 'text',
		],
		[
			'key' => 'cta',
			'label' => 'Button',
			'type' => 'box',
		],
		[
			'key' => 'dropdown',
			'label' => 'Dropdown',
			'type' => 'surface',
		],
		[
			'key' => 'dropdownItem',
			'label' => 'Dropdown items',
			'type' => 'box',
		],
		[
			'key' => 'dropdownImage',
			'label' => 'Dropdown images',
			'type' => 'box',
		],
		[
			'key' => 'dropdownArrow',
			'label' => 'Dropdown arrows',
			'type' => 'text',
		],
		[
			'key' => 'mobileBar',
			'label' => 'Bar (small screens)',
			'type' => 'surface',
		],
		[
			'key' => 'brand',
			'label' => 'Brand (small screens)',
			'type' => 'text',
		],
		[
			'key' => 'logo',
			'label' => 'Logo (small screens)',
			'type' => 'box',
			'selector' => '[data-logo-image]',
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
			'label' => 'Dropdown buttons (small screens)',
			'type' => 'box',
		],
		[
			'key' => 'mobileSub',
			'label' => 'Dropdown items (small screens)',
			'type' => 'box',
		],
		[
			'key' => 'mobileSubImage',
			'label' => 'Dropdown images (small screens)',
			'type' => 'box',
		],
		[
			'key' => 'mobileCta',
			'label' => 'Button (small screens)',
			'type' => 'box',
		],
	],
];
