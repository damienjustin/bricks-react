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
		'src' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo (SVG or PNG)',
			'description' => 'Any image URL. SVGs and transparent PNGs are traced by their alpha, opaque images by keying out their backdrop colour.',
			'type' => 'image',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Colour of the hot core of every strand.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ecc7ff',
			],
		],
		'glowColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow color',
			'description' => 'Colour of the glow around the strands, the bloom and the interior fill.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ad6dff',
			],
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the logo as a fraction of the container. The glow and arcs extend beyond it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.7,
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'Overall brightness of the effect.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Strength of the halo around strands and the soft bloom around the shape.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Width of the main strand, in px. Satellite strands are thinner, and every strand swells and thins as it flows.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'strands' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Strands',
			'description' => 'Number of filaments tracing the outline, from 1 to 6. Extra strands come and go along the edge.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 4,
		],
		'bend' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bend',
			'description' => 'How far the strands sway and ripple away from the outline. The main strand stays closest.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'crackle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Crackle',
			'description' => 'Size of the fine crinkle along every strand and arc.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'arcs' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Arcs',
			'description' => 'How often short arcs leap off the edge and land further along it. 0 turns them off.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1,
		],
		'flicker' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flicker',
			'description' => 'How much the whole effect pulses and each strand shimmers in brightness.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'fill' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fill',
			'description' => 'Translucent glow inside the shape, brightest near its edges.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Animation speed. 0 freezes the current frame.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.5,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Turn on pointer interactions. Hovering charges the lightning around the cursor, and a click sends a ripple through it with a burst of arcs.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'cursorIntensity' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor intensity',
			'description' => 'How strongly the lightning charges up around the cursor. 0 turns the hover charge off.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.75,
		],
		'cursorRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor radius',
			'description' => 'Radius of the charged area around the cursor, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'The background the logo sits on. Dark renders the lightning as emitted light. Light renders crisp electric ink with a white-hot core and a lighter fill.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
	],
	'props' => [
		'src' => [
			'kind' => 'image',
		],
		'color' => [
			'kind' => 'color',
		],
		'glowColor' => [
			'kind' => 'color',
		],
		'scale' => [
			'kind' => 'number',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'strands' => [
			'kind' => 'number',
		],
		'bend' => [
			'kind' => 'number',
		],
		'crackle' => [
			'kind' => 'number',
		],
		'arcs' => [
			'kind' => 'number',
		],
		'flicker' => [
			'kind' => 'number',
		],
		'fill' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'cursorIntensity' => [
			'kind' => 'number',
		],
		'cursorRadius' => [
			'kind' => 'number',
		],
		'theme' => [
			'kind' => 'select',
		],
	],
];
