<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [
		[
			'name' => 'block',
			'label' => 'Content',
			'children' => [
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'Star Border',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'as' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'HTML tag',
			'description' => 'Element or component to render, for example a, div or a router Link.',
			'type' => 'select',
			'options' => [
				'div' => 'Div',
				'button' => 'Button',
				'a' => 'A',
				'span' => 'Span',
				'section' => 'Section',
			],
			'inline' => true,
			'default' => 'div',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the star and its glow. Defaults to white on dark and ink on light.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'trailColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Trail color',
			'description' => 'Color the trail fades into behind the star. Defaults to color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Seconds for one lap around the border. The star keeps the same pace on any shape.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way the star travels.',
			'type' => 'select',
			'options' => [
				'clockwise' => 'Clockwise',
				'counterclockwise' => 'Counterclockwise',
			],
			'inline' => true,
			'default' => 'clockwise',
		],
		'stars' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stars',
			'description' => 'Stars spaced evenly around the border, up to 6.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1,
		],
		'trailLength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Trail length',
			'description' => 'Length of the trail as a share of the border. Trails stretch when the star speeds up.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Border width in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in pixels. Values past half the height give a pill.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Bloom around the star and its trail, from 0 to 1. Light spills onto the surface and the page.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'sparkle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sparkle',
			'description' => 'Puts a small twinkling glint at the front of each trail and lets it shed fine stardust.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'hover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover',
			'description' => 'What happens on hover and keyboard focus. Lap sends the star once around the border, brighten makes the light shine stronger, and reveal keeps it hidden until then.',
			'type' => 'select',
			'options' => [
				'lap' => 'Lap',
				'brighten' => 'Brighten',
				'reveal' => 'Reveal',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'lap',
		],
		'clickPulse' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click pulse',
			'description' => 'Sends light racing around the border from the point you press.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Picks the default surface, text, border and star colors.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Surface color. Follows the theme when not set.',
			'type' => 'color',
			'inline' => true,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Text color. Follows the theme when not set.',
			'type' => 'color',
			'inline' => true,
		],
		'borderColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border color',
			'description' => 'Color of the resting border the star travels on. Follows the theme when not set.',
			'type' => 'color',
			'inline' => true,
		],
		'href' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Link',
			'description' => 'Used when HTML tag is "a": the whole button becomes this link.',
			'type' => 'link',
		],
	],
	'props' => [
		'as' => [
			'kind' => 'select',
		],
		'color' => [
			'kind' => 'color',
		],
		'trailColor' => [
			'kind' => 'color',
		],
		'duration' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'stars' => [
			'kind' => 'number',
		],
		'trailLength' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'sparkle' => [
			'kind' => 'bool',
		],
		'hover' => [
			'kind' => 'select',
		],
		'clickPulse' => [
			'kind' => 'bool',
		],
		'theme' => [
			'kind' => 'select',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'borderColor' => [
			'kind' => 'color',
		],
		'href' => [
			'kind' => 'link',
		],
	],
];
