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
		'children' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'The button label.',
			'type' => 'textarea',
			'default' => 'Send',
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Shades the smoke for a dark or a light page and picks the matching default colours.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Button size. The pods, jets, flames and smoke scale with it.',
			'type' => 'select',
			'options' => [
				'small' => 'Small',
				'medium' => 'Medium',
				'large' => 'Large',
				'extra-large' => 'Extra large',
			],
			'inline' => true,
			'default' => 'medium',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in pixels. Fully rounded when unset.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 22,
		],
		'altitude' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Altitude',
			'description' => 'How high the button climbs, in pixels. Capped by the container height.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 170,
		],
		'hoverTime' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover time',
			'description' => 'Seconds it hovers at altitude before it comes back down and lands.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.4,
		],
		'jets' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Jets',
			'description' => 'Number of exhaust jets under the button, from 1 to 4.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'thrusters' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Thrusters',
			'description' => 'Shows thruster pods under the button. Off, the jets fire straight out of its underside.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'Whether hovering or clicking starts the flight. Touch always starts it on tap. With the ramp on, a click starts the ride instead.',
			'type' => 'select',
			'options' => [
				'hover' => 'Hover',
				'click' => 'Click',
			],
			'inline' => true,
			'default' => 'hover',
		],
		'carryCursor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Carry cursor',
			'description' => 'Carries the cursor up with the button while you hover it, and sets it back down on landing.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'smoke' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Smoke',
			'description' => 'How much smoke the jets and the ground blast put out.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'turbulence' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Turbulence',
			'description' => 'How much the smoke curls and billows.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'wobble' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Wobble',
			'description' => 'Strength of the gusts the flight controller fights while it hovers. 0 flies dead steady.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'ramp' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ramp',
			'description' => 'Adds a loop ramp on the right. A click drives the button up the wall and along the ceiling, then it flips off the end, lands and rolls back.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'thrustColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thrust color',
			'description' => 'Colour of the jet flames and the light they cast. Defaults to a pale blue for the theme.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#8ec5ff',
			],
		],
		'smokeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Smoke color',
			'description' => 'Base colour of the smoke. Its shadows are derived from it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#eef1f6',
			],
		],
		'buttonColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Button color',
			'description' => 'Button fill. Defaults to dark grey on dark pages and near black on light ones.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Label colour.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'rampColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ramp color',
			'description' => 'Ramp colour. Defaults to a raised surface for the theme.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#25222b',
			],
		],
	],
	'props' => [
		'children' => [
			'kind' => 'text',
		],
		'theme' => [
			'kind' => 'select',
		],
		'size' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
		'altitude' => [
			'kind' => 'number',
		],
		'hoverTime' => [
			'kind' => 'number',
		],
		'jets' => [
			'kind' => 'number',
		],
		'thrusters' => [
			'kind' => 'bool',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'carryCursor' => [
			'kind' => 'bool',
		],
		'smoke' => [
			'kind' => 'number',
		],
		'turbulence' => [
			'kind' => 'number',
		],
		'wobble' => [
			'kind' => 'number',
		],
		'ramp' => [
			'kind' => 'bool',
		],
		'thrustColor' => [
			'kind' => 'color',
		],
		'smokeColor' => [
			'kind' => 'color',
		],
		'buttonColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'rampColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
			'selector' => '.flying-button__face',
		],
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
			'selector' => '.flying-button__label',
		],
		[
			'key' => 'ramp',
			'label' => 'Ramp',
			'type' => 'surface',
			'selector' => '.flying-button__ramp-body',
		],
	],
];
