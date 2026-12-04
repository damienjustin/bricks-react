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
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'digitCount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Digit count',
			'description' => 'Number of digits rendered in the tunnel.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Forward motion speed.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'Visual tunnel depth.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 900,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Digits color',
			'description' => 'Digit color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tunnel background',
			'description' => 'Tunnel background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'heading' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Revealed heading',
			'description' => 'Shown on the page the tunnel opens onto.',
			'type' => 'text',
			'default' => 'HYPERIUX VAULT',
		],
		'headingColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Revealed heading color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'pageColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Revealed page color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'replayLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Replay button',
			'type' => 'text',
			'default' => '↻ Replay',
		],
		'hideReplay' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hide the replay button',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'digitCount' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'heading' => [
			'kind' => 'text',
		],
		'headingColor' => [
			'kind' => 'color',
		],
		'pageColor' => [
			'kind' => 'color',
		],
		'replayLabel' => [
			'kind' => 'text',
		],
		'hideReplay' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'heading',
			'label' => 'Revealed heading',
			'type' => 'text',
		],
		[
			'key' => 'replay',
			'label' => 'Replay button',
			'type' => 'box',
		],
	],
];
