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
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Two colors that swirl around the ring, then the deep color of the glow behind it.',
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
						'hex' => '#9c43fe',
					],
					'label' => '#9c43fe',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#4cc2e9',
					],
					'label' => '#4cc2e9',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#101499',
					],
					'label' => '#101499',
				],
			],
		],
		'hue' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hue',
			'description' => 'Shifts the hue of every color, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Color the orb sits on. Light colors switch it to a soft, filled style.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Size of the orb relative to the container.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'How soft and wide the glow around the ring is.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'bleed' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Bleed',
			'description' => 'How far the glow bleeds into the inside of the orb. 0 keeps a tight ring.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'wobble' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Wobble',
			'description' => 'How much the ring breathes and warps at rest.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'highlight' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Highlight',
			'description' => 'Brightness of the light that orbits the ring.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'trail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Trail',
			'description' => 'Length of the glowing tail behind the orbiting light. 0 removes it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'tiltX' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt x',
			'description' => 'Tilts the ring back in perspective, in degrees. Positive values push the top away.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'tiltY' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt y',
			'description' => 'Turns the ring sideways in perspective, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of the swirl, the orbiting light and the breathing.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'hoverIntensity' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover intensity',
			'description' => 'How far the ring reaches toward the cursor and how brightly it lights up there.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'rotateOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Rotate on hover',
			'description' => 'Slowly turns the orb while it is hovered.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'forceHoverState' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Force hover state',
			'description' => 'Keeps the hover effect on without hovering.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'followCursor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Follow cursor',
			'description' => 'The orbiting light swings toward the cursor while the orb is hovered.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'clickPulse' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click pulse',
			'description' => 'Clicking the orb makes it pulse and swirl.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Powers the orb on with a spring and a swirl.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Opacity of the whole effect.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the animation.',
			'type' => 'checkbox',
			'inline' => true,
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
		'colors' => [
			'kind' => 'colors',
		],
		'hue' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'size' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'bleed' => [
			'kind' => 'number',
		],
		'wobble' => [
			'kind' => 'number',
		],
		'highlight' => [
			'kind' => 'number',
		],
		'trail' => [
			'kind' => 'number',
		],
		'tiltX' => [
			'kind' => 'number',
		],
		'tiltY' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'hoverIntensity' => [
			'kind' => 'number',
		],
		'rotateOnHover' => [
			'kind' => 'bool',
		],
		'forceHoverState' => [
			'kind' => 'bool',
		],
		'followCursor' => [
			'kind' => 'bool',
		],
		'clickPulse' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'paused' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
