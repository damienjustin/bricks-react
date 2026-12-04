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
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'The instruction centred in the pill; the capsule wipes it as you drag.',
			'type' => 'text',
			'default' => 'Slide to pay',
		],
		'doneLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Done label',
			'description' => 'The words beside the check once confirmed.',
			'type' => 'text',
			'default' => 'Paid',
		],
		'errorLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Error label',
			'description' => 'Replaces the instruction, in the danger colour, after a rejected promise.',
			'type' => 'text',
			'default' => 'Payment failed',
		],
		'trackColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Track color',
			'description' => 'The pill behind the handle.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#262626',
			],
		],
		'handleColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Handle color',
			'description' => 'The handle and the ground it paints; the arrow colour is picked to read on it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'successColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Success color',
			'description' => 'Fill of the done pill.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#22c55e',
			],
		],
		'dangerColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Danger color',
			'description' => 'Tint of the handle and error label after a reject.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#e5484d',
			],
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Track width in pixels; the travel scales with it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 280,
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Track height in pixels; the handle is 8px smaller.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 56,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Track corner radius; the handle corner is 4px smaller so the two stay concentric.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 28,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the unfurl and the return take over once you let go.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'returnBounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Return bounce',
			'description' => 'Energy left when the handle returns to the wall: 0 stops dead, 0.38 fills the 8% squash.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.38,
		],
		'landingDip' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Landing dip',
			'description' => 'How much the track dips as the done pill lands. 0 removes it.',
			'type' => 'number',
			'step' => 0.001,
			'inline' => true,
			'default' => 0.026,
		],
		'holdMs' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hold ms',
			'description' => 'How long the done pill stands before it closes back. 0 keeps it until the component remounts.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1500,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dims the control and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'description' => 'Replaces the arrow in the handle.',
			'type' => 'icon',
		],
		'pendingLabel' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Pending announcement',
			'description' => 'Read by screen readers while the confirmation runs.',
			'type' => 'text',
			'default' => 'Working',
		],
	],
	'props' => [
		'label' => [
			'kind' => 'text',
		],
		'doneLabel' => [
			'kind' => 'text',
		],
		'errorLabel' => [
			'kind' => 'text',
		],
		'trackColor' => [
			'kind' => 'color',
		],
		'handleColor' => [
			'kind' => 'color',
		],
		'successColor' => [
			'kind' => 'color',
		],
		'dangerColor' => [
			'kind' => 'color',
		],
		'width' => [
			'kind' => 'number',
		],
		'height' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'returnBounce' => [
			'kind' => 'number',
		],
		'landingDip' => [
			'kind' => 'number',
		],
		'holdMs' => [
			'kind' => 'number',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'icon' => [
			'kind' => 'icon',
		],
		'pendingLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'track',
			'label' => 'Track',
			'type' => 'surface',
			'selector' => '.slide-commit__track',
		],
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
			'selector' => '.slide-commit__text',
		],
		[
			'key' => 'handle',
			'label' => 'Handle',
			'type' => 'box',
			'selector' => '.slide-commit__capsule',
		],
		[
			'key' => 'icon',
			'label' => 'Handle icon',
			'type' => 'text',
			'selector' => '.slide-commit__arrow',
		],
		[
			'key' => 'done',
			'label' => 'Done label',
			'type' => 'text',
			'selector' => '.slide-commit__done',
		],
	],
];
