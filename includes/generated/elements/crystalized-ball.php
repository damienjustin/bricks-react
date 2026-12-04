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
			'description' => 'A complete starting look, color included. Any prop marked from preset overrides the preset value when you pass it.',
			'type' => 'select',
			'options' => [
				'plasma' => 'Plasma',
				'aurora' => 'Aurora',
				'nebula' => 'Nebula',
				'ember' => 'Ember',
				'frost' => 'Frost',
				'solar' => 'Solar',
				'eclipse' => 'Eclipse',
				'abyss' => 'Abyss',
			],
			'inline' => true,
			'default' => 'plasma',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'The one color of the ball. The white-hot rim, its glow and flares, the dust tones, sparks and haze are all derived from it.',
			'type' => 'color',
			'inline' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'The background the ball sits on. Dark renders it as emitted light. Light draws it in crisp ink with a white-hot rim core.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Diameter of the ball as a fraction of the smaller side of the container.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.7,
		],
		'strands' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Strands',
			'description' => 'Number of electric strands braided around the rim, from 1 to 8.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
		],
		'crackle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Crackle',
			'description' => 'How far the strands bend and jitter. Low values hum quietly, high values crackle.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'flares' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flares',
			'description' => 'How far the glow licks outward from the rim in slow, travelling flares.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Strength of the halo around the rim.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'sparks' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sparks',
			'description' => 'How often small arcs discharge along the inside of the rim. 0 turns them off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'particleCount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Particle count',
			'description' => 'Number of dust particles in the ball, up to 40000.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
		],
		'fill' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fill',
			'description' => 'How full the ball is. Low values pool the dust at the bottom, high values float it up to the top.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'motion' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Motion',
			'description' => 'How the dust moves. Rise floats like embers, fall drifts down like snow, drift wanders and orbit loops in small circles.',
			'type' => 'select',
			'options' => [
				'rise' => 'Rise',
				'fall' => 'Fall',
				'drift' => 'Drift',
				'orbit' => 'Orbit',
			],
			'inline' => true,
		],
		'particleShape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Particle shape',
			'description' => 'Crisp square pixels or soft round dots.',
			'type' => 'select',
			'options' => [
				'square' => 'Square',
				'round' => 'Round',
			],
			'inline' => true,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'Strength of the depth cues. Dust at the back of the ball gets smaller and dimmer.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'sway' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sway',
			'description' => 'How much the dust turns back and forth inside the glass, showing its depth.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'twinkle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Twinkle',
			'description' => 'How much the dust sparkles on and off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'haze' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Haze',
			'description' => 'Strength of the glow that pools under the dust and along the inside of the glass.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Animation speed of the rim, flares and sparks.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'dustSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Dust speed',
			'description' => 'Animation speed of the dust.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Lets the cursor touch the ball. The rim heats up and flares toward it, the dust swirls in its wake and turns toward it, and a click shakes the ball.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hoverStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover strength',
			'description' => 'How strongly the ball reacts to the cursor, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.7,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'On mount the rim powers up and the dust lights up from the bottom of the ball.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the animation. The dust can still be stirred.',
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
		'theme' => [
			'kind' => 'select',
		],
		'size' => [
			'kind' => 'number',
		],
		'strands' => [
			'kind' => 'number',
		],
		'crackle' => [
			'kind' => 'number',
		],
		'flares' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'sparks' => [
			'kind' => 'number',
		],
		'particleCount' => [
			'kind' => 'number',
		],
		'fill' => [
			'kind' => 'number',
		],
		'motion' => [
			'kind' => 'select',
		],
		'particleShape' => [
			'kind' => 'select',
		],
		'depth' => [
			'kind' => 'number',
		],
		'sway' => [
			'kind' => 'number',
		],
		'twinkle' => [
			'kind' => 'number',
		],
		'haze' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'dustSpeed' => [
			'kind' => 'number',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'hoverStrength' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'paused' => [
			'kind' => 'bool',
		],
	],
];
