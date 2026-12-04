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
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'gridSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grid size',
			'description' => 'Number of pixels across the longer side.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'trailSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Trail size',
			'description' => 'Radius of the trail brush, as a fraction of the longer side.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'maxAge' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max age',
			'description' => 'How long each part of the trail lasts, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 500,
		],
		'interpolate' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Interpolate',
			'description' => 'How many in-between points fill gaps on fast moves. Higher is smoother.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Pixel color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a855f7',
			],
		],
		'trailColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Trail color',
			'description' => 'A second color the trail shifts to as it ages. Leave it out for a single color.',
			'type' => 'color',
			'inline' => true,
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Shape of each pixel when goo is off.',
			'type' => 'select',
			'options' => [
				'square' => 'Square',
				'circle' => 'Circle',
				'diamond' => 'Diamond',
			],
			'inline' => true,
			'default' => 'square',
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between pixels, as a fraction of a pixel. With goo on it draws fine seams between them.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.08,
		],
		'decay' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Decay',
			'description' => 'How pixels disappear: fading out, shrinking away or dropping out in a dither pattern.',
			'type' => 'select',
			'options' => [
				'fade' => 'Fade',
				'shrink' => 'Shrink',
				'dither' => 'Dither',
			],
			'inline' => true,
			'default' => 'fade',
		],
		'flow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flow',
			'description' => 'How much the trail keeps drifting in the direction the cursor moved, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'gravity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Gravity',
			'description' => 'Makes the trail sag down as it fades. Negative values make it rise, from -1 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'sparkle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sparkle',
			'description' => 'Makes fading pixels flicker, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'shine' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shine',
			'description' => 'Glossy light on the pixels: bevels on every step, a brighter core and highlights, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'A soft glow around the trail, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'clickBurst' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click burst',
			'description' => 'Clicking splashes a ring of trail out from the cursor.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'imageSrc' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'description' => 'An image the trail reveals. Each pixel takes the color of the image beneath it.',
			'type' => 'image',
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
		'trailSize' => [
			'kind' => 'number',
		],
		'maxAge' => [
			'kind' => 'number',
		],
		'interpolate' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
		'trailColor' => [
			'kind' => 'color',
		],
		'shape' => [
			'kind' => 'select',
		],
		'gap' => [
			'kind' => 'number',
		],
		'decay' => [
			'kind' => 'select',
		],
		'flow' => [
			'kind' => 'number',
		],
		'gravity' => [
			'kind' => 'number',
		],
		'sparkle' => [
			'kind' => 'number',
		],
		'shine' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'clickBurst' => [
			'kind' => 'bool',
		],
		'imageSrc' => [
			'kind' => 'image',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
