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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Strength of the grain, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Size of each grain in CSS pixels. 0.5 is one device pixel on retina screens.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'fps' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Frames per second',
			'description' => 'How many times per second the grain changes. 0 keeps it still, like a paper texture.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 24,
		],
		'blendMode' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Blend mode',
			'description' => 'How the grain mixes with what is underneath. Overlay and soft light add texture without graying the image.',
			'type' => 'select',
			'options' => [
				'normal' => 'Normal',
				'overlay' => 'Overlay',
				'soft-light' => 'Soft light',
				'multiply' => 'Multiply',
				'screen' => 'Screen',
				'difference' => 'Difference',
			],
			'inline' => true,
			'default' => 'overlay',
		],
		'contrast' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Contrast',
			'description' => 'From soft, fine grain at 0 to harsh, punchy grain at 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'dust' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dust',
			'description' => 'Specks, hairs and fibers that flicker over the frame like dust on a film print, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'scratches' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scratches',
			'description' => 'How often thin vertical scratches run down the frame for a few seconds, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'colored' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Colored',
			'description' => 'Uses colored grain instead of gray.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'scanlines' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scanlines',
			'description' => 'Adds rolling horizontal lines, like an old screen, from 0 to 1.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 0,
		],
		'flicker' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flicker',
			'description' => 'Makes the grain strength jump a little every frame, like a film projector.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'fixed' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fixed',
			'description' => 'Covers the whole viewport instead of the nearest positioned parent.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'zIndex' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stacking order (z-index)',
			'description' => 'Stacking order of the overlay.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
		],
	],
	'props' => [
		'opacity' => [
			'kind' => 'number',
		],
		'size' => [
			'kind' => 'number',
		],
		'fps' => [
			'kind' => 'number',
		],
		'blendMode' => [
			'kind' => 'select',
		],
		'contrast' => [
			'kind' => 'number',
		],
		'dust' => [
			'kind' => 'number',
		],
		'scratches' => [
			'kind' => 'number',
		],
		'colored' => [
			'kind' => 'bool',
		],
		'scanlines' => [
			'kind' => 'number',
		],
		'flicker' => [
			'kind' => 'number',
		],
		'fixed' => [
			'kind' => 'bool',
		],
		'zIndex' => [
			'kind' => 'number',
		],
	],
];
