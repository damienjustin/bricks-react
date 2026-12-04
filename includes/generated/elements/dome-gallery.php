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
		'images' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Images',
			'description' => 'Array of image URLs (strings) or image objects with src and optional alt text',
			'type' => 'image-gallery',
		],
		'fit' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fit',
			'description' => 'Size factor for the dome radius based on container dimensions',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'fitBasis' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fit basis',
			'description' => 'Basis for calculating the dome size',
			'type' => 'select',
			'options' => [
				'auto' => 'Auto',
				'min' => 'Min',
				'max' => 'Max',
				'width' => 'Width',
				'height' => 'Height',
			],
			'inline' => true,
			'default' => 'auto',
		],
		'minRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Min radius',
			'description' => 'Minimum radius for the dome in pixels',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 600,
		],
		'maxRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Max radius',
			'description' => 'Maximum radius for the dome in pixels',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'padFactor' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pad factor',
			'description' => 'Padding factor for the viewer area',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'overlayBlurColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Overlay blur color',
			'description' => 'Color for the outer portion of the radial overlay blur',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#120f17',
			],
		],
		'maxVerticalRotationDeg' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Max vertical rotation deg',
			'description' => 'Maximum vertical rotation angle in degrees',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'dragSensitivity' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Drag sensitivity',
			'description' => 'Sensitivity of drag interactions',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 20,
		],
		'enlargeTransitionMs' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Enlarge transition ms',
			'description' => 'Duration of image enlargement transition in milliseconds',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 300,
		],
		'segments' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Segments',
			'description' => 'Number of segments for both X and Y to keep the dome proportional',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 34,
		],
		'dragDampening' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Drag dampening',
			'description' => 'Damping factor for drag inertia (0-1, higher = more damping)',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'openedImageWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opened image width',
			'description' => 'Width of the enlarged image',
			'type' => 'text',
			'default' => '400px',
		],
		'openedImageHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opened image height',
			'description' => 'Height of the enlarged image',
			'type' => 'text',
			'default' => '400px',
		],
		'imageBorderRadius' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image border radius',
			'description' => 'Border radius for closed tile images',
			'type' => 'text',
			'default' => '30px',
		],
		'openedImageBorderRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opened image border radius',
			'description' => 'Border radius for opened/enlarged images',
			'type' => 'text',
			'default' => '30px',
		],
		'grayscale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grayscale',
			'description' => 'Whether to render all images in grayscale',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'images' => [
			'kind' => 'images',
		],
		'fit' => [
			'kind' => 'number',
		],
		'fitBasis' => [
			'kind' => 'select',
		],
		'minRadius' => [
			'kind' => 'number',
		],
		'maxRadius' => [
			'kind' => 'number',
		],
		'padFactor' => [
			'kind' => 'number',
		],
		'overlayBlurColor' => [
			'kind' => 'color',
		],
		'maxVerticalRotationDeg' => [
			'kind' => 'number',
		],
		'dragSensitivity' => [
			'kind' => 'number',
		],
		'enlargeTransitionMs' => [
			'kind' => 'number',
		],
		'segments' => [
			'kind' => 'number',
		],
		'dragDampening' => [
			'kind' => 'number',
		],
		'openedImageWidth' => [
			'kind' => 'text',
		],
		'openedImageHeight' => [
			'kind' => 'text',
		],
		'imageBorderRadius' => [
			'kind' => 'text',
		],
		'openedImageBorderRadius' => [
			'kind' => 'text',
		],
		'grayscale' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'tile',
			'label' => 'Images',
			'type' => 'box',
			'selector' => '.item__image',
		],
		[
			'key' => 'scrim',
			'label' => 'Backdrop of the opened image',
			'type' => 'surface',
			'selector' => '.viewer .scrim',
		],
	],
];
