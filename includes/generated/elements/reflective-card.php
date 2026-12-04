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
		'name' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Name',
			'description' => 'Name shown on the card.',
			'type' => 'text',
			'default' => 'Alexander Doe',
		],
		'role' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Role',
			'description' => 'Role shown under the name.',
			'type' => 'text',
			'default' => 'Senior Developer',
		],
		'badge' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Badge',
			'description' => 'Label of the badge in the top left corner.',
			'type' => 'text',
			'default' => 'Verified',
		],
		'status' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Status',
			'description' => 'Label of the status chip in the top right corner.',
			'type' => 'text',
			'default' => 'Active',
		],
		'statusColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Status color',
			'description' => 'Color of the status dot.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#22c55e',
			],
		],
		'idLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Id label',
			'description' => 'Small label above the ID number.',
			'type' => 'text',
			'default' => 'ID number',
		],
		'idValue' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Id value',
			'description' => 'ID number shown in the footer.',
			'type' => 'text',
			'default' => '8901 2345 6789',
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Dark graphite or light silver metal, with matching text.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'videoSrc' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Video src',
			'description' => 'Looping video the card reflects when the camera is off. Without one it reflects a soft studio.',
			'type' => 'text',
		],
		'webcam' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Webcam',
			'description' => 'Reflects the camera feed, mirrored. Asks for camera access and falls back to the video.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'tint' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tint',
			'description' => 'Color of the metal. White gives plain steel.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'metalness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Metalness',
			'description' => 'How strongly the surface mirrors the scene, from 0 to 1. At 0 the card turns matte.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'roughness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Roughness',
			'description' => 'Brushed grain of the metal, from 0 to 1. Stretches reflections along the grain.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'blurStrength' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur strength',
			'description' => 'Blur of the reflection, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'grayscale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grayscale',
			'description' => 'Removes color from the reflection, from 0 to 1. Lower it to see the scene in color.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'warp' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Warp',
			'description' => 'Gentle bends in the surface that ripple the reflection.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'warpScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Warp scale',
			'description' => 'Size of the bends.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'shine' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shine',
			'description' => 'Brightness of the light band that sweeps across the card as it tilts.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'bevel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Bevel',
			'description' => 'Width of the polished edge that catches the light, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'glare' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glare',
			'description' => 'Strength of the light that follows the cursor, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'enableTilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Enable tilt',
			'description' => 'Tilts the card toward the cursor.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'tiltStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt strength',
			'description' => 'Largest tilt angle, in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 12,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Fades the card in and sweeps the light across it once.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Width of the card. Numbers are in px. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '320',
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Height of the card. Numbers are in px. Accepts a number, true/false or text.',
			'type' => 'text',
			'inline' => true,
			'default' => '500',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 24,
		],
		'badgeIcon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Badge icon',
			'description' => 'Empty: a check mark.',
			'type' => 'icon',
		],
		'tileIcon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Corner icon',
			'description' => 'Empty: a fingerprint.',
			'type' => 'icon',
		],
	],
	'props' => [
		'name' => [
			'kind' => 'text',
		],
		'role' => [
			'kind' => 'text',
		],
		'badge' => [
			'kind' => 'text',
		],
		'status' => [
			'kind' => 'text',
		],
		'statusColor' => [
			'kind' => 'color',
		],
		'idLabel' => [
			'kind' => 'text',
		],
		'idValue' => [
			'kind' => 'text',
		],
		'theme' => [
			'kind' => 'select',
		],
		'videoSrc' => [
			'kind' => 'text',
		],
		'webcam' => [
			'kind' => 'bool',
		],
		'tint' => [
			'kind' => 'color',
		],
		'metalness' => [
			'kind' => 'number',
		],
		'roughness' => [
			'kind' => 'number',
		],
		'blurStrength' => [
			'kind' => 'number',
		],
		'grayscale' => [
			'kind' => 'number',
		],
		'warp' => [
			'kind' => 'number',
		],
		'warpScale' => [
			'kind' => 'number',
		],
		'shine' => [
			'kind' => 'number',
		],
		'bevel' => [
			'kind' => 'number',
		],
		'glare' => [
			'kind' => 'number',
		],
		'enableTilt' => [
			'kind' => 'bool',
		],
		'tiltStrength' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'width' => [
			'kind' => 'smart',
		],
		'height' => [
			'kind' => 'smart',
		],
		'radius' => [
			'kind' => 'number',
		],
		'badgeIcon' => [
			'kind' => 'icon',
		],
		'tileIcon' => [
			'kind' => 'icon',
		],
	],
	'parts' => [
		[
			'key' => 'badge',
			'label' => 'Badge',
			'type' => 'box',
			'selector' => '.reflective-card__badge',
		],
		[
			'key' => 'status',
			'label' => 'Status',
			'type' => 'box',
			'selector' => '.reflective-card__status',
		],
		[
			'key' => 'name',
			'label' => 'Name',
			'type' => 'text',
			'selector' => '.reflective-card__name',
		],
		[
			'key' => 'role',
			'label' => 'Role',
			'type' => 'text',
			'selector' => '.reflective-card__role',
		],
		[
			'key' => 'idLabel',
			'label' => 'ID label',
			'type' => 'text',
			'selector' => '.reflective-card__label',
		],
		[
			'key' => 'idValue',
			'label' => 'ID value',
			'type' => 'text',
			'selector' => '.reflective-card__value',
		],
		[
			'key' => 'tile',
			'label' => 'Corner icon',
			'type' => 'button',
			'selector' => '.reflective-card__tile',
		],
	],
];
