<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [
		[
			'name' => 'block',
			'label' => 'Content',
			'children' => [
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'Border Glow',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'edgeSensitivity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Edge sensitivity',
			'description' => 'How close the pointer must be to the edge for the glow to appear (0-100).',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 30,
		],
		'glowColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow color',
			'description' => 'HSL values for the glow color, as "H S L" (e.g. "40 80 80").',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => '40 80 80',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Background color of the card.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#120f17',
			],
		],
		'borderRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border radius',
			'description' => 'Corner radius of the card in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 28,
		],
		'glowRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow radius',
			'description' => 'How far the outer glow extends beyond the card in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'glowIntensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow intensity',
			'description' => 'Multiplier for glow opacity (0.1-3.0).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'coneSpread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Cone spread',
			'description' => 'Width of the directional cone mask as a percentage (5-45).',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 25,
		],
		'animated' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animated',
			'description' => 'Play an intro sweep animation on mount.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Array of 3 hex colors for the mesh gradient border, distributed across positions.',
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
		],
	],
	'props' => [
		'edgeSensitivity' => [
			'kind' => 'number',
		],
		'glowColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'borderRadius' => [
			'kind' => 'number',
		],
		'glowRadius' => [
			'kind' => 'number',
		],
		'glowIntensity' => [
			'kind' => 'number',
		],
		'coneSpread' => [
			'kind' => 'number',
		],
		'animated' => [
			'kind' => 'bool',
		],
		'colors' => [
			'kind' => 'colors',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Card',
			'type' => 'box',
			'selector' => '.border-glow-card',
		],
		[
			'key' => 'inner',
			'label' => 'Content area',
			'type' => 'surface',
			'selector' => '.border-glow-inner',
		],
	],
];
