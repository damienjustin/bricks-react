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
			'description' => 'The text that falls apart.',
			'type' => 'textarea',
			'default' => 'Hover here and watch every word drop. Then grab them and throw them around.',
		],
		'highlightWords' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Highlighted words',
			'description' => 'Words that start with any of these strings get the accent color, or the accent tile in the tiles variant.',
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
					'text' => 'drop',
				],
				[
					'id' => 'rbb1',
					'text' => 'throw',
				],
			],
		],
		'highlightClass' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Highlight class',
			'description' => 'Extra class added to highlighted words.',
			'type' => 'text',
			'default' => 'highlighted',
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'What starts the fall. Scroll starts it when the text scrolls into view.',
			'type' => 'select',
			'options' => [
				'auto' => 'Auto',
				'hover' => 'Hover',
				'click' => 'Click',
				'scroll' => 'Scroll',
			],
			'inline' => true,
			'default' => 'hover',
		],
		'variant' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Variant',
			'description' => 'Plain falling text, or words on tiles that stack like blocks.',
			'type' => 'select',
			'options' => [
				'text' => 'Text',
				'tiles' => 'Tiles',
			],
			'inline' => true,
			'default' => 'text',
		],
		'split' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Split',
			'description' => 'Whether whole words or single letters fall.',
			'type' => 'select',
			'options' => [
				'words' => 'Words',
				'letters' => 'Letters',
			],
			'inline' => true,
			'default' => 'words',
		],
		'order' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Order',
			'description' => 'Which pieces drop first. Falling pieces knock loose the ones they land on.',
			'type' => 'select',
			'options' => [
				'random' => 'Random',
				'sequence' => 'Sequence',
				'center' => 'Center',
				'together' => 'Together',
			],
			'inline' => true,
			'default' => 'random',
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Delay between pieces dropping, in seconds.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.03,
		],
		'gravity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Gravity',
			'description' => 'Strength of gravity. Negative values fall upward.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'bounciness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Bounciness',
			'description' => 'How much pieces bounce when they land, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'scatter' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scatter',
			'description' => 'How much spin and sideways push each piece gets as it drops, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Lets people pick up, drag and throw pieces.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseConstraintStiffness' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse constraint stiffness',
			'description' => 'How tightly a dragged piece follows the pointer, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'cursorPush' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor push',
			'description' => 'How hard a quick swipe knocks the fallen pieces around. 0 turns it off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'restoreDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Restore delay',
			'description' => 'Seconds after the pile settles, with the pointer away, before the text flies back into place and can fall again. 0 keeps it fallen.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Font size of the text.',
			'type' => 'text',
			'default' => '1rem',
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Color of highlighted words, or of their tiles in the tiles variant.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#5b8cff',
			],
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color theme of the tiles.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Background of the area the text falls into.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
		],
		'wireframes' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Wireframes',
			'description' => 'Outlines each piece to show its physics shape.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'highlightWords' => [
			'kind' => 'strings',
		],
		'highlightClass' => [
			'kind' => 'text',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'variant' => [
			'kind' => 'select',
		],
		'split' => [
			'kind' => 'select',
		],
		'order' => [
			'kind' => 'select',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'gravity' => [
			'kind' => 'number',
		],
		'bounciness' => [
			'kind' => 'number',
		],
		'scatter' => [
			'kind' => 'number',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'mouseConstraintStiffness' => [
			'kind' => 'number',
		],
		'cursorPush' => [
			'kind' => 'number',
		],
		'restoreDelay' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'text',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'theme' => [
			'kind' => 'select',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'wireframes' => [
			'kind' => 'bool',
		],
	],
];
