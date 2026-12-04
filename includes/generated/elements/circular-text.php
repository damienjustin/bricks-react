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
			'description' => 'The text laid out around the ring. End it with a separator for a seamless loop.',
			'type' => 'text',
			'default' => 'REACT*BITS*COMPONENTS*',
		],
		'spinDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Spin duration',
			'description' => 'Seconds for one full turn. 0 keeps the ring still until it is dragged.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 20,
		],
		'onHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'On hover',
			'description' => 'What happens while the pointer is over the ring. It eases into the new speed and back out, and goBonkers also shrinks it a little.',
			'type' => 'select',
			'options' => [
				'slowDown' => 'Slow down',
				'speedUp' => 'Speed up',
				'pause' => 'Pause',
				'goBonkers' => 'Go bonkers',
			],
			'inline' => true,
			'default' => 'speedUp',
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way the ring turns.',
			'type' => 'select',
			'options' => [
				'clockwise' => 'Clockwise',
				'counterclockwise' => 'Counterclockwise',
			],
			'inline' => true,
			'default' => 'clockwise',
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Lets people grab the ring and fling it. It coasts with inertia, then eases back to its cruise speed.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hoverTilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover tilt',
			'description' => 'How far the ring tilts in 3D toward the pointer, in degrees. 0 turns the tilt off.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 20,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Leans the ring back in perspective, in degrees, so it orbits around the center content like a planet ring.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Diameter of the ring, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Size of the letters, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 24,
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Weight of the letters.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 900,
		],
		'letterSpacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Letter spacing',
			'description' => 'Extra space between letters, in em. Applies when fill is off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the letters and center content. Leave empty to follow the surrounding text color.',
			'type' => 'color',
			'inline' => true,
		],
		'startAngle' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Start angle',
			'description' => 'Where the first letter sits, in degrees clockwise from the top.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'fill' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fill',
			'description' => 'Spreads the letters evenly around the whole ring. Turn it off to keep natural letter spacing and leave a gap.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'repeat' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Repeat',
			'description' => 'How many times the text repeats around the ring. With fill off, each copy gets its own gap.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1,
		],
		'ring' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ring',
			'description' => 'Draws a thin circle just inside the letters.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'ringColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ring color',
			'description' => 'Color of the inner circle. Leave empty to match the letters.',
			'type' => 'color',
			'inline' => true,
		],
		'children' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Center content',
			'description' => 'Text or HTML shown in the middle of the circle. Leave empty for none.',
			'type' => 'textarea',
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'spinDuration' => [
			'kind' => 'number',
		],
		'onHover' => [
			'kind' => 'select',
		],
		'direction' => [
			'kind' => 'select',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'hoverTilt' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'size' => [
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
		'color' => [
			'kind' => 'color',
		],
		'startAngle' => [
			'kind' => 'number',
		],
		'fill' => [
			'kind' => 'bool',
		],
		'repeat' => [
			'kind' => 'number',
		],
		'ring' => [
			'kind' => 'bool',
		],
		'ringColor' => [
			'kind' => 'color',
		],
		'children' => [
			'kind' => 'html',
		],
	],
	'parts' => [
		[
			'key' => 'letter',
			'label' => 'Letters',
			'type' => 'text',
			'selector' => '.circular-text__letter > span',
		],
		[
			'key' => 'center',
			'label' => 'Center content',
			'type' => 'box',
			'selector' => '.circular-text__center',
		],
		[
			'key' => 'ring',
			'label' => 'Ring',
			'type' => 'surface',
			'selector' => '.circular-text__line',
		],
	],
];
