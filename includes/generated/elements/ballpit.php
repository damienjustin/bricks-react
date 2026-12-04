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
		'count' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Count',
			'description' => 'Number of balls in the pit.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Ball colors, handed out in turn. Hex strings or numbers such as 0x5227ff.',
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
						'hex' => '#ffffff',
					],
					'label' => '#ffffff',
				],
			],
		],
		'material' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Material',
			'description' => 'Surface finish: soft satin, chalky matte, polished gloss, see-through frosted or brushed metal.',
			'type' => 'select',
			'options' => [
				'satin' => 'Satin',
				'matte' => 'Matte',
				'gloss' => 'Gloss',
				'frosted' => 'Frosted',
				'metal' => 'Metal',
			],
			'inline' => true,
			'default' => 'satin',
		],
		'minSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Min size',
			'description' => 'Smallest ball radius. The view is about 18 units tall.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'maxSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Max size',
			'description' => 'Largest ball radius.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'gravity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Gravity',
			'description' => 'Pull toward the floor. 0 lets the balls float, around 0.5 piles them up.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'friction' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Friction',
			'description' => 'How much speed the balls keep each frame. 1 never slows them down.',
			'type' => 'number',
			'step' => 0.001,
			'inline' => true,
			'default' => 0.9975,
		],
		'wallBounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Wall bounce',
			'description' => 'How much speed the balls keep when they hit the edges, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.95,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How bouncy the balls are against each other, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.85,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'How deep the pit is, so balls can sit in front of and behind each other.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'drift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Drift',
			'description' => 'Gentle wandering that keeps floating balls moving on their own.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'followCursor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Follow cursor',
			'description' => 'A ball follows the cursor and shoves the others out of the way.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'cursorSize' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor size',
			'description' => 'Radius of the cursor ball.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'grab' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Grab',
			'description' => 'Press on a ball to pick it up, drag it around and throw it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'clickEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click effect',
			'description' => 'Clicking an empty spot blasts the nearby balls away with a flash of light.',
			'type' => 'select',
			'options' => [
				'burst' => 'Burst',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'burst',
		],
		'lightColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light color',
			'description' => 'Color of the light that follows the cursor and lights up the balls around it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'lightIntensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light intensity',
			'description' => 'Brightness of the cursor light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'exposure' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Exposure',
			'description' => 'Overall brightness of the balls.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'shadows' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadows',
			'description' => 'Strength of the soft shadows where balls touch each other and the floor.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Balls pour in from the top on mount, or burst out from the center when gravity is near zero.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'dpr' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dpr',
			'description' => 'Maximum device pixel ratio, capped at 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
	],
	'props' => [
		'count' => [
			'kind' => 'number',
		],
		'colors' => [
			'kind' => 'colors',
		],
		'material' => [
			'kind' => 'select',
		],
		'minSize' => [
			'kind' => 'number',
		],
		'maxSize' => [
			'kind' => 'number',
		],
		'gravity' => [
			'kind' => 'number',
		],
		'friction' => [
			'kind' => 'number',
		],
		'wallBounce' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'drift' => [
			'kind' => 'number',
		],
		'followCursor' => [
			'kind' => 'bool',
		],
		'cursorSize' => [
			'kind' => 'number',
		],
		'grab' => [
			'kind' => 'bool',
		],
		'clickEffect' => [
			'kind' => 'select',
		],
		'lightColor' => [
			'kind' => 'color',
		],
		'lightIntensity' => [
			'kind' => 'number',
		],
		'exposure' => [
			'kind' => 'number',
		],
		'shadows' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
