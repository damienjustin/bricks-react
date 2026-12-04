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
	],
	'controls' => [
		'image' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'type' => 'image',
		],
		'alt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Alt text',
			'type' => 'text',
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'type' => 'select',
			'options' => [
				'up' => 'From the bottom',
				'down' => 'From the top',
				'left' => 'From the right',
				'right' => 'From the left',
			],
			'inline' => true,
			'default' => 'up',
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration (s)',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0.2,
			'max' => 4,
			'inline' => true,
			'default' => 1.2,
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Delay (s)',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 0,
		],
		'zoom' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Zoom out',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'once' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Only once',
			'description' => 'Unchecked: hides again when scrolled out of view.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'curtain' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color curtain',
			'description' => 'A band of color sweeps in first, then the picture follows it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'curtainColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Curtain color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'ratio' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Aspect ratio',
			'type' => 'select',
			'options' => [
				'16/9' => '16/9',
				'3/2' => '3/2',
				'4/3' => '4/3',
				'1/1' => '1/1',
				'4/5' => '4/5',
				'3/4' => '3/4',
			],
			'inline' => true,
			'default' => '4/3',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 200,
			'inline' => true,
			'default' => 12,
		],
	],
	'props' => [
		'image' => [
			'kind' => 'image',
		],
		'alt' => [
			'kind' => 'text',
		],
		'direction' => [
			'kind' => 'select',
		],
		'duration' => [
			'kind' => 'number',
		],
		'delay' => [
			'kind' => 'number',
		],
		'zoom' => [
			'kind' => 'bool',
		],
		'once' => [
			'kind' => 'bool',
		],
		'curtain' => [
			'kind' => 'bool',
		],
		'curtainColor' => [
			'kind' => 'color',
		],
		'ratio' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'frame',
			'label' => 'Frame',
			'type' => 'surface',
			'selector' => '.ir',
		],
		[
			'key' => 'curtain',
			'label' => 'Curtain',
			'type' => 'surface',
			'selector' => '.ir-curtain',
		],
	],
];
