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
			'description' => 'Images shown in the row. Each keeps its natural aspect ratio unless fit is set. The alt text is announced to screen readers, the title and optional subtitle are shown above the row.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'src' => [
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
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
				'link' => [
					'label' => 'Link (opened from the centred card)',
					'type' => 'link',
				],
			],
		],
		'preset' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Preset',
			'description' => 'A starting shape for the invisible glass. Every lens prop below overrides the preset value when you pass it.',
			'type' => 'select',
			'options' => [
				'liquid' => 'Liquid',
				'ribbon' => 'Ribbon',
				'vortex' => 'Vortex',
				'arch' => 'Arch',
			],
			'inline' => true,
			'default' => 'liquid',
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Entrance once the images load. Rise lifts the cards in from below, bloom fades them in while the bend forms, spin lands a fast flick, deal spreads the cards from the middle. Any input skips it.',
			'type' => 'select',
			'options' => [
				'rise' => 'Rise',
				'bloom' => 'Bloom',
				'spin' => 'Spin',
				'deal' => 'Deal',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'rise',
		],
		'fit' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fit',
			'description' => 'Card shape. Natural keeps each image uncropped, the others crop every card to the same shape.',
			'type' => 'select',
			'options' => [
				'natural' => 'Natural',
				'portrait' => 'Portrait',
				'square' => 'Square',
				'landscape' => 'Landscape',
			],
			'inline' => true,
			'default' => 'natural',
		],
		'cardHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card height',
			'description' => 'Card height as a fraction of the container height.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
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
			'description' => 'Corner radius of the cards, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'lensWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Lens width',
			'description' => 'Width of the invisible glass as a fraction of the container width.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'lensHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Lens height',
			'description' => 'Height of the invisible glass as a fraction of the container width, so the bend keeps its shape at any size.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Rotation of the glass in degrees. It decides where its edge crosses the row.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'roundness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Roundness',
			'description' => 'Shape of the glass, from a rounded rectangle at 0 to a perfect ellipse at 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'bend' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bend',
			'description' => 'How far the row flexes where it passes the edge of the glass. The glass itself is never drawn and the images always stay connected.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'reach' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reach',
			'description' => 'Width of the curved edge of the glass. Small values give a tight kink, large values a long smooth bend.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'curl' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'CURL',
			'description' => 'Which way the ends of the row flex. Twist sends the left end down and the right end up, rise lifts both, fall drops both.',
			'type' => 'select',
			'options' => [
				'twist' => 'Twist',
				'rise' => 'Rise',
				'fall' => 'Fall',
			],
			'inline' => true,
		],
		'dispersion' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dispersion',
			'description' => 'Rainbow splitting of light, only where the edge of the glass bends the images.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'liquid' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Liquid',
			'description' => 'How much the glass stretches and wobbles like a liquid when the row moves. Off in every preset.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'followCursor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Follow cursor',
			'description' => 'Let the lens drift after the cursor like a loupe, and return to the center when it leaves.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'squeeze' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Squeeze',
			'description' => 'How much the cards shrink while the row moves fast. 0 keeps them at full size.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'focusOnClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Focus on click',
			'description' => 'Clicking a card centers it and opens it: the others part, the bend melts away and the card grows. Click, drag, scroll or Escape closes it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'autoplay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay',
			'description' => 'Advance one card at a time. Pauses on hover, focus and interaction, and when reduced motion is on.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'interval' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Interval',
			'description' => 'Seconds between autoplay steps.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'captions' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Captions',
			'description' => 'Show the title of the centered card above the row and a counter below it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'captureWheel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Capture wheel',
			'description' => 'Let a vertical mouse wheel scroll the carousel while hovering. Horizontal wheels and trackpads always scroll it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aria label',
			'type' => 'text',
			'default' => 'Image carousel',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'src' => [
					'type' => 'image',
				],
				'title' => [
					'type' => 'text',
				],
				'subtitle' => [
					'type' => 'text',
				],
				'alt' => [
					'type' => 'text',
				],
				'link' => [
					'type' => 'link',
				],
			],
		],
		'preset' => [
			'kind' => 'select',
		],
		'intro' => [
			'kind' => 'select',
		],
		'fit' => [
			'kind' => 'select',
		],
		'cardHeight' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'lensWidth' => [
			'kind' => 'number',
		],
		'lensHeight' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'roundness' => [
			'kind' => 'number',
		],
		'bend' => [
			'kind' => 'number',
		],
		'reach' => [
			'kind' => 'number',
		],
		'curl' => [
			'kind' => 'select',
		],
		'dispersion' => [
			'kind' => 'number',
		],
		'liquid' => [
			'kind' => 'number',
		],
		'followCursor' => [
			'kind' => 'bool',
		],
		'squeeze' => [
			'kind' => 'number',
		],
		'focusOnClick' => [
			'kind' => 'bool',
		],
		'autoplay' => [
			'kind' => 'bool',
		],
		'interval' => [
			'kind' => 'number',
		],
		'captions' => [
			'kind' => 'bool',
		],
		'captureWheel' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'caption',
			'label' => 'Caption',
			'type' => 'box',
			'selector' => '.flex-carousel__caption',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
			'selector' => '.flex-carousel__title',
		],
		[
			'key' => 'subtitle',
			'label' => 'Subtitle',
			'type' => 'text',
			'selector' => '.flex-carousel__subtitle',
		],
		[
			'key' => 'count',
			'label' => 'Counter',
			'type' => 'text',
			'selector' => '.flex-carousel__count',
		],
	],
];
