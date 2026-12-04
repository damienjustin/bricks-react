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
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Questions',
			'type' => 'repeater',
			'titleProperty' => 'question',
			'fields' => [
				'question' => [
					'label' => 'Question',
					'type' => 'text',
				],
				'answer' => [
					'label' => 'Answer',
					'type' => 'editor',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'question' => 'How long does a project take?',
					'answer' => '<p>Most sites go live in four to eight weeks, depending on the number of pages and the content ready at the start.</p>',
				],
				[
					'id' => 'rbb1',
					'question' => 'Can I edit the site myself afterwards?',
					'answer' => '<p>Yes. Every page is built to be edited from the WordPress dashboard, and you get a short walkthrough at delivery.</p>',
				],
				[
					'id' => 'rbb2',
					'question' => 'Do you take care of hosting?',
					'answer' => '<p>Hosting, updates and backups can be included in a maintenance plan, or set up on your own server.</p>',
				],
				[
					'id' => 'rbb3',
					'question' => 'What do I need to get started?',
					'answer' => '<p>A first call to talk about your activity and your goals. Texts and pictures can come later.</p>',
				],
			],
		],
		'multiple' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Several open at once',
			'type' => 'checkbox',
			'inline' => true,
		],
		'firstOpen' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'First question open',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'schema' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'FAQ structured data',
			'description' => 'Publishes the questions as schema.org FAQPage data for search engines. Use it on one FAQ per page.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Icon',
			'type' => 'select',
			'options' => [
				'plus' => 'Plus',
				'chevron' => 'Chevron',
			],
			'inline' => true,
			'default' => 'plus',
		],
		'questionSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Question size (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 10,
			'max' => 60,
			'inline' => true,
			'default' => 20,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Question color',
			'type' => 'color',
			'inline' => true,
		],
		'answerColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Answer color',
			'type' => 'color',
			'inline' => true,
		],
		'iconColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Icon color',
			'type' => 'color',
			'inline' => true,
		],
		'dividerColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Divider color',
			'type' => 'color',
			'inline' => true,
		],
		'spacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spacing (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 80,
			'inline' => true,
			'default' => 22,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration (s)',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 0.5,
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'question' => [
					'type' => 'text',
				],
				'answer' => [
					'type' => 'editor',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'question' => 'How long does a project take?',
					'answer' => '<p>Most sites go live in four to eight weeks, depending on the number of pages and the content ready at the start.</p>',
				],
				[
					'id' => 'rbb1',
					'question' => 'Can I edit the site myself afterwards?',
					'answer' => '<p>Yes. Every page is built to be edited from the WordPress dashboard, and you get a short walkthrough at delivery.</p>',
				],
				[
					'id' => 'rbb2',
					'question' => 'Do you take care of hosting?',
					'answer' => '<p>Hosting, updates and backups can be included in a maintenance plan, or set up on your own server.</p>',
				],
				[
					'id' => 'rbb3',
					'question' => 'What do I need to get started?',
					'answer' => '<p>A first call to talk about your activity and your goals. Texts and pictures can come later.</p>',
				],
			],
		],
		'multiple' => [
			'kind' => 'bool',
		],
		'firstOpen' => [
			'kind' => 'bool',
		],
		'schema' => [
			'kind' => 'bool',
		],
		'icon' => [
			'kind' => 'select',
		],
		'questionSize' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
		'answerColor' => [
			'kind' => 'color',
		],
		'iconColor' => [
			'kind' => 'color',
		],
		'dividerColor' => [
			'kind' => 'color',
		],
		'spacing' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'item',
			'label' => 'Item',
			'type' => 'surface',
			'selector' => '.bf-item',
		],
		[
			'key' => 'question',
			'label' => 'Question',
			'type' => 'box',
			'selector' => '.bf-q',
		],
		[
			'key' => 'icon',
			'label' => 'Icon',
			'type' => 'button',
			'selector' => '.bf-icon',
		],
		[
			'key' => 'answer',
			'label' => 'Answer',
			'type' => 'box',
			'selector' => '.bf-a-inner',
		],
	],
];
