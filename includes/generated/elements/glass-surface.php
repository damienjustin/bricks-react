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
						'text' => 'Glass Surface',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Width in px, or any CSS value like \'100%\'. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '320',
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Height in px, or any CSS value like \'100vh\'. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '76',
		],
		'borderRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border radius',
			'description' => 'Corner radius in px. Not used with a shape.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 38,
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'URL of an SVG or transparent PNG that gives the glass its outline, fitted inside the width and height. Files from another origin need CORS headers.',
			'type' => 'text',
		],
		'refraction' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Refraction',
			'description' => 'Bends what is behind the glass at its edges. Set it to false to use the frosted glass look everywhere.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'renderer' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Renderer',
			'description' => 'How the glass bends light. Auto uses SVG filters in Chromium, which bend anything behind the glass, and WebGL in Safari and Firefox when a backdrop is given. Without a backdrop, those browsers get a frosted glass look. WebGL forces the WebGL glass whenever a backdrop is given.',
			'type' => 'select',
			'options' => [
				'auto' => 'Auto',
				'svg' => 'Svg',
				'webgl' => 'Webgl',
			],
			'inline' => true,
			'default' => 'auto',
		],
		'distortionScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Distortion scale',
			'description' => 'How strongly the edge bends what is behind it. Negative values pull the view inward.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => -180,
		],
		'borderWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border width',
			'description' => 'Width of the bending edge, as a fraction of the shorter side.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.07,
		],
		'blur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur',
			'description' => 'Softness of the transition from the bending edge to the calm center, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 11,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Brightness of the calm center, in %. 50 leaves it undistorted.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'How strongly the calm center holds the view still, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.93,
		],
		'displace' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Displace',
			'description' => 'Blurs the light coming through the glass, for a frosted look.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'redOffset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Red offset',
			'description' => 'Extra bending for the red channel. Different offsets split light into colored fringes.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'greenOffset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Green offset',
			'description' => 'Extra bending for the green channel.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'blueOffset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Blue offset',
			'description' => 'Extra bending for the blue channel.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 20,
		],
		'backgroundOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background opacity',
			'description' => 'Opacity of a soft frosted tint over the glass, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'saturation' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Saturation',
			'description' => 'Saturation of what is seen through the glass.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'xChannel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'X channel',
			'description' => 'Channel of the displacement map that moves pixels sideways.',
			'type' => 'select',
			'options' => [
				'R' => 'R',
				'G' => 'G',
				'B' => 'B',
			],
			'inline' => true,
			'default' => 'R',
		],
		'yChannel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Y channel',
			'description' => 'Channel of the displacement map that moves pixels up and down.',
			'type' => 'select',
			'options' => [
				'R' => 'R',
				'G' => 'G',
				'B' => 'B',
			],
			'inline' => true,
			'default' => 'G',
		],
		'mixBlendMode' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Mix blend mode',
			'description' => 'How the two edge gradients of the displacement map are combined.',
			'type' => 'select',
			'options' => [
				'normal' => 'Normal',
				'multiply' => 'Multiply',
				'screen' => 'Screen',
				'overlay' => 'Overlay',
				'darken' => 'Darken',
				'lighten' => 'Lighten',
				'color-dodge' => 'Color dodge',
				'color-burn' => 'Color burn',
				'hard-light' => 'Hard light',
				'soft-light' => 'Soft light',
				'difference' => 'Difference',
				'exclusion' => 'Exclusion',
				'hue' => 'Hue',
				'saturation' => 'Saturation',
				'color' => 'Color',
				'luminosity' => 'Luminosity',
			],
			'inline' => true,
			'default' => 'difference',
		],
	],
	'props' => [
		'width' => [
			'kind' => 'smart',
		],
		'height' => [
			'kind' => 'smart',
		],
		'borderRadius' => [
			'kind' => 'number',
		],
		'shape' => [
			'kind' => 'text',
		],
		'refraction' => [
			'kind' => 'bool',
		],
		'renderer' => [
			'kind' => 'select',
		],
		'distortionScale' => [
			'kind' => 'number',
		],
		'borderWidth' => [
			'kind' => 'number',
		],
		'blur' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'displace' => [
			'kind' => 'number',
		],
		'redOffset' => [
			'kind' => 'number',
		],
		'greenOffset' => [
			'kind' => 'number',
		],
		'blueOffset' => [
			'kind' => 'number',
		],
		'backgroundOpacity' => [
			'kind' => 'number',
		],
		'saturation' => [
			'kind' => 'number',
		],
		'xChannel' => [
			'kind' => 'select',
		],
		'yChannel' => [
			'kind' => 'select',
		],
		'mixBlendMode' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'surface',
			'label' => 'Surface',
			'type' => 'box',
			'selector' => '.glass-surface',
		],
		[
			'key' => 'content',
			'label' => 'Content area',
			'type' => 'surface',
			'selector' => '.glass-surface__content',
		],
	],
];
