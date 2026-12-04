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
		'children' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'The text to fill with the gradient.',
			'type' => 'textarea',
			'default' => 'Add a splash of color!',
		],
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Colors of the gradient, in order. The first color is repeated at the end so loops stay seamless.',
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
			'default' => [
				[
					'id' => 'rbb0',
					'color' => [
						'hex' => '#5227ff',
					],
					'label' => '#5227FF',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#ff9ffc',
					],
					'label' => '#FF9FFC',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#b497cf',
					],
					'label' => '#B497CF',
				],
			],
		],
		'animationSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation speed',
			'description' => 'Seconds for one full cycle of the animation.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'variant' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Variant',
			'description' => 'How the colors move. Linear slides a gradient through the text, flow drifts soft blobs of color around like a living mesh gradient and conic swings colors around the center.',
			'type' => 'select',
			'options' => [
				'linear' => 'Linear',
				'flow' => 'Flow',
				'conic' => 'Conic',
			],
			'inline' => true,
			'default' => 'linear',
		],
		'angle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Angle',
			'description' => 'Direction of the gradient in degrees. 90 runs left to right, 180 top to bottom.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 90,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'How broad the colors are. Higher values show fewer colors at once in longer, calmer bands.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'yoyo' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Yoyo',
			'description' => 'Eases back and forth instead of scrolling the gradient in one direction forever.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'A soft bloom of the gradient colors around the letters, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'showBorder' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Show border',
			'description' => 'Wraps the text in a pill with an animated gradient outline that works on any background.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'borderWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border width',
			'description' => 'Thickness of the outline in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Holds the colors still while the pointer is over the text.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'followPointer' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Follow pointer',
			'description' => 'While hovered, the colors are drawn toward the pointer.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'children' => [
			'kind' => 'text',
		],
		'colors' => [
			'kind' => 'colors',
		],
		'animationSpeed' => [
			'kind' => 'number',
		],
		'variant' => [
			'kind' => 'select',
		],
		'angle' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'yoyo' => [
			'kind' => 'bool',
		],
		'glow' => [
			'kind' => 'number',
		],
		'showBorder' => [
			'kind' => 'bool',
		],
		'borderWidth' => [
			'kind' => 'number',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
		'followPointer' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'content',
			'label' => 'Text',
			'type' => 'text',
			'selector' => '.gradient-text__content',
		],
		[
			'key' => 'frame',
			'label' => 'Frame',
			'type' => 'surface',
			'selector' => '.gradient-text__inner',
		],
	],
];
