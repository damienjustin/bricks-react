<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [],
	'groups' => [
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Shape to draw. A rectangle follows the container so it works as a frame.',
			'type' => 'select',
			'options' => [
				'rect' => 'Rect',
				'circle' => 'Circle',
				'polygon' => 'Polygon',
				'star' => 'Star',
			],
			'inline' => true,
			'default' => 'rect',
		],
		'src' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Shape image (SVG or PNG)',
			'description' => 'URL of an SVG or transparent PNG to use as the shape instead. Its silhouette is traced, so outline, echoes and blur all work on it.',
			'type' => 'image',
		],
		'sides' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sides',
			'description' => 'Sides of the polygon or points of the star.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 6,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'How much of the container the shape fills, from 0 to 1. 1 reaches the edges.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'roundness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Roundness',
			'description' => 'Rounds the corners, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Line width in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'fill' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fill',
			'description' => 'Fills the shape instead of drawing its outline.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'echoes' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Echoes',
			'description' => 'Number of lines. Outlines nest inward and filled shapes ripple outward.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1,
		],
		'spacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spacing',
			'description' => 'Distance between echoes in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Line color. Dark colors are drawn for light backgrounds.',
			'type' => 'color',
			'inline' => true,
		],
		'blur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur',
			'description' => 'How far out of focus the lens pushes the shape, in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'lensSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Lens size',
			'description' => 'Radius of the lens around the pointer, relative to the shorter side of the container.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'lensSoftness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lens softness',
			'description' => 'How gradually the blur fades out toward the edge of the lens, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.7,
		],
		'focus' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Focus',
			'description' => 'Inverts the lens: the shape stays blurred and the pointer brings it into focus.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'chroma' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Chroma',
			'description' => 'Color fringing in the blurred parts, like a real lens, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'Rotation of the shape in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'spin' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Spin',
			'description' => 'Rotation speed in degrees per second.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'idle' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle',
			'description' => 'Lets the lens drift on its own while the pointer is away.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'shape' => [
			'kind' => 'select',
		],
		'src' => [
			'kind' => 'image',
		],
		'sides' => [
			'kind' => 'number',
		],
		'size' => [
			'kind' => 'number',
		],
		'roundness' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'fill' => [
			'kind' => 'bool',
		],
		'echoes' => [
			'kind' => 'number',
		],
		'spacing' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
		'blur' => [
			'kind' => 'number',
		],
		'lensSize' => [
			'kind' => 'number',
		],
		'lensSoftness' => [
			'kind' => 'number',
		],
		'focus' => [
			'kind' => 'bool',
		],
		'chroma' => [
			'kind' => 'number',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'spin' => [
			'kind' => 'number',
		],
		'idle' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'content',
			'label' => 'Content area',
			'type' => 'box',
			'selector' => '.shape-blur__content',
		],
	],
];
