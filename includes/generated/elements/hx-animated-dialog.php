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
		'hx_theme' => 'Theme',
		'hx_button' => 'Button',
		'hx_opening' => 'Opening',
		'hx_closing' => 'Closing',
		'hx_style' => 'Style',
		'rbbContent' => 'Content',
	],
	'controls' => [
		'theme' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Theme',
			'description' => 'Colour palette, dialog included. Its primary colour fills the main button and the hover fill.',
			'type' => 'select',
			'options' => [
				'default' => 'Default',
				'caffeine' => 'Caffeine',
				'claude' => 'Claude',
				'ghibli' => 'Ghibli',
				'spotify' => 'Spotify',
				'valorant' => 'Valorant',
				'vscode' => 'Vscode',
			],
			'inline' => true,
			'default' => 'valorant',
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'hx_theme',
			'label' => 'Mode',
			'description' => 'Light or dark version of the palette. Starts dark.',
			'type' => 'select',
			'options' => [
				'light' => 'Light',
				'dark' => 'Dark',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'rollingText' => [
			'tab' => 'content',
			'group' => 'hx_button',
			'label' => 'Rolling text',
			'description' => 'The trigger and button labels roll to a second copy on hover.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'fillOnHover' => [
			'tab' => 'content',
			'group' => 'hx_button',
			'label' => 'Fill on hover',
			'description' => 'Buttons fill with colour from the edge on hover.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'originFromTrigger' => [
			'tab' => 'content',
			'group' => 'hx_opening',
			'label' => 'Origin from trigger',
			'description' => 'The dialog grows out of the button that opened it instead of the centre.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'elastic' => [
			'tab' => 'content',
			'group' => 'hx_opening',
			'label' => 'Elastic',
			'description' => 'The dialog springs in with a slight overshoot.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_opening',
			'label' => 'Duration',
			'description' => 'How long the open animation takes, in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 1,
			'inline' => true,
			'default' => 0.4,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'hx_opening',
			'label' => 'Bounce',
			'description' => 'How much the dialog overshoots and settles. 0 is no bounce.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 0.6,
			'inline' => true,
			'default' => 0.2,
		],
		'fadeContent' => [
			'tab' => 'content',
			'group' => 'hx_opening',
			'label' => 'Fade content',
			'description' => 'Fades the dialog contents in as it opens.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'scaleContent' => [
			'tab' => 'content',
			'group' => 'hx_opening',
			'label' => 'Scale content',
			'description' => 'Scales the dialog contents up with the dialog.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'exitAnimation' => [
			'tab' => 'content',
			'group' => 'hx_closing',
			'label' => 'Exit animation',
			'description' => 'How the dialog leaves: fades, drops down, or shrinks.',
			'type' => 'select',
			'options' => [
				'fade' => 'Fade',
				'drop' => 'Drop',
				'shrink' => 'Shrink',
			],
			'inline' => true,
			'default' => 'fade',
		],
		'fadeContentOut' => [
			'tab' => 'content',
			'group' => 'hx_closing',
			'label' => 'Fade content out',
			'description' => 'Fades the contents out when the dialog closes.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'dismissible' => [
			'tab' => 'content',
			'group' => 'hx_closing',
			'label' => 'Click outside closes',
			'description' => 'Clicking outside the dialog closes it. When off, the dialog shakes instead if Shake when blocked is on.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'shakeOnBlock' => [
			'tab' => 'content',
			'group' => 'hx_closing',
			'label' => 'Shake when blocked',
			'description' => 'The dialog shakes when you click outside and it can\'t close.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'backdrop' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Backdrop',
			'description' => 'What sits behind the dialog: nothing, a dim layer, or a blur.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'dim' => 'Dim',
				'blur' => 'Blur',
			],
			'inline' => true,
			'default' => 'blur',
		],
		'rounded' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Roundness',
			'description' => 'Corner radius of the dialog.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'sm' => 'sm',
				'md' => 'md',
				'lg' => 'lg',
				'xl' => 'xl',
				'2xl' => '2xl',
				'3xl' => '3xl',
			],
			'inline' => true,
			'default' => 'md',
		],
		'labelTrigger' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button text',
			'type' => 'text',
			'default' => 'Pause subscription',
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Dialog title',
			'type' => 'text',
			'default' => 'Pause your subscription?',
		],
		'description' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Dialog text',
			'type' => 'textarea',
			'default' => 'We\'ll skip your next two boxes. You can resume any time before Thursday noon and your next delivery goes out as usual.',
		],
		'image' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Dialog image',
			'description' => 'Shown above the title.',
			'type' => 'image',
		],
		'imageAlt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image alt text',
			'type' => 'text',
		],
		'buttons' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Dialog buttons',
			'description' => 'Each button closes the dialog, then opens its link if it has one.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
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
			],
			'default' => [
				[
					'id' => 'rbb0',
					'label' => 'Keep it',
				],
				[
					'id' => 'rbb1',
					'label' => 'Pause',
				],
			],
		],
		'labelClose' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Close button label (screen readers)',
			'type' => 'text',
			'default' => 'Close',
		],
		'textTip' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Note under the button',
			'description' => 'Hidden on small screens.',
			'type' => 'textarea',
			'default' => 'Tip: turn off "Click outside closes", then click the backdrop.',
		],
		'contentHidden' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Hide',
			'description' => 'Pieces left out of the design.',
			'type' => 'select',
			'options' => [
				'title' => 'Dialog title',
				'text' => 'Dialog text',
				'close' => 'Close button (cross)',
				'tip' => 'Note under the button',
			],
			'inline' => false,
			'multiple' => true,
		],
	],
	'props' => [
		'theme' => [
			'kind' => 'select',
		],
		'mode' => [
			'kind' => 'select',
		],
		'rollingText' => [
			'kind' => 'bool',
		],
		'fillOnHover' => [
			'kind' => 'bool',
		],
		'originFromTrigger' => [
			'kind' => 'bool',
		],
		'elastic' => [
			'kind' => 'bool',
		],
		'duration' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'fadeContent' => [
			'kind' => 'bool',
		],
		'scaleContent' => [
			'kind' => 'bool',
		],
		'exitAnimation' => [
			'kind' => 'select',
		],
		'fadeContentOut' => [
			'kind' => 'bool',
		],
		'dismissible' => [
			'kind' => 'bool',
		],
		'shakeOnBlock' => [
			'kind' => 'bool',
		],
		'backdrop' => [
			'kind' => 'select',
		],
		'rounded' => [
			'kind' => 'select',
		],
		'labelTrigger' => [
			'kind' => 'text',
		],
		'title' => [
			'kind' => 'text',
		],
		'description' => [
			'kind' => 'textarea',
		],
		'image' => [
			'kind' => 'image',
		],
		'imageAlt' => [
			'kind' => 'text',
		],
		'buttons' => [
			'kind' => 'items',
			'fields' => [
				'label' => [
					'type' => 'text',
				],
				'link' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'label' => 'Keep it',
				],
				[
					'id' => 'rbb1',
					'label' => 'Pause',
				],
			],
		],
		'labelClose' => [
			'kind' => 'text',
		],
		'textTip' => [
			'kind' => 'text',
		],
		'contentHidden' => [
			'kind' => 'select',
			'multiple' => true,
		],
	],
	'parts' => [
		[
			'key' => 'trigger',
			'label' => 'Button',
			'type' => 'box',
		],
		[
			'key' => 'overlay',
			'label' => 'Backdrop',
			'type' => 'surface',
		],
		[
			'key' => 'dialog',
			'label' => 'Dialog',
			'type' => 'surface',
		],
		[
			'key' => 'image',
			'label' => 'Dialog image',
			'type' => 'surface',
		],
		[
			'key' => 'title',
			'label' => 'Dialog title',
			'type' => 'text',
		],
		[
			'key' => 'text',
			'label' => 'Dialog text',
			'type' => 'text',
		],
		[
			'key' => 'footer',
			'label' => 'Dialog footer',
			'type' => 'surface',
		],
		[
			'key' => 'buttons',
			'label' => 'Dialog buttons',
			'type' => 'box',
		],
		[
			'key' => 'close',
			'label' => 'Close button',
			'type' => 'button',
		],
		[
			'key' => 'tip',
			'label' => 'Note',
			'type' => 'text',
		],
	],
];
