<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [],
	'groups' => [
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'image' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'description' => 'Image URL. It fills the card like a cover.',
			'type' => 'image',
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Card width in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 300,
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Card height in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 400,
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'How far the image tears apart at full decay, from 0 to 2. The edges tear the most so the photo stays readable.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'sensitivity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sensitivity',
			'description' => 'How little pointer movement it takes to reach full decay, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'hoverDecay' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover decay',
			'description' => 'Decay that stays while the pointer rests on the card, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'recovery' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Recovery',
			'description' => 'Seconds the image takes to pull itself back together once the pointer slows down.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'idle' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle',
			'description' => 'Keeps the edges slowly fraying and soft patches drifting while nobody interacts, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain',
			'description' => 'Size of the tears, from broad melting shapes at 0 to fine shards at 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'detail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Detail',
			'description' => 'Layers of noise in the tears, from 1 to 8. More layers give rougher edges.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'pattern' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pattern',
			'description' => 'Picks a different tear pattern.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'flow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flow',
			'description' => 'Lets the tears churn while the card is decaying. 0 keeps them still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'chroma' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Chroma',
			'description' => 'Splits the color channels apart inside the tears.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'travel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Travel',
			'description' => 'How far in pixels the card drifts toward the pointer before it slows down.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'How far in degrees the card rotates as the pointer moves sideways.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'scope' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scope',
			'description' => 'Window follows the pointer anywhere on the page. Card only reacts while it is hovered.',
			'type' => 'select',
			'options' => [
				'window' => 'Window',
				'card' => 'Card',
			],
			'inline' => true,
			'default' => 'window',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the image in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'grayscale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grayscale',
			'description' => 'Shows the image in grayscale.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'image' => [
			'kind' => 'image',
		],
		'width' => [
			'kind' => 'number',
		],
		'height' => [
			'kind' => 'number',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'sensitivity' => [
			'kind' => 'number',
		],
		'hoverDecay' => [
			'kind' => 'number',
		],
		'recovery' => [
			'kind' => 'number',
		],
		'idle' => [
			'kind' => 'number',
		],
		'grain' => [
			'kind' => 'number',
		],
		'detail' => [
			'kind' => 'number',
		],
		'pattern' => [
			'kind' => 'number',
		],
		'flow' => [
			'kind' => 'number',
		],
		'chroma' => [
			'kind' => 'number',
		],
		'travel' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'scope' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
		'grayscale' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Card',
			'type' => 'box',
			'selector' => '.decay-card',
		],
		[
			'key' => 'content',
			'label' => 'Content area',
			'type' => 'surface',
			'selector' => '.decay-card__content',
		],
	],
];
