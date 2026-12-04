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
			'description' => 'The heading copy rendered as measured SVG glyphs.',
			'type' => 'text',
			'default' => 'Draw Attention',
		],
		'strokeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Stroke color',
			'description' => 'Color used for the drawing outline.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a78bfa',
			],
		],
		'fillColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fill color',
			'description' => 'Color that floods into the glyphs after the outline draw. Follows the surrounding text color by default.',
			'type' => 'color',
			'inline' => true,
		],
		'strokeWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Stroke width',
			'description' => 'Width of the SVG text outline.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.4,
		],
		'drawDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Draw duration',
			'description' => 'Seconds each character outline spends drawing on.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.6,
		],
		'fillDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Fill delay',
			'description' => 'Seconds to wait after the outline draw before the fill begins.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger',
			'description' => 'Delay in seconds between each character animation.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'GSAP easing used for the outline draw.',
			'type' => 'text',
			'default' => 'power2.out',
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'Chooses when the draw timeline starts. Loop draws on, then plays back out before drawing again.',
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
		'fillMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fill mode',
			'description' => 'Controls whether fill appears with a fade, a directional wipe, or not at all.',
			'type' => 'select',
			'options' => [
				'wipe' => 'Wipe',
				'fade' => 'Fade',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'wipe',
		],
		'wipeFrom' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wipe from',
			'description' => 'Side the wipe fill sweeps in from. Bottom fills the letters like liquid rising.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
				'top' => 'Top',
				'bottom' => 'Bottom',
			],
			'inline' => true,
			'default' => 'left',
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Largest font size in px. The wordmark scales down to fit narrower containers.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 128,
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Weight of the rendered letterforms. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '800',
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'Font family of the letterforms. Inherits the surrounding font by default.',
			'type' => 'text',
			'default' => 'inherit',
		],
		'letterSpacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Letter spacing',
			'description' => 'Tracking in px applied during measurement and rendering.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => -4,
		],
		'reverse' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reverse',
			'description' => 'Draws the stagger from the final character back to the first.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'strokeStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Stroke style',
			'description' => 'Line style of the outline. Dashed and dotted outlines still draw on along each letter.',
			'type' => 'select',
			'options' => [
				'solid' => 'Solid',
				'dashed' => 'Dashed',
				'dotted' => 'Dotted',
			],
			'inline' => true,
			'default' => 'solid',
		],
		'dashLength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dash length',
			'description' => 'Length of each dash in px, or the distance between dots for a dotted outline.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'marching' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Marching',
			'description' => 'Keeps dashes or dots flowing around the letters once they are drawn.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'hoverRedraw' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover redraw',
			'description' => 'Fades the outline out and draws it again whenever the pointer enters, after the first draw.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'shadow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow',
			'description' => 'Adds a soft offset shadow under the filled letters that lifts into place as the fill lands.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'shadowColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow color',
			'description' => 'Color of the shadow. Uses the stroke color when left unset.',
			'type' => 'color',
			'inline' => true,
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'strokeColor' => [
			'kind' => 'color',
		],
		'fillColor' => [
			'kind' => 'color',
		],
		'strokeWidth' => [
			'kind' => 'number',
		],
		'drawDuration' => [
			'kind' => 'number',
		],
		'fillDelay' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'text',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'fillMode' => [
			'kind' => 'select',
		],
		'wipeFrom' => [
			'kind' => 'select',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'fontWeight' => [
			'kind' => 'smart',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
		'letterSpacing' => [
			'kind' => 'number',
		],
		'reverse' => [
			'kind' => 'bool',
		],
		'strokeStyle' => [
			'kind' => 'select',
		],
		'dashLength' => [
			'kind' => 'number',
		],
		'marching' => [
			'kind' => 'bool',
		],
		'hoverRedraw' => [
			'kind' => 'bool',
		],
		'shadow' => [
			'kind' => 'bool',
		],
		'shadowColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
			'selector' => '.stroke-text__svg text',
		],
	],
];
