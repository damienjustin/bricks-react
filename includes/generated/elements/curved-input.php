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
		'value' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Value',
			'description' => 'Controlled value; leave undefined for uncontrolled usage.',
			'type' => 'text',
		],
		'defaultValue' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default value',
			'description' => 'Initial value when the input is uncontrolled.',
			'type' => 'text',
		],
		'placeholder' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Placeholder',
			'description' => 'Placeholder text rendered along the curve when empty.',
			'type' => 'text',
			'default' => 'Enter your email',
		],
		'buttonText' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Button text',
			'description' => 'Label of the curved submit button.',
			'type' => 'text',
			'default' => 'Get Started',
		],
		'type' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Type',
			'description' => 'Semantic input type; email/number map to the matching mobile keyboard.',
			'type' => 'text',
			'default' => 'email',
		],
		'name' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Name',
			'description' => 'Name attribute forwarded to the underlying input.',
			'type' => 'text',
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aria label',
			'description' => 'Accessible label; falls back to the placeholder.',
			'type' => 'text',
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color preset; any explicit color prop overrides its theme value.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Width of the input bar (pixels or any CSS width value, e.g. "100%"). Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '450',
		],
		'bend' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bend',
			'description' => 'How many pixels the center of the bar arches above its ends; negative bends downward, 0 is flat.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 28,
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Thickness of the input bar in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 64,
		],
		'cornerRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Corner radius',
			'description' => 'Corner rounding of the bar; the button rounds proportionally.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 18,
		],
		'borderWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border width',
			'description' => 'Outline stroke width in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Font size of the curved text and button label.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Fill color of the input bar; overrides the theme.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#1b1722',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Color of the typed text and caret; overrides the theme.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'placeholderColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Placeholder color',
			'description' => 'Color of the placeholder text; overrides the theme.',
			'type' => 'color',
			'inline' => true,
		],
		'borderColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border color',
			'description' => 'Color of the outline stroke; overrides the theme.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#392e4e',
			],
		],
		'buttonColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Button color',
			'description' => 'Fill of the submit button, the focus ring and the default icon chip; overrides the theme.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a855f7',
			],
		],
		'buttonTextColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Button text color',
			'description' => 'Color of the button label; overrides the theme.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'iconColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Icon color',
			'description' => 'Fill of the icon chip; defaults to the button color.',
			'type' => 'color',
			'inline' => true,
		],
		'shadowSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow size',
			'description' => 'Size of the soft drop shadow under the bar.',
			'type' => 'select',
			'options' => [
				'sm' => 'Sm',
				'md' => 'Md',
				'lg' => 'Lg',
			],
			'inline' => true,
			'default' => 'md',
		],
		'shadowColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow color',
			'description' => 'Tint of the drop shadow; overrides the theme.',
			'type' => 'color',
			'inline' => true,
		],
		'showButton' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show button',
			'description' => 'Render the curved submit button.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showIcon' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show icon',
			'description' => 'Render the leading icon chip.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'description' => 'Custom SVG content for the icon, centered at the origin; replaces the default envelope chip.',
			'type' => 'icon',
		],
	],
	'props' => [
		'value' => [
			'kind' => 'text',
		],
		'defaultValue' => [
			'kind' => 'text',
		],
		'placeholder' => [
			'kind' => 'text',
		],
		'buttonText' => [
			'kind' => 'text',
		],
		'type' => [
			'kind' => 'text',
		],
		'name' => [
			'kind' => 'text',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
		'theme' => [
			'kind' => 'select',
		],
		'width' => [
			'kind' => 'smart',
		],
		'bend' => [
			'kind' => 'number',
		],
		'height' => [
			'kind' => 'number',
		],
		'cornerRadius' => [
			'kind' => 'number',
		],
		'borderWidth' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'placeholderColor' => [
			'kind' => 'color',
		],
		'borderColor' => [
			'kind' => 'color',
		],
		'buttonColor' => [
			'kind' => 'color',
		],
		'buttonTextColor' => [
			'kind' => 'color',
		],
		'iconColor' => [
			'kind' => 'color',
		],
		'shadowSize' => [
			'kind' => 'select',
		],
		'shadowColor' => [
			'kind' => 'color',
		],
		'showButton' => [
			'kind' => 'bool',
		],
		'showIcon' => [
			'kind' => 'bool',
		],
		'icon' => [
			'kind' => 'icon',
		],
	],
];
