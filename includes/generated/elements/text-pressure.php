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
			'description' => 'Text content that will be displayed and animated.',
			'type' => 'text',
			'default' => 'Hello!',
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'Name of the variable font family.',
			'type' => 'text',
		],
		'fontUrl' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font URL',
			'description' => 'Stylesheet of another variable font, with width and weight axes. Leave empty to use Roboto Flex, shipped with the plugin (nothing is loaded from Google).',
			'type' => 'text',
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Fill color of the text. Follows the surrounding text color by default.',
			'type' => 'color',
			'inline' => true,
		],
		'pressureColor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pressure color',
			'description' => 'Letters blend toward this color as they swell under pressure. Leave empty to keep one color.',
			'type' => 'color',
			'inline' => true,
		],
		'strokeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Stroke color',
			'description' => 'Color of the outline when stroke is on.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5a1f',
			],
		],
		'idle' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle',
			'description' => 'What the letters do while the pointer is away. A wave rolls a swell across the word, a pulse makes it breathe in and out.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'wave' => 'Wave',
				'pulse' => 'Pulse',
			],
			'inline' => true,
			'default' => 'wave',
		],
		'idleSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle speed',
			'description' => 'Speed of the idle wave or pulse. 2 plays it twice as fast.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'How far the cursor\'s pull reaches, as a fraction of the text width. Also sets the length of the idle wave.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'smoothing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smoothing',
			'description' => 'How softly the letters follow the cursor, from 0 for instant to 1 for a slow, floaty glide.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'clickRipple' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click ripple',
			'description' => 'Clicking sends a wave of pressure rippling outward through the letters.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'flex' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flex',
			'description' => 'Spreads the letters across the full width.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Stretches the text vertically to fill the height of its container.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'alpha' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Alpha',
			'description' => 'Fades letters out the further they are from the cursor.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'stroke' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stroke',
			'description' => 'Draws an outline behind each letter.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Varies the width axis of the font with pressure.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'weight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Weight',
			'description' => 'Varies the weight axis of the font with pressure.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'italic' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Italic',
			'description' => 'Varies the italic axis of the font with pressure.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'strokeWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Stroke width',
			'description' => 'Width of the outline when stroke is on, in px. About half of it shows around the letters.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'minFontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Min font size',
			'description' => 'Sets a minimum font-size to avoid overly tiny text on smaller screens.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 24,
		],
		'tag' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'HTML tag',
			'description' => 'Element the title renders as, for SEO and document outline.',
			'type' => 'select',
			'options' => [
				'h1' => 'H1',
				'h2' => 'H2',
				'h3' => 'H3',
				'h4' => 'H4',
				'h5' => 'H5',
				'h6' => 'H6',
				'p' => 'P',
				'div' => 'Div',
				'span' => 'Span',
			],
			'inline' => true,
			'default' => 'h1',
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
		'fontUrl' => [
			'kind' => 'text',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'pressureColor' => [
			'kind' => 'color',
		],
		'strokeColor' => [
			'kind' => 'color',
		],
		'idle' => [
			'kind' => 'select',
		],
		'idleSpeed' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'smoothing' => [
			'kind' => 'number',
		],
		'clickRipple' => [
			'kind' => 'bool',
		],
		'flex' => [
			'kind' => 'bool',
		],
		'scale' => [
			'kind' => 'bool',
		],
		'alpha' => [
			'kind' => 'bool',
		],
		'stroke' => [
			'kind' => 'bool',
		],
		'width' => [
			'kind' => 'bool',
		],
		'weight' => [
			'kind' => 'bool',
		],
		'italic' => [
			'kind' => 'bool',
		],
		'strokeWidth' => [
			'kind' => 'number',
		],
		'minFontSize' => [
			'kind' => 'number',
		],
		'tag' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'char',
			'label' => 'Letters',
			'type' => 'text',
			'selector' => '.text-pressure-title > span',
		],
	],
];
