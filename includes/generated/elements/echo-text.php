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
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'Text rendered by the crisp front copy and every echo.',
			'type' => 'text',
			'default' => 'Motion Echo',
		],
		'echoes' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Echoes',
			'description' => 'Number of ghost copies behind the front text, up to 24.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'lag' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lag',
			'description' => 'How slowly deeper echoes catch up with the text, and how far apart they spread along the auto trail.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.24,
		],
		'offset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Offset',
			'description' => 'How far the echoes spread on entrance, how far the text leans toward the cursor and how wide the drift and click burst reach, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 36,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Direction the entrance trail settles in from.',
			'type' => 'select',
			'options' => [
				'right' => 'Right',
				'left' => 'Left',
				'up' => 'Up',
				'down' => 'Down',
				'diagonal' => 'Diagonal',
			],
			'inline' => true,
			'default' => 'right',
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'How much of its opacity each echo keeps from the one in front of it.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.72,
		],
		'blur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur',
			'description' => 'Blur on the deepest echo, in px. Echoes in between blur less.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'tint' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tint',
			'description' => 'Color blended into the echoes, stronger toward the back. Pass false for plain echoes.',
			'type' => 'color',
			'inline' => true,
		],
		'echoColors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Echo colors',
			'description' => 'Two colors the echoes fade between, from the echo nearest the text to the deepest one. Replaces the tint when set.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'color' => [
					'label' => 'Color',
					'type' => 'color',
				],
				'label' => [
					'label' => 'Name (optional)',
					'type' => 'text',
				],
			],
		],
		'echoStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Echo style',
			'description' => 'Draws the echoes as filled text or as thin outlines.',
			'type' => 'select',
			'options' => [
				'solid' => 'Solid',
				'outline' => 'Outline',
			],
			'inline' => true,
			'default' => 'solid',
		],
		'echoScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Echo scale',
			'description' => 'Size of the deepest echo relative to the text. Below 1 the trail recedes, above 1 it looms.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mode',
			'description' => 'Whether the echoes play on entrance, run the live trail, or both. "pointer" means trail only, whatever drives it.',
			'type' => 'select',
			'options' => [
				'entrance' => 'Entrance',
				'pointer' => 'Pointer',
				'both' => 'Both',
			],
			'inline' => true,
			'default' => 'both',
		],
		'trail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Trail',
			'description' => 'What drives the live trail. Pointer follows the cursor, auto drifts the echoes on a slow figure-eight whenever the cursor is away, scroll stretches them behind the text as the page scrolls.',
			'type' => 'select',
			'options' => [
				'pointer' => 'Pointer',
				'auto' => 'Auto',
				'scroll' => 'Scroll',
			],
			'inline' => true,
			'default' => 'pointer',
		],
		'clickBurst' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click burst',
			'description' => 'Clicking the text releases a burst of echoes that expand from the click point and fade.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'cursorRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor radius',
			'description' => 'Distance in px over which the cursor pulls the text to full offset. With the auto trail, the drift resumes once the cursor leaves this radius.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 320,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'How long the entrance takes to settle, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 900,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'Timing curve of the entrance.',
			'type' => 'select',
			'options' => [
				'linear' => 'Linear',
				'ease-out' => 'Ease out',
				'ease-in-out' => 'Ease in out',
				'snappy' => 'Snappy',
			],
			'inline' => true,
			'default' => 'ease-out',
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Font size of the text. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => 'clamp(3rem, 9vw, 7rem)',
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Font weight of the text. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '800',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the front copy. Follows the surrounding text color by default.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'currentColor',
			],
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'echoes' => [
			'kind' => 'number',
		],
		'lag' => [
			'kind' => 'number',
		],
		'offset' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'fade' => [
			'kind' => 'number',
		],
		'blur' => [
			'kind' => 'number',
		],
		'tint' => [
			'kind' => 'color',
		],
		'echoColors' => [
			'kind' => 'colors',
		],
		'echoStyle' => [
			'kind' => 'select',
		],
		'echoScale' => [
			'kind' => 'number',
		],
		'mode' => [
			'kind' => 'select',
		],
		'trail' => [
			'kind' => 'select',
		],
		'clickBurst' => [
			'kind' => 'bool',
		],
		'cursorRadius' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'select',
		],
		'fontSize' => [
			'kind' => 'smart',
		],
		'fontWeight' => [
			'kind' => 'smart',
		],
		'color' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'front',
			'label' => 'Front text',
			'type' => 'text',
			'selector' => '.echo-text__echo--front',
		],
		[
			'key' => 'echo',
			'label' => 'Echoes',
			'type' => 'text',
			'selector' => '.echo-text__echo:not(.echo-text__echo--front)',
		],
	],
];
