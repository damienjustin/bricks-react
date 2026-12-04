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
			'description' => 'Slides to display. Pass image URLs or objects with an image URL and alt text.',
			'type' => 'repeater',
			'fields' => [
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
			],
		],
		'cardWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card width',
			'description' => 'Width of each card in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 300,
		],
		'cardHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card height',
			'description' => 'Height of each card in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 380,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner rounding of the cards in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 18,
		],
		'tint' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tint',
			'description' => 'Colour multiplied over cards as they recede, shading the depth of the stack.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#05060a',
			],
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'Z distance in pixels between each card along the depth rail. Higher values push the stack further back.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 220,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'Lateral offset in pixels applied per card so the stack fans out to one side.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 90,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Degrees each receding card rotates around the vertical axis, revealing its edge.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 22,
		],
		'tiltDirection' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt direction',
			'description' => 'Which side the stack fans and tilts toward.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'right',
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Perspective',
			'description' => 'CSS perspective in pixels. Lower values exaggerate the depth foreshortening.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1400,
		],
		'visibleCards' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Visible cards',
			'description' => 'How many cards deep remain visible before further ones fade out.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 4,
		],
		'falloff' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Falloff',
			'description' => 'How quickly brightness, tint and blur ramp up with depth.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'blur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur',
			'description' => 'Maximum blur in pixels applied to the furthest visible card.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Length of the advance transition in milliseconds.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 700,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'GSAP easing used for navigation transitions.',
			'type' => 'text',
			'default' => 'power3.out',
		],
		'autoplay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay',
			'description' => 'Auto-advance the carousel, pausing on hover or focus.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'autoplayDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay delay',
			'description' => 'Delay between auto-advances in milliseconds.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 3200,
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Wrap seamlessly from the last card back to the first.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showControls' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show controls',
			'description' => 'Show the previous / next arrow buttons.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showIndicators' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show indicators',
			'description' => 'Show the dot indicators.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aria label',
			'type' => 'text',
			'default' => 'Depth carousel',
		],
		'prevLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Previous button aria label',
			'type' => 'text',
			'default' => 'Previous slide',
		],
		'nextLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Next button aria label',
			'type' => 'text',
			'default' => 'Next slide',
		],
		'slideLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dot aria label',
			'description' => 'Read before the slide number.',
			'type' => 'text',
			'default' => 'Go to slide',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'image' => [
					'type' => 'image',
				],
				'alt' => [
					'type' => 'text',
				],
			],
		],
		'cardWidth' => [
			'kind' => 'number',
		],
		'cardHeight' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'tint' => [
			'kind' => 'color',
		],
		'depth' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'tiltDirection' => [
			'kind' => 'select',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'visibleCards' => [
			'kind' => 'number',
		],
		'falloff' => [
			'kind' => 'number',
		],
		'blur' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'text',
		],
		'autoplay' => [
			'kind' => 'bool',
		],
		'autoplayDelay' => [
			'kind' => 'number',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'showControls' => [
			'kind' => 'bool',
		],
		'showIndicators' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'prevLabel' => [
			'kind' => 'text',
		],
		'nextLabel' => [
			'kind' => 'text',
		],
		'slideLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'surface',
			'selector' => '.depth-carousel__card',
		],
		[
			'key' => 'arrow',
			'label' => 'Arrows',
			'type' => 'button',
			'selector' => '.depth-carousel__arrow',
		],
		[
			'key' => 'dots',
			'label' => 'Dots bar',
			'type' => 'surface',
			'selector' => '.depth-carousel__dots',
		],
		[
			'key' => 'dot',
			'label' => 'Dots',
			'type' => 'button',
			'selector' => '.depth-carousel__dot',
		],
	],
];
