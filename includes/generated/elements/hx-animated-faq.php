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
		'hx_behavior' => 'Behavior',
		'hx_item' => 'Item',
		'hx_motion' => 'Motion',
		'hx_icon' => 'Icon',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
	],
	'controls' => [
		'allowMultiple' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Allow multiple',
			'description' => 'Lets more than one FAQ answer stay open at once.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'openOnHover' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Open on hover',
			'description' => 'Answers open while a mouse rests on them and close when it leaves. Touch still uses taps.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'fill' => [
			'tab' => 'content',
			'group' => 'hx_item',
			'label' => 'Fill',
			'description' => 'A background that grows down from the top while an item is open.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'muted' => 'Muted',
				'accent' => 'Accent',
			],
			'inline' => true,
			'default' => 'none',
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'hx_item',
			'label' => 'Accent color',
			'description' => 'Colour of the accent fill.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff6b00',
			],
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Open and close animation duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 1.5,
			'inline' => true,
			'default' => 0.45,
		],
		'elastic' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Elastic',
			'description' => 'Springs instead of easing for the panel, fill, line and content.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Bounce',
			'description' => 'How much the springs overshoot. Needs Elastic.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 0.8,
			'inline' => true,
			'default' => 0.3,
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Delay',
			'description' => 'Seconds before the answer starts to appear.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0.1,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Stagger',
			'description' => 'Seconds between each part of the answer appearing.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.3,
			'inline' => true,
			'default' => 0.05,
		],
		'showIcon' => [
			'tab' => 'content',
			'group' => 'hx_icon',
			'label' => 'Show icon',
			'description' => 'Shows or hides the FAQ trigger icon.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'iconPosition' => [
			'tab' => 'content',
			'group' => 'hx_icon',
			'label' => 'Icon position',
			'description' => 'Side where the trigger icon is rendered.',
			'type' => 'select',
			'options' => [
				'right' => 'Right',
				'left' => 'Left',
			],
			'inline' => true,
			'default' => 'right',
		],
		'iconMode' => [
			'tab' => 'content',
			'group' => 'hx_icon',
			'label' => 'Icon mode',
			'description' => 'Icon animation: a chevron that turns down or right, or a plus that turns into a minus.',
			'type' => 'select',
			'options' => [
				'rotate' => 'Rotate Down',
				'rotate-left-down' => 'Rotate Right',
				'plus' => 'Plus / minus',
			],
			'inline' => true,
			'default' => 'rotate',
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Questions',
			'type' => 'repeater',
			'titleProperty' => 'question',
			'fields' => [
				'question' => [
					'label' => 'Question',
					'type' => 'text',
				],
				'answer' => [
					'label' => 'Answer',
					'type' => 'editor',
				],
				'open' => [
					'label' => 'Open when the page loads',
					'type' => 'checkbox',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'question' => 'What makes this FAQ package more reusable?',
					'answer' => 'You are no longer locked into a plain data object. You can pass rich JSX, custom markup, inline links, badges, icons, or even other components inside the title and content.',
					'open' => true,
				],
				[
					'id' => 'rbb1',
					'question' => 'Can I put custom content inside the answer?',
					'answer' => '<p>Yes. This content area accepts full React nodes, not just text.</p><ul><li>Paragraphs</li><li>Lists</li><li>Buttons</li><li>Inline links</li></ul>',
				],
				[
					'id' => 'rbb2',
					'question' => 'Can it open on hover?',
					'answer' => 'Yes. Turn on openOnHover and each answer opens while a mouse rests on its question, then closes when the pointer leaves. Touch screens still open answers with a tap.',
				],
			],
		],
		'iconSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Icon size',
			'type' => 'number',
			'step' => 1,
			'min' => 8,
			'max' => 64,
			'inline' => true,
			'default' => 16,
		],
		'iconStrokeWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Icon stroke width',
			'type' => 'number',
			'step' => 0.25,
			'min' => 0.5,
			'max' => 4,
			'inline' => true,
			'default' => 2,
		],
	],
	'props' => [
		'allowMultiple' => [
			'kind' => 'bool',
		],
		'openOnHover' => [
			'kind' => 'bool',
		],
		'fill' => [
			'kind' => 'select',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'duration' => [
			'kind' => 'number',
		],
		'elastic' => [
			'kind' => 'bool',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'delay' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'showIcon' => [
			'kind' => 'bool',
		],
		'iconPosition' => [
			'kind' => 'select',
		],
		'iconMode' => [
			'kind' => 'select',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'question' => [
					'type' => 'text',
				],
				'answer' => [
					'type' => 'editor',
				],
				'open' => [
					'type' => 'checkbox',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'question' => 'What makes this FAQ package more reusable?',
					'answer' => 'You are no longer locked into a plain data object. You can pass rich JSX, custom markup, inline links, badges, icons, or even other components inside the title and content.',
					'open' => true,
				],
				[
					'id' => 'rbb1',
					'question' => 'Can I put custom content inside the answer?',
					'answer' => '<p>Yes. This content area accepts full React nodes, not just text.</p><ul><li>Paragraphs</li><li>Lists</li><li>Buttons</li><li>Inline links</li></ul>',
				],
				[
					'id' => 'rbb2',
					'question' => 'Can it open on hover?',
					'answer' => 'Yes. Turn on openOnHover and each answer opens while a mouse rests on its question, then closes when the pointer leaves. Touch screens still open answers with a tap.',
				],
			],
		],
		'iconSize' => [
			'kind' => 'number',
		],
		'iconStrokeWidth' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'list',
			'label' => 'List',
			'type' => 'surface',
		],
		[
			'key' => 'item',
			'label' => 'Item',
			'type' => 'box',
		],
		[
			'key' => 'fill',
			'label' => 'Open fill',
			'type' => 'surface',
		],
		[
			'key' => 'question',
			'label' => 'Question',
			'type' => 'text',
		],
		[
			'key' => 'icon',
			'label' => 'Icon',
			'type' => 'box',
		],
		[
			'key' => 'answer',
			'label' => 'Answer',
			'type' => 'text',
		],
	],
];
