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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'step' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Step',
			'description' => 'Controls the current step yourself. Use it with onStepChange.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'initialStep' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Initial step',
			'description' => 'The step shown first.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'indicator' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Indicator',
			'description' => 'Style of the step indicators in the horizontal layout.',
			'type' => 'select',
			'options' => [
				'numbers' => 'Numbers',
				'dots' => 'Dots',
				'bars' => 'Bars',
			],
			'inline' => true,
			'default' => 'numbers',
		],
		'orientation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Orientation',
			'description' => 'Indicators across the top, or a rail of numbered steps beside the content.',
			'type' => 'select',
			'options' => [
				'horizontal' => 'Horizontal',
				'vertical' => 'Vertical',
			],
			'inline' => true,
			'default' => 'horizontal',
		],
		'transition' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Transition',
			'description' => 'How the content changes between steps. The height always animates.',
			'type' => 'select',
			'options' => [
				'slide' => 'Slide',
				'fade' => 'Fade',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'slide',
		],
		'linear' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Linear',
			'description' => 'Only lets the indicators jump back to steps that have been reached.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'disableStepIndicators' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disable step indicators',
			'description' => 'Stops the indicators from changing the step when clicked.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'showFooter' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show footer',
			'description' => 'Shows the Back and Continue buttons.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'backButtonText' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Back button text',
			'description' => 'Text of the Back button.',
			'type' => 'text',
			'default' => 'Back',
		],
		'nextButtonText' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Next button text',
			'description' => 'Text of the Continue button.',
			'type' => 'text',
			'default' => 'Continue',
		],
		'completeButtonText' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Complete button text',
			'description' => 'Text of the Continue button on the last step.',
			'type' => 'text',
			'default' => 'Complete',
		],
		'completedContent' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Completed content',
			'description' => 'Shown in place of the steps once the last one is completed.',
			'type' => 'textarea',
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color theme of the panel and controls.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Color of completed steps, the progress lines and the Continue button.',
			'type' => 'color',
			'inline' => true,
		],
		'frame' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Frame',
			'description' => 'Shows the frosted panel around the stepper.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the panel, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 24,
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Maximum width of the stepper. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '440',
		],
		'steps' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Steps',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'text',
				],
				'icon' => [
					'label' => 'Icon (replaces the number)',
					'type' => 'icon',
				],
				'content' => [
					'label' => 'Content',
					'type' => 'editor',
				],
			],
		],
		'stepLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Step aria label',
			'description' => 'Read before the step number.',
			'type' => 'text',
			'default' => 'Step',
		],
	],
	'props' => [
		'step' => [
			'kind' => 'number',
		],
		'initialStep' => [
			'kind' => 'number',
		],
		'indicator' => [
			'kind' => 'select',
		],
		'orientation' => [
			'kind' => 'select',
		],
		'transition' => [
			'kind' => 'select',
		],
		'linear' => [
			'kind' => 'bool',
		],
		'disableStepIndicators' => [
			'kind' => 'bool',
		],
		'showFooter' => [
			'kind' => 'bool',
		],
		'backButtonText' => [
			'kind' => 'text',
		],
		'nextButtonText' => [
			'kind' => 'text',
		],
		'completeButtonText' => [
			'kind' => 'text',
		],
		'completedContent' => [
			'kind' => 'html',
		],
		'theme' => [
			'kind' => 'select',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'frame' => [
			'kind' => 'bool',
		],
		'radius' => [
			'kind' => 'number',
		],
		'width' => [
			'kind' => 'smart',
		],
		'steps' => [
			'kind' => 'items',
			'fields' => [
				'title' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'text',
				],
				'icon' => [
					'type' => 'icon',
				],
				'content' => [
					'type' => 'editor',
				],
			],
		],
		'stepLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'frame',
			'label' => 'Frame',
			'type' => 'surface',
			'selector' => '.stepper',
		],
		[
			'key' => 'badge',
			'label' => 'Step badges',
			'type' => 'button',
			'selector' => '.stepper__badge',
		],
		[
			'key' => 'activeBadge',
			'label' => 'Current step badge',
			'type' => 'button',
			'selector' => '.stepper__badge[data-status=\'active\']',
		],
		[
			'key' => 'title',
			'label' => 'Step titles',
			'type' => 'text',
			'selector' => '.stepper__title',
		],
		[
			'key' => 'description',
			'label' => 'Step descriptions',
			'type' => 'text',
			'selector' => '.stepper__description',
		],
		[
			'key' => 'body',
			'label' => 'Content area',
			'type' => 'surface',
			'selector' => '.stepper__body',
		],
		[
			'key' => 'back',
			'label' => 'Back button',
			'type' => 'box',
			'selector' => '.stepper__button--back',
		],
		[
			'key' => 'next',
			'label' => 'Next button',
			'type' => 'box',
			'selector' => '.stepper__button--next',
		],
	],
];
