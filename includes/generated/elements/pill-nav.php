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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'The navigation links. Items without an href render as buttons.',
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
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
				'ariaLabel' => [
					'label' => 'Aria label',
					'type' => 'text',
				],
			],
		],
		'logo' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo',
			'description' => 'Image URL or element shown in the round logo button. It spins on hover.',
			'type' => 'image',
		],
		'logoAlt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo alt text',
			'description' => 'Accessible label for the logo link.',
			'type' => 'text',
			'default' => 'Logo',
		],
		'logoHref' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo href',
			'description' => 'Where the logo links to.',
			'type' => 'link',
		],
		'activeHref' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Active href',
			'description' => 'Marks the item with this href as the current page. Leave it out to let the nav track clicks itself.',
			'type' => 'text',
		],
		'defaultActiveIndex' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default active index',
			'description' => 'Which item starts active when activeHref is not set.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 0,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color scheme of the surfaces, labels and highlight.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'layout' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Layout',
			'description' => 'Split puts the logo in its own bubble beside the bar. Joined holds everything in one capsule.',
			'type' => 'select',
			'options' => [
				'split' => 'Split',
				'joined' => 'Joined',
			],
			'inline' => true,
			'default' => 'split',
		],
		'itemStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Item style',
			'description' => 'Pill gives every item its own raised pill. Plain shows the labels straight on the bar.',
			'type' => 'select',
			'options' => [
				'pill' => 'Pill',
				'plain' => 'Plain',
			],
			'inline' => true,
			'default' => 'pill',
		],
		'hoverEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover effect',
			'description' => 'Fill rises a circle through the hovered pill as its label rolls over. Glide slides one pill to the item under the cursor.',
			'type' => 'select',
			'options' => [
				'fill' => 'Fill',
				'glide' => 'Glide',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'fill',
		],
		'indicator' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Indicator',
			'description' => 'How the current page is marked: a small dot that slides between items, or a filled pill.',
			'type' => 'select',
			'options' => [
				'dot' => 'Dot',
				'pill' => 'Pill',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'dot',
		],
		'surface' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Surface',
			'description' => 'Background of the bar and logo: frosted glass, an opaque fill, or nothing.',
			'type' => 'select',
			'options' => [
				'glass' => 'Glass',
				'solid' => 'Solid',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'glass',
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Height, padding and text size.',
			'type' => 'select',
			'options' => [
				'sm' => 'Sm',
				'md' => 'Md',
				'lg' => 'Lg',
			],
			'inline' => true,
			'default' => 'md',
		],
		'highlightColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Highlight color',
			'description' => 'Color of the fill, the gliding pill and the dot. Labels on it pick black or white for contrast.',
			'type' => 'color',
			'inline' => true,
		],
		'highlightTextColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Highlight text color',
			'description' => 'Overrides the label color on the highlight.',
			'type' => 'color',
			'inline' => true,
		],
		'barColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Bar color',
			'description' => 'Overrides the background of the bar and logo.',
			'type' => 'color',
			'inline' => true,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Overrides the label color.',
			'type' => 'color',
			'inline' => true,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How much the gliding pill and the dot overshoot as they settle, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'stretch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stretch',
			'description' => 'How far the gliding pill stretches toward its target before the back edge catches up, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'collapse' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Collapse',
			'description' => 'When the links fold into a menu button. Auto folds them only when they no longer fit.',
			'type' => 'select',
			'options' => [
				'auto' => 'Auto',
				'always' => 'Always',
				'never' => 'Never',
			],
			'inline' => true,
			'default' => 'auto',
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Pops the logo in and unrolls the bar on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Navigation aria label',
			'description' => 'Accessible name of the nav landmark.',
			'type' => 'text',
			'default' => 'Main',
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
		'ctaLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button text',
			'description' => 'Button after the links. Empty: no button.',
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
		'openMenuLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Menu button aria label (closed)',
			'description' => 'Small screens: the links fold into a menu button.',
			'type' => 'text',
			'default' => 'Open menu',
		],
		'closeMenuLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Menu button aria label (open)',
			'type' => 'text',
			'default' => 'Close menu',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'href' => [
					'type' => 'link',
				],
				'icon' => [
					'type' => 'icon',
				],
				'ariaLabel' => [
					'type' => 'text',
				],
			],
		],
		'logo' => [
			'kind' => 'image',
		],
		'logoAlt' => [
			'kind' => 'text',
		],
		'logoHref' => [
			'kind' => 'link',
		],
		'activeHref' => [
			'kind' => 'text',
		],
		'defaultActiveIndex' => [
			'kind' => 'number',
		],
		'theme' => [
			'kind' => 'select',
		],
		'layout' => [
			'kind' => 'select',
		],
		'itemStyle' => [
			'kind' => 'select',
		],
		'hoverEffect' => [
			'kind' => 'select',
		],
		'indicator' => [
			'kind' => 'select',
		],
		'surface' => [
			'kind' => 'select',
		],
		'size' => [
			'kind' => 'select',
		],
		'highlightColor' => [
			'kind' => 'color',
		],
		'highlightTextColor' => [
			'kind' => 'color',
		],
		'barColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'stretch' => [
			'kind' => 'number',
		],
		'collapse' => [
			'kind' => 'select',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'menu' => [
			'kind' => 'menu',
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
		'openMenuLabel' => [
			'kind' => 'text',
		],
		'closeMenuLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'logo',
			'label' => 'Logo',
			'type' => 'button',
			'selector' => '.pill-nav__logo',
		],
		[
			'key' => 'bar',
			'label' => 'Bar',
			'type' => 'surface',
			'selector' => '.pill-nav__bar',
		],
		[
			'key' => 'item',
			'label' => 'Links',
			'type' => 'box',
			'selector' => '.pill-nav__item',
		],
		[
			'key' => 'activeItem',
			'label' => 'Current link',
			'type' => 'box',
			'selector' => '.pill-nav__item[aria-current]',
		],
		[
			'key' => 'highlight',
			'label' => 'Hover highlight',
			'type' => 'surface',
			'selector' => '.pill-nav__fill, .pill-nav__glide',
		],
		[
			'key' => 'dot',
			'label' => 'Current link dot',
			'type' => 'button',
			'selector' => '.pill-nav__dot',
		],
		[
			'key' => 'cta',
			'label' => 'Button',
			'type' => 'box',
			'selector' => '.pill-nav__cta',
		],
		[
			'key' => 'toggle',
			'label' => 'Menu button',
			'type' => 'button',
			'selector' => '.pill-nav__toggle',
		],
		[
			'key' => 'panel',
			'label' => 'Small-screen menu',
			'type' => 'surface',
			'selector' => '.pill-nav__panel',
		],
		[
			'key' => 'row',
			'label' => 'Small-screen links',
			'type' => 'box',
			'selector' => '.pill-nav__row',
		],
	],
];
