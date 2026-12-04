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
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'Optional text carved out of the field. Cells under the glyphs stay empty and the waves flow around them.',
			'type' => 'text',
			'default' => '</>',
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'CSS font family used to draw the text cutout.',
			'type' => 'textarea',
			'default' => 'Geist, "Geist Sans", system-ui, sans-serif',
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Font weight of the text cutout. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '500',
		],
		'textSize' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text size',
			'description' => 'Text height as a fraction of the container height. Long text shrinks to fit the width.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'shapes' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shapes',
			'description' => '\'mixed\' draws dark bands as triangles, mid bands as circles and bright bands as squares. \'squares\', \'circles\' or \'triangles\' use one glyph and vary its size per band instead.',
			'type' => 'text',
			'default' => 'mixed',
		],
		'cellSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Cell size',
			'description' => 'Size of one grid cell in CSS pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'dotSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dot size',
			'description' => 'Glyph size as a fraction of the cell.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.75,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Glyph color. One flat color for the whole field.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#929292',
			],
		],
		'hoverColor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover color',
			'description' => 'Color the glyphs step towards inside a splash.',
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
			'description' => 'Background color behind the glyphs.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#120f17',
			],
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the wave bands morph over time. 0 freezes them.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the wave bands. Larger values give broader, calmer swells.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'contrast' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Contrast',
			'description' => 'How sharply the field is cut into its three bands.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Shifts the balance between dark, mid and bright bands.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'flow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flow',
			'description' => 'Drift speed of the field in cells per second. 0 evolves in place.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Drift direction in degrees, used when flow is above 0.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Strength of the radial fade into the background towards the edges. 0 disables it.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Lets the cursor splash into the field, sending ripples that cycle the glyphs and light them up.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'splashRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Splash radius',
			'description' => 'Size of a cursor splash in CSS pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'splashStrength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Splash strength',
			'description' => 'How much energy a splash drops in. Higher values throw wider, brighter ripples.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Bloom on lit glyphs. 0 disables the glow pass entirely.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Plays a spawn animation on mount: the shapes pop in along a wave that travels from the centre to the corners.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'introDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro duration',
			'description' => 'Length of the intro wave in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.6,
		],
		'introKey' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro key',
			'description' => 'Change this value to replay the intro wave without remounting. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '0',
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the wave motion. Splashes keep working.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
		'fontWeight' => [
			'kind' => 'smart',
		],
		'textSize' => [
			'kind' => 'number',
		],
		'shapes' => [
			'kind' => 'text',
		],
		'cellSize' => [
			'kind' => 'number',
		],
		'dotSize' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
		'hoverColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'speed' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'contrast' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'flow' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'number',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'splashRadius' => [
			'kind' => 'number',
		],
		'splashStrength' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'introDuration' => [
			'kind' => 'number',
		],
		'introKey' => [
			'kind' => 'smart',
		],
		'paused' => [
			'kind' => 'bool',
		],
	],
];
