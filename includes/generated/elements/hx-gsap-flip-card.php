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
			'label' => 'Fallback title',
			'description' => 'Shown for a card with no title.',
			'type' => 'text',
			'default' => 'GSAP Flip Card',
		],
		'meta' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fallback meta',
			'description' => 'Shown for a card with no meta.',
			'type' => 'text',
			'default' => 'Hyperiux Vault / GSAP Flip / React',
		],
		'description' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Fallback description',
			'description' => 'Shown for a card with no description.',
			'type' => 'textarea',
			'default' => 'A pile of cards that fans into a hero and a rail. Tap any frame and the two trade places, same nodes, measured and tweened, never re-mounted.',
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Cards',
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
				'meta' => [
					'label' => 'Meta',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'textarea',
				],
				'caption' => [
					'label' => 'Caption',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'image' => [
						'url' => 'https://picsum.photos/seed/gsapflipcard1/1600/1200',
						'external' => true,
					],
					'title' => 'The Backhand',
					'meta' => 'Tennis / Studio Studies / 01',
					'description' => 'A backhand cuts across a field of red. The player holds the frame in tension, turning a split-second swing into a study of balance, timing, and control.',
					'alt' => 'Tennis player mid-backhand against a red studio backdrop',
					'caption' => 'The racquet blurs through the frame while the ball hangs still.',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/gsapflipcard2/1600/1200',
						'external' => true,
					],
					'title' => 'Nothing but Net',
					'meta' => 'Basketball / Court Details / 02',
					'description' => 'An orange rim stands sharp against deep blue. The ball meets the net at the tipping point between anticipation and release, with the whole game distilled into one detail.',
					'alt' => 'Basketball dropping through an orange rim on a deep blue background',
					'caption' => 'Caught at the rim, one beat before the net gives way.',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/gsapflipcard3/1600/1200',
						'external' => true,
					],
					'title' => 'Above Ground',
					'meta' => 'Running / Motion Studies / 03',
					'description' => 'Seen from below, a runner stretches across an open sky. With the ground out of sight, each stride becomes a brief moment of flight, all reach, rhythm, and forward drive.',
					'alt' => 'Runner suspended mid-stride against a clear blue sky',
					'caption' => 'Shot from below, mid-stride, with nothing but sky behind.',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/gsapflipcard4/1600/1200',
						'external' => true,
					],
					'title' => 'A Different Gear',
					'meta' => 'Cycling / Style in Sport / 04',
					'description' => 'A black suit and a road bike share an acid-green stage. Precise tailoring meets the clean geometry of carbon, bringing the poise of a fashion portrait to the world of cycling.',
					'alt' => 'Cyclist in a black suit holding a road bike against a lime backdrop',
					'caption' => 'Tailoring and carbon on acid green, staged like a portrait.',
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/gsapflipcard5/1600/1200',
						'external' => true,
					],
					'title' => 'After Hours',
					'meta' => 'Eyewear / Athlete Portraits / 05',
					'description' => 'White shield lenses emerge from the shadows. A narrow band of light traces the athlete’s profile, drawing attention to the sculpted eyewear and the quiet focus behind it.',
					'alt' => 'Profile of an athlete wearing white shield sunglasses in low light',
					'caption' => 'A hard side light picks out the visor and leaves the rest dark.',
				],
			],
		],
		'openLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Open label (screen readers)',
			'description' => '{count} stands for the number of cards.',
			'type' => 'text',
			'default' => 'Open gallery - {count} images',
		],
		'imageLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Card label (screen readers)',
			'description' => 'For cards with no alt text or caption. {n} stands for the card number.',
			'type' => 'text',
			'default' => 'Image {n}',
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
				'meta' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'textarea',
				],
				'caption' => [
					'type' => 'text',
				],
			],
			'autoId' => 'id',
			'demo' => [
				[
					'id' => 'rbb0',
					'image' => [
						'url' => 'https://picsum.photos/seed/gsapflipcard1/1600/1200',
						'external' => true,
					],
					'title' => 'The Backhand',
					'meta' => 'Tennis / Studio Studies / 01',
					'description' => 'A backhand cuts across a field of red. The player holds the frame in tension, turning a split-second swing into a study of balance, timing, and control.',
					'alt' => 'Tennis player mid-backhand against a red studio backdrop',
					'caption' => 'The racquet blurs through the frame while the ball hangs still.',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/gsapflipcard2/1600/1200',
						'external' => true,
					],
					'title' => 'Nothing but Net',
					'meta' => 'Basketball / Court Details / 02',
					'description' => 'An orange rim stands sharp against deep blue. The ball meets the net at the tipping point between anticipation and release, with the whole game distilled into one detail.',
					'alt' => 'Basketball dropping through an orange rim on a deep blue background',
					'caption' => 'Caught at the rim, one beat before the net gives way.',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/gsapflipcard3/1600/1200',
						'external' => true,
					],
					'title' => 'Above Ground',
					'meta' => 'Running / Motion Studies / 03',
					'description' => 'Seen from below, a runner stretches across an open sky. With the ground out of sight, each stride becomes a brief moment of flight, all reach, rhythm, and forward drive.',
					'alt' => 'Runner suspended mid-stride against a clear blue sky',
					'caption' => 'Shot from below, mid-stride, with nothing but sky behind.',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/gsapflipcard4/1600/1200',
						'external' => true,
					],
					'title' => 'A Different Gear',
					'meta' => 'Cycling / Style in Sport / 04',
					'description' => 'A black suit and a road bike share an acid-green stage. Precise tailoring meets the clean geometry of carbon, bringing the poise of a fashion portrait to the world of cycling.',
					'alt' => 'Cyclist in a black suit holding a road bike against a lime backdrop',
					'caption' => 'Tailoring and carbon on acid green, staged like a portrait.',
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/gsapflipcard5/1600/1200',
						'external' => true,
					],
					'title' => 'After Hours',
					'meta' => 'Eyewear / Athlete Portraits / 05',
					'description' => 'White shield lenses emerge from the shadows. A narrow band of light traces the athlete’s profile, drawing attention to the sculpted eyewear and the quiet focus behind it.',
					'alt' => 'Profile of an athlete wearing white shield sunglasses in low light',
					'caption' => 'A hard side light picks out the visor and leaves the rest dark.',
				],
			],
		],
		'openLabel' => [
			'kind' => 'text',
		],
		'imageLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'root',
			'label' => 'Background',
			'type' => 'surface',
			'selector' => '.hxs-gsap-flip-card',
		],
		[
			'key' => 'counter',
			'label' => 'Counter',
			'type' => 'text',
			'selector' => '[data-hx-part=counter]',
		],
		[
			'key' => 'card',
			'label' => 'Card',
			'type' => 'box',
			'selector' => '[data-hx-part=card]',
		],
		[
			'key' => 'image',
			'label' => 'Image',
			'type' => 'surface',
			'selector' => '[data-hx-part=card] img',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
			'selector' => '[data-hx-part=title]',
		],
		[
			'key' => 'meta',
			'label' => 'Meta',
			'type' => 'text',
			'selector' => '[data-hx-part=meta]',
		],
		[
			'key' => 'description',
			'label' => 'Description',
			'type' => 'text',
			'selector' => '[data-hx-part=description]',
		],
		[
			'key' => 'caption',
			'label' => 'Caption',
			'type' => 'text',
			'selector' => '[data-hx-part=caption]',
		],
	],
];
