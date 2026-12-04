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
		'hx_motion' => 'motion',
		'hx_layout' => 'layout',
		'hx_stack' => 'stack',
		'hx_colors' => 'colors',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Card transition duration in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 2,
			'inline' => true,
			'default' => 0.7,
		],
		'rounded' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Rounded',
			'description' => 'Card corner radius in pixels.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 60,
			'inline' => true,
			'default' => 20,
		],
		'stackOffsetX' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stack offset x',
			'description' => 'Horizontal offset per card in the collapsed desktop stack.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'stackOffsetY' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stack offset y',
			'description' => 'Vertical offset per card in the collapsed desktop stack.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 9,
		],
		'stackRotation' => [
			'tab' => 'content',
			'group' => 'hx_stack',
			'label' => 'Stack rotation',
			'description' => 'Rotation per card in the collapsed desktop stack, in degrees.',
			'type' => 'number',
			'step' => 1,
			'min' => -15,
			'max' => 15,
			'inline' => true,
			'default' => 0,
		],
		'thumbGap' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Thumb gap',
			'description' => 'Spacing between desktop rail thumbnails in pixels.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 40,
			'inline' => true,
			'default' => 12,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Background color',
			'description' => 'Section background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#e9e9e7',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Text color',
			'description' => 'Primary text color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'mutedColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Muted color',
			'description' => 'Secondary text color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#8a8a86',
			],
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'GSAP transition easing.',
			'type' => 'text',
			'default' => 'power3.inOut',
		],
		'showCounter' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show counter',
			'description' => 'Shows the image counter.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'thumbWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thumb width',
			'description' => 'Code-only configuration for thumbWidth.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 108,
		],
		'thumbHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thumb height',
			'description' => 'Code-only configuration for thumbHeight.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 120,
		],
		'heroWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Hero width',
			'description' => 'Code-only configuration for heroWidth.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 530,
		],
		'heroHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Hero height',
			'description' => 'Code-only configuration for heroHeight.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 670,
		],
		'captionLines' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Caption lines',
			'description' => 'Code-only configuration for captionLines.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 2,
		],
		'captionFadeDuration' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Caption fade duration',
			'description' => 'Fade-out duration in seconds for all text sections.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'captionRevealDuration' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Caption reveal duration',
			'description' => 'Line-reveal duration in seconds for all text sections.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.55,
		],
		'captionLineStagger' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Caption line stagger',
			'description' => 'Stagger between revealed lines across all text sections in seconds.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.07,
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'description' => 'Fallback title for items without a title.',
			'type' => 'text',
			'default' => 'GSAP Flip Card',
		],
		'meta' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Meta',
			'description' => 'Fallback metadata for items without metadata.',
			'type' => 'text',
			'default' => 'Hyperiux Vault / GSAP Flip / React',
		],
		'description' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Description',
			'description' => 'Fallback description for items without a description.',
			'type' => 'textarea',
			'default' => 'A pile of cards that fans into a hero and a rail. Tap any frame and the two trade places, same nodes, measured and tweened, never re-mounted.',
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'Gallery images with optional IDs, alt text, titles, metadata, descriptions and captions; defaults to the built-in gallery.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'caption' => [
					'label' => 'Caption',
					'type' => 'text',
				],
				'meta' => [
					'label' => 'Meta',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'textarea',
				],
			],
		],
	],
	'props' => [
		'duration' => [
			'kind' => 'number',
		],
		'rounded' => [
			'kind' => 'number',
		],
		'stackOffsetX' => [
			'kind' => 'number',
		],
		'stackOffsetY' => [
			'kind' => 'number',
		],
		'stackRotation' => [
			'kind' => 'number',
		],
		'thumbGap' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'mutedColor' => [
			'kind' => 'color',
		],
		'ease' => [
			'kind' => 'text',
		],
		'showCounter' => [
			'kind' => 'bool',
		],
		'thumbWidth' => [
			'kind' => 'number',
		],
		'thumbHeight' => [
			'kind' => 'number',
		],
		'heroWidth' => [
			'kind' => 'number',
		],
		'heroHeight' => [
			'kind' => 'number',
		],
		'captionLines' => [
			'kind' => 'number',
		],
		'captionFadeDuration' => [
			'kind' => 'number',
		],
		'captionRevealDuration' => [
			'kind' => 'number',
		],
		'captionLineStagger' => [
			'kind' => 'number',
		],
		'title' => [
			'kind' => 'text',
		],
		'meta' => [
			'kind' => 'text',
		],
		'description' => [
			'kind' => 'textarea',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'image' => [
					'type' => 'image',
				],
				'alt' => [
					'type' => 'text',
				],
				'title' => [
					'type' => 'text',
				],
				'caption' => [
					'type' => 'text',
				],
				'meta' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'textarea',
				],
			],
			'autoId' => 'id',
		],
	],
];
