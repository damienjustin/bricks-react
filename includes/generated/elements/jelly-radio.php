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
			'label' => 'Options',
			'description' => 'The chips. A string is both value and label.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'value' => [
					'label' => 'Value (optional, defaults to the label)',
					'type' => 'text',
				],
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
				'disabled' => [
					'label' => 'Disabled',
					'type' => 'checkbox',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Off',
				],
				[
					'id' => 'rbb1',
					'label' => 'Low',
				],
				[
					'id' => 'rbb2',
					'label' => 'Medium',
				],
				[
					'id' => 'rbb3',
					'label' => 'High',
				],
				[
					'id' => 'rbb4',
					'label' => 'Max',
				],
			],
		],
		'value' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Value',
			'description' => 'Controlled value. Outside changes jump.',
			'type' => 'text',
		],
		'defaultValue' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Selected at first',
			'description' => 'Value (or label) of the option selected at first. Empty: the first one.',
			'type' => 'text',
		],
		'chipColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Chip color',
			'description' => 'Surface of an unchosen chip.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'activeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Active color',
			'description' => 'Surface of the chosen chip.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Label of an unchosen chip, and the hover tone.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'activeTextColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Active text color',
			'description' => 'Label of the chosen chip.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#18181b',
			],
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Chip height 28, 36 or 44 pixels. Large is the touch-first size.',
			'type' => 'select',
			'options' => [
				'sm' => 'Sm',
				'md' => 'Md',
				'lg' => 'Lg',
			],
			'inline' => true,
			'default' => 'md',
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Rest spacing between chips in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in pixels. 18 is a pill at medium.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 18,
		],
		'swell' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Swell',
			'description' => 'How much the chosen chip grows. It also sets the room the neighbours make.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'barge' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Barge',
			'description' => 'Extra pixels every neighbour is shoved beyond that room. 0 only makes room.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'shrink' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shrink',
			'description' => 'How much every unchosen chip gives up.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'jelly' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Jelly',
			'description' => 'The wide-before-tall split. 0 swells uniformly, 1.5 exaggerates it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'One minus the damping ratio. 0 arrives and stops, 0.4 rings.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Milliseconds per row step before a neighbour moves. 0 moves the row as a slab.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 22,
		],
		'stiffness' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stiffness',
			'description' => 'Spring stiffness of the chosen chip. Neighbours soften from it with distance.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 580,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Fades the group and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accessible name',
			'description' => 'Accessible name of the group.',
			'type' => 'text',
			'default' => 'Options',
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
				'icon' => [
					'type' => 'icon',
				],
				'disabled' => [
					'type' => 'checkbox',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Off',
				],
				[
					'id' => 'rbb1',
					'label' => 'Low',
				],
				[
					'id' => 'rbb2',
					'label' => 'Medium',
				],
				[
					'id' => 'rbb3',
					'label' => 'High',
				],
				[
					'id' => 'rbb4',
					'label' => 'Max',
				],
			],
		],
		'value' => [
			'kind' => 'text',
		],
		'defaultValue' => [
			'kind' => 'text',
		],
		'chipColor' => [
			'kind' => 'color',
		],
		'activeColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'activeTextColor' => [
			'kind' => 'color',
		],
		'size' => [
			'kind' => 'select',
		],
		'gap' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'swell' => [
			'kind' => 'number',
		],
		'barge' => [
			'kind' => 'number',
		],
		'shrink' => [
			'kind' => 'number',
		],
		'jelly' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'stiffness' => [
			'kind' => 'number',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'chip',
			'label' => 'Options',
			'type' => 'box',
			'selector' => '.jelly-radio__skin',
		],
		[
			'key' => 'label',
			'label' => 'Option labels',
			'type' => 'text',
			'selector' => '.jelly-radio__label',
		],
		[
			'key' => 'icon',
			'label' => 'Option icons',
			'type' => 'text',
			'selector' => '.jelly-radio__icon',
		],
	],
];
