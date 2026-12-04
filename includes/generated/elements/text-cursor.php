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
			'description' => 'The text or emoji the trail is made of.',
			'type' => 'text',
			'default' => 'Hello',
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mode',
			'description' => 'Stamp leaves copies along the path, chain makes copies follow each other like a snake, and ribbon lays the letters along the path.',
			'type' => 'select',
			'options' => [
				'stamp' => 'Stamp',
				'chain' => 'Chain',
				'ribbon' => 'Ribbon',
			],
			'inline' => true,
			'default' => 'stamp',
		],
		'spacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spacing',
			'description' => 'Distance between copies, in px. In ribbon mode, extra space between letters.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 88,
		],
		'maxPoints' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max points',
			'description' => 'Most copies shown at once in stamp and chain modes.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 7,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'currentColor',
			],
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Font size of the text, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 28,
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Font weight of the text. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '600',
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'Font family of the text.',
			'type' => 'text',
			'default' => 'inherit',
		],
		'shrink' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shrink',
			'description' => 'How much smaller the trail gets toward its end, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'How much the trail fades toward its end, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'smoothing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smoothing',
			'description' => 'Softens the path the trail follows, from 0 to 1. Higher values lag a little behind the cursor.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'followMouseDirection' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Follow mouse direction',
			'description' => 'Turns the text to face the direction the cursor moves.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'randomFloat' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Random float',
			'description' => 'Lets stamped copies sway gently, and makes chains and ribbons ripple.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'popIn' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pop in',
			'description' => 'Makes new copies pop in with a little overshoot.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'keepUpright' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Keep upright',
			'description' => 'In stamp mode, keeps copies from turning upside down when the cursor moves left.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'exitDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Exit duration',
			'description' => 'How long a stamped copy takes to shrink away, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'removalInterval' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Removal interval',
			'description' => 'How quickly the trail pulls back into the cursor once it stops, in ms per copy.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 30,
		],
		'hideCursor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hide cursor',
			'description' => 'Hides the system cursor over the element.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'mode' => [
			'kind' => 'select',
		],
		'spacing' => [
			'kind' => 'number',
		],
		'maxPoints' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'fontWeight' => [
			'kind' => 'smart',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
		'shrink' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'number',
		],
		'smoothing' => [
			'kind' => 'number',
		],
		'followMouseDirection' => [
			'kind' => 'bool',
		],
		'randomFloat' => [
			'kind' => 'bool',
		],
		'popIn' => [
			'kind' => 'bool',
		],
		'keepUpright' => [
			'kind' => 'bool',
		],
		'exitDuration' => [
			'kind' => 'number',
		],
		'removalInterval' => [
			'kind' => 'number',
		],
		'hideCursor' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'item',
			'label' => 'Trail texts',
			'type' => 'text',
			'selector' => '.text-cursor__item',
		],
	],
];
