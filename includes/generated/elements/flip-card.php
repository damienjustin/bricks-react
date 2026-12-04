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
			'label' => 'Front',
			'children' => [
				[
					'name' => 'heading',
					'settings' => [
						'text' => 'Front',
						'tag' => 'h3',
					],
				],
			],
		],
		[
			'name' => 'block',
			'label' => 'Back',
			'children' => [
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'Back side',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'front' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Front',
			'description' => 'Content of the front face.',
			'type' => 'textarea',
		],
		'back' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Back',
			'description' => 'Content of the back face.',
			'type' => 'textarea',
		],
		'defaultFlipped' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Show the back at first',
			'description' => 'Start on the back face.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'axis' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Axis',
			'description' => 'y turns the card sideways and drags horizontally. x turns it over the top and drags vertically.',
			'type' => 'select',
			'options' => [
				'x' => 'X',
				'y' => 'Y',
			],
			'inline' => true,
			'default' => 'y',
		],
		'flipOnClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Flip on click',
			'description' => 'A press without movement flips the card.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'draggable' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Draggable',
			'description' => 'Drag to turn the card by hand. On release it springs to the nearest face, carrying the flick velocity.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'dragDistance' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Drag distance',
			'description' => 'Pixels of drag for a half turn. 0 uses the card width, or its height on the x axis.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'The card leans toward the cursor on hover.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'tiltMax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt max',
			'description' => 'Largest tilt angle in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'glare' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glare',
			'description' => 'A soft sheen that follows the cursor.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'glareOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glare opacity',
			'description' => 'Strength of the sheen at its centre.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.22,
		],
		'hoverScale' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover scale',
			'description' => 'Lift while hovered or held.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.03,
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Perspective',
			'description' => 'Viewing distance in px. Smaller is more dramatic.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1100,
		],
		'stiffness' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stiffness',
			'description' => 'Stiffness of the flip spring.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 170,
		],
		'damping' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Damping',
			'description' => 'Damping of the flip spring. Lower overshoots more.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 20,
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Card width in px, capped at the parent.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 300,
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Card height in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 400,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 22,
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'description' => 'Surface of both faces.',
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
			'description' => 'Text colour of both faces.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'shadow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow',
			'description' => 'A soft shadow beneath the card that narrows as it turns edge on.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'shadowColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow color',
			'description' => 'Shadow colour.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'shadowOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow opacity',
			'description' => 'Shadow strength.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.45,
		],
		'disabled' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disabled',
			'description' => 'Dimmed, flat and inert.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'ariaLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accessible name',
			'description' => 'Accessible name. The face is carried by aria-pressed.',
			'type' => 'text',
			'default' => 'Flip card',
		],
	],
	'props' => [
		'front' => [
			'kind' => 'html',
		],
		'back' => [
			'kind' => 'html',
		],
		'defaultFlipped' => [
			'kind' => 'bool',
		],
		'axis' => [
			'kind' => 'select',
		],
		'flipOnClick' => [
			'kind' => 'bool',
		],
		'draggable' => [
			'kind' => 'bool',
		],
		'dragDistance' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'bool',
		],
		'tiltMax' => [
			'kind' => 'number',
		],
		'glare' => [
			'kind' => 'bool',
		],
		'glareOpacity' => [
			'kind' => 'number',
		],
		'hoverScale' => [
			'kind' => 'number',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'stiffness' => [
			'kind' => 'number',
		],
		'damping' => [
			'kind' => 'number',
		],
		'width' => [
			'kind' => 'number',
		],
		'height' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'background' => [
			'kind' => 'color',
		],
		'color' => [
			'kind' => 'color',
		],
		'shadow' => [
			'kind' => 'bool',
		],
		'shadowColor' => [
			'kind' => 'color',
		],
		'shadowOpacity' => [
			'kind' => 'number',
		],
		'disabled' => [
			'kind' => 'bool',
		],
		'ariaLabel' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'front',
			'label' => 'Front face',
			'type' => 'surface',
			'selector' => '.flip-card__face--front',
		],
		[
			'key' => 'back',
			'label' => 'Back face',
			'type' => 'surface',
			'selector' => '.flip-card__face--back',
		],
		[
			'key' => 'shadow',
			'label' => 'Shadow',
			'type' => 'surface',
			'selector' => '.flip-card__shadow',
		],
	],
];
