<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [
		[
			'name' => 'block',
			'label' => 'Content',
			'children' => [
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'Content revealed after the media expands',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbContent' => 'Content',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'src' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Media (image)',
			'description' => 'Image or video URL shown inside the frame.',
			'type' => 'image',
		],
		'src__url' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Media (video or external URL)',
			'description' => 'Takes precedence over the image when filled. Supports dynamic data.',
			'type' => 'text',
		],
		'mediaType' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Media type',
			'description' => 'Whether the source is an image or a looping muted video.',
			'type' => 'select',
			'options' => [
				'image' => 'Image',
				'video' => 'Video',
			],
			'inline' => true,
			'default' => 'image',
		],
		'poster' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Poster',
			'description' => 'Poster frame used while a video loads.',
			'type' => 'image',
		],
		'alt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Alt text',
			'description' => 'Alt text for the image.',
			'type' => 'text',
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'description' => 'Headline held over the frame that lifts away as the media takes over.',
			'type' => 'text',
			'default' => 'Built to scale',
		],
		'scrollHint' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll hint',
			'description' => 'Small cue shown under the resting frame that fades away as soon as the scroll begins.',
			'type' => 'text',
			'default' => 'Scroll inside the frame',
		],
		'startWidth' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Start width',
			'description' => 'Frame width before expanding, as a percentage of the stage.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 42,
		],
		'startHeight' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Start height',
			'description' => 'Frame height before expanding, as a percentage of the stage.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 58,
		],
		'startRadius' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Start radius',
			'description' => 'Corner radius of the resting frame, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 24,
		],
		'endRadius' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'End radius',
			'description' => 'Corner radius once fully expanded, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'mediaZoom' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Media zoom',
			'description' => 'How far the media is zoomed in at rest. It eases back to 1 as the frame opens up.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.35,
		],
		'scrollDistance' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll distance',
			'description' => 'Scroll length of the expansion, in multiples of the stage height.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.2,
		],
		'holdDistance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hold distance',
			'description' => 'Extra scroll the frame stays pinned at full bleed before releasing.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'smoothing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smoothing',
			'description' => 'Follow time in seconds. 0 locks the frame exactly to the scrollbar.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'overlayScrim' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Overlay scrim',
			'description' => 'Strength of the gradient scrim that fades in to keep overlay content readable.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.45,
		],
		'useWindowScroll' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Use window scroll',
			'description' => 'Drive the expansion from the page scroll instead of the component’s own scroller.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'enabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Enabled',
			'description' => 'Enable or disable the expansion.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'titleTag' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title tag',
			'description' => 'Element the title renders as, for SEO and document outline.',
			'type' => 'select',
			'options' => [
				'div' => 'Div',
				'h1' => 'H1',
				'h2' => 'H2',
				'h3' => 'H3',
				'h4' => 'H4',
				'h5' => 'H5',
				'h6' => 'H6',
				'p' => 'P',
				'span' => 'Span',
			],
			'inline' => true,
			'default' => 'div',
		],
	],
	'props' => [
		'src' => [
			'kind' => 'media',
		],
		'mediaType' => [
			'kind' => 'select',
		],
		'poster' => [
			'kind' => 'image',
		],
		'alt' => [
			'kind' => 'text',
		],
		'title' => [
			'kind' => 'text',
		],
		'scrollHint' => [
			'kind' => 'text',
		],
		'startWidth' => [
			'kind' => 'number',
		],
		'startHeight' => [
			'kind' => 'number',
		],
		'startRadius' => [
			'kind' => 'number',
		],
		'endRadius' => [
			'kind' => 'number',
		],
		'mediaZoom' => [
			'kind' => 'number',
		],
		'scrollDistance' => [
			'kind' => 'number',
		],
		'holdDistance' => [
			'kind' => 'number',
		],
		'smoothing' => [
			'kind' => 'number',
		],
		'overlayScrim' => [
			'kind' => 'number',
		],
		'useWindowScroll' => [
			'kind' => 'bool',
		],
		'enabled' => [
			'kind' => 'bool',
		],
		'titleTag' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
			'selector' => '.scroll-expand__title',
		],
		[
			'key' => 'hint',
			'label' => 'Scroll hint',
			'type' => 'box',
			'selector' => '.scroll-expand__hint',
		],
		[
			'key' => 'overlay',
			'label' => 'Content overlay',
			'type' => 'surface',
			'selector' => '.scroll-expand__overlay',
		],
		[
			'key' => 'scrim',
			'label' => 'Scrim',
			'type' => 'surface',
			'selector' => '.scroll-expand__scrim',
		],
	],
];
