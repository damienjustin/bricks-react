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
		'texts' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Rows',
			'description' => 'Array of items to display as scrolling content. Accepts strings, JSX elements, icons, or any valid React node.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'text' => 'React Bits',
				],
				[
					'id' => 'rbb1',
					'text' => 'Scroll Down',
				],
			],
		],
		'velocity' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Velocity',
			'description' => 'Base velocity for scrolling; sign is flipped for odd indexed texts.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Text color of the rows. Follows the surrounding text color when left out.',
			'type' => 'color',
			'inline' => true,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Size of the row text. Numbers are pixels. Leave it out to use the stylesheet size. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '80',
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Weight of the row text. Leave it out to use the stylesheet weight. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '700',
		],
		'skewWithVelocity' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Skew with velocity',
			'description' => 'How far the rows lean into their motion while you scroll or fling them, in degrees at full speed. Eases back to upright when they slow down.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'scaleWithVelocity' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scale with velocity',
			'description' => 'How much the rows stretch taller at full speed, as a fraction of their height. Negative values squash them instead.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Lets you grab a row to scrub it, then throw it to glide on with inertia.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'outlineAlternate' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Outline alternate',
			'description' => 'Draws every other row as outlined text.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Extra space between the repeated copies in pixels, split evenly around the separator.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'damping' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Damping',
			'description' => 'Damping value for the spring animation.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'stiffness' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stiffness',
			'description' => 'Stiffness value for the spring animation.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 400,
		],
		'numCopies' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Copies per row',
			'description' => 'Number of copies of the text rendered for a continuous scrolling effect.',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 20,
			'inline' => true,
			'default' => 6,
		],
		'separator' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Separator',
			'description' => 'Text placed between the copies of each row, such as ✦ or •.',
			'type' => 'text',
		],
		'fadeEdges' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade edges',
			'description' => 'Softly fades the rows out at the left and right edges.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Glides the rows to a stop while the pointer is over them.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'texts' => [
			'kind' => 'strings',
		],
		'velocity' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
		'fontSize' => [
			'kind' => 'smart',
		],
		'fontWeight' => [
			'kind' => 'smart',
		],
		'skewWithVelocity' => [
			'kind' => 'number',
		],
		'scaleWithVelocity' => [
			'kind' => 'number',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'outlineAlternate' => [
			'kind' => 'bool',
		],
		'gap' => [
			'kind' => 'number',
		],
		'damping' => [
			'kind' => 'number',
		],
		'stiffness' => [
			'kind' => 'number',
		],
		'numCopies' => [
			'kind' => 'number',
		],
		'separator' => [
			'kind' => 'text',
		],
		'fadeEdges' => [
			'kind' => 'bool',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'row',
			'label' => 'Rows',
			'type' => 'surface',
			'selector' => '.scroller',
		],
		[
			'key' => 'separator',
			'label' => 'Separator',
			'type' => 'text',
		],
	],
];
