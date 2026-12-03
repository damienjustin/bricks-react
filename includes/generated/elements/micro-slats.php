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
		'preset' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Preset',
			'description' => 'A starting look for the sea. Every wave prop below overrides the preset value when you pass it. Signal turns the field into a flat, equalizer style wall.',
			'type' => 'select',
			'options' => [
				'swell' => 'Swell',
				'tide' => 'Tide',
				'storm' => 'Storm',
				'signal' => 'Signal',
			],
			'inline' => true,
			'default' => 'swell',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the slats.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a855f7',
			],
		],
		'glintColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glint color',
			'description' => 'Color the slats shift towards on wave crests and in the light the cursor leaves.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Color behind the slats. Pass transparent to show the page through.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#120f17',
			],
		],
		'slatWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Slat width',
			'description' => 'Width of one slat in CSS pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'slatHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Slat height',
			'description' => 'Full height of one slat in CSS pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 25,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between slats in CSS pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'roundness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Roundness',
			'description' => 'Corner rounding of each slat, from square at 0 to a full pill at 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.75,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the swell. Larger values give longer, calmer waves.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the waves roll. 0 freezes the sea while the cursor can still stir it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Heading of the swell in degrees. 270 rolls straight towards the viewer.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'chop' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Chop',
			'description' => 'Sharpens the crests and flattens the troughs, like wind on the water.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'stretch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stretch',
			'description' => 'How much each slat grows and shrinks with the wave under it. 0 keeps every slat full length.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'glint' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glint',
			'description' => 'Strength of the light caught on the crests.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'contrast' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Contrast',
			'description' => 'Spread between dark troughs and bright crests.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Perspective',
			'description' => 'How far the sea recedes towards a horizon above the top edge. 0 is a flat wall.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'fog' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fog',
			'description' => 'Haze that fades the far rows into the background.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Lets the cursor stir the water. Moving it pushes a real fluid that bends the swell and carries a swirling trail of light, and a click spins out a splash.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'cursorStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor strength',
			'description' => 'Brightness of the light the cursor leaves in the water.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'cursorSize' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor size',
			'description' => 'Radius of the patch of water the cursor pushes, in CSS pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'swirl' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Swirl',
			'description' => 'How strongly the stirred water curls into eddies.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'trail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Trail',
			'description' => 'How long the stirred water and its light linger, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.4,
		],
		'lean' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lean',
			'description' => 'How far the slats tilt with the current. 0 keeps them upright.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Rolls the sea in from the horizon on mount, unfolding the slats row by row.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'introDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro duration',
			'description' => 'Length of the intro in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the waves. The cursor can still stir the water.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'preset' => [
			'kind' => 'select',
		],
		'color' => [
			'kind' => 'color',
		],
		'glintColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'slatWidth' => [
			'kind' => 'number',
		],
		'slatHeight' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'roundness' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'number',
		],
		'chop' => [
			'kind' => 'number',
		],
		'stretch' => [
			'kind' => 'number',
		],
		'glint' => [
			'kind' => 'number',
		],
		'contrast' => [
			'kind' => 'number',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'fog' => [
			'kind' => 'number',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'cursorStrength' => [
			'kind' => 'number',
		],
		'cursorSize' => [
			'kind' => 'number',
		],
		'swirl' => [
			'kind' => 'number',
		],
		'trail' => [
			'kind' => 'number',
		],
		'lean' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'introDuration' => [
			'kind' => 'number',
		],
		'paused' => [
			'kind' => 'bool',
		],
	],
];
