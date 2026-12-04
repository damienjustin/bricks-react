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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'value' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Value',
			'description' => 'Controlled value. A change from outside launches the reading on the tap spring.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'defaultValue' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default value',
			'description' => 'Initial value when uncontrolled.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 62,
		],
		'min' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Min',
			'description' => 'Lowest value.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'max' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max',
			'description' => 'Highest value.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'step' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Step',
			'description' => 'Snapping grid, and the keyboard nudge.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'unit' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Unit',
			'description' => 'Shown after the value.',
			'type' => 'text',
			'default' => 'percent',
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Accessible name',
			'description' => 'Read by screen readers.',
			'type' => 'text',
			'default' => 'Level',
		],
		'accent' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent',
			'description' => 'The lit arc, the bead and the comet.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'ink' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ink',
			'description' => 'The track and the readout.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#fdfdfd',
			],
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Diameter in pixels. Everything inside scales with it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 250,
		],
		'sweep' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sweep',
			'description' => 'Degrees the arc covers, with the gap centred at the bottom.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 320,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Stroke width of the track and the arc. The bead follows it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How quickly the reading arrives, 0 to 100.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 25,
		],
		'tapBounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Tap bounce',
			'description' => 'Ring-down after a tap. 0 stops dead.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'flickBounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Flick bounce',
			'description' => 'Ring-down after a full-speed flick. A slower release lands between the two.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'momentum' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Momentum',
			'description' => 'How far a flick carries the reading past where you let go. 0 drops it where released.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'cometReach' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Comet reach',
			'description' => 'Degrees of trail behind the bead at full speed.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 180,
		],
		'cometWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Comet width',
			'description' => 'Extra stroke width at the head of the trail at full speed.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dims the dial and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'value' => [
			'kind' => 'number',
		],
		'defaultValue' => [
			'kind' => 'number',
		],
		'min' => [
			'kind' => 'number',
		],
		'max' => [
			'kind' => 'number',
		],
		'step' => [
			'kind' => 'number',
		],
		'unit' => [
			'kind' => 'text',
		],
		'label' => [
			'kind' => 'text',
		],
		'accent' => [
			'kind' => 'color',
		],
		'ink' => [
			'kind' => 'color',
		],
		'size' => [
			'kind' => 'number',
		],
		'sweep' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'tapBounce' => [
			'kind' => 'number',
		],
		'flickBounce' => [
			'kind' => 'number',
		],
		'momentum' => [
			'kind' => 'number',
		],
		'cometReach' => [
			'kind' => 'number',
		],
		'cometWidth' => [
			'kind' => 'number',
		],
		'disabled' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'value',
			'label' => 'Value',
			'type' => 'text',
			'selector' => '.comet-dial__figure',
		],
		[
			'key' => 'unit',
			'label' => 'Unit',
			'type' => 'text',
			'selector' => '.comet-dial__unit',
		],
		[
			'key' => 'readout',
			'label' => 'Readout',
			'type' => 'surface',
			'selector' => '.comet-dial__readout',
		],
	],
];
