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
		'children' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Fixed text',
			'description' => 'The text that dodges. Empty: a pill that says the taunts below, one per dodge (made for dark backgrounds: see Ink color).',
			'type' => 'textarea',
			'default' => 'Catch me',
		],
		'taunts' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Taunts',
			'description' => 'Used when Fixed text is empty. The pill says the next one at each dodge; the last one once it gives up or is caught.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'text' => 'Catch me',
				],
				[
					'id' => 'rbb1',
					'text' => 'Nope',
				],
				[
					'id' => 'rbb2',
					'text' => 'Too slow',
				],
				[
					'id' => 'rbb3',
					'text' => 'Almost',
				],
				[
					'id' => 'rbb4',
					'text' => 'Okay, okay',
				],
			],
		],
		'notice' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Touch notice',
			'description' => 'Shown under the field on touch screens, where nothing can dodge.',
			'type' => 'text',
		],
		'inkColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ink color',
			'description' => 'The pill tint and text, the caught fill and the focus ring all derive from it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'contrastColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Contrast color',
			'description' => 'Text colour while the pill is caught.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#18181b',
			],
		],
		'fieldHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Field height',
			'description' => 'Height of the invisible field in pixels; its width is the container.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 240,
		],
		'reach' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reach',
			'description' => 'How far it bolts, in pixels, with the pointer on its home.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 72,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Distance from home at which it starts to react, in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 120,
		],
		'falloff' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Falloff',
			'description' => 'Exponent of the reaction curve. 1 drifts away from far off; 4 only flinches at the last moment.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'fleeDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Flee duration',
			'description' => 'Settle time of the dart, in milliseconds.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 130,
		],
		'returnDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Return duration',
			'description' => 'Settle time of the glide home, in milliseconds.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 620,
		],
		'returnBounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Return bounce',
			'description' => 'Overshoot on the way home. 0.1 is a hair, 0.3 a visible wobble.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'axis' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Axis',
			'description' => 'Which way it may flee.',
			'type' => 'select',
			'options' => [
				'both' => 'Both',
				'x' => 'X',
				'y' => 'Y',
			],
			'inline' => true,
			'default' => 'both',
		],
		'wall' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wall',
			'description' => 'At the edge of the field: stop dead, or fold the overflow back so it rebounds.',
			'type' => 'select',
			'options' => [
				'clamp' => 'Clamp',
				'bounce' => 'Bounce',
			],
			'inline' => true,
			'default' => 'clamp',
		],
		'patience' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Patience',
			'description' => 'Dodges before it gives in and sits still, at least 1. Never wrap a decline or close control in a field that dodges.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Sits still and stops counting; the child stays clickable.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'children' => [
			'kind' => 'text',
		],
		'taunts' => [
			'kind' => 'strings',
		],
		'notice' => [
			'kind' => 'text',
		],
		'inkColor' => [
			'kind' => 'color',
		],
		'contrastColor' => [
			'kind' => 'color',
		],
		'fieldHeight' => [
			'kind' => 'number',
		],
		'reach' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'falloff' => [
			'kind' => 'number',
		],
		'fleeDuration' => [
			'kind' => 'number',
		],
		'returnDuration' => [
			'kind' => 'number',
		],
		'returnBounce' => [
			'kind' => 'number',
		],
		'axis' => [
			'kind' => 'select',
		],
		'wall' => [
			'kind' => 'select',
		],
		'patience' => [
			'kind' => 'number',
		],
		'disabled' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'pill',
			'label' => 'Pill',
			'type' => 'box',
			'selector' => '.dodge-field__pill',
		],
		[
			'key' => 'label',
			'label' => 'Taunt',
			'type' => 'text',
			'selector' => '.dodge-field__label',
		],
		[
			'key' => 'notice',
			'label' => 'Touch notice',
			'type' => 'text',
			'selector' => '.dodge-field__notice',
		],
	],
];
