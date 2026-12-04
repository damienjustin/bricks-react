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
			'description' => 'The apps in the dock. Each item takes an icon, label and onClick, plus optional className, active (an open app, shown with a dot), badge (a number, text, or true for a plain dot) and menu. Add { separator: true } to divide groups.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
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
				'active' => [
					'label' => 'Active',
					'type' => 'checkbox',
				],
				'badge' => [
					'label' => 'Badge',
					'type' => 'text',
				],
				'separator' => [
					'label' => 'Separator before',
					'type' => 'checkbox',
				],
				'menu' => [
					'label' => 'Menu (one per line: Label | URL)',
					'description' => 'Opens on press and hold, or right click.',
					'type' => 'textarea',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Home',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-home',
					],
					'active' => true,
				],
				[
					'id' => 'rbb1',
					'label' => 'Archive',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-archive',
					],
					'badge' => '3',
				],
				[
					'id' => 'rbb2',
					'label' => 'Profile',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-user',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Settings',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-settings',
					],
					'separator' => true,
				],
			],
		],
		'position' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Position',
			'description' => 'The edge of the nearest positioned parent the dock sits on. Icons grow away from that edge and the dock stands vertically on the left and right.',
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
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Colors of the panel, tiles, labels and menus, made for dark or light pages.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'baseItemSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Base item size',
			'description' => 'Size of each icon at rest, in px. The dock shrinks everything evenly when its parent is too small to fit it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'magnification' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Magnification',
			'description' => 'Size of the icon right under the pointer, in px. Set it to baseItemSize to turn magnifying off.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 70,
		],
		'distance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Distance',
			'description' => 'How far from the pointer icons still grow, in px. Larger values spread the swell over more icons.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'panelHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Panel height',
			'description' => 'Thickness of the dock bar, in px. Icons rise out of it as they grow.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 68,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between icons, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'roundness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Roundness',
			'description' => 'Corner rounding of the tiles and the bar, from square at 0 to circles at 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'spring__mass' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Spring mass',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'spring__stiffness' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Spring stiffness',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'spring__damping' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Spring damping',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'Icons hop when clicked, like apps launching on macOS.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'autoHide' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Auto hide',
			'description' => 'Slides the dock off its edge until the pointer comes near that edge of the parent. It stays out while hovered, focused or showing a menu.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'tiles' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Tiles',
			'description' => 'Draws a rounded tile behind each icon. Turn it off for bare glyphs, or when your icons are full app artwork.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showLabels' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show labels',
			'description' => 'Shows the label of the hovered or focused icon in a tooltip.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showIndicators' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show indicators',
			'description' => 'Shows a dot next to items marked active, like open apps on macOS.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showBadges' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show badges',
			'description' => 'Shows the notification badges set on items.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'badgeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Badge color',
			'description' => 'Fill color of the notification badges.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff453a',
			],
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Color of the highlighted row in menus and of the keyboard focus ring.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#0a84ff',
			],
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'icon' => [
					'type' => 'icon',
				],
				'label' => [
					'type' => 'text',
				],
				'href' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
				'active' => [
					'type' => 'checkbox',
				],
				'badge' => [
					'type' => 'text',
				],
				'separator' => [
					'type' => 'checkbox',
				],
				'menu' => [
					'type' => 'linklist',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Home',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-home',
					],
					'active' => true,
				],
				[
					'id' => 'rbb1',
					'label' => 'Archive',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-archive',
					],
					'badge' => '3',
				],
				[
					'id' => 'rbb2',
					'label' => 'Profile',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-user',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Settings',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-settings',
					],
					'separator' => true,
				],
			],
		],
		'position' => [
			'kind' => 'select',
		],
		'theme' => [
			'kind' => 'select',
		],
		'baseItemSize' => [
			'kind' => 'number',
		],
		'magnification' => [
			'kind' => 'number',
		],
		'distance' => [
			'kind' => 'number',
		],
		'panelHeight' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'roundness' => [
			'kind' => 'number',
		],
		'spring' => [
			'kind' => 'struct',
			'fields' => [
				'mass' => 'number',
				'stiffness' => 'number',
				'damping' => 'number',
			],
		],
		'bounce' => [
			'kind' => 'bool',
		],
		'autoHide' => [
			'kind' => 'bool',
		],
		'tiles' => [
			'kind' => 'bool',
		],
		'showLabels' => [
			'kind' => 'bool',
		],
		'showIndicators' => [
			'kind' => 'bool',
		],
		'showBadges' => [
			'kind' => 'bool',
		],
		'badgeColor' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'bar',
			'label' => 'Bar',
			'type' => 'surface',
			'selector' => '.dock::before',
		],
		[
			'key' => 'tile',
			'label' => 'Icon tiles',
			'type' => 'surface',
			'selector' => '.dock-tile',
		],
		[
			'key' => 'icon',
			'label' => 'Icons',
			'type' => 'text',
			'selector' => '.dock-face',
		],
		[
			'key' => 'label',
			'label' => 'Labels',
			'type' => 'box',
			'selector' => '.dock-label',
		],
		[
			'key' => 'badge',
			'label' => 'Badges',
			'type' => 'box',
			'selector' => '.dock-badge',
		],
		[
			'key' => 'dot',
			'label' => 'Active dots',
			'type' => 'button',
			'selector' => '.dock-dot',
		],
		[
			'key' => 'separator',
			'label' => 'Separators',
			'type' => 'surface',
			'selector' => '.dock-separator',
		],
	],
];
