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
		'rbbAppearance' => 'Appearance',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'imageSize' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Image size',
			'description' => 'Scale multiplier for the hover preview image.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.5,
			'max' => 2,
			'inline' => true,
			'default' => 1,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Preview image reveal and hide duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 2,
			'inline' => true,
			'default' => 0.6,
		],
		'smoothness' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Smoothness',
			'description' => 'Highlight and row text transition smoothing duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.05,
			'max' => 1.5,
			'inline' => true,
			'default' => 0.35,
		],
		'lerp' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Lerp',
			'description' => 'Pointer-follow smoothing amount; higher values track faster.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.02,
			'max' => 1,
			'inline' => true,
			'default' => 0.18,
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Rows',
			'type' => 'repeater',
			'titleProperty' => 'client',
			'fields' => [
				'client' => [
					'label' => 'Name',
					'type' => 'text',
				],
				'platform' => [
					'label' => 'Second column',
					'type' => 'text',
				],
				'extra' => [
					'label' => 'Third column',
					'type' => 'text',
				],
				'services' => [
					'label' => 'Last column',
					'type' => 'text',
				],
				'img' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
				'link' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'newTab' => [
					'label' => 'Open in a new tab',
					'type' => 'checkbox',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'client' => 'AURORA UI',
					'platform' => 'NEXT.JS',
					'services' => 'Motion Design, GSAP, Page Transitions, UI Systems',
					'img' => [
						'url' => 'https://picsum.photos/seed/v01/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'client' => 'NEON FLOW',
					'platform' => 'REACT',
					'services' => 'Interactive UI, Scroll Animations, Effects Library',
					'img' => [
						'url' => 'https://picsum.photos/seed/v02/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'client' => 'GLASSMORPH',
					'platform' => 'NEXT.JS',
					'services' => 'Glass UI, Components, Motion Architecture',
					'img' => [
						'url' => 'https://picsum.photos/seed/v03/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'client' => 'VOID SYSTEM',
					'platform' => 'CUSTOM WEBGL',
					'services' => 'Shaders, Creative Development, Visual Effects',
					'img' => [
						'url' => 'https://picsum.photos/seed/v04/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb4',
					'client' => 'HYPER SCROLL',
					'platform' => 'FRAMER MOTION',
					'services' => 'Scroll Storytelling, Motion Systems, Interactions',
					'img' => [
						'url' => 'https://picsum.photos/seed/v05/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb5',
					'client' => 'KINETIC LAB',
					'platform' => 'THREE.JS',
					'services' => '3D Interfaces, Motion UI, WebGL Experiences',
					'img' => [
						'url' => 'https://picsum.photos/seed/v06/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb6',
					'client' => 'PIXEL GRID',
					'platform' => 'TAILWIND CSS',
					'services' => 'Design Systems, UI Engineering, Responsive Layouts',
					'img' => [
						'url' => 'https://picsum.photos/seed/v07/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb7',
					'client' => 'MOTION CORE',
					'platform' => 'HEADLESS CMS',
					'services' => 'Reusable Components, Motion Engine, Performance',
					'img' => [
						'url' => 'https://picsum.photos/seed/v08/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb8',
					'client' => 'INTERFACE X',
					'platform' => 'NEXT.JS',
					'services' => 'Immersive UI, Creative Coding, Transitions, Effects',
					'img' => [
						'url' => 'https://picsum.photos/seed/v09/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb9',
					'client' => 'HYPERIUX',
					'platform' => 'UI LIBRARY',
					'services' => 'Animations, Interactive Components, Futuristic Experiences',
					'img' => [
						'url' => 'https://picsum.photos/seed/v10/1600/1200',
						'external' => true,
					],
				],
			],
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'type' => 'text',
			'default' => 'Elevating interaction through motion',
		],
		'subtitle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Subtitle',
			'type' => 'text',
			'default' => 'Hover on the list to see the effect',
		],
		'showHeader' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show title and subtitle',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showSubtitle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show subtitle',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Row text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'activeTextColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Hovered row text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'imageBlend' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image blend mode',
			'description' => 'How the preview image mixes with the rows under it.',
			'type' => 'select',
			'options' => [
				'difference' => 'Difference',
				'normal' => 'Normal',
				'multiply' => 'Multiply',
				'screen' => 'Screen',
				'overlay' => 'Overlay',
				'exclusion' => 'Exclusion',
				'luminosity' => 'Luminosity',
			],
			'inline' => true,
			'default' => 'difference',
		],
	],
	'props' => [
		'imageSize' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'smoothness' => [
			'kind' => 'number',
		],
		'lerp' => [
			'kind' => 'number',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'client' => [
					'type' => 'text',
				],
				'platform' => [
					'type' => 'text',
				],
				'extra' => [
					'type' => 'text',
				],
				'services' => [
					'type' => 'text',
				],
				'img' => [
					'type' => 'image',
				],
				'alt' => [
					'type' => 'text',
				],
				'link' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'client' => 'AURORA UI',
					'platform' => 'NEXT.JS',
					'services' => 'Motion Design, GSAP, Page Transitions, UI Systems',
					'img' => [
						'url' => 'https://picsum.photos/seed/v01/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'client' => 'NEON FLOW',
					'platform' => 'REACT',
					'services' => 'Interactive UI, Scroll Animations, Effects Library',
					'img' => [
						'url' => 'https://picsum.photos/seed/v02/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'client' => 'GLASSMORPH',
					'platform' => 'NEXT.JS',
					'services' => 'Glass UI, Components, Motion Architecture',
					'img' => [
						'url' => 'https://picsum.photos/seed/v03/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'client' => 'VOID SYSTEM',
					'platform' => 'CUSTOM WEBGL',
					'services' => 'Shaders, Creative Development, Visual Effects',
					'img' => [
						'url' => 'https://picsum.photos/seed/v04/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb4',
					'client' => 'HYPER SCROLL',
					'platform' => 'FRAMER MOTION',
					'services' => 'Scroll Storytelling, Motion Systems, Interactions',
					'img' => [
						'url' => 'https://picsum.photos/seed/v05/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb5',
					'client' => 'KINETIC LAB',
					'platform' => 'THREE.JS',
					'services' => '3D Interfaces, Motion UI, WebGL Experiences',
					'img' => [
						'url' => 'https://picsum.photos/seed/v06/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb6',
					'client' => 'PIXEL GRID',
					'platform' => 'TAILWIND CSS',
					'services' => 'Design Systems, UI Engineering, Responsive Layouts',
					'img' => [
						'url' => 'https://picsum.photos/seed/v07/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb7',
					'client' => 'MOTION CORE',
					'platform' => 'HEADLESS CMS',
					'services' => 'Reusable Components, Motion Engine, Performance',
					'img' => [
						'url' => 'https://picsum.photos/seed/v08/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb8',
					'client' => 'INTERFACE X',
					'platform' => 'NEXT.JS',
					'services' => 'Immersive UI, Creative Coding, Transitions, Effects',
					'img' => [
						'url' => 'https://picsum.photos/seed/v09/1600/1200',
						'external' => true,
					],
				],
				[
					'id' => 'rbb9',
					'client' => 'HYPERIUX',
					'platform' => 'UI LIBRARY',
					'services' => 'Animations, Interactive Components, Futuristic Experiences',
					'img' => [
						'url' => 'https://picsum.photos/seed/v10/1600/1200',
						'external' => true,
					],
				],
			],
		],
		'title' => [
			'kind' => 'text',
		],
		'subtitle' => [
			'kind' => 'text',
		],
		'showHeader' => [
			'kind' => 'bool',
		],
		'showSubtitle' => [
			'kind' => 'bool',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'activeTextColor' => [
			'kind' => 'color',
		],
		'imageBlend' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'section',
			'label' => 'Section',
			'type' => 'surface',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'subtitle',
			'label' => 'Subtitle',
			'type' => 'text',
		],
		[
			'key' => 'list',
			'label' => 'List',
			'type' => 'surface',
		],
		[
			'key' => 'mobileList',
			'label' => 'List (tablets and phones)',
			'type' => 'surface',
		],
		[
			'key' => 'highlight',
			'label' => 'Hover highlight',
			'type' => 'surface',
		],
		[
			'key' => 'row',
			'label' => 'Row',
			'type' => 'surface',
			'selector' => '[data-hx-part=row]',
		],
		[
			'key' => 'client',
			'label' => 'Name',
			'type' => 'text',
			'selector' => '[data-hx-part=client]',
		],
		[
			'key' => 'platform',
			'label' => 'Second column',
			'type' => 'text',
			'selector' => '[data-hx-part=platform]',
		],
		[
			'key' => 'extra',
			'label' => 'Third column',
			'type' => 'text',
			'selector' => '[data-hx-part=extra]',
		],
		[
			'key' => 'services',
			'label' => 'Last column',
			'type' => 'text',
			'selector' => '[data-hx-part=services]',
		],
		[
			'key' => 'image',
			'label' => 'Preview image',
			'type' => 'box',
		],
	],
];
