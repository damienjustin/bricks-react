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
			'description' => 'Slides to morph between. Each item is an image URL with an optional caption.',
			'type' => 'repeater',
			'titleProperty' => 'caption',
			'fields' => [
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'caption' => [
					'label' => 'Caption',
					'type' => 'text',
				],
			],
		],
		'startIndex' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Start index',
			'description' => 'Index of the slide shown on mount.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 0,
		],
		'transition' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Transition',
			'description' => 'Character of the GPU displacement morph between slides.',
			'type' => 'select',
			'options' => [
				'melt' => 'Melt',
				'ripple' => 'Ripple',
				'shear' => 'Shear',
				'swirl' => 'Swirl',
			],
			'inline' => true,
			'default' => 'melt',
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Length of a full transition in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.1,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'GSAP easing curve used to drive the transition progress.',
			'type' => 'text',
			'default' => 'power2.inOut',
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'Strength of the displacement — how far the images warp during the morph.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.55,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Frequency of the procedural noise field (affects the Melt transition most).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.4,
		],
		'aberration' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aberration',
			'description' => 'Amount of RGB split that peaks mid-transition and resolves to zero.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'drift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Drift',
			'description' => 'Idle drift / breathing applied to the current image so it is never fully static.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'autoplay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay',
			'description' => 'Advance slides automatically; pauses on hover.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'autoplayDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay delay',
			'description' => 'Seconds each slide holds before autoplay advances.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Wrap around from the last slide back to the first.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the slider in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'overlayColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Overlay color',
			'description' => 'Tint used for the subtle edge vignette over the images.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#05060a',
			],
		],
		'showCaptions' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show captions',
			'description' => 'Show slide captions that animate in with each transition.',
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
			'description' => 'Show the slide indicator dots.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aria label',
			'type' => 'text',
			'default' => 'Image morph slider',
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
				'caption' => [
					'type' => 'text',
				],
			],
		],
		'startIndex' => [
			'kind' => 'number',
		],
		'transition' => [
			'kind' => 'select',
		],
		'duration' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'text',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'aberration' => [
			'kind' => 'number',
		],
		'drift' => [
			'kind' => 'number',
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
		'radius' => [
			'kind' => 'number',
		],
		'overlayColor' => [
			'kind' => 'color',
		],
		'showCaptions' => [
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
			'key' => 'caption',
			'label' => 'Caption',
			'type' => 'box',
			'selector' => '.morph-slider-caption',
		],
		[
			'key' => 'captionText',
			'label' => 'Caption text',
			'type' => 'text',
			'selector' => '.morph-slider-caption-text',
		],
		[
			'key' => 'controls',
			'label' => 'Buttons bar',
			'type' => 'surface',
			'selector' => '.morph-slider-controls',
		],
		[
			'key' => 'button',
			'label' => 'Buttons',
			'type' => 'button',
			'selector' => '.morph-slider-btn',
		],
		[
			'key' => 'dot',
			'label' => 'Dots',
			'type' => 'button',
			'selector' => '.morph-slider-dot',
		],
	],
];
