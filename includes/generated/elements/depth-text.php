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
			'description' => 'The word or short phrase rendered as extruded type.',
			'type' => 'text',
			'default' => 'Elevate',
		],
		'layers' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Layers',
			'description' => 'Number of stacked copies that form the extrusion. Clamped to protect the DOM.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 34,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'Spacing in pixels between each layer of the extrusion.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.4,
		],
		'faceColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Face color',
			'description' => 'Color of the crisp front face. Follows the surrounding text color by default.',
			'type' => 'color',
			'inline' => true,
		],
		'depthColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Depth color',
			'description' => 'Tint the extrusion fades into toward the back.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#7c3aed',
			],
		],
		'gradientDepth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Gradient depth',
			'description' => 'Paints the extrusion in the depth color right behind the face and fades it out to the background toward the back.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Resting angle and maximum pointer-driven rotation, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 7.5,
		],
		'pointerTracking' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pointer tracking',
			'description' => 'Enables smoothed pointer parallax on fine pointer devices.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'smoothing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smoothing',
			'description' => 'Damping amount used to ease rotation toward the pointer target.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.14,
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Perspective',
			'description' => 'Perspective distance in pixels for the 3D stack.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 900,
		],
		'autoOrbit' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Auto orbit',
			'description' => 'Adds a subtle orbit when pointer tracking is unavailable or idle.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'orbitSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Orbit speed',
			'description' => 'Speed of the fallback orbit in cycles per second.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'hoverPush' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover push',
			'description' => 'How far hovering presses the text into the page, from 0 to 1. The extrusion compresses on a spring, pressing pushes a little deeper and releasing bounces back. 0 turns it off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'float' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Float',
			'description' => 'Lets the text bob and sway gently while it is not hovered.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'CSS font-size value for the display word.',
			'type' => 'text',
			'default' => 'clamp(3rem, 12cqi, 7rem)',
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Font weight used for every layer. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '900',
		],
		'shadow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow',
			'description' => 'Casts a soft drop shadow behind the extrusion.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'outline' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Outline',
			'description' => 'Draws the extrusion as stacked outlines instead of solid layers.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Grows the extrusion out from the flat face on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'layers' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'faceColor' => [
			'kind' => 'color',
		],
		'depthColor' => [
			'kind' => 'color',
		],
		'gradientDepth' => [
			'kind' => 'bool',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'pointerTracking' => [
			'kind' => 'bool',
		],
		'smoothing' => [
			'kind' => 'number',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'autoOrbit' => [
			'kind' => 'bool',
		],
		'orbitSpeed' => [
			'kind' => 'number',
		],
		'hoverPush' => [
			'kind' => 'number',
		],
		'float' => [
			'kind' => 'bool',
		],
		'fontSize' => [
			'kind' => 'text',
		],
		'fontWeight' => [
			'kind' => 'smart',
		],
		'shadow' => [
			'kind' => 'bool',
		],
		'outline' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'face',
			'label' => 'Front face',
			'type' => 'text',
			'selector' => '.depth-text__face',
		],
		[
			'key' => 'layer',
			'label' => 'Depth layers',
			'type' => 'text',
			'selector' => '.depth-text__layer',
		],
	],
];
