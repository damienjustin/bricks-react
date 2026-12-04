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
						'text' => 'Move your cursor',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'count' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Count',
			'description' => 'Number of particles in the swarm, up to 2000.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 800,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Size of each particle, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.6,
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Shape of each particle.',
			'type' => 'select',
			'options' => [
				'dot' => 'Dot',
				'streak' => 'Streak',
				'square' => 'Square',
			],
			'inline' => true,
			'default' => 'dot',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the particles. Defaults to near black in light mode.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Color particles take on when they rush and when you click.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'Radius of the swarm around the cursor, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 90,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How lively the swarm churns and turns while the cursor rests.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'swirl' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Swirl',
			'description' => 'How much the swarm curls into eddies and how long they keep turning, from 0 (calm) to 1 (stormy).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'tail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Tail',
			'description' => 'How far the swarm streams behind a fast cursor, from 0 (tight) to 1 (a long trailing tail).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'trail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Trail',
			'description' => 'Motion blur on fast particles.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'wander' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wander',
			'description' => 'How restlessly the swarm folds and drifts on its own.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'How much near particles grow and blur and far ones shrink and fade, from 0 (flat) to 1 (deep).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.7,
		],
		'targets' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Targets',
			'description' => 'Elements inside the swarm that it pours around while hovered. Pass an empty string to turn this off.',
			'type' => 'text',
			'default' => 'a, button, [data-swarm-target]',
		],
		'idle' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle',
			'description' => 'What the swarm does while the cursor is away: drift around the area, wait in the middle, or fade out.',
			'type' => 'select',
			'options' => [
				'roam' => 'Roam',
				'gather' => 'Gather',
				'hide' => 'Hide',
			],
			'inline' => true,
			'default' => 'roam',
		],
		'clickEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click effect',
			'description' => 'What a click does. Burst splashes the swarm outward in a curl, pulse sends a wave of light through it.',
			'type' => 'select',
			'options' => [
				'burst' => 'Burst',
				'pulse' => 'Pulse',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'burst',
		],
		'hideCursor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hide cursor',
			'description' => 'Hides the system cursor over the component and marks the pointer with a dot, so the swarm becomes the cursor.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Swirls the swarm in from across the area on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'enabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Enabled',
			'description' => 'Shows and animates the swarm.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Uses near black particles by default and keeps them crisp, for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'dpr' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pixel ratio',
			'description' => 'Resolution of the canvas. Leave empty to follow the screen (capped for speed).',
			'type' => 'number',
			'step' => 0.25,
			'min' => 0.5,
			'max' => 3,
			'inline' => true,
		],
	],
	'props' => [
		'count' => [
			'kind' => 'number',
		],
		'size' => [
			'kind' => 'number',
		],
		'shape' => [
			'kind' => 'select',
		],
		'color' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'spread' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'swirl' => [
			'kind' => 'number',
		],
		'tail' => [
			'kind' => 'number',
		],
		'trail' => [
			'kind' => 'number',
		],
		'wander' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'targets' => [
			'kind' => 'text',
		],
		'idle' => [
			'kind' => 'select',
		],
		'clickEffect' => [
			'kind' => 'select',
		],
		'hideCursor' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'enabled' => [
			'kind' => 'bool',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'content',
			'label' => 'Content area',
			'type' => 'box',
			'selector' => '.swarm-cursor-content',
		],
	],
];
