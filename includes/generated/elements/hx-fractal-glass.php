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
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'stripesFrequency' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stripes frequency',
			'description' => 'Controls how many refractive glass strips are rendered.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'glassStrength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glass strength',
			'description' => 'Controls the intensity of the strip refraction.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'glassSmoothness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glass smoothness',
			'description' => 'Controls how smoothly neighboring refraction samples blend.',
			'type' => 'number',
			'step' => 0.001,
			'inline' => true,
			'default' => 0.014,
		],
		'parallaxStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax strength',
			'description' => 'Controls pointer-reactive horizontal parallax.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.15,
		],
		'distortionMultiplier' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Distortion multiplier',
			'description' => 'Amplifies parallax around distorted stripe regions.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'edgePadding' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Edge padding',
			'description' => 'Softens distortion near the media edges.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.12,
		],
		'imageSrc' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'description' => 'Image URL refracted through the glass strips (needs CORS).',
			'type' => 'image',
			'default' => [
				'url' => 'https://picsum.photos/seed/h13/1600/1200',
				'external' => true,
			],
		],
		'videoSrc' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Video URL',
			'type' => 'text',
		],
		'mediaType' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Media type',
			'type' => 'select',
			'options' => [
				'image' => 'Image',
				'video' => 'Video',
			],
			'inline' => true,
			'default' => 'image',
		],
	],
	'props' => [
		'stripesFrequency' => [
			'kind' => 'number',
		],
		'glassStrength' => [
			'kind' => 'number',
		],
		'glassSmoothness' => [
			'kind' => 'number',
		],
		'parallaxStrength' => [
			'kind' => 'number',
		],
		'distortionMultiplier' => [
			'kind' => 'number',
		],
		'edgePadding' => [
			'kind' => 'number',
		],
		'imageSrc' => [
			'kind' => 'image',
		],
		'videoSrc' => [
			'kind' => 'text',
		],
		'mediaType' => [
			'kind' => 'select',
		],
	],
];
