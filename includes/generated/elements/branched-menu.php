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
			'label' => 'Menu items',
			'description' => 'Rows not marked as sub-item are sections; sub-items nest under the section above. A section without sub-items is a link itself. Icons show on sub-items.',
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
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
				'sub' => [
					'label' => 'Sub-item (nested under the section above)',
					'type' => 'checkbox',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Getting started',
				],
				[
					'id' => 'rbb1',
					'label' => 'Installation',
					'sub' => true,
				],
				[
					'id' => 'rbb2',
					'label' => 'Quick start',
					'sub' => true,
				],
				[
					'id' => 'rbb3',
					'label' => 'Configuration',
					'sub' => true,
				],
				[
					'id' => 'rbb4',
					'label' => 'Theming',
					'sub' => true,
				],
				[
					'id' => 'rbb5',
					'label' => 'Components',
				],
				[
					'id' => 'rbb6',
					'label' => 'Buttons',
					'sub' => true,
				],
				[
					'id' => 'rbb7',
					'label' => 'Typography',
					'sub' => true,
				],
				[
					'id' => 'rbb8',
					'label' => 'Overlays',
					'sub' => true,
				],
				[
					'id' => 'rbb9',
					'label' => 'Toasts',
					'sub' => true,
				],
			],
		],
		'defaultOpen' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Open sections',
			'description' => 'Index of the section open at first (0 is the first), or -1 for none. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '0',
		],
		'defaultActive' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Active item',
			'description' => 'Label of the item highlighted at first. Empty: the item linking to the current page, else the first sub-item of the open section.',
			'type' => 'text',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'The ink. Lines and idle text are mixes of it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'The active line, the active label and the marker.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'lineColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line color',
			'description' => 'The rail, trunk and branches. A solid colour, so joints never darken.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#3f3f46',
			],
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'The widest the menu may be, in px. It shrinks to its content.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 240,
		],
		'rowHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Row height',
			'description' => 'Height of a child row in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 32,
		],
		'indent' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Indent',
			'description' => 'Where child rows start, in px. Branches end just before it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'trunk' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Trunk',
			'description' => 'The trunk line\'s x position, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'The curve of each branch, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'lineWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line width',
			'description' => 'Stroke width of the lines.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Child text size in px. Headers are 1px larger.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'drawDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Draw duration',
			'description' => 'The accent line\'s travel, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 400,
		],
		'foldDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Fold duration',
			'description' => 'A section\'s fold and unfold, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 300,
		],
		'menu' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'WordPress menu',
			'description' => 'Replaces the items above: top-level items become sections, their children the sub-items.',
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
				'link' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
				'icon' => [
					'type' => 'icon',
				],
				'sub' => [
					'type' => 'checkbox',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Getting started',
				],
				[
					'id' => 'rbb1',
					'label' => 'Installation',
					'sub' => true,
				],
				[
					'id' => 'rbb2',
					'label' => 'Quick start',
					'sub' => true,
				],
				[
					'id' => 'rbb3',
					'label' => 'Configuration',
					'sub' => true,
				],
				[
					'id' => 'rbb4',
					'label' => 'Theming',
					'sub' => true,
				],
				[
					'id' => 'rbb5',
					'label' => 'Components',
				],
				[
					'id' => 'rbb6',
					'label' => 'Buttons',
					'sub' => true,
				],
				[
					'id' => 'rbb7',
					'label' => 'Typography',
					'sub' => true,
				],
				[
					'id' => 'rbb8',
					'label' => 'Overlays',
					'sub' => true,
				],
				[
					'id' => 'rbb9',
					'label' => 'Toasts',
					'sub' => true,
				],
			],
		],
		'defaultOpen' => [
			'kind' => 'smart',
		],
		'defaultActive' => [
			'kind' => 'text',
		],
		'color' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'lineColor' => [
			'kind' => 'color',
		],
		'width' => [
			'kind' => 'number',
		],
		'rowHeight' => [
			'kind' => 'number',
		],
		'indent' => [
			'kind' => 'number',
		],
		'trunk' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'lineWidth' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'drawDuration' => [
			'kind' => 'number',
		],
		'foldDuration' => [
			'kind' => 'number',
		],
		'menu' => [
			'kind' => 'menu',
		],
	],
	'parts' => [
		[
			'key' => 'head',
			'label' => 'Section',
			'type' => 'text',
			'selector' => '.branched-menu__head',
		],
		[
			'key' => 'item',
			'label' => 'Sub-item',
			'type' => 'box',
			'selector' => '.branched-menu__item',
		],
		[
			'key' => 'itemLabel',
			'label' => 'Sub-item label',
			'type' => 'text',
			'selector' => '.branched-menu__label',
		],
		[
			'key' => 'icon',
			'label' => 'Sub-item icon',
			'type' => 'text',
			'selector' => '.branched-menu__icon',
		],
		[
			'key' => 'marker',
			'label' => 'Active marker',
			'type' => 'surface',
			'selector' => '.branched-menu__marker',
		],
	],
];
