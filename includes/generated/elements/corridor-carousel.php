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
			'description' => 'Pictures, in the order they are hung. The run repeats down the corridor and around all four walls. A dozen or so is what a corridor holds; a longer run is trimmed to what its depth leaves room for.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'meta' => [
					'label' => 'Meta',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb90/800/800',
						'external' => true,
					],
					'title' => 'Prismatic',
					'meta' => '0034',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb91/800/800',
						'external' => true,
					],
					'title' => 'Ember',
					'meta' => '0041',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb92/800/800',
						'external' => true,
					],
					'title' => 'Portal',
					'meta' => '0048',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb93/800/800',
						'external' => true,
					],
					'title' => 'Ribbon',
					'meta' => '0055',
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb94/800/800',
						'external' => true,
					],
					'title' => 'Celestial',
					'meta' => '0062',
				],
				[
					'id' => 'rbb5',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb95/800/800',
						'external' => true,
					],
					'title' => 'Uplight',
					'meta' => '0069',
				],
				[
					'id' => 'rbb6',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb96/800/800',
						'external' => true,
					],
					'title' => 'Marble',
					'meta' => '0076',
				],
				[
					'id' => 'rbb7',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb97/800/800',
						'external' => true,
					],
					'title' => 'Launch',
					'meta' => '0083',
				],
			],
		],
		'walls' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Walls',
			'description' => 'Which planes of the corridor carry pictures.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
				'ceiling' => 'Ceiling',
				'floor' => 'Floor',
			],
			'inline' => false,
			'multiple' => true,
			'default' => [
				'left',
				'right',
				'ceiling',
				'floor',
			],
		],
		'flow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flow',
			'description' => '`out` brings the run toward you out of the vanishing point.',
			'type' => 'select',
			'options' => [
				'out' => 'Out',
				'in' => 'In',
			],
			'inline' => true,
			'default' => 'out',
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Drift, in corridor widths per second.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.46,
		],
		'tile' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Tile',
			'description' => 'Depth of one frame, in corridor widths.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.46,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'How far down the corridor is dressed, in corridor widths.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3.4,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Seam between neighbouring frames, in corridor widths.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.02,
		],
		'lens' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lens',
			'description' => 'Camera distance, in corridor widths. Smaller is a wider lens.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.82,
		],
		'sway' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sway',
			'description' => 'How far the vanishing point follows the pointer, 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'scrub' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scrub',
			'description' => 'Wheel, drag and arrow keys drive the corridor.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'labels' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Labels',
			'description' => 'Print each picture\'s title and meta on its frame.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Accessible name',
			'description' => 'Read by screen readers. Default: “Picture corridor”.',
			'type' => 'text',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'image' => [
					'type' => 'image',
				],
				'title' => [
					'type' => 'text',
				],
				'meta' => [
					'type' => 'text',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb90/800/800',
						'external' => true,
					],
					'title' => 'Prismatic',
					'meta' => '0034',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb91/800/800',
						'external' => true,
					],
					'title' => 'Ember',
					'meta' => '0041',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb92/800/800',
						'external' => true,
					],
					'title' => 'Portal',
					'meta' => '0048',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb93/800/800',
						'external' => true,
					],
					'title' => 'Ribbon',
					'meta' => '0055',
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb94/800/800',
						'external' => true,
					],
					'title' => 'Celestial',
					'meta' => '0062',
				],
				[
					'id' => 'rbb5',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb95/800/800',
						'external' => true,
					],
					'title' => 'Uplight',
					'meta' => '0069',
				],
				[
					'id' => 'rbb6',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb96/800/800',
						'external' => true,
					],
					'title' => 'Marble',
					'meta' => '0076',
				],
				[
					'id' => 'rbb7',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb97/800/800',
						'external' => true,
					],
					'title' => 'Launch',
					'meta' => '0083',
				],
			],
		],
		'walls' => [
			'kind' => 'select',
			'multiple' => true,
		],
		'flow' => [
			'kind' => 'select',
		],
		'speed' => [
			'kind' => 'number',
		],
		'tile' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'lens' => [
			'kind' => 'number',
		],
		'sway' => [
			'kind' => 'number',
		],
		'scrub' => [
			'kind' => 'bool',
		],
		'labels' => [
			'kind' => 'bool',
		],
		'label' => [
			'kind' => 'text',
		],
	],
	'palette' => [
		'background',
		'foreground',
		'muted-foreground',
		'muted',
	],
	'parts' => [
		[
			'key' => 'captionBar',
			'label' => 'Caption bar',
			'type' => 'surface',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'meta',
			'label' => 'Meta',
			'type' => 'text',
		],
		[
			'key' => 'frame',
			'label' => 'Frame',
			'type' => 'surface',
		],
		[
			'key' => 'image',
			'label' => 'Image',
			'type' => 'surface',
		],
		[
			'key' => 'fog',
			'label' => 'Depth fog',
			'type' => 'surface',
		],
	],
];
