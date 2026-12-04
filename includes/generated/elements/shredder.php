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
			'description' => 'Rows to render, top to bottom. Each item needs a unique id.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
			],
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Width of the whole machine in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 340,
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Total height. The rows stack up from the slit, which sits above the fall zone at the bottom.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 460,
		],
		'inset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Inset',
			'description' => 'Horizontal inset of the rows from the edges. The slit is 6px wider than the rows on each side.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between rows in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'slitHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Slit height',
			'description' => 'Thickness of the slit. It is always a full pill.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'fallHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fall height',
			'description' => 'Height of the zone under the slit where the strips fall and fade out.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 140,
		],
		'feedSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Feed speed',
			'description' => 'Roller speed in pixels per second. The first pull is faster and eases into it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 180,
		],
		'bite' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Bite',
			'description' => 'How far a row has to be pushed into the slit before the rollers grab it, in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 18,
		],
		'autoFeed' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Auto feed',
			'description' => 'Grab the row as soon as it is pushed in far enough, even while it is still held. Off, it feeds only on release over the slit.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'stripWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Strip width',
			'description' => 'Target width of each strip in pixels. The row is cut into equal columns.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'curl' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'CURL',
			'description' => 'How much the strips curl and wave as they come out. 0 keeps them straight.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'autoAnimate' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Auto animate',
			'description' => 'Plays through the rows on its own, bottom to top, then brings them back and starts over. Keep the rows in your list while it runs; onShred still fires.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'loop' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop',
			'description' => 'Once the last row has been shredded, bring them all back. Keep the rows in your list while it is on.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'loopAfterDelete' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop after delete',
			'description' => 'After a row is shredded it comes back a moment later at a random spot, so the list never runs dry. Keep the rows in your list while it is on.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'dragTilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Drag tilt',
			'description' => 'Maximum lean in degrees while a row is dragged sideways.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'lift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lift',
			'description' => 'Scale of a row while it is held.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.02,
		],
		'slitColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Slit color',
			'description' => 'Colour of the slit.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#3f3f46',
			],
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Text colour inherited by the rows.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Rows cannot be dragged or shredded.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'surfaceColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Row color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#1f1f23',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#fafafa',
			],
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'title' => [
					'type' => 'text',
				],
				'text' => [
					'type' => 'text',
				],
				'image' => [
					'type' => 'image',
				],
			],
		],
		'width' => [
			'kind' => 'number',
		],
		'height' => [
			'kind' => 'number',
		],
		'inset' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'slitHeight' => [
			'kind' => 'number',
		],
		'fallHeight' => [
			'kind' => 'number',
		],
		'feedSpeed' => [
			'kind' => 'number',
		],
		'bite' => [
			'kind' => 'number',
		],
		'autoFeed' => [
			'kind' => 'bool',
		],
		'stripWidth' => [
			'kind' => 'number',
		],
		'curl' => [
			'kind' => 'number',
		],
		'autoAnimate' => [
			'kind' => 'bool',
		],
		'loop' => [
			'kind' => 'bool',
		],
		'loopAfterDelete' => [
			'kind' => 'bool',
		],
		'dragTilt' => [
			'kind' => 'number',
		],
		'lift' => [
			'kind' => 'number',
		],
		'slitColor' => [
			'kind' => 'color',
		],
		'color' => [
			'kind' => 'color',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'surfaceColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'row',
			'label' => 'Rows',
			'type' => 'box',
			'selector' => '.rbb-shred-row',
		],
		[
			'key' => 'title',
			'label' => 'Titles',
			'type' => 'text',
			'selector' => '.rbb-shred-row strong',
		],
		[
			'key' => 'text',
			'label' => 'Texts',
			'type' => 'text',
			'selector' => '.rbb-shred-row span',
		],
		[
			'key' => 'image',
			'label' => 'Images',
			'type' => 'box',
			'selector' => '.rbb-shred-row img',
		],
		[
			'key' => 'slit',
			'label' => 'Slit',
			'type' => 'surface',
			'selector' => '.shredder__slit',
		],
	],
];
