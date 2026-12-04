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
		'hx_motion' => 'Motion',
		'hx_dropdown' => 'Dropdown',
	],
	'controls' => [
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Background color',
			'description' => 'Page background behind the navbar.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#d8b4fe',
			],
		],
		'ctaBackground' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Cta background',
			'description' => 'CTA button background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'ctaHoverBackground' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Cta hover background',
			'description' => 'CTA button hover background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'activeColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Active color',
			'description' => 'Active and focused nav link color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'inactiveColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Inactive color',
			'description' => 'Dimmed nav link color while another item is active.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'rgb' => 'rgba(255,255,255,0.5)',
			],
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Nav, dropdown, and mobile accordion animation duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 1.5,
			'inline' => true,
			'default' => 0.35,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Ease',
			'description' => 'GSAP easing used for nav and dropdown transitions.',
			'type' => 'select',
			'options' => [
				'power2.out' => 'Power 2 Out',
				'power3.out' => 'Power 3 Out',
				'power4.out' => 'Power 4 Out',
				'expo.out' => 'Expo Out',
			],
			'inline' => true,
			'default' => 'power2.out',
		],
		'staggerItems' => [
			'tab' => 'content',
			'group' => 'hx_dropdown',
			'label' => 'Stagger items',
			'description' => 'Reveals dropdown items one by one.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'backgroundColor' => [
			'kind' => 'color',
		],
		'ctaBackground' => [
			'kind' => 'color',
		],
		'ctaHoverBackground' => [
			'kind' => 'color',
		],
		'activeColor' => [
			'kind' => 'color',
		],
		'inactiveColor' => [
			'kind' => 'color',
		],
		'duration' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'select',
		],
		'staggerItems' => [
			'kind' => 'bool',
		],
	],
];
