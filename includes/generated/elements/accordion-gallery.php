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
			'description' => 'The panels to render. Each needs an image, and optionally a label, link and alt text.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'link' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'newTab' => [
					'label' => 'Open in new tab',
					'type' => 'checkbox',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
			],
		],
		'defaultIndex' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default index',
			'description' => 'Index of the panel that is expanded on load, so the gallery never looks dead.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 2,
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Colour of the caption accent bar and the focus ring.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'overlayColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Overlay color',
			'description' => 'Colour used for the bottom legibility gradient and the dimming of collapsed panels.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#060010',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Colour of the caption text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'grayscale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grayscale',
			'description' => 'Desaturate collapsed panels and restore full colour on the expanded one.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showLabels' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show labels',
			'description' => 'Whether captions reveal on the expanded panel.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Duration of the expand / collapse transition in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'GSAP easing used for every transition.',
			'type' => 'text',
			'default' => 'power3.out',
		],
		'parallax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax',
			'description' => 'Strength of the internal image drift as panels resize (0 disables it).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Degrees of 3D rotation applied to collapsed panels, easing to flat on the open one.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Delay between the caption bar and text reveal, in seconds.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.06,
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'How a panel expands on pointer devices. Focus and tap always expand too.',
			'type' => 'select',
			'options' => [
				'hover' => 'Hover',
				'click' => 'Click',
			],
			'inline' => true,
			'default' => 'hover',
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Height of the row in pixels (width of the column when vertical).',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 460,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Gap between panels in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of each panel in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'expandRatio' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Expand ratio',
			'description' => 'Fraction of the row the expanded panel occupies (0.2 – 0.9).',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.52,
		],
		'orientation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Orientation',
			'description' => 'Lay the accordion out as a row or a column.',
			'type' => 'select',
			'options' => [
				'horizontal' => 'Horizontal',
				'vertical' => 'Vertical',
			],
			'inline' => true,
			'default' => 'horizontal',
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Aria label',
			'type' => 'text',
			'default' => 'Image accordion gallery',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'image' => [
					'type' => 'image',
				],
				'label' => [
					'type' => 'text',
				],
				'link' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
				'alt' => [
					'type' => 'text',
				],
			],
		],
		'defaultIndex' => [
			'kind' => 'number',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'overlayColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'grayscale' => [
			'kind' => 'bool',
		],
		'showLabels' => [
			'kind' => 'bool',
		],
		'duration' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'text',
		],
		'parallax' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'height' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'expandRatio' => [
			'kind' => 'number',
		],
		'orientation' => [
			'kind' => 'select',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'panel',
			'label' => 'Panels',
			'type' => 'surface',
			'selector' => '.ag-panel',
		],
		[
			'key' => 'activePanel',
			'label' => 'Open panel',
			'type' => 'surface',
			'selector' => '.ag-panel--active',
		],
		[
			'key' => 'overlay',
			'label' => 'Panel shade',
			'type' => 'surface',
			'selector' => '.ag-panel__overlay',
		],
		[
			'key' => 'caption',
			'label' => 'Caption',
			'type' => 'box',
			'selector' => '.ag-panel__label',
		],
		[
			'key' => 'bar',
			'label' => 'Caption bar',
			'type' => 'surface',
			'selector' => '.ag-panel__bar',
		],
		[
			'key' => 'label',
			'label' => 'Caption text',
			'type' => 'text',
			'selector' => '.ag-panel__text',
		],
	],
];
