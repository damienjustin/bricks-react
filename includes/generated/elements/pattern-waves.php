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
		'preset' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Preset',
			'description' => 'A complete starting look. Every pattern, wave and light prop below overrides the preset value when you pass it.',
			'type' => 'select',
			'options' => [
				'silk' => 'Silk',
				'ocean' => 'Ocean',
				'pond' => 'Pond',
				'lines' => 'Lines',
				'terminal' => 'Terminal',
				'mesh' => 'Mesh',
			],
			'inline' => true,
			'default' => 'silk',
		],
		'pattern' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pattern',
			'description' => 'The mark that draws the surface. Line traces it as flowing contour lines, glyph uses characters picked by brightness.',
			'type' => 'select',
			'options' => [
				'dot' => 'Dot',
				'square' => 'Square',
				'plus' => 'Plus',
				'line' => 'Line',
				'glyph' => 'Glyph',
			],
			'inline' => true,
		],
		'wave' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wave',
			'description' => 'The shape of the moving surface. Silk is draped fabric folds, swell is rolling parallel waves, ripple is rings travelling in from off screen.',
			'type' => 'select',
			'options' => [
				'silk' => 'Silk',
				'swell' => 'Swell',
				'ripple' => 'Ripple',
			],
			'inline' => true,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'The one color of the pattern. Shadows, midtones and highlights are all derived from it. A color darker than the background prints like ink.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Color behind the pattern. Pass transparent to show the page through.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#120f17',
			],
		],
		'spacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spacing',
			'description' => 'Distance between marks in CSS pixels. Smaller values give a finer print.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'markSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mark size',
			'description' => 'Largest mark as a fraction of the spacing.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'How tall the surface is. Deeper surfaces cast stronger shading and lift the marks along the crests.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'light' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Light',
			'description' => 'Angle of the light across the waves in degrees, from -90 to 90. 0 lights the folds head on, larger values graze them.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'shine' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shine',
			'description' => 'Strength of the glints where the surface catches the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'contrast' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Contrast',
			'description' => 'Spread between the quiet shadows and the lit areas.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the surface moves. 0 freezes it while the cursor keeps working.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the waves. Larger values give broader, calmer forms.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Direction the waves travel in degrees. The light turns with it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Overall opacity of the pattern, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Where the pattern fades into the background. Center keeps the middle calm for a headline, bottom and top fade towards that edge.',
			'type' => 'select',
			'options' => [
				'edges' => 'Edges',
				'center' => 'Center',
				'bottom' => 'Bottom',
				'top' => 'Top',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'edges',
		],
		'fadeSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade size',
			'description' => 'How far the fade reaches, from 0.05 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'characters' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Characters',
			'description' => 'Characters for the glyph pattern, ordered from the lightest to the densest.',
			'type' => 'text',
			'default' => '.:-=+*#%@',
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Lets the cursor disturb the surface. Moving it leaves a wake of ripples that catch the light, a click drops a splash.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'cursorSize' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor size',
			'description' => 'Radius of the patch of surface the cursor pushes, in CSS pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'cursorStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor strength',
			'description' => 'How hard the cursor pushes the surface, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'On mount the marks fade in from the center, then the surface rises and the light sweeps across it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the surface. The cursor ripples keep working.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'preset' => [
			'kind' => 'select',
		],
		'pattern' => [
			'kind' => 'select',
		],
		'wave' => [
			'kind' => 'select',
		],
		'color' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'spacing' => [
			'kind' => 'number',
		],
		'markSize' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'light' => [
			'kind' => 'number',
		],
		'shine' => [
			'kind' => 'number',
		],
		'contrast' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'select',
		],
		'fadeSize' => [
			'kind' => 'number',
		],
		'characters' => [
			'kind' => 'text',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'cursorSize' => [
			'kind' => 'number',
		],
		'cursorStrength' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'paused' => [
			'kind' => 'bool',
		],
	],
];
