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
		'frontImage' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Front image',
			'description' => 'Image URL printed on the front of the card. Any size or aspect works.',
			'type' => 'image',
		],
		'backImage' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Back image',
			'description' => 'Image URL printed on the back. Falls back to frontImage, then to a blank card.',
			'type' => 'image',
		],
		'imageFit' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image fit',
			'description' => 'How the images fit the card. Cover fills and crops, contain fits inside on the card color.',
			'type' => 'select',
			'options' => [
				'cover' => 'Cover',
				'contain' => 'Contain',
			],
			'inline' => true,
			'default' => 'cover',
		],
		'cardColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card color',
			'description' => 'Color of the card itself, shown when there is no image and around contained images.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'orientation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Orientation',
			'description' => 'Whether the card hangs tall or wide.',
			'type' => 'select',
			'options' => [
				'portrait' => 'Portrait',
				'landscape' => 'Landscape',
			],
			'inline' => true,
			'default' => 'portrait',
		],
		'finish' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Finish',
			'description' => 'Surface of the card. Holographic adds a sparkling foil whose colors shift as the card turns, metallic a brushed sheen.',
			'type' => 'select',
			'options' => [
				'glossy' => 'Glossy',
				'matte' => 'Matte',
				'holographic' => 'Holographic',
				'metallic' => 'Metallic',
			],
			'inline' => true,
			'default' => 'glossy',
		],
		'cornerRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Corner radius',
			'description' => 'Roundness of the card corners, from 0 for square to 1 for very round.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Height of the card as a fraction of the container height.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'anchor' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Anchor',
			'description' => 'Where the band hangs from along the top edge of the container.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'center' => 'Center',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'center',
		],
		'strapLength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Strap length',
			'description' => 'How far below the top edge the card hangs, from 0 for a short band to 1 for a long one.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'strapImage' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Strap image',
			'description' => 'Image URL printed along the band. A wide image repeats along its length, with its height spanning the band width.',
			'type' => 'image',
		],
		'strapColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Strap color',
			'description' => 'Color of the band when there is no strap image.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'strapWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Strap width',
			'description' => 'Width of the band relative to its default, from 0.4 to 2.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.65,
		],
		'metal' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Metal',
			'description' => 'Finish of the clamp and the ring that holds the card.',
			'type' => 'select',
			'options' => [
				'graphite' => 'Graphite',
				'silver' => 'Silver',
				'gold' => 'Gold',
			],
			'inline' => true,
			'default' => 'silver',
		],
		'gravity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Gravity',
			'description' => 'How strongly the card falls. Lower values float and swing slowly, 0 turns gravity off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'damping' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Damping',
			'description' => 'How quickly the swinging dies down, from 0 for a long sway to 1 for a quick settle.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'elasticity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Elasticity',
			'description' => 'How hard the band snaps the card back after it is stretched and released.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'breeze' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Breeze',
			'description' => 'A gentle, ever-changing wind that keeps the card moving when nobody touches it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Lets visitors drag, stretch and throw the card, and click it to flip it over.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'On mount the card drops in from the side and swings into place.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'frontImage' => [
			'kind' => 'image',
		],
		'backImage' => [
			'kind' => 'image',
		],
		'imageFit' => [
			'kind' => 'select',
		],
		'cardColor' => [
			'kind' => 'color',
		],
		'orientation' => [
			'kind' => 'select',
		],
		'finish' => [
			'kind' => 'select',
		],
		'cornerRadius' => [
			'kind' => 'number',
		],
		'size' => [
			'kind' => 'number',
		],
		'anchor' => [
			'kind' => 'select',
		],
		'strapLength' => [
			'kind' => 'number',
		],
		'strapImage' => [
			'kind' => 'image',
		],
		'strapColor' => [
			'kind' => 'color',
		],
		'strapWidth' => [
			'kind' => 'number',
		],
		'metal' => [
			'kind' => 'select',
		],
		'gravity' => [
			'kind' => 'number',
		],
		'damping' => [
			'kind' => 'number',
		],
		'elasticity' => [
			'kind' => 'number',
		],
		'breeze' => [
			'kind' => 'number',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
	],
];
