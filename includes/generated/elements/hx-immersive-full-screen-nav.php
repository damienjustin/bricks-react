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
		'hx_overlay' => 'Overlay',
		'hx_links' => 'Links',
		'hx_timing' => 'Timing',
		'hx_media' => 'Images',
		'hx_socials' => 'Socials',
		'rbbContent' => 'Content',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'overlayBg' => [
			'tab' => 'content',
			'group' => 'hx_overlay',
			'label' => 'Overlay bg',
			'description' => 'Fullscreen overlay background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5f00',
			],
		],
		'headerOpenColor' => [
			'tab' => 'content',
			'group' => 'hx_overlay',
			'label' => 'Header open color',
			'description' => 'Hamburger bar color while open.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'linkColor' => [
			'tab' => 'content',
			'group' => 'hx_links',
			'label' => 'Link color',
			'description' => 'Navigation link color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'linkHoverColor' => [
			'tab' => 'content',
			'group' => 'hx_links',
			'label' => 'Link hover color',
			'description' => 'Navigation link hover color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a3a3a3',
			],
		],
		'clipOrigin' => [
			'tab' => 'content',
			'group' => 'hx_overlay',
			'label' => 'Clip origin',
			'description' => 'Edge where the overlay reveals from.',
			'type' => 'select',
			'options' => [
				'bottom' => 'Bottom',
				'top' => 'Top',
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'bottom',
		],
		'openDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Open duration',
			'description' => 'Overlay open duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 3,
			'inline' => true,
			'default' => 1.2,
		],
		'closeDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Close duration',
			'description' => 'Overlay close duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 3,
			'inline' => true,
			'default' => 1.2,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Ease',
			'description' => 'Overlay reveal easing.',
			'type' => 'select',
			'options' => [
				'power4.inOut' => 'Power 4 In Out',
				'power2.out' => 'Power 2 Out',
				'power3.out' => 'Power 3 Out',
				'expo.inOut' => 'Expo In Out',
			],
			'inline' => true,
			'default' => 'power4.inOut',
		],
		'linkStagger' => [
			'tab' => 'content',
			'group' => 'hx_links',
			'label' => 'Link stagger',
			'description' => 'Delay between nav links.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.4,
			'inline' => true,
			'default' => 0.07,
		],
		'imageStagger' => [
			'tab' => 'content',
			'group' => 'hx_media',
			'label' => 'Image stagger',
			'description' => 'Delay between overlay images.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.4,
			'inline' => true,
			'default' => 0.02,
		],
		'socialStagger' => [
			'tab' => 'content',
			'group' => 'hx_socials',
			'label' => 'Social stagger',
			'description' => 'Delay between social links.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.4,
			'inline' => true,
			'default' => 0.06,
		],
		'linkDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Link duration',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'linkOffsetY' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Link offset y',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'imageDuration' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image duration',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'imageStartScale' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image start scale',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'socialDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Social duration',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'socialOffsetY' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Social offset y',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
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
		'images' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Images',
			'description' => 'Up to four, next to the links. Leave empty to show the demo images.',
			'type' => 'image-gallery',
		],
		'socials' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Social links',
			'type' => 'repeater',
			'titleProperty' => 'type',
			'fields' => [
				'type' => [
					'label' => 'Network',
					'type' => 'select',
					'options' => [
						'instagram' => 'Instagram',
						'facebook' => 'Facebook',
						'twitter' => 'Twitter',
						'linkedin' => 'Linkedin',
					],
				],
				'icon' => [
					'label' => 'Custom icon (replaces the network icon)',
					'type' => 'icon',
				],
				'link' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'label' => [
					'label' => 'Label (screen readers)',
					'type' => 'text',
				],
				'newTab' => [
					'label' => 'Open in new tab',
					'type' => 'checkbox',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'type' => 'instagram',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb1',
					'type' => 'facebook',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb2',
					'type' => 'twitter',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb3',
					'type' => 'linkedin',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
			],
		],
		'agencyName' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Agency name',
			'description' => 'Bottom left of the open menu. Empty: none.',
			'type' => 'text',
		],
		'tagline' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Tagline',
			'description' => 'Under the agency name. Empty: none.',
			'type' => 'text',
		],
		'location' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Location',
			'description' => 'Under the tagline. Empty: none.',
			'type' => 'text',
		],
		'labelToggle' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Menu button label (screen readers)',
			'type' => 'text',
			'default' => 'Toggle menu',
		],
	],
	'props' => [
		'overlayBg' => [
			'kind' => 'color',
		],
		'headerOpenColor' => [
			'kind' => 'color',
		],
		'linkColor' => [
			'kind' => 'color',
		],
		'linkHoverColor' => [
			'kind' => 'color',
		],
		'clipOrigin' => [
			'kind' => 'select',
		],
		'openDuration' => [
			'kind' => 'number',
		],
		'closeDuration' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'select',
		],
		'linkStagger' => [
			'kind' => 'number',
		],
		'imageStagger' => [
			'kind' => 'number',
		],
		'socialStagger' => [
			'kind' => 'number',
		],
		'linkDuration' => [
			'kind' => 'number',
		],
		'linkOffsetY' => [
			'kind' => 'number',
		],
		'imageDuration' => [
			'kind' => 'number',
		],
		'imageStartScale' => [
			'kind' => 'number',
		],
		'socialDuration' => [
			'kind' => 'number',
		],
		'socialOffsetY' => [
			'kind' => 'number',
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
		'images' => [
			'kind' => 'images',
			'demo' => [
				'images' => [
					[
						'url' => 'https://picsum.photos/seed/h05/1600/1200',
					],
					[
						'url' => 'https://picsum.photos/seed/h07/1600/1200',
					],
				],
			],
		],
		'socials' => [
			'kind' => 'items',
			'fields' => [
				'type' => [
					'type' => 'select',
				],
				'icon' => [
					'type' => 'icon',
				],
				'link' => [
					'type' => 'link',
				],
				'label' => [
					'type' => 'text',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'type' => 'instagram',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb1',
					'type' => 'facebook',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb2',
					'type' => 'twitter',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
				[
					'id' => 'rbb3',
					'type' => 'linkedin',
					'link' => [
						'type' => 'external',
						'url' => '#',
					],
				],
			],
		],
		'agencyName' => [
			'kind' => 'text',
		],
		'tagline' => [
			'kind' => 'text',
		],
		'location' => [
			'kind' => 'text',
		],
		'labelToggle' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'header',
			'label' => 'Header',
			'type' => 'surface',
		],
		[
			'key' => 'logo',
			'label' => 'Logo',
			'type' => 'box',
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
			'key' => 'toggle',
			'label' => 'Menu button',
			'type' => 'button',
		],
		[
			'key' => 'toggleLines',
			'label' => 'Menu button lines',
			'type' => 'surface',
			'selector' => '[data-rbb-part=toggle] > span',
		],
		[
			'key' => 'overlay',
			'label' => 'Menu background',
			'type' => 'surface',
		],
		[
			'key' => 'link',
			'label' => 'Links',
			'type' => 'box',
		],
		[
			'key' => 'underline',
			'label' => 'Link underline',
			'type' => 'surface',
		],
		[
			'key' => 'image',
			'label' => 'Images',
			'type' => 'box',
		],
		[
			'key' => 'social',
			'label' => 'Social links',
			'type' => 'box',
		],
		[
			'key' => 'info',
			'label' => 'Agency block',
			'type' => 'surface',
		],
		[
			'key' => 'agency',
			'label' => 'Agency name',
			'type' => 'text',
		],
		[
			'key' => 'tagline',
			'label' => 'Tagline',
			'type' => 'text',
		],
		[
			'key' => 'location',
			'label' => 'Location',
			'type' => 'text',
		],
	],
];
