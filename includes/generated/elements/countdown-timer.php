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
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Starting time in seconds.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 33,
		],
		'autoStart' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Auto start',
			'description' => 'Begin counting down immediately on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Restart automatically when the timer reaches zero.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showControls' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show controls',
			'description' => 'Render the play/pause and reset controls.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Small uppercase caption shown above the numerals with a connector line.',
			'type' => 'text',
			'default' => 'Countdown with Number Flow',
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Accent color used for the primary play/pause control.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff3828',
			],
		],
	],
	'props' => [
		'duration' => [
			'kind' => 'number',
		],
		'autoStart' => [
			'kind' => 'bool',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'showControls' => [
			'kind' => 'bool',
		],
		'label' => [
			'kind' => 'text',
		],
		'accentColor' => [
			'kind' => 'color',
		],
	],
	'palette' => [
		'foreground',
	],
	'parts' => [
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
		],
		[
			'key' => 'digits',
			'label' => 'Digits',
			'type' => 'text',
		],
		[
			'key' => 'playButton',
			'label' => 'Play button',
			'type' => 'button',
		],
		[
			'key' => 'resetButton',
			'label' => 'Reset button',
			'type' => 'button',
		],
	],
];
