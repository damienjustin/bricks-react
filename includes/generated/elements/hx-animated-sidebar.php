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
		'hx_sidebar' => 'Sidebar',
		'hx_active_item' => 'Active item',
		'hx_interaction' => 'Interaction',
		'hx_badges' => 'Badges',
		'hx_header' => 'Header',
		'hx_page' => 'Page',
	],
	'controls' => [
		'theme' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Theme',
			'description' => 'Colour palette, tooltips included. With Highlight color set to Primary, the active item takes its primary colour.',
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
			'default' => 'vscode',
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
		'resizable' => [
			'tab' => 'content',
			'group' => 'hx_sidebar',
			'label' => 'Drag edge to resize',
			'description' => 'Lets you drag the sidebar\'s edge to change its width.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'highlightColor' => [
			'tab' => 'content',
			'group' => 'hx_active_item',
			'label' => 'Highlight color',
			'description' => 'Background of the active item.',
			'type' => 'select',
			'options' => [
				'primary' => 'Primary',
				'muted' => 'Muted',
			],
			'inline' => true,
			'default' => 'primary',
		],
		'itemRounded' => [
			'tab' => 'content',
			'group' => 'hx_active_item',
			'label' => 'Item roundness',
			'description' => 'Corner radius of the items and their highlight.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'sm' => 'sm',
				'md' => 'md',
				'lg' => 'lg',
				'xl' => 'xl',
				'2xl' => '2xl',
				'full' => 'Full',
			],
			'inline' => true,
			'default' => 'none',
		],
		'slideHighlight' => [
			'tab' => 'content',
			'group' => 'hx_active_item',
			'label' => 'Slide highlight',
			'description' => 'The active highlight slides to the newly chosen item instead of jumping.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'activeIndicator' => [
			'tab' => 'content',
			'group' => 'hx_active_item',
			'label' => 'Active indicator',
			'description' => 'Extra mark on the active item.',
			'type' => 'select',
			'options' => [
				'bar' => 'Bar',
				'dot' => 'Pulsing dot',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'bar',
		],
		'pressFeedback' => [
			'tab' => 'content',
			'group' => 'hx_interaction',
			'label' => 'Press feedback',
			'description' => 'Items squeeze slightly when pressed.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'rollingText' => [
			'tab' => 'content',
			'group' => 'hx_interaction',
			'label' => 'Rolling text',
			'description' => 'Item labels roll to a second copy on hover.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'elasticTooltips' => [
			'tab' => 'content',
			'group' => 'hx_interaction',
			'label' => 'Elastic tooltips',
			'description' => 'Tooltips spring out when the sidebar is collapsed to icons.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'rollingNumbers' => [
			'tab' => 'content',
			'group' => 'hx_badges',
			'label' => 'Rolling numbers',
			'description' => 'Badge counts roll to the new number and pop.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showTeamSwitcher' => [
			'tab' => 'content',
			'group' => 'hx_header',
			'label' => 'Show team switcher',
			'description' => 'Shows a team menu at the top of the sidebar.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'spinToggle' => [
			'tab' => 'content',
			'group' => 'hx_header',
			'label' => 'Spin toggle',
			'description' => 'The collapse button spins half a turn on hover.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'showBreadcrumb' => [
			'tab' => 'content',
			'group' => 'hx_header',
			'label' => 'Show breadcrumb',
			'description' => 'Shows a breadcrumb and search in the page header.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'scaleContent' => [
			'tab' => 'content',
			'group' => 'hx_page',
			'label' => 'Scale content',
			'description' => 'Page content scales and fades slightly when you switch pages.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'theme' => [
			'kind' => 'select',
		],
		'mode' => [
			'kind' => 'select',
		],
		'resizable' => [
			'kind' => 'bool',
		],
		'highlightColor' => [
			'kind' => 'select',
		],
		'itemRounded' => [
			'kind' => 'select',
		],
		'slideHighlight' => [
			'kind' => 'bool',
		],
		'activeIndicator' => [
			'kind' => 'select',
		],
		'pressFeedback' => [
			'kind' => 'bool',
		],
		'rollingText' => [
			'kind' => 'bool',
		],
		'elasticTooltips' => [
			'kind' => 'bool',
		],
		'rollingNumbers' => [
			'kind' => 'bool',
		],
		'showTeamSwitcher' => [
			'kind' => 'bool',
		],
		'spinToggle' => [
			'kind' => 'bool',
		],
		'showBreadcrumb' => [
			'kind' => 'bool',
		],
		'scaleContent' => [
			'kind' => 'bool',
		],
	],
];
