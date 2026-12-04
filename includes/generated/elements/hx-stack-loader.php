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
		'hx_controls' => 'Controls',
		'hx_motion' => 'Motion',
		'hx_style' => 'Style',
		'rbbContent' => 'Content',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'imageSize' => [
			'tab' => 'content',
			'group' => 'hx_controls',
			'label' => 'Image size',
			'description' => 'Scale multiplier for the loader image stack.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.5,
			'max' => 2.5,
			'inline' => true,
			'default' => 1,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Global duration multiplier for the loader animation.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.25,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'fadeOutDuration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Fade out duration',
			'description' => 'Duration of the final image and loader fade-out.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 3,
			'inline' => true,
			'default' => 0.8,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Background color',
			'description' => 'Loader background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#fcfcfc',
			],
		],
		'images' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Images',
			'type' => 'image-gallery',
			'description' => 'Leave empty to show the demo images.',
		],
		'leftText' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Left text',
			'type' => 'text',
			'default' => 'HUMAN THINKERS',
		],
		'rightText' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Right text',
			'type' => 'text',
			'default' => 'DIGITAL MAKERS',
		],
		'caption' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Caption',
			'type' => 'text',
			'default' => 'Hyperiux Vault',
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
	],
	'props' => [
		'imageSize' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'fadeOutDuration' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'images' => [
			'kind' => 'images',
			'demo' => [
				'images' => [
					[
						'url' => 'https://picsum.photos/seed/v01/1600/1200',
					],
					[
						'url' => 'https://picsum.photos/seed/v02/1600/1200',
					],
					[
						'url' => 'https://picsum.photos/seed/v03/1600/1200',
					],
					[
						'url' => 'https://picsum.photos/seed/v04/1600/1200',
					],
					[
						'url' => 'https://picsum.photos/seed/v05/1600/1200',
					],
					[
						'url' => 'https://picsum.photos/seed/v06/1600/1200',
					],
					[
						'url' => 'https://picsum.photos/seed/v07/1600/1200',
					],
				],
			],
		],
		'leftText' => [
			'kind' => 'text',
		],
		'rightText' => [
			'kind' => 'text',
		],
		'caption' => [
			'kind' => 'text',
		],
		'textColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'leftText',
			'label' => 'Left text',
			'type' => 'text',
		],
		[
			'key' => 'rightText',
			'label' => 'Right text',
			'type' => 'text',
		],
		[
			'key' => 'caption',
			'label' => 'Caption',
			'type' => 'text',
		],
		[
			'key' => 'image',
			'label' => 'Images',
			'type' => 'surface',
		],
	],
];
