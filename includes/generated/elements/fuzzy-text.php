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
			'description' => 'The text to draw.',
			'type' => 'textarea',
			'default' => '404',
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Font size as any CSS size or a number in px. Responsive sizes are redrawn when the window resizes. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => 'clamp(2rem, 8vw, 8rem)',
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
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'Font family of the text. \'inherit\' uses the font of the surrounding text.',
			'type' => 'text',
			'default' => 'inherit',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the text. Follows the surrounding text color by default, including theme switches.',
			'type' => 'color',
			'inline' => true,
		],
		'colorSplit' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Color split',
			'description' => 'Splits the text into offset red, green and blue copies that tear apart with the fuzz, from 0 to 1. Dark text splits into print-style cyan, magenta and yellow instead.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'What raises the fuzz. \'hover\' reacts to the pointer, \'always\' holds the hover intensity, \'click\' fires a burst that eases back.',
			'type' => 'select',
			'options' => [
				'hover' => 'Hover',
				'always' => 'Always',
				'click' => 'Click',
			],
			'inline' => true,
			'default' => 'hover',
		],
		'enableHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Enable hover',
			'description' => 'Raises the fuzz to the hover intensity while the pointer is over the text, when trigger is \'hover\'.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'baseIntensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Base intensity',
			'description' => 'How strong the fuzz is at rest.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'hoverIntensity' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover intensity',
			'description' => 'How strong the fuzz is while hovered. With trigger \'always\' it is the constant level, with \'click\' it sets how hard each burst hits.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'fuzzRange' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fuzz range',
			'description' => 'Furthest the strips can shift, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 30,
		],
		'sliceSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Slice size',
			'description' => 'Thickness of each shifted strip, in px. 1 gives a fine fuzz, larger values tear the text into bands.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'fps' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Frames per second',
			'description' => 'Frame rate cap. Lower values look choppier and use less CPU.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 60,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way the strips shift.',
			'type' => 'select',
			'options' => [
				'horizontal' => 'Horizontal',
				'vertical' => 'Vertical',
				'both' => 'Both',
			],
			'inline' => true,
			'default' => 'horizontal',
		],
		'transitionDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Transition duration',
			'description' => 'How many frames the fuzz takes to ease between intensities. 0 switches instantly.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Fades the text in as heavy, coarse static that resolves into clean letters the first time it is seen.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'introDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro duration',
			'description' => 'How long the intro takes to resolve, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1400,
		],
		'clickEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click effect',
			'description' => 'Gives a short burst of full intensity on click when trigger is \'hover\' or \'always\'.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'glitchMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glitch mode',
			'description' => 'Adds bursts of full intensity at a regular interval.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'glitchInterval' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Glitch interval',
			'description' => 'Time between glitch bursts, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 2000,
		],
		'glitchDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Glitch duration',
			'description' => 'Length of each glitch burst, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'gradient' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gradient',
			'description' => 'Two or more colors to fill the text with a left to right gradient instead of a single color.',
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
		'letterSpacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Letter spacing',
			'description' => 'Extra space between letters, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
	],
	'props' => [
		'children' => [
			'kind' => 'text',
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
		'color' => [
			'kind' => 'color',
		],
		'colorSplit' => [
			'kind' => 'number',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'enableHover' => [
			'kind' => 'bool',
		],
		'baseIntensity' => [
			'kind' => 'number',
		],
		'hoverIntensity' => [
			'kind' => 'number',
		],
		'fuzzRange' => [
			'kind' => 'number',
		],
		'sliceSize' => [
			'kind' => 'number',
		],
		'fps' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'transitionDuration' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'introDuration' => [
			'kind' => 'number',
		],
		'clickEffect' => [
			'kind' => 'bool',
		],
		'glitchMode' => [
			'kind' => 'bool',
		],
		'glitchInterval' => [
			'kind' => 'number',
		],
		'glitchDuration' => [
			'kind' => 'number',
		],
		'gradient' => [
			'kind' => 'colors',
		],
		'letterSpacing' => [
			'kind' => 'number',
		],
	],
];
