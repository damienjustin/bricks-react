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
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Neon colors. Every column and row of glyphs picks one of them, up to 8.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'color' => [
					'label' => 'Color',
					'type' => 'color',
				],
				'label' => [
					'label' => 'Name (optional)',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'color' => [
						'hex' => '#a6f3fa',
					],
					'label' => '#a6f3fa',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#ea6fe0',
					],
					'label' => '#ea6fe0',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#6fd6f7',
					],
					'label' => '#6fd6f7',
				],
				[
					'id' => 'rbb3',
					'color' => [
						'hex' => '#d351b6',
					],
					'label' => '#d351b6',
				],
				[
					'id' => 'rbb4',
					'color' => [
						'hex' => '#5aaef0',
					],
					'label' => '#5aaef0',
				],
			],
		],
		'characters' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Characters',
			'description' => 'Characters the glyphs are drawn from.',
			'type' => 'textarea',
			'default' => 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789#$%&*+=<>?!',
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'Font used to draw the glyphs. A monospace font keeps them aligned in the grid.',
			'type' => 'text',
			'default' => '"Geist Mono", ui-monospace, ...',
		],
		'cellSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Cell size',
			'description' => 'Size of each glyph cell in pixels, before perspective.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'How many layers of glyphs the plane holds. 1 makes it a single flat sheet.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'How far the top of the plane leans away, in degrees. 0 keeps it flat, around 60 lays it down like a floor.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 25,
		],
		'turn' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Turn',
			'description' => 'How far the plane turns to the side, in degrees, like a wall running into the distance.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'Rotation of the glyph grid within the plane, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Perspective',
			'description' => 'Field of view in degrees. Higher values exaggerate the depth of a tilted or turned plane.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 60,
		],
		'sway' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sway',
			'description' => 'How much the plane slowly sways, so its layers drift past each other.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of the floating glyphs.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.15,
		],
		'density' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Density',
			'description' => 'Share of the plane filled with glyphs at any moment.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'trails' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Trails',
			'description' => 'Motion blur on the drifting glyphs.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Strength of the bloom around the glyphs.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.75,
		],
		'flicker' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flicker',
			'description' => 'How often glyphs flash white-hot.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'scramble' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scramble',
			'description' => 'How fast the characters change.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Overall brightness of the glyphs.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Fades the edges into the page, splitting the colors slightly as they go.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.75,
		],
		'aberration' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aberration',
			'description' => 'How far the red and blue split apart toward the faded edges.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'variation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Variation',
			'description' => 'Picks a different arrangement of columns, rows and colors.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Opacity of the whole effect.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Lights the glyphs up from the center outward when the effect first appears.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'Wakes up scrambling glyphs around the cursor.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'burstOnClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Burst on click',
			'description' => 'Sends a ring of bright, scrambling glyphs out from wherever you click.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Draws the glyphs as colored ink for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the animation.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'dpr' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dpr',
			'description' => 'Maximum device pixel ratio, capped at 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
	],
	'props' => [
		'colors' => [
			'kind' => 'colors',
		],
		'characters' => [
			'kind' => 'text',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
		'cellSize' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'turn' => [
			'kind' => 'number',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'sway' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'density' => [
			'kind' => 'number',
		],
		'trails' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'flicker' => [
			'kind' => 'number',
		],
		'scramble' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'number',
		],
		'aberration' => [
			'kind' => 'number',
		],
		'variation' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'burstOnClick' => [
			'kind' => 'bool',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'paused' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
