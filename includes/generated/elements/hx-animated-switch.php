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
		'hx_style' => 'Style',
		'hx_motion' => 'Motion',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'theme' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Theme',
			'description' => 'Colour palette for the track, thumb, marks and focus ring. Primary uses its primary colour; Green, Blue, Orange and Rose use its success, info, warning and destructive colours.',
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
			'default' => 'valorant',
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
		'variant' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Switch type',
			'description' => 'Elastic stretches the thumb as it moves; Apple copies the iOS switch.',
			'type' => 'select',
			'options' => [
				'elastic' => 'Elastic',
				'apple' => 'Apple',
			],
			'inline' => true,
			'default' => 'elastic',
		],
		'size' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Size',
			'description' => 'Size of the switch.',
			'type' => 'select',
			'options' => [
				'md' => 'md',
				'lg' => 'lg',
				'xl' => 'xl',
			],
			'inline' => true,
			'default' => 'xl',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'On colour',
			'description' => 'Track colour when the switch is on.',
			'type' => 'select',
			'options' => [
				'primary' => 'Primary',
				'foreground' => 'Foreground',
				'green' => 'Green',
				'blue' => 'Blue',
				'orange' => 'Orange',
				'rose' => 'Rose',
			],
			'inline' => true,
			'default' => 'primary',
		],
		'appleGreen' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Apple green',
			'description' => 'Uses iOS green for the on track. Only for the Apple type with On colour set to Foreground.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'rounded' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Roundness',
			'description' => 'Corner radius of the track and thumb.',
			'type' => 'select',
			'options' => [
				'sm' => 'sm',
				'md' => 'md',
				'lg' => 'lg',
				'xl' => 'xl',
				'full' => 'Full',
			],
			'inline' => true,
			'default' => 'full',
		],
		'showMarks' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Show marks',
			'description' => 'Shows on and off marks inside the track.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'labelPosition' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Label position',
			'description' => 'Where the label sits relative to the switch.',
			'type' => 'select',
			'options' => [
				'top' => 'Above',
				'bottom' => 'Below',
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'top',
		],
		'pressSqueeze' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Press squeeze',
			'description' => 'How much the thumb squashes when pressed (Elastic) or widens (Apple, which stops changing above about 0.27).',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.4,
			'inline' => true,
			'default' => 0.24,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'How long the thumb takes to move, in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 1,
			'inline' => true,
			'default' => 0.35,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Bounce',
			'description' => 'Springiness of the thumb when it lands. 0 means no overshoot.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 0.7,
			'inline' => true,
			'default' => 0.3,
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'type' => 'text',
			'default' => 'Wi-Fi',
		],
		'onLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Label when on',
			'description' => 'Empty: the label above in both states.',
			'type' => 'text',
		],
		'showLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show label',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Name (screen readers)',
			'description' => 'Used when the label is hidden. Empty: the label.',
			'type' => 'text',
		],
		'defaultOn' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'On when the page loads',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'onMark' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'On mark',
			'description' => 'With Show marks on.',
			'type' => 'text',
			'default' => 'I',
		],
		'offMark' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Off mark',
			'description' => 'With Show marks on.',
			'type' => 'text',
			'default' => 'O',
		],
		'showTip' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show tip',
			'description' => 'The line of help under the switch (hidden on tablets and phones). Off: like the other demo tips.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'tip' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Tip',
			'description' => 'Empty: the demo tip for the switch type.',
			'type' => 'text',
		],
		'primaryColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Primary color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'primaryForegroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text on primary color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'foregroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'secondaryColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Secondary color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'mutedForegroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Muted text color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'borderColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'ringColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Focus ring color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'successColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Success color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'infoColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Info color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'warningColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Warning color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
			'inline' => true,
		],
		'destructiveColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Error color',
			'description' => 'Overrides the theme. Empty: the theme colour.',
			'type' => 'color',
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
		'variant' => [
			'kind' => 'select',
		],
		'size' => [
			'kind' => 'select',
		],
		'color' => [
			'kind' => 'select',
		],
		'appleGreen' => [
			'kind' => 'bool',
		],
		'rounded' => [
			'kind' => 'select',
		],
		'showMarks' => [
			'kind' => 'bool',
		],
		'labelPosition' => [
			'kind' => 'select',
		],
		'pressSqueeze' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'label' => [
			'kind' => 'text',
		],
		'onLabel' => [
			'kind' => 'text',
		],
		'showLabel' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'defaultOn' => [
			'kind' => 'bool',
		],
		'onMark' => [
			'kind' => 'text',
		],
		'offMark' => [
			'kind' => 'text',
		],
		'showTip' => [
			'kind' => 'bool',
		],
		'tip' => [
			'kind' => 'text',
		],
		'primaryColor' => [
			'kind' => 'color',
		],
		'primaryForegroundColor' => [
			'kind' => 'color',
		],
		'foregroundColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'secondaryColor' => [
			'kind' => 'color',
		],
		'mutedForegroundColor' => [
			'kind' => 'color',
		],
		'borderColor' => [
			'kind' => 'color',
		],
		'ringColor' => [
			'kind' => 'color',
		],
		'successColor' => [
			'kind' => 'color',
		],
		'infoColor' => [
			'kind' => 'color',
		],
		'warningColor' => [
			'kind' => 'color',
		],
		'destructiveColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'stage',
			'label' => 'Stage',
			'type' => 'surface',
		],
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
			'selector' => '[data-hx-part=label]',
		],
		[
			'key' => 'track',
			'label' => 'Track',
			'type' => 'box',
		],
		[
			'key' => 'off',
			'label' => 'Track (off)',
			'type' => 'surface',
		],
		[
			'key' => 'on',
			'label' => 'Track (on)',
			'type' => 'surface',
		],
		[
			'key' => 'thumb',
			'label' => 'Handle',
			'type' => 'surface',
		],
		[
			'key' => 'onMark',
			'label' => 'On mark',
			'type' => 'text',
		],
		[
			'key' => 'offMark',
			'label' => 'Off mark',
			'type' => 'text',
		],
		[
			'key' => 'tip',
			'label' => 'Tip',
			'type' => 'text',
		],
	],
];
