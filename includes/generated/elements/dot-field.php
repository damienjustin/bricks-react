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
		'dotRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dot radius',
			'description' => 'Radius of each dot in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'dotSpacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dot spacing',
			'description' => 'Gap between neighbouring dots in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'pattern' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pattern',
			'description' => 'How the dots are laid out: square rows, offset honeycomb rows, a sunflower spiral or a loose scatter.',
			'type' => 'select',
			'options' => [
				'grid' => 'Grid',
				'hex' => 'Hex',
				'spiral' => 'Spiral',
				'scatter' => 'Scatter',
			],
			'inline' => true,
			'default' => 'grid',
		],
		'gradientFrom' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gradient from',
			'description' => 'Color the gradient starts from.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#5227ff',
			],
		],
		'gradientTo' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gradient to',
			'description' => 'Color the gradient ends on.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff9ffc',
			],
		],
		'gradientAngle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Gradient angle',
			'description' => 'Direction of the gradient in degrees, the same as CSS linear-gradient.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 135,
		],
		'cursorRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor radius',
			'description' => 'Radius of the lens that follows the cursor, in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 240,
		],
		'bulgeStrength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Bulge strength',
			'description' => 'How much the lens magnifies the dots under it, from -1 to 1. Negative values pinch them inward.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'twist' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Twist',
			'description' => 'Swirls the dots around the cursor by this many degrees. Negative values swirl the other way.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'glowColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow color',
			'description' => 'Color the dots inside the glow light up to.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'glowRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow radius',
			'description' => 'Radius of the glow around the cursor, in pixels. 0 turns it off.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 160,
		],
		'glowIntensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow intensity',
			'description' => 'How strongly the dots inside the glow light up and bloom.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'baseOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Base opacity',
			'description' => 'Opacity of the dots outside the glow, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.55,
		],
		'waveAmplitude' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wave amplitude',
			'description' => 'How far the dots drift in a slow rolling wave, in pixels. 0 keeps the field still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'sparkle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sparkle',
			'description' => 'A few dots at a time softly grow and brighten, like stars twinkling.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the wave and the sparkles animate.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'The lens follows the cursor or finger. Turn off for a purely ambient background.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'holdToZoom' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hold to zoom',
			'description' => 'Pressing and holding deepens the lens to look closer.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'The field pulls into focus on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Prints the dots as ink so they stay crisp on light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Overall opacity, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'maxDevicePixelRatio' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max device pixel ratio',
			'description' => 'Highest pixel ratio the canvas renders at.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
	],
	'props' => [
		'dotRadius' => [
			'kind' => 'number',
		],
		'dotSpacing' => [
			'kind' => 'number',
		],
		'pattern' => [
			'kind' => 'select',
		],
		'gradientFrom' => [
			'kind' => 'color',
		],
		'gradientTo' => [
			'kind' => 'color',
		],
		'gradientAngle' => [
			'kind' => 'number',
		],
		'cursorRadius' => [
			'kind' => 'number',
		],
		'bulgeStrength' => [
			'kind' => 'number',
		],
		'twist' => [
			'kind' => 'number',
		],
		'glowColor' => [
			'kind' => 'color',
		],
		'glowRadius' => [
			'kind' => 'number',
		],
		'glowIntensity' => [
			'kind' => 'number',
		],
		'baseOpacity' => [
			'kind' => 'number',
		],
		'waveAmplitude' => [
			'kind' => 'number',
		],
		'sparkle' => [
			'kind' => 'bool',
		],
		'speed' => [
			'kind' => 'number',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'holdToZoom' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'maxDevicePixelRatio' => [
			'kind' => 'number',
		],
	],
];
