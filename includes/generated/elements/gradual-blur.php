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
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'position' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Position',
			'description' => 'Edge the blur grows toward.',
			'type' => 'select',
			'options' => [
				'top' => 'Top',
				'bottom' => 'Bottom',
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'bottom',
		],
		'target' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Target',
			'description' => 'Sit inside the nearest positioned parent, or stay fixed to the edge of the viewport.',
			'type' => 'select',
			'options' => [
				'parent' => 'Parent',
				'page' => 'Page',
			],
			'inline' => true,
			'default' => 'parent',
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'How far the blur reaches in from the edge. For left and right this is its width. Numbers are px. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '6rem',
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'For top and bottom, a narrower centered band. For left and right, overrides height. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
		],
		'strength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Strength',
			'description' => 'How blurry the very edge gets. Each step adds about 12px of blur.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'layers' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Layers',
			'description' => 'Blur layers stacked across the ramp. More layers give a smoother falloff, fewer show visible steps.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 8,
		],
		'curve' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Curve',
			'description' => 'How the blur builds across the ramp. bezier is a smooth S-curve.',
			'type' => 'select',
			'options' => [
				'linear' => 'Linear',
				'bezier' => 'Bezier',
				'ease-in' => 'Ease in',
				'ease-out' => 'Ease out',
				'ease-in-out' => 'Ease in out',
			],
			'inline' => true,
			'default' => 'linear',
		],
		'exponential' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Exponential',
			'description' => 'Doubles the blur toward the edge so it starts gently. Turn off for an even ramp.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Opacity of the blur layers. Lower values let the sharp content show through.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'saturation' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Saturation',
			'description' => 'Color boost of the blurred content, building toward the edge, for a glassy look.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'tint' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tint',
			'description' => 'Color the content fades into at the edge, such as your page background. Use rgba for a lighter wash.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
		],
		'autoHide' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Auto hide',
			'description' => 'Fades the blur out when the scroll container reaches this edge, so it only shows while there is more to scroll.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hoverIntensity' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover intensity',
			'description' => 'Multiplies the blur while the cursor is over it. 0 clears it on hover, 2 doubles it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Length of the hover and autoHide transitions, in seconds or as a CSS time. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '0.3',
		],
		'easing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Easing',
			'description' => 'CSS easing of those transitions.',
			'type' => 'text',
			'default' => 'ease-out',
		],
		'zIndex' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stacking order (z-index)',
			'description' => 'Stacking order of the overlay.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1000,
		],
	],
	'props' => [
		'position' => [
			'kind' => 'select',
		],
		'target' => [
			'kind' => 'select',
		],
		'height' => [
			'kind' => 'smart',
		],
		'width' => [
			'kind' => 'smart',
		],
		'strength' => [
			'kind' => 'number',
		],
		'layers' => [
			'kind' => 'number',
		],
		'curve' => [
			'kind' => 'select',
		],
		'exponential' => [
			'kind' => 'bool',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'saturation' => [
			'kind' => 'number',
		],
		'tint' => [
			'kind' => 'color',
		],
		'autoHide' => [
			'kind' => 'bool',
		],
		'hoverIntensity' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'smart',
		],
		'easing' => [
			'kind' => 'text',
		],
		'zIndex' => [
			'kind' => 'number',
		],
	],
];
