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
			'description' => 'Image to print. Transparent or plain backgrounds are left unprinted. Must be served with CORS headers.',
			'type' => 'image',
			'default' => [
				'url' => 'https://images.unsplash.com/photo-1693250707557-a846a014b321?q=80&w=1400&auto=format&fit=crop',
				'external' => true,
			],
		],
		'fit' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fit',
			'description' => 'Show the whole image, or crop it to fill the container.',
			'type' => 'select',
			'options' => [
				'contain' => 'Contain',
				'cover' => 'Cover',
			],
			'inline' => true,
			'default' => 'contain',
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mode',
			'description' => 'One ink, two inks at different screen angles, or full color: CMYK on light paper and RGB light on dark paper.',
			'type' => 'select',
			'options' => [
				'mono' => 'Mono',
				'duotone' => 'Duotone',
				'color' => 'Color',
			],
			'inline' => true,
			'default' => 'mono',
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Shape of the halftone marks.',
			'type' => 'select',
			'options' => [
				'dot' => 'Dot',
				'ellipse' => 'Ellipse',
				'square' => 'Square',
				'diamond' => 'Diamond',
				'line' => 'Line',
				'cross' => 'Cross',
			],
			'inline' => true,
			'default' => 'dot',
		],
		'cellSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Cell size',
			'description' => 'Spacing of the halftone screen, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'angle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Angle',
			'description' => 'Rotation of the screen, in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 45,
		],
		'dotScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dot scale',
			'description' => 'Scales every mark. Below 1 keeps them apart, above 1 lets them merge sooner.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'inkColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ink color',
			'description' => 'Color of the printed marks.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#120f17',
			],
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Second ink used in duotone mode.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff4f2a',
			],
		],
		'paperColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Paper color',
			'description' => 'Background the image is printed on. Match it to your page.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'contrast' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Contrast',
			'description' => 'Tonal contrast applied before printing.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.1,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Shifts the image lighter or darker before printing.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'invert' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Invert',
			'description' => 'Prints a negative of the image.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'roughness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Roughness',
			'description' => 'Gives the marks ragged, ink-spread edges, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'misregistration' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Misregistration',
			'description' => 'Offsets the ink layers like a slightly misaligned press, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'revealRadius' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Reveal radius',
			'description' => 'Radius of the area around the cursor where the dots swell into the real photo, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 160,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'Width of the band where the dots grow into the photo. 0 is a hard edge.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'linger' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Linger',
			'description' => 'Seconds the revealed trail takes to shrink back into print. 0 turns the trail off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.2,
		],
		'reverse' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reverse',
			'description' => 'Start as the photo and print wherever the cursor goes.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'wander' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wander',
			'description' => 'Lets the reveal drift around on its own while the pointer is away.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'clickBurst' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click burst',
			'description' => 'Clicking sends a ring of color rippling out through the print.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Grows the dots in from the center on load.',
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
		'mode' => [
			'kind' => 'select',
		],
		'shape' => [
			'kind' => 'select',
		],
		'cellSize' => [
			'kind' => 'number',
		],
		'angle' => [
			'kind' => 'number',
		],
		'dotScale' => [
			'kind' => 'number',
		],
		'inkColor' => [
			'kind' => 'color',
		],
		'accentColor' => [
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
		'invert' => [
			'kind' => 'bool',
		],
		'roughness' => [
			'kind' => 'number',
		],
		'misregistration' => [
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
		'reverse' => [
			'kind' => 'bool',
		],
		'wander' => [
			'kind' => 'bool',
		],
		'clickBurst' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
	],
];
