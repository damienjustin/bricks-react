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
			'name' => 'block',
			'label' => 'Content',
			'children' => [
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'Star React Bits on GitHub!',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'padding' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Padding',
			'description' => 'Distance in pixels around the element where the cursor starts to pull it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'magnetStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Magnet strength',
			'description' => 'How far the element follows the cursor. The offset is divided by this value, so 1 follows the cursor and higher values move less.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'exclusive' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Exclusive',
			'description' => 'When several magnets are in range, only the nearest exclusive one is pulled. Turn it off to let a group, like dock icons, lean toward the cursor together.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'axis' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Axis',
			'description' => 'Limits the movement to one axis.',
			'type' => 'select',
			'options' => [
				'both' => 'Both',
				'x' => 'X',
				'y' => 'Y',
			],
			'inline' => true,
			'default' => 'both',
		],
		'maxOffset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max offset',
			'description' => 'Caps how far the element can move from its resting place, in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Maximum 3D tilt toward the cursor, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Scale of the element while the cursor pulls it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'spring__stiffness' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Spring stiffness',
			'type' => 'number',
			'step' => 1,
			'default' => 170,
			'inline' => true,
		],
		'spring__damping' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Spring damping',
			'type' => 'number',
			'step' => 1,
			'default' => 16,
			'inline' => true,
		],
		'spring__mass' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Spring mass',
			'type' => 'number',
			'step' => 0.1,
			'default' => 1,
			'inline' => true,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Turns the effect off and lets the element spring back to rest.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'padding' => [
			'kind' => 'number',
		],
		'magnetStrength' => [
			'kind' => 'number',
		],
		'exclusive' => [
			'kind' => 'bool',
		],
		'axis' => [
			'kind' => 'select',
		],
		'maxOffset' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'spring' => [
			'kind' => 'struct',
			'fields' => [
				'stiffness' => 'number',
				'damping' => 'number',
				'mass' => 'number',
			],
		],
		'disabled' => [
			'kind' => 'bool',
		],
	],
];
