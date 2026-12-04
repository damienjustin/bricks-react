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
		'hx_strips' => 'Strips',
		'hx_image' => 'Image',
		'hx_playback' => 'Playback',
		'hx_ui' => 'UI',
		'hx_style' => 'Style',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'stripCount' => [
			'tab' => 'content',
			'group' => 'hx_strips',
			'label' => 'Strip count',
			'description' => 'Number of vertical strips the incoming slide is revealed through.',
			'type' => 'number',
			'step' => 1,
			'min' => 4,
			'max' => 24,
			'inline' => true,
			'default' => 12,
		],
		'revealDuration' => [
			'tab' => 'content',
			'group' => 'hx_strips',
			'label' => 'Reveal duration',
			'description' => 'Duration of each strip\'s clip-path wipe, in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 1.5,
			'inline' => true,
			'default' => 0.5,
		],
		'stripStagger' => [
			'tab' => 'content',
			'group' => 'hx_strips',
			'label' => 'Strip stagger',
			'description' => 'Delay between consecutive strips as they wipe in, in seconds.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.15,
			'inline' => true,
			'default' => 0.04,
		],
		'zoomFrom' => [
			'tab' => 'content',
			'group' => 'hx_image',
			'label' => 'Zoom from',
			'description' => 'Starting scale of the incoming image before it settles to 1 (Ken-Burns zoom).',
			'type' => 'number',
			'step' => 0.05,
			'min' => 1,
			'max' => 1.6,
			'inline' => true,
			'default' => 1.2,
		],
		'zoomDuration' => [
			'tab' => 'content',
			'group' => 'hx_image',
			'label' => 'Zoom duration',
			'description' => 'Duration of the image zoom settle, in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.3,
			'max' => 2,
			'inline' => true,
			'default' => 0.9,
		],
		'autoplay' => [
			'tab' => 'content',
			'group' => 'hx_playback',
			'label' => 'Autoplay',
			'description' => 'Auto-advance slides on a 5s timer. Paused while a transition is running and under reduced motion.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'showProgressBar' => [
			'tab' => 'content',
			'group' => 'hx_ui',
			'label' => 'Show progress bar',
			'description' => 'Show the thin progress bar across the top of the slider.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showCounter' => [
			'tab' => 'content',
			'group' => 'hx_ui',
			'label' => 'Show counter',
			'description' => 'Show the numeric slide counter in the bottom-right.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showControls' => [
			'tab' => 'content',
			'group' => 'hx_ui',
			'label' => 'Show controls',
			'description' => 'Enable the click-to-navigate overlay and its circular cursor (left half = previous, right half = next).',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mobNavButton' => [
			'tab' => 'content',
			'group' => 'hx_ui',
			'label' => 'Mob nav button',
			'description' => 'Show the manual previous/next buttons under the title on tablet and mobile. Requires showControls.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showClue' => [
			'tab' => 'content',
			'group' => 'hx_ui',
			'label' => 'Show clue',
			'description' => 'Show the hint pill telling the viewer to click either side to navigate.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Accent color',
			'description' => 'Color of the slide title, progress bar fill, caption text, counter, and control borders.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'slides' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Slides',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'src' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'chapter' => [
					'label' => 'Chapter',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'src' => [
						'url' => 'https://picsum.photos/seed/strip1/1600/1200',
						'external' => true,
					],
					'title' => 'Fire',
					'chapter' => 'Collection 01',
				],
				[
					'id' => 'rbb1',
					'src' => [
						'url' => 'https://picsum.photos/seed/strip2/1600/1200',
						'external' => true,
					],
					'title' => 'Allure',
					'chapter' => 'Collection 02',
				],
				[
					'id' => 'rbb2',
					'src' => [
						'url' => 'https://picsum.photos/seed/strip3/1600/1200',
						'external' => true,
					],
					'title' => 'Ember',
					'chapter' => 'Collection 03',
				],
			],
		],
		'clueText' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Clue text',
			'type' => 'textarea',
			'default' => 'Click either side and watch the next strip cut through.',
		],
		'chapterPrefix' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Chapter word',
			'description' => 'Shown with the slide number when a slide has no chapter.',
			'type' => 'text',
			'default' => 'Collection',
		],
		'iconColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Arrow color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'autoplayDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay delay (ms)',
			'type' => 'number',
			'step' => 100,
			'min' => 1000,
			'max' => 20000,
			'inline' => true,
			'default' => 5000,
		],
		'prevLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Previous button label (screen readers)',
			'type' => 'text',
			'default' => 'Previous slide',
		],
		'nextLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Next button label (screen readers)',
			'type' => 'text',
			'default' => 'Next slide',
		],
	],
	'props' => [
		'stripCount' => [
			'kind' => 'number',
		],
		'revealDuration' => [
			'kind' => 'number',
		],
		'stripStagger' => [
			'kind' => 'number',
		],
		'zoomFrom' => [
			'kind' => 'number',
		],
		'zoomDuration' => [
			'kind' => 'number',
		],
		'autoplay' => [
			'kind' => 'bool',
		],
		'showProgressBar' => [
			'kind' => 'bool',
		],
		'showCounter' => [
			'kind' => 'bool',
		],
		'showControls' => [
			'kind' => 'bool',
		],
		'mobNavButton' => [
			'kind' => 'bool',
		],
		'showClue' => [
			'kind' => 'bool',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'slides' => [
			'kind' => 'items',
			'fields' => [
				'src' => [
					'type' => 'image',
				],
				'title' => [
					'type' => 'text',
				],
				'chapter' => [
					'type' => 'text',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'src' => [
						'url' => 'https://picsum.photos/seed/strip1/1600/1200',
						'external' => true,
					],
					'title' => 'Fire',
					'chapter' => 'Collection 01',
				],
				[
					'id' => 'rbb1',
					'src' => [
						'url' => 'https://picsum.photos/seed/strip2/1600/1200',
						'external' => true,
					],
					'title' => 'Allure',
					'chapter' => 'Collection 02',
				],
				[
					'id' => 'rbb2',
					'src' => [
						'url' => 'https://picsum.photos/seed/strip3/1600/1200',
						'external' => true,
					],
					'title' => 'Ember',
					'chapter' => 'Collection 03',
				],
			],
		],
		'clueText' => [
			'kind' => 'textarea',
		],
		'chapterPrefix' => [
			'kind' => 'text',
		],
		'iconColor' => [
			'kind' => 'color',
		],
		'autoplayDelay' => [
			'kind' => 'number',
		],
		'prevLabel' => [
			'kind' => 'text',
		],
		'nextLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'chapter',
			'label' => 'Chapter',
			'type' => 'text',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'counter',
			'label' => 'Counter',
			'type' => 'text',
		],
		[
			'key' => 'clue',
			'label' => 'Clue',
			'type' => 'box',
		],
		[
			'key' => 'progress',
			'label' => 'Progress bar',
			'type' => 'surface',
		],
		[
			'key' => 'navButton',
			'label' => 'Arrow buttons (mobile)',
			'type' => 'button',
		],
		[
			'key' => 'cursor',
			'label' => 'Cursor',
			'type' => 'button',
		],
	],
];
