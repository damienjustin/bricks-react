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
			'description' => 'Tiles to display. Each item has { image, title?, href? }.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'title' => [
					'label' => 'Title (alt text)',
					'type' => 'text',
				],
				'href' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'sameTab' => [
					'label' => 'Open the link in the same tab',
					'type' => 'checkbox',
				],
			],
		],
		'columns' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Columns',
			'description' => 'Number of drifting columns.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 5,
		],
		'tileWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tile width',
			'description' => 'Width of each tile in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'tileHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tile height',
			'description' => 'Height of each tile in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 132,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Spacing between tiles and columns in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 18,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of each tile in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Perspective pitch of the wall (rotateX, degrees).',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'turn' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Turn',
			'description' => 'Perspective yaw of the wall (rotateY, degrees).',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => -14,
		],
		'roll' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Roll',
			'description' => 'In-plane rotation of the wall (rotateZ, degrees).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Perspective',
			'description' => 'Perspective distance in pixels — smaller is more dramatic.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1200,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'How far the wall sits back from the viewer in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 120,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Base drift speed in pixels per second.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 42,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Primary drift direction; columns alternate around it.',
			'type' => 'select',
			'options' => [
				'up' => 'Up',
				'down' => 'Down',
			],
			'inline' => true,
			'default' => 'up',
		],
		'variance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Variance',
			'description' => 'How much column speeds differ from each other (0–1).',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.45,
		],
		'parallax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax',
			'description' => 'Pointer-follow tilt strength (0 disables it).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Pause the whole wall while the pointer is over it.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'lift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lift',
			'description' => 'How far a hovered tile lifts toward the viewer in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 64,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Strength of the edge and depth dissolve (0–1).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'dim' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dim',
			'description' => 'Resting opacity of unhovered tiles (0–1).',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.55,
		],
		'grayscale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grayscale',
			'description' => 'Desaturate resting tiles; hover restores colour.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'overlayColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Overlay color',
			'description' => 'Tint laid over resting tiles, cleared on hover.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#060010',
			],
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aria label',
			'type' => 'text',
			'default' => 'Drifting wall of tiles',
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
				'href' => [
					'type' => 'link',
				],
				'sameTab' => [
					'type' => 'checkbox',
				],
			],
		],
		'columns' => [
			'kind' => 'number',
		],
		'tileWidth' => [
			'kind' => 'number',
		],
		'tileHeight' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'turn' => [
			'kind' => 'number',
		],
		'roll' => [
			'kind' => 'number',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'variance' => [
			'kind' => 'number',
		],
		'parallax' => [
			'kind' => 'number',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
		'lift' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'number',
		],
		'dim' => [
			'kind' => 'number',
		],
		'grayscale' => [
			'kind' => 'bool',
		],
		'overlayColor' => [
			'kind' => 'color',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'tile',
			'label' => 'Tiles',
			'type' => 'box',
			'selector' => '.drift-wall__inner',
		],
	],
];
