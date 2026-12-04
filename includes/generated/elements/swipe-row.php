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
		'children' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Row content',
			'description' => 'The row content you drag.',
			'type' => 'textarea',
			'default' => 'Swipe me left',
		],
		'actions' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Actions',
			'description' => 'Revealed by swiping. The first one is the full-swipe action.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'actionId' => [
					'label' => 'Action ID',
					'type' => 'text',
				],
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
				'color' => [
					'label' => 'Color',
					'type' => 'color',
				],
				'dismiss' => [
					'label' => 'Dismiss row',
					'type' => 'checkbox',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'actionId' => 'delete',
					'label' => 'Delete',
				],
			],
		],
		'actionColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Action color',
			'description' => 'The full-swipe block that leaps and fills the row.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#e5484d',
			],
		],
		'drawerColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Drawer color',
			'description' => 'The drawer base and the secondary actions.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#3f3f46',
			],
		],
		'rowColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Row color',
			'description' => 'The surface.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Row text and the keyboard toggle.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Row height in pixels. The fold closes from it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 64,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the row and the clipped drawer.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'actionWidth' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Action width',
			'description' => 'Width of each action in pixels, so the drawer width too.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 80,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way you swipe. Everything mirrors.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'left',
		],
		'snapBounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Snap bounce',
			'description' => 'Overshoot of the open or close settle after a flick. Slow releases never bounce.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'resistance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Resistance',
			'description' => 'How much of the finger the row keeps past the drawer, and the rubber-band beyond the commit point.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.55,
		],
		'collapseMs' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Collapse ms',
			'description' => 'How long a deleted row takes to fold shut.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'commitAt' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Commit at',
			'description' => 'Fraction of the row width the surface must uncover for the block to leap and a release to delete.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'fullSwipe' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Full swipe',
			'description' => 'Off, the drawer is the end: no leap, no delete.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dims the row and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'closeOnAction' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Close on action',
			'description' => 'Closes the drawer after an action is pressed.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'haptic' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Haptic',
			'description' => 'A short vibration on touch when the block leaps.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Accessible name',
			'description' => 'Accessible name of the row.',
			'type' => 'text',
			'default' => 'List item',
		],
	],
	'props' => [
		'children' => [
			'kind' => 'html',
		],
		'actions' => [
			'kind' => 'items',
			'fields' => [
				'actionId' => [
					'type' => 'text',
					'path' => 'id',
				],
				'label' => [
					'type' => 'text',
				],
				'icon' => [
					'type' => 'icon',
				],
				'color' => [
					'type' => 'color',
				],
				'dismiss' => [
					'type' => 'checkbox',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'actionId' => 'delete',
					'label' => 'Delete',
				],
			],
		],
		'actionColor' => [
			'kind' => 'color',
		],
		'drawerColor' => [
			'kind' => 'color',
		],
		'rowColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'height' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'actionWidth' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'snapBounce' => [
			'kind' => 'number',
		],
		'resistance' => [
			'kind' => 'number',
		],
		'collapseMs' => [
			'kind' => 'number',
		],
		'commitAt' => [
			'kind' => 'number',
		],
		'fullSwipe' => [
			'kind' => 'bool',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'closeOnAction' => [
			'kind' => 'bool',
		],
		'haptic' => [
			'kind' => 'bool',
		],
		'label' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'row',
			'label' => 'Row',
			'type' => 'surface',
			'selector' => '.swipe-row__surface',
		],
		[
			'key' => 'action',
			'label' => 'Actions',
			'type' => 'box',
			'selector' => '.swipe-row__action',
		],
		[
			'key' => 'actionLabel',
			'label' => 'Action labels',
			'type' => 'text',
			'selector' => '.swipe-row__glyph',
		],
		[
			'key' => 'actionIcon',
			'label' => 'Action icons',
			'type' => 'text',
			'selector' => '.swipe-row__icon',
		],
	],
];
