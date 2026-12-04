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
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'Cards to show. Each takes label, title, description, icon, image, visual, content, href, onClick, colSpan and rowSpan.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'text',
				],
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'visual' => [
					'label' => 'Visual',
					'type' => 'select',
					'options' => [
						'' => '—',
						'analytics' => 'Analytics',
						'dashboard' => 'Dashboard',
						'collaboration' => 'Collaboration',
						'automation' => 'Automation',
						'integration' => 'Integration',
						'security' => 'Security',
					],
				],
				'href' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'colSpan' => [
					'label' => 'Column span',
					'type' => 'number',
					'step' => 0.1,
				],
				'rowSpan' => [
					'label' => 'Row span',
					'type' => 'number',
					'step' => 0.1,
				],
			],
		],
		'columns' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Columns',
			'description' => 'Columns on wide screens. Drops to 2, then 1, as the grid gets narrower.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 4,
		],
		'rowHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Row height',
			'description' => 'Height of one row, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between cards, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the cards, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 20,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color theme of the cards.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'glowColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow color',
			'description' => 'Color of the lights and the accents in the artwork. Takes hex or "r, g, b".',
			'type' => 'color',
			'inline' => true,
		],
		'enableBorderGlow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Enable border glow',
			'description' => 'Lights up the card edges near the cursor, across neighboring cards too.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'enableSpotlight' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Enable spotlight',
			'description' => 'A soft light follows the cursor inside the hovered card.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'spotlightRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spotlight radius',
			'description' => 'Size of the cursor light, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 300,
		],
		'enableStars' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Enable stars',
			'description' => 'Fine specks of light drift up around the cursor in the hovered card.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'particleCount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Particle count',
			'description' => 'Number of specks in each card.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 24,
		],
		'enableTilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Enable tilt',
			'description' => 'Tilts the hovered card toward the cursor.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'enableMagnetism' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Enable magnetism',
			'description' => 'The hovered card leans a few pixels toward the cursor.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'clickEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click effect',
			'description' => 'Clicking sends a ring of light across the grid and replays the card artwork.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'textAutoHide' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text auto hide',
			'description' => 'Keeps titles to one line and descriptions to two.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Cards rise in one by one and their artwork plays when the grid scrolls into view.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'disableAnimations' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Disable animations',
			'description' => 'Turns off all motion. Reduced motion settings do the same.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'title' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'text',
				],
				'icon' => [
					'type' => 'icon',
				],
				'image' => [
					'type' => 'image',
				],
				'visual' => [
					'type' => 'select',
				],
				'href' => [
					'type' => 'link',
				],
				'colSpan' => [
					'type' => 'number',
				],
				'rowSpan' => [
					'type' => 'number',
				],
			],
		],
		'columns' => [
			'kind' => 'number',
		],
		'rowHeight' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'theme' => [
			'kind' => 'select',
		],
		'glowColor' => [
			'kind' => 'color',
		],
		'enableBorderGlow' => [
			'kind' => 'bool',
		],
		'enableSpotlight' => [
			'kind' => 'bool',
		],
		'spotlightRadius' => [
			'kind' => 'number',
		],
		'enableStars' => [
			'kind' => 'bool',
		],
		'particleCount' => [
			'kind' => 'number',
		],
		'enableTilt' => [
			'kind' => 'bool',
		],
		'enableMagnetism' => [
			'kind' => 'bool',
		],
		'clickEffect' => [
			'kind' => 'bool',
		],
		'textAutoHide' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'disableAnimations' => [
			'kind' => 'bool',
		],
	],
];
