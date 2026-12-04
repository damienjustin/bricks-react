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
		'hx_style' => 'Style',
		'rbbContent' => 'Content',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Text color',
			'description' => 'Text color used for the timeline title, dates, and milestone descriptions.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'mutedTextColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Muted text color',
			'description' => 'Secondary text color for descriptions and the period label.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#3f3f46',
			],
		],
		'activeColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Active color',
			'description' => 'Accent color shared by the active timeline line, dots, and milestone stems.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5f00',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Background color',
			'description' => 'Background color of the timeline section.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'type' => 'text',
			'default' => 'Product Storyline',
		],
		'periodLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Period label',
			'type' => 'text',
			'default' => '2020-2026',
		],
		'imageUrl' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'type' => 'image',
			'default' => [
				'url' => 'https://picsum.photos/1600/900',
				'external' => true,
			],
		],
		'imageAlt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image alt text',
			'type' => 'text',
			'default' => 'Modern office workspace',
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Milestones',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'title' => [
					'label' => 'Date or heading',
					'type' => 'text',
				],
				'text' => [
					'label' => 'Text',
					'type' => 'textarea',
				],
				'position' => [
					'label' => 'Row',
					'type' => 'select',
					'options' => [
						'top' => 'Top',
						'bottom' => 'Bottom',
					],
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'title' => '2020 March',
					'text' => 'Signal research turns scattered notes into a clear product thesis',
					'position' => 'top',
				],
				[
					'id' => 'rbb1',
					'title' => '2020 November',
					'text' => 'Prototype sprint validates the experience with real operators',
					'position' => 'bottom',
				],
				[
					'id' => 'rbb2',
					'title' => '2021 July',
					'text' => 'Founding release ships with the first live customer journeys',
					'position' => 'top',
				],
				[
					'id' => 'rbb3',
					'title' => '2022 October',
					'text' => 'Community feedback reshapes the roadmap into sharper releases',
					'position' => 'bottom',
				],
				[
					'id' => 'rbb4',
					'title' => '2023 April',
					'text' => 'Automation layer connects insight, publishing, and sales motion',
					'position' => 'top',
				],
				[
					'id' => 'rbb5',
					'title' => '2025 September',
					'text' => 'Companion mobile workflows make the timeline travel-ready',
					'position' => 'bottom',
				],
				[
					'id' => 'rbb6',
					'title' => '2026 May',
					'text' => 'New markets open with localized launches and faster onboarding',
					'position' => 'top',
				],
			],
		],
		'showImage' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show image',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'smoothScroll' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smooth scrolling',
			'description' => 'Smooths the scrolling of the whole page (Lenis) while the timeline is on it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'textColor' => [
			'kind' => 'color',
		],
		'mutedTextColor' => [
			'kind' => 'color',
		],
		'activeColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'title' => [
			'kind' => 'text',
		],
		'periodLabel' => [
			'kind' => 'text',
		],
		'imageUrl' => [
			'kind' => 'image',
		],
		'imageAlt' => [
			'kind' => 'text',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'title' => [
					'type' => 'text',
				],
				'text' => [
					'type' => 'textarea',
				],
				'position' => [
					'type' => 'select',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'title' => '2020 March',
					'text' => 'Signal research turns scattered notes into a clear product thesis',
					'position' => 'top',
				],
				[
					'id' => 'rbb1',
					'title' => '2020 November',
					'text' => 'Prototype sprint validates the experience with real operators',
					'position' => 'bottom',
				],
				[
					'id' => 'rbb2',
					'title' => '2021 July',
					'text' => 'Founding release ships with the first live customer journeys',
					'position' => 'top',
				],
				[
					'id' => 'rbb3',
					'title' => '2022 October',
					'text' => 'Community feedback reshapes the roadmap into sharper releases',
					'position' => 'bottom',
				],
				[
					'id' => 'rbb4',
					'title' => '2023 April',
					'text' => 'Automation layer connects insight, publishing, and sales motion',
					'position' => 'top',
				],
				[
					'id' => 'rbb5',
					'title' => '2025 September',
					'text' => 'Companion mobile workflows make the timeline travel-ready',
					'position' => 'bottom',
				],
				[
					'id' => 'rbb6',
					'title' => '2026 May',
					'text' => 'New markets open with localized launches and faster onboarding',
					'position' => 'top',
				],
			],
		],
		'showImage' => [
			'kind' => 'bool',
		],
		'smoothScroll' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'section',
			'label' => 'Section',
			'type' => 'surface',
		],
		[
			'key' => 'image',
			'label' => 'Image',
			'type' => 'box',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'period',
			'label' => 'Period',
			'type' => 'text',
		],
		[
			'key' => 'line',
			'label' => 'Line',
			'type' => 'surface',
			'selector' => '.journey-line',
		],
		[
			'key' => 'lineEnds',
			'label' => 'Line ends',
			'type' => 'surface',
			'selector' => '[data-hx-part=line-end]',
		],
		[
			'key' => 'dot',
			'label' => 'Dots',
			'type' => 'surface',
			'selector' => '[data-hx-part=dot]',
		],
		[
			'key' => 'stem',
			'label' => 'Stems',
			'type' => 'surface',
			'selector' => '[data-hx-part=stem]',
		],
		[
			'key' => 'heading',
			'label' => 'Milestone heading',
			'type' => 'text',
			'selector' => '[data-hx-part=heading]',
		],
		[
			'key' => 'text',
			'label' => 'Milestone text',
			'type' => 'text',
			'selector' => '[data-hx-part=text]',
		],
	],
];
