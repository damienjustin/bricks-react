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
		'rbbContent' => 'Content',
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
		'labelTrigger' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label above the value',
			'type' => 'text',
			'default' => 'Your coffee arrives',
		],
		'options' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Options',
			'description' => 'Choosing an option with a link opens it (language or page switcher).',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'text',
				],
				'link' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'newTab' => [
					'label' => 'Open in new tab',
					'type' => 'checkbox',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Every week',
					'description' => 'For daily brewers who get through a bag fast.',
				],
				[
					'id' => 'rbb1',
					'label' => 'Every two weeks',
					'description' => 'Our most popular pace, and the default.',
				],
				[
					'id' => 'rbb2',
					'label' => 'Every month',
					'description' => 'A fresh bag now and then, no rush.',
				],
				[
					'id' => 'rbb3',
					'label' => 'Paused',
					'description' => 'Take a break for up to three months.',
				],
			],
		],
		'valueSelected' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Option selected at start',
			'description' => 'Its position in the list (1 = first).',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 50,
			'inline' => true,
			'default' => 2,
		],
		'titleMenu' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Menu heading',
			'description' => 'Small heading above the options. Empty: none.',
			'type' => 'text',
		],
		'labelGroup' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Menu label (screen readers)',
			'type' => 'text',
			'default' => 'Delivery frequency',
		],
		'contentHidden' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Hide',
			'description' => 'Pieces left out of the design.',
			'type' => 'select',
			'options' => [
				'label' => 'Label above the value',
			],
			'inline' => false,
			'multiple' => true,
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
		'labelTrigger' => [
			'kind' => 'text',
		],
		'options' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'text',
				],
				'link' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
			],
			'autoId' => 'value',
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Every week',
					'description' => 'For daily brewers who get through a bag fast.',
				],
				[
					'id' => 'rbb1',
					'label' => 'Every two weeks',
					'description' => 'Our most popular pace, and the default.',
				],
				[
					'id' => 'rbb2',
					'label' => 'Every month',
					'description' => 'A fresh bag now and then, no rush.',
				],
				[
					'id' => 'rbb3',
					'label' => 'Paused',
					'description' => 'Take a break for up to three months.',
				],
			],
		],
		'valueSelected' => [
			'kind' => 'number',
		],
		'titleMenu' => [
			'kind' => 'text',
		],
		'labelGroup' => [
			'kind' => 'text',
		],
		'contentHidden' => [
			'kind' => 'select',
			'multiple' => true,
		],
	],
	'parts' => [
		[
			'key' => 'trigger',
			'label' => 'Button',
			'type' => 'box',
		],
		[
			'key' => 'label',
			'label' => 'Label above the value',
			'type' => 'text',
		],
		[
			'key' => 'value',
			'label' => 'Selected value',
			'type' => 'text',
			'selector' => '.dd-value',
		],
		[
			'key' => 'icon',
			'label' => 'Button icon',
			'type' => 'text',
			'selector' => '[data-slot="dropdown-menu-trigger-icon"]',
		],
		[
			'key' => 'panel',
			'label' => 'Menu panel',
			'type' => 'surface',
		],
		[
			'key' => 'heading',
			'label' => 'Menu heading',
			'type' => 'text',
			'selector' => '[data-slot="dropdown-menu-label"]',
		],
		[
			'key' => 'option',
			'label' => 'Options',
			'type' => 'box',
		],
		[
			'key' => 'optionTitle',
			'label' => 'Option labels',
			'type' => 'text',
			'selector' => '.dd-option-title',
		],
		[
			'key' => 'optionText',
			'label' => 'Option descriptions',
			'type' => 'text',
			'selector' => '[data-slot="dropdown-menu-item-description"]',
		],
		[
			'key' => 'highlight',
			'label' => 'Highlight (slide)',
			'type' => 'surface',
		],
		[
			'key' => 'highlightFill',
			'label' => 'Highlight (fill from top)',
			'type' => 'surface',
		],
		[
			'key' => 'indicator',
			'label' => 'Selection indicator',
			'type' => 'text',
			'selector' => '[data-slot="dropdown-menu-radio-item-indicator"]',
		],
	],
];
