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
		'to' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'To',
			'description' => 'The target number to count up to.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'from' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'From',
			'description' => 'The initial number from which the count starts.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mode',
			'description' => 'Count swaps the digits as the value climbs. Roll turns every digit into a column that spins to its place like an odometer, staggered per column with a soft motion blur while it moves.',
			'type' => 'select',
			'options' => [
				'count' => 'Count',
				'roll' => 'Roll',
			],
			'inline' => true,
			'default' => 'count',
		],
		'easing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Easing',
			'description' => 'Pace of the count. Spring overshoots slightly and settles on the final number.',
			'type' => 'select',
			'options' => [
				'easeOut' => 'Ease out',
				'linear' => 'Linear',
				'expo' => 'Expo',
				'spring' => 'Spring',
			],
			'inline' => true,
			'default' => 'easeOut',
		],
		'format' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Format',
			'description' => 'Compact shortens large numbers to 1.2K, 3.4M or 5.6B.',
			'type' => 'select',
			'options' => [
				'standard' => 'Standard',
				'compact' => 'Compact',
			],
			'inline' => true,
			'default' => 'standard',
		],
		'decimals' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Decimals',
			'description' => 'Fixed number of decimals. When not set, it follows the decimals in from and to.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Direction of the count; can be "up" or "down". When this is set to "down", "from" and "to" become reversed, in order to count down.',
			'type' => 'select',
			'options' => [
				'up' => 'Up',
				'down' => 'Down',
			],
			'inline' => true,
			'default' => 'up',
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'View starts the count when the number scrolls into view, load starts it right away.',
			'type' => 'select',
			'options' => [
				'view' => 'View',
				'load' => 'Load',
			],
			'inline' => true,
			'default' => 'view',
		],
		'replayOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Replay on hover',
			'description' => 'Replays the count on hover. In roll mode every column spins once more and lands on the same number.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Delay',
			'description' => 'Delay in seconds before the counting starts.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'How long the count takes, in seconds. It lands on the final number right on time.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'startWhen' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Allowed to start',
			'description' => 'A boolean to control whether the animation should start when the component is in view. It basically works like an if statement, if this is true, the count will start.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'separator' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Separator',
			'description' => 'Character to use as a thousands separator in the displayed number.',
			'type' => 'text',
			'default' => ',',
		],
		'prefix' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Prefix',
			'description' => 'Text shown before the number, like a currency sign.',
			'type' => 'text',
		],
		'suffix' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Suffix',
			'description' => 'Text shown after the number, like a percent sign or a unit.',
			'type' => 'text',
		],
	],
	'props' => [
		'to' => [
			'kind' => 'number',
		],
		'from' => [
			'kind' => 'number',
		],
		'mode' => [
			'kind' => 'select',
		],
		'easing' => [
			'kind' => 'select',
		],
		'format' => [
			'kind' => 'select',
		],
		'decimals' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'replayOnHover' => [
			'kind' => 'bool',
		],
		'delay' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'startWhen' => [
			'kind' => 'bool',
		],
		'separator' => [
			'kind' => 'text',
		],
		'prefix' => [
			'kind' => 'text',
		],
		'suffix' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'prefix',
			'label' => 'Prefix',
			'type' => 'text',
			'selector' => '.count-up__prefix',
		],
		[
			'key' => 'suffix',
			'label' => 'Suffix',
			'type' => 'text',
			'selector' => '.count-up__suffix',
		],
	],
];
