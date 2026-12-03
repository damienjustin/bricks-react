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
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'The words sampled into particle targets.',
			'type' => 'text',
			'default' => 'Future Interfaces',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Particle color at rest. Follows the surrounding text color by default.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'currentColor',
			],
		],
		'highlightColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Highlight color',
			'description' => 'Color particles take on while they fly in or get pushed around. Also colors the glow and the scan line.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5a36',
			],
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'How the text forms. Gather pulls scattered particles together, rain drops them in from above, spiral swirls them into place, and scan assembles the text behind a sweeping line.',
			'type' => 'select',
			'options' => [
				'gather' => 'Gather',
				'rain' => 'Rain',
				'spiral' => 'Spiral',
				'scan' => 'Scan',
			],
			'inline' => true,
			'default' => 'gather',
		],
		'gatherDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Gather duration',
			'description' => 'Milliseconds for the intro to form the text.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1600,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Maximum per-particle delay in milliseconds before it starts moving.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 420,
		],
		'scatter' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scatter',
			'description' => 'How far particles begin from their final spots in the gather and spiral intros.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 190,
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'When the intro plays again after the first formation: never, on hover, or on click.',
			'type' => 'select',
			'options' => [
				'mount' => 'Mount',
				'hover' => 'Hover',
				'click' => 'Click',
			],
			'inline' => true,
			'default' => 'mount',
		],
		'clickBurst' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click burst',
			'description' => 'Clicking blows the particles away from the click point, then they spring back into the text. Off while trigger is click.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'burstStrength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Burst strength',
			'description' => 'How hard and how wide a click burst pushes.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'pointerRepel' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pointer repel',
			'description' => 'Strength of the cursor pushback.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 42,
		],
		'repelRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Repel radius',
			'description' => 'Cursor influence radius in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 120,
		],
		'idleDrift' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle drift',
			'description' => 'Subtle resting motion after the text has formed.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'How each particle is drawn. Line draws short strokes that stretch along their motion and settle into an even hatch.',
			'type' => 'select',
			'options' => [
				'circle' => 'Circle',
				'square' => 'Square',
				'line' => 'Line',
			],
			'inline' => true,
			'default' => 'circle',
		],
		'highlightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Highlight mode',
			'description' => 'Motion lights up particles while they are away from their spot and cools them as they land. Gradient blends the highlight across the text from left to right.',
			'type' => 'select',
			'options' => [
				'motion' => 'Motion',
				'gradient' => 'Gradient',
			],
			'inline' => true,
			'default' => 'motion',
		],
		'particleSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Particle size',
			'description' => 'Rendered size of each particle in CSS pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.2,
		],
		'density' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Density',
			'description' => 'Pixel sampling step for the offscreen glyph canvas. Lower values create more particles.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Adds a soft bloom in the highlight color around highlighted particles.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Canvas text size used for glyph sampling. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => 'clamp(3.5rem, 13vw, 9rem)',
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Font weight used for sampling. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '800',
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'Font family used for sampling. Inherit waits for the surrounding font before sampling.',
			'type' => 'text',
			'default' => 'inherit',
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'color' => [
			'kind' => 'color',
		],
		'highlightColor' => [
			'kind' => 'color',
		],
		'intro' => [
			'kind' => 'select',
		],
		'gatherDuration' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'scatter' => [
			'kind' => 'number',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'clickBurst' => [
			'kind' => 'bool',
		],
		'burstStrength' => [
			'kind' => 'number',
		],
		'pointerRepel' => [
			'kind' => 'number',
		],
		'repelRadius' => [
			'kind' => 'number',
		],
		'idleDrift' => [
			'kind' => 'number',
		],
		'shape' => [
			'kind' => 'select',
		],
		'highlightMode' => [
			'kind' => 'select',
		],
		'particleSize' => [
			'kind' => 'number',
		],
		'density' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'bool',
		],
		'fontSize' => [
			'kind' => 'smart',
		],
		'fontWeight' => [
			'kind' => 'smart',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
	],
];
