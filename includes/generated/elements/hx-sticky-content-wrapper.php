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
		'hx_motion' => 'Motion',
		'hx_image' => 'Image',
		'rbbContent' => 'Content',
		'rbbAnimation' => 'Animation',
	],
	'controls' => [
		'bgColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Bg color',
			'description' => 'Background color of the sticky section, including the gap between the content and image panes.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Text color',
			'description' => 'Color of the text content and the scroll indicator.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'contentEnterYPercent' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Content enter y percent',
			'description' => 'Vertical offset (% of content height) each content block starts from before sliding into place.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 60,
			'inline' => true,
			'default' => 2,
		],
		'initialImageScale' => [
			'tab' => 'content',
			'group' => 'hx_image',
			'label' => 'Initial image scale',
			'description' => 'Scale of an image before it becomes the active image.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 1,
			'max' => 2.5,
			'inline' => true,
			'default' => 1.5,
		],
		'activeImageScale' => [
			'tab' => 'content',
			'group' => 'hx_image',
			'label' => 'Active image scale',
			'description' => 'Scale of the image while it is active on screen.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 1,
			'max' => 2,
			'inline' => true,
			'default' => 1.2,
		],
		'exitImageScale' => [
			'tab' => 'content',
			'group' => 'hx_image',
			'label' => 'Exit image scale',
			'description' => 'Scale of an image after it has exited.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 1,
			'max' => 1.5,
			'inline' => true,
			'default' => 1,
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Steps',
			'type' => 'repeater',
			'titleProperty' => 'heading',
			'fields' => [
				'heading' => [
					'label' => 'Heading',
					'type' => 'text',
				],
				'paragraphs' => [
					'label' => 'Paragraphs (one per line)',
					'type' => 'textarea',
				],
				'list' => [
					'label' => 'List (one item per line)',
					'type' => 'textarea',
				],
				'linkText' => [
					'label' => 'Link text',
					'type' => 'text',
				],
				'linkHref' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'heading' => 'Designed for Modern Living',
					'paragraphs' => 'Thoughtfully crafted residences that seamlessly blend architecture, comfort, and lifestyle-creating spaces where design enhances everyday living.',
					'list' => '• Open layouts with natural light
• Premium materials and finishes
• Smart and sustainable design',
					'linkText' => 'Explore Residences',
					'linkHref' => [
						'type' => 'external',
						'url' => '#',
					],
					'image' => [
						'url' => 'https://picsum.photos/seed/v01/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'heading' => 'Locations That Matter',
					'paragraphs' => 'Strategically located developments offering seamless connectivity to business hubs, education centers, and lifestyle destinations.',
					'list' => '• Close to key urban corridors
• Excellent transport connectivity
• Surrounded by lifestyle hubs',
					'linkText' => 'View Locations',
					'linkHref' => [
						'type' => 'external',
						'url' => '#',
					],
					'image' => [
						'url' => 'https://picsum.photos/seed/v02/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'heading' => 'Built for Long-Term Value',
					'paragraphs' => 'Engineered for durability and appreciation, ensuring your investment continues to grow alongside evolving urban landscapes.',
					'list' => '• High-quality construction standards
• Future-ready infrastructure
• Strong long-term appreciation potential',
					'linkText' => 'Explore Investment',
					'linkHref' => [
						'type' => 'external',
						'url' => '#',
					],
					'image' => [
						'url' => 'https://picsum.photos/seed/v03/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'heading' => 'Crafted for Elevated Experiences',
					'paragraphs' => 'From curated amenities to refined interiors, every detail is designed to deliver a seamless and elevated lifestyle experience.',
					'list' => '• World-class lifestyle amenities
• Thoughtfully designed interiors
• Community-driven living spaces',
					'linkText' => 'View Amenities',
					'linkHref' => [
						'type' => 'external',
						'url' => '#',
					],
					'image' => [
						'url' => 'https://picsum.photos/seed/v04/1600/1200',
						'external' => true,
					],
				],
			],
		],
		'scrollLabel' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll indicator text',
			'type' => 'text',
			'default' => 'scroll',
		],
		'hideScrollIndicator' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Hide the scroll indicator',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'bgColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'contentEnterYPercent' => [
			'kind' => 'number',
		],
		'initialImageScale' => [
			'kind' => 'number',
		],
		'activeImageScale' => [
			'kind' => 'number',
		],
		'exitImageScale' => [
			'kind' => 'number',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'heading' => [
					'type' => 'text',
				],
				'paragraphs' => [
					'type' => 'lines',
				],
				'list' => [
					'type' => 'lines',
				],
				'linkText' => [
					'type' => 'text',
					'path' => 'link.text',
				],
				'linkHref' => [
					'type' => 'link',
					'path' => 'link.href',
				],
				'image' => [
					'type' => 'image',
				],
				'alt' => [
					'type' => 'text',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'heading' => 'Designed for Modern Living',
					'paragraphs' => 'Thoughtfully crafted residences that seamlessly blend architecture, comfort, and lifestyle-creating spaces where design enhances everyday living.',
					'list' => '• Open layouts with natural light
• Premium materials and finishes
• Smart and sustainable design',
					'linkText' => 'Explore Residences',
					'linkHref' => [
						'type' => 'external',
						'url' => '#',
					],
					'image' => [
						'url' => 'https://picsum.photos/seed/v01/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'heading' => 'Locations That Matter',
					'paragraphs' => 'Strategically located developments offering seamless connectivity to business hubs, education centers, and lifestyle destinations.',
					'list' => '• Close to key urban corridors
• Excellent transport connectivity
• Surrounded by lifestyle hubs',
					'linkText' => 'View Locations',
					'linkHref' => [
						'type' => 'external',
						'url' => '#',
					],
					'image' => [
						'url' => 'https://picsum.photos/seed/v02/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'heading' => 'Built for Long-Term Value',
					'paragraphs' => 'Engineered for durability and appreciation, ensuring your investment continues to grow alongside evolving urban landscapes.',
					'list' => '• High-quality construction standards
• Future-ready infrastructure
• Strong long-term appreciation potential',
					'linkText' => 'Explore Investment',
					'linkHref' => [
						'type' => 'external',
						'url' => '#',
					],
					'image' => [
						'url' => 'https://picsum.photos/seed/v03/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'heading' => 'Crafted for Elevated Experiences',
					'paragraphs' => 'From curated amenities to refined interiors, every detail is designed to deliver a seamless and elevated lifestyle experience.',
					'list' => '• World-class lifestyle amenities
• Thoughtfully designed interiors
• Community-driven living spaces',
					'linkText' => 'View Amenities',
					'linkHref' => [
						'type' => 'external',
						'url' => '#',
					],
					'image' => [
						'url' => 'https://picsum.photos/seed/v04/1600/1200',
						'external' => true,
					],
				],
			],
		],
		'scrollLabel' => [
			'kind' => 'text',
		],
		'hideScrollIndicator' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'heading',
			'label' => 'Heading',
			'type' => 'text',
			'selector' => '.flex-col > h3',
		],
		[
			'key' => 'paragraph',
			'label' => 'Paragraphs',
			'type' => 'text',
			'selector' => '.flex-col > p',
		],
		[
			'key' => 'listItem',
			'label' => 'List items',
			'type' => 'text',
			'selector' => '.flex-col li',
		],
		[
			'key' => 'link',
			'label' => 'Link',
			'type' => 'box',
			'selector' => '.flex-col > a',
		],
		[
			'key' => 'image',
			'label' => 'Images',
			'type' => 'surface',
			'selector' => 'img.object-cover',
		],
		[
			'key' => 'scrollLabel',
			'label' => 'Scroll indicator',
			'type' => 'text',
			'selector' => '.fixed.bottom-10 > p',
		],
	],
];
