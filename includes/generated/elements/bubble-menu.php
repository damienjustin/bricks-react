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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'logo' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo',
			'description' => 'Logo content shown in the central bubble (string src or JSX).',
			'type' => 'image',
		],
		'menuAriaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Menu button aria label',
			'description' => 'Accessible aria-label for the toggle button.',
			'type' => 'text',
			'default' => 'Toggle menu',
		],
		'menuBg' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Menu bg',
			'description' => 'Background color for the logo & toggle bubbles and base pill background.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'menuContentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Menu content color',
			'description' => 'Color for the menu icon lines and default pill text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'useFixedPosition' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Use fixed position',
			'description' => 'If true positions the menu with fixed instead of absolute (follows viewport).',
			'type' => 'checkbox',
			'inline' => true,
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'Custom menu items; each = { label, href, ariaLabel?, rotation?, hoverStyles?: { bgColor?, textColor? } }.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'href' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'newTab' => [
					'label' => 'Open in new tab',
					'type' => 'checkbox',
				],
				'ariaLabel' => [
					'label' => 'Aria label',
					'type' => 'text',
				],
				'rotation' => [
					'label' => 'Rotation',
					'type' => 'number',
					'step' => 0.1,
				],
				'hoverBg' => [
					'label' => 'Hover background',
					'type' => 'color',
				],
				'hoverText' => [
					'label' => 'Hover text',
					'type' => 'color',
				],
			],
		],
		'animationEase' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation ease',
			'description' => 'GSAP ease string used for bubble scale-in animation.',
			'type' => 'text',
			'default' => 'back.out(1.5)',
		],
		'animationDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation duration',
			'description' => 'Duration (s) for each bubble & label animation.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'staggerDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger delay',
			'description' => 'Base stagger (s) between bubble animations (with slight random variance).',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.12,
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
		'logoLink' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo link',
			'description' => 'Empty: the logo is not a link.',
			'type' => 'link',
		],
		'logoAlt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo alt text',
			'type' => 'text',
			'default' => 'Logo',
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Navigation aria label',
			'type' => 'text',
			'default' => 'Main navigation',
		],
	],
	'props' => [
		'logo' => [
			'kind' => 'image',
			'fallback' => 'assets/img/logo-dark.svg',
		],
		'menuAriaLabel' => [
			'kind' => 'text',
		],
		'menuBg' => [
			'kind' => 'color',
		],
		'menuContentColor' => [
			'kind' => 'color',
		],
		'useFixedPosition' => [
			'kind' => 'bool',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'href' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
				'ariaLabel' => [
					'type' => 'text',
				],
				'rotation' => [
					'type' => 'number',
				],
				'hoverBg' => [
					'type' => 'color',
					'path' => 'hoverStyles.bgColor',
				],
				'hoverText' => [
					'type' => 'color',
					'path' => 'hoverStyles.textColor',
				],
			],
		],
		'animationEase' => [
			'kind' => 'text',
		],
		'animationDuration' => [
			'kind' => 'number',
		],
		'staggerDelay' => [
			'kind' => 'number',
		],
		'menu' => [
			'kind' => 'menu',
		],
		'logoLink' => [
			'kind' => 'link',
		],
		'logoAlt' => [
			'kind' => 'text',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'logo',
			'label' => 'Logo bubble',
			'type' => 'box',
			'selector' => '.logo-bubble',
		],
		[
			'key' => 'logoImage',
			'label' => 'Logo image',
			'type' => 'box',
			'selector' => '.bubble-logo',
		],
		[
			'key' => 'toggle',
			'label' => 'Menu button',
			'type' => 'button',
			'selector' => '.toggle-bubble',
		],
		[
			'key' => 'lines',
			'label' => 'Menu button lines',
			'type' => 'surface',
			'selector' => '.menu-line',
		],
		[
			'key' => 'overlay',
			'label' => 'Open menu backdrop',
			'type' => 'surface',
			'selector' => '.bubble-menu-items',
		],
		[
			'key' => 'pill',
			'label' => 'Links',
			'type' => 'box',
			'selector' => '.pill-link',
		],
		[
			'key' => 'pillLabel',
			'label' => 'Link labels',
			'type' => 'text',
			'selector' => '.pill-label',
		],
	],
];
