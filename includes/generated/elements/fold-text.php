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
			'description' => 'The text to split and fold into place. Line breaks are kept.',
			'type' => 'text',
			'default' => 'Design unfolds',
		],
		'foldStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fold style',
			'description' => 'How each piece folds. Paper swings open from its hinge edge, blinds splits it into two slats that turn open one after the other, and flip turns it over like a card, lifting toward you mid-turn.',
			'type' => 'select',
			'options' => [
				'paper' => 'Paper',
				'blinds' => 'Blinds',
				'flip' => 'Flip',
			],
			'inline' => true,
			'default' => 'paper',
		],
		'splitBy' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Split by',
			'description' => 'Whether each character, word or line folds as its own panel.',
			'type' => 'select',
			'options' => [
				'char' => 'Char',
				'word' => 'Word',
				'line' => 'Line',
			],
			'inline' => true,
			'default' => 'char',
		],
		'hinge' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hinge',
			'description' => 'The edge each panel folds around. For blinds and flip it picks the axis and the turning direction.',
			'type' => 'select',
			'options' => [
				'top' => 'Top',
				'bottom' => 'Bottom',
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'top',
		],
		'foldAngle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fold angle',
			'description' => 'How far the panels start folded away, in degrees. Past 90 they flip over from behind. Flip always turns a full half turn.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 92,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'How long each panel takes to unfold, in seconds.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.65,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Delay between panels, in seconds.',
			'type' => 'number',
			'step' => 0.001,
			'inline' => true,
			'default' => 0.045,
		],
		'staggerFrom' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger from',
			'description' => 'Where the cascade starts.',
			'type' => 'select',
			'options' => [
				'start' => 'Start',
				'center' => 'Center',
				'end' => 'End',
				'edges' => 'Edges',
				'random' => 'Random',
			],
			'inline' => true,
			'default' => 'start',
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'GSAP ease used for the unfold.',
			'type' => 'text',
			'default' => 'power3.out',
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Perspective',
			'description' => 'Camera distance for the fold, in px. Lower values look deeper.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 700,
		],
		'creaseShading' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Crease shading',
			'description' => 'How dark the crease shading gets while a panel is folded, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.55,
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'When the text unfolds. Loop holds the text, folds it back up and plays again.',
			'type' => 'select',
			'options' => [
				'mount' => 'Mount',
				'hover' => 'Hover',
				'scroll' => 'Scroll',
				'loop' => 'Loop',
			],
			'inline' => true,
			'default' => 'mount',
		],
		'loopDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Loop delay',
			'description' => 'How long the unfolded text holds before folding back up, in seconds. Only applies when trigger is \'loop\'.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.4,
		],
		'hoverRefold' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover refold',
			'description' => 'Panels near the cursor fold partly away and ease back open once it passes.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'refoldRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Refold radius',
			'description' => 'How far from the cursor panels react with hoverRefold, in px. The fold fades out toward the edge.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 140,
		],
		'refoldAngle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Refold angle',
			'description' => 'How far a panel right under the cursor folds away with hoverRefold, in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 45,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Font size of the text. Numbers are in px. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '80',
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
			'description' => 'Color of the text. Follows the surrounding text color by default.',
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
		'foldStyle' => [
			'kind' => 'select',
		],
		'splitBy' => [
			'kind' => 'select',
		],
		'hinge' => [
			'kind' => 'select',
		],
		'foldAngle' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'staggerFrom' => [
			'kind' => 'select',
		],
		'ease' => [
			'kind' => 'text',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'creaseShading' => [
			'kind' => 'number',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'loopDelay' => [
			'kind' => 'number',
		],
		'hoverRefold' => [
			'kind' => 'bool',
		],
		'refoldRadius' => [
			'kind' => 'number',
		],
		'refoldAngle' => [
			'kind' => 'number',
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
			'key' => 'piece',
			'label' => 'Letters / words',
			'type' => 'text',
			'selector' => '.fold-text-piece',
		],
	],
];
