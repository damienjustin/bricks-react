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
		'gridSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grid size',
			'description' => 'Number of cubes on each side of the grid.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between cubes, as a fraction of a cell.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.18,
		],
		'faceColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Face color',
			'description' => 'Color of the cube faces. Match it to your page background for a clean cut-out look.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#120f17',
			],
		],
		'edgeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Edge color',
			'description' => 'Color of the cube outlines.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'edgeWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Edge width',
			'description' => 'Width of the outlines in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'edgeStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Edge style',
			'description' => 'How the cube outlines are drawn.',
			'type' => 'select',
			'options' => [
				'solid' => 'Solid',
				'dashed' => 'Dashed',
				'dotted' => 'Dotted',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'solid',
		],
		'faceOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Face opacity',
			'description' => 'Opacity of the faces, from 0 for see-through wireframes to 1 for solid cubes.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'shading' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shading',
			'description' => 'How much the sides of turned cubes pick up light, so they read as solid 3D shapes.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'maxAngle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max angle',
			'description' => 'How far cubes turn to face the cursor, in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 45,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'How far the cursor reaches, in cubes.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How quickly cubes respond.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How much cubes overshoot and wobble as they settle, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'brush' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Brush',
			'description' => 'How strongly fast cursor sweeps spin the cubes they pass over.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Perspective',
			'description' => 'Camera perspective, from 0 for a flat front view to 1 for strong depth.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'autoAnimate' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Auto animate',
			'description' => 'Drifts a gentle wave across the grid while the cursor is away.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'rippleOnClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Ripple on click',
			'description' => 'Clicking sends a ripple through the cubes that lights up their edges.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'rippleColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ripple color',
			'description' => 'Color the ripple lights the cubes with.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'rippleSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ripple speed',
			'description' => 'Speed of the ripple.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Cubes tumble into place from the center on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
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
			'label' => 'Pixel ratio',
			'description' => 'Resolution of the canvas. Leave empty to follow the screen (capped for speed).',
			'type' => 'number',
			'step' => 0.25,
			'min' => 0.5,
			'max' => 3,
			'inline' => true,
		],
	],
	'props' => [
		'gridSize' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'faceColor' => [
			'kind' => 'color',
		],
		'edgeColor' => [
			'kind' => 'color',
		],
		'edgeWidth' => [
			'kind' => 'number',
		],
		'edgeStyle' => [
			'kind' => 'select',
		],
		'faceOpacity' => [
			'kind' => 'number',
		],
		'shading' => [
			'kind' => 'number',
		],
		'maxAngle' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'brush' => [
			'kind' => 'number',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'autoAnimate' => [
			'kind' => 'bool',
		],
		'rippleOnClick' => [
			'kind' => 'bool',
		],
		'rippleColor' => [
			'kind' => 'color',
		],
		'rippleSpeed' => [
			'kind' => 'number',
		],
		'intro' => [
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
