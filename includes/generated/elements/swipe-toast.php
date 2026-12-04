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
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'description' => 'The first line.',
			'type' => 'text',
			'default' => 'File archived',
		],
		'description' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Description',
			'description' => 'Dimmer second line, e.g. "Moved to Archive". Empty hides it.',
			'type' => 'text',
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'description' => 'An 18px icon before the text.',
			'type' => 'icon',
		],
		'actionLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Action label',
			'description' => 'A button, e.g. "Undo". Empty hides it. Its link is set under Link.',
			'type' => 'text',
		],
		'open' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Open',
			'description' => 'Flip to false to close from outside. True again re-enters.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'description' => 'The card surface, and the action text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Ink: title, description at 62% and the action fill.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'fuseColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fuse color',
			'description' => 'The burning line.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5a524',
			],
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Card width in pixels, capped at the parent when inline.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 356,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'slideMs' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Slide ms',
			'description' => 'How long the rise and the drop take.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 400,
		],
		'settleBounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Settle bounce',
			'description' => 'Overshoot of the return after an abandoned swipe. 0 stops dead.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'swipeDistance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Swipe distance',
			'description' => 'How far a slow drag must go before release dismisses. A flick always does.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Milliseconds until it closes itself. Changing it re-arms the fuse. 0 keeps it until dismissed.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 4000,
		],
		'fuse' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fuse',
			'description' => 'Which edge the line burns along. None keeps the timer but shows nothing.',
			'type' => 'select',
			'options' => [
				'bottom' => 'Bottom',
				'top' => 'Top',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'bottom',
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Hovering freezes the line and the timer.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'closeButton' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Close button',
			'description' => 'Adds a cross at the end of the row.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'inline' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Inline',
			'description' => 'In flow inside the parent instead of fixed to the bottom-right of the viewport.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'dismissible' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dismissible',
			'description' => 'Off removes the swipe and Escape.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'closeLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Close button name',
			'type' => 'text',
			'default' => 'Close',
		],
	],
	'props' => [
		'title' => [
			'kind' => 'text',
		],
		'description' => [
			'kind' => 'text',
		],
		'icon' => [
			'kind' => 'icon',
		],
		'actionLabel' => [
			'kind' => 'text',
		],
		'open' => [
			'kind' => 'bool',
		],
		'background' => [
			'kind' => 'color',
		],
		'color' => [
			'kind' => 'color',
		],
		'fuseColor' => [
			'kind' => 'color',
		],
		'width' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'slideMs' => [
			'kind' => 'number',
		],
		'settleBounce' => [
			'kind' => 'number',
		],
		'swipeDistance' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'fuse' => [
			'kind' => 'select',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
		'closeButton' => [
			'kind' => 'bool',
		],
		'inline' => [
			'kind' => 'bool',
		],
		'dismissible' => [
			'kind' => 'bool',
		],
		'closeLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Card',
			'type' => 'surface',
			'selector' => '.swipe-toast__card',
		],
		[
			'key' => 'icon',
			'label' => 'Icon',
			'type' => 'text',
			'selector' => '.swipe-toast__icon',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
			'selector' => '.swipe-toast__title',
		],
		[
			'key' => 'description',
			'label' => 'Description',
			'type' => 'text',
			'selector' => '.swipe-toast__desc',
		],
		[
			'key' => 'action',
			'label' => 'Action button',
			'type' => 'box',
			'selector' => '.swipe-toast__action',
		],
		[
			'key' => 'close',
			'label' => 'Close button',
			'type' => 'button',
			'selector' => '.swipe-toast__close',
		],
		[
			'key' => 'fuse',
			'label' => 'Fuse',
			'type' => 'surface',
			'selector' => '.swipe-toast__fuse',
		],
	],
];
