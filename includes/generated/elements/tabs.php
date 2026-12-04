<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [
		[
			'name' => 'block',
			'label' => 'Design',
			'children' => [
				[
					'name' => 'heading',
					'settings' => [
						'text' => 'Design',
						'tag' => 'h3',
					],
				],
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'What the design part of a project looks like. Replace this block with any Bricks elements.',
					],
				],
			],
		],
		[
			'name' => 'block',
			'label' => 'Development',
			'children' => [
				[
					'name' => 'heading',
					'settings' => [
						'text' => 'Development',
						'tag' => 'h3',
					],
				],
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'What the development part of a project looks like. Replace this block with any Bricks elements.',
					],
				],
			],
		],
		[
			'name' => 'block',
			'label' => 'Support',
			'children' => [
				[
					'name' => 'heading',
					'settings' => [
						'text' => 'Support',
						'tag' => 'h3',
					],
				],
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'What the support part of a project looks like. Replace this block with any Bricks elements.',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
	],
	'controls' => [
		'tabs' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Tab names',
			'description' => 'One per panel, in the order of the elements inside.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'text' => 'Design',
				],
				[
					'id' => 'rbb1',
					'text' => 'Development',
				],
				[
					'id' => 'rbb2',
					'text' => 'Support',
				],
			],
		],
		'indicator' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Indicator',
			'type' => 'select',
			'options' => [
				'pill' => 'Pill',
				'underline' => 'Underline',
			],
			'inline' => true,
			'default' => 'pill',
		],
		'align' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tabs position',
			'type' => 'select',
			'options' => [
				'start' => 'Left',
				'center' => 'Centered',
				'stretch' => 'Full width',
			],
			'inline' => true,
			'default' => 'start',
		],
		'accent' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Indicator color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'activeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Active tab text',
			'type' => 'color',
			'inline' => true,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tab text',
			'type' => 'color',
			'inline' => true,
		],
		'trackColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Track color',
			'type' => 'color',
			'inline' => true,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Space above panels (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 200,
			'inline' => true,
			'default' => 32,
		],
	],
	'props' => [
		'tabs' => [
			'kind' => 'strings',
		],
		'indicator' => [
			'kind' => 'select',
		],
		'align' => [
			'kind' => 'select',
		],
		'accent' => [
			'kind' => 'color',
		],
		'activeColor' => [
			'kind' => 'color',
		],
		'color' => [
			'kind' => 'color',
		],
		'trackColor' => [
			'kind' => 'color',
		],
		'gap' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'list',
			'label' => 'Tab list',
			'type' => 'surface',
			'selector' => '.tb-list',
		],
		[
			'key' => 'tab',
			'label' => 'Tabs',
			'type' => 'box',
			'selector' => '.tb-tab',
		],
		[
			'key' => 'active',
			'label' => 'Active tab',
			'type' => 'box',
			'selector' => '.tb-tab[aria-selected="true"]',
		],
		[
			'key' => 'indicator',
			'label' => 'Indicator',
			'type' => 'surface',
			'selector' => '.tb-indicator',
		],
		[
			'key' => 'panel',
			'label' => 'Panels',
			'type' => 'surface',
			'selector' => '.tb-panel',
		],
	],
];
