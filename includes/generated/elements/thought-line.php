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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'The working line. It breathes, and it is the spoken text.',
			'type' => 'text',
			'default' => 'Thinking…',
		],
		'doneLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Done label',
			'description' => 'Empty: "Thought for" followed by the time, or "Done thinking" without timer.',
			'type' => 'text',
		],
		'glyph' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glyph',
			'description' => 'The mark that breathes and dims.',
			'type' => 'select',
			'options' => [
				'sparkle' => 'Sparkle',
				'dot' => 'Dot',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'sparkle',
		],
		'steps' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Steps',
			'description' => 'The trace beneath the line. Append as the agent progresses; the last step is current, earlier ones tick.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
		],
		'collapsible' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Collapsible',
			'description' => 'The line becomes a toggle for the trace, with a chevron.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'collapseOnSettle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Collapse on settle',
			'description' => 'Fold the trace into the line when it settles.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'The ink of the line and the trace.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'glyphColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glyph color',
			'description' => 'The glyph alone. Empty follows the ink.',
			'type' => 'color',
			'inline' => true,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Type size in px. Everything scales in em.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 18,
		],
		'breathPeriod' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Breath period',
			'description' => 'One breath, up and down, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.6,
		],
		'breathDepth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Breath depth',
			'description' => 'How far the glyph and label dim at the trough. 0 is no breath.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.45,
		],
		'shimmer' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shimmer',
			'description' => 'A band of ink sweeps the working label. The label then leaves the breath to the glyph.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'shimmerDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Shimmer duration',
			'description' => 'One sweep, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.8,
		],
		'settleDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Settle duration',
			'description' => 'The settle chord, in ms: crossfade, dim, glide, fold.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 350,
		],
		'settleBlur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Settle blur',
			'description' => 'Blur through the crossfade seam, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'working' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Working',
			'description' => 'Working or settled. True again starts a new clock.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'settleAfter' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Settle after',
			'description' => 'Seconds after which the line settles by itself. 0 waits for working.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'elapsed' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Elapsed',
			'description' => 'Controlled seconds. The internal clock never runs.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'showTimer' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Show timer',
			'description' => 'The live clock that freezes into the sentence.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'label' => [
			'kind' => 'text',
		],
		'doneLabel' => [
			'kind' => 'text',
		],
		'glyph' => [
			'kind' => 'select',
		],
		'steps' => [
			'kind' => 'strings',
		],
		'collapsible' => [
			'kind' => 'bool',
		],
		'collapseOnSettle' => [
			'kind' => 'bool',
		],
		'color' => [
			'kind' => 'color',
		],
		'glyphColor' => [
			'kind' => 'color',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'breathPeriod' => [
			'kind' => 'number',
		],
		'breathDepth' => [
			'kind' => 'number',
		],
		'shimmer' => [
			'kind' => 'bool',
		],
		'shimmerDuration' => [
			'kind' => 'number',
		],
		'settleDuration' => [
			'kind' => 'number',
		],
		'settleBlur' => [
			'kind' => 'number',
		],
		'working' => [
			'kind' => 'bool',
		],
		'settleAfter' => [
			'kind' => 'number',
		],
		'elapsed' => [
			'kind' => 'number',
		],
		'showTimer' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
			'selector' => '.thought-line__label',
		],
		[
			'key' => 'glyph',
			'label' => 'Glyph',
			'type' => 'text',
			'selector' => '.thought-line__glyph',
		],
		[
			'key' => 'timer',
			'label' => 'Timer',
			'type' => 'text',
			'selector' => '.thought-line__timer',
		],
		[
			'key' => 'step',
			'label' => 'Steps',
			'type' => 'text',
			'selector' => '.thought-line__step-text',
		],
		[
			'key' => 'trace',
			'label' => 'Steps line',
			'type' => 'surface',
			'selector' => '.thought-line__trace',
		],
	],
];
