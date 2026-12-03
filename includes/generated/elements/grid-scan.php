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
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'linesColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Lines color',
			'description' => 'Color of the grid lines. Light mode defaults to a pale gray.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#4d4757',
			],
		],
		'scanColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scan color',
			'description' => 'Color of the scan, its trail, the points and the click ping. Light mode defaults to a deeper blue.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#7dd3fc',
			],
		],
		'cells' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Cells',
			'description' => 'Number of grid cells from the floor to the ceiling.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'lineThickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line thickness',
			'description' => 'Thickness of the grid lines in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'lineStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line style',
			'description' => 'Style of the grid lines.',
			'type' => 'select',
			'options' => [
				'solid' => 'Solid',
				'dashed' => 'Dashed',
				'dotted' => 'Dotted',
			],
			'inline' => true,
			'default' => 'solid',
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'How deep the room goes, relative to its height. High values turn it into a long corridor.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'depthFade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Depth fade',
			'description' => 'How much the room fades into the distance, from 0 (evenly bright) to 1 (gone by the back wall).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'parallax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax',
			'description' => 'How far the view shifts as the cursor moves, as if you were moving your head in front of a window. 0 keeps it still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'shading' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shading',
			'description' => 'Soft light and corner shadows on the walls, from 0 (pure wireframe) to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.7,
		],
		'reflection' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reflection',
			'description' => 'How much the glossy floor reflects the scan and pings, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'points' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Points',
			'description' => 'Scatters points over the walls that sparkle as the scan passes, like a LiDAR capture.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'scanDirection' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scan direction',
			'description' => 'Whether the scan travels into the room, out of it, or alternates.',
			'type' => 'select',
			'options' => [
				'forward' => 'Forward',
				'backward' => 'Backward',
				'pingpong' => 'Pingpong',
			],
			'inline' => true,
			'default' => 'forward',
		],
		'scanDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scan duration',
			'description' => 'Seconds each scan takes to cross the room.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.4,
		],
		'scanDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scan delay',
			'description' => 'Seconds between scans.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.6,
		],
		'scanWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scan width',
			'description' => 'Thickness of the scan line, from 0.2 to 5.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'trail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Trail',
			'description' => 'How long the walls keep glowing behind the scan, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Bloom around the scan line and points, from 0 to 1.5.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'autoScan' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Auto scan',
			'description' => 'Runs scans on a loop. Turn it off to scan only on click.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Moves the view with the cursor and lights up the walls under it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'clickEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click effect',
			'description' => 'What a click does. Ping sends a ring of light across the walls from that spot, scan starts a new scan.',
			'type' => 'select',
			'options' => [
				'ping' => 'Ping',
				'scan' => 'Scan',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'ping',
		],
		'enableWebcam' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Enable webcam',
			'description' => 'Moves the view with your head through the webcam. The face tracker is loaded from a CDN the first time it turns on.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'showPreview' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show preview',
			'description' => 'Shows a small camera preview with the tracking status while the webcam is on.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'modelsPath' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Models path',
			'description' => 'Where the face tracking model is loaded from. Point it at your own copy to self-host.',
			'type' => 'text',
		],
		'enableGyro' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Enable gyro',
			'description' => 'Moves the view as a phone or tablet tilts. iOS asks for permission on the first tap.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Reveals the room with a first scan on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Renders a bright room with dark shading for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'dpr' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dpr',
			'description' => 'Maximum device pixel ratio, capped at 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
	],
	'props' => [
		'linesColor' => [
			'kind' => 'color',
		],
		'scanColor' => [
			'kind' => 'color',
		],
		'cells' => [
			'kind' => 'number',
		],
		'lineThickness' => [
			'kind' => 'number',
		],
		'lineStyle' => [
			'kind' => 'select',
		],
		'depth' => [
			'kind' => 'number',
		],
		'depthFade' => [
			'kind' => 'number',
		],
		'parallax' => [
			'kind' => 'number',
		],
		'shading' => [
			'kind' => 'number',
		],
		'reflection' => [
			'kind' => 'number',
		],
		'points' => [
			'kind' => 'bool',
		],
		'scanDirection' => [
			'kind' => 'select',
		],
		'scanDuration' => [
			'kind' => 'number',
		],
		'scanDelay' => [
			'kind' => 'number',
		],
		'scanWidth' => [
			'kind' => 'number',
		],
		'trail' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'autoScan' => [
			'kind' => 'bool',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'clickEffect' => [
			'kind' => 'select',
		],
		'enableWebcam' => [
			'kind' => 'bool',
		],
		'showPreview' => [
			'kind' => 'bool',
		],
		'modelsPath' => [
			'kind' => 'text',
		],
		'enableGyro' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
