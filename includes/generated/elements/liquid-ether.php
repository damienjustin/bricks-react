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
			'description' => 'Colors from slow to fast flow. Calm areas take the first color, the fastest currents the last.',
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
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'Brightness of the flow.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'mouseForce' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse force',
			'description' => 'How strongly the cursor pushes the liquid.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 20,
		],
		'cursorSize' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor size',
			'description' => 'Size of the area the cursor stirs, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'persistence' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Persistence',
			'description' => 'How long the motion lingers before it settles, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.75,
		],
		'viscosity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Viscosity',
			'description' => 'How thick the liquid is, from 0 to 1. Thicker liquid moves in broad, slow swirls.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'resolution' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Resolution',
			'description' => 'Detail of the simulation, from 0.1 to 1. Lower values are faster and softer.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'autoDemo' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Auto demo',
			'description' => 'Stirs the liquid on its own while the cursor is away.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'autoSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Auto speed',
			'description' => 'Speed of the automatic stirring.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'autoIntensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Auto intensity',
			'description' => 'Strength of the automatic stirring compared with the cursor.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.2,
		],
		'autoResumeDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Auto resume delay',
			'description' => 'Milliseconds without input before the automatic stirring resumes.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1000,
		],
		'clickBurst' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click burst',
			'description' => 'Clicking shoots a puff of liquid in the direction the cursor was moving.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'bounceEdges' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce edges',
			'description' => 'The liquid bounces off the edges instead of flowing out of view.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'A swirl sweeps out from the center on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Renders the flow as soft ink for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Solid color behind the flow. Leave transparent to show the page through.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
		],
		'maxDevicePixelRatio' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max device pixel ratio',
			'description' => 'Highest pixel ratio the canvas renders at.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
	],
	'props' => [
		'colors' => [
			'kind' => 'colors',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'mouseForce' => [
			'kind' => 'number',
		],
		'cursorSize' => [
			'kind' => 'number',
		],
		'persistence' => [
			'kind' => 'number',
		],
		'viscosity' => [
			'kind' => 'number',
		],
		'resolution' => [
			'kind' => 'number',
		],
		'autoDemo' => [
			'kind' => 'bool',
		],
		'autoSpeed' => [
			'kind' => 'number',
		],
		'autoIntensity' => [
			'kind' => 'number',
		],
		'autoResumeDelay' => [
			'kind' => 'number',
		],
		'clickBurst' => [
			'kind' => 'bool',
		],
		'bounceEdges' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'maxDevicePixelRatio' => [
			'kind' => 'number',
		],
	],
];
