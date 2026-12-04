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
		'before' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Before image',
			'type' => 'image',
		],
		'after' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'After image',
			'description' => 'Leave both empty to see the demo picture.',
			'type' => 'image',
		],
		'beforeAlt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Before alt text',
			'type' => 'text',
		],
		'afterAlt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'After alt text',
			'type' => 'text',
		],
		'beforeLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Before label',
			'type' => 'text',
			'default' => 'Before',
		],
		'afterLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'After label',
			'type' => 'text',
			'default' => 'After',
		],
		'start' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Start position (%)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 100,
			'inline' => true,
			'default' => 50,
		],
		'orientation' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Direction',
			'type' => 'select',
			'options' => [
				'horizontal' => 'Left / right',
				'vertical' => 'Top / bottom',
			],
			'inline' => true,
			'default' => 'horizontal',
		],
		'followPointer' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Follow the pointer',
			'description' => 'The handle follows the mouse without dragging.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'ratio' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Aspect ratio',
			'type' => 'select',
			'options' => [
				'16/9' => '16/9',
				'3/2' => '3/2',
				'4/3' => '4/3',
				'1/1' => '1/1',
				'4/5' => '4/5',
				'auto' => 'Image ratio',
			],
			'inline' => true,
			'default' => '16/9',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 100,
			'inline' => true,
			'default' => 12,
		],
		'handleColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Handle color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'lineWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line width (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 10,
			'inline' => true,
			'default' => 2,
		],
	],
	'props' => [
		'before' => [
			'kind' => 'image',
		],
		'after' => [
			'kind' => 'image',
		],
		'beforeAlt' => [
			'kind' => 'text',
		],
		'afterAlt' => [
			'kind' => 'text',
		],
		'beforeLabel' => [
			'kind' => 'text',
		],
		'afterLabel' => [
			'kind' => 'text',
		],
		'start' => [
			'kind' => 'number',
		],
		'orientation' => [
			'kind' => 'select',
		],
		'followPointer' => [
			'kind' => 'bool',
		],
		'ratio' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
		'handleColor' => [
			'kind' => 'color',
		],
		'lineWidth' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'labels',
			'label' => 'Labels',
			'type' => 'box',
			'selector' => '.ba-label',
		],
		[
			'key' => 'handle',
			'label' => 'Divider',
			'type' => 'surface',
			'selector' => '.ba-handle',
		],
		[
			'key' => 'knob',
			'label' => 'Handle',
			'type' => 'button',
			'selector' => '.ba-knob',
		],
	],
];
