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
		'hx_style' => 'Style',
		'rbbContent' => 'Content',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'bgColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Background color',
			'description' => 'Background color of the section.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'Headline text; word count also sets the scroll section height.',
			'type' => 'textarea',
			'default' => 'Build faster. Animate better. Ship smarter. Hyperiux Vault gives you the tools to create high-performance interfaces that look premium and feel effortless.',
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'hideIntro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Hide the intro',
			'description' => 'The texts shown over the section before the words come in.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'eyebrow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Intro eyebrow',
			'type' => 'text',
			'default' => '- kinetic typography -',
		],
		'heading' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Intro heading',
			'type' => 'text',
			'default' => 'Words',
		],
		'headingAccent' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Intro heading, second line',
			'type' => 'text',
			'default' => 'in motion.',
		],
		'description' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Intro text',
			'type' => 'textarea',
			'default' => 'Each character assembles as you scroll. Drag the page downward to begin.',
		],
		'scrollLabel' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll indicator text',
			'type' => 'text',
			'default' => 'scroll',
		],
		'tag' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Corner text',
			'type' => 'text',
			'default' => 'gsap · splittext',
		],
	],
	'props' => [
		'bgColor' => [
			'kind' => 'color',
		],
		'text' => [
			'kind' => 'textarea',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'hideIntro' => [
			'kind' => 'bool',
		],
		'eyebrow' => [
			'kind' => 'text',
		],
		'heading' => [
			'kind' => 'text',
		],
		'headingAccent' => [
			'kind' => 'text',
		],
		'description' => [
			'kind' => 'textarea',
		],
		'scrollLabel' => [
			'kind' => 'text',
		],
		'tag' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Moving text',
			'type' => 'text',
		],
		[
			'key' => 'eyebrow',
			'label' => 'Intro eyebrow',
			'type' => 'text',
		],
		[
			'key' => 'heading',
			'label' => 'Intro heading',
			'type' => 'text',
		],
		[
			'key' => 'accent',
			'label' => 'Intro heading, second line',
			'type' => 'text',
		],
		[
			'key' => 'description',
			'label' => 'Intro text',
			'type' => 'text',
		],
		[
			'key' => 'scrollLabel',
			'label' => 'Scroll indicator',
			'type' => 'text',
		],
		[
			'key' => 'tag',
			'label' => 'Corner text',
			'type' => 'text',
		],
	],
];
