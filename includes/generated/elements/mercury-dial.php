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
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'Drops, fanned left to right across the arc.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Text',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-text',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'Image',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-image',
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'Video',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-video-camera',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Link',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-link',
					],
				],
				[
					'id' => 'rbb4',
					'label' => 'Code',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-console',
					],
				],
			],
		],
		'defaultOpen' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default open',
			'description' => 'Open on mount when uncontrolled.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button icon',
			'description' => 'Glyph on the trigger. Throws 135° into a cross as the dial opens.',
			'type' => 'icon',
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Rendered width of the trigger, px. Everything scales off it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 96,
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Names the menu for a screen reader.',
			'type' => 'text',
			'default' => 'Insert',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'icon' => [
					'type' => 'icon',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Text',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-text',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'Image',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-image',
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'Video',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-video-camera',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Link',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-link',
					],
				],
				[
					'id' => 'rbb4',
					'label' => 'Code',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-console',
					],
				],
			],
		],
		'defaultOpen' => [
			'kind' => 'bool',
		],
		'icon' => [
			'kind' => 'icon',
		],
		'size' => [
			'kind' => 'number',
		],
		'label' => [
			'kind' => 'text',
		],
	],
	'palette' => [
		'background',
		'foreground',
		'muted',
		'border',
	],
];
