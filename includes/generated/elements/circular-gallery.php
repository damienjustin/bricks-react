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
			'label' => 'Items',
			'description' => 'Images to show. `text` is the title under each card, `description` appears under the title when a card is open and `alt` names the image for screen readers.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'text',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
			],
		],
		'bend' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bend',
			'description' => 'Curvature of the arc. Positive values arch the cards down at the edges, negative values lift them, 0 lays them flat.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'itemSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Item size',
			'description' => 'Card height relative to the container, from 0.2 to 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'itemAspect' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Item aspect',
			'description' => 'Card width divided by height. Images are cropped to fill the card.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.78,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between cards as a fraction of the card width.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.26,
		],
		'borderRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border radius',
			'description' => 'Corner radius as a fraction of the card size, from 0 (square) to 0.5 (fully round).',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'wave' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wave',
			'description' => 'How much the cards ripple while the gallery moves. 0 keeps them flat.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'fadeEdges' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade edges',
			'description' => 'Fades the cards out toward the left and right edges, from 0 to 0.5 of the width.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.12,
		],
		'shadow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow',
			'description' => 'Strength of the soft shadow under each card.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Color of the titles, the keyboard focus ring and the placeholder shown while images load.',
			'type' => 'color',
			'inline' => true,
		],
		'font' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font',
			'description' => 'CSS font shorthand for the titles. The size scales with the cards, so 30px means the default size and larger values make the titles bigger.',
			'type' => 'text',
			'default' => 'bold 30px Figtree',
		],
		'fontUrl' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font URL',
			'description' => 'Font for the titles: a stylesheet URL or a font file (.woff2, .woff, .ttf, .otf). Its family replaces the one in Font. Leave empty to use Figtree, shipped with the plugin.',
			'type' => 'text',
		],
		'showTitles' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show titles',
			'description' => 'Shows the title of each card underneath it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'scrollSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll speed',
			'description' => 'How far the gallery travels per drag or wheel movement.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'scrollEase' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll ease',
			'description' => 'How quickly the gallery catches up with the input, from 0.001 (floaty) to 1 (instant).',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'snap' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Snap',
			'description' => 'Settles on the nearest card after dragging or scrolling.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'autoScroll' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Auto scroll',
			'description' => 'Speed of an automatic drift, where 1 moves about one card every four seconds and negative values drift the other way. It pauses on hover, while dragging, while a card is open and briefly after any input.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'grayscale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grayscale',
			'description' => 'Shows the images in grayscale and brings the color back on hover, focus or when opened.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'openOnClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Open on click',
			'description' => 'Clicking a card opens it to its full image. Click it again, click outside it, press Escape or use the close button to return. When off, clicking a card centers it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Glides the cards in when the gallery mounts.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'dpr' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dpr',
			'description' => 'Maximum device pixel ratio, capped at 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aria label',
			'type' => 'text',
			'default' => 'Image gallery',
		],
		'closeLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Close button aria label',
			'type' => 'text',
			'default' => 'Close',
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
				'description' => [
					'type' => 'text',
				],
				'alt' => [
					'type' => 'text',
				],
			],
		],
		'bend' => [
			'kind' => 'number',
		],
		'itemSize' => [
			'kind' => 'number',
		],
		'itemAspect' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'borderRadius' => [
			'kind' => 'number',
		],
		'wave' => [
			'kind' => 'number',
		],
		'fadeEdges' => [
			'kind' => 'number',
		],
		'shadow' => [
			'kind' => 'number',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'font' => [
			'kind' => 'text',
		],
		'fontUrl' => [
			'kind' => 'text',
		],
		'showTitles' => [
			'kind' => 'bool',
		],
		'scrollSpeed' => [
			'kind' => 'number',
		],
		'scrollEase' => [
			'kind' => 'number',
		],
		'snap' => [
			'kind' => 'bool',
		],
		'autoScroll' => [
			'kind' => 'number',
		],
		'grayscale' => [
			'kind' => 'bool',
		],
		'openOnClick' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'closeLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'caption',
			'label' => 'Opened image description',
			'type' => 'text',
			'selector' => '.circular-gallery-caption-text',
		],
		[
			'key' => 'close',
			'label' => 'Close button',
			'type' => 'button',
			'selector' => '.circular-gallery-close',
		],
	],
];
