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
						'text' => 'I fade into view',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'effect' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Effect',
			'description' => 'How the content appears: a plain fade, out of focus, from washed-out gray, through fine grain, through drifting mist, or block by block.',
			'type' => 'select',
			'options' => [
				'fade' => 'Fade',
				'focus' => 'Focus',
				'develop' => 'Develop',
				'dissolve' => 'Dissolve',
				'mist' => 'Mist',
				'pixel' => 'Pixel',
			],
			'inline' => true,
			'default' => 'mist',
		],
		'blur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur',
			'description' => 'Extra blur the content starts from, in px. true adds 10px. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => 'false',
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Length of the fade, in seconds. Values above 10 are read as milliseconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.8,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'Any GSAP ease, such as \'power3.out\', \'expo.out\' or \'none\'.',
			'type' => 'text',
			'default' => 'power2.out',
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Delay',
			'description' => 'Wait before the fade starts, in seconds. Values above 10 are read as milliseconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'threshold' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Threshold',
			'description' => 'How far into the viewport the top of the content must be before it fades in, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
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
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Fades each direct child in turn, this many seconds apart. Great for lists and grids.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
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
			'description' => 'Fade in when the content scrolls into view, or right away.',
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
			'description' => 'Fades in once. Turn off to fade back out whenever the content scrolls back below the view.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'exit' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Exit',
			'description' => 'Fades the content back out as it scrolls off the top, and in again when it comes back.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'scrub' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scrub',
			'description' => 'Ties the fade to the scroll position instead of playing it. A number smooths it, in seconds. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => 'false',
		],
		'disappearAfter' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disappear after',
			'description' => 'Fades the content out again this many seconds after it appears. 0 keeps it shown.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'disappearDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Disappear duration',
			'description' => 'Length of the fade out, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'disappearEase' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Disappear ease',
			'description' => 'GSAP ease of the fade out.',
			'type' => 'text',
			'default' => 'power2.in',
		],
	],
	'props' => [
		'effect' => [
			'kind' => 'select',
		],
		'blur' => [
			'kind' => 'smart',
		],
		'duration' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'text',
		],
		'delay' => [
			'kind' => 'number',
		],
		'threshold' => [
			'kind' => 'number',
		],
		'initialOpacity' => [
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
		'exit' => [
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
