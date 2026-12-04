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
		'imageSrc' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'description' => 'Photo that fills the card.',
			'type' => 'image',
		],
		'altText' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Alt text',
			'description' => 'Alternative text for the photo.',
			'type' => 'text',
			'default' => 'Tilted card image',
		],
		'captionText' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Caption text',
			'description' => 'Text in the small tag that follows the cursor and swings as it moves.',
			'type' => 'text',
		],
		'showTooltip' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show tooltip',
			'description' => 'Shows the caption tag on hover.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'overlayContent' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Overlay content',
			'description' => 'Content that floats in front of the card, lifted off its surface.',
			'type' => 'textarea',
		],
		'displayOverlayContent' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Display overlay content',
			'description' => 'Shows the overlay content.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'overlayDepth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Overlay depth',
			'description' => 'How far the overlay floats in front, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 30,
		],
		'backContent' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Back content',
			'description' => 'Content for the back of the card. Clicking, tapping or pressing Enter flips the card over.',
			'type' => 'textarea',
		],
		'flipOnClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Flip on click',
			'description' => 'Flips the card when it is clicked. Needs backContent.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'containerWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Container width',
			'description' => 'Width of the area that reacts to the cursor. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '100%',
		],
		'containerHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Container height',
			'description' => 'Height of the area that reacts to the cursor. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '300px',
		],
		'imageWidth' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image width',
			'description' => 'Width of the card. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '300px',
		],
		'imageHeight' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image height',
			'description' => 'Height of the card. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '300px',
		],
		'rotateAmplitude' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rotate amplitude',
			'description' => 'How far the card tilts toward the cursor, in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'scaleOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Scale on hover',
			'description' => 'How much the card grows when hovered.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.05,
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Perspective',
			'description' => 'Viewing distance in px. Lower values give a stronger 3D effect. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '800',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the card. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '15',
		],
		'smoothness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Smoothness',
			'description' => 'From 0 to 1. Low values snap to the cursor, high values glide and settle with a soft bounce.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'glare' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glare',
			'description' => 'Strength of the light that catches the surface and edges as the card tilts, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'glareColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glare color',
			'description' => 'Color of the glare.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'shadow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow',
			'description' => 'Strength of the soft shadow under the card, which shifts and grows as the card lifts, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'parallax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax',
			'description' => 'How far layers and the photo shift with the tilt. 0 keeps everything flat.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'axis' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Axis',
			'description' => 'Limits the tilt to following the cursor left and right, or up and down.',
			'type' => 'select',
			'options' => [
				'both' => 'Both',
				'horizontal' => 'Horizontal',
				'vertical' => 'Vertical',
			],
			'inline' => true,
			'default' => 'both',
		],
		'reverse' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reverse',
			'description' => 'Tilts away from the cursor instead of toward it.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'trackWindow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Track window',
			'description' => 'The card follows the cursor anywhere on the page, not only while hovered.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'floating' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Floating',
			'description' => 'The card drifts and sways gently while idle.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'gyroscope' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Gyroscope',
			'description' => 'Tilts the card as a phone or tablet is moved. Asks for permission on iOS on the first tap.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'The card rises and settles into place when it first scrolls into view.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'introDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro delay',
			'description' => 'Wait before the intro, in ms. Stagger it across a row of cards.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
	],
	'props' => [
		'imageSrc' => [
			'kind' => 'image',
		],
		'altText' => [
			'kind' => 'text',
		],
		'captionText' => [
			'kind' => 'text',
		],
		'showTooltip' => [
			'kind' => 'bool',
		],
		'overlayContent' => [
			'kind' => 'html',
		],
		'displayOverlayContent' => [
			'kind' => 'bool',
		],
		'overlayDepth' => [
			'kind' => 'number',
		],
		'backContent' => [
			'kind' => 'html',
		],
		'flipOnClick' => [
			'kind' => 'bool',
		],
		'containerWidth' => [
			'kind' => 'smart',
		],
		'containerHeight' => [
			'kind' => 'smart',
		],
		'imageWidth' => [
			'kind' => 'smart',
		],
		'imageHeight' => [
			'kind' => 'smart',
		],
		'rotateAmplitude' => [
			'kind' => 'number',
		],
		'scaleOnHover' => [
			'kind' => 'number',
		],
		'perspective' => [
			'kind' => 'smart',
		],
		'radius' => [
			'kind' => 'smart',
		],
		'smoothness' => [
			'kind' => 'number',
		],
		'glare' => [
			'kind' => 'number',
		],
		'glareColor' => [
			'kind' => 'color',
		],
		'shadow' => [
			'kind' => 'number',
		],
		'parallax' => [
			'kind' => 'number',
		],
		'axis' => [
			'kind' => 'select',
		],
		'reverse' => [
			'kind' => 'bool',
		],
		'trackWindow' => [
			'kind' => 'bool',
		],
		'floating' => [
			'kind' => 'bool',
		],
		'gyroscope' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'introDelay' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'image',
			'label' => 'Image',
			'type' => 'box',
			'selector' => '.tilted-card__img',
		],
		[
			'key' => 'overlay',
			'label' => 'Overlay',
			'type' => 'surface',
			'selector' => '.tilted-card__overlay',
		],
		[
			'key' => 'caption',
			'label' => 'Tooltip',
			'type' => 'box',
			'selector' => '.tilted-card__caption',
		],
	],
];
