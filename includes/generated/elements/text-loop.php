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
			'description' => 'The phrase repeated along the curve.',
			'type' => 'text',
			'default' => 'React ✦ Bits',
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Built-in curve the text flows along.',
			'type' => 'select',
			'options' => [
				'wave' => 'Wave',
				'circle' => 'Circle',
				'infinity' => 'Infinity',
				'arch' => 'Arch',
				'line' => 'Line',
			],
			'inline' => true,
			'default' => 'wave',
		],
		'path' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Path',
			'description' => 'Custom SVG path data, drawn in a 1200x520 viewBox. Overrides shape when provided.',
			'type' => 'text',
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Travel speed along the path, in units per second.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 90,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Direction the text scrolls around the curve.',
			'type' => 'select',
			'options' => [
				'forward' => 'Forward',
				'reverse' => 'Reverse',
			],
			'inline' => true,
			'default' => 'forward',
		],
		'separator' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Separator',
			'description' => 'Glyph placed between each repetition.',
			'type' => 'text',
			'default' => '✦',
		],
		'curviness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Curviness',
			'description' => 'Amplitude of the wave, or the radius of the closed shapes.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 90,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Rotates the whole loop, in degrees. A slight tilt on a line turns it into a slanted banner.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'cross' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Cross',
			'description' => 'Adds a second band crossing the first in an X and running the other way, with a soft shadow where the top band passes over it. Waves weave into a braid, arches into a lens and circles gain a tilted orbit.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'crossColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Cross color',
			'description' => 'Color of the crossing band. Defaults to a pale tint of ribbonColor, and its text picks black or white for contrast. Without a ribbon it colors the crossing text, which is dimmed by default.',
			'type' => 'color',
			'inline' => true,
		],
		'crossAngle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Cross angle',
			'description' => 'Angle between the two bands, in degrees. The pair stays centered on tilt.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Drag the loop to scrub it, or spin it on a circle. A throw keeps its momentum, then eases back to the normal speed.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'scrollBoost' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll boost',
			'description' => 'How strongly page scrolling pushes the loop. Scrolling down speeds it up, scrolling up slows or reverses it, and it eases back once scrolling stops. 0 turns it off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Font size of the looping text.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 46,
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Font weight of the looping text.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 800,
		],
		'letterSpacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Letter spacing',
			'description' => 'Extra tracking between letters.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'uppercase' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Uppercase',
			'description' => 'Renders the phrase in uppercase.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'outline' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Outline',
			'description' => 'Draws the letters as outlines instead of solid fills.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'outlineWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Outline width',
			'description' => 'Stroke width of the outlined letters.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Fill color of the text. Defaults to white on the ribbon and to the surrounding text color without it.',
			'type' => 'color',
			'inline' => true,
		],
		'ribbon' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ribbon',
			'description' => 'Draws a solid band behind the text along the path.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'ribbonColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ribbon color',
			'description' => 'Color of the band behind the text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#5227ff',
			],
		],
		'ribbonWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ribbon width',
			'description' => 'Thickness of the band behind the text.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 86,
		],
		'edgeFade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Edge fade',
			'description' => 'Fades the loop out toward the left and right edges, from 0 (hard edges) to 1 (wide, soft fade).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Eases the loop to a stop while the pointer is over it, and back up to speed when it leaves.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'shape' => [
			'kind' => 'select',
		],
		'path' => [
			'kind' => 'text',
		],
		'speed' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'separator' => [
			'kind' => 'text',
		],
		'curviness' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'cross' => [
			'kind' => 'bool',
		],
		'crossColor' => [
			'kind' => 'color',
		],
		'crossAngle' => [
			'kind' => 'number',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'scrollBoost' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'fontWeight' => [
			'kind' => 'number',
		],
		'letterSpacing' => [
			'kind' => 'number',
		],
		'uppercase' => [
			'kind' => 'bool',
		],
		'outline' => [
			'kind' => 'bool',
		],
		'outlineWidth' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
		'ribbon' => [
			'kind' => 'bool',
		],
		'ribbonColor' => [
			'kind' => 'color',
		],
		'ribbonWidth' => [
			'kind' => 'number',
		],
		'edgeFade' => [
			'kind' => 'number',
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
			'selector' => '.text-loop-text',
		],
	],
];
