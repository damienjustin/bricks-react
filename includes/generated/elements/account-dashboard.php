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
	],
	'controls' => [
		'navStyle' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Menu',
			'type' => 'select',
			'options' => [
				'sidebar' => 'Sidebar',
				'tabs' => 'Tabs',
				'cards' => 'Cards',
			],
			'inline' => true,
			'default' => 'sidebar',
		],
		'icons' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Menu icons',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'profile' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Name and picture',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'overview' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Overview on the dashboard page',
			'description' => 'Greeting, shortcuts and recent orders instead of WooCommerce\'s welcome text.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'greeting' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Greeting',
			'description' => '{name} is replaced by the first name.',
			'placeholder' => 'Hello {name}',
			'type' => 'text',
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Introduction',
			'placeholder' => 'Follow your orders, manage your addresses and update your details.',
			'type' => 'text',
		],
		'recentOrders' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Recent orders',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 10,
			'inline' => true,
			'default' => 3,
		],
		'loginTitle' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Login title (signed out)',
			'placeholder' => 'Log in',
			'type' => 'text',
		],
		'registerTitle' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Register title (signed out)',
			'placeholder' => 'Create an account',
			'type' => 'text',
		],
		'navBackground' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Menu background',
			'type' => 'color',
			'inline' => true,
		],
		'cardBackground' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card background',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'fieldBackground' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Field background',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'accent' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent (buttons)',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'accentText' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text on accent',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'border' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border color',
			'description' => 'Empty: a light tint of the text color.',
			'type' => 'color',
			'inline' => true,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Corner radius (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 40,
			'inline' => true,
			'default' => 12,
		],
	],
	'props' => [
		'navStyle' => [
			'kind' => 'select',
		],
		'icons' => [
			'kind' => 'bool',
		],
		'profile' => [
			'kind' => 'bool',
		],
		'overview' => [
			'kind' => 'bool',
		],
		'greeting' => [
			'kind' => 'text',
		],
		'intro' => [
			'kind' => 'text',
		],
		'recentOrders' => [
			'kind' => 'number',
		],
		'loginTitle' => [
			'kind' => 'text',
		],
		'registerTitle' => [
			'kind' => 'text',
		],
		'navBackground' => [
			'kind' => 'color',
		],
		'cardBackground' => [
			'kind' => 'color',
		],
		'fieldBackground' => [
			'kind' => 'color',
		],
		'accent' => [
			'kind' => 'color',
		],
		'accentText' => [
			'kind' => 'color',
		],
		'border' => [
			'kind' => 'color',
		],
		'radius' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'nav',
			'label' => 'Menu',
			'type' => 'surface',
		],
		[
			'key' => 'navLink',
			'label' => 'Menu links',
			'type' => 'box',
		],
		[
			'key' => 'content',
			'label' => 'Content',
			'type' => 'surface',
		],
		[
			'key' => 'title',
			'label' => 'Greeting',
			'type' => 'text',
		],
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'surface',
		],
	],
];
