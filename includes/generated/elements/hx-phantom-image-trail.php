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
		'hx_trail' => 'Trail',
		'hx_timing' => 'Timing',
		'hx_scale' => 'Scale',
		'hx_rotation' => 'Rotation',
		'hx_idle' => 'Idle',
		'rbbContent' => 'Content',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'imageMultiplier' => [
			'tab' => 'content',
			'group' => 'hx_trail',
			'label' => 'Image multiplier',
			'description' => 'Sets how many copies of the image set can be in flight.',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 8,
			'inline' => true,
			'default' => 3,
		],
		'triggerDistance' => [
			'tab' => 'content',
			'group' => 'hx_trail',
			'label' => 'Trigger distance',
			'description' => 'Distance the cursor must move before spawning a new image.',
			'type' => 'number',
			'step' => 1,
			'min' => 10,
			'max' => 400,
			'inline' => true,
			'default' => 100,
		],
		'lerpFactor' => [
			'tab' => 'content',
			'group' => 'hx_trail',
			'label' => 'Lerp factor',
			'description' => 'Cursor smoothing factor.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.02,
			'max' => 0.5,
			'inline' => true,
			'default' => 0.1,
		],
		'popOutDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Pop out duration',
			'description' => 'Image pop-in duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 2.5,
			'inline' => true,
			'default' => 0.8,
		],
		'fadeOutDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Fade out duration',
			'description' => 'Image fade-out duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 2.5,
			'inline' => true,
			'default' => 0.5,
		],
		'startScale' => [
			'tab' => 'content',
			'group' => 'hx_scale',
			'label' => 'Start scale',
			'description' => 'Image starting scale.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 0.2,
		],
		'endScale' => [
			'tab' => 'content',
			'group' => 'hx_scale',
			'label' => 'End scale',
			'description' => 'Image settled scale.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 2,
			'inline' => true,
			'default' => 1,
		],
		'exitScale' => [
			'tab' => 'content',
			'group' => 'hx_scale',
			'label' => 'Exit scale',
			'description' => 'Image exit scale.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1.5,
			'inline' => true,
			'default' => 0,
		],
		'enableRotation' => [
			'tab' => 'content',
			'group' => 'hx_rotation',
			'label' => 'Enable rotation',
			'description' => 'Enables random image tilt.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'maxStartRotation' => [
			'tab' => 'content',
			'group' => 'hx_rotation',
			'label' => 'Max start rotation',
			'description' => 'Maximum starting tilt.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 90,
			'inline' => true,
			'default' => 35,
		],
		'maxExitRotation' => [
			'tab' => 'content',
			'group' => 'hx_rotation',
			'label' => 'Max exit rotation',
			'description' => 'Maximum exit tilt.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 90,
			'inline' => true,
			'default' => 15,
		],
		'idleSpawn' => [
			'tab' => 'content',
			'group' => 'hx_idle',
			'label' => 'Idle spawn',
			'description' => 'Spawns images while the cursor rests.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'idleDelay' => [
			'tab' => 'content',
			'group' => 'hx_idle',
			'label' => 'Idle delay',
			'description' => 'Delay before idle spawning starts.',
			'type' => 'number',
			'step' => 10,
			'min' => 0,
			'max' => 2000,
			'inline' => true,
			'default' => 300,
		],
		'idlePopOutMultiplier' => [
			'tab' => 'content',
			'group' => 'hx_idle',
			'label' => 'Idle pop out multiplier',
			'description' => 'Multiplier for idle pop-in timing.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0.5,
			'max' => 4,
			'inline' => true,
			'default' => 2.2,
		],
		'idleFadeMultiplier' => [
			'tab' => 'content',
			'group' => 'hx_idle',
			'label' => 'Idle fade multiplier',
			'description' => 'Multiplier for idle fade-out timing.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 0.5,
			'max' => 4,
			'inline' => true,
			'default' => 1.8,
		],
		'images' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Images',
			'description' => 'Trail images as URL strings or { src, alt? } objects; empty falls back to built-in set.',
			'type' => 'repeater',
			'titleProperty' => 'alt',
			'fields' => [
				'src' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'src' => [
						'url' => 'https://picsum.photos/seed/h11/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 1',
				],
				[
					'id' => 'rbb1',
					'src' => [
						'url' => 'https://picsum.photos/seed/h12/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 2',
				],
				[
					'id' => 'rbb2',
					'src' => [
						'url' => 'https://picsum.photos/seed/h13/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 3',
				],
				[
					'id' => 'rbb3',
					'src' => [
						'url' => 'https://picsum.photos/seed/h14/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 4',
				],
				[
					'id' => 'rbb4',
					'src' => [
						'url' => 'https://picsum.photos/seed/h15/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 5',
				],
				[
					'id' => 'rbb5',
					'src' => [
						'url' => 'https://picsum.photos/seed/h01/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 6',
				],
				[
					'id' => 'rbb6',
					'src' => [
						'url' => 'https://picsum.photos/seed/h02/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 7',
				],
			],
		],
		'cursorOffsetX' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor offset x',
			'description' => 'Horizontal offset of spawned images from the cursor, in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => -12,
		],
		'cursorOffsetY' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor offset y',
			'description' => 'Vertical offset of spawned images from the cursor, in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => -12,
		],
		'minStartRotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Min start rotation',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => -35,
		],
		'minExitRotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Min exit rotation',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => -15,
		],
		'idleDistanceThreshold' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle distance threshold',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'smoothMouse' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Smooth mouse',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'disableOnMobile' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Disable on mobile',
			'type' => 'checkbox',
			'inline' => true,
		],
		'enableMobileTap' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Enable mobile tap',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'popEase' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Pop ease',
			'type' => 'text',
		],
		'idlePopEase' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle pop ease',
			'type' => 'text',
		],
		'fadeEase' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Fade ease',
			'type' => 'text',
		],
	],
	'props' => [
		'imageMultiplier' => [
			'kind' => 'number',
		],
		'triggerDistance' => [
			'kind' => 'number',
		],
		'lerpFactor' => [
			'kind' => 'number',
		],
		'popOutDuration' => [
			'kind' => 'number',
		],
		'fadeOutDuration' => [
			'kind' => 'number',
		],
		'startScale' => [
			'kind' => 'number',
		],
		'endScale' => [
			'kind' => 'number',
		],
		'exitScale' => [
			'kind' => 'number',
		],
		'enableRotation' => [
			'kind' => 'bool',
		],
		'maxStartRotation' => [
			'kind' => 'number',
		],
		'maxExitRotation' => [
			'kind' => 'number',
		],
		'idleSpawn' => [
			'kind' => 'bool',
		],
		'idleDelay' => [
			'kind' => 'number',
		],
		'idlePopOutMultiplier' => [
			'kind' => 'number',
		],
		'idleFadeMultiplier' => [
			'kind' => 'number',
		],
		'images' => [
			'kind' => 'items',
			'fields' => [
				'src' => [
					'type' => 'image',
				],
				'alt' => [
					'type' => 'text',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'src' => [
						'url' => 'https://picsum.photos/seed/h11/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 1',
				],
				[
					'id' => 'rbb1',
					'src' => [
						'url' => 'https://picsum.photos/seed/h12/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 2',
				],
				[
					'id' => 'rbb2',
					'src' => [
						'url' => 'https://picsum.photos/seed/h13/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 3',
				],
				[
					'id' => 'rbb3',
					'src' => [
						'url' => 'https://picsum.photos/seed/h14/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 4',
				],
				[
					'id' => 'rbb4',
					'src' => [
						'url' => 'https://picsum.photos/seed/h15/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 5',
				],
				[
					'id' => 'rbb5',
					'src' => [
						'url' => 'https://picsum.photos/seed/h01/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 6',
				],
				[
					'id' => 'rbb6',
					'src' => [
						'url' => 'https://picsum.photos/seed/h02/1600/1200',
						'external' => true,
					],
					'alt' => 'Gradient 7',
				],
			],
		],
		'cursorOffsetX' => [
			'kind' => 'number',
		],
		'cursorOffsetY' => [
			'kind' => 'number',
		],
		'minStartRotation' => [
			'kind' => 'number',
		],
		'minExitRotation' => [
			'kind' => 'number',
		],
		'idleDistanceThreshold' => [
			'kind' => 'number',
		],
		'smoothMouse' => [
			'kind' => 'bool',
		],
		'disableOnMobile' => [
			'kind' => 'bool',
		],
		'enableMobileTap' => [
			'kind' => 'bool',
		],
		'popEase' => [
			'kind' => 'text',
		],
		'idlePopEase' => [
			'kind' => 'text',
		],
		'fadeEase' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'image',
			'label' => 'Images',
			'type' => 'box',
		],
	],
];
