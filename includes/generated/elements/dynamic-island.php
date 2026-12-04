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
		'showControls' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'State buttons',
			'description' => 'A row of buttons under the island that switch it between its states.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'controlStates' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Buttons',
			'type' => 'select',
			'options' => [
				'idle' => 'Idle',
				'ring' => 'Ring',
				'silent' => 'Silent',
				'timer' => 'Timer',
			],
			'inline' => false,
			'multiple' => true,
			'default' => [
				'idle',
				'ring',
				'silent',
				'timer',
			],
		],
		'idleLabel' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle button label',
			'type' => 'text',
			'default' => 'Idle',
		],
		'ringLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ring label',
			'type' => 'text',
			'default' => 'Ring',
		],
		'silentLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Silent label',
			'type' => 'text',
			'default' => 'Silent',
		],
		'timerLabel' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Timer label',
			'type' => 'text',
			'default' => 'Timer',
		],
		'ringColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ring color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#30d158',
			],
		],
		'silentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Silent color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#fd4f30',
			],
		],
		'timerColor' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Timer color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#e9a23c',
			],
		],
		'pauseLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pause button label',
			'description' => 'Read by screen readers.',
			'type' => 'text',
			'default' => 'Pause timer',
		],
		'resumeLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Resume button label',
			'description' => 'Read by screen readers.',
			'type' => 'text',
			'default' => 'Resume timer',
		],
		'cancelLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Cancel button label',
			'description' => 'Read by screen readers.',
			'type' => 'text',
			'default' => 'Cancel timer',
		],
	],
	'props' => [
		'defaultState' => [
			'kind' => 'select',
		],
		'timerSeconds' => [
			'kind' => 'number',
		],
		'showControls' => [
			'kind' => 'bool',
		],
		'controlStates' => [
			'kind' => 'select',
			'multiple' => true,
		],
		'idleLabel' => [
			'kind' => 'text',
		],
		'ringLabel' => [
			'kind' => 'text',
		],
		'silentLabel' => [
			'kind' => 'text',
		],
		'timerLabel' => [
			'kind' => 'text',
		],
		'ringColor' => [
			'kind' => 'color',
		],
		'silentColor' => [
			'kind' => 'color',
		],
		'timerColor' => [
			'kind' => 'color',
		],
		'pauseLabel' => [
			'kind' => 'text',
		],
		'resumeLabel' => [
			'kind' => 'text',
		],
		'cancelLabel' => [
			'kind' => 'text',
		],
	],
	'palette' => [
		'foreground',
		'muted-foreground',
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
		[
			'key' => 'thumb',
			'label' => 'Switch thumb',
			'type' => 'surface',
		],
		[
			'key' => 'pauseButton',
			'label' => 'Pause button',
			'type' => 'button',
		],
		[
			'key' => 'cancelButton',
			'label' => 'Cancel button',
			'type' => 'button',
		],
		[
			'key' => 'controls',
			'label' => 'State buttons bar',
			'type' => 'surface',
		],
		[
			'key' => 'controlButton',
			'label' => 'State button',
			'type' => 'text',
		],
	],
];
