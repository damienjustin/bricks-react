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
		'rbbContent' => 'Content',
	],
	'controls' => [
		'bgColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Bg color',
			'description' => 'Background color of the section.',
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
			'description' => 'Color of the section text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'translateX' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Translate x',
			'description' => 'Image parallax travel as a percentage of the image width. Each image starts at -translateX% and scrolls to +translateX%.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 50,
			'inline' => true,
			'default' => 30,
		],
		'cardGap' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Card gap',
			'description' => 'Gap between industry cards, in vw.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 30,
			'inline' => true,
			'default' => 15,
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Cards',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'number' => [
					'label' => 'Number',
					'type' => 'text',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'paragraphs' => [
					'label' => 'Paragraphs (one per line)',
					'type' => 'textarea',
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
					'number' => '01',
					'title' => 'Burj Khalifa',
					'paragraphs' => 'Burj Khalifa represents the highest standard of luxury living in Dubai, combining iconic architecture, unmatched skyline views, and an address that carries global prestige.
From ultra-premium residences to a location at the heart of Downtown Dubai, the property offers immediate access to luxury retail, fine dining, and a lifestyle defined by exclusivity, convenience, and long-term value.',
					'image' => [
						'url' => 'https://picsum.photos/seed/v05/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'number' => '02',
					'title' => 'Palm Jumeirah',
					'paragraphs' => 'Palm Jumeirah is one of Dubai’s most sought-after waterfront destinations, known for its private beachfront residences, resort-style environment, and exceptional coastal views.
Whether for end-use or investment, the location offers a rare combination of luxury, privacy, and international appeal, making it one of the strongest lifestyle-led property assets in the region.',
					'image' => [
						'url' => 'https://picsum.photos/seed/v06/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'number' => '03',
					'title' => 'Dubai Marina',
					'paragraphs' => 'Dubai Marina offers a dynamic urban waterfront experience, blending high-rise luxury apartments with vibrant retail, dining, and leisure experiences in one connected district.
Its strong rental demand, premium lifestyle positioning, and consistent desirability make Dubai Marina a compelling option for both investors and residents seeking modern city living.',
					'image' => [
						'url' => 'https://picsum.photos/seed/v07/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'number' => '04',
					'title' => 'Dubai Creek Harbour',
					'paragraphs' => 'Dubai Creek Harbour is emerging as one of the city’s most future-ready residential destinations, offering refined waterfront living with a strong focus on design, accessibility, and long-term growth.
With its master-planned ecosystem, premium residences, and strong development vision, the district is positioned as a next-generation address for buyers seeking both lifestyle and appreciation potential.',
					'image' => [
						'url' => 'https://picsum.photos/seed/v08/1600/1200',
						'external' => true,
					],
				],
			],
		],
	],
	'props' => [
		'bgColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'translateX' => [
			'kind' => 'number',
		],
		'cardGap' => [
			'kind' => 'number',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'number' => [
					'type' => 'text',
				],
				'title' => [
					'type' => 'text',
				],
				'paragraphs' => [
					'type' => 'lines',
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
					'number' => '01',
					'title' => 'Burj Khalifa',
					'paragraphs' => 'Burj Khalifa represents the highest standard of luxury living in Dubai, combining iconic architecture, unmatched skyline views, and an address that carries global prestige.
From ultra-premium residences to a location at the heart of Downtown Dubai, the property offers immediate access to luxury retail, fine dining, and a lifestyle defined by exclusivity, convenience, and long-term value.',
					'image' => [
						'url' => 'https://picsum.photos/seed/v05/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'number' => '02',
					'title' => 'Palm Jumeirah',
					'paragraphs' => 'Palm Jumeirah is one of Dubai’s most sought-after waterfront destinations, known for its private beachfront residences, resort-style environment, and exceptional coastal views.
Whether for end-use or investment, the location offers a rare combination of luxury, privacy, and international appeal, making it one of the strongest lifestyle-led property assets in the region.',
					'image' => [
						'url' => 'https://picsum.photos/seed/v06/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'number' => '03',
					'title' => 'Dubai Marina',
					'paragraphs' => 'Dubai Marina offers a dynamic urban waterfront experience, blending high-rise luxury apartments with vibrant retail, dining, and leisure experiences in one connected district.
Its strong rental demand, premium lifestyle positioning, and consistent desirability make Dubai Marina a compelling option for both investors and residents seeking modern city living.',
					'image' => [
						'url' => 'https://picsum.photos/seed/v07/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'number' => '04',
					'title' => 'Dubai Creek Harbour',
					'paragraphs' => 'Dubai Creek Harbour is emerging as one of the city’s most future-ready residential destinations, offering refined waterfront living with a strong focus on design, accessibility, and long-term growth.
With its master-planned ecosystem, premium residences, and strong development vision, the district is positioned as a next-generation address for buyers seeking both lifestyle and appreciation potential.',
					'image' => [
						'url' => 'https://picsum.photos/seed/v08/1600/1200',
						'external' => true,
					],
				],
			],
		],
	],
	'parts' => [
		[
			'key' => 'number',
			'label' => 'Number',
			'type' => 'text',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'paragraph',
			'label' => 'Paragraphs',
			'type' => 'text',
		],
		[
			'key' => 'image',
			'label' => 'Image frame',
			'type' => 'surface',
		],
	],
];
