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
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Trigger text',
			'type' => 'text',
			'default' => 'Hover me',
		],
		'content' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Tooltip',
			'type' => 'textarea',
			'default' => 'A tooltip with an outlined arrow',
		],
		'side' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Side',
			'type' => 'select',
			'options' => [
				'top' => 'Top',
				'right' => 'Right',
				'bottom' => 'Bottom',
				'left' => 'Left',
			],
			'inline' => true,
			'default' => 'top',
		],
		'sideOffset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Distance',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'delayDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Delay (ms)',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'link' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Trigger link',
			'description' => 'The trigger text becomes a link.',
			'type' => 'link',
		],
		'newTab' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Open link in new tab',
			'type' => 'checkbox',
			'inline' => true,
		],
		'arrow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Arrow',
			'description' => 'The outlined arrow under the tooltip. It follows the Background and Borders colors: turn it off when you restyle the tooltip.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'content' => [
			'kind' => 'textarea',
		],
		'side' => [
			'kind' => 'select',
		],
		'sideOffset' => [
			'kind' => 'number',
		],
		'delayDuration' => [
			'kind' => 'number',
		],
		'link' => [
			'kind' => 'link',
		],
		'newTab' => [
			'kind' => 'bool',
		],
		'arrow' => [
			'kind' => 'bool',
		],
	],
	'palette' => [
		'background',
		'foreground',
		'muted-foreground',
		'border',
	],
	'parts' => [
		[
			'key' => 'trigger',
			'label' => 'Trigger text',
			'type' => 'text',
		],
		[
			'key' => 'tooltip',
			'label' => 'Tooltip',
			'type' => 'box',
		],
	],
];
