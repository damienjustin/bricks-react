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
			'description' => 'Sections: label plus children (value, label, icon), or a leaf with a value. A section with children folds; a leaf selects.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'value' => [
					'label' => 'Value',
					'type' => 'text',
				],
				'children' => [
					'label' => 'Sub items (one per line: Label | value)',
					'type' => 'textarea',
				],
			],
		],
		'defaultOpen' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default open',
			'description' => 'The section, or sections, open at first. -1 for none. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '0',
		],
		'defaultActive' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default active',
			'description' => 'Value selected at first. Empty picks the open section\'s first child.',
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
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'value' => [
					'type' => 'text',
				],
				'children' => [
					'type' => 'linklist',
					'as' => 'value',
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
	],
];
