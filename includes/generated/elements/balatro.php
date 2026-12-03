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
		'color1' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color1',
			'description' => 'Main paint color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#de443b',
			],
		],
		'color2' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color2',
			'description' => 'Second paint color, swirled into the first.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#006bb4',
			],
		],
		'color3' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color3',
			'description' => 'Color of the gaps between the two paints.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#162325',
			],
		],
		'contrast' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Contrast',
			'description' => 'How sharply the paints separate. Lower values blend them into soft washes.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3.5,
		],
		'lighting' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lighting',
			'description' => 'Strength of the glossy highlights on the paint.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'swirl' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Swirl',
			'description' => 'How tightly the paint spirals around the center, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the paint flows. 0 freezes it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'rotationSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation speed',
			'description' => 'Turns the whole swirl continuously. Negative values turn it the other way.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the paint shapes. Higher values zoom in.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'detail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Detail',
			'description' => 'How many times the paint folds over itself, from 1 to 8. Higher values add finer streaks.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'offset__x' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Offset X',
			'type' => 'number',
			'step' => 0.1,
			'default' => 0,
			'inline' => true,
		],
		'offset__y' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Offset Y',
			'type' => 'number',
			'step' => 0.1,
			'default' => 0,
			'inline' => true,
		],
		'pixelSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pixel size',
			'description' => 'Size of the pixels in CSS pixels. 0 renders it smooth.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'crt' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Crt',
			'description' => 'Adds the scanlines and soft edge falloff of an old CRT screen, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'The cursor stirs the paint and steers the swirl.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse strength',
			'description' => 'How strongly the cursor drags the paint along.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'clickSwirl' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click swirl',
			'description' => 'Clicking spins the paint into a whirlpool that slowly unwinds.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'The swirl spins into place on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Lightens the gaps between the paints so it sits on light pages.',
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
		'color1' => [
			'kind' => 'color',
		],
		'color2' => [
			'kind' => 'color',
		],
		'color3' => [
			'kind' => 'color',
		],
		'contrast' => [
			'kind' => 'number',
		],
		'lighting' => [
			'kind' => 'number',
		],
		'swirl' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'rotationSpeed' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'detail' => [
			'kind' => 'number',
		],
		'offset' => [
			'kind' => 'struct',
			'fields' => [
				'x' => 'number',
				'y' => 'number',
			],
			'array' => true,
		],
		'pixelSize' => [
			'kind' => 'number',
		],
		'crt' => [
			'kind' => 'number',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'mouseStrength' => [
			'kind' => 'number',
		],
		'clickSwirl' => [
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
