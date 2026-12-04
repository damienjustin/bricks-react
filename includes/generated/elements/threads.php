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
			'description' => 'Color of the threads. Any CSS color, or an RGB array from 0 to 1.',
			'type' => 'color',
			'inline' => true,
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Color the outer threads blend toward. Leave it out for a single color.',
			'type' => 'color',
			'inline' => true,
		],
		'lineCount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Line count',
			'description' => 'Number of threads.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 90,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Width of the threads.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'How much the threads soften as they separate. 0 keeps every thread crisp.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.3,
		],
		'amplitude' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Amplitude',
			'description' => 'Height of the waves.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.7,
		],
		'distance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Distance',
			'description' => 'Spacing between the threads. 0 starts them all from a single line.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'waves' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Waves',
			'description' => 'How many waves run along each thread.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.05,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Animation speed. 0 holds the threads still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'split' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Split',
			'description' => 'Where the first thread leaves the bundle, from 0 at the start to 1 at the end.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.04,
		],
		'fray' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fray',
			'description' => 'How gradually the other threads peel away after the first one.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'angle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Angle',
			'description' => 'Direction of the threads in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 25,
		],
		'taper' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Taper',
			'description' => 'How much the outer threads fade away, from 0 for all equally bright to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.85,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Brightness of the threads, from 0.25 to 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.4,
		],
		'parting' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Parting',
			'description' => 'How far the threads move aside around the cursor, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'enableMouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Enable mouse interaction',
			'description' => 'Lets the cursor steer the waves: moving sideways shifts them and moving up and down changes their height.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Fades the edges into the page, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Opacity of the whole effect.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'seed' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Seed',
			'description' => 'Changes the wave pattern.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the animation.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'color' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'lineCount' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'softness' => [
			'kind' => 'number',
		],
		'amplitude' => [
			'kind' => 'number',
		],
		'distance' => [
			'kind' => 'number',
		],
		'waves' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'split' => [
			'kind' => 'number',
		],
		'fray' => [
			'kind' => 'number',
		],
		'angle' => [
			'kind' => 'number',
		],
		'taper' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'parting' => [
			'kind' => 'number',
		],
		'enableMouseInteraction' => [
			'kind' => 'bool',
		],
		'fade' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'seed' => [
			'kind' => 'number',
		],
		'paused' => [
			'kind' => 'bool',
		],
	],
];
