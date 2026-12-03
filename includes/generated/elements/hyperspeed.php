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
		'tailColors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tail colors',
			'description' => 'Colors of the lights moving away on the left road. Defaults to magentas and violet.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'color' => [
					'label' => 'Color',
					'type' => 'color',
				],
				'label' => [
					'label' => 'Name (optional)',
					'type' => 'text',
				],
			],
		],
		'headColors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Head colors',
			'description' => 'Colors of the oncoming lights on the right road. Defaults to cyan and deep blues.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'color' => [
					'label' => 'Color',
					'type' => 'color',
				],
				'label' => [
					'label' => 'Name (optional)',
					'type' => 'text',
				],
			],
		],
		'poleColors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pole colors',
			'description' => 'Colors of the light poles along both shoulders.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'color' => [
					'label' => 'Color',
					'type' => 'color',
				],
				'label' => [
					'label' => 'Name (optional)',
					'type' => 'text',
				],
			],
		],
		'curve' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Curve',
			'description' => 'Shape of the road. Switching between curves morphs the road smoothly.',
			'type' => 'select',
			'options' => [
				'straight' => 'Straight',
				'gentle' => 'Gentle',
				'winding' => 'Winding',
				'hills' => 'Hills',
				'racing' => 'Racing',
				'deep' => 'Deep',
			],
			'inline' => true,
			'default' => 'winding',
		],
		'curvature' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Curvature',
			'description' => 'How strongly the road bends. 0 is straight.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Cruising speed of the traffic, poles and road markings.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'boost' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Boost',
			'description' => 'Speed multiplier while the pointer is held down. The lights stretch into longer trails as it kicks in.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'fov' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fov',
			'description' => 'Camera field of view in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 90,
		],
		'boostFov' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Boost fov',
			'description' => 'Field of view while boosting. The camera springs between the two for a punchy warp.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 130,
		],
		'lanes' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lanes',
			'description' => 'Lanes on each side of the road.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'roadWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Road width',
			'description' => 'Width of each side of the road.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'medianWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Median width',
			'description' => 'Width of the strip between the two sides.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'density' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Density',
			'description' => 'Cars on each side of the road, up to 160.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'trailLength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Trail length',
			'description' => 'Length of the light trails.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'lightSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light size',
			'description' => 'Thickness of the light trails.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'poles' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Poles',
			'description' => 'Light poles on each shoulder, up to 80. 0 removes them.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 20,
		],
		'poleHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pole height',
			'description' => 'Height of the light poles.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'dust' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dust',
			'description' => 'Speed streaks flying past in the air, up to 1500. They stretch into warp lines while boosting.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Soft bloom around every light. Dense traffic glows brighter. 0 turns it off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'reflections' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reflections',
			'description' => 'How much the lights reflect on the road, like wet asphalt at night.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'roadOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Road opacity',
			'description' => 'Opacity of the road and its markings. Lower it to let your page show through under the traffic. Reflections fade with it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'steer' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Steer',
			'description' => 'How far the camera drifts and turns toward the pointer.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'roadColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Road color',
			'description' => 'Color of the asphalt. The median strip takes a slightly lighter shade. Follows the theme when not set.',
			'type' => 'color',
			'inline' => true,
		],
		'lineColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line color',
			'description' => 'Color of the lane markings. Follows the theme when not set.',
			'type' => 'color',
			'inline' => true,
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'description' => 'Color behind the road, which the road fades into. Leave it unset to keep the canvas transparent so your page shows through.',
			'type' => 'color',
			'inline' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Dark renders glowing light trails. Light renders crisp colored trails on a pale road.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Click and hold to boost, and let the camera follow the pointer.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'boosting' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Boosting',
			'description' => 'Turns the boost on from your own code, for example while something loads.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'tailColors' => [
			'kind' => 'colors',
		],
		'headColors' => [
			'kind' => 'colors',
		],
		'poleColors' => [
			'kind' => 'colors',
		],
		'curve' => [
			'kind' => 'select',
		],
		'curvature' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'boost' => [
			'kind' => 'number',
		],
		'fov' => [
			'kind' => 'number',
		],
		'boostFov' => [
			'kind' => 'number',
		],
		'lanes' => [
			'kind' => 'number',
		],
		'roadWidth' => [
			'kind' => 'number',
		],
		'medianWidth' => [
			'kind' => 'number',
		],
		'density' => [
			'kind' => 'number',
		],
		'trailLength' => [
			'kind' => 'number',
		],
		'lightSize' => [
			'kind' => 'number',
		],
		'poles' => [
			'kind' => 'number',
		],
		'poleHeight' => [
			'kind' => 'number',
		],
		'dust' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'reflections' => [
			'kind' => 'number',
		],
		'roadOpacity' => [
			'kind' => 'number',
		],
		'steer' => [
			'kind' => 'number',
		],
		'roadColor' => [
			'kind' => 'color',
		],
		'lineColor' => [
			'kind' => 'color',
		],
		'background' => [
			'kind' => 'color',
		],
		'theme' => [
			'kind' => 'select',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'boosting' => [
			'kind' => 'bool',
		],
	],
];
