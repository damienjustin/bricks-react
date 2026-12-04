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
		'hx_timing' => 'Timing',
		'hx_style' => 'Style',
		'hx_layout' => 'Layout',
		'rbbContent' => 'Content',
		'rbbAnimation' => 'Animation',
	],
	'controls' => [
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Duration',
			'description' => 'Drawer panel and overlay slide duration in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 2,
			'inline' => true,
			'default' => 0.65,
		],
		'contentDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Content duration',
			'description' => 'Duration in seconds of the content fade, staged after the panel opens and before it closes.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.05,
			'max' => 1,
			'inline' => true,
			'default' => 0.25,
		],
		'contentDelay' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Content delay',
			'description' => 'Delay in seconds before the staged content fades in, measured from when the drawer starts opening.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 0.4,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'GSAP easing used by the drawer panel and overlay.',
			'type' => 'text',
			'default' => 'power2.inOut',
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Delay',
			'description' => 'Delay before the drawer animation starts, in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Background color',
			'description' => 'Background color of the drawer panel.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Text color',
			'description' => 'Text and icon color inside the drawer panel.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'sidebarWidth' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Sidebar width',
			'description' => 'Desktop drawer width. Numbers are treated as viewport-width percentages.',
			'type' => 'number',
			'step' => 1,
			'min' => 40,
			'max' => 90,
			'inline' => true,
			'default' => 60,
		],
		'overlayOpacity' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Overlay opacity',
			'description' => 'Backdrop opacity while the drawer is open.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.8,
			'inline' => true,
			'default' => 0.2,
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Heading',
			'type' => 'text',
			'default' => 'Built by Different Minds',
		],
		'description' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Introduction',
			'type' => 'textarea',
			'default' => 'A multidisciplinary team of designers, developers, strategists, and creative thinkers working together to turn ambitious ideas into thoughtful digital experiences. We bring different perspectives, skills, and creative energy to every project.',
		],
		'teams' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Team members',
			'description' => 'Each card opens a drawer with its biography.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'title' => [
					'label' => 'Name',
					'type' => 'text',
				],
				'designation' => [
					'label' => 'Role',
					'type' => 'text',
				],
				'featuredImage' => [
					'label' => 'Photo',
					'type' => 'image',
				],
				'profilePicture' => [
					'label' => 'Second photo (in the drawer)',
					'type' => 'image',
				],
				'content' => [
					'label' => 'Biography',
					'type' => 'editor',
				],
				'linkedin' => [
					'label' => 'Social link',
					'type' => 'link',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'title' => 'Amara Okafor',
					'designation' => 'Head of Strategy',
					'featuredImage' => [
						'url' => 'https://picsum.photos/seed/portrait1/1600/1200',
						'external' => true,
					],
					'linkedin' => [
						'type' => 'external',
						'url' => 'https://www.linkedin.com',
					],
					'content' => '<p>Amara leads brand strategy, turning ambiguous briefs into positioning that clients can actually build a company around. She spends the first two weeks of every engagement asking questions most agencies skip, and it shows in how quickly the work converges.</p><p>Before joining, she ran strategy teams at two design studios in London and Lagos, working across finance, hospitality, and consumer tech. She\'s most interested in the gap between what a brand says about itself and what its product actually does.</p><p>Outside of client work, Amara mentors early-career strategists and writes occasionally about positioning frameworks that don\'t collapse the moment a competitor copies them.</p>',
				],
				[
					'id' => 'rbb1',
					'title' => 'Daniel Reyes',
					'designation' => 'Design Director',
					'featuredImage' => [
						'url' => 'https://picsum.photos/seed/portrait2/1600/1200',
						'external' => true,
					],
					'linkedin' => [
						'type' => 'external',
						'url' => 'https://www.linkedin.com',
					],
					'content' => '<p>Daniel designs interfaces that hold up under real usage, not just in a showcase reel. Motion, type, and grid systems are his daily tools, and he\'d rather ship a slightly less flashy interaction that never jitters than a spectacular one that breaks on the third viewport size he tests.</p><p>He came up through in-house product teams before moving into studio work, which shows in how much he cares about states most designers skip - empty, loading, error, and the ugly middle of a long list. Every project he leads gets a pass for those before it ships.</p><p>He\'s currently obsessed with reducing the gap between design files and shipped code, and spends a fair amount of time building small internal tools to close it.</p>',
				],
				[
					'id' => 'rbb2',
					'title' => 'Priya Menon',
					'designation' => 'Lead Motion Engineer',
					'featuredImage' => [
						'url' => 'https://picsum.photos/seed/portrait3/1600/1200',
						'external' => true,
					],
					'linkedin' => [
						'type' => 'external',
						'url' => 'https://www.linkedin.com',
					],
					'content' => '<p>Priya builds the animation and interaction layer for every project, from scroll choreography to micro-interactions that make a page feel alive. Her rule of thumb: if you notice the animation before you notice what it\'s telling you, it\'s wrong.</p><p>She works closely with design from the earliest wireframes rather than being handed a finished comp to animate, which is why so much of the studio\'s motion work reads as intentional instead of decorative. Performance budgets are non-negotiable on her projects - nothing ships if it drops frames on a mid-range phone.</p><p>When she\'s not tuning easing curves, she\'s usually deep in a rabbit hole about how physical materials move, which somehow always ends up back in a spring config.</p>',
				],
				[
					'id' => 'rbb3',
					'title' => 'Marcus Lindqvist',
					'designation' => 'Producer',
					'featuredImage' => [
						'url' => 'https://picsum.photos/seed/portrait4/1600/1200',
						'external' => true,
					],
					'linkedin' => [
						'type' => 'external',
						'url' => 'https://www.linkedin.com',
					],
					'content' => '<p>Marcus runs client relationships end to end, keeping ambitious timelines honest and every project shipping on schedule. He\'s the person who tells a client their launch date is unrealistic in week one, which tends to save everyone a much worse conversation in week eleven.</p><p>His background is split between agency production and a few years running operations at a small product company, so he understands both sides of the table - what a studio needs to do great work, and what a client actually needs to justify the spend internally.</p><p>He keeps every project\'s scope, budget, and timeline visible to the whole team at all times, on the theory that surprises are the only real project risk worth worrying about.</p>',
				],
				[
					'id' => 'rbb4',
					'title' => 'Sofia Almeida',
					'designation' => 'Content Lead',
					'featuredImage' => [
						'url' => 'https://picsum.photos/seed/portrait5/1600/1200',
						'external' => true,
					],
					'linkedin' => [
						'type' => 'external',
						'url' => 'https://www.linkedin.com',
					],
					'content' => '<p>Sofia writes the copy and content strategy behind every brand voice we ship, working closely with strategy and design from day one rather than being brought in at the end to fill placeholder text. That\'s usually the difference between a headline that fits the layout and one that fits the brand.</p><p>She\'s written for everything from three-person startups to companies going through a full rebrand, and has a particular interest in how a brand\'s voice needs to flex across a homepage, a support email, and an error message without losing its identity in any of them.</p><p>She also runs the studio\'s internal writing guidelines, which exist mostly so five different people don\'t invent five different ways to describe the same product feature.</p>',
				],
			],
		],
		'socialIcon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Social link icon',
			'description' => 'Empty: LinkedIn.',
			'type' => 'icon',
		],
		'textEmpty' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text when there are no members',
			'type' => 'text',
			'default' => 'No team members yet.',
		],
		'labelClose' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Close button label (screen readers)',
			'type' => 'text',
			'default' => 'Close',
		],
		'contentHidden' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Hide',
			'description' => 'Pieces left out of the design.',
			'type' => 'select',
			'options' => [
				'heading' => 'Heading',
				'intro' => 'Introduction',
			],
			'inline' => false,
			'multiple' => true,
		],
	],
	'props' => [
		'duration' => [
			'kind' => 'number',
		],
		'contentDuration' => [
			'kind' => 'number',
		],
		'contentDelay' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'text',
		],
		'delay' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'sidebarWidth' => [
			'kind' => 'number',
		],
		'overlayOpacity' => [
			'kind' => 'number',
		],
		'title' => [
			'kind' => 'text',
		],
		'description' => [
			'kind' => 'textarea',
		],
		'teams' => [
			'kind' => 'items',
			'fields' => [
				'title' => [
					'type' => 'text',
				],
				'designation' => [
					'type' => 'text',
					'path' => 'teams.designation',
				],
				'featuredImage' => [
					'type' => 'image',
				],
				'profilePicture' => [
					'type' => 'image',
					'path' => 'teams.profilePicture',
				],
				'content' => [
					'type' => 'editor',
				],
				'linkedin' => [
					'type' => 'link',
					'path' => 'teams.linkedin',
				],
			],
			'autoId' => 'id',
			'demo' => [
				[
					'id' => 'rbb0',
					'title' => 'Amara Okafor',
					'designation' => 'Head of Strategy',
					'featuredImage' => [
						'url' => 'https://picsum.photos/seed/portrait1/1600/1200',
						'external' => true,
					],
					'linkedin' => [
						'type' => 'external',
						'url' => 'https://www.linkedin.com',
					],
					'content' => '<p>Amara leads brand strategy, turning ambiguous briefs into positioning that clients can actually build a company around. She spends the first two weeks of every engagement asking questions most agencies skip, and it shows in how quickly the work converges.</p><p>Before joining, she ran strategy teams at two design studios in London and Lagos, working across finance, hospitality, and consumer tech. She\'s most interested in the gap between what a brand says about itself and what its product actually does.</p><p>Outside of client work, Amara mentors early-career strategists and writes occasionally about positioning frameworks that don\'t collapse the moment a competitor copies them.</p>',
				],
				[
					'id' => 'rbb1',
					'title' => 'Daniel Reyes',
					'designation' => 'Design Director',
					'featuredImage' => [
						'url' => 'https://picsum.photos/seed/portrait2/1600/1200',
						'external' => true,
					],
					'linkedin' => [
						'type' => 'external',
						'url' => 'https://www.linkedin.com',
					],
					'content' => '<p>Daniel designs interfaces that hold up under real usage, not just in a showcase reel. Motion, type, and grid systems are his daily tools, and he\'d rather ship a slightly less flashy interaction that never jitters than a spectacular one that breaks on the third viewport size he tests.</p><p>He came up through in-house product teams before moving into studio work, which shows in how much he cares about states most designers skip - empty, loading, error, and the ugly middle of a long list. Every project he leads gets a pass for those before it ships.</p><p>He\'s currently obsessed with reducing the gap between design files and shipped code, and spends a fair amount of time building small internal tools to close it.</p>',
				],
				[
					'id' => 'rbb2',
					'title' => 'Priya Menon',
					'designation' => 'Lead Motion Engineer',
					'featuredImage' => [
						'url' => 'https://picsum.photos/seed/portrait3/1600/1200',
						'external' => true,
					],
					'linkedin' => [
						'type' => 'external',
						'url' => 'https://www.linkedin.com',
					],
					'content' => '<p>Priya builds the animation and interaction layer for every project, from scroll choreography to micro-interactions that make a page feel alive. Her rule of thumb: if you notice the animation before you notice what it\'s telling you, it\'s wrong.</p><p>She works closely with design from the earliest wireframes rather than being handed a finished comp to animate, which is why so much of the studio\'s motion work reads as intentional instead of decorative. Performance budgets are non-negotiable on her projects - nothing ships if it drops frames on a mid-range phone.</p><p>When she\'s not tuning easing curves, she\'s usually deep in a rabbit hole about how physical materials move, which somehow always ends up back in a spring config.</p>',
				],
				[
					'id' => 'rbb3',
					'title' => 'Marcus Lindqvist',
					'designation' => 'Producer',
					'featuredImage' => [
						'url' => 'https://picsum.photos/seed/portrait4/1600/1200',
						'external' => true,
					],
					'linkedin' => [
						'type' => 'external',
						'url' => 'https://www.linkedin.com',
					],
					'content' => '<p>Marcus runs client relationships end to end, keeping ambitious timelines honest and every project shipping on schedule. He\'s the person who tells a client their launch date is unrealistic in week one, which tends to save everyone a much worse conversation in week eleven.</p><p>His background is split between agency production and a few years running operations at a small product company, so he understands both sides of the table - what a studio needs to do great work, and what a client actually needs to justify the spend internally.</p><p>He keeps every project\'s scope, budget, and timeline visible to the whole team at all times, on the theory that surprises are the only real project risk worth worrying about.</p>',
				],
				[
					'id' => 'rbb4',
					'title' => 'Sofia Almeida',
					'designation' => 'Content Lead',
					'featuredImage' => [
						'url' => 'https://picsum.photos/seed/portrait5/1600/1200',
						'external' => true,
					],
					'linkedin' => [
						'type' => 'external',
						'url' => 'https://www.linkedin.com',
					],
					'content' => '<p>Sofia writes the copy and content strategy behind every brand voice we ship, working closely with strategy and design from day one rather than being brought in at the end to fill placeholder text. That\'s usually the difference between a headline that fits the layout and one that fits the brand.</p><p>She\'s written for everything from three-person startups to companies going through a full rebrand, and has a particular interest in how a brand\'s voice needs to flex across a homepage, a support email, and an error message without losing its identity in any of them.</p><p>She also runs the studio\'s internal writing guidelines, which exist mostly so five different people don\'t invent five different ways to describe the same product feature.</p>',
				],
			],
		],
		'socialIcon' => [
			'kind' => 'icon',
		],
		'textEmpty' => [
			'kind' => 'text',
		],
		'labelClose' => [
			'kind' => 'text',
		],
		'contentHidden' => [
			'kind' => 'select',
			'multiple' => true,
		],
	],
	'parts' => [
		[
			'key' => 'heading',
			'label' => 'Heading',
			'type' => 'text',
		],
		[
			'key' => 'intro',
			'label' => 'Introduction',
			'type' => 'text',
		],
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'surface',
		],
		[
			'key' => 'cardImage',
			'label' => 'Card photos',
			'type' => 'surface',
		],
		[
			'key' => 'cardCaption',
			'label' => 'Card caption bar',
			'type' => 'surface',
		],
		[
			'key' => 'cardName',
			'label' => 'Card names',
			'type' => 'text',
		],
		[
			'key' => 'cardRole',
			'label' => 'Card roles',
			'type' => 'text',
		],
		[
			'key' => 'cardPlus',
			'label' => 'Card plus badge',
			'type' => 'button',
		],
		[
			'key' => 'overlay',
			'label' => 'Overlay',
			'type' => 'surface',
		],
		[
			'key' => 'drawer',
			'label' => 'Drawer',
			'type' => 'surface',
		],
		[
			'key' => 'close',
			'label' => 'Close button',
			'type' => 'button',
		],
		[
			'key' => 'counter',
			'label' => 'Counter',
			'type' => 'text',
		],
		[
			'key' => 'divider',
			'label' => 'Divider',
			'type' => 'surface',
		],
		[
			'key' => 'photo',
			'label' => 'Drawer photo',
			'type' => 'surface',
		],
		[
			'key' => 'name',
			'label' => 'Drawer name',
			'type' => 'text',
		],
		[
			'key' => 'role',
			'label' => 'Drawer role',
			'type' => 'text',
		],
		[
			'key' => 'bio',
			'label' => 'Biography',
			'type' => 'text',
			'selector' => '[data-bio]',
		],
		[
			'key' => 'social',
			'label' => 'Social link',
			'type' => 'box',
		],
		[
			'key' => 'photo2',
			'label' => 'Second photo',
			'type' => 'surface',
		],
	],
];
