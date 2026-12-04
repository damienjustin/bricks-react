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
		'targetSelector' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Target selector',
			'description' => 'CSS selector for the elements the brackets lock onto.',
			'type' => 'text',
			'default' => '.cursor-target',
		],
		'cursorColor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor color',
			'description' => 'Color of the brackets and dot.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'cursorColorOnTarget' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor color on target',
			'description' => 'Color the cursor blends to while locked onto a target.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'spinDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Spin duration',
			'description' => 'Seconds per turn while the cursor roams. 0 stops the spin.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'hoverDuration' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover duration',
			'description' => 'How long the brackets take to snap onto a target, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'parallaxOn' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax on',
			'description' => 'Lets the locked brackets lean slightly toward the cursor.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hideDefaultCursor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hide default cursor',
			'description' => 'Hides the system cursor while this cursor is shown.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Size of the reticle while roaming, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 36,
		],
		'cornerSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Corner size',
			'description' => 'Length of each bracket arm, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Stroke width of the brackets, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'padding' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Padding',
			'description' => 'Gap between a locked target and the brackets, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'matchRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Match radius',
			'description' => 'Rounds the brackets to follow the target\'s corner radius.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'dotSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dot size',
			'description' => 'Size of the center dot, in px. 0 hides it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'blendMode' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Blend mode',
			'description' => 'CSS blend mode of the cursor. Difference keeps it visible on any background.',
			'type' => 'select',
			'options' => [
				'normal' => 'Normal',
				'multiply' => 'Multiply',
				'screen' => 'Screen',
				'overlay' => 'Overlay',
				'darken' => 'Darken',
				'lighten' => 'Lighten',
				'color-dodge' => 'Color dodge',
				'color-burn' => 'Color burn',
				'hard-light' => 'Hard light',
				'soft-light' => 'Soft light',
				'difference' => 'Difference',
				'exclusion' => 'Exclusion',
				'hue' => 'Hue',
				'saturation' => 'Saturation',
				'color' => 'Color',
				'luminosity' => 'Luminosity',
			],
			'inline' => true,
			'default' => 'difference',
		],
		'showLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show label',
			'description' => 'Shows the data-cursor-label text of a locked target above the brackets.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'clickEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click effect',
			'description' => 'Squeezes the brackets and dot while the mouse button is held.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default label',
			'description' => 'Shown next to the cursor on targets that have no data-cursor-label attribute. Needs Show label.',
			'type' => 'text',
		],
	],
	'props' => [
		'targetSelector' => [
			'kind' => 'text',
		],
		'cursorColor' => [
			'kind' => 'color',
		],
		'cursorColorOnTarget' => [
			'kind' => 'color',
		],
		'spinDuration' => [
			'kind' => 'number',
		],
		'hoverDuration' => [
			'kind' => 'number',
		],
		'parallaxOn' => [
			'kind' => 'bool',
		],
		'hideDefaultCursor' => [
			'kind' => 'bool',
		],
		'size' => [
			'kind' => 'number',
		],
		'cornerSize' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'padding' => [
			'kind' => 'number',
		],
		'matchRadius' => [
			'kind' => 'bool',
		],
		'dotSize' => [
			'kind' => 'number',
		],
		'blendMode' => [
			'kind' => 'select',
		],
		'showLabel' => [
			'kind' => 'bool',
		],
		'clickEffect' => [
			'kind' => 'bool',
		],
		'label' => [
			'kind' => 'text',
		],
	],
];
