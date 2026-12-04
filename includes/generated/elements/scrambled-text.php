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
		'children' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'The text to scramble.',
			'type' => 'textarea',
			'default' => 'Once you hover over me, you will see the effects in action! You can customize the radius, speed, and scramble characters.',
		],
		'effect' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Effect',
			'description' => 'What happens to letters near the pointer: they scramble, rise, blur, or swell like a lens. Each one eases in and out with a soft falloff.',
			'type' => 'select',
			'options' => [
				'scramble' => 'Scramble',
				'lift' => 'Lift',
				'blur' => 'Blur',
				'magnify' => 'Magnify',
			],
			'inline' => true,
			'default' => 'scramble',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Distance from the pointer, in px, within which letters react.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'strength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Strength',
			'description' => 'How far letters lift, how much they blur, or how much they magnify.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'trail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Trail',
			'description' => 'How long lifted, blurred or magnified letters take to settle after the pointer moves on, in seconds. Scrambling uses duration instead.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'How long a letter right under the pointer keeps scrambling, in seconds. Also sets the pace of the intro and the click burst.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.2,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How often a scrambling letter swaps to a new character. Higher values flicker faster.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'clickBurst' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click burst',
			'description' => 'Clicking sends a scramble wave outward from the click point, carrying the current effect with it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'scrambleChars' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scramble chars',
			'description' => 'The characters shown while a letter is scrambled.',
			'type' => 'text',
			'default' => '.:',
		],
		'scrambleColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scramble color',
			'description' => 'Color of letters while they are scrambled. Leave empty to keep the text color.',
			'type' => 'color',
			'inline' => true,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the text. Leave empty to follow the surrounding text color.',
			'type' => 'color',
			'inline' => true,
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'Font of the text. Leave empty to keep the default monospace.',
			'type' => 'text',
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Decodes the whole text from scrambled characters the first time it scrolls into view.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'children' => [
			'kind' => 'text',
		],
		'effect' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
		'strength' => [
			'kind' => 'number',
		],
		'trail' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'clickBurst' => [
			'kind' => 'bool',
		],
		'scrambleChars' => [
			'kind' => 'text',
		],
		'scrambleColor' => [
			'kind' => 'color',
		],
		'color' => [
			'kind' => 'color',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
		'intro' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'char',
			'label' => 'Letters',
			'type' => 'text',
			'selector' => '.scrambled-text p div',
		],
	],
];
