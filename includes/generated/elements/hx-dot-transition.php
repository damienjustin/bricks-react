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
		'hx_grid' => 'Grid',
		'hx_timing' => 'Timing',
		'hx_layout' => 'Layout',
		'hx_colors' => 'Colors',
		'rbbContent' => 'Content',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'spacing' => [
			'tab' => 'content',
			'group' => 'hx_grid',
			'label' => 'Spacing',
			'description' => 'Distance between grid cells, in px.',
			'type' => 'number',
			'step' => 1,
			'min' => 10,
			'max' => 60,
			'inline' => true,
			'default' => 26,
		],
		'dotSize' => [
			'tab' => 'content',
			'group' => 'hx_grid',
			'label' => 'Dot size',
			'description' => 'Resting dot size, in px.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 1,
			'max' => 8,
			'inline' => true,
			'default' => 2.4,
		],
		'maxDotSize' => [
			'tab' => 'content',
			'group' => 'hx_grid',
			'label' => 'Max dot size',
			'description' => 'Fully "on" dot size, in px.',
			'type' => 'number',
			'step' => 0.5,
			'min' => 4,
			'max' => 24,
			'inline' => true,
			'default' => 10,
		],
		'growDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Grow duration',
			'description' => 'Seconds for a shape to grow in from the resting grid.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0.2,
			'max' => 4,
			'inline' => true,
			'default' => 1.8,
		],
		'holdDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Hold duration',
			'description' => 'Seconds a fully formed shape holds before shrinking away.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 0.05,
		],
		'shrinkDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Shrink duration',
			'description' => 'Seconds for a shape to shrink back down to the resting grid.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0.2,
			'max' => 4,
			'inline' => true,
			'default' => 1.8,
		],
		'gapDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Gap duration',
			'description' => 'Seconds of plain resting grid between shrink and the next grow.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 0.2,
		],
		'revealAnchor' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Reveal anchor',
			'description' => 'Where shapes grow from / collapse into, as a fraction of height (0 = top, 1 = bottom).',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0.5,
		],
		'dotColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Dot color',
			'description' => 'Hex color used for the dots.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Background color',
			'description' => 'Background color behind the dot grid.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'images' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Images',
			'description' => 'White shapes on a transparent background, drawn one after another. They replace the word.',
			'type' => 'image-gallery',
		],
		'word' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Word',
			'description' => 'Letters drawn one after another while no images are set.',
			'type' => 'text',
			'default' => 'HYPERIUX',
		],
	],
	'props' => [
		'spacing' => [
			'kind' => 'number',
		],
		'dotSize' => [
			'kind' => 'number',
		],
		'maxDotSize' => [
			'kind' => 'number',
		],
		'growDuration' => [
			'kind' => 'number',
		],
		'holdDuration' => [
			'kind' => 'number',
		],
		'shrinkDuration' => [
			'kind' => 'number',
		],
		'gapDuration' => [
			'kind' => 'number',
		],
		'revealAnchor' => [
			'kind' => 'number',
		],
		'dotColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'images' => [
			'kind' => 'images',
		],
		'word' => [
			'kind' => 'text',
		],
	],
];
