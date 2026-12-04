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
			'description' => 'Notes that float out of the folder. With a link, a click opens it.',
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
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Try a warmer palette',
				],
				[
					'id' => 'rbb1',
					'label' => 'Tighten the spacing',
				],
				[
					'id' => 'rbb2',
					'label' => 'Logo feels small',
				],
				[
					'id' => 'rbb3',
					'label' => 'Love the new hero',
				],
			],
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Folder label',
			'description' => 'The line on the flap.',
			'type' => 'text',
			'default' => 'Design feedback',
		],
		'sublabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Folder sub-label',
			'description' => 'Empty: the number of notes ("4 notes").',
			'type' => 'text',
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'Open on hover, or toggle on press.',
			'type' => 'select',
			'options' => [
				'hover' => 'Hover',
				'click' => 'Click',
			],
			'inline' => true,
			'default' => 'hover',
		],
		'defaultOpen' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default open',
			'description' => 'Start open.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'closeOnSelect' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Close on select',
			'description' => 'Picking a pill closes the folder.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'physics' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Physics',
			'description' => 'Once the pills land, a zero-gravity world takes over: they float, collide, and can be dragged and thrown inside the cloud.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'drift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Drift',
			'description' => 'Strength of the floating currents in the world. 0 holds still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'folderColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Folder color',
			'description' => 'The back panel and its tab.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#3f3f46',
			],
		],
		'frontColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Front color',
			'description' => 'The flap.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#52525b',
			],
		],
		'paperColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Paper color',
			'description' => 'The paper edge that rises as it opens.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'itemColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Item color',
			'description' => 'The pills.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'itemTextColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Item text color',
			'description' => 'The pill text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#18181b',
			],
		],
		'labelColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label color',
			'description' => 'The flap text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Folder width in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Folder height in px, below the tab.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 148,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'Half the widest the cloud may be, in px. Pills pack into rows within it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 180,
		],
		'lift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lift',
			'description' => 'Gap between the folder and the lowest row, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 26,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Most a pill leans, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'flapAngle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flap angle',
			'description' => 'How far the flap tilts toward you when open, in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 34,
		],
		'restAngle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rest angle',
			'description' => 'The flap tilt when closed, in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'openDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Open duration',
			'description' => 'A pill\'s rise, in ms. The close is 60% of it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 520,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Delay between pills, in ms. The close reverses the order.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 45,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'Overshoot of the rise. 0 lands dead.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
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
					'path' => 'href',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Try a warmer palette',
				],
				[
					'id' => 'rbb1',
					'label' => 'Tighten the spacing',
				],
				[
					'id' => 'rbb2',
					'label' => 'Logo feels small',
				],
				[
					'id' => 'rbb3',
					'label' => 'Love the new hero',
				],
			],
		],
		'label' => [
			'kind' => 'text',
		],
		'sublabel' => [
			'kind' => 'text',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'defaultOpen' => [
			'kind' => 'bool',
		],
		'closeOnSelect' => [
			'kind' => 'bool',
		],
		'physics' => [
			'kind' => 'bool',
		],
		'drift' => [
			'kind' => 'number',
		],
		'folderColor' => [
			'kind' => 'color',
		],
		'frontColor' => [
			'kind' => 'color',
		],
		'paperColor' => [
			'kind' => 'color',
		],
		'itemColor' => [
			'kind' => 'color',
		],
		'itemTextColor' => [
			'kind' => 'color',
		],
		'labelColor' => [
			'kind' => 'color',
		],
		'width' => [
			'kind' => 'number',
		],
		'height' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'lift' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'flapAngle' => [
			'kind' => 'number',
		],
		'restAngle' => [
			'kind' => 'number',
		],
		'openDuration' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'item',
			'label' => 'Items',
			'type' => 'box',
			'selector' => '.folder-float__item',
		],
		[
			'key' => 'label',
			'label' => 'Folder label',
			'type' => 'text',
			'selector' => '.folder-float__label',
		],
		[
			'key' => 'sublabel',
			'label' => 'Folder sub-label',
			'type' => 'text',
			'selector' => '.folder-float__sub',
		],
		[
			'key' => 'front',
			'label' => 'Folder front',
			'type' => 'surface',
			'selector' => '.folder-float__front',
		],
		[
			'key' => 'back',
			'label' => 'Folder back',
			'type' => 'surface',
			'selector' => '.folder-float__back',
		],
		[
			'key' => 'paper',
			'label' => 'Paper',
			'type' => 'surface',
			'selector' => '.folder-float__paper',
		],
	],
];
