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
			'description' => 'The navigation items. Items without an href render as buttons.',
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
			],
		],
		'initialActiveIndex' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Initial active index',
			'description' => 'Which item starts selected.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 0,
		],
		'activeIndex' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Active index',
			'description' => 'Controls the selected item yourself. Use it together with onChange.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color theme of the frame and text.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the active pill. Uses a high-contrast color for the theme when not set.',
			'type' => 'color',
			'inline' => true,
		],
		'activeTextColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Active text color',
			'description' => 'Text color inside the pill. Picked automatically from the pill color when not set.',
			'type' => 'color',
			'inline' => true,
		],
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Colors for the droplets. They blend as they merge. Uses the pill color when empty.',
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
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Size of the items.',
			'type' => 'select',
			'options' => [
				'sm' => 'Sm',
				'md' => 'Md',
				'lg' => 'Lg',
			],
			'inline' => true,
			'default' => 'md',
		],
		'frame' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Frame',
			'description' => 'Shows the frosted panel around the items.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'animationTime' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation time',
			'description' => 'Roughly how long the droplets take to travel to the new item, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 600,
		],
		'particleCount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Particle count',
			'description' => 'How many droplets the pill breaks into when an item is selected.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 15,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'How far the droplets scatter on their way to the new item, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 56,
		],
		'timeVariance' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Time variance',
			'description' => 'Random variation in each droplet’s timing, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 300,
		],
		'gooeyness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Gooeyness',
			'description' => 'How readily the droplets and pills melt together, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'wobble' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Wobble',
			'description' => 'How much the new pill wobbles as it forms, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'hoverEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover effect',
			'description' => 'Shows a soft highlight behind the hovered item.',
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
			],
		],
		'initialActiveIndex' => [
			'kind' => 'number',
		],
		'activeIndex' => [
			'kind' => 'number',
		],
		'theme' => [
			'kind' => 'select',
		],
		'color' => [
			'kind' => 'color',
		],
		'activeTextColor' => [
			'kind' => 'color',
		],
		'colors' => [
			'kind' => 'colors',
		],
		'size' => [
			'kind' => 'select',
		],
		'frame' => [
			'kind' => 'bool',
		],
		'animationTime' => [
			'kind' => 'number',
		],
		'particleCount' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'timeVariance' => [
			'kind' => 'number',
		],
		'gooeyness' => [
			'kind' => 'number',
		],
		'wobble' => [
			'kind' => 'number',
		],
		'hoverEffect' => [
			'kind' => 'bool',
		],
		'menu' => [
			'kind' => 'menu',
		],
	],
	'parts' => [
		[
			'key' => 'bar',
			'label' => 'Bar',
			'type' => 'surface',
			'selector' => '.gooey-nav',
		],
		[
			'key' => 'link',
			'label' => 'Links',
			'type' => 'box',
			'selector' => '.gooey-nav__link',
		],
		[
			'key' => 'activeLink',
			'label' => 'Current link text',
			'type' => 'text',
			'selector' => '.gooey-nav__list--active .gooey-nav__link',
		],
		[
			'key' => 'icon',
			'label' => 'Icons',
			'type' => 'text',
			'selector' => '.gooey-nav__icon',
		],
	],
];
