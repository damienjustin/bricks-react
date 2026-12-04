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
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the blobs.',
			'type' => 'color',
			'inline' => true,
		],
		'cursorBallColor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor ball color',
			'description' => 'Color of the cursor blob. It blends smoothly into any blob it merges with.',
			'type' => 'color',
			'inline' => true,
		],
		'variant' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Variant',
			'description' => 'Filled blobs, a single outline, or an outline with contour rings around it.',
			'type' => 'select',
			'options' => [
				'solid' => 'Solid',
				'outline' => 'Outline',
				'contour' => 'Contour',
			],
			'inline' => true,
			'default' => 'solid',
		],
		'motion' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Motion',
			'description' => 'How the blobs move: orbiting a cluster, drifting across the area, or rising and sinking like a lava lamp.',
			'type' => 'select',
			'options' => [
				'orbit' => 'Orbit',
				'drift' => 'Drift',
				'lava' => 'Lava',
			],
			'inline' => true,
			'default' => 'orbit',
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of the motion.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'animationSize' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation size',
			'description' => 'Size of the world shown in the view. Higher values zoom out and make the blobs smaller.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 30,
		],
		'ballCount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ball count',
			'description' => 'Number of blobs, up to 50.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 15,
		],
		'clumpFactor' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Clump factor',
			'description' => 'How far the blobs travel from the center. Lower values pack them together.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'gooeyness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Gooeyness',
			'description' => 'How far blobs reach toward each other before merging, from 0 to 1. 0.5 is the classic look.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'stickiness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stickiness',
			'description' => 'How strongly merged blobs cling together before the neck between them snaps, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'stretch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stretch',
			'description' => 'How much blobs stretch in the direction they move, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'wobble' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Wobble',
			'description' => 'How much blobs jiggle after stretching or being pushed, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'enableMouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Enable mouse interaction',
			'description' => 'The cursor blob follows the pointer and pushes the others aside. It orbits on its own otherwise.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'cursorBallSize' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor ball size',
			'description' => 'Size of the cursor blob.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'hoverSmoothness' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover smoothness',
			'description' => 'How quickly the cursor blob catches up with the pointer. Lower is smoother.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'clickBurst' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click burst',
			'description' => 'Clicking makes the cursor blob pulse and splash the others outward before they flow back.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lineWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line width',
			'description' => 'Width of the lines in the outline and contour variants, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'rings' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rings',
			'description' => 'Number of contour rings around the outline.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Starts as a single drop that buds into the blobs the first time it comes into view.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'enableTransparency' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Enable transparency',
			'description' => 'Renders on a transparent background instead of black.',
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
		'color' => [
			'kind' => 'color',
		],
		'cursorBallColor' => [
			'kind' => 'color',
		],
		'variant' => [
			'kind' => 'select',
		],
		'motion' => [
			'kind' => 'select',
		],
		'speed' => [
			'kind' => 'number',
		],
		'animationSize' => [
			'kind' => 'number',
		],
		'ballCount' => [
			'kind' => 'number',
		],
		'clumpFactor' => [
			'kind' => 'number',
		],
		'gooeyness' => [
			'kind' => 'number',
		],
		'stickiness' => [
			'kind' => 'number',
		],
		'stretch' => [
			'kind' => 'number',
		],
		'wobble' => [
			'kind' => 'number',
		],
		'enableMouseInteraction' => [
			'kind' => 'bool',
		],
		'cursorBallSize' => [
			'kind' => 'number',
		],
		'hoverSmoothness' => [
			'kind' => 'number',
		],
		'clickBurst' => [
			'kind' => 'bool',
		],
		'lineWidth' => [
			'kind' => 'number',
		],
		'rings' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'enableTransparency' => [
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
