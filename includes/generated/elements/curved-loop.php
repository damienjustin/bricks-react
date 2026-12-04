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
		'marqueeText' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Marquee text',
			'description' => 'The text that loops along the path. Repeats are joined with a space.',
			'type' => 'text',
			'default' => 'Be ✦ Creative ✦ With ✦ React ✦ Bits ✦',
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'The path the text travels on. Circle closes the loop into a ring that always fits a whole number of repeats.',
			'type' => 'select',
			'options' => [
				'arc' => 'Arc',
				'wave' => 'Wave',
				'circle' => 'Circle',
				'line' => 'Line',
			],
			'inline' => true,
			'default' => 'arc',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the text, or of its outline when outline is on. Follows the surrounding text color by default.',
			'type' => 'color',
			'inline' => true,
		],
		'separator' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Separator',
			'description' => 'A mark placed between repeats, such as ✦ or /. Leave empty to join repeats with a space.',
			'type' => 'text',
		],
		'separatorColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Separator color',
			'description' => 'Paints the separator in its own solid color. Matches the text when left unset.',
			'type' => 'color',
			'inline' => true,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way the text travels. On a circle, right turns clockwise. A drag flips it to the way it was thrown.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'left',
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the text travels along the path. 0 keeps it still until dragged or scrolled.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'scrollBoost' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll boost',
			'description' => 'How much page scrolling speeds the loop up for a moment before it eases back. 0 turns it off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'curveAmount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Curve amount',
			'description' => 'How far the path bends. On the arc it is the dip at the middle (negative arches up), on the wave it sets the wave height.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 400,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Letter size in px for a 1440px wide loop. The whole loop scales with its container.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 96,
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Weight of the letters. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '700',
		],
		'letterSpacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Letter spacing',
			'description' => 'Extra space between letters in px, measured like fontSize.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'edgeFade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Edge fade',
			'description' => 'How much of each side fades out, from 0 to 1. At 1 only the middle stays fully visible.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'outline' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Outline',
			'description' => 'Draws the letters as outlines instead of solid text.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Lets people drag the text and fling it. Rings follow the pointer around. It glides back to its normal speed afterwards.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Eases the text to a stop while the pointer is over it.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'marqueeText' => [
			'kind' => 'text',
		],
		'shape' => [
			'kind' => 'select',
		],
		'color' => [
			'kind' => 'color',
		],
		'separator' => [
			'kind' => 'text',
		],
		'separatorColor' => [
			'kind' => 'color',
		],
		'direction' => [
			'kind' => 'select',
		],
		'speed' => [
			'kind' => 'number',
		],
		'scrollBoost' => [
			'kind' => 'number',
		],
		'curveAmount' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'fontWeight' => [
			'kind' => 'smart',
		],
		'letterSpacing' => [
			'kind' => 'number',
		],
		'edgeFade' => [
			'kind' => 'number',
		],
		'outline' => [
			'kind' => 'bool',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
			'selector' => '.curved-loop-svg text',
		],
	],
];
