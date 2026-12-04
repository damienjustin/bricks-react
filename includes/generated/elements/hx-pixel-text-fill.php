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
		'hx_motion' => 'Motion',
		'hx_colors' => 'Colors',
		'hx_type' => 'Type',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
	],
	'controls' => [
		'direction' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Direction',
			'description' => 'Fill direction.',
			'type' => 'select',
			'options' => [
				'up' => 'Up',
				'down' => 'Down',
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'up',
		],
		'pixelSize' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Pixel size',
			'description' => 'Pixel cell size used by the dither edge.',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 12,
			'inline' => true,
			'default' => 3,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Stagger',
			'description' => 'Character stagger window for the fill head.',
			'type' => 'number',
			'step' => 1,
			'min' => 2,
			'max' => 32,
			'inline' => true,
			'default' => 32,
		],
		'bandFraction' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Band fraction',
			'description' => 'Soft pixel band width as a fraction of each glyph.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.35,
			'max' => 3,
			'inline' => true,
			'default' => 1.15,
		],
		'effectWidth' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Effect width',
			'description' => 'Pixelated fill band width multiplier.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.5,
			'max' => 4,
			'inline' => true,
			'default' => 1.4,
		],
		'settleBlend' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Settle blend',
			'description' => 'How early the final text color blends in behind the pixel edge.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0.45,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Text color',
			'description' => 'Final text color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'primaryColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Primary color',
			'description' => 'Pixel dither edge color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5f00',
			],
		],
		'dimColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Dim color',
			'description' => 'Initial dim text color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#272727',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Background color',
			'description' => 'Section background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#101113',
			],
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Font size',
			'description' => 'Font size in vw units.',
			'type' => 'number',
			'step' => 0.25,
			'min' => 3,
			'max' => 12,
			'inline' => true,
			'default' => 3.2,
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Font weight',
			'description' => 'Font weight.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 500,
		],
		'lineHeight' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Line height',
			'description' => 'Text line height.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.9,
			'max' => 1.6,
			'inline' => true,
			'default' => 1.18,
		],
		'textAlign' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Text align',
			'description' => 'Text alignment.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'center' => 'Center',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'center',
		],
		'maxWidth' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Max width',
			'description' => 'Text wrapper width as a percentage of the section.',
			'type' => 'number',
			'step' => 1,
			'min' => 40,
			'max' => 100,
			'inline' => true,
			'default' => 80,
		],
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'Text drawn and filled on canvas; \\n forces line breaks.',
			'type' => 'textarea',
			'default' => 'Build with calm motion.
Keep the rhythm crisp and clear.
Make each screen feel alive.
Let every detail guide focus.',
		],
		'sectionHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Section height',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 250,
		],
		'start' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Start',
			'type' => 'text',
			'default' => 'top top',
		],
		'end' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'End',
			'type' => 'text',
			'default' => 'bottom bottom',
		],
	],
	'props' => [
		'direction' => [
			'kind' => 'select',
		],
		'pixelSize' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'bandFraction' => [
			'kind' => 'number',
		],
		'effectWidth' => [
			'kind' => 'number',
		],
		'settleBlend' => [
			'kind' => 'number',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'primaryColor' => [
			'kind' => 'color',
		],
		'dimColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'fontWeight' => [
			'kind' => 'number',
		],
		'lineHeight' => [
			'kind' => 'number',
		],
		'textAlign' => [
			'kind' => 'select',
		],
		'maxWidth' => [
			'kind' => 'number',
		],
		'text' => [
			'kind' => 'textarea',
		],
		'sectionHeight' => [
			'kind' => 'number',
		],
		'start' => [
			'kind' => 'text',
		],
		'end' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Text font',
			'type' => 'text',
		],
	],
];
