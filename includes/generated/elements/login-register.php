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
		'loginTitle' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Login title',
			'description' => 'Empty: WooCommerce wording, in the language of the site.',
			'placeholder' => 'Log in',
			'type' => 'text',
		],
		'registerTitle' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Register title',
			'placeholder' => 'Create an account',
			'type' => 'text',
		],
		'loginButton' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Login button',
			'placeholder' => 'Log in',
			'type' => 'text',
		],
		'registerButton' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Register button',
			'placeholder' => 'Create my account',
			'type' => 'text',
		],
		'register' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Registration',
			'description' => 'Also needs "Allow customers to create an account on the My account page" in WooCommerce › Settings › Accounts.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'start' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Open on',
			'type' => 'select',
			'options' => [
				'login' => 'Login',
				'register' => 'Registration',
			],
			'inline' => true,
			'default' => 'login',
		],
		'redirect' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'After login, go to',
			'description' => 'Empty: the page the visitor was on, or My account.',
			'type' => 'link',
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
		'loginTitle' => [
			'kind' => 'text',
		],
		'registerTitle' => [
			'kind' => 'text',
		],
		'loginButton' => [
			'kind' => 'text',
		],
		'registerButton' => [
			'kind' => 'text',
		],
		'register' => [
			'kind' => 'bool',
		],
		'start' => [
			'kind' => 'select',
		],
		'redirect' => [
			'kind' => 'link',
		],
		'fieldBackground' => [
			'kind' => 'color',
		],
		'cardBackground' => [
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
			'key' => 'card',
			'label' => 'Card',
			'type' => 'surface',
		],
		[
			'key' => 'tabs',
			'label' => 'Tabs',
			'type' => 'surface',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'field',
			'label' => 'Fields',
			'type' => 'box',
		],
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
		],
	],
];
