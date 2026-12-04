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
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'The words beside the box; the strike-through is exactly their width.',
			'type' => 'text',
			'default' => 'Ship the build',
		],
		'defaultChecked' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Checked at first',
			'description' => 'Initial state when uncontrolled.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dims the row and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Ink: the label, the ring, the rule and the focus outline.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'fillColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fill color',
			'description' => 'The fill that swells out of the box centre.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'checkColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Check color',
			'description' => 'Stroke of the tick drawn over the fill.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#0b0b0f',
			],
		],
		'boxSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Box size',
			'description' => 'Box side in pixels; ring, gap and row height derive from it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 28,
		],
		'boxRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Box radius',
			'description' => 'Box corner radius in pixels; half the size makes a circle.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 9,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Label size in pixels; the rule thickness derives from it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 18,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How far the fill swells past full. 0 arrives dead, 0.5 rebounds twice.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'strikeLag' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Strike lag',
			'description' => 'Where on the spring the rule starts: 0 wipes with the fill, 0.4 waits for the tick.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.12,
		],
		'doneOpacity' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Done opacity',
			'description' => 'How much ink the words keep once checked.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.42,
		],
		'strike' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Strike',
			'description' => 'Where the strike-through wipes from, or no rule at all.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'center' => 'Center',
				'right' => 'Right',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'left',
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accessible name',
			'description' => 'Read by screen readers. Empty: the label.',
			'type' => 'text',
		],
	],
	'props' => [
		'label' => [
			'kind' => 'text',
		],
		'defaultChecked' => [
			'kind' => 'bool',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'color' => [
			'kind' => 'color',
		],
		'fillColor' => [
			'kind' => 'color',
		],
		'checkColor' => [
			'kind' => 'color',
		],
		'boxSize' => [
			'kind' => 'number',
		],
		'boxRadius' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'strikeLag' => [
			'kind' => 'number',
		],
		'doneOpacity' => [
			'kind' => 'number',
		],
		'strike' => [
			'kind' => 'select',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'box',
			'label' => 'Box',
			'type' => 'button',
			'selector' => '.spring-check__box',
		],
		[
			'key' => 'tick',
			'label' => 'Tick',
			'type' => 'text',
			'selector' => '.spring-check__tick',
		],
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
			'selector' => '.spring-check__label',
		],
		[
			'key' => 'strike',
			'label' => 'Strike line',
			'type' => 'surface',
			'selector' => '.spring-check__rule',
		],
	],
];
