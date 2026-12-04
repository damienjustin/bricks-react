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
		'rbbAnimation' => 'Animation',
	],
	'controls' => [
		'defaultState' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default state',
			'description' => 'State to start in when uncontrolled.',
			'type' => 'select',
			'options' => [
				'idle' => 'Idle',
				'ring' => 'Ring',
				'silent' => 'Silent',
				'timer' => 'Timer',
			],
			'inline' => true,
			'default' => 'silent',
		],
		'timerSeconds' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Timer seconds',
			'description' => 'Total seconds the timer state counts down from.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 30,
		],
	],
	'props' => [
		'defaultState' => [
			'kind' => 'select',
		],
		'timerSeconds' => [
			'kind' => 'number',
		],
	],
	'palette' => [
		'foreground',
	],
	'parts' => [
		[
			'key' => 'island',
			'label' => 'Island',
			'type' => 'surface',
		],
		[
			'key' => 'silentLabel',
			'label' => 'Silent label',
			'type' => 'text',
		],
		[
			'key' => 'ringLabel',
			'label' => 'Ring label',
			'type' => 'text',
		],
		[
			'key' => 'timerLabel',
			'label' => 'Timer label',
			'type' => 'text',
		],
		[
			'key' => 'timer',
			'label' => 'Timer',
			'type' => 'text',
		],
	],
];
