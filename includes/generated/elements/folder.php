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
			'description' => 'What the folder holds, up to 6. Each item can be a string, { title, description }, { image, title, alt }, { content } or a React element.',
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
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
			],
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mode',
			'description' => 'flap stands the folder up and drops the front flap open. book lays it flat and swings the cover over like a book.',
			'type' => 'select',
			'options' => [
				'flap' => 'Flap',
				'book' => 'Book',
			],
			'inline' => true,
			'default' => 'flap',
		],
		'variant' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Variant',
			'description' => 'Material of the folder. glass turns the front into refracting glass that shows the pages inside.',
			'type' => 'select',
			'options' => [
				'solid' => 'Solid',
				'glass' => 'Glass',
				'matte' => 'Matte',
			],
			'inline' => true,
			'default' => 'solid',
		],
		'layout' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Layout',
			'description' => 'How the items are laid out once the folder is open.',
			'type' => 'select',
			'options' => [
				'spread' => 'Spread',
				'stack' => 'Stack',
				'row' => 'Row',
			],
			'inline' => true,
			'default' => 'spread',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the folder. Shades are derived from it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#3d8bff',
			],
		],
		'paperColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Paper color',
			'description' => 'Color of the pages.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Text on the tab. The tab grows to fit it.',
			'type' => 'text',
			'default' => 'Projects',
		],
		'tabPosition' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Tab position',
			'description' => 'Where the tab sits along the top edge.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'center' => 'Center',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'right',
		],
		'openOn' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Open on',
			'description' => 'Opens the folder on click, or while the cursor is over it.',
			'type' => 'select',
			'options' => [
				'click' => 'Click',
				'hover' => 'Hover',
			],
			'inline' => true,
			'default' => 'click',
		],
		'defaultOpen' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default open',
			'description' => 'Starts the folder open.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Lets people drag items out of the folder, leave them anywhere and drop them back in.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'zoomOnClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Zoom on click',
			'description' => 'Clicking an item brings it up close. Click it again, press Escape or click away to put it back.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'peek' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Peek',
			'description' => 'Teases the items out on hover. In flap mode the page under the cursor rises highest.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Plays an entrance when the folder scrolls into view: the pages drop in and the folder closes over them.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Scale of the whole folder.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.3,
		],
		'frost' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Frost',
			'description' => 'How much the glass front blurs what is behind it, from 0 for clear glass to 1. Used by the glass variant.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'How much the folder tilts toward the cursor, from 0 to 1.5.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of every animation.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How much the flap, cover and pages overshoot as they settle, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'closeOnOutsideClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Close on outside click',
			'description' => 'Closes the folder on a click outside it or on Escape.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Tunes the shadows for dark or light pages.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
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
				'image' => [
					'type' => 'image',
				],
				'alt' => [
					'type' => 'text',
				],
			],
		],
		'mode' => [
			'kind' => 'select',
		],
		'variant' => [
			'kind' => 'select',
		],
		'layout' => [
			'kind' => 'select',
		],
		'color' => [
			'kind' => 'color',
		],
		'paperColor' => [
			'kind' => 'color',
		],
		'label' => [
			'kind' => 'text',
		],
		'tabPosition' => [
			'kind' => 'select',
		],
		'openOn' => [
			'kind' => 'select',
		],
		'defaultOpen' => [
			'kind' => 'bool',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'zoomOnClick' => [
			'kind' => 'bool',
		],
		'peek' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'size' => [
			'kind' => 'number',
		],
		'frost' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'closeOnOutsideClick' => [
			'kind' => 'bool',
		],
		'theme' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'label',
			'label' => 'Tab label',
			'type' => 'text',
			'selector' => '.folder-tab-text',
		],
		[
			'key' => 'doc',
			'label' => 'Documents',
			'type' => 'surface',
			'selector' => '.folder-doc',
		],
		[
			'key' => 'docTitle',
			'label' => 'Document titles',
			'type' => 'text',
			'selector' => '.folder-doc-title',
		],
		[
			'key' => 'docText',
			'label' => 'Document texts',
			'type' => 'text',
			'selector' => '.folder-doc-text',
		],
		[
			'key' => 'photo',
			'label' => 'Photos',
			'type' => 'box',
			'selector' => '.folder-photo',
		],
	],
];
