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
						'text' => 'I animate into view',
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
		'distance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Distance',
			'description' => 'How far the content travels into place, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Axis the content travels along.',
			'type' => 'select',
			'options' => [
				'vertical' => 'Vertical',
				'horizontal' => 'Horizontal',
			],
			'inline' => true,
			'default' => 'vertical',
		],
		'reverse' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reverse',
			'description' => 'Comes in from the opposite side: from above, or from the left.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Length of the animation, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'Any GSAP ease, such as \'expo.out\', \'back.out(1.6)\' or \'elastic.out(1, 0.5)\'.',
			'type' => 'text',
			'default' => 'power3.out',
		],
		'initialOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Initial opacity',
			'description' => 'Opacity the content starts from.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'animateOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animate opacity',
			'description' => 'Fades the content in. Turn off to keep it fully opaque while it moves.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Scale the content starts from.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'blur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur',
			'description' => 'Blur the content starts from, in px. It comes into focus as it lands.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'rotate' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rotate',
			'description' => 'Rotation the content starts from, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Tips the content back in 3D, in degrees, so it flips up into place.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'wipe' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wipe',
			'description' => 'Reveals the content behind a soft moving edge instead of all at once.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'up' => 'Up',
				'down' => 'Down',
				'left' => 'Left',
				'right' => 'Right',
				'center' => 'Center',
			],
			'inline' => true,
			'default' => 'none',
		],
		'threshold' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Threshold',
			'description' => 'How far into the viewport the top of the content must be before it animates, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Delay',
			'description' => 'Wait before the animation starts, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Animates each direct child in turn, this many seconds apart. Great for lists and grids.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.08,
		],
		'staggerFrom' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger from',
			'description' => 'Which child goes first when staggering.',
			'type' => 'select',
			'options' => [
				'start' => 'Start',
				'end' => 'End',
				'center' => 'Center',
				'edges' => 'Edges',
				'random' => 'Random',
			],
			'inline' => true,
			'default' => 'start',
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'Animate when the content scrolls into view, or right away.',
			'type' => 'select',
			'options' => [
				'scroll' => 'Scroll',
				'mount' => 'Mount',
			],
			'inline' => true,
			'default' => 'scroll',
		],
		'once' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Once',
			'description' => 'Plays once. Turn off to replay every time the content scrolls in, and reverse when it scrolls back out.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'scrub' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scrub',
			'description' => 'Ties the animation to the scroll position. A number smooths it, in seconds. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => 'false',
		],
		'disappearAfter' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disappear after',
			'description' => 'Hides the content again this many seconds after it appears. 0 keeps it shown.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'disappearDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Disappear duration',
			'description' => 'Length of the hide animation, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'disappearEase' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Disappear ease',
			'description' => 'GSAP ease of the hide animation.',
			'type' => 'text',
			'default' => 'power3.in',
		],
	],
	'props' => [
		'distance' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'reverse' => [
			'kind' => 'bool',
		],
		'duration' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'text',
		],
		'initialOpacity' => [
			'kind' => 'number',
		],
		'animateOpacity' => [
			'kind' => 'bool',
		],
		'scale' => [
			'kind' => 'number',
		],
		'blur' => [
			'kind' => 'number',
		],
		'rotate' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'wipe' => [
			'kind' => 'select',
		],
		'threshold' => [
			'kind' => 'number',
		],
		'delay' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'staggerFrom' => [
			'kind' => 'select',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'once' => [
			'kind' => 'bool',
		],
		'scrub' => [
			'kind' => 'smart',
		],
		'disappearAfter' => [
			'kind' => 'number',
		],
		'disappearDuration' => [
			'kind' => 'number',
		],
		'disappearEase' => [
			'kind' => 'text',
		],
	],
];
