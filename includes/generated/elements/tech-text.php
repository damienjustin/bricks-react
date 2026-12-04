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
			'description' => 'The wordmark to render.',
			'type' => 'text',
			'default' => 'React Bits',
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'Any font family loaded on the page. Leave empty to inherit the font of the container.',
			'type' => 'text',
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Weight of the wordmark.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 600,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Largest font size in px. The wordmark shrinks to fit narrower containers.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 150,
		],
		'letterSpacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Letter spacing',
			'description' => 'Extra space between letters, in em.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => -0.05,
		],
		'align' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Align',
			'description' => 'Where the wordmark sits across the container.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'center' => 'Center',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'center',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Colour of the letters and their outlines. Follows the surrounding text colour by default.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'currentColor',
			],
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Colour of the selection frame, connector, specks and labels.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'currentColor',
			],
		],
		'reveal' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Reveal',
			'description' => 'Area fades the letters into outlines inside a circle around the pointer. Letter turns only the active letter into its outline. Off keeps every letter solid.',
			'type' => 'select',
			'options' => [
				'area' => 'Area',
				'letter' => 'Letter',
				'off' => 'Off',
			],
			'inline' => true,
			'default' => 'letter',
		],
		'reach' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reach',
			'description' => 'Radius around the pointer where the letters turn into vector outlines, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'How gradually the fill hands over to the outlines. 0 is a hard edge.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.7,
		],
		'dashLength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dash length',
			'description' => 'Length of each outline dash, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'dashGap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dash gap',
			'description' => 'Space between outline dashes, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'lineStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line style',
			'description' => 'How the outlines under the pointer are drawn. Only the outer silhouette is traced either way.',
			'type' => 'select',
			'options' => [
				'dashed' => 'Dashed',
				'solid' => 'Solid',
			],
			'inline' => true,
			'default' => 'dashed',
		],
		'strokeWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Stroke width',
			'description' => 'Thickness of the outline, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'specks' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Specks',
			'description' => 'Tiny squares that blink and respawn around the active letter, seeded per letter. 0 turns them off.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 15,
		],
		'selection' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Selection',
			'description' => 'Frame the letter under the pointer. The frame glides from letter to letter.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'labels' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Labels',
			'description' => 'Label the frame with the letter and its size, or with its offset while dragged.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Let letters be dragged off the baseline. They spring back home on release.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How much a released letter overshoots on its way home, from 0 (none) to 1 (very springy).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'clickKick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click kick',
			'description' => 'Clicking a letter kicks it upward on its spring and sends a ripple through its neighbours, each leaving its outline behind while it moves.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Entrance played once the wordmark is in view. Type places each letter as an outline under the selection frame, assemble flies pixel specks into the letters, metrics rules the font lines first and fills the letters zone by zone between them.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'type' => 'Type',
				'assemble' => 'Assemble',
				'metrics' => 'Metrics',
			],
			'inline' => true,
			'default' => 'none',
		],
		'introDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro duration',
			'description' => 'Length of the intro, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'guides' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Guides',
			'description' => 'Rule the baseline, x-height, cap height and descender across the wordmark while a letter is active.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'sweep' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sweep',
			'description' => 'Sweep the reveal across the wordmark on its own while the pointer is away.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of the idle sweep.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'labelBaseline' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Baseline label',
			'description' => 'Labels of the metric lines, shown with Labels on.',
			'type' => 'text',
			'default' => 'baseline',
		],
		'labelXHeight' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'x-height label',
			'type' => 'text',
			'default' => 'x-height',
		],
		'labelCapHeight' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Cap height label',
			'type' => 'text',
			'default' => 'cap height',
		],
		'labelAscender' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Ascender label',
			'type' => 'text',
			'default' => 'ascender',
		],
		'labelDescender' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Descender label',
			'type' => 'text',
			'default' => 'descender',
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
		'fontWeight' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'letterSpacing' => [
			'kind' => 'number',
		],
		'align' => [
			'kind' => 'select',
		],
		'color' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'reveal' => [
			'kind' => 'select',
		],
		'reach' => [
			'kind' => 'number',
		],
		'softness' => [
			'kind' => 'number',
		],
		'dashLength' => [
			'kind' => 'number',
		],
		'dashGap' => [
			'kind' => 'number',
		],
		'lineStyle' => [
			'kind' => 'select',
		],
		'strokeWidth' => [
			'kind' => 'number',
		],
		'specks' => [
			'kind' => 'number',
		],
		'selection' => [
			'kind' => 'bool',
		],
		'labels' => [
			'kind' => 'bool',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'clickKick' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'select',
		],
		'introDuration' => [
			'kind' => 'number',
		],
		'guides' => [
			'kind' => 'bool',
		],
		'sweep' => [
			'kind' => 'bool',
		],
		'speed' => [
			'kind' => 'number',
		],
		'labelBaseline' => [
			'kind' => 'text',
		],
		'labelXHeight' => [
			'kind' => 'text',
		],
		'labelCapHeight' => [
			'kind' => 'text',
		],
		'labelAscender' => [
			'kind' => 'text',
		],
		'labelDescender' => [
			'kind' => 'text',
		],
	],
];
