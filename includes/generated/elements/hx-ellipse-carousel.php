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
		'hx_appearance' => 'Appearance',
		'hx_layout' => 'Layout',
		'hx_behavior' => 'Behavior',
		'rbbContent' => 'Content',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Background color',
			'description' => 'Background fill behind the carousel stage.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#eeeeee',
			],
		],
		'centerLabel' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Center label',
			'description' => 'Text shown at the center of the ellipse when enabled.',
			'type' => 'text',
			'default' => 'Ellipse Carousel',
		],
		'showCenterLabel' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Show center label',
			'description' => 'Shows or hides the center label.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'cardWidth' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card width',
			'description' => 'Card width at the largest active position, in pixels.',
			'type' => 'number',
			'step' => 1,
			'min' => 80,
			'max' => 260,
			'inline' => true,
			'default' => 130,
		],
		'cardHeight' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card height',
			'description' => 'Card height at the largest active position, in pixels.',
			'type' => 'number',
			'step' => 1,
			'min' => 110,
			'max' => 340,
			'inline' => true,
			'default' => 180,
		],
		'minScale' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Min scale',
			'description' => 'Minimum scale applied to the farthest cards on the ellipse.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.05,
			'max' => 0.8,
			'inline' => true,
			'default' => 0.2,
		],
		'radiusXRatio' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Radius x ratio',
			'description' => 'Horizontal ellipse radius as a fraction of the stage width.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.1,
			'max' => 0.5,
			'inline' => true,
			'default' => 0.25,
		],
		'radiusYRatio' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Radius y ratio',
			'description' => 'Vertical ellipse radius as a fraction of the stage height.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.1,
			'max' => 0.5,
			'inline' => true,
			'default' => 0.36,
		],
		'autoPlay' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Auto play',
			'description' => 'Automatically advances the carousel by one card at a time.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'holdDuration' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Hold duration',
			'description' => 'Seconds to hold on the active card before advancing.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'stepDuration' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Step duration',
			'description' => 'Seconds for the snap transition between cards.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 2,
			'inline' => true,
			'default' => 0.7,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Pause on hover',
			'description' => 'Pauses autoplay while hovering a card.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Draggable',
			'description' => 'Allows users to drag the ellipse by hand.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'dragSensitivity' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Drag sensitivity',
			'description' => 'Multiplier on the carousel\'s angular drag response.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Cards',
			'description' => 'A card shows its image, or else its title and subtitle on its color.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'src' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'subtitle' => [
					'label' => 'Subtitle',
					'type' => 'text',
				],
				'bgColor' => [
					'label' => 'Card color',
					'type' => 'color',
				],
				'textColor' => [
					'label' => 'Text color',
					'type' => 'color',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'bgColor' => [
						'hex' => '#f5f5f2',
					],
					'textColor' => [
						'hex' => '#111111',
					],
					'title' => '↑',
				],
				[
					'id' => 'rbb1',
					'src' => [
						'url' => 'https://images.unsplash.com/photo-1500534623283-312aade485b7?w=600&h=900&fit=crop',
						'external' => true,
					],
					'alt' => 'Coastal landscape painting',
				],
				[
					'id' => 'rbb2',
					'src' => [
						'url' => 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=600&h=900&fit=crop',
						'external' => true,
					],
					'alt' => 'Studio portrait',
				],
				[
					'id' => 'rbb3',
					'bgColor' => [
						'hex' => '#ffffff',
					],
					'textColor' => [
						'hex' => '#111111',
					],
					'title' => 'M',
				],
				[
					'id' => 'rbb4',
					'bgColor' => [
						'hex' => '#0a0a0a',
					],
					'textColor' => [
						'hex' => '#ffffff',
					],
					'title' => '⌒',
					'subtitle' => 'Nike',
				],
				[
					'id' => 'rbb5',
					'bgColor' => [
						'hex' => '#f2c94c',
					],
					'textColor' => [
						'hex' => '#111111',
					],
					'title' => 'Parks',
				],
				[
					'id' => 'rbb6',
					'src' => [
						'url' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=600&h=900&fit=crop',
						'external' => true,
					],
					'alt' => 'Mountain range',
				],
				[
					'id' => 'rbb7',
					'bgColor' => [
						'hex' => '#111111',
					],
					'textColor' => [
						'hex' => '#ffffff',
					],
					'title' => 'Ext',
				],
				[
					'id' => 'rbb8',
					'src' => [
						'url' => 'https://images.unsplash.com/photo-1470252649378-9c29740c9fa8?w=600&h=900&fit=crop',
						'external' => true,
					],
					'alt' => 'Night sky',
				],
				[
					'id' => 'rbb9',
					'bgColor' => [
						'hex' => '#dd4b39',
					],
					'textColor' => [
						'hex' => '#ffffff',
					],
					'title' => 'ÖH',
				],
				[
					'id' => 'rbb10',
					'src' => [
						'url' => 'https://images.unsplash.com/photo-1506863530036-1efeddceb993?w=600&h=900&fit=crop',
						'external' => true,
					],
					'alt' => 'Profile portrait',
				],
				[
					'id' => 'rbb11',
					'bgColor' => [
						'hex' => '#2b3a67',
					],
					'textColor' => [
						'hex' => '#ffffff',
					],
					'title' => 'SSSIII',
				],
			],
		],
		'cardAspect' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Card aspect',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'stepEase' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Step ease',
			'type' => 'text',
		],
	],
	'props' => [
		'backgroundColor' => [
			'kind' => 'color',
		],
		'centerLabel' => [
			'kind' => 'text',
		],
		'showCenterLabel' => [
			'kind' => 'bool',
		],
		'cardWidth' => [
			'kind' => 'number',
		],
		'cardHeight' => [
			'kind' => 'number',
		],
		'minScale' => [
			'kind' => 'number',
		],
		'radiusXRatio' => [
			'kind' => 'number',
		],
		'radiusYRatio' => [
			'kind' => 'number',
		],
		'autoPlay' => [
			'kind' => 'bool',
		],
		'holdDuration' => [
			'kind' => 'number',
		],
		'stepDuration' => [
			'kind' => 'number',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'dragSensitivity' => [
			'kind' => 'number',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'src' => [
					'type' => 'image',
				],
				'alt' => [
					'type' => 'text',
				],
				'title' => [
					'type' => 'text',
				],
				'subtitle' => [
					'type' => 'text',
				],
				'bgColor' => [
					'type' => 'color',
				],
				'textColor' => [
					'type' => 'color',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'bgColor' => [
						'hex' => '#f5f5f2',
					],
					'textColor' => [
						'hex' => '#111111',
					],
					'title' => '↑',
				],
				[
					'id' => 'rbb1',
					'src' => [
						'url' => 'https://images.unsplash.com/photo-1500534623283-312aade485b7?w=600&h=900&fit=crop',
						'external' => true,
					],
					'alt' => 'Coastal landscape painting',
				],
				[
					'id' => 'rbb2',
					'src' => [
						'url' => 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=600&h=900&fit=crop',
						'external' => true,
					],
					'alt' => 'Studio portrait',
				],
				[
					'id' => 'rbb3',
					'bgColor' => [
						'hex' => '#ffffff',
					],
					'textColor' => [
						'hex' => '#111111',
					],
					'title' => 'M',
				],
				[
					'id' => 'rbb4',
					'bgColor' => [
						'hex' => '#0a0a0a',
					],
					'textColor' => [
						'hex' => '#ffffff',
					],
					'title' => '⌒',
					'subtitle' => 'Nike',
				],
				[
					'id' => 'rbb5',
					'bgColor' => [
						'hex' => '#f2c94c',
					],
					'textColor' => [
						'hex' => '#111111',
					],
					'title' => 'Parks',
				],
				[
					'id' => 'rbb6',
					'src' => [
						'url' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=600&h=900&fit=crop',
						'external' => true,
					],
					'alt' => 'Mountain range',
				],
				[
					'id' => 'rbb7',
					'bgColor' => [
						'hex' => '#111111',
					],
					'textColor' => [
						'hex' => '#ffffff',
					],
					'title' => 'Ext',
				],
				[
					'id' => 'rbb8',
					'src' => [
						'url' => 'https://images.unsplash.com/photo-1470252649378-9c29740c9fa8?w=600&h=900&fit=crop',
						'external' => true,
					],
					'alt' => 'Night sky',
				],
				[
					'id' => 'rbb9',
					'bgColor' => [
						'hex' => '#dd4b39',
					],
					'textColor' => [
						'hex' => '#ffffff',
					],
					'title' => 'ÖH',
				],
				[
					'id' => 'rbb10',
					'src' => [
						'url' => 'https://images.unsplash.com/photo-1506863530036-1efeddceb993?w=600&h=900&fit=crop',
						'external' => true,
					],
					'alt' => 'Profile portrait',
				],
				[
					'id' => 'rbb11',
					'bgColor' => [
						'hex' => '#2b3a67',
					],
					'textColor' => [
						'hex' => '#ffffff',
					],
					'title' => 'SSSIII',
				],
			],
		],
		'cardAspect' => [
			'kind' => 'number',
		],
		'stepEase' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'centerLabel',
			'label' => 'Center label',
			'type' => 'text',
		],
		[
			'key' => 'card',
			'label' => 'Card',
			'type' => 'surface',
		],
		[
			'key' => 'cardTitle',
			'label' => 'Card title',
			'type' => 'text',
		],
		[
			'key' => 'cardSubtitle',
			'label' => 'Card subtitle',
			'type' => 'text',
		],
	],
];
