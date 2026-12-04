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
		'rbbContent' => 'Content',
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
		'teams' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Teams',
			'description' => 'Team switcher at the top of the sidebar (the first team shows at start).',
			'type' => 'repeater',
			'titleProperty' => 'name',
			'fields' => [
				'name' => [
					'label' => 'Name',
					'type' => 'text',
				],
				'plan' => [
					'label' => 'Second line',
					'type' => 'text',
				],
				'iconName' => [
					'label' => 'Icon',
					'type' => 'select',
					'options' => [
						'coffee' => 'Coffee',
						'droplets' => 'Droplets',
						'utensils' => 'Utensils',
						'house' => 'House',
						'inbox' => 'Inbox',
						'calendar' => 'Calendar',
						'folder' => 'Folder',
						'settings' => 'Settings',
						'search' => 'Search',
					],
				],
				'icon' => [
					'label' => 'Custom icon (replaces the icon above)',
					'type' => 'icon',
				],
				'link' => [
					'label' => 'Link (opened when chosen)',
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
					'name' => 'Bean & Co.',
					'plan' => 'Roastery',
					'iconName' => 'coffee',
				],
				[
					'id' => 'rbb1',
					'name' => 'Leaf House',
					'plan' => 'Tea room',
					'iconName' => 'droplets',
				],
				[
					'id' => 'rbb2',
					'name' => 'Crumb',
					'plan' => 'Bakery',
					'iconName' => 'utensils',
				],
			],
		],
		'labelTeams' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Team list heading',
			'type' => 'text',
			'default' => 'Teams',
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Navigation',
			'description' => 'The item whose link is the page being viewed starts highlighted (else the first one). Choosing an item clears its badge.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'title' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'group' => [
					'label' => 'Group (a new name starts a new group)',
					'type' => 'text',
				],
				'iconName' => [
					'label' => 'Icon',
					'type' => 'select',
					'options' => [
						'house' => 'House',
						'inbox' => 'Inbox',
						'calendar' => 'Calendar',
						'folder' => 'Folder',
						'settings' => 'Settings',
						'coffee' => 'Coffee',
						'droplets' => 'Droplets',
						'utensils' => 'Utensils',
						'search' => 'Search',
					],
				],
				'icon' => [
					'label' => 'Custom icon (replaces the icon above)',
					'type' => 'icon',
				],
				'link' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'newTab' => [
					'label' => 'Open in new tab',
					'type' => 'checkbox',
				],
				'badge' => [
					'label' => 'Badge number',
					'type' => 'number',
					'step' => 1,
				],
				'text' => [
					'label' => 'Page text (shown when chosen; empty: the start page)',
					'type' => 'textarea',
				],
				'subItems' => [
					'label' => 'Sub-items, one per line: Label | URL | Page text',
					'type' => 'textarea',
				],
				'open' => [
					'label' => 'Sub-items unfolded at start',
					'type' => 'checkbox',
				],
				'footer' => [
					'label' => 'At the bottom of the sidebar',
					'type' => 'checkbox',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'group' => 'Platform',
					'title' => 'Home',
					'iconName' => 'house',
				],
				[
					'id' => 'rbb1',
					'group' => 'Platform',
					'title' => 'Inbox',
					'iconName' => 'inbox',
					'badge' => 4,
					'text' => 'Messages from customers.',
				],
				[
					'id' => 'rbb2',
					'group' => 'Platform',
					'title' => 'Calendar',
					'iconName' => 'calendar',
					'text' => 'This week\'s roasts.',
				],
				[
					'id' => 'rbb3',
					'group' => 'Projects',
					'title' => 'Projects',
					'iconName' => 'folder',
					'open' => true,
					'subItems' => 'Saturday roast | | Tasting event for the new Ethiopian beans.
Oat milk supplier | | Finding a supplier that can deliver twice a week.
New cups | | Recyclable takeaway cups with the new logo.',
				],
				[
					'id' => 'rbb4',
					'title' => 'Settings',
					'iconName' => 'settings',
					'footer' => true,
					'text' => 'Shop details and preferences.',
				],
			],
		],
		'labelRoot' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Breadcrumb first link',
			'type' => 'text',
			'default' => 'Components',
		],
		'linkRoot' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Breadcrumb first link URL',
			'type' => 'link',
		],
		'labelSearch' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Search button label (screen readers)',
			'type' => 'text',
			'default' => 'Search',
		],
		'placeholderSearch' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Search placeholder',
			'type' => 'text',
			'default' => 'Search…',
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Start page heading',
			'type' => 'text',
			'default' => 'Sidebar',
		],
		'description' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Start page text',
			'description' => 'Empty: tips on collapsing the sidebar.',
			'type' => 'textarea',
		],
		'labelButton' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Start page button',
			'description' => 'Adds one to the badge of the first item that has one.',
			'type' => 'text',
			'default' => 'Receive a message',
		],
		'contentHidden' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Hide',
			'description' => 'Pieces left out of the design.',
			'type' => 'select',
			'options' => [
				'button' => 'Start page button',
				'search' => 'Search',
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
		'teams' => [
			'kind' => 'items',
			'fields' => [
				'name' => [
					'type' => 'text',
				],
				'plan' => [
					'type' => 'text',
				],
				'iconName' => [
					'type' => 'select',
				],
				'icon' => [
					'type' => 'icon',
				],
				'link' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'name' => 'Bean & Co.',
					'plan' => 'Roastery',
					'iconName' => 'coffee',
				],
				[
					'id' => 'rbb1',
					'name' => 'Leaf House',
					'plan' => 'Tea room',
					'iconName' => 'droplets',
				],
				[
					'id' => 'rbb2',
					'name' => 'Crumb',
					'plan' => 'Bakery',
					'iconName' => 'utensils',
				],
			],
		],
		'labelTeams' => [
			'kind' => 'text',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'title' => [
					'type' => 'text',
				],
				'group' => [
					'type' => 'text',
				],
				'iconName' => [
					'type' => 'select',
				],
				'icon' => [
					'type' => 'icon',
				],
				'link' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
				'badge' => [
					'type' => 'number',
				],
				'text' => [
					'type' => 'textarea',
				],
				'subItems' => [
					'type' => 'lines',
				],
				'open' => [
					'type' => 'checkbox',
				],
				'footer' => [
					'type' => 'checkbox',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'group' => 'Platform',
					'title' => 'Home',
					'iconName' => 'house',
				],
				[
					'id' => 'rbb1',
					'group' => 'Platform',
					'title' => 'Inbox',
					'iconName' => 'inbox',
					'badge' => 4,
					'text' => 'Messages from customers.',
				],
				[
					'id' => 'rbb2',
					'group' => 'Platform',
					'title' => 'Calendar',
					'iconName' => 'calendar',
					'text' => 'This week\'s roasts.',
				],
				[
					'id' => 'rbb3',
					'group' => 'Projects',
					'title' => 'Projects',
					'iconName' => 'folder',
					'open' => true,
					'subItems' => 'Saturday roast | | Tasting event for the new Ethiopian beans.
Oat milk supplier | | Finding a supplier that can deliver twice a week.
New cups | | Recyclable takeaway cups with the new logo.',
				],
				[
					'id' => 'rbb4',
					'title' => 'Settings',
					'iconName' => 'settings',
					'footer' => true,
					'text' => 'Shop details and preferences.',
				],
			],
		],
		'labelRoot' => [
			'kind' => 'text',
		],
		'linkRoot' => [
			'kind' => 'link',
		],
		'labelSearch' => [
			'kind' => 'text',
		],
		'placeholderSearch' => [
			'kind' => 'text',
		],
		'title' => [
			'kind' => 'text',
		],
		'description' => [
			'kind' => 'textarea',
		],
		'labelButton' => [
			'kind' => 'text',
		],
		'contentHidden' => [
			'kind' => 'select',
			'multiple' => true,
		],
	],
	'parts' => [
		[
			'key' => 'sidebar',
			'label' => 'Sidebar',
			'type' => 'surface',
			'selector' => '[data-sidebar="sidebar"]',
		],
		[
			'key' => 'backdrop',
			'label' => 'Backdrop (small screens)',
			'type' => 'surface',
		],
		[
			'key' => 'teamButton',
			'label' => 'Team button',
			'type' => 'box',
			'selector' => '[data-sidebar="header"] [data-slot="sidebar-menu-item"] > button',
		],
		[
			'key' => 'teamLogo',
			'label' => 'Team logo',
			'type' => 'surface',
		],
		[
			'key' => 'teamName',
			'label' => 'Team name',
			'type' => 'text',
		],
		[
			'key' => 'teamPlan',
			'label' => 'Team second line',
			'type' => 'text',
		],
		[
			'key' => 'teamsPanel',
			'label' => 'Team list',
			'type' => 'surface',
			'selector' => '[data-slot="popover-content"]',
		],
		[
			'key' => 'teamsHeading',
			'label' => 'Team list heading',
			'type' => 'text',
			'selector' => '[data-teams-heading]',
		],
		[
			'key' => 'teamOption',
			'label' => 'Team list items',
			'type' => 'box',
			'selector' => '[data-team-option]',
		],
		[
			'key' => 'item',
			'label' => 'Items',
			'type' => 'box',
			'selector' => '[data-sidebar="content"] [data-slot="sidebar-menu-button"], [data-sidebar="footer"] [data-slot="sidebar-menu-button"]',
		],
		[
			'key' => 'subItem',
			'label' => 'Sub-items',
			'type' => 'box',
			'selector' => '[data-slot="sidebar-menu-sub-button"]',
		],
		[
			'key' => 'itemActive',
			'label' => 'Item (current)',
			'type' => 'text',
			'selector' => '[data-slot="sidebar-menu-button"][data-active], [data-slot="sidebar-menu-sub-button"][data-active]',
		],
		[
			'key' => 'activeBackground',
			'label' => 'Current item background',
			'type' => 'surface',
		],
		[
			'key' => 'hoverHighlight',
			'label' => 'Hover highlight',
			'type' => 'surface',
		],
		[
			'key' => 'badge',
			'label' => 'Badges',
			'type' => 'box',
			'selector' => '[data-slot="sidebar-menu-badge"]',
		],
		[
			'key' => 'tooltip',
			'label' => 'Tooltips (collapsed sidebar)',
			'type' => 'box',
			'selector' => '[data-slot="tooltip-content"]',
		],
		[
			'key' => 'header',
			'label' => 'Top bar',
			'type' => 'surface',
		],
		[
			'key' => 'trigger',
			'label' => 'Collapse button',
			'type' => 'button',
			'selector' => '[data-slot="sidebar-trigger"]',
		],
		[
			'key' => 'breadcrumbLink',
			'label' => 'Breadcrumb link',
			'type' => 'text',
		],
		[
			'key' => 'breadcrumbCurrent',
			'label' => 'Breadcrumb current page',
			'type' => 'text',
		],
		[
			'key' => 'search',
			'label' => 'Search box',
			'type' => 'box',
		],
		[
			'key' => 'searchInput',
			'label' => 'Search field',
			'type' => 'text',
		],
		[
			'key' => 'content',
			'label' => 'Page area',
			'type' => 'surface',
			'selector' => '[data-slot="sidebar-inset"]',
		],
		[
			'key' => 'pageTitle',
			'label' => 'Page heading',
			'type' => 'text',
		],
		[
			'key' => 'pageText',
			'label' => 'Page text',
			'type' => 'text',
		],
		[
			'key' => 'button',
			'label' => 'Start page button',
			'type' => 'button',
			'selector' => '[data-start-button]',
		],
	],
];
