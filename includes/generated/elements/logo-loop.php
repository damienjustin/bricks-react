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
		'logos' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logos',
			'description' => 'Each logo is an image, an icon or a text wordmark. Title shows as a label or caption (see Labels) and names the link.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'src' => [
					'label' => 'Logo image',
					'type' => 'image',
				],
				'node' => [
					'label' => '…or icon',
					'type' => 'icon',
				],
				'text' => [
					'label' => '…or text',
					'type' => 'text',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
				'href' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'hoverColor' => [
					'label' => 'Hover color',
					'type' => 'color',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'text' => 'React',
					'title' => 'React',
				],
				[
					'id' => 'rbb1',
					'text' => 'Next.js',
					'title' => 'Next.js',
				],
				[
					'id' => 'rbb2',
					'text' => 'TypeScript',
					'title' => 'TypeScript',
				],
				[
					'id' => 'rbb3',
					'text' => 'Tailwind',
					'title' => 'Tailwind',
				],
				[
					'id' => 'rbb4',
					'text' => 'Bricks',
					'title' => 'Bricks',
				],
				[
					'id' => 'rbb5',
					'text' => 'WordPress',
					'title' => 'WordPress',
				],
			],
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed in pixels per second. Negative values reverse the direction.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way the logos travel.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
				'up' => 'Up',
				'down' => 'Down',
			],
			'inline' => true,
			'default' => 'left',
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Width of the loop. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '100%',
		],
		'logoHeight' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo height',
			'description' => 'Height of each logo in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 48,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between logos in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 56,
		],
		'hoverSpeed' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover speed',
			'description' => 'Speed while the loop is hovered or a logo has keyboard focus. 0 pauses it and a small value slows it down. By default it pauses.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Set to false to keep full speed on hover. Ignored when hoverSpeed is set.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'fadeOut' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade out',
			'description' => 'Fades the logos out softly at both ends. It is a transparent mask, so it works on any background.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'fadeOutWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade out width',
			'description' => 'Size of each fade as a fraction of the length, from 0 to 0.5.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.12,
		],
		'scaleOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Scale on hover',
			'description' => 'Grows the hovered logo slightly.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'layout' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Layout',
			'description' => 'Path the logos travel along: a straight line, a wave, an arc, or a ring that turns in 3D.',
			'type' => 'select',
			'options' => [
				'line' => 'Line',
				'wave' => 'Wave',
				'arc' => 'Arc',
				'orbit' => 'Orbit',
			],
			'inline' => true,
			'default' => 'line',
		],
		'bend' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bend',
			'description' => 'How strongly the path bends, from -1 to 1. It sets the height of the wave, the curve of the arc or the tilt of the orbit. Negative values flip it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'focus' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Focus',
			'description' => 'A lens in the middle, from 0 to 1. Logos grow and make room as they pass the center while the outer ones dim.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'magnify' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Magnify',
			'description' => 'Dock-style magnification under the cursor, from 0 to 1. Nearby logos move aside to make room.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'tiltX' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt back / forward',
			'description' => 'Tilts the loop back or forward in 3D, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'tiltY' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Turn sideways',
			'description' => 'Turns the loop to the side in 3D, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'step' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Step',
			'description' => 'Moves one logo at a time and pauses, centering each logo in turn. Speed sets the pace.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'muted' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Muted',
			'description' => 'Greys out and dims the logos until one is hovered or centered, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'labels' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Labels',
			'description' => 'Shows each logo\'s title beside it, below it, or as a small caption when it is hovered or centered.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'inline' => 'Inline',
				'below' => 'Below',
				'hover' => 'Hover',
			],
			'inline' => true,
			'default' => 'none',
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Lets people drag or swipe the loop and fling it. Links still open with a normal click.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'scrollBoost' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll boost',
			'description' => 'Speeds the loop up while the page scrolls and reverses it when scrolling up, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Logos fade and rise in from left to right the first time the loop comes into view.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aria label',
			'description' => 'Accessible name for the loop.',
			'type' => 'text',
			'default' => 'Partner logos',
		],
	],
	'props' => [
		'logos' => [
			'kind' => 'items',
			'fields' => [
				'src' => [
					'type' => 'image',
				],
				'node' => [
					'type' => 'icon',
				],
				'text' => [
					'type' => 'text',
				],
				'title' => [
					'type' => 'text',
				],
				'alt' => [
					'type' => 'text',
				],
				'href' => [
					'type' => 'link',
				],
				'hoverColor' => [
					'type' => 'color',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'text' => 'React',
					'title' => 'React',
				],
				[
					'id' => 'rbb1',
					'text' => 'Next.js',
					'title' => 'Next.js',
				],
				[
					'id' => 'rbb2',
					'text' => 'TypeScript',
					'title' => 'TypeScript',
				],
				[
					'id' => 'rbb3',
					'text' => 'Tailwind',
					'title' => 'Tailwind',
				],
				[
					'id' => 'rbb4',
					'text' => 'Bricks',
					'title' => 'Bricks',
				],
				[
					'id' => 'rbb5',
					'text' => 'WordPress',
					'title' => 'WordPress',
				],
			],
		],
		'speed' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'width' => [
			'kind' => 'smart',
		],
		'logoHeight' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'hoverSpeed' => [
			'kind' => 'number',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
		'fadeOut' => [
			'kind' => 'bool',
		],
		'fadeOutWidth' => [
			'kind' => 'number',
		],
		'scaleOnHover' => [
			'kind' => 'bool',
		],
		'layout' => [
			'kind' => 'select',
		],
		'bend' => [
			'kind' => 'number',
		],
		'focus' => [
			'kind' => 'number',
		],
		'magnify' => [
			'kind' => 'number',
		],
		'tiltX' => [
			'kind' => 'number',
		],
		'tiltY' => [
			'kind' => 'number',
		],
		'step' => [
			'kind' => 'bool',
		],
		'muted' => [
			'kind' => 'number',
		],
		'labels' => [
			'kind' => 'select',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'scrollBoost' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'item',
			'label' => 'Logos',
			'type' => 'box',
			'selector' => '.logoloop__item',
		],
		[
			'key' => 'image',
			'label' => 'Logo images',
			'type' => 'surface',
			'selector' => '.logoloop__node img',
		],
		[
			'key' => 'wordmark',
			'label' => 'Text logos',
			'type' => 'text',
			'selector' => '.rbb-wordmark',
		],
		[
			'key' => 'label',
			'label' => 'Labels',
			'type' => 'text',
			'selector' => '.logoloop__label',
		],
		[
			'key' => 'tip',
			'label' => 'Captions',
			'type' => 'box',
			'selector' => '.logoloop__tip',
		],
	],
];
