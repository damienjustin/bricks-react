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
		'children' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'The text content that will display the glitch effect.',
			'type' => 'textarea',
			'default' => 'React Bits',
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mode',
			'description' => 'Style of glitch. Slices shifts bands of the text sideways, rgb splits it into jittering color channels, scan sweeps a displaced band down through it and noise briefly swaps letters for glyphs.',
			'type' => 'select',
			'options' => [
				'slices' => 'Slices',
				'rgb' => 'Rgb',
				'scan' => 'Scan',
				'noise' => 'Noise',
			],
			'inline' => true,
			'default' => 'slices',
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'When it glitches: all the time, while hovered, or in a short burst on each click.',
			'type' => 'select',
			'options' => [
				'always' => 'Always',
				'hover' => 'Hover',
				'click' => 'Click',
			],
			'inline' => true,
			'default' => 'always',
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Multiplier for the animation speed. Higher values slow down the glitch effect.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'How often and how far it glitches, from 0 (calm) to 1 (constant, wide jolts).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'burstDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Burst duration',
			'description' => 'Length of the burst played on each click with the click trigger, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'flicker' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flicker',
			'description' => 'Adds quick, subtle dips in opacity while it glitches.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'offset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Offset',
			'description' => 'How far the glitched slices shift sideways, in px. The colored shadows grow with it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'skew' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Skew',
			'description' => 'How far the text shears sideways during a jolt, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'enableShadows' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Enable shadows',
			'description' => 'Toggle the glitch colors. Without them every mode stays in the text color.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'shadowColors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow colors',
			'description' => 'The two glitch colors: the shadows on the shifted slices, the split channels and the swapped glyphs.',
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
						'hex' => '#ff0000',
					],
					'label' => '#ff0000',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#00ffff',
					],
					'label' => '#00ffff',
				],
			],
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the text. Follows the surrounding text color by default.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'currentColor',
			],
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Font size of the text. Numbers are in px. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => 'clamp(2rem, 10vw, 8rem)',
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Font weight of the text. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '900',
		],
		'enableOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Enable on hover',
			'description' => 'Same as trigger="hover": the glitch only runs while the text is hovered.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'children' => [
			'kind' => 'text',
		],
		'mode' => [
			'kind' => 'select',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'speed' => [
			'kind' => 'number',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'burstDuration' => [
			'kind' => 'number',
		],
		'flicker' => [
			'kind' => 'bool',
		],
		'offset' => [
			'kind' => 'number',
		],
		'skew' => [
			'kind' => 'number',
		],
		'enableShadows' => [
			'kind' => 'bool',
		],
		'shadowColors' => [
			'kind' => 'colors',
		],
		'color' => [
			'kind' => 'color',
		],
		'fontSize' => [
			'kind' => 'smart',
		],
		'fontWeight' => [
			'kind' => 'smart',
		],
		'enableOnHover' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
			'selector' => '.glitch__text',
		],
		[
			'key' => 'char',
			'label' => 'Letters',
			'type' => 'text',
			'selector' => '.glitch__char',
		],
		[
			'key' => 'slice',
			'label' => 'Glitch copies',
			'type' => 'text',
			'selector' => '.glitch__slice',
		],
	],
];
