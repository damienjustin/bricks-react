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
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Images',
			'description' => 'Image URLs shown in the trail, in order. Leave empty to show the demo images.',
			'type' => 'image-gallery',
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Width of each image in pixels, or any CSS length. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '190',
		],
		'aspectRatio' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Aspect ratio',
			'description' => 'Width divided by height for each image.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.1,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the images. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '15',
		],
		'threshold' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Threshold',
			'description' => 'How far the cursor travels, in pixels, before the next image appears.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 80,
		],
		'lifetime' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Lifetime',
			'description' => 'Seconds an image stays before it fades out.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'appearScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Appear scale',
			'description' => 'Size an image starts at as it appears. 0 grows it from nothing and 1 shows it at full size right away.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'zoom' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Zoom',
			'description' => 'How far each photo starts zoomed in before settling inside its frame. 1 turns it off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'flash' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flash',
			'description' => 'Brightness flash as an image appears, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'exitScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Exit scale',
			'description' => 'Size an image shrinks or grows to while it fades out. 1 keeps its size.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'drift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Drift',
			'description' => 'How far images keep flying in the direction of the cursor as they fade, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'Random tilt of each image, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'sizeVariance' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size variance',
			'description' => 'Random size variation between images, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'alignToMotion' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Align to motion',
			'description' => 'Turns each image to face the direction the cursor is moving.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'stack' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stack',
			'description' => 'Keeps this many of the newest images on screen in a pile, instead of fading each one on its own. 0 turns it off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Tilts images in 3D toward the edge where they appear, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
	],
	'props' => [
		'items' => [
			'kind' => 'images',
			'demo' => [
				'images' => [
					[
						'url' => 'https://picsum.photos/seed/rbb11/800/800',
					],
					[
						'url' => 'https://picsum.photos/seed/rbb12/800/800',
					],
					[
						'url' => 'https://picsum.photos/seed/rbb13/800/800',
					],
					[
						'url' => 'https://picsum.photos/seed/rbb14/800/800',
					],
					[
						'url' => 'https://picsum.photos/seed/rbb15/800/800',
					],
					[
						'url' => 'https://picsum.photos/seed/rbb16/800/800',
					],
					[
						'url' => 'https://picsum.photos/seed/rbb17/800/800',
					],
					[
						'url' => 'https://picsum.photos/seed/rbb18/800/800',
					],
				],
			],
		],
		'size' => [
			'kind' => 'smart',
		],
		'aspectRatio' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'smart',
		],
		'threshold' => [
			'kind' => 'number',
		],
		'lifetime' => [
			'kind' => 'number',
		],
		'appearScale' => [
			'kind' => 'number',
		],
		'zoom' => [
			'kind' => 'number',
		],
		'flash' => [
			'kind' => 'number',
		],
		'exitScale' => [
			'kind' => 'number',
		],
		'drift' => [
			'kind' => 'number',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'sizeVariance' => [
			'kind' => 'number',
		],
		'alignToMotion' => [
			'kind' => 'bool',
		],
		'stack' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'image',
			'label' => 'Images',
			'type' => 'surface',
			'selector' => '.content__img',
		],
	],
];
