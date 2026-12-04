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
		'hx_colors' => 'Colors',
		'hx_general' => 'General',
		'hx_flat' => 'Flat',
		'hx_ring' => 'Ring',
		'hx_tilt' => 'Tilt',
		'hx_gallery' => 'Gallery',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Background color',
			'description' => 'Background color behind the ring.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#e9e9ea',
			],
		],
		'imageWidth' => [
			'tab' => 'content',
			'group' => 'hx_general',
			'label' => 'Image width',
			'description' => 'Width of each image card in pixels.',
			'type' => 'number',
			'step' => 4,
			'min' => 80,
			'max' => 320,
			'inline' => true,
			'default' => 90,
		],
		'imageHeight' => [
			'tab' => 'content',
			'group' => 'hx_general',
			'label' => 'Image height',
			'description' => 'Height of each image card in pixels.',
			'type' => 'number',
			'step' => 4,
			'min' => 120,
			'max' => 420,
			'inline' => true,
			'default' => 140,
		],
		'imageGap' => [
			'tab' => 'content',
			'group' => 'hx_general',
			'label' => 'Image gap',
			'description' => 'Extra spacing between image cards in pixels.',
			'type' => 'number',
			'step' => 2,
			'min' => 0,
			'max' => 120,
			'inline' => true,
			'default' => 0,
		],
		'roundedness' => [
			'tab' => 'content',
			'group' => 'hx_general',
			'label' => 'Roundedness',
			'description' => 'Image card corner radius in pixels.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 80,
			'inline' => true,
			'default' => 0,
		],
		'enableHoverMovement' => [
			'tab' => 'content',
			'group' => 'hx_general',
			'label' => 'Enable hover movement',
			'description' => 'Enables the hover lift and perspective tilt on image cards.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hoverMoveY' => [
			'tab' => 'content',
			'group' => 'hx_general',
			'label' => 'Hover move y',
			'description' => 'Vertical movement applied to the image card on hover, in pixels.',
			'type' => 'number',
			'step' => 1,
			'min' => -80,
			'max' => 80,
			'inline' => true,
			'default' => -8,
		],
		'perspectiveRotateValue' => [
			'tab' => 'content',
			'group' => 'hx_general',
			'label' => 'Perspective rotate value',
			'description' => 'How far each card rotates on hover, in degrees.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 180,
			'inline' => true,
			'default' => 180,
		],
		'perspectiveRotateDirection' => [
			'tab' => 'content',
			'group' => 'hx_general',
			'label' => 'Perspective rotate direction',
			'description' => 'Direction each card rotates on hover.',
			'type' => 'select',
			'options' => [
				'left' => 'left',
				'right' => 'right',
			],
			'inline' => true,
			'default' => 'right',
		],
		'rotate' => [
			'tab' => 'content',
			'group' => 'hx_general',
			'label' => 'Rotate',
			'description' => 'Continuously and slowly rotates the ring of cards.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'rotateSpeed' => [
			'tab' => 'content',
			'group' => 'hx_general',
			'label' => 'Rotate speed',
			'description' => 'Speed of the automatic rotation, in degrees per second.',
			'type' => 'number',
			'step' => 0.5,
			'min' => 0.5,
			'max' => 30,
			'inline' => true,
			'default' => 4,
		],
		'stopRotationOnHover' => [
			'tab' => 'content',
			'group' => 'hx_general',
			'label' => 'Stop rotation on hover',
			'description' => 'Pauses the automatic rotation while the pointer is hovering the slider.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'flatRadiusX' => [
			'tab' => 'content',
			'group' => 'hx_flat',
			'label' => 'Flat radius x',
			'description' => 'Horizontal stretch of the flat circle, as a multiplier of its base radius.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.3,
			'max' => 2,
			'inline' => true,
			'default' => 1.6,
		],
		'flatRadiusY' => [
			'tab' => 'content',
			'group' => 'hx_flat',
			'label' => 'Flat radius y',
			'description' => 'Vertical stretch of the flat circle, as a multiplier of its base radius.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.3,
			'max' => 2,
			'inline' => true,
			'default' => 1.2,
		],
		'flatScale' => [
			'tab' => 'content',
			'group' => 'hx_flat',
			'label' => 'Flat scale',
			'description' => 'Uniform zoom on the flat circle as a whole - position spread and card size together.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'ringRotateX' => [
			'tab' => 'content',
			'group' => 'hx_ring',
			'label' => 'Ring rotate x',
			'description' => 'Rotates the ring\'s plane on the x axis, in degrees. Swings the near/far cards vertically apart.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 31,
		],
		'ringRotateY' => [
			'tab' => 'content',
			'group' => 'hx_ring',
			'label' => 'Ring rotate y',
			'description' => 'Rotates the ring on the y axis, in degrees. Spins which card faces the camera.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 56,
		],
		'ringRotateZ' => [
			'tab' => 'content',
			'group' => 'hx_ring',
			'label' => 'Ring rotate z',
			'description' => 'Rotates the whole projected ring on the z axis, in degrees. Spins the composition in place, like a wheel face.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => -25,
		],
		'ringRadiusX' => [
			'tab' => 'content',
			'group' => 'hx_ring',
			'label' => 'Ring radius x',
			'description' => 'Horizontal stretch of the ring, as a multiplier of its base radius.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.3,
			'max' => 2,
			'inline' => true,
			'default' => 1.5,
		],
		'ringRadiusY' => [
			'tab' => 'content',
			'group' => 'hx_ring',
			'label' => 'Ring radius y',
			'description' => 'Vertical stretch of the ring, as a multiplier of its base radius.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.3,
			'max' => 2,
			'inline' => true,
			'default' => 1.2,
		],
		'ringScale' => [
			'tab' => 'content',
			'group' => 'hx_ring',
			'label' => 'Ring scale',
			'description' => 'Uniform zoom on the ring as a whole - position spread and card size together, like moving the camera closer or further on the z axis.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'tiltRotateX' => [
			'tab' => 'content',
			'group' => 'hx_tilt',
			'label' => 'Tilt rotate x',
			'description' => 'Rotates the tilt view\'s ring on the x axis, in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 70,
		],
		'tiltRotateY' => [
			'tab' => 'content',
			'group' => 'hx_tilt',
			'label' => 'Tilt rotate y',
			'description' => 'Rotates the tilt view\'s ring on the y axis, in degrees. Shifts which part of the upper arc is centered.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'tiltRotateZ' => [
			'tab' => 'content',
			'group' => 'hx_tilt',
			'label' => 'Tilt rotate z',
			'description' => 'Rotates the whole projected tilt composition on the z axis, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'tiltRadiusX' => [
			'tab' => 'content',
			'group' => 'hx_tilt',
			'label' => 'Tilt radius x',
			'description' => 'Horizontal stretch of the tilt view, as a multiplier of its base radius.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.3,
			'max' => 2,
			'inline' => true,
			'default' => 1.9,
		],
		'tiltRadiusY' => [
			'tab' => 'content',
			'group' => 'hx_tilt',
			'label' => 'Tilt radius y',
			'description' => 'Vertical stretch of the tilt view, as a multiplier of its base radius.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.3,
			'max' => 2,
			'inline' => true,
			'default' => 1.5,
		],
		'tiltScale' => [
			'tab' => 'content',
			'group' => 'hx_tilt',
			'label' => 'Tilt scale',
			'description' => 'Uniform zoom on the tilt view as a whole.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.2,
		],
		'tiltMoveY' => [
			'tab' => 'content',
			'group' => 'hx_tilt',
			'label' => 'Tilt move y',
			'description' => 'Pans the tilt view up or down, in pixels, without affecting its rotation, stretch or zoom.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 300,
		],
		'galleryRotateX' => [
			'tab' => 'content',
			'group' => 'hx_gallery',
			'label' => 'Gallery rotate x',
			'description' => 'Rotates the gallery coverflow\'s ring on the x axis, in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'galleryRotateY' => [
			'tab' => 'content',
			'group' => 'hx_gallery',
			'label' => 'Gallery rotate y',
			'description' => 'Rotates the gallery coverflow on the y axis, in degrees. Spins which card faces the camera.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'galleryRotateZ' => [
			'tab' => 'content',
			'group' => 'hx_gallery',
			'label' => 'Gallery rotate z',
			'description' => 'Rotates the whole projected gallery composition on the z axis, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'galleryRadiusX' => [
			'tab' => 'content',
			'group' => 'hx_gallery',
			'label' => 'Gallery radius x',
			'description' => 'Horizontal stretch of the gallery coverflow, as a multiplier of its base radius.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.3,
			'max' => 2,
			'inline' => true,
			'default' => 1.3,
		],
		'galleryRadiusY' => [
			'tab' => 'content',
			'group' => 'hx_gallery',
			'label' => 'Gallery radius y',
			'description' => 'Vertical stretch of the gallery coverflow, as a multiplier of its base radius.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.3,
			'max' => 2,
			'inline' => true,
			'default' => 1.5,
		],
		'galleryScale' => [
			'tab' => 'content',
			'group' => 'hx_gallery',
			'label' => 'Gallery scale',
			'description' => 'Uniform zoom on the gallery coverflow as a whole.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.2,
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Images',
			'type' => 'repeater',
			'titleProperty' => 'alt',
			'fields' => [
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-0/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 1',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-1/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 2',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-2/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 3',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-3/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 4',
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-4/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 5',
				],
				[
					'id' => 'rbb5',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-5/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 6',
				],
				[
					'id' => 'rbb6',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-6/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 7',
				],
				[
					'id' => 'rbb7',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-7/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 8',
				],
				[
					'id' => 'rbb8',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-8/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 9',
				],
				[
					'id' => 'rbb9',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-9/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 10',
				],
				[
					'id' => 'rbb10',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-10/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 11',
				],
				[
					'id' => 'rbb11',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-11/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 12',
				],
				[
					'id' => 'rbb12',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-12/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 13',
				],
				[
					'id' => 'rbb13',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-13/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 14',
				],
				[
					'id' => 'rbb14',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-14/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 15',
				],
				[
					'id' => 'rbb15',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-15/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 16',
				],
			],
		],
		'initialMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'First layout',
			'type' => 'select',
			'options' => [
				'flat' => 'Flat',
				'tilt' => 'Tilt',
				'ring' => 'Ring',
				'gallery' => 'Gallery',
			],
			'inline' => true,
			'default' => 'flat',
		],
		'hideModes' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Hide the layout buttons',
			'type' => 'checkbox',
			'inline' => true,
		],
		'flatLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flat button',
			'type' => 'text',
			'default' => 'Flat',
		],
		'tiltLabel' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt button',
			'type' => 'text',
			'default' => 'Tilt',
		],
		'ringLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ring button',
			'type' => 'text',
			'default' => 'Ring',
		],
		'galleryLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Gallery button',
			'type' => 'text',
			'default' => 'Gallery',
		],
	],
	'props' => [
		'backgroundColor' => [
			'kind' => 'color',
		],
		'imageWidth' => [
			'kind' => 'number',
		],
		'imageHeight' => [
			'kind' => 'number',
		],
		'imageGap' => [
			'kind' => 'number',
		],
		'roundedness' => [
			'kind' => 'number',
		],
		'enableHoverMovement' => [
			'kind' => 'bool',
		],
		'hoverMoveY' => [
			'kind' => 'number',
		],
		'perspectiveRotateValue' => [
			'kind' => 'number',
		],
		'perspectiveRotateDirection' => [
			'kind' => 'select',
		],
		'rotate' => [
			'kind' => 'bool',
		],
		'rotateSpeed' => [
			'kind' => 'number',
		],
		'stopRotationOnHover' => [
			'kind' => 'bool',
		],
		'flatRadiusX' => [
			'kind' => 'number',
		],
		'flatRadiusY' => [
			'kind' => 'number',
		],
		'flatScale' => [
			'kind' => 'number',
		],
		'ringRotateX' => [
			'kind' => 'number',
		],
		'ringRotateY' => [
			'kind' => 'number',
		],
		'ringRotateZ' => [
			'kind' => 'number',
		],
		'ringRadiusX' => [
			'kind' => 'number',
		],
		'ringRadiusY' => [
			'kind' => 'number',
		],
		'ringScale' => [
			'kind' => 'number',
		],
		'tiltRotateX' => [
			'kind' => 'number',
		],
		'tiltRotateY' => [
			'kind' => 'number',
		],
		'tiltRotateZ' => [
			'kind' => 'number',
		],
		'tiltRadiusX' => [
			'kind' => 'number',
		],
		'tiltRadiusY' => [
			'kind' => 'number',
		],
		'tiltScale' => [
			'kind' => 'number',
		],
		'tiltMoveY' => [
			'kind' => 'number',
		],
		'galleryRotateX' => [
			'kind' => 'number',
		],
		'galleryRotateY' => [
			'kind' => 'number',
		],
		'galleryRotateZ' => [
			'kind' => 'number',
		],
		'galleryRadiusX' => [
			'kind' => 'number',
		],
		'galleryRadiusY' => [
			'kind' => 'number',
		],
		'galleryScale' => [
			'kind' => 'number',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'image' => [
					'type' => 'image',
				],
				'alt' => [
					'type' => 'text',
				],
			],
			'autoId' => 'id',
			'demo' => [
				[
					'id' => 'rbb0',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-0/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 1',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-1/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 2',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-2/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 3',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-3/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 4',
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-4/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 5',
				],
				[
					'id' => 'rbb5',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-5/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 6',
				],
				[
					'id' => 'rbb6',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-6/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 7',
				],
				[
					'id' => 'rbb7',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-7/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 8',
				],
				[
					'id' => 'rbb8',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-8/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 9',
				],
				[
					'id' => 'rbb9',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-9/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 10',
				],
				[
					'id' => 'rbb10',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-10/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 11',
				],
				[
					'id' => 'rbb11',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-11/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 12',
				],
				[
					'id' => 'rbb12',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-12/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 13',
				],
				[
					'id' => 'rbb13',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-13/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 14',
				],
				[
					'id' => 'rbb14',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-14/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 15',
				],
				[
					'id' => 'rbb15',
					'image' => [
						'url' => 'https://picsum.photos/seed/orbit-flip-slider-15/400/500',
						'external' => true,
					],
					'alt' => 'Selected work 16',
				],
			],
		],
		'initialMode' => [
			'kind' => 'select',
		],
		'hideModes' => [
			'kind' => 'bool',
		],
		'flatLabel' => [
			'kind' => 'text',
		],
		'tiltLabel' => [
			'kind' => 'text',
		],
		'ringLabel' => [
			'kind' => 'text',
		],
		'galleryLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Card',
			'type' => 'surface',
		],
		[
			'key' => 'modes',
			'label' => 'Layout buttons',
			'type' => 'box',
		],
	],
];
