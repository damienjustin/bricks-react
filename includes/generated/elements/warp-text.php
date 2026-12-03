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
			'description' => 'The headline text rendered into the WebGL texture. Use \\n for line breaks.',
			'type' => 'text',
			'default' => 'Bend the moment',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Text fill color before the glass refraction pass. Follows the surrounding text color by default.',
			'type' => 'color',
			'inline' => true,
		],
		'warpStrength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Warp strength',
			'description' => 'Amount of ambient glass distortion at rest.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.08,
		],
		'warpScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Warp scale',
			'description' => 'Size of the moving distortion cells.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.7,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of the ambient undulation.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.55,
		],
		'lens' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lens',
			'description' => 'How the cursor bends the text: magnify it, pull it inward or twist it around the pointer.',
			'type' => 'select',
			'options' => [
				'bulge' => 'Bulge',
				'pinch' => 'Pinch',
				'swirl' => 'Swirl',
			],
			'inline' => true,
			'default' => 'bulge',
		],
		'pointerInfluence' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pointer influence',
			'description' => 'Radius of the cursor lensing area.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.42,
		],
		'pointerStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pointer strength',
			'description' => 'Strength of cursor-driven bending and magnification.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.38,
		],
		'idleDrift' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle drift',
			'description' => 'How strongly the lens keeps wandering over the text while the cursor is away, from 0 (it fades out) to 1 (a full-strength lens roaming across the words).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'chromatic' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Chromatic',
			'description' => 'Color fringing inside the lens and click ripples, like light splitting through real glass. 0 is off, 1 is strong.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'refraction' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Refraction',
			'description' => 'Subtle RGB channel split for the glass edge.',
			'type' => 'number',
			'step' => 0.001,
			'inline' => true,
			'default' => 0.018,
		],
		'ripple' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ripple',
			'description' => 'Adds a soft ripple to the pointer lens.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'clickRipple' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click ripple',
			'description' => 'Clicking sends a shockwave ring through the text that bends the letters as it passes and fades out.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Fades the text in from a strong warp that settles once it first comes into view.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Canvas raster font size. Numbers are pixels. The text shrinks to fit the container. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '116',
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Font weight used when rasterising the text texture. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '800',
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'Font family used when rasterising the text texture.',
			'type' => 'text',
			'default' => 'inherit',
		],
		'letterSpacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Letter spacing',
			'description' => 'Tracking applied while drawing the text into the texture. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '-0.06',
		],
		'lineHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line height',
			'description' => 'Line height for multi-line text. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '0.9',
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'color' => [
			'kind' => 'color',
		],
		'warpStrength' => [
			'kind' => 'number',
		],
		'warpScale' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'lens' => [
			'kind' => 'select',
		],
		'pointerInfluence' => [
			'kind' => 'number',
		],
		'pointerStrength' => [
			'kind' => 'number',
		],
		'idleDrift' => [
			'kind' => 'number',
		],
		'chromatic' => [
			'kind' => 'number',
		],
		'refraction' => [
			'kind' => 'number',
		],
		'ripple' => [
			'kind' => 'bool',
		],
		'clickRipple' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'fontSize' => [
			'kind' => 'smart',
		],
		'fontWeight' => [
			'kind' => 'smart',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
		'letterSpacing' => [
			'kind' => 'smart',
		],
		'lineHeight' => [
			'kind' => 'smart',
		],
	],
];
