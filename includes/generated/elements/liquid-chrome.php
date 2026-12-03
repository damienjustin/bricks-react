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
			'description' => 'Color of the metal. White is polished chrome, warmer tones give gold or copper.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the chrome flows. 0 freezes it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'amplitude' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Amplitude',
			'description' => 'How strongly the flow swirls and folds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'frequencyX' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Frequency x',
			'description' => 'How tightly the flow folds horizontally.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'frequencyY' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Frequency y',
			'description' => 'How tightly the flow folds vertically.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'detail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Detail',
			'description' => 'Layers of swirl, from 1 to 8. Low values give smooth, heavy shapes, high values intricate ones.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Width of the chrome ribbons.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'How steeply the chrome rises from the surface. Higher values catch more reflections.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'roughness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Roughness',
			'description' => 'Softens the reflections, from a sharp mirror at 0 to a soft, frosted sheen at 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'exposure' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Exposure',
			'description' => 'Brightness of the reflections.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'The cursor leaves a wake in the liquid, clicks send ripples out and the reflections follow the cursor.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'rippleStrength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ripple strength',
			'description' => 'How visible the wake and ripples are.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'rippleSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ripple size',
			'description' => 'Size of the wake and ripples.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'How much the reflections sway and turn toward the cursor. 0 keeps the light still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'The chrome rises from the surface when it mounts.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Lights the chrome for light pages, with soft gray contours instead of a dark studio.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'maxDevicePixelRatio' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max device pixel ratio',
			'description' => 'Highest pixel ratio the canvas renders at.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
	],
	'props' => [
		'color' => [
			'kind' => 'color',
		],
		'speed' => [
			'kind' => 'number',
		],
		'amplitude' => [
			'kind' => 'number',
		],
		'frequencyX' => [
			'kind' => 'number',
		],
		'frequencyY' => [
			'kind' => 'number',
		],
		'detail' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'roughness' => [
			'kind' => 'number',
		],
		'exposure' => [
			'kind' => 'number',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'rippleStrength' => [
			'kind' => 'number',
		],
		'rippleSize' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'maxDevicePixelRatio' => [
			'kind' => 'number',
		],
	],
];
