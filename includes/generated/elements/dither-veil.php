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
		'src' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'description' => 'Image to veil. Must be served with CORS headers.',
			'type' => 'image',
			'default' => [
				'url' => 'https://images.unsplash.com/photo-1737071371043-761e02b1ef95?q=80&w=1400&auto=format&fit=crop',
				'external' => true,
			],
		],
		'fit' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fit',
			'description' => 'Show the whole image on the ink, or crop it to fill the container.',
			'type' => 'select',
			'options' => [
				'contain' => 'Contain',
				'cover' => 'Cover',
			],
			'inline' => true,
			'default' => 'contain',
		],
		'pattern' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pattern',
			'description' => 'How the image is broken into dots: an ordered Bayer grid, blue noise stipple, Atkinson or Floyd-Steinberg error diffusion, or diagonal engraving lines.',
			'type' => 'select',
			'options' => [
				'bayer' => 'Bayer',
				'noise' => 'Noise',
				'atkinson' => 'Atkinson',
				'floyd' => 'Floyd',
				'lines' => 'Lines',
			],
			'inline' => true,
			'default' => 'floyd',
		],
		'palette' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Palette',
			'description' => 'Duotone maps brightness between the ink and paper colours. RGB dithers each channel for a retro colour look.',
			'type' => 'select',
			'options' => [
				'duotone' => 'Duotone',
				'rgb' => 'Rgb',
			],
			'inline' => true,
			'default' => 'duotone',
		],
		'pixelSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pixel size',
			'description' => 'Size of each dither cell, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'levels' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Levels',
			'description' => 'Tones per channel. 2 is pure 1-bit, higher values add in-between shades.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 2,
		],
		'inkColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ink color',
			'description' => 'Colour of the darkest tone.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#120f17',
			],
		],
		'paperColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Paper color',
			'description' => 'Colour of the lightest tone.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f4f1ea',
			],
		],
		'contrast' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Contrast',
			'description' => 'Tonal contrast applied before dithering.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.15,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Shifts the image lighter or darker before dithering.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'revealRadius' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Reveal radius',
			'description' => 'Radius of the full-colour window around the cursor, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'How much of the reveal edge dissolves through the dither. 0 is a hard cut.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'linger' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Linger',
			'description' => 'Seconds the revealed trail takes to knit back into dither. 0 turns the trail off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'rimColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Rim color',
			'description' => 'Colour of the cells along the dissolving edge.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a78bfa',
			],
		],
		'rim' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rim',
			'description' => 'Thickness of the coloured rim on the dissolving edge. 0 hides it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'reverse' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reverse',
			'description' => 'Start in full colour and dither wherever the cursor goes.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'wander' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wander',
			'description' => 'Let the reveal drift around on its own while the pointer is away.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'clickBurst' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click burst',
			'description' => 'Clicking sends a ring of colour rippling out across the image.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'src' => [
			'kind' => 'image',
		],
		'fit' => [
			'kind' => 'select',
		],
		'pattern' => [
			'kind' => 'select',
		],
		'palette' => [
			'kind' => 'select',
		],
		'pixelSize' => [
			'kind' => 'number',
		],
		'levels' => [
			'kind' => 'number',
		],
		'inkColor' => [
			'kind' => 'color',
		],
		'paperColor' => [
			'kind' => 'color',
		],
		'contrast' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'revealRadius' => [
			'kind' => 'number',
		],
		'softness' => [
			'kind' => 'number',
		],
		'linger' => [
			'kind' => 'number',
		],
		'rimColor' => [
			'kind' => 'color',
		],
		'rim' => [
			'kind' => 'number',
		],
		'reverse' => [
			'kind' => 'bool',
		],
		'wander' => [
			'kind' => 'bool',
		],
		'clickBurst' => [
			'kind' => 'bool',
		],
	],
];
