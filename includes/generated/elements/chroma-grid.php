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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'The cards to show. Each item takes image, title, subtitle, accent and url. With a url the whole card becomes a link.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'subtitle' => [
					'label' => 'Subtitle',
					'type' => 'text',
				],
				'url' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'sameTab' => [
					'label' => 'Open the link in the same tab',
					'type' => 'checkbox',
				],
				'accent' => [
					'label' => 'Accent',
					'type' => 'color',
				],
				'borderColor' => [
					'label' => 'Border color',
					'type' => 'color',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
			],
		],
		'reveal' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Reveal',
			'description' => 'Reveal color in a soft spotlight that follows the cursor, or one whole card at a time on hover.',
			'type' => 'select',
			'options' => [
				'spotlight' => 'Spotlight',
				'card' => 'Card',
			],
			'inline' => true,
			'default' => 'spotlight',
		],
		'columns' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Columns',
			'description' => 'The most columns the grid shows.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 3,
		],
		'minCardWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Min card width',
			'description' => 'Narrowest a card can get, in px. The grid drops columns to keep cards at least this wide.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 180,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between cards, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Size of the color spotlight, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 260,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'How gradually the spotlight fades at its edge, from 0 for a crisp circle to 1 for a soft glow.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'damping' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Damping',
			'description' => 'How smoothly the spotlight trails the cursor. 0 follows it exactly.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.45,
		],
		'fadeOut' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade out',
			'description' => 'How long the colors take to fade back to gray after the cursor leaves, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'grayscale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grayscale',
			'description' => 'How much color is drained outside the spotlight, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'dim' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dim',
			'description' => 'How much images darken outside the spotlight.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.12,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Strength of each card\'s accent color glowing up from the bottom as it is revealed.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'borderGlow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border glow',
			'description' => 'Strength of each card\'s border lighting up in its accent color near the cursor.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'aspectRatio' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Aspect ratio',
			'description' => 'Aspect ratio of the images, as a CSS aspect-ratio value.',
			'type' => 'text',
			'default' => '3 / 2',
		],
		'cardRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card radius',
			'description' => 'Corner radius of the cards, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 22,
		],
		'showInfo' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show info',
			'description' => 'Shows the title and subtitle under each image.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'frame' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Frame',
			'description' => 'Wraps the grid in a frosted glass panel.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color theme of the cards.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'image' => [
					'type' => 'image',
				],
				'title' => [
					'type' => 'text',
				],
				'subtitle' => [
					'type' => 'text',
				],
				'url' => [
					'type' => 'link',
				],
				'sameTab' => [
					'type' => 'checkbox',
				],
				'accent' => [
					'type' => 'color',
				],
				'borderColor' => [
					'type' => 'color',
				],
				'alt' => [
					'type' => 'text',
				],
			],
		],
		'reveal' => [
			'kind' => 'select',
		],
		'columns' => [
			'kind' => 'number',
		],
		'minCardWidth' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'softness' => [
			'kind' => 'number',
		],
		'damping' => [
			'kind' => 'number',
		],
		'fadeOut' => [
			'kind' => 'number',
		],
		'grayscale' => [
			'kind' => 'number',
		],
		'dim' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'borderGlow' => [
			'kind' => 'number',
		],
		'aspectRatio' => [
			'kind' => 'text',
		],
		'cardRadius' => [
			'kind' => 'number',
		],
		'showInfo' => [
			'kind' => 'bool',
		],
		'frame' => [
			'kind' => 'bool',
		],
		'theme' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'surface',
			'selector' => '.chroma-card',
		],
		[
			'key' => 'media',
			'label' => 'Images',
			'type' => 'box',
			'selector' => '.chroma-media',
		],
		[
			'key' => 'info',
			'label' => 'Info block',
			'type' => 'surface',
			'selector' => '.chroma-info',
		],
		[
			'key' => 'title',
			'label' => 'Titles',
			'type' => 'text',
			'selector' => '.chroma-title',
		],
		[
			'key' => 'subtitle',
			'label' => 'Subtitles',
			'type' => 'text',
			'selector' => '.chroma-subtitle',
		],
	],
];
