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
		'position' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Position',
			'type' => 'select',
			'options' => [
				'top-right' => 'Top right',
				'top-center' => 'Top center',
				'bottom-right' => 'Bottom right',
				'bottom-center' => 'Bottom center',
				'bottom-left' => 'Bottom left',
			],
			'inline' => true,
			'default' => 'bottom-right',
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Duration (s)',
			'description' => 'Errors stay until closed.',
			'type' => 'number',
			'step' => 0.5,
			'min' => 1.5,
			'max' => 20,
			'inline' => true,
			'default' => 5,
		],
		'pageNotices' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'WooCommerce notices',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'addedNotice' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Notice when a product is added',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'addedText' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Added text',
			'placeholder' => '{name} has been added to your cart.',
			'type' => 'text',
		],
		'successColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Success color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#2f9e5b',
			],
		],
		'errorColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Error color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#d93025',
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
		'position' => [
			'kind' => 'select',
		],
		'duration' => [
			'kind' => 'number',
		],
		'pageNotices' => [
			'kind' => 'bool',
		],
		'addedNotice' => [
			'kind' => 'bool',
		],
		'addedText' => [
			'kind' => 'text',
		],
		'successColor' => [
			'kind' => 'color',
		],
		'errorColor' => [
			'kind' => 'color',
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
			'key' => 'toast',
			'label' => 'Notice',
			'type' => 'surface',
		],
	],
];
