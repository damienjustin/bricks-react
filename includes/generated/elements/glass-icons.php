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
			'description' => 'Icons to show. Each item takes an icon, a label and a color, plus an optional href, target, onClick, id and className. Color is a preset name (blue, purple, red, indigo, orange, green, teal, pink, graphite, silver) or any CSS color or gradient.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'color' => [
					'label' => 'Color',
					'description' => 'Any CSS color, or one of the glass gradients: blue, purple, red, indigo, orange, green, teal, pink, graphite, silver.',
					'type' => 'color',
				],
				'href' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'target' => [
					'label' => 'Link target',
					'type' => 'select',
					'options' => [
						'' => '—',
						'_blank' => 'Blank',
					],
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Files',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-files',
					],
					'color' => [
						'raw' => 'blue',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'Books',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-book',
					],
					'color' => [
						'raw' => 'purple',
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'Health',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-heart',
					],
					'color' => [
						'raw' => 'red',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Weather',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-cloud',
					],
					'color' => [
						'raw' => 'indigo',
					],
				],
				[
					'id' => 'rbb4',
					'label' => 'Notes',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-pencil',
					],
					'color' => [
						'raw' => 'orange',
					],
				],
				[
					'id' => 'rbb5',
					'label' => 'Stats',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-bar-chart',
					],
					'color' => [
						'raw' => 'green',
					],
				],
			],
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Width and height of each icon in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 82,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between the icons in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 66,
		],
		'columns' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Columns',
			'description' => 'Icons per row. They wrap to fewer columns when there is not enough room.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 3,
		],
		'roundness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Roundness',
			'description' => 'Corner rounding, from 0 for square to 1 for a circle.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'refraction' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Refraction',
			'description' => 'How strongly the glass bends what is behind it around its edge. Works in Chromium browsers.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'bevel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Bevel',
			'description' => 'Width of the curved glass edge, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'dispersion' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dispersion',
			'description' => 'Rainbow fringing where the edge bends the light, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'frost' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Frost',
			'description' => 'How much the glass blurs what is behind it, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'shine' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shine',
			'description' => 'Strength of the light catching the glass edge, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.85,
		],
		'tint' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tint',
			'description' => 'Color of the glass.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#dfdfdf',
			],
		],
		'tintOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tint opacity',
			'description' => 'How strongly the tint colors the glass, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'iconColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Icon color',
			'description' => 'Color of the icons on the glass. Defaults to white, or near black on clear glass in the light theme.',
			'type' => 'color',
			'inline' => true,
		],
		'plate' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Plate',
			'description' => 'Colored shape behind the glass: a tilted card, a shifted card, a disc or nothing for clear glass.',
			'type' => 'select',
			'options' => [
				'tilt' => 'Tilt',
				'offset' => 'Offset',
				'circle' => 'Circle',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'tilt',
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Angle of the tilted card in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 30,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'How far the shifted card or disc peeks out from behind the glass, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'hover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover',
			'description' => 'Hover animation. Lift raises the glass and swings the card, float raises the glass and press pushes it in.',
			'type' => 'select',
			'options' => [
				'lift' => 'Lift',
				'float' => 'Float',
				'press' => 'Press',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'press',
		],
		'parallax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax',
			'description' => 'How far the card behind the glass drifts with the pointer, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'labels' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Labels',
			'description' => 'When the labels under the icons are shown.',
			'type' => 'select',
			'options' => [
				'hover' => 'Hover',
				'always' => 'Always',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'hover',
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Plays an entrance the first time the icons scroll into view: the glass settles and the cards swing out.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color scheme of the labels and glass edges.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'icon' => [
					'type' => 'icon',
				],
				'label' => [
					'type' => 'text',
				],
				'color' => [
					'type' => 'color',
				],
				'href' => [
					'type' => 'link',
				],
				'target' => [
					'type' => 'select',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Files',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-files',
					],
					'color' => [
						'raw' => 'blue',
					],
				],
				[
					'id' => 'rbb1',
					'label' => 'Books',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-book',
					],
					'color' => [
						'raw' => 'purple',
					],
				],
				[
					'id' => 'rbb2',
					'label' => 'Health',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-heart',
					],
					'color' => [
						'raw' => 'red',
					],
				],
				[
					'id' => 'rbb3',
					'label' => 'Weather',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-cloud',
					],
					'color' => [
						'raw' => 'indigo',
					],
				],
				[
					'id' => 'rbb4',
					'label' => 'Notes',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-pencil',
					],
					'color' => [
						'raw' => 'orange',
					],
				],
				[
					'id' => 'rbb5',
					'label' => 'Stats',
					'icon' => [
						'library' => 'themify',
						'icon' => 'ti-bar-chart',
					],
					'color' => [
						'raw' => 'green',
					],
				],
			],
		],
		'size' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'columns' => [
			'kind' => 'number',
		],
		'roundness' => [
			'kind' => 'number',
		],
		'refraction' => [
			'kind' => 'number',
		],
		'bevel' => [
			'kind' => 'number',
		],
		'dispersion' => [
			'kind' => 'number',
		],
		'frost' => [
			'kind' => 'number',
		],
		'shine' => [
			'kind' => 'number',
		],
		'tint' => [
			'kind' => 'color',
		],
		'tintOpacity' => [
			'kind' => 'number',
		],
		'iconColor' => [
			'kind' => 'color',
		],
		'plate' => [
			'kind' => 'select',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'hover' => [
			'kind' => 'select',
		],
		'parallax' => [
			'kind' => 'number',
		],
		'labels' => [
			'kind' => 'select',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'theme' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'glyph',
			'label' => 'Icons',
			'type' => 'text',
			'selector' => '.glass-icon-glyph',
		],
		[
			'key' => 'label',
			'label' => 'Labels',
			'type' => 'box',
			'selector' => '.glass-icon-label',
		],
	],
];
