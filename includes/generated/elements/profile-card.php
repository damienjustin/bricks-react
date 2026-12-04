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
		'avatarUrl' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Avatar',
			'description' => 'Portrait shown on the card.',
			'type' => 'image',
		],
		'iconUrl' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon URL',
			'description' => 'Tileable pattern, like a logo pattern. The holo foil shows only through it.',
			'type' => 'image',
		],
		'miniAvatarUrl' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Mini avatar URL',
			'description' => 'Small round image next to the handle. Hidden when not set.',
			'type' => 'image',
		],
		'name' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Name',
			'description' => 'Name shown over the portrait.',
			'type' => 'text',
			'default' => 'Javi A. Torres',
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'description' => 'Role shown under the name.',
			'type' => 'text',
			'default' => 'Software Engineer',
		],
		'handle' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Handle',
			'description' => 'Handle shown in the footer, without the @.',
			'type' => 'text',
			'default' => 'javicodes',
		],
		'status' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Status',
			'description' => 'Status text shown under the handle.',
			'type' => 'text',
			'default' => 'Online',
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
		'contactText' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Contact text',
			'description' => 'Label of the contact button.',
			'type' => 'text',
			'default' => 'Contact',
		],
		'showUserInfo' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show user info',
			'description' => 'Shows the footer with the handle, status and contact button.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color theme of the frame and footer.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'backdropColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Backdrop color',
			'description' => 'Color behind the portrait. Shows around cut-out photos. Uses the theme color when not set.',
			'type' => 'color',
			'inline' => true,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the photo, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'holo' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Holo',
			'description' => 'Strength of the holographic foil, from 0 to 1. It lights up where the cursor catches it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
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
		'parallax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax',
			'description' => 'How far the portrait shifts as the card tilts, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'enableMobileTilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Enable mobile tilt',
			'description' => 'Tilts the card with the motion of the phone after a tap. Needs HTTPS.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'mobileTiltSensitivity' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mobile tilt sensitivity',
			'description' => 'How strongly phone motion tilts the card.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Catches the light once as the card appears, then settles.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'contactIcon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Contact button icon',
			'description' => 'Empty: an envelope.',
			'type' => 'icon',
		],
		'handlePrefix' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Handle prefix',
			'type' => 'text',
			'default' => '@',
		],
	],
	'props' => [
		'avatarUrl' => [
			'kind' => 'image',
			'fallback' => 'https://picsum.photos/seed/rbb81/800/800',
		],
		'iconUrl' => [
			'kind' => 'image',
		],
		'miniAvatarUrl' => [
			'kind' => 'image',
		],
		'name' => [
			'kind' => 'text',
		],
		'title' => [
			'kind' => 'text',
		],
		'handle' => [
			'kind' => 'text',
		],
		'status' => [
			'kind' => 'text',
		],
		'statusColor' => [
			'kind' => 'color',
		],
		'contactText' => [
			'kind' => 'text',
		],
		'showUserInfo' => [
			'kind' => 'bool',
		],
		'theme' => [
			'kind' => 'select',
		],
		'backdropColor' => [
			'kind' => 'color',
		],
		'radius' => [
			'kind' => 'number',
		],
		'holo' => [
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
		'parallax' => [
			'kind' => 'number',
		],
		'enableMobileTilt' => [
			'kind' => 'bool',
		],
		'mobileTiltSensitivity' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'contactIcon' => [
			'kind' => 'icon',
		],
		'handlePrefix' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Card',
			'type' => 'surface',
			'selector' => '.profile-card__body',
		],
		[
			'key' => 'photo',
			'label' => 'Photo',
			'type' => 'box',
			'selector' => '.profile-card__photo',
		],
		[
			'key' => 'name',
			'label' => 'Name',
			'type' => 'text',
			'selector' => '.profile-card__name',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
			'selector' => '.profile-card__title',
		],
		[
			'key' => 'footer',
			'label' => 'Footer',
			'type' => 'surface',
			'selector' => '.profile-card__footer',
		],
		[
			'key' => 'avatar',
			'label' => 'Small avatar',
			'type' => 'button',
			'selector' => '.profile-card__avatar',
		],
		[
			'key' => 'handle',
			'label' => 'Handle',
			'type' => 'text',
			'selector' => '.profile-card__handle',
		],
		[
			'key' => 'status',
			'label' => 'Status',
			'type' => 'text',
			'selector' => '.profile-card__status',
		],
		[
			'key' => 'contact',
			'label' => 'Contact button',
			'type' => 'box',
			'selector' => '.profile-card__contact',
		],
	],
];
