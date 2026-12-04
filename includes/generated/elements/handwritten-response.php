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
		'children' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'Marks: ==highlighted==, ((circled)), ~~struck through~~.',
			'type' => 'textarea',
			'default' => 'Thanks for reaching out. I read every message myself and will get back to you soon.',
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Seconds the pen takes to write an average (five-letter) word.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.18,
		],
		'instant' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Instant',
			'description' => 'Skip the writing and show everything at once.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'children' => [
			'kind' => 'textarea',
		],
		'duration' => [
			'kind' => 'number',
		],
		'instant' => [
			'kind' => 'bool',
		],
	],
	'palette' => [
		'foreground',
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
		],
		[
			'key' => 'highlight',
			'label' => 'Highlighter',
			'type' => 'surface',
		],
		[
			'key' => 'circle',
			'label' => 'Circle mark',
			'type' => 'text',
		],
		[
			'key' => 'strike',
			'label' => 'Strike mark',
			'type' => 'text',
		],
	],
];
