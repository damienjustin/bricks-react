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
	],
	'controls' => [
		'type' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Display',
			'type' => 'select',
			'options' => [
				'auto' => 'Colors when the options are colors',
				'buttons' => 'Buttons',
				'colors' => 'Colors',
			],
			'inline' => true,
			'default' => 'auto',
		],
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Colors',
			'description' => 'One line per option: Name | #hex (e.g. Sage | #9caf88). Common color names are recognised on their own.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
		],
		'showSelected' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Show the chosen option next to the label',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color shape',
			'type' => 'select',
			'options' => [
				'round' => 'Round',
				'square' => 'Square',
			],
			'inline' => true,
			'default' => 'round',
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 20,
			'max' => 80,
			'inline' => true,
			'default' => 36,
		],
		'accent' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent (buttons)',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'accentText' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text on accent',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'border' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border color',
			'description' => 'Empty: a light tint of the text color.',
			'type' => 'color',
			'inline' => true,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Corner radius (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 40,
			'inline' => true,
			'default' => 10,
		],
	],
	'props' => [
		'type' => [
			'kind' => 'select',
		],
		'colors' => [
			'kind' => 'strings',
		],
		'showSelected' => [
			'kind' => 'bool',
		],
		'shape' => [
			'kind' => 'select',
		],
		'size' => [
			'kind' => 'number',
		],
		'accent' => [
			'kind' => 'color',
		],
		'accentText' => [
			'kind' => 'color',
		],
		'background' => [
			'kind' => 'color',
		],
		'color' => [
			'kind' => 'color',
		],
		'border' => [
			'kind' => 'color',
		],
		'radius' => [
			'kind' => 'number',
		],
	],
];
