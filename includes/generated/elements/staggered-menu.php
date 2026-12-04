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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'position' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Position',
			'description' => 'Anchor position for the menu panel (left or right side).',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'right',
		],
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Colors used for staggered underlay layers.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'color' => [
					'label' => 'Color',
					'type' => 'color',
				],
				'label' => [
					'label' => 'Name (optional)',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'color' => [
						'hex' => '#b497cf',
					],
					'label' => '#B497CF',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#5227ff',
					],
					'label' => '#5227FF',
				],
			],
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'Menu items rendered inside the panel.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'ariaLabel' => [
					'label' => 'Aria label',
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
					'label' => 'Home',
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
					'label' => 'Contact',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
			],
		],
		'socialItems' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Social items',
			'description' => 'Social links displayed in the menu panel.',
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
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Instagram',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'LinkedIn',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'Dribbble',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
			],
		],
		'displaySocials' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Display socials',
			'description' => 'Whether to display the social links section.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'displayItemNumbering' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Display item numbering',
			'description' => 'Whether to show numbering for menu items.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'logoUrl' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo',
			'description' => 'Path to the logo image.',
			'type' => 'image',
		],
		'menuButtonColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Menu button color',
			'description' => 'Color of the menu toggle button when closed.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'openMenuButtonColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Open menu button color',
			'description' => 'Color of the menu toggle button when open.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#fff',
			],
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Hover accent color for menu items.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#5227ff',
			],
		],
		'changeMenuColorOnOpen' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Change menu color on open',
			'description' => 'Whether to animate the button color when opening/closing.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'closeOnClickAway' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Close on click away',
			'description' => 'Whether to close the menu when clicking outside.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'menu' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'WordPress menu',
			'description' => 'Its items replace the items below.',
			'type' => 'select',
			'options' => [],
			'rbbMenus' => true,
			'placeholder' => '—',
		],
		'logoAlt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo alt text',
			'type' => 'text',
			'default' => 'Logo',
		],
		'logoLink' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo link',
			'description' => 'Empty: the logo is not a link.',
			'type' => 'link',
		],
		'ctaLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button text',
			'description' => 'Button under the items. Empty: no button.',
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
			'label' => 'Open the button link in a new tab',
			'type' => 'checkbox',
			'inline' => true,
		],
		'openLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Menu button text',
			'type' => 'text',
			'default' => 'Menu',
		],
		'closeLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Close button text',
			'type' => 'text',
			'default' => 'Close',
		],
		'openAriaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Menu button aria label (closed)',
			'type' => 'text',
			'default' => 'Open menu',
		],
		'closeAriaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Menu button aria label (open)',
			'type' => 'text',
			'default' => 'Close menu',
		],
		'socialsTitle' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Social links title',
			'type' => 'text',
			'default' => 'Socials',
		],
		'emptyLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text without items',
			'type' => 'text',
			'default' => 'No items',
		],
	],
	'props' => [
		'position' => [
			'kind' => 'select',
		],
		'colors' => [
			'kind' => 'colors',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'ariaLabel' => [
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
					'label' => 'Home',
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
					'label' => 'Contact',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
			],
		],
		'socialItems' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'link' => [
					'type' => 'link',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Instagram',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'LinkedIn',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'Dribbble',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
			],
		],
		'displaySocials' => [
			'kind' => 'bool',
		],
		'displayItemNumbering' => [
			'kind' => 'bool',
		],
		'logoUrl' => [
			'kind' => 'image',
			'fallback' => 'assets/img/logo-light.svg',
		],
		'menuButtonColor' => [
			'kind' => 'color',
		],
		'openMenuButtonColor' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'changeMenuColorOnOpen' => [
			'kind' => 'bool',
		],
		'closeOnClickAway' => [
			'kind' => 'bool',
		],
		'menu' => [
			'kind' => 'menu',
		],
		'logoAlt' => [
			'kind' => 'text',
		],
		'logoLink' => [
			'kind' => 'link',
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
		'openLabel' => [
			'kind' => 'text',
		],
		'closeLabel' => [
			'kind' => 'text',
		],
		'openAriaLabel' => [
			'kind' => 'text',
		],
		'closeAriaLabel' => [
			'kind' => 'text',
		],
		'socialsTitle' => [
			'kind' => 'text',
		],
		'emptyLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'header',
			'label' => 'Header',
			'type' => 'surface',
			'selector' => '.staggered-menu-header',
		],
		[
			'key' => 'logo',
			'label' => 'Logo',
			'type' => 'box',
			'selector' => '.sm-logo-img',
		],
		[
			'key' => 'toggle',
			'label' => 'Menu button',
			'type' => 'box',
			'selector' => '.sm-toggle',
		],
		[
			'key' => 'toggleText',
			'label' => 'Menu button text',
			'type' => 'text',
			'selector' => '.sm-toggle-textWrap',
		],
		[
			'key' => 'toggleIcon',
			'label' => 'Menu button icon',
			'type' => 'button',
			'selector' => '.sm-icon',
		],
		[
			'key' => 'layers',
			'label' => 'Opening layers',
			'type' => 'surface',
			'selector' => '.sm-prelayer',
		],
		[
			'key' => 'panel',
			'label' => 'Panel',
			'type' => 'surface',
			'selector' => '.staggered-menu-panel',
		],
		[
			'key' => 'item',
			'label' => 'Items',
			'type' => 'box',
			'selector' => '.sm-panel-item',
		],
		[
			'key' => 'itemLabel',
			'label' => 'Item labels',
			'type' => 'text',
			'selector' => '.sm-panel-itemLabel',
		],
		[
			'key' => 'number',
			'label' => 'Item numbers',
			'type' => 'text',
			'selector' => '.sm-panel-list[data-numbering] .sm-panel-item::after',
		],
		[
			'key' => 'cta',
			'label' => 'Button',
			'type' => 'box',
			'selector' => '.sm-cta',
		],
		[
			'key' => 'socialsTitle',
			'label' => 'Social links title',
			'type' => 'text',
			'selector' => '.sm-socials-title',
		],
		[
			'key' => 'socialLink',
			'label' => 'Social links',
			'type' => 'box',
			'selector' => '.sm-socials-link',
		],
	],
];
