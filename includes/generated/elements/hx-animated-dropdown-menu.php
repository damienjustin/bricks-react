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
		'hx_theme' => 'Theme',
		'hx_panel' => 'Panel',
		'hx_timing' => 'Timing',
		'hx_options' => 'Options',
		'hx_trigger' => 'Trigger',
		'hx_behaviour' => 'Behaviour',
	],
	'controls' => [
		'theme' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Theme',
			'description' => 'Colour palette, menu included. The highlighted item and the selection pill take its primary colour.',
			'type' => 'select',
			'options' => [
				'default' => 'Default',
				'caffeine' => 'Caffeine',
				'claude' => 'Claude',
				'ghibli' => 'Ghibli',
				'spotify' => 'Spotify',
				'valorant' => 'Valorant',
				'vscode' => 'Vscode',
			],
			'inline' => true,
			'default' => 'ghibli',
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Mode',
			'description' => 'Light or dark version of the palette. Starts dark.',
			'type' => 'select',
			'options' => [
				'light' => 'Light',
				'dark' => 'Dark',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'animation' => [
			'tab' => 'content',
			'group' => 'hx_panel',
			'label' => 'Animation',
			'description' => 'How the menu opens: collapse, slide, scale, reveal or morph.',
			'type' => 'select',
			'options' => [
				'collapse' => 'Collapse',
				'slide' => 'Slide',
				'scale' => 'Scale',
				'reveal' => 'Reveal',
				'morph' => 'Morph',
			],
			'inline' => true,
			'default' => 'slide',
		],
		'exitFast' => [
			'tab' => 'content',
			'group' => 'hx_panel',
			'label' => 'Exit fast',
			'description' => 'The menu closes faster than it opens.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Duration',
			'description' => 'How long the open animation takes, in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 1,
			'inline' => true,
			'default' => 0.35,
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Delay',
			'description' => 'Wait before the menu starts opening, in seconds.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.5,
			'inline' => true,
			'default' => 0.1,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Stagger',
			'description' => 'Delay between each item appearing, in seconds.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.2,
			'inline' => true,
			'default' => 0.05,
		],
		'itemHighlight' => [
			'tab' => 'content',
			'group' => 'hx_options',
			'label' => 'Item highlight',
			'description' => 'How the highlight moves between items: slides, fills from the top, or none.',
			'type' => 'select',
			'options' => [
				'slide' => 'Slide',
				'fill' => 'Fill from top',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'slide',
		],
		'selectionIndicator' => [
			'tab' => 'content',
			'group' => 'hx_options',
			'label' => 'Selection indicator',
			'description' => 'Mark shown on the chosen item: check, dot or bar.',
			'type' => 'select',
			'options' => [
				'check' => 'Check',
				'dot' => 'Dot',
				'bar' => 'Bar',
			],
			'inline' => true,
			'default' => 'dot',
		],
		'showDescriptions' => [
			'tab' => 'content',
			'group' => 'hx_options',
			'label' => 'Descriptions',
			'description' => 'Shows a short description under each item.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'bold' => [
			'tab' => 'content',
			'group' => 'hx_options',
			'label' => 'Bold',
			'description' => 'Makes the item labels bold.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'rollingText' => [
			'tab' => 'content',
			'group' => 'hx_options',
			'label' => 'Rolling text',
			'description' => 'Item labels roll to a second copy on hover.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'hx_trigger',
			'label' => 'Icon',
			'description' => 'Icon on the trigger: plus that turns to minus, or a chevron.',
			'type' => 'select',
			'options' => [
				'plus' => 'Plus / minus',
				'chevron' => 'Chevron',
			],
			'inline' => true,
			'default' => 'plus',
		],
		'rollingValue' => [
			'tab' => 'content',
			'group' => 'hx_trigger',
			'label' => 'Rolling value',
			'description' => 'The chosen value in the trigger rolls to the new one when it changes.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'pressFeedback' => [
			'tab' => 'content',
			'group' => 'hx_trigger',
			'label' => 'Press feedback',
			'description' => 'Items squeeze slightly when pressed.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'openOnHover' => [
			'tab' => 'content',
			'group' => 'hx_trigger',
			'label' => 'Open on hover',
			'description' => 'Opens the menu when you hover the trigger, not only on click.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'closeDelayOnSelect' => [
			'tab' => 'content',
			'group' => 'hx_behaviour',
			'label' => 'Close delay on select',
			'description' => 'Waits a moment after a pick so you see the selection before the menu closes.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'typeahead' => [
			'tab' => 'content',
			'group' => 'hx_behaviour',
			'label' => 'Type to jump',
			'description' => 'With the menu open, typing a letter moves the highlight to the first item starting with it (P jumps to Paused). Off: letter keys do nothing.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'theme' => [
			'kind' => 'select',
		],
		'mode' => [
			'kind' => 'select',
		],
		'animation' => [
			'kind' => 'select',
		],
		'exitFast' => [
			'kind' => 'bool',
		],
		'duration' => [
			'kind' => 'number',
		],
		'delay' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'itemHighlight' => [
			'kind' => 'select',
		],
		'selectionIndicator' => [
			'kind' => 'select',
		],
		'showDescriptions' => [
			'kind' => 'bool',
		],
		'bold' => [
			'kind' => 'bool',
		],
		'rollingText' => [
			'kind' => 'bool',
		],
		'icon' => [
			'kind' => 'select',
		],
		'rollingValue' => [
			'kind' => 'bool',
		],
		'pressFeedback' => [
			'kind' => 'bool',
		],
		'openOnHover' => [
			'kind' => 'bool',
		],
		'closeDelayOnSelect' => [
			'kind' => 'bool',
		],
		'typeahead' => [
			'kind' => 'bool',
		],
	],
];
