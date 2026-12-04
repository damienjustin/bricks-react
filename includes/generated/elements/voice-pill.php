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
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'The waveform, the clock and the stop mark.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'iconColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Icon color',
			'description' => 'The mic at rest, and the hover wash.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a1a1aa',
			],
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'description' => 'The capsule surface.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Footprint in px. The icon, the stop mark and the clock scale with it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'A circle that opens into a capsule, or a rounded square.',
			'type' => 'select',
			'options' => [
				'pill' => 'Pill',
				'rounded' => 'Rounded',
			],
			'inline' => true,
			'default' => 'pill',
		],
		'reach' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reach',
			'description' => 'The room the capsule leaves before the waveform, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'showTime' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Show time',
			'description' => 'An elapsed clock in the capsule, which grows to the left to hold it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'waveform' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Waveform',
			'description' => 'A history of the level scrolling through the capsule, past the clock.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'slideToCancel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Slide to cancel',
			'description' => 'While held, sliding left drags the capsule contents along and reveals Cancel. Crossing the distance scatters the bars and stops without a result.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'cancelDistance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Cancel distance',
			'description' => 'How far left a held pointer slides before it cancels, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 64,
		],
		'attack' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Attack',
			'description' => 'How fast the level rises to a louder signal, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'release' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Release',
			'description' => 'How long the level hangs after the sound drops, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 240,
		],
		'sensitivity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sensitivity',
			'description' => 'Gain on the signal before the envelope.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'floor' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Floor',
			'description' => 'Waveform bar height when silent, as a fraction of its box.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'openDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Open duration',
			'description' => 'The capsule open and close, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'pressScale' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Press scale',
			'description' => 'Scale of the button while a pointer is down.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.95,
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mode',
			'description' => 'Auto: a tap latches, a hold stops on release. Hold: release always stops. Toggle: release never stops.',
			'type' => 'select',
			'options' => [
				'auto' => 'Auto',
				'hold' => 'Hold',
				'toggle' => 'Toggle',
			],
			'inline' => true,
			'default' => 'auto',
		],
		'holdAfter' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hold after',
			'description' => 'In auto, the press length after which a release stops instead of latching, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 300,
		],
		'reactive' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reactive',
			'description' => 'What drives the level. Mic asks for microphone permission on the first press and stops if it is refused.',
			'type' => 'select',
			'options' => [
				'simulated' => 'Simulated',
				'mic' => 'Mic',
			],
			'inline' => true,
			'default' => 'simulated',
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dimmed and inert. A listening pill stops.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accessible name',
			'description' => 'Accessible name. The state is carried by aria-pressed.',
			'type' => 'text',
			'default' => 'Dictate',
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'description' => 'Replaces the microphone.',
			'type' => 'icon',
		],
		'cancelLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Cancel hint',
			'description' => 'Shown while recording, when sliding cancels.',
			'type' => 'text',
			'default' => 'Cancel',
		],
	],
	'props' => [
		'accentColor' => [
			'kind' => 'color',
		],
		'iconColor' => [
			'kind' => 'color',
		],
		'background' => [
			'kind' => 'color',
		],
		'size' => [
			'kind' => 'number',
		],
		'shape' => [
			'kind' => 'select',
		],
		'reach' => [
			'kind' => 'number',
		],
		'showTime' => [
			'kind' => 'bool',
		],
		'waveform' => [
			'kind' => 'bool',
		],
		'slideToCancel' => [
			'kind' => 'bool',
		],
		'cancelDistance' => [
			'kind' => 'number',
		],
		'attack' => [
			'kind' => 'number',
		],
		'release' => [
			'kind' => 'number',
		],
		'sensitivity' => [
			'kind' => 'number',
		],
		'floor' => [
			'kind' => 'number',
		],
		'openDuration' => [
			'kind' => 'number',
		],
		'pressScale' => [
			'kind' => 'number',
		],
		'mode' => [
			'kind' => 'select',
		],
		'holdAfter' => [
			'kind' => 'number',
		],
		'reactive' => [
			'kind' => 'select',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'icon' => [
			'kind' => 'icon',
		],
		'cancelLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'pill',
			'label' => 'Pill',
			'type' => 'surface',
			'selector' => '.voice-pill__capsule',
		],
		[
			'key' => 'icon',
			'label' => 'Icon',
			'type' => 'text',
			'selector' => '.voice-pill__mic',
		],
		[
			'key' => 'time',
			'label' => 'Time',
			'type' => 'text',
			'selector' => '.voice-pill__time',
		],
		[
			'key' => 'cancel',
			'label' => 'Cancel hint',
			'type' => 'text',
			'selector' => '.voice-pill__cancel',
		],
	],
];
