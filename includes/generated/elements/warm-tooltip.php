<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [
		[
			'name' => 'button',
			'settings' => [
				'text' => 'Hover me',
			],
		],
	],
	'groups' => [
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'content' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Tooltip text',
			'description' => 'The label. Keep it to a few words.',
			'type' => 'textarea',
			'default' => 'Tooltip content',
		],
		'shortcut' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Keyboard shortcut',
			'description' => 'Shown as a key after the text, e.g. ⌘K.',
			'type' => 'text',
		],
		'side' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Side',
			'description' => 'The edge the label hangs from; also where the fuse runs and the pop originates.',
			'type' => 'select',
			'options' => [
				'top' => 'Top',
				'bottom' => 'Bottom',
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'top',
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Delay',
			'description' => 'How long a cold open waits, in milliseconds. Inherits the group value when omitted.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 400,
		],
		'warmWindow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Warm window',
			'description' => 'How long after this label closes the group stays warm. Inherits the group value when omitted.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 300,
		],
		'surfaceColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Surface color',
			'description' => 'Label background, arrow and fuse.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'inkColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ink color',
			'description' => 'Label text; the keycap is tinted from it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#18181b',
			],
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Font size and padding of the label.',
			'type' => 'select',
			'options' => [
				'sm' => 'Sm',
				'md' => 'Md',
				'lg' => 'Lg',
			],
			'inline' => true,
			'default' => 'md',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the label in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Distance between the trigger edge and the label.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'arrow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Arrow',
			'description' => 'Shows the pointer on the anchored edge.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'popDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Pop duration',
			'description' => 'Cold pop-in time in milliseconds; the exit takes 0.8 of it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 160,
		],
		'popScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pop scale',
			'description' => 'Scale the label pops from. 1 makes it a fade.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.94,
		],
		'popBlur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pop blur',
			'description' => 'Blur in pixels the label arrives through.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'showFuse' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show fuse',
			'description' => 'Draws a thin line along the trigger edge that fills over the delay, or over the long press on touch.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'longPress' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Long press',
			'description' => 'Hold time in milliseconds that opens the label on touch; the click that follows is swallowed.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 500,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'No open path; an open label closes.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'content' => [
			'kind' => 'textarea',
		],
		'shortcut' => [
			'kind' => 'text',
		],
		'side' => [
			'kind' => 'select',
		],
		'delay' => [
			'kind' => 'number',
		],
		'warmWindow' => [
			'kind' => 'number',
		],
		'surfaceColor' => [
			'kind' => 'color',
		],
		'inkColor' => [
			'kind' => 'color',
		],
		'size' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'arrow' => [
			'kind' => 'bool',
		],
		'popDuration' => [
			'kind' => 'number',
		],
		'popScale' => [
			'kind' => 'number',
		],
		'popBlur' => [
			'kind' => 'number',
		],
		'showFuse' => [
			'kind' => 'bool',
		],
		'longPress' => [
			'kind' => 'number',
		],
		'disabled' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'tooltip',
			'label' => 'Tooltip',
			'type' => 'surface',
			'selector' => '.warm-tooltip__box',
		],
		[
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
			'selector' => '.warm-tooltip__text',
		],
		[
			'key' => 'shortcut',
			'label' => 'Shortcut',
			'type' => 'box',
			'selector' => '.warm-tooltip__kbd',
		],
	],
];
