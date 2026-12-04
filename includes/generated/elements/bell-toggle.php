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
		'offLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Label',
			'description' => 'Shown at rest. Its width sets how far the pill is clipped.',
			'type' => 'text',
			'default' => 'Notify me',
		],
		'onLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Label when on',
			'description' => 'The face after the yes press. The pill reserves the width of the longer label; only the visible part changes, so neighbours never shift.',
			'type' => 'text',
			'default' => 'You\'ll be notified',
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'description' => 'Replaces the bell. Adjust Ring pivot for a glyph that hangs elsewhere.',
			'type' => 'icon',
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Accessible name',
			'description' => 'Read by screen readers instead of the label. Empty: the label.',
			'type' => 'text',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Ink at rest: label, bell and hover tint.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'description' => 'Pill fill at rest.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'onColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'On color',
			'description' => 'Ink when pressed.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#18181b',
			],
		],
		'onBackground' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'On background',
			'description' => 'Fill when pressed.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => '36, 44 or 52 pixels tall with matching type, icon and padding.',
			'type' => 'select',
			'options' => [
				'sm' => 'Sm',
				'md' => 'Md',
				'lg' => 'Lg',
			],
			'inline' => true,
			'default' => 'md',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the pill and of the clip cap.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 22,
		],
		'ringAmplitude' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ring amplitude',
			'description' => 'Degrees of the first swing. Every later swing scales from it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 17,
		],
		'ringPasses' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ring passes',
			'description' => 'Half-swings before rest. 2 is a nod, 9 a peal.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'ringDecay' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ring decay',
			'description' => 'How fast the swings die. 1 evenly, 2 the second is already small, 0.5 keeps shaking.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'ringDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ring duration',
			'description' => 'Milliseconds for the whole ring.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 820,
		],
		'ringPivot' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ring pivot',
			'description' => 'Where the icon hangs from, as a percentage of its height. 16 is the crown, 50 the centre.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'crossfadeMs' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Crossfade ms',
			'description' => 'The label and fill crossfade. Also all a keyboard toggle gets.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'revealBounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Reveal bounce',
			'description' => 'Overshoot of the unfurl. 0 is critically damped; 0.2 lets the cap pass its mark and return.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'count' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Badge count',
			'description' => 'Number shown in the badge once on (9+ above nine). 0 hides the badge.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'inline' => true,
			'default' => 0,
		],
		'badge' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Badge',
			'description' => 'Show the count on the bell while on.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'badgeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Badge color',
			'description' => 'The badge.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ef4444',
			],
		],
		'badgeTextColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Badge text color',
			'description' => 'The count on the badge.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'waves' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Waves',
			'description' => 'Sound waves leave the rim on every swing.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'clapper' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Clapper',
			'description' => 'Draw a bell with a clapper that swings a beat behind the body.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'defaultPressed' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'On at first',
			'description' => 'Initial state when uncontrolled.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dims the pill and ignores input. The state is kept.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'offLabel' => [
			'kind' => 'text',
		],
		'onLabel' => [
			'kind' => 'text',
		],
		'icon' => [
			'kind' => 'icon',
		],
		'label' => [
			'kind' => 'text',
		],
		'color' => [
			'kind' => 'color',
		],
		'background' => [
			'kind' => 'color',
		],
		'onColor' => [
			'kind' => 'color',
		],
		'onBackground' => [
			'kind' => 'color',
		],
		'size' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
		'ringAmplitude' => [
			'kind' => 'number',
		],
		'ringPasses' => [
			'kind' => 'number',
		],
		'ringDecay' => [
			'kind' => 'number',
		],
		'ringDuration' => [
			'kind' => 'number',
		],
		'ringPivot' => [
			'kind' => 'number',
		],
		'crossfadeMs' => [
			'kind' => 'number',
		],
		'revealBounce' => [
			'kind' => 'number',
		],
		'count' => [
			'kind' => 'number',
		],
		'badge' => [
			'kind' => 'bool',
		],
		'badgeColor' => [
			'kind' => 'color',
		],
		'badgeTextColor' => [
			'kind' => 'color',
		],
		'waves' => [
			'kind' => 'bool',
		],
		'clapper' => [
			'kind' => 'bool',
		],
		'defaultPressed' => [
			'kind' => 'bool',
		],
		'disabled' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
			'selector' => '.bell-toggle__button',
		],
		[
			'key' => 'bell',
			'label' => 'Bell icon',
			'type' => 'text',
			'selector' => '.bell-toggle__bell',
		],
		[
			'key' => 'offLabel',
			'label' => 'Label',
			'type' => 'text',
			'selector' => '.bell-toggle__face--off',
		],
		[
			'key' => 'onLabel',
			'label' => 'Label when on',
			'type' => 'text',
			'selector' => '.bell-toggle__face--on',
		],
		[
			'key' => 'badge',
			'label' => 'Badge',
			'type' => 'box',
			'selector' => '.bell-toggle__badge',
		],
	],
];
