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
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Tiles',
			'description' => 'Images or words scrolling in rows. Empty: plain tiles.',
			'type' => 'repeater',
			'fields' => [
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'text' => [
					'label' => '…or text (alt text of the image)',
					'type' => 'text',
				],
			],
		],
		'rows' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rows',
			'description' => 'Rows of tiles. More rows means smaller tiles.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 4,
		],
		'aspectRatio' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Aspect ratio',
			'description' => 'Width of each tile divided by its height. Below 1 gives portrait tiles.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.33,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between tiles in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the tiles in pixels. Large values give pills.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'angle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Angle',
			'description' => 'Rotation of the whole wall in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => -12,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Leans the wall back in 3D, in degrees. 0 keeps it flat.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Drift speed of the rows in pixels per second. 0 keeps them still.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 24,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way the rows drift. Alternate sends neighbouring rows in opposite directions.',
			'type' => 'select',
			'options' => [
				'alternate' => 'Alternate',
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'alternate',
		],
		'parallax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax',
			'description' => 'How far the rows slide against each other as the pointer moves across the page, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'spotlight' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spotlight',
			'description' => 'Size of the area around the pointer where dimmed or grayscale tiles come back to full color, from 0 to 1. 0 turns it off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'dim' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dim',
			'description' => 'Fades the tiles outside the spotlight, which keeps text on top readable. From 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'grayscale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grayscale',
			'description' => 'Shows the tiles in grayscale until the spotlight brings their color back.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Fades the edges of the wall into the page, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'tileColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tile color',
			'description' => 'Background of text and empty tiles. Follows the theme when not set.',
			'type' => 'color',
			'inline' => true,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Color of text tiles. Follows the theme when not set.',
			'type' => 'color',
			'inline' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Picks the default tile and text colors.',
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
				'text' => [
					'type' => 'text',
				],
			],
		],
		'rows' => [
			'kind' => 'number',
		],
		'aspectRatio' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'angle' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'parallax' => [
			'kind' => 'number',
		],
		'spotlight' => [
			'kind' => 'number',
		],
		'dim' => [
			'kind' => 'number',
		],
		'grayscale' => [
			'kind' => 'bool',
		],
		'fade' => [
			'kind' => 'number',
		],
		'tileColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'theme' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'tile',
			'label' => 'Tiles',
			'type' => 'surface',
			'selector' => '.grid-motion__tile',
		],
		[
			'key' => 'text',
			'label' => 'Tile text',
			'type' => 'text',
			'selector' => '.grid-motion__text',
		],
	],
];
