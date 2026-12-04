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
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Testimonials',
			'type' => 'repeater',
			'titleProperty' => 'name',
			'fields' => [
				'quote' => [
					'label' => 'Quote',
					'type' => 'textarea',
				],
				'name' => [
					'label' => 'Name',
					'type' => 'text',
				],
				'role' => [
					'label' => 'Role or company',
					'type' => 'text',
				],
				'photo' => [
					'label' => 'Photo',
					'type' => 'image',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'quote' => 'For the first time, I send my website link without explaining anything first. It says what I do better than I did.',
					'name' => 'Camille Roy',
					'role' => 'Ceramist',
				],
				[
					'id' => 'rbb1',
					'quote' => 'Clear from the first call to the launch. I knew where we were at every step, and I can update everything myself.',
					'name' => 'Lucas Martin',
					'role' => 'Physiotherapist',
				],
				[
					'id' => 'rbb2',
					'quote' => 'Our bookings now come from the site instead of phone calls. And it finally looks like us.',
					'name' => 'Inès Favre',
					'role' => 'Yoga studio owner',
				],
			],
		],
		'autoplay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'interval' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Interval (s)',
			'type' => 'number',
			'step' => 0.5,
			'min' => 1,
			'max' => 30,
			'inline' => true,
			'default' => 6,
		],
		'transition' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Transition',
			'type' => 'select',
			'options' => [
				'fade' => 'Fade',
				'slide' => 'Slide',
			],
			'inline' => true,
			'default' => 'fade',
		],
		'arrows' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Arrows',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'dots' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Dots',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'align' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Alignment',
			'type' => 'select',
			'options' => [
				'center' => 'Centered',
				'left' => 'Left',
			],
			'inline' => true,
			'default' => 'center',
		],
		'quoteMark' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Quote mark',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'quoteSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Quote size (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 12,
			'max' => 80,
			'inline' => true,
			'default' => 28,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text color',
			'type' => 'color',
			'inline' => true,
		],
		'mutedColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Role color',
			'type' => 'color',
			'inline' => true,
		],
		'accent' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Quote mark and progress of the dots.',
			'type' => 'color',
			'inline' => true,
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'quote' => [
					'type' => 'textarea',
				],
				'name' => [
					'type' => 'text',
				],
				'role' => [
					'type' => 'text',
				],
				'photo' => [
					'type' => 'image',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'quote' => 'For the first time, I send my website link without explaining anything first. It says what I do better than I did.',
					'name' => 'Camille Roy',
					'role' => 'Ceramist',
				],
				[
					'id' => 'rbb1',
					'quote' => 'Clear from the first call to the launch. I knew where we were at every step, and I can update everything myself.',
					'name' => 'Lucas Martin',
					'role' => 'Physiotherapist',
				],
				[
					'id' => 'rbb2',
					'quote' => 'Our bookings now come from the site instead of phone calls. And it finally looks like us.',
					'name' => 'Inès Favre',
					'role' => 'Yoga studio owner',
				],
			],
		],
		'autoplay' => [
			'kind' => 'bool',
		],
		'interval' => [
			'kind' => 'number',
		],
		'transition' => [
			'kind' => 'select',
		],
		'arrows' => [
			'kind' => 'bool',
		],
		'dots' => [
			'kind' => 'bool',
		],
		'align' => [
			'kind' => 'select',
		],
		'quoteMark' => [
			'kind' => 'bool',
		],
		'quoteSize' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
		'mutedColor' => [
			'kind' => 'color',
		],
		'accent' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'slide',
			'label' => 'Slide',
			'type' => 'surface',
			'selector' => '.bt-slide',
		],
		[
			'key' => 'mark',
			'label' => 'Quote mark',
			'type' => 'text',
			'selector' => '.bt-mark',
		],
		[
			'key' => 'quote',
			'label' => 'Quote',
			'type' => 'text',
			'selector' => '.bt-quote',
		],
		[
			'key' => 'author',
			'label' => 'Author',
			'type' => 'box',
			'selector' => '.bt-author',
		],
		[
			'key' => 'arrows',
			'label' => 'Arrows',
			'type' => 'button',
			'selector' => '.bt-arrow',
		],
		[
			'key' => 'dots',
			'label' => 'Dots',
			'type' => 'button',
			'selector' => '.bt-dot',
		],
	],
];
