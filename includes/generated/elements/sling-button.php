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
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'children' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Pad content. Defaults to an arrow.',
			'type' => 'textarea',
			'default' => 'Send',
		],
		'padColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pad color',
			'description' => 'The pad fill.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'iconColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Icon color',
			'description' => 'The pad content colour.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#18181b',
			],
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'The power arc, the loaded band and the dot.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'wellColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Well color',
			'description' => 'The seat the pad rests in.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'bandColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Band color',
			'description' => 'The band before it loads.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#52525b',
			],
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Pad diameter in pixels. Seat, hit area and dot follow.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 56,
		],
		'strokeWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Stroke width',
			'description' => 'Arc and band thickness in pixels. The band thins as it stretches.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'armAt' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Arm at',
			'description' => 'Pull distance in pixels that loads the send.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 48,
		],
		'maxPull' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max pull',
			'description' => 'How far the band can stretch before it stops giving.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 160,
		],
		'launchSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Launch speed',
			'description' => 'Speed the band adds on release, in pixels per second. Sets how far the pad snaps through its seat.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 2600,
		],
		'recoil' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Recoil',
			'description' => 'Bounce of the return spring. 0 stops dead.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'flight' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flight',
			'description' => 'How far the lead particle flies, in pixels. The rest scatter around that distance.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 120,
		],
		'particles' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Particles',
			'description' => 'How many particles a launch throws. Each gets a random angle, reach, size, drift, speed and delay. 1 is a single dot, 0 is none.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'The cone the burst fans across, in degrees, centred on the launch direction.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 60,
		],
		'axis' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Axis',
			'description' => 'Free pull, or one axis with a little give across it.',
			'type' => 'select',
			'options' => [
				'any' => 'Any',
				'horizontal' => 'Horizontal',
				'vertical' => 'Vertical',
			],
			'inline' => true,
			'default' => 'any',
		],
		'tapSends' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Tap sends',
			'description' => 'Whether a plain tap sends. Enter always does.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dims the pad and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accessible name',
			'description' => 'Accessible name of the button.',
			'type' => 'text',
			'default' => 'Send',
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'description' => 'Shown when the label is empty. Empty: an arrow.',
			'type' => 'icon',
		],
		'hint' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Screen reader hint',
			'type' => 'textarea',
			'default' => 'Press Enter to send, or drag away and release.',
		],
	],
	'props' => [
		'children' => [
			'kind' => 'text',
		],
		'padColor' => [
			'kind' => 'color',
		],
		'iconColor' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'wellColor' => [
			'kind' => 'color',
		],
		'bandColor' => [
			'kind' => 'color',
		],
		'size' => [
			'kind' => 'number',
		],
		'strokeWidth' => [
			'kind' => 'number',
		],
		'armAt' => [
			'kind' => 'number',
		],
		'maxPull' => [
			'kind' => 'number',
		],
		'launchSpeed' => [
			'kind' => 'number',
		],
		'recoil' => [
			'kind' => 'number',
		],
		'flight' => [
			'kind' => 'number',
		],
		'particles' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'axis' => [
			'kind' => 'select',
		],
		'tapSends' => [
			'kind' => 'bool',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'icon' => [
			'kind' => 'icon',
		],
		'hint' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'pad',
			'label' => 'Button',
			'type' => 'button',
			'selector' => '.sling-button__pad',
		],
		[
			'key' => 'face',
			'label' => 'Face',
			'type' => 'surface',
			'selector' => '.sling-button__face',
		],
		[
			'key' => 'label',
			'label' => 'Label or icon',
			'type' => 'text',
			'selector' => '.sling-button__icon',
		],
	],
];
