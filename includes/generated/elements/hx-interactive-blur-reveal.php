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
		'rbbInteraction' => 'Interaction',
	],
	'controls' => [
		'mouseRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse radius',
			'description' => 'Radius of the cursor reveal mask in canvas pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 180,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'Enables pointer-driven reveal drawing.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Trail persistence and fade duration in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'iChannel0' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'type' => 'image',
		],
	],
	'props' => [
		'mouseRadius' => [
			'kind' => 'number',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'duration' => [
			'kind' => 'number',
		],
		'iChannel0' => [
			'kind' => 'image',
		],
	],
];
