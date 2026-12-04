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
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the lines, labels and brackets.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Line thickness in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Opacity of everything the crosshair draws.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.85,
		],
		'lineStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line style',
			'description' => 'Stroke style of the two lines.',
			'type' => 'select',
			'options' => [
				'solid' => 'Solid',
				'dashed' => 'Dashed',
				'dotted' => 'Dotted',
			],
			'inline' => true,
			'default' => 'solid',
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Empty space in px left around the pointer where the lines would cross.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'How much the lines fade out toward the edges, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'smoothing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smoothing',
			'description' => 'How far the lines trail behind the pointer. 0 sticks to it.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'showCoordinates' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show coordinates',
			'description' => 'Shows the pointer position where the lines meet the edges, and the size of a locked target.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'targetEffect' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Target effect',
			'description' => 'What happens over a target. Lock frames it with corner brackets and measures it, glitch shakes the lines like a bad signal.',
			'type' => 'select',
			'options' => [
				'lock' => 'Lock',
				'glitch' => 'Glitch',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'lock',
		],
		'targetSelector' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Target selector',
			'description' => 'CSS selector for the elements the crosshair reacts to.',
			'type' => 'text',
			'default' => 'a, button, [data-crosshair-target]',
		],
		'clickPulse' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click pulse',
			'description' => 'Sends a ring out from the pointer on every click or tap.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hideCursor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hide cursor',
			'description' => 'Hides the system cursor inside the crosshair area and marks the pointer with a dot instead.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'blendMode' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Blend mode',
			'description' => 'Difference inverts whatever is under the lines, so they stay visible on any background.',
			'type' => 'select',
			'options' => [
				'normal' => 'Normal',
				'difference' => 'Difference',
			],
			'inline' => true,
			'default' => 'normal',
		],
	],
	'props' => [
		'color' => [
			'kind' => 'color',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'lineStyle' => [
			'kind' => 'select',
		],
		'gap' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'number',
		],
		'smoothing' => [
			'kind' => 'number',
		],
		'showCoordinates' => [
			'kind' => 'bool',
		],
		'targetEffect' => [
			'kind' => 'select',
		],
		'targetSelector' => [
			'kind' => 'text',
		],
		'clickPulse' => [
			'kind' => 'bool',
		],
		'hideCursor' => [
			'kind' => 'bool',
		],
		'blendMode' => [
			'kind' => 'select',
		],
	],
];
