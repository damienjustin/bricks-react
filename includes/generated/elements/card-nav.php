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
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'The cards in the menu. Give a card a bgColor to tint it, and links without an href render as buttons.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'text',
				],
				'bgColor' => [
					'label' => 'Background',
					'type' => 'color',
				],
				'textColor' => [
					'label' => 'Text color',
					'type' => 'color',
				],
				'links' => [
					'label' => 'Links (one per line: Label | URL)',
					'type' => 'textarea',
				],
			],
		],
		'logo' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo',
			'description' => 'Image URL or element shown in the middle of the bar.',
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
		'cta__label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'CTA label',
			'type' => 'text',
			'inline' => true,
		],
		'cta__href' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'CTA link',
			'type' => 'link',
			'inline' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color scheme of the bar, cards and button.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'surface' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Surface',
			'description' => 'Frosted glass that blurs what is behind the bar, or an opaque fill.',
			'type' => 'select',
			'options' => [
				'glass' => 'Glass',
				'solid' => 'Solid',
			],
			'inline' => true,
			'default' => 'glass',
		],
		'openOn' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Open on',
			'description' => 'Opens the menu from the button, or as soon as the pointer moves over the bar.',
			'type' => 'select',
			'options' => [
				'click' => 'Click',
				'hover' => 'Hover',
			],
			'inline' => true,
			'default' => 'click',
		],
		'cardEffect' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Card effect',
			'description' => 'How the cards arrive: rising into place, folding down from the bar, or fading in from a soft blur.',
			'type' => 'select',
			'options' => [
				'rise' => 'Rise',
				'unfold' => 'Unfold',
				'fade' => 'Fade',
			],
			'inline' => true,
			'default' => 'rise',
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'How far each card trails the one before it, from 0 to 0.3.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.12,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How much the menu overshoots as it opens, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of the open and close animation.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'cardHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card height',
			'description' => 'Minimum height of the cards in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 176,
		],
		'maxWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Max width',
			'description' => 'Maximum width of the bar in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 800,
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Color of the button. Its label picks black or white for contrast.',
			'type' => 'color',
			'inline' => true,
		],
		'menuLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Menu label',
			'description' => 'Shows Menu and Close next to the menu icon, rolling between them.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Unrolls the bar from its center on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'defaultOpen' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default open',
			'description' => 'Starts with the menu open.',
			'type' => 'checkbox',
			'inline' => true,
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
			'description' => 'One card per top-level item, its sub-items as the card links. Replaces the cards below.',
			'type' => 'select',
			'options' => [],
			'rbbMenus' => true,
			'placeholder' => '—',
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
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'text',
				],
				'bgColor' => [
					'type' => 'color',
				],
				'textColor' => [
					'type' => 'color',
				],
				'links' => [
					'type' => 'linklist',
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
		'cta' => [
			'kind' => 'struct',
			'fields' => [
				'label' => 'text',
				'href' => 'link',
			],
		],
		'theme' => [
			'kind' => 'select',
		],
		'surface' => [
			'kind' => 'select',
		],
		'openOn' => [
			'kind' => 'select',
		],
		'cardEffect' => [
			'kind' => 'select',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'cardHeight' => [
			'kind' => 'number',
		],
		'maxWidth' => [
			'kind' => 'number',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'menuLabel' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'defaultOpen' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'menu' => [
			'kind' => 'menu',
		],
		'openLabel' => [
			'kind' => 'text',
		],
		'closeLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'panel',
			'label' => 'Panel',
			'type' => 'surface',
			'selector' => '.card-nav__panel',
		],
		[
			'key' => 'bar',
			'label' => 'Top bar',
			'type' => 'surface',
			'selector' => '.card-nav__bar',
		],
		[
			'key' => 'menuButton',
			'label' => 'Menu button',
			'type' => 'box',
			'selector' => '.card-nav__menu',
		],
		[
			'key' => 'menuText',
			'label' => 'Menu button text',
			'type' => 'text',
			'selector' => '.card-nav__menu-label',
		],
		[
			'key' => 'burger',
			'label' => 'Burger lines',
			'type' => 'surface',
			'selector' => '.card-nav__line',
		],
		[
			'key' => 'logo',
			'label' => 'Logo',
			'type' => 'box',
			'selector' => '.card-nav__logo',
		],
		[
			'key' => 'cta',
			'label' => 'CTA button',
			'type' => 'box',
			'selector' => '.card-nav__cta',
		],
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'surface',
			'selector' => '.card-nav__card',
		],
		[
			'key' => 'cardLabel',
			'label' => 'Card titles',
			'type' => 'text',
			'selector' => '.card-nav__label',
		],
		[
			'key' => 'description',
			'label' => 'Card descriptions',
			'type' => 'text',
			'selector' => '.card-nav__description',
		],
		[
			'key' => 'link',
			'label' => 'Card links',
			'type' => 'box',
			'selector' => '.card-nav__link',
		],
		[
			'key' => 'arrow',
			'label' => 'Link arrows',
			'type' => 'button',
			'selector' => '.card-nav__arrow',
		],
	],
];
