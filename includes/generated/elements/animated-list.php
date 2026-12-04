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
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'The rows to show. Strings become plain rows. Objects can add an icon or image, a description and a label on the right.',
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
				'meta' => [
					'label' => 'Meta',
					'type' => 'text',
				],
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
				'link' => [
					'label' => 'Link (opened when chosen)',
					'type' => 'link',
				],
				'newTab' => [
					'label' => 'Open in new tab',
					'type' => 'checkbox',
				],
			],
		],
		'initialSelectedIndex' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Initial selected index',
			'description' => 'Which row starts selected. Use -1 for none.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => -1,
		],
		'selectOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Select on hover',
			'description' => 'Moves the selection to the row under the cursor.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'enableArrowNavigation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Enable arrow navigation',
			'description' => 'Arrow keys, Home and End move the selection while the list is hovered or focused.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Wraps keyboard navigation from the last row back to the first.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'animation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation',
			'description' => 'How rows animate in as they scroll into view.',
			'type' => 'select',
			'options' => [
				'pop' => 'Pop',
				'slide' => 'Slide',
				'fade' => 'Fade',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'pop',
		],
		'animateOnce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animate once',
			'description' => 'Animates each row only the first time it appears.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Delay between rows when the list first appears, in seconds.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'showGradients' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show gradients',
			'description' => 'Fades rows out at the top and bottom edges while there is more to scroll.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'fadeSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade size',
			'description' => 'Height of the edge fades, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 56,
		],
		'displayScrollbar' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Display scrollbar',
			'description' => 'Shows a thin scrollbar when the list overflows.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'frame' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Frame',
			'description' => 'Shows the frosted panel around the list.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color theme of the panel and rows.',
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
			'description' => 'Color of the selection outline. Uses a soft tint of the text color when not set.',
			'type' => 'color',
			'inline' => true,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the rows, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between rows, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Maximum width of the list. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '420',
		],
		'maxHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Max height',
			'description' => 'Height at which the list starts to scroll. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '440',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'title' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'text',
				],
				'meta' => [
					'type' => 'text',
				],
				'image' => [
					'type' => 'image',
				],
				'icon' => [
					'type' => 'icon',
				],
				'link' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
			],
		],
		'initialSelectedIndex' => [
			'kind' => 'number',
		],
		'selectOnHover' => [
			'kind' => 'bool',
		],
		'enableArrowNavigation' => [
			'kind' => 'bool',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'animation' => [
			'kind' => 'select',
		],
		'animateOnce' => [
			'kind' => 'bool',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'showGradients' => [
			'kind' => 'bool',
		],
		'fadeSize' => [
			'kind' => 'number',
		],
		'displayScrollbar' => [
			'kind' => 'bool',
		],
		'frame' => [
			'kind' => 'bool',
		],
		'theme' => [
			'kind' => 'select',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'radius' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'width' => [
			'kind' => 'smart',
		],
		'maxHeight' => [
			'kind' => 'smart',
		],
	],
	'parts' => [
		[
			'key' => 'list',
			'label' => 'List frame',
			'type' => 'surface',
			'selector' => '.animated-list',
		],
		[
			'key' => 'item',
			'label' => 'Items',
			'type' => 'box',
			'selector' => '.animated-list__item',
		],
		[
			'key' => 'selected',
			'label' => 'Selected item',
			'type' => 'box',
			'selector' => '.animated-list__item[data-selected]',
		],
		[
			'key' => 'lead',
			'label' => 'Icons and images',
			'type' => 'button',
			'selector' => '.animated-list__lead',
		],
		[
			'key' => 'title',
			'label' => 'Titles',
			'type' => 'text',
			'selector' => '.animated-list__title',
		],
		[
			'key' => 'description',
			'label' => 'Descriptions',
			'type' => 'text',
			'selector' => '.animated-list__description',
		],
		[
			'key' => 'meta',
			'label' => 'Meta texts',
			'type' => 'text',
			'selector' => '.animated-list__meta',
		],
	],
];
