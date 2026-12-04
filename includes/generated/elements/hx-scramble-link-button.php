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
		'hx_motion' => 'Motion',
		'rbbContent' => 'Content',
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
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Text color',
			'description' => 'Default text color.',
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
			'description' => 'Text color while hovered or pressed.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff6b00',
			],
		],
		'showLine' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Show line',
			'description' => 'Shows the animated underline.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showArrow' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Show arrow',
			'description' => 'Shows the optional arrow icon.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'scrambleDuration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Scramble duration',
			'description' => 'Total scramble duration in milliseconds.',
			'type' => 'number',
			'step' => 50,
			'min' => 200,
			'max' => 2400,
			'inline' => true,
			'default' => 1000,
		],
		'stepMs' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Step ms',
			'description' => 'Delay between scramble frames.',
			'type' => 'number',
			'step' => 1,
			'min' => 16,
			'max' => 140,
			'inline' => true,
			'default' => 50,
		],
		'revealStagger' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Reveal stagger',
			'description' => 'Controls how characters resolve across the word.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0.5,
			'max' => 3,
			'inline' => true,
			'default' => 1.4,
		],
		'href' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Link',
			'description' => 'Link destination URL for the anchor.',
			'type' => 'link',
		],
		'glyphs' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scramble characters',
			'type' => 'text',
			'default' => 'abcdefghijklmnopqrstuvwxyz0123456789',
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'description' => 'Shown when Show arrow is on; replaces the arrow.',
			'type' => 'icon',
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'hoverColor' => [
			'kind' => 'color',
		],
		'showLine' => [
			'kind' => 'bool',
		],
		'showArrow' => [
			'kind' => 'bool',
		],
		'scrambleDuration' => [
			'kind' => 'number',
		],
		'stepMs' => [
			'kind' => 'number',
		],
		'revealStagger' => [
			'kind' => 'number',
		],
		'href' => [
			'kind' => 'link',
		],
		'glyphs' => [
			'kind' => 'text',
		],
		'icon' => [
			'kind' => 'icon',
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
