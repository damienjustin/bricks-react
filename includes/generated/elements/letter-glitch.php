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
		'glitchColors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glitch colors',
			'description' => 'Up to 8 colors that glitching letters light up in. Light mode defaults to dark ink tones.',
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
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#61dca3',
					],
					'label' => '#61dca3',
				],
			],
		],
		'baseColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Base color',
			'description' => 'Color of the letters at rest. Light mode defaults to near black.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'characters' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Characters',
			'description' => 'Characters to draw. Repeat a character to make it appear more often.',
			'type' => 'textarea',
			'default' => 'ABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$&*()-_+=/[]{};:<>.,0123456789',
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'CSS font family for the letters. Web fonts are drawn once they have loaded.',
			'type' => 'text',
			'default' => 'ui-monospace, ...',
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Size of the letters in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'spacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spacing',
			'description' => 'Room around each letter relative to the font size. 0 packs them like lines of text.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'density' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Density',
			'description' => 'Share of the grid that shows a letter at rest, from 0 to 1. Empty cells still flicker when they glitch.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.9,
		],
		'baseOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Base opacity',
			'description' => 'Opacity of the letters at rest, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.16,
		],
		'glitchAmount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glitch amount',
			'description' => 'How often letters glitch, from 0 (never) to 1 (constantly).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Tempo of the scrambling and glitches. 0 freezes the letters.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'flow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flow',
			'description' => 'Strength of the soft waves of light that drift across the letters, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'smooth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Smooth',
			'description' => 'Fades glitching letters in and out. When off, they flicker on and off instantly.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Lights up and scrambles the letters near the cursor, leaving a trail of glitches when it moves.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'cursorRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor radius',
			'description' => 'Radius of the area around the cursor that reacts, in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 140,
		],
		'clickEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click effect',
			'description' => 'What a click does. Tear rips a horizontal glitch through the rows, burst sends glitches outward.',
			'type' => 'select',
			'options' => [
				'tear' => 'Tear',
				'burst' => 'Burst',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'tear',
		],
		'edgeFade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Edge fade',
			'description' => 'Fades the letters out toward the edges, from 0 to 0.5.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'centerFade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Center fade',
			'description' => 'Clears the letters behind the middle of the container to keep content readable, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Boots the letters in with a flicker on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Switches the default colors to dark ink for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Paints an opaque background behind the letters. Leave it unset for a transparent canvas.',
			'type' => 'color',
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
		'glitchColors' => [
			'kind' => 'colors',
		],
		'baseColor' => [
			'kind' => 'color',
		],
		'characters' => [
			'kind' => 'text',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'spacing' => [
			'kind' => 'number',
		],
		'density' => [
			'kind' => 'number',
		],
		'baseOpacity' => [
			'kind' => 'number',
		],
		'glitchAmount' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'flow' => [
			'kind' => 'number',
		],
		'smooth' => [
			'kind' => 'bool',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'cursorRadius' => [
			'kind' => 'number',
		],
		'clickEffect' => [
			'kind' => 'select',
		],
		'edgeFade' => [
			'kind' => 'number',
		],
		'centerFade' => [
			'kind' => 'number',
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
		'dpr' => [
			'kind' => 'number',
		],
	],
];
