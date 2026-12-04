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
		'hx_layout' => 'Layout',
		'hx_behavior' => 'Behavior',
		'hx_controls' => 'Controls',
		'hx_motion' => 'Motion',
		'hx_style' => 'Style',
		'rbbContent' => 'Content',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'cardWidth' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card width',
			'description' => 'Width of each card in pixels.',
			'type' => 'number',
			'step' => 4,
			'min' => 160,
			'max' => 420,
			'inline' => true,
			'default' => 280,
		],
		'cardHeight' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card height',
			'description' => 'Height of each card in pixels.',
			'type' => 'number',
			'step' => 4,
			'min' => 200,
			'max' => 520,
			'inline' => true,
			'default' => 360,
		],
		'overlap' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Overlap',
			'description' => 'Horizontal overlap between resting cards in pixels.',
			'type' => 'number',
			'step' => 2,
			'min' => 0,
			'max' => 200,
			'inline' => true,
			'default' => 96,
		],
		'pushDistance' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Push distance',
			'description' => 'Distance neighboring cards are pushed aside on hover.',
			'type' => 'number',
			'step' => 5,
			'min' => 100,
			'max' => 400,
			'inline' => true,
			'default' => 235,
		],
		'hoverLift' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Hover lift',
			'description' => 'Vertical lift applied to the hovered card in pixels.',
			'type' => 'number',
			'step' => 2,
			'min' => 0,
			'max' => 100,
			'inline' => true,
			'default' => 30,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'hx_controls',
			'label' => 'Spread',
			'description' => 'Distance cards spread while hovered.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 72,
			'inline' => true,
			'default' => 24,
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Rotation',
			'description' => 'Rotation amount applied to stacked items.',
			'type' => 'number',
			'step' => 1,
			'min' => -180,
			'max' => 180,
			'inline' => true,
			'default' => 7,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Hover animation duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 5,
			'inline' => true,
			'default' => 0.35,
		],
		'borderColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Border color',
			'description' => 'Border color shown around the active card. Transparent by default.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
		],
		'cards' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Cards',
			'type' => 'repeater',
			'titleProperty' => 'quote',
			'fields' => [
				'quote' => [
					'label' => 'Quote',
					'type' => 'textarea',
				],
				'bg' => [
					'label' => 'Card color',
					'type' => 'color',
				],
				'textColor' => [
					'label' => 'Text color',
					'type' => 'color',
				],
				'link' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'newTab' => [
					'label' => 'Open in a new tab',
					'type' => 'checkbox',
				],
				'ctaLabel' => [
					'label' => 'Call to action (this card)',
					'type' => 'text',
				],
				'number' => [
					'label' => 'Number (this card)',
					'type' => 'text',
				],
				'tag' => [
					'label' => 'Tag (not shown)',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'quote' => 'A must-have for anyone looking to save time and boost productivity.',
					'tag' => 'Efficiency',
					'bg' => [
						'hex' => '#e4ff1a',
					],
					'textColor' => [
						'hex' => '#1a1a1a',
					],
				],
				[
					'id' => 'rbb1',
					'quote' => 'This tech has completely streamlined my daily tasks.',
					'tag' => 'Workflow',
					'bg' => [
						'hex' => '#dd1155',
					],
					'textColor' => [
						'hex' => '#ffffff',
					],
				],
				[
					'id' => 'rbb2',
					'quote' => 'Innovative and powerful, yet so easy to use!',
					'tag' => 'Simplicity',
					'bg' => [
						'hex' => '#ff5714',
					],
					'textColor' => [
						'hex' => '#1a1a1a',
					],
				],
				[
					'id' => 'rbb3',
					'quote' => 'It made everything smoother. Highly recommend!',
					'tag' => 'Reliability',
					'bg' => [
						'hex' => '#e980fc',
					],
					'textColor' => [
						'hex' => '#1a1a1a',
					],
				],
				[
					'id' => 'rbb4',
					'quote' => 'Fast, reliable, and user-friendly. Exactly what I needed.',
					'tag' => 'Speed',
					'bg' => [
						'hex' => '#67d6a3',
					],
					'textColor' => [
						'hex' => '#1a1a1a',
					],
				],
				[
					'id' => 'rbb5',
					'quote' => 'I can’t imagine my workflow without it now. Simply amazing!',
					'tag' => 'Impact',
					'bg' => [
						'hex' => '#3454d1',
					],
					'textColor' => [
						'hex' => '#ffffff',
					],
				],
				[
					'id' => 'rbb6',
					'quote' => 'Performance is a game changer. So much smoother now.',
					'tag' => 'Performance',
					'bg' => [
						'hex' => '#b98cff',
					],
					'textColor' => [
						'hex' => '#1a1a1a',
					],
				],
			],
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'type' => 'text',
			'default' => 'Hover Stack Cards',
		],
		'subtitle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Subtitle',
			'description' => 'Hidden on tablets and phones.',
			'type' => 'text',
			'default' => 'Hover any card , so they can pop out.',
		],
		'showHeader' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show title and subtitle',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showSubtitle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show subtitle',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showCta' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show call to action',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'ctaLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Call to action',
			'type' => 'text',
			'default' => 'Explore',
		],
		'ctaIcon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Call to action icon',
			'description' => 'Empty: ↗.',
			'type' => 'icon',
		],
		'showNumbers' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show numbers',
			'description' => 'Each card’s number (01, 02…) unless the card sets its own.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'quoteMarks' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Quote marks',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'cardWidth' => [
			'kind' => 'number',
		],
		'cardHeight' => [
			'kind' => 'number',
		],
		'overlap' => [
			'kind' => 'number',
		],
		'pushDistance' => [
			'kind' => 'number',
		],
		'hoverLift' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'borderColor' => [
			'kind' => 'color',
		],
		'cards' => [
			'kind' => 'items',
			'fields' => [
				'quote' => [
					'type' => 'textarea',
				],
				'bg' => [
					'type' => 'color',
				],
				'textColor' => [
					'type' => 'color',
				],
				'link' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
				'ctaLabel' => [
					'type' => 'text',
				],
				'number' => [
					'type' => 'text',
				],
				'tag' => [
					'type' => 'text',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'quote' => 'A must-have for anyone looking to save time and boost productivity.',
					'tag' => 'Efficiency',
					'bg' => [
						'hex' => '#e4ff1a',
					],
					'textColor' => [
						'hex' => '#1a1a1a',
					],
				],
				[
					'id' => 'rbb1',
					'quote' => 'This tech has completely streamlined my daily tasks.',
					'tag' => 'Workflow',
					'bg' => [
						'hex' => '#dd1155',
					],
					'textColor' => [
						'hex' => '#ffffff',
					],
				],
				[
					'id' => 'rbb2',
					'quote' => 'Innovative and powerful, yet so easy to use!',
					'tag' => 'Simplicity',
					'bg' => [
						'hex' => '#ff5714',
					],
					'textColor' => [
						'hex' => '#1a1a1a',
					],
				],
				[
					'id' => 'rbb3',
					'quote' => 'It made everything smoother. Highly recommend!',
					'tag' => 'Reliability',
					'bg' => [
						'hex' => '#e980fc',
					],
					'textColor' => [
						'hex' => '#1a1a1a',
					],
				],
				[
					'id' => 'rbb4',
					'quote' => 'Fast, reliable, and user-friendly. Exactly what I needed.',
					'tag' => 'Speed',
					'bg' => [
						'hex' => '#67d6a3',
					],
					'textColor' => [
						'hex' => '#1a1a1a',
					],
				],
				[
					'id' => 'rbb5',
					'quote' => 'I can’t imagine my workflow without it now. Simply amazing!',
					'tag' => 'Impact',
					'bg' => [
						'hex' => '#3454d1',
					],
					'textColor' => [
						'hex' => '#ffffff',
					],
				],
				[
					'id' => 'rbb6',
					'quote' => 'Performance is a game changer. So much smoother now.',
					'tag' => 'Performance',
					'bg' => [
						'hex' => '#b98cff',
					],
					'textColor' => [
						'hex' => '#1a1a1a',
					],
				],
			],
		],
		'title' => [
			'kind' => 'text',
		],
		'subtitle' => [
			'kind' => 'text',
		],
		'showHeader' => [
			'kind' => 'bool',
		],
		'showSubtitle' => [
			'kind' => 'bool',
		],
		'showCta' => [
			'kind' => 'bool',
		],
		'ctaLabel' => [
			'kind' => 'text',
		],
		'ctaIcon' => [
			'kind' => 'icon',
		],
		'showNumbers' => [
			'kind' => 'bool',
		],
		'quoteMarks' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'section',
			'label' => 'Section',
			'type' => 'surface',
		],
		[
			'key' => 'header',
			'label' => 'Header',
			'type' => 'text',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'subtitle',
			'label' => 'Subtitle',
			'type' => 'text',
		],
		[
			'key' => 'card',
			'label' => 'Card',
			'type' => 'box',
			'selector' => '[data-hx-part=card]',
		],
		[
			'key' => 'quote',
			'label' => 'Quote',
			'type' => 'text',
			'selector' => '[data-hx-part=quote]',
		],
		[
			'key' => 'divider',
			'label' => 'Divider',
			'type' => 'surface',
			'selector' => '[data-hx-part=divider]',
		],
		[
			'key' => 'ctaIcon',
			'label' => 'Call to action icon',
			'type' => 'button',
			'selector' => '[data-hx-part=cta-icon]',
		],
		[
			'key' => 'cta',
			'label' => 'Call to action',
			'type' => 'text',
			'selector' => '[data-hx-part=cta]',
		],
		[
			'key' => 'number',
			'label' => 'Number',
			'type' => 'text',
			'selector' => '[data-hx-part=number]',
		],
	],
];
