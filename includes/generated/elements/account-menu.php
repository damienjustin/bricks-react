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
		'rbbInteraction' => 'Interaction',
	],
	'controls' => [
		'loginLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Signed out label',
			'description' => 'Empty: WooCommerce wording, in the language of the site.',
			'placeholder' => 'Log in',
			'type' => 'text',
		],
		'greeting' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Greeting',
			'placeholder' => 'Hello {name}',
			'type' => 'text',
		],
		'showAvatar' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Picture',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showName' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'First name',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'openOn' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Open on',
			'type' => 'select',
			'options' => [
				'click' => 'Click',
				'hover' => 'Hover',
			],
			'inline' => true,
			'default' => 'click',
		],
		'align' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Menu aligned',
			'type' => 'select',
			'options' => [
				'right' => 'Right',
				'left' => 'Left',
			],
			'inline' => true,
			'default' => 'right',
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
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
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
		'loginLabel' => [
			'kind' => 'text',
		],
		'greeting' => [
			'kind' => 'text',
		],
		'showAvatar' => [
			'kind' => 'bool',
		],
		'showName' => [
			'kind' => 'bool',
		],
		'openOn' => [
			'kind' => 'select',
		],
		'align' => [
			'kind' => 'select',
		],
		'accent' => [
			'kind' => 'color',
		],
		'accentText' => [
			'kind' => 'color',
		],
		'background' => [
			'kind' => 'color',
		],
		'color' => [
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
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
		],
		[
			'key' => 'panel',
			'label' => 'Menu',
			'type' => 'surface',
		],
	],
];
