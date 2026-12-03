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
		'rayColor1' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ray color1',
			'description' => 'Color of the first layer of rays, on the upper side of the fan.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffc46b',
			],
		],
		'rayColor2' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ray color2',
			'description' => 'Color of the second layer of rays, on the lower side of the fan.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#96c8ff',
			],
		],
		'blend' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Blend',
			'description' => 'Balance between the two layers, from 0 (only the first color) to 1 (only the second).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'origin' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Origin',
			'description' => 'Corner or side the light shines in from.',
			'type' => 'select',
			'options' => [
				'top-right' => 'Top right',
				'top-left' => 'Top left',
				'bottom-right' => 'Bottom right',
				'bottom-left' => 'Bottom left',
				'right' => 'Right',
				'left' => 'Left',
			],
			'inline' => true,
			'default' => 'top-right',
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the rays shimmer and sway. 0 freezes them.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.5,
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'Brightness of the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'How wide the rays fan out.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'density' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Density',
			'description' => 'How many separate rays the light breaks into. Higher values give finer rays.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'sharpness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sharpness',
			'description' => 'How crisp the edges of the rays are, from soft haze at 0 to defined beams at 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Rotates the rays, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'falloff' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Falloff',
			'description' => 'How quickly the light fades with distance. Lower values let the rays reach further.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.6,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Brightness of the glow where the light enters.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'saturation' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Saturation',
			'description' => 'Color saturation of the light. 0 is grayscale.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'dust' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dust',
			'description' => 'Amount of dust drifting in the light, from 0 to 1. Specks only show inside the rays.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'followMouse' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Follow mouse',
			'description' => 'The rays lean toward the cursor and the ray under it brightens.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseInfluence' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse influence',
			'description' => 'How strongly the rays follow the cursor, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'The rays grow out from their source on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Renders the rays as soft tinted light for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Overall opacity, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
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
		'rayColor1' => [
			'kind' => 'color',
		],
		'rayColor2' => [
			'kind' => 'color',
		],
		'blend' => [
			'kind' => 'number',
		],
		'origin' => [
			'kind' => 'select',
		],
		'speed' => [
			'kind' => 'number',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'density' => [
			'kind' => 'number',
		],
		'sharpness' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'falloff' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'saturation' => [
			'kind' => 'number',
		],
		'dust' => [
			'kind' => 'number',
		],
		'followMouse' => [
			'kind' => 'bool',
		],
		'mouseInfluence' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'maxDevicePixelRatio' => [
			'kind' => 'number',
		],
	],
];
