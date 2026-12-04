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
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'The idle action.',
			'type' => 'text',
			'default' => 'Archive',
		],
		'undoLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Undo label',
			'description' => 'The label while the fuse burns; the whole pill is the Undo button.',
			'type' => 'text',
			'default' => 'Undo',
		],
		'doneLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Done label',
			'description' => 'Shown with a check once the fuse burns out and settle is stay; announced to screen readers on arm.',
			'type' => 'text',
			'default' => 'Archived',
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'description' => 'The idle glyph; an archive icon when omitted.',
			'type' => 'icon',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Ink for labels and icons; the seam and tints derive from it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'description' => 'The pill surface.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'fuseColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fuse color',
			'description' => 'The lit line or ring.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5a524',
			],
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Height 36, 44 or 52 pixels with matching type and icons.',
			'type' => 'select',
			'options' => [
				'sm' => 'Sm',
				'md' => 'Md',
				'lg' => 'Lg',
			],
			'inline' => true,
			'default' => 'md',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in pixels; 22 is a full pill at the medium size.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 22,
		],
		'undoWindow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Undo window',
			'description' => 'How long the fuse burns and Undo stays on offer, in milliseconds.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 4000,
		],
		'fuse' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fuse',
			'description' => 'The pill rim burning down clockwise, or a line along the bottom or top edge.',
			'type' => 'select',
			'options' => [
				'outline' => 'Outline',
				'bottom' => 'Bottom',
				'top' => 'Top',
			],
			'inline' => true,
			'default' => 'outline',
		],
		'fuseThickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fuse thickness',
			'description' => 'Line height or rim stroke in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'crossfadeMs' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Crossfade ms',
			'description' => 'Blur crossfade between faces after a pointer press. Keyboard commits swap instantly.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'commitOn' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Commit on',
			'description' => 'When onCommit fires: at the press, with Undo as the revert, or only once the fuse burns out.',
			'type' => 'select',
			'options' => [
				'press' => 'Press',
				'fuseEnd' => 'Fuse end',
			],
			'inline' => true,
			'default' => 'press',
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pause on hover',
			'description' => 'Leaving and coming back with a mouse freezes the fuse until the pointer leaves again.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'settle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Settle',
			'description' => 'After the fuse ends: return to the idle face, or stay on a terminal done face until remounted.',
			'type' => 'select',
			'options' => [
				'reset' => 'Reset',
				'stay' => 'Stay',
			],
			'inline' => true,
			'default' => 'reset',
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dims the idle face and ignores presses. Undo stays available while armed.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'type' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Type',
			'description' => 'Type of the idle button.',
			'type' => 'select',
			'options' => [
				'button' => 'Button',
				'submit' => 'Submit',
				'reset' => 'Reset',
			],
			'inline' => true,
			'default' => 'button',
		],
		'undoIcon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Undo icon',
			'type' => 'icon',
		],
		'doneIcon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Done icon',
			'type' => 'icon',
		],
	],
	'props' => [
		'label' => [
			'kind' => 'text',
		],
		'undoLabel' => [
			'kind' => 'text',
		],
		'doneLabel' => [
			'kind' => 'text',
		],
		'icon' => [
			'kind' => 'icon',
		],
		'color' => [
			'kind' => 'color',
		],
		'background' => [
			'kind' => 'color',
		],
		'fuseColor' => [
			'kind' => 'color',
		],
		'size' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
		'undoWindow' => [
			'kind' => 'number',
		],
		'fuse' => [
			'kind' => 'select',
		],
		'fuseThickness' => [
			'kind' => 'number',
		],
		'crossfadeMs' => [
			'kind' => 'number',
		],
		'commitOn' => [
			'kind' => 'select',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
		'settle' => [
			'kind' => 'select',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'type' => [
			'kind' => 'select',
		],
		'undoIcon' => [
			'kind' => 'icon',
		],
		'doneIcon' => [
			'kind' => 'icon',
		],
	],
	'parts' => [
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
			'selector' => '.fuse-button__idle',
		],
		[
			'key' => 'undo',
			'label' => 'Undo button',
			'type' => 'box',
			'selector' => '.fuse-button__undo',
		],
		[
			'key' => 'done',
			'label' => 'Done state',
			'type' => 'box',
			'selector' => '.fuse-button__settled',
		],
		[
			'key' => 'icon',
			'label' => 'Icons',
			'type' => 'text',
			'selector' => '.fuse-button__icon',
		],
		[
			'key' => 'fuse',
			'label' => 'Fuse',
			'type' => 'surface',
			'selector' => '.fuse-button__fuse',
		],
	],
];
