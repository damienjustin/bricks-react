<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [],
	'groups' => [
		'hx_beam' => 'Beam',
		'hx_motion' => 'Motion',
		'hx_style' => 'Style',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'size' => [
			'tab' => 'content',
			'group' => 'hx_beam',
			'label' => 'Size',
			'description' => 'Chooses the beam motion family and sizing preset.',
			'type' => 'select',
			'options' => [
				'md' => 'Rotate MD',
				'sm' => 'Rotate SM',
				'line' => 'Line',
				'pulse-inner' => 'Pulse Inner',
				'pulse-outside' => 'Pulse Outside',
			],
			'inline' => true,
			'default' => 'md',
		],
		'colorVariant' => [
			'tab' => 'content',
			'group' => 'hx_beam',
			'label' => 'Color variant',
			'description' => 'Chooses the color palette used by the beam.',
			'type' => 'select',
			'options' => [
				'colorful' => 'Colorful',
				'mono' => 'Mono',
				'ocean' => 'Ocean',
				'sunset' => 'Sunset',
			],
			'inline' => true,
			'default' => 'colorful',
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'hx_beam',
			'label' => 'Theme',
			'description' => 'Sets the light, dark, or system-aware beam tuning.',
			'type' => 'select',
			'options' => [
				'light' => 'Light',
				'dark' => 'Dark',
				'auto' => 'Auto',
			],
			'inline' => true,
			'default' => 'auto',
		],
		'active' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Active',
			'description' => 'Turns the beam animation on or off.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'strength' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Strength',
			'description' => 'Scales the beam intensity.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 2,
			'inline' => true,
			'default' => 2,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Time for the beam to complete a loop.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.5,
			'max' => 8,
			'inline' => true,
			'default' => 3.3,
		],
		'beamWidth' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Beam width',
			'description' => 'Thickness of the animated border beam.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 16,
			'inline' => true,
			'default' => 9,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Background color',
			'description' => 'Card or container background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#212121',
			],
		],
		'content' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Card content',
			'type' => 'select',
			'options' => [
				'card' => 'Texts and button below',
				'children' => 'Bricks elements inside this one',
			],
			'inline' => true,
			'default' => 'card',
		],
		'eyebrow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Eyebrow',
			'type' => 'text',
			'default' => 'More offers',
		],
		'eyebrowColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Eyebrow color',
			'description' => 'Empty: green.',
			'type' => 'color',
			'inline' => true,
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'type' => 'textarea',
			'default' => 'There is something else for you',
		],
		'description' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Description',
			'description' => 'Under the title. Empty: none.',
			'type' => 'textarea',
		],
		'showButton' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show button',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'buttonLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Button label',
			'type' => 'text',
			'default' => 'Shop',
		],
		'buttonValue' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Button text',
			'type' => 'text',
			'default' => 'All products',
		],
		'buttonLink' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button link',
			'description' => 'Empty: a plain button.',
			'type' => 'link',
		],
		'buttonNewTab' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Open the link in a new tab',
			'type' => 'checkbox',
			'inline' => true,
		],
		'buttonIcon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button icon',
			'description' => 'Empty: a cart.',
			'type' => 'icon',
		],
		'image' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'description' => 'In the bottom right corner. Empty: none.',
			'type' => 'image',
		],
		'imageAlt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image alt text',
			'type' => 'text',
			'default' => 'earbud',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Corner radius',
			'description' => 'Of the card, in px. The beam follows it.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 80,
			'inline' => true,
			'default' => 10,
		],
	],
	'props' => [
		'size' => [
			'kind' => 'select',
		],
		'colorVariant' => [
			'kind' => 'select',
		],
		'theme' => [
			'kind' => 'select',
		],
		'active' => [
			'kind' => 'bool',
		],
		'strength' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'beamWidth' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'content' => [
			'kind' => 'select',
		],
		'eyebrow' => [
			'kind' => 'text',
		],
		'eyebrowColor' => [
			'kind' => 'color',
		],
		'title' => [
			'kind' => 'textarea',
		],
		'description' => [
			'kind' => 'textarea',
		],
		'showButton' => [
			'kind' => 'bool',
		],
		'buttonLabel' => [
			'kind' => 'text',
		],
		'buttonValue' => [
			'kind' => 'text',
		],
		'buttonLink' => [
			'kind' => 'link',
		],
		'buttonNewTab' => [
			'kind' => 'bool',
		],
		'buttonIcon' => [
			'kind' => 'icon',
		],
		'image' => [
			'kind' => 'image',
		],
		'imageAlt' => [
			'kind' => 'text',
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
			'key' => 'eyebrow',
			'label' => 'Eyebrow',
			'type' => 'text',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'description',
			'label' => 'Description',
			'type' => 'text',
		],
		[
			'key' => 'image',
			'label' => 'Image',
			'type' => 'box',
		],
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
		],
		[
			'key' => 'buttonLabel',
			'label' => 'Button label',
			'type' => 'text',
		],
		[
			'key' => 'buttonValue',
			'label' => 'Button text',
			'type' => 'text',
		],
		[
			'key' => 'buttonIcon',
			'label' => 'Button icon',
			'type' => 'box',
		],
	],
];
