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
			'label' => 'Options',
			'description' => 'Labels rendered as the wheel options.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
		],
		'defaultSelected' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default selected',
			'description' => 'Index of the option selected on mount.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Resting color of the option labels.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a6a6a6',
			],
		],
		'activeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Active color',
			'description' => 'Color an option blends toward as it reaches the middle of the wheel.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'side' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Side',
			'description' => 'Edge of the container the wheel curves around.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'left',
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Font size of the option labels in rem.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'spacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spacing',
			'description' => 'Vertical distance between options as a multiple of the font size.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.4,
		],
		'curve' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Curve',
			'description' => 'Depth of the circular curve; 0 flattens the wheel into a straight list.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Angle in degrees between neighboring options; higher values curl the wheel tighter.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'blur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur',
			'description' => 'Blur in pixels added per step away from the middle.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Opacity lost per step away from the middle.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'minOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Min opacity',
			'description' => 'Opacity floor for the furthest options.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'smoothing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smoothing',
			'description' => 'Easing time constant in milliseconds; higher values feel heavier.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'inset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Inset',
			'description' => 'Padding in pixels between the anchored edge and the centered option.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 80,
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Wrap around infinitely instead of stopping at the first and last option.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Allow dragging the wheel with a pointer, in addition to scroll and arrow keys.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'soundUrl' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sound URL',
			'description' => 'URL of a short tick sound played when the selection changes; empty disables it.',
			'type' => 'text',
			'default' => '/assets/sounds/click-soft.mp3',
		],
		'soundVolume' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sound volume',
			'description' => 'Playback volume of the tick sound.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aria label',
			'type' => 'text',
			'default' => 'Option wheel',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'strings',
		],
		'defaultSelected' => [
			'kind' => 'number',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'activeColor' => [
			'kind' => 'color',
		],
		'side' => [
			'kind' => 'select',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'spacing' => [
			'kind' => 'number',
		],
		'curve' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'blur' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'number',
		],
		'minOpacity' => [
			'kind' => 'number',
		],
		'smoothing' => [
			'kind' => 'number',
		],
		'inset' => [
			'kind' => 'number',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'soundUrl' => [
			'kind' => 'text',
		],
		'soundVolume' => [
			'kind' => 'number',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'option',
			'label' => 'Options',
			'type' => 'text',
			'selector' => '.option-wheel__item',
		],
		[
			'key' => 'selected',
			'label' => 'Selected option',
			'type' => 'text',
			'selector' => '.option-wheel__item--selected',
		],
	],
];
