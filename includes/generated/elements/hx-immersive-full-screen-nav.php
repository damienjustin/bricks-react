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
		'hx_overlay' => 'Overlay',
		'hx_links' => 'Links',
		'hx_timing' => 'Timing',
		'hx_media' => 'Images',
		'hx_socials' => 'Socials',
		'rbbContent' => 'Content',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'overlayBg' => [
			'tab' => 'content',
			'group' => 'hx_overlay',
			'label' => 'Overlay bg',
			'description' => 'Fullscreen overlay background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5f00',
			],
		],
		'headerOpenColor' => [
			'tab' => 'content',
			'group' => 'hx_overlay',
			'label' => 'Header open color',
			'description' => 'Hamburger bar color while open.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'linkColor' => [
			'tab' => 'content',
			'group' => 'hx_links',
			'label' => 'Link color',
			'description' => 'Navigation link color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'linkHoverColor' => [
			'tab' => 'content',
			'group' => 'hx_links',
			'label' => 'Link hover color',
			'description' => 'Navigation link hover color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a3a3a3',
			],
		],
		'clipOrigin' => [
			'tab' => 'content',
			'group' => 'hx_overlay',
			'label' => 'Clip origin',
			'description' => 'Edge where the overlay reveals from.',
			'type' => 'select',
			'options' => [
				'bottom' => 'Bottom',
				'top' => 'Top',
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'bottom',
		],
		'openDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Open duration',
			'description' => 'Overlay open duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 3,
			'inline' => true,
			'default' => 1.2,
		],
		'closeDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Close duration',
			'description' => 'Overlay close duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 3,
			'inline' => true,
			'default' => 1.2,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Ease',
			'description' => 'Overlay reveal easing.',
			'type' => 'select',
			'options' => [
				'power4.inOut' => 'Power 4 In Out',
				'power2.out' => 'Power 2 Out',
				'power3.out' => 'Power 3 Out',
				'expo.inOut' => 'Expo In Out',
			],
			'inline' => true,
			'default' => 'power4.inOut',
		],
		'linkStagger' => [
			'tab' => 'content',
			'group' => 'hx_links',
			'label' => 'Link stagger',
			'description' => 'Delay between nav links.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.4,
			'inline' => true,
			'default' => 0.07,
		],
		'imageStagger' => [
			'tab' => 'content',
			'group' => 'hx_media',
			'label' => 'Image stagger',
			'description' => 'Delay between overlay images.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.4,
			'inline' => true,
			'default' => 0.02,
		],
		'socialStagger' => [
			'tab' => 'content',
			'group' => 'hx_socials',
			'label' => 'Social stagger',
			'description' => 'Delay between social links.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.4,
			'inline' => true,
			'default' => 0.06,
		],
		'linkDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Link duration',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'linkOffsetY' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Link offset y',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'imageDuration' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image duration',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'imageStartScale' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image start scale',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'socialDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Social duration',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'socialOffsetY' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Social offset y',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
	],
	'props' => [
		'overlayBg' => [
			'kind' => 'color',
		],
		'headerOpenColor' => [
			'kind' => 'color',
		],
		'linkColor' => [
			'kind' => 'color',
		],
		'linkHoverColor' => [
			'kind' => 'color',
		],
		'clipOrigin' => [
			'kind' => 'select',
		],
		'openDuration' => [
			'kind' => 'number',
		],
		'closeDuration' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'select',
		],
		'linkStagger' => [
			'kind' => 'number',
		],
		'imageStagger' => [
			'kind' => 'number',
		],
		'socialStagger' => [
			'kind' => 'number',
		],
		'linkDuration' => [
			'kind' => 'number',
		],
		'linkOffsetY' => [
			'kind' => 'number',
		],
		'imageDuration' => [
			'kind' => 'number',
		],
		'imageStartScale' => [
			'kind' => 'number',
		],
		'socialDuration' => [
			'kind' => 'number',
		],
		'socialOffsetY' => [
			'kind' => 'number',
		],
	],
];
