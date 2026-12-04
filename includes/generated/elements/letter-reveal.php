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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'lines' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Lines',
			'description' => 'Lines of the headline. Each fills across the same stretch of scroll.',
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
					'text' => 'Craft is in the detail.',
				],
				[
					'id' => 'rbb1',
					'text' => 'Scroll to hear it land.',
				],
			],
		],
		'as' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'As',
			'description' => 'Element to render the headline as.',
			'type' => 'select',
			'options' => [
				'h1' => 'H1',
				'h2' => 'H2',
				'h3' => 'H3',
				'p' => 'P',
				'div' => 'Div',
			],
			'inline' => true,
			'default' => 'h2',
		],
		'space' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Space',
			'description' => 'Whether a letter waits its turn taking no space, or holds its place and fades.',
			'type' => 'select',
			'options' => [
				'grow' => 'Grow',
				'reserve' => 'Reserve',
			],
			'inline' => true,
			'default' => 'grow',
		],
		'order' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Order',
			'description' => 'Which end letters arrive from.',
			'type' => 'select',
			'options' => [
				'forward' => 'Forward',
				'backward' => 'Backward',
				'center' => 'Center',
				'random' => 'Random',
			],
			'inline' => true,
			'default' => 'forward',
		],
		'finish' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Finish',
			'description' => 'How far through the scroll the last letter lands.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'snap' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Snap',
			'description' => 'Fraction of a letter\'s slice spent arriving. 0 is a hard step, 1 a crossfade.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'jitter' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Jitter',
			'description' => 'How ragged the arriving edge is, as a fraction of the scroll. 0 keeps strict order.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'track' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Track',
			'description' => 'Height of the scroll track, in multiples of the panel.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 300,
		],
		'sound' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sound',
			'description' => 'A soft click as each letter lands (needs a first click or key press on the page).',
			'type' => 'checkbox',
			'inline' => true,
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Caption pinned under the type; pass `null` to hide it.',
			'type' => 'text',
			'default' => 'Scroll',
		],
		'soundOnLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sound on label',
			'description' => 'Read by screen readers.',
			'type' => 'text',
			'default' => 'Turn tick sound on',
		],
		'soundOffLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sound off label',
			'description' => 'Read by screen readers.',
			'type' => 'text',
			'default' => 'Turn tick sound off',
		],
	],
	'props' => [
		'lines' => [
			'kind' => 'strings',
		],
		'as' => [
			'kind' => 'select',
		],
		'space' => [
			'kind' => 'select',
		],
		'order' => [
			'kind' => 'select',
		],
		'finish' => [
			'kind' => 'number',
		],
		'snap' => [
			'kind' => 'number',
		],
		'jitter' => [
			'kind' => 'number',
		],
		'track' => [
			'kind' => 'number',
		],
		'sound' => [
			'kind' => 'bool',
		],
		'label' => [
			'kind' => 'text',
		],
		'soundOnLabel' => [
			'kind' => 'text',
		],
		'soundOffLabel' => [
			'kind' => 'text',
		],
	],
	'palette' => [
		'background',
		'foreground',
		'muted-foreground',
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
		],
		[
			'key' => 'hint',
			'label' => 'Scroll hint',
			'type' => 'text',
		],
		[
			'key' => 'soundButton',
			'label' => 'Sound button',
			'type' => 'button',
		],
		[
			'key' => 'hintLine',
			'label' => 'Scroll hint line',
			'type' => 'surface',
		],
	],
];
