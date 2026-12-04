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
		'image' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'description' => 'Front of the card. Same-origin or CORS-enabled URL.',
			'type' => 'image',
		],
		'backImage' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Back image',
			'description' => 'Back of the card. When set, a click or Enter flips the card over.',
			'type' => 'image',
		],
		'alt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Alt',
			'description' => 'Accessible description of the card.',
			'type' => 'text',
		],
		'preset' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Preset',
			'description' => 'The holo pattern on the card face. Bursts are rings of foil dashes, shards are cracked ice, swirl is one big round rainbow and gold is a warm etched foil.',
			'type' => 'select',
			'options' => [
				'bursts' => 'Bursts',
				'stars' => 'Stars',
				'shards' => 'Shards',
				'cosmos' => 'Cosmos',
				'rainbow' => 'Rainbow',
				'swirl' => 'Swirl',
				'glitter' => 'Glitter',
				'gold' => 'Gold',
			],
			'inline' => true,
			'default' => 'bursts',
		],
		'foilColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Foil color',
			'description' => 'Colour of the metal under the print, silver by default.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#e2e6ec',
			],
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'How strongly the foil shows through the print, from 0 for plain card to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.85,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the holo pattern. Higher values pack in more, smaller elements.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'edgeSparkle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Edge sparkle',
			'description' => 'Brightness of the glitter on the silver border as it catches the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'frame' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Frame',
			'description' => 'Width of the sparkling border as a percentage of the card width. Match it to your card art.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'glare' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glare',
			'description' => 'Strength of the glossy highlight under the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'tiltMax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt max',
			'description' => 'Largest tilt in degrees as the pointer moves.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'hoverScale' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover scale',
			'description' => 'How much the card lifts while hovered.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.04,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Card width in px. The height follows the image.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 320,
		],
		'idle' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle',
			'description' => 'Drifts the light and tilt slowly when nobody is hovering, so the foil keeps shimmering.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'shadow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow',
			'description' => 'Soft shadow under the card that follows the tilt.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'image' => [
			'kind' => 'image',
		],
		'backImage' => [
			'kind' => 'image',
		],
		'alt' => [
			'kind' => 'text',
		],
		'preset' => [
			'kind' => 'select',
		],
		'foilColor' => [
			'kind' => 'color',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'edgeSparkle' => [
			'kind' => 'number',
		],
		'frame' => [
			'kind' => 'number',
		],
		'glare' => [
			'kind' => 'number',
		],
		'tiltMax' => [
			'kind' => 'number',
		],
		'hoverScale' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'width' => [
			'kind' => 'number',
		],
		'idle' => [
			'kind' => 'bool',
		],
		'shadow' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'face',
			'label' => 'Card faces',
			'type' => 'surface',
			'selector' => '.holo-card__face',
		],
	],
];
