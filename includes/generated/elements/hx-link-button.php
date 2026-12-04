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
		'hx_content' => 'Content',
		'hx_appearance' => 'Appearance',
		'hx_underline' => 'Underline',
		'hx_icon' => 'Icon',
		'hx_motion' => 'Motion',
		'rbbContent' => 'Content',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'text' => [
			'tab' => 'content',
			'group' => 'hx_content',
			'label' => 'Text',
			'description' => 'Button label text.',
			'type' => 'text',
			'default' => 'Hover me',
		],
		'mobileText' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Text on mobile',
			'description' => 'Label used on compact viewports.',
			'type' => 'text',
			'default' => 'Click me',
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Text color',
			'description' => 'Resting label and underline color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'hoverColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Hover color',
			'description' => 'Hover label and underline color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff6b00',
			],
		],
		'clickedColor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Clicked color',
			'description' => 'Compact viewport color after tapping.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff6b00',
			],
		],
		'underlineHeight' => [
			'tab' => 'content',
			'group' => 'hx_underline',
			'label' => 'Underline height',
			'description' => 'Underline thickness in pixels.',
			'type' => 'number',
			'step' => 0.5,
			'min' => 0.5,
			'max' => 6,
			'inline' => true,
			'default' => 1.5,
		],
		'showIcon' => [
			'tab' => 'content',
			'group' => 'hx_icon',
			'label' => 'Show icon',
			'description' => 'Shows or hides the arrow icon.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'transitionDuration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Transition duration',
			'description' => 'Animation duration in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 1.5,
			'inline' => true,
			'default' => 0.5,
		],
		'href' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Link',
			'description' => 'Link destination URL, also read in the screen-reader label.',
			'type' => 'link',
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'description' => 'Replaces the arrow.',
			'type' => 'icon',
		],
		'srText' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Screen reader text',
			'description' => 'Read by screen readers after the text. Empty: "About" and the link.',
			'placeholder' => 'About #',
			'type' => 'text',
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'mobileText' => [
			'kind' => 'text',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'hoverColor' => [
			'kind' => 'color',
		],
		'clickedColor' => [
			'kind' => 'color',
		],
		'underlineHeight' => [
			'kind' => 'number',
		],
		'showIcon' => [
			'kind' => 'bool',
		],
		'transitionDuration' => [
			'kind' => 'number',
		],
		'href' => [
			'kind' => 'link',
		],
		'icon' => [
			'kind' => 'icon',
		],
		'srText' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'link',
			'label' => 'Link',
			'type' => 'box',
		],
		[
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
		],
	],
];
