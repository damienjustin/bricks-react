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
			'description' => 'Images placed around the ring. The alt text is announced to screen readers, the title and optional subtitle are shown by captions. Passing a new list of the same length crossfades each card to its new image.',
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
			'description' => 'Shape of the ring. Cylinder faces the cards outward, orbit keeps every card turned toward you, wheel spins top to bottom, and panorama puts the camera inside the ring.',
			'type' => 'select',
			'options' => [
				'cylinder' => 'Cylinder',
				'orbit' => 'Orbit',
				'wheel' => 'Wheel',
				'panorama' => 'Panorama',
			],
			'inline' => true,
			'default' => 'cylinder',
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Entrance once the images load. Assemble glides the cards in from a wider ring, rise slides them in one by one from the edge of the frame, and spin lands a fast turn.',
			'type' => 'select',
			'options' => [
				'assemble' => 'Assemble',
				'rise' => 'Rise',
				'spin' => 'Spin',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'rise',
		],
		'cardWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card width',
			'description' => 'Card width in px. The whole ring scales down to fit its container when it needs to.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 220,
		],
		'aspectRatio' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Aspect ratio',
			'description' => 'Card width divided by its height. Images are cropped to fill the card.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between neighbouring cards, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 25,
		],
		'curve' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Curve',
			'description' => 'How far the cards bend to follow the ring, from flat at 0 to fully wrapped at 1. Ignored by orbit.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Camera angle in degrees. Negative values look down onto the ring.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Perspective',
			'description' => 'Camera distance in px. Lower values exaggerate depth. Panorama sets its own, since the camera sits at the centre.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'autoplay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay',
			'description' => 'Drift turns the ring continuously, step moves one card at a time and settles on it, off only moves when you do.',
			'type' => 'select',
			'options' => [
				'drift' => 'Drift',
				'step' => 'Step',
				'off' => 'Off',
			],
			'inline' => true,
			'default' => 'drift',
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Drift speed in degrees per second.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'interval' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Interval',
			'description' => 'Seconds between moves in step mode.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way the front cards travel. A flick changes it to the way you threw the ring. On the wheel, left means up.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'left',
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Lets you grab and throw the ring with a mouse, finger or horizontal trackpad scroll.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'momentum' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Momentum',
			'description' => 'How long a throw keeps gliding before it blends back into the autoplay speed, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'snap' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Snap',
			'description' => 'Settles on a card whenever the ring comes to rest.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Eases the ring to a stop while the pointer is over it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'focusOnClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Focus on click',
			'description' => 'Clicking a card turns it to the front.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'parallax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax',
			'description' => 'How much the camera leans toward the pointer, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'stretch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stretch',
			'description' => 'How much the ring swells outward when it spins fast, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'depthFade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Depth fade',
			'description' => 'How strongly cards fade into fadeColor as they turn away, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.55,
		],
		'fadeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade color',
			'description' => 'Color distant cards fade toward. Match it to the background behind the carousel.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'innerShade' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Inner shade',
			'description' => 'Brightness of the inside faces seen through the back of the ring, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'cornerRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Corner radius',
			'description' => 'Corner radius of the cards, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'captions' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Captions',
			'description' => 'Shows the front card title, subtitle and position under the ring.',
			'type' => 'checkbox',
			'inline' => true,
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
		'cardWidth' => [
			'kind' => 'number',
		],
		'aspectRatio' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'curve' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'autoplay' => [
			'kind' => 'select',
		],
		'speed' => [
			'kind' => 'number',
		],
		'interval' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'momentum' => [
			'kind' => 'number',
		],
		'snap' => [
			'kind' => 'bool',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
		'focusOnClick' => [
			'kind' => 'bool',
		],
		'parallax' => [
			'kind' => 'number',
		],
		'stretch' => [
			'kind' => 'number',
		],
		'depthFade' => [
			'kind' => 'number',
		],
		'fadeColor' => [
			'kind' => 'color',
		],
		'innerShade' => [
			'kind' => 'number',
		],
		'cornerRadius' => [
			'kind' => 'number',
		],
		'captions' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'surface',
			'selector' => '.circular-carousel__frame',
		],
		[
			'key' => 'caption',
			'label' => 'Caption',
			'type' => 'box',
			'selector' => '.circular-carousel__caption',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
			'selector' => '.circular-carousel__title',
		],
		[
			'key' => 'subtitle',
			'label' => 'Subtitle',
			'type' => 'text',
			'selector' => '.circular-carousel__subtitle',
		],
		[
			'key' => 'count',
			'label' => 'Counter',
			'type' => 'text',
			'selector' => '.circular-carousel__count',
		],
	],
];
