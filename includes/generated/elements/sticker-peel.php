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
		'imageSrc' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Sticker image',
			'description' => 'Sticker image. Use a PNG with a transparent background so the die-cut outline shows.',
			'type' => 'image',
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Width of the sticker in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'rotate' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rotate',
			'description' => 'Resting rotation of the sticker in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'finish' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Finish',
			'description' => 'Surface of the sticker. Holo turns light areas into foil with rainbow bands and glitter.',
			'type' => 'select',
			'options' => [
				'gloss' => 'Gloss',
				'matte' => 'Matte',
				'holo' => 'Holo',
			],
			'inline' => true,
			'default' => 'gloss',
		],
		'peelBackHoverPct' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Peel on hover (%)',
			'description' => 'How far the sticker peels back on hover, as a percentage of its size.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 100,
			'inline' => true,
			'default' => 25,
		],
		'peelBackActivePct' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Peel while pressed (%)',
			'description' => 'How far the sticker peels back while pressed or dragged.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 100,
			'inline' => true,
			'default' => 40,
		],
		'peelDirection' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Peel direction',
			'description' => 'Edge that peels, in degrees clockwise from the top. With followPointer it is used when the cursor is near the middle.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'followPointer' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Follow pointer',
			'description' => 'Peels the edge or corner nearest the cursor, and the edge you grab while dragging.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'curlRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'CURL radius',
			'description' => 'Radius of the curl where the sticker bends, in pixels. Larger values feel like thicker vinyl.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'backColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Back color',
			'description' => 'Color of the back of the sticker, seen on the peeled part.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#d4d4d8',
			],
		],
		'lightingIntensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Lighting intensity',
			'description' => 'Strength of the highlights that follow the cursor, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'shadowIntensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow intensity',
			'description' => 'Strength of the shadows under the sticker and the peeled part, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Lets the sticker be picked up, dragged and thrown around its parent.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'swing' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Swing',
			'description' => 'How much the sticker swings around the point you hold while dragging, from 0 to 3.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'friction' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Friction',
			'description' => 'How quickly a thrown sticker slides to a stop, from 0 (ice) to 1 (felt).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How much of its speed a thrown sticker keeps when it hits the edge of its parent.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Drops the sticker onto the surface on mount and smooths its corner down.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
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
		'imageSrc' => [
			'kind' => 'image',
			'fallback' => 'https://picsum.photos/seed/rbb43/800/800',
		],
		'width' => [
			'kind' => 'number',
		],
		'rotate' => [
			'kind' => 'number',
		],
		'finish' => [
			'kind' => 'select',
		],
		'peelBackHoverPct' => [
			'kind' => 'number',
		],
		'peelBackActivePct' => [
			'kind' => 'number',
		],
		'peelDirection' => [
			'kind' => 'number',
		],
		'followPointer' => [
			'kind' => 'bool',
		],
		'curlRadius' => [
			'kind' => 'number',
		],
		'backColor' => [
			'kind' => 'color',
		],
		'lightingIntensity' => [
			'kind' => 'number',
		],
		'shadowIntensity' => [
			'kind' => 'number',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'swing' => [
			'kind' => 'number',
		],
		'friction' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
