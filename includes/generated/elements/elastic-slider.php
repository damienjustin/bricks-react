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
		'value' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Value',
			'description' => 'Controlled value. Pair it with onChange.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'defaultValue' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default value',
			'description' => 'Starting value when uncontrolled.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'startingValue' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Starting value',
			'description' => 'Lowest value of the range.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'maxValue' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max value',
			'description' => 'Highest value of the range.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'isStepped' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Is stepped',
			'description' => 'Snaps the value to stepSize increments.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'stepSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Step size',
			'description' => 'Size of each step when isStepped is on.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'orientation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Orientation',
			'description' => 'Direction of the track. Vertical sliders fill from the bottom.',
			'type' => 'select',
			'options' => [
				'horizontal' => 'Horizontal',
				'vertical' => 'Vertical',
			],
			'inline' => true,
			'default' => 'horizontal',
		],
		'leftIcon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Left icon',
			'description' => 'Icon at the start of the track. Pass null to hide it.',
			'type' => 'icon',
		],
		'rightIcon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Right icon',
			'description' => 'Icon at the end of the track. Pass null to hide it.',
			'type' => 'icon',
		],
		'iconPlacement' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Icon placement',
			'description' => 'Puts the icons beside the track, or inside it once the track is thick enough to hold them.',
			'type' => 'select',
			'options' => [
				'outside' => 'Outside',
				'inside' => 'Inside',
			],
			'inline' => true,
			'default' => 'outside',
		],
		'valuePosition' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Value position',
			'description' => 'Where the value shows. Bubble rides above the fill while the slider is active.',
			'type' => 'select',
			'options' => [
				'top' => 'Top',
				'bubble' => 'Bubble',
				'inside' => 'Inside',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'top',
		],
		'ticks' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ticks',
			'description' => 'Marks along the track. True marks every step, or every tenth when not stepped. An array marks those values. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
		],
		'thumb' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Thumb',
			'description' => 'Shows a round handle at the end of the fill.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'fillFrom' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fill from',
			'description' => 'Value the fill grows from. Set it to the middle of the range for a centered, two-way fill.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Track thickness in px at rest.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'activeThickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Active thickness',
			'description' => 'Track thickness in px while hovered, focused or dragged.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the track in px. Fully round when left out.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'restOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Rest opacity',
			'description' => 'Opacity while idle. The slider brightens to full when active.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.7,
		],
		'growOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Grow on hover',
			'description' => 'Hovering activates the slider. When off it only grows while pressed or focused.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'maxStretch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max stretch',
			'description' => 'Furthest the track stretches in px when pulled past an end. 0 turns the stretch off.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How much the track wobbles as it springs back, from 0 to 0.95.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'jumpToClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Jump to click',
			'description' => 'Pressing the track jumps to the pointer. When off, dragging moves the value from where it was.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'wheel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wheel',
			'description' => 'Lets the scroll wheel change the value.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'trackColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Track color',
			'description' => 'Color of the empty track.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'color-mix(in srgb, currentColor 18%, transparent)',
			],
		],
		'rangeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Range color',
			'description' => 'Color of the fill.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'currentColor',
			],
		],
		'iconColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Icon color',
			'description' => 'Color of the outside icons.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'currentColor',
			],
		],
		'contentColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Content color',
			'description' => 'Color of icons, values and ticks over the empty track.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'currentColor',
			],
		],
		'fillContentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fill content color',
			'description' => 'Color of icons, values and ticks over the fill. Auto picks light or dark from the fill color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'auto',
			],
		],
		'thumbColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thumb color',
			'description' => 'Color of the handle.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Turns off interaction and dims the slider.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aria label',
			'description' => 'Accessible name of the slider.',
			'type' => 'text',
			'default' => 'Slider',
		],
		'valuePrefix' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text before the value',
			'description' => 'E.g. "$".',
			'type' => 'text',
		],
		'valueSuffix' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text after the value',
			'description' => 'E.g. "%".',
			'type' => 'text',
		],
	],
	'props' => [
		'value' => [
			'kind' => 'number',
		],
		'defaultValue' => [
			'kind' => 'number',
		],
		'startingValue' => [
			'kind' => 'number',
		],
		'maxValue' => [
			'kind' => 'number',
		],
		'isStepped' => [
			'kind' => 'bool',
		],
		'stepSize' => [
			'kind' => 'number',
		],
		'orientation' => [
			'kind' => 'select',
		],
		'leftIcon' => [
			'kind' => 'icon',
		],
		'rightIcon' => [
			'kind' => 'icon',
		],
		'iconPlacement' => [
			'kind' => 'select',
		],
		'valuePosition' => [
			'kind' => 'select',
		],
		'ticks' => [
			'kind' => 'smart',
		],
		'thumb' => [
			'kind' => 'bool',
		],
		'fillFrom' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'activeThickness' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'restOpacity' => [
			'kind' => 'number',
		],
		'growOnHover' => [
			'kind' => 'bool',
		],
		'maxStretch' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'jumpToClick' => [
			'kind' => 'bool',
		],
		'wheel' => [
			'kind' => 'bool',
		],
		'trackColor' => [
			'kind' => 'color',
		],
		'rangeColor' => [
			'kind' => 'color',
		],
		'iconColor' => [
			'kind' => 'color',
		],
		'contentColor' => [
			'kind' => 'color',
		],
		'fillContentColor' => [
			'kind' => 'color',
		],
		'thumbColor' => [
			'kind' => 'color',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'valuePrefix' => [
			'kind' => 'text',
		],
		'valueSuffix' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'track',
			'label' => 'Track',
			'type' => 'surface',
			'selector' => '.elastic-slider__track',
		],
		[
			'key' => 'range',
			'label' => 'Filled range',
			'type' => 'surface',
			'selector' => '.elastic-slider__range',
		],
		[
			'key' => 'thumb',
			'label' => 'Thumb',
			'type' => 'button',
			'selector' => '.elastic-slider__thumb',
		],
		[
			'key' => 'value',
			'label' => 'Value',
			'type' => 'text',
			'selector' => '.elastic-slider__value, .elastic-slider__bubble-text',
		],
		[
			'key' => 'bubble',
			'label' => 'Value bubble',
			'type' => 'box',
			'selector' => '.elastic-slider__bubble',
		],
		[
			'key' => 'icon',
			'label' => 'Icons',
			'type' => 'text',
			'selector' => '.elastic-slider__icon',
		],
	],
];
