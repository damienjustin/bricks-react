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
		'hx_colors' => 'Colors',
		'hx_type' => 'Type',
		'hx_motion' => 'Motion',
		'rbbContent' => 'Content',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Text color',
			'description' => 'Base text color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#d8d8d8',
			],
		],
		'glowColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Glow color',
			'description' => 'Glow and scan color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Background color',
			'description' => 'Background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#0b0d0e',
			],
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Font size',
			'description' => 'Body text size in vw units.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 1.2,
			'max' => 5,
			'inline' => true,
			'default' => 2.2,
		],
		'letterSpacing' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Letter spacing',
			'description' => 'Letter spacing in em units.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.28,
			'inline' => true,
			'default' => 0.08,
		],
		'lineHeight' => [
			'tab' => 'content',
			'group' => 'hx_type',
			'label' => 'Line height',
			'description' => 'Body line height.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 1,
			'max' => 2.2,
			'inline' => true,
			'default' => 1.55,
		],
		'glowIntensity' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Glow intensity',
			'description' => 'Glow strength.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 1.5,
			'inline' => true,
			'default' => 0.7,
		],
		'characterStagger' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Character stagger',
			'description' => 'Delay between each character starting its reveal.',
			'type' => 'number',
			'step' => 0.005,
			'min' => 0.01,
			'max' => 0.12,
			'inline' => true,
			'default' => 0.045,
		],
		'revealDuration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Reveal duration',
			'description' => 'How long each character takes to fade in and settle.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.15,
			'max' => 1.2,
			'inline' => true,
			'default' => 0.5,
		],
		'lineGap' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Line gap',
			'description' => 'Extra pause after a line\'s last word before the next line starts.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0.15,
		],
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'Body text revealed line by line; \\n separates lines.',
			'type' => 'textarea',
			'default' => 'Connection established with Hyperiux Vault,
Decrypting premium component signatures,
Motion presets verified and ready to ship,
Welcome in. Build something that glows.',
		],
		'eyebrow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Eyebrow',
			'type' => 'text',
			'default' => 'VAULT TRANSMISSION',
		],
	],
	'props' => [
		'textColor' => [
			'kind' => 'color',
		],
		'glowColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'letterSpacing' => [
			'kind' => 'number',
		],
		'lineHeight' => [
			'kind' => 'number',
		],
		'glowIntensity' => [
			'kind' => 'number',
		],
		'characterStagger' => [
			'kind' => 'number',
		],
		'revealDuration' => [
			'kind' => 'number',
		],
		'lineGap' => [
			'kind' => 'number',
		],
		'text' => [
			'kind' => 'textarea',
		],
		'eyebrow' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'eyebrow',
			'label' => 'Eyebrow',
			'type' => 'text',
		],
		[
			'key' => 'divider',
			'label' => 'Divider',
			'type' => 'surface',
		],
		[
			'key' => 'copy',
			'label' => 'Text',
			'type' => 'text',
		],
	],
];
