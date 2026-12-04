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
			'description' => 'The text to shine. Children work too.',
			'type' => 'text',
			'default' => 'Just some shiny text!',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Base color of the text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#b5b5b5',
			],
		],
		'shineColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shine color',
			'description' => 'Color of the light passing over it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Seconds for one sweep across the text.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Delay',
			'description' => 'Seconds of rest between sweeps.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'angle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Angle',
			'description' => 'Tilt of the band of light in degrees. 90 is upright, higher leans it forward.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 120,
		],
		'shineWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shine width',
			'description' => 'How wide the band of light is, as a percentage of the text.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'How gently the band fades at its edges, from 0 for a crisp glint to 1 for a soft sheen.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'bands' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Bands',
			'description' => 'How many bands of light follow each other, like reflections sliding across chrome.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'A soft bloom of light that travels with the band, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way the light travels.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'left',
		],
		'easing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Easing',
			'description' => 'Feel of each sweep. Smooth glides in and out, linear keeps an even pace and snappy flashes across with a pause between.',
			'type' => 'select',
			'options' => [
				'smooth' => 'Smooth',
				'linear' => 'Linear',
				'snappy' => 'Snappy',
			],
			'inline' => true,
			'default' => 'smooth',
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'When it shines: on a loop, once each time the pointer enters, or once when scrolled into view.',
			'type' => 'select',
			'options' => [
				'loop' => 'Loop',
				'hover' => 'Hover',
				'view' => 'View',
			],
			'inline' => true,
			'default' => 'loop',
		],
		'yoyo' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Yoyo',
			'description' => 'Sweeps back and forth instead of always starting from the same side.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'followPointer' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Follow pointer',
			'description' => 'While hovered, the light glides after the pointer, then slides off when it leaves.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Freezes the sweep while the pointer is over the text.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Shows plain text with no shine.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'color' => [
			'kind' => 'color',
		],
		'shineColor' => [
			'kind' => 'color',
		],
		'speed' => [
			'kind' => 'number',
		],
		'delay' => [
			'kind' => 'number',
		],
		'angle' => [
			'kind' => 'number',
		],
		'shineWidth' => [
			'kind' => 'number',
		],
		'softness' => [
			'kind' => 'number',
		],
		'bands' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'easing' => [
			'kind' => 'select',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'yoyo' => [
			'kind' => 'bool',
		],
		'followPointer' => [
			'kind' => 'bool',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
		'disabled' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'glow',
			'label' => 'Glow',
			'type' => 'text',
			'selector' => '.shiny-text__glow',
		],
	],
];
