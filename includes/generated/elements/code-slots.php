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
		'length' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Length',
			'description' => 'Number of slots.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'value' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Value',
			'description' => 'Controlled code. Digits that arrive from outside land with the cascade; digits removed drain.',
			'type' => 'text',
		],
		'defaultValue' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default value',
			'description' => 'Uncontrolled initial code, rendered already landed.',
			'type' => 'text',
		],
		'status' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Status',
			'description' => 'error drains the slots last to first under the danger tint and clears the code; success merges the fills into one wash and locks the input.',
			'type' => 'select',
			'options' => [
				'idle' => 'Idle',
				'error' => 'Error',
				'success' => 'Success',
			],
			'inline' => true,
			'default' => 'idle',
		],
		'mask' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Mask',
			'description' => 'Shows a dot instead of each digit.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'caret' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Caret',
			'description' => 'Shows the blinking caret in the active slot.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Fades the row and ignores input.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'autoFocus' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Auto focus',
			'description' => 'Focuses the input on mount.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Fill of a landed digit, the active ring and the success wash.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'inkColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ink color',
			'description' => 'Caret, and the tint of the active slot.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'slotColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Slot color',
			'description' => 'Surface of an empty slot.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'digitColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Digit color',
			'description' => 'Digit colour on the fill.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#18181b',
			],
		],
		'dangerColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Danger color',
			'description' => 'Ring and fill colour while status is error.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff3b30',
			],
		],
		'slotSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Slot size',
			'description' => 'Slot width in pixels. Height and digit size follow it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 44,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between slots in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in pixels, capped at half the slot size.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'Spring overshoot of the landing fill. 0 is critically damped.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'settle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Settle',
			'description' => 'Seconds a digit takes to land or drain.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'rise' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rise',
			'description' => 'Pixels a digit rises into place. 0 fades only.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'cascade' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Cascade',
			'description' => 'Milliseconds between slots when several land at once or drain on reject.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 20,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accessible name',
			'description' => 'Accessible name of the input.',
			'type' => 'text',
			'default' => 'One-time code',
		],
		'successLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Success announcement',
			'description' => 'Read by screen readers once the code is accepted.',
			'type' => 'text',
			'default' => 'Code accepted',
		],
		'progressLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Progress announcement',
			'description' => 'Read by screen readers while typing. {count} and {length} are replaced.',
			'type' => 'text',
			'default' => '{count} of {length} digits entered',
		],
	],
	'props' => [
		'length' => [
			'kind' => 'number',
		],
		'value' => [
			'kind' => 'text',
		],
		'defaultValue' => [
			'kind' => 'text',
		],
		'status' => [
			'kind' => 'select',
		],
		'mask' => [
			'kind' => 'bool',
		],
		'caret' => [
			'kind' => 'bool',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'autoFocus' => [
			'kind' => 'bool',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'inkColor' => [
			'kind' => 'color',
		],
		'slotColor' => [
			'kind' => 'color',
		],
		'digitColor' => [
			'kind' => 'color',
		],
		'dangerColor' => [
			'kind' => 'color',
		],
		'slotSize' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'settle' => [
			'kind' => 'number',
		],
		'rise' => [
			'kind' => 'number',
		],
		'cascade' => [
			'kind' => 'number',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'successLabel' => [
			'kind' => 'text',
		],
		'progressLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'slot',
			'label' => 'Slots',
			'type' => 'box',
			'selector' => '.code-slots__slot',
		],
		[
			'key' => 'digit',
			'label' => 'Digits',
			'type' => 'text',
			'selector' => '.code-slots__digit',
		],
		[
			'key' => 'fill',
			'label' => 'Filled slot',
			'type' => 'surface',
			'selector' => '.code-slots__fill',
		],
		[
			'key' => 'caret',
			'label' => 'Caret',
			'type' => 'surface',
			'selector' => '.code-slots__caret-line',
		],
		[
			'key' => 'check',
			'label' => 'Success check',
			'type' => 'text',
			'selector' => '.code-slots__check',
		],
	],
];
