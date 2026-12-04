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
		'hx_behavior' => 'Behavior',
		'hx_item' => 'Item',
		'hx_motion' => 'Motion',
		'hx_icon' => 'Icon',
	],
	'controls' => [
		'allowMultiple' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Allow multiple',
			'description' => 'Lets more than one FAQ answer stay open at once.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'openOnHover' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Open on hover',
			'description' => 'Answers open while a mouse rests on them and close when it leaves. Touch still uses taps.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'fill' => [
			'tab' => 'content',
			'group' => 'hx_item',
			'label' => 'Fill',
			'description' => 'A background that grows down from the top while an item is open.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'muted' => 'Muted',
				'accent' => 'Accent',
			],
			'inline' => true,
			'default' => 'none',
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'hx_item',
			'label' => 'Accent color',
			'description' => 'Colour of the accent fill.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff6b00',
			],
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Open and close animation duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 1.5,
			'inline' => true,
			'default' => 0.45,
		],
		'elastic' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Elastic',
			'description' => 'Springs instead of easing for the panel, fill, line and content.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Bounce',
			'description' => 'How much the springs overshoot. Needs Elastic.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 0.8,
			'inline' => true,
			'default' => 0.3,
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Delay',
			'description' => 'Seconds before the answer starts to appear.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0.1,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Stagger',
			'description' => 'Seconds between each part of the answer appearing.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.3,
			'inline' => true,
			'default' => 0.05,
		],
		'showIcon' => [
			'tab' => 'content',
			'group' => 'hx_icon',
			'label' => 'Show icon',
			'description' => 'Shows or hides the FAQ trigger icon.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'iconPosition' => [
			'tab' => 'content',
			'group' => 'hx_icon',
			'label' => 'Icon position',
			'description' => 'Side where the trigger icon is rendered.',
			'type' => 'select',
			'options' => [
				'right' => 'Right',
				'left' => 'Left',
			],
			'inline' => true,
			'default' => 'right',
		],
		'iconMode' => [
			'tab' => 'content',
			'group' => 'hx_icon',
			'label' => 'Icon mode',
			'description' => 'Icon animation: a chevron that turns down or right, or a plus that turns into a minus.',
			'type' => 'select',
			'options' => [
				'rotate' => 'Rotate Down',
				'rotate-left-down' => 'Rotate Right',
				'plus' => 'Plus / minus',
			],
			'inline' => true,
			'default' => 'rotate',
		],
	],
	'props' => [
		'allowMultiple' => [
			'kind' => 'bool',
		],
		'openOnHover' => [
			'kind' => 'bool',
		],
		'fill' => [
			'kind' => 'select',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'duration' => [
			'kind' => 'number',
		],
		'elastic' => [
			'kind' => 'bool',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'delay' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'showIcon' => [
			'kind' => 'bool',
		],
		'iconPosition' => [
			'kind' => 'select',
		],
		'iconMode' => [
			'kind' => 'select',
		],
	],
];
