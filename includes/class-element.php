<?php
/**
 * Base class of every React Bits element.
 *
 * Each generated subclass (includes/generated/elements.php) only declares its
 * `$name`; everything else (label, category, controls, nesting, rendering)
 * comes from the generated manifest.
 *
 * Loaded only once Bricks is active.
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

abstract class Element extends \Bricks\Element {

	public $category = 'rbb-components';
	public $icon     = 'ti-bolt';
	public $nestable = false;

	/** Bricks calls window.rbbMount() after rendering this element in the builder. */
	public $scripts = [ 'rbbMount' ];

	/**
	 * Manifest entry. Starts as the light index entry: Bricks instantiates every
	 * registered element on each request, so controls and prop mapping are
	 * only loaded (see rbb()) when this element is edited or rendered.
	 *
	 * @var array
	 */
	protected $rbb = [];

	/** @var bool Whether $rbb holds the full entry. */
	private $rbb_full = false;

	public function __construct( $element = null ) {
		$this->rbb      = Manifest::meta( $this->name );
		$this->category = isset( $this->rbb['category'] ) ? $this->rbb['category'] : $this->category;
		$this->icon     = isset( $this->rbb['icon'] ) ? $this->rbb['icon'] : $this->icon;
		$this->nestable = ! empty( $this->rbb['nestable'] );
		parent::__construct( $element );
	}

	/** Full manifest entry (controls, props, children), loaded on first use. */
	protected function rbb() {
		if ( ! $this->rbb_full ) {
			$this->rbb      = Manifest::get( $this->name );
			$this->rbb_full = true;
		}
		return $this->rbb;
	}

	public function get_label() {
		return isset( $this->rbb['label'] ) ? $this->rbb['label'] : $this->name;
	}

	public function get_keywords() {
		return isset( $this->rbb['keywords'] ) ? $this->rbb['keywords'] : [ 'react bits' ];
	}

	protected function layout() {
		return isset( $this->rbb['layout'] ) ? $this->rbb['layout'] : 'block';
	}

	public function set_control_groups() {
		$rbb = $this->rbb();
		foreach ( (array) ( isset( $rbb['groups'] ) ? $rbb['groups'] : [] ) as $key => $title ) {
			$this->control_groups[ $key ] = [
				'title' => esc_html( $title ),
				'tab'   => 'content',
			];
		}
		if ( self::has_text( $rbb ) ) {
			$this->control_groups['rbbText'] = [
				'title' => esc_html__( 'Text style', 'bricks-react-bits' ),
				'tab'   => 'content',
			];
		}
		if ( Markup::is_crafterui( $rbb ) ) {
			// Like Bricks' own elements (Accordion, Tabs…), styling of the inner
			// pieces sits in the Content tab: the palette, then one group per part.
			$this->control_groups['rbbColors'] = [
				'title' => esc_html__( 'Component colors', 'bricks-react-bits' ),
				'tab'   => 'content',
			];
		}
		if ( self::parts( $rbb ) ) {
			foreach ( self::parts( $rbb ) as $part ) {
				$this->control_groups[ 'rbbPart_' . $part['key'] ] = [
					/* translators: %s: part of the component (Title, Caption…) */
					'title' => esc_html( sprintf( __( 'Style: %s', 'bricks-react-bits' ), $part['label'] ) ),
					'tab'   => 'content',
				];
			}
		}
		if ( ! empty( $rbb['height'] ) ) {
			$this->control_groups['rbbSize'] = [
				'title' => esc_html__( 'Size', 'bricks-react-bits' ),
				'tab'   => 'content',
			];
		}
		if ( Markup::has_heading( $rbb ) ) {
			$this->control_groups['rbbHeading'] = [
				'title' => esc_html__( 'Heading', 'bricks-react-bits' ),
				'tab'   => 'content',
			];
		}
		$this->control_groups['rbbLoading'] = [
			'title' => esc_html__( 'Loading & behaviour', 'bricks-react-bits' ),
			'tab'   => 'content',
		];
	}

	/**
	 * Selector of everything the component renders, for style controls. The
	 * class is doubled to outrank the components' own stylesheets (CrafterUI's
	 * are scoped as `.rbb-cui .class`) whatever root selector Bricks writes.
	 */
	const INSIDE = '.rbb-mount.rbb-mount';

	/** Same for elements whose HTML is rendered in PHP (WooCommerce forms). */
	private static function inside( array $rbb ) {
		return empty( $rbb['server'] ) ? self::INSIDE : '.rbb-server.rbb-server';
	}

	/** Elements whose text CSS can reach (not drawn in a canvas, see manifest/textless.json). */
	private static function has_text( array $rbb ) {
		return 'cursor' !== Markup::layout( $rbb ) && ! ( isset( $rbb['text'] ) && false === $rbb['text'] );
	}

	/** Parts of a CrafterUI component styled from the Style tab (manifest `parts`). */
	private static function parts( array $rbb ) {
		return isset( $rbb['parts'] ) ? (array) $rbb['parts'] : [];
	}

	/**
	 * CrafterUI: palette colours (CSS variables on the mount, see Markup) and,
	 * for each part, Bricks' own typography, background, border, spacing and
	 * size controls aimed at the element the build tagged data-rbb-part.
	 */
	private function crafterui_controls( array $rbb ) {
		$labels = [
			'background'         => [ esc_html__( 'Background', 'bricks-react-bits' ), esc_html__( 'Painted over the Background set in the Style tab.', 'bricks-react-bits' ) ],
			'foreground'         => [ esc_html__( 'Text', 'bricks-react-bits' ), '' ],
			'muted-foreground'   => [ esc_html__( 'Secondary text', 'bricks-react-bits' ), '' ],
			'muted'              => [ esc_html__( 'Surfaces', 'bricks-react-bits' ), esc_html__( 'Behind images while they load, and secondary surfaces.', 'bricks-react-bits' ) ],
			'border'             => [ esc_html__( 'Borders', 'bricks-react-bits' ), '' ],
			'primary'            => [ esc_html__( 'Accent', 'bricks-react-bits' ), '' ],
			'primary-foreground' => [ esc_html__( 'Text on accent', 'bricks-react-bits' ), '' ],
		];
		$palette = isset( $rbb['palette'] ) ? (array) $rbb['palette'] : [];
		foreach ( $palette as $token ) {
			if ( ! isset( $labels[ $token ] ) ) {
				continue;
			}
			$this->controls[ Markup::palette_key( $token ) ] = [
				'tab'         => 'content',
				'group'       => 'rbbColors',
				'label'       => $labels[ $token ][0],
				'type'        => 'color',
				'description' => $labels[ $token ][1],
			];
		}
	}

	/**
	 * For each part of the component (CrafterUI: tagged at build time; Bloomin:
	 * tagged in its markup), Bricks' own typography, background, border,
	 * padding and size controls aimed at its data-rbb-part element.
	 */
	private function part_controls( array $rbb ) {
		foreach ( self::parts( $rbb ) as $part ) {
			$group = 'rbbPart_' . $part['key'];
			$type  = isset( $part['type'] ) ? $part['type'] : 'text';
			$key   = 'rbbPart_' . $part['key'] . '_';
			$sel   = self::part_selector( $rbb, $part );
			$hover = self::part_selector( $rbb, $part, ':hover' );
			$add   = function ( $name, $label, $control_type, $props, $selector, $extra = [] ) use ( $group, $key ) {
				$this->controls[ $key . $name ] = array_merge(
					[
						'tab'   => 'content',
						'group' => $group,
						'label' => $label,
						'type'  => $control_type,
						'css'   => array_map(
							function ( $property ) use ( $selector ) {
								return [ 'property' => $property, 'selector' => $selector, 'important' => true ];
							},
							(array) $props
						),
					],
					$extra
				);
			};

			if ( 'surface' !== $type ) {
				$add( 'font', esc_html__( 'Typography', 'bricks-react-bits' ), 'typography', 'font', $sel );
				$add( 'hoverColor', esc_html__( 'Text color on hover', 'bricks-react-bits' ), 'color', 'color', $hover );
			}
			if ( 'text' !== $type ) {
				$add( 'bg', esc_html__( 'Background color', 'bricks-react-bits' ), 'color', 'background-color', $sel );
				$add( 'gradient', esc_html__( 'Gradient', 'bricks-react-bits' ), 'gradient', 'background-image', $sel );
				if ( 'surface' !== $type ) {
					$add( 'hoverBg', esc_html__( 'Background color on hover', 'bricks-react-bits' ), 'color', 'background-color', $hover );
				}
				$add( 'border', esc_html__( 'Border', 'bricks-react-bits' ), 'border', 'border', $sel );
				$add( 'shadow', esc_html__( 'Box shadow', 'bricks-react-bits' ), 'box-shadow', 'box-shadow', $sel );
				$add( 'padding', esc_html__( 'Padding', 'bricks-react-bits' ), 'dimensions', 'padding', $sel );
			}
			if ( 'button' === $type ) {
				$add(
					'size',
					esc_html__( 'Size', 'bricks-react-bits' ),
					'number',
					[ 'width', 'height' ],
					$sel,
					[
						'units'       => true,
						'description' => esc_html__( 'Width and height of round buttons. Text buttons keep their own width: use Padding.', 'bricks-react-bits' ),
					]
				);
			}
			if ( 'box' === $type ) {
				$add(
					'width',
					esc_html__( 'Width', 'bricks-react-bits' ),
					'number',
					'width',
					$sel,
					[ 'units' => true ]
				);
				$add(
					'height',
					esc_html__( 'Height', 'bricks-react-bits' ),
					'number',
					'height',
					$sel,
					[ 'units' => true ]
				);
			}
			if ( 'surface' !== $type ) {
				$add(
					'textBox',
					esc_html__( 'Text centering', 'bricks-react-bits' ),
					'select',
					'text-box',
					$sel . ', ' . self::part_selector( $rbb, $part, ' > *' ),
					[
						'inline'      => true,
						'options'     => [
							'trim-both cap alphabetic' => esc_html__( 'On the capitals', 'bricks-react-bits' ),
							'normal'                   => esc_html__( 'Font default', 'bricks-react-bits' ),
						],
						'placeholder' => esc_html__( 'Font default', 'bricks-react-bits' ),
						'description' => esc_html__( 'For fonts that sit too low or too high: the text box is trimmed to the capitals, so they sit in the middle. Adjust Padding to restore the height.', 'bricks-react-bits' ),
					]
				);
			}
			$add( 'margin', esc_html__( 'Margin', 'bricks-react-bits' ), 'dimensions', 'margin', $sel );
			$add( 'opacity', esc_html__( 'Opacity', 'bricks-react-bits' ), 'number', 'opacity', $sel, [ 'min' => 0, 'max' => 1, 'step' => 0.05 ] );
			$add( 'transform', esc_html__( 'Transform', 'bricks-react-bits' ), 'transform', 'transform', $sel );
		}
	}

	/** CSS selector of a part: its `selector` inside the element, or the tag the build gave it. */
	private static function part_selector( array $rbb, array $part, $state = '' ) {
		$inside = self::inside( $rbb );
		$list   = ! empty( $part['selector'] ) ? explode( ',', $part['selector'] ) : [ '[data-rbb-part=' . $part['key'] . ']' ];
		return implode(
			', ',
			array_map(
				function ( $one ) use ( $inside, $state ) {
					$one = trim( $one );
					// A state goes before a trailing ::before / ::after.
					if ( $state && preg_match( '/^(.*?)(::?(?:before|after))$/', $one, $m ) ) {
						return $inside . ' ' . $m[1] . $state . $m[2];
					}
					return $inside . ' ' . $one . $state;
				},
				$list
			)
		);
	}

	public function set_controls() {
		$layout = $this->layout();
		$rbb    = $this->rbb();

		if ( 'text' === $layout && ! isset( $rbb['controls']['tag'] ) ) {
			$this->controls['rbbTag'] = [
				'tab'         => 'content',
				'group'       => 'rbbContent',
				'label'       => esc_html__( 'HTML tag', 'bricks-react-bits' ),
				'type'        => 'select',
				'inline'      => true,
				'options'     => [
					'div'  => 'div',
					'h1'   => 'h1',
					'h2'   => 'h2',
					'h3'   => 'h3',
					'h4'   => 'h4',
					'h5'   => 'h5',
					'h6'   => 'h6',
					'p'    => 'p',
					'span' => 'span',
				],
				'placeholder' => 'div',
				'description' => esc_html__( 'Wrapper tag, for SEO and document outline.', 'bricks-react-bits' ),
			];
		}

		foreach ( (array) $rbb['controls'] as $key => $control ) {
			if ( ! empty( $control['rbbMenus'] ) ) {
				unset( $control['rbbMenus'] );
				$control['options'] = self::menus();
			}
			$this->controls[ $key ] = $control;
		}

		if ( ! empty( $this->rbb['action'] ) ) {
			$this->controls['rbbLink']      = [
				'tab'         => 'content',
				'group'       => 'rbbContent',
				'label'       => esc_html__( 'Link', 'bricks-react-bits' ),
				'type'        => 'link',
				'description' => esc_html__( 'Opened when the visitor completes the interaction.', 'bricks-react-bits' ),
			];
			$this->controls['rbbLinkDelay'] = [
				'tab'         => 'content',
				'group'       => 'rbbContent',
				'label'       => esc_html__( 'Link delay (ms)', 'bricks-react-bits' ),
				'type'        => 'number',
				'inline'      => true,
				'placeholder' => '0',
				'description' => esc_html__( 'Lets the animation finish before navigating.', 'bricks-react-bits' ),
			];
		}

		if ( Markup::is_crafterui( $rbb ) ) {
			$this->controls['rbbScheme'] = [
				'tab'         => 'content',
				'group'       => 'rbbColors',
				'label'       => esc_html__( 'Color scheme', 'bricks-react-bits' ),
				'type'        => 'select',
				'inline'      => true,
				'options'     => [
					'light' => esc_html__( 'Light', 'bricks-react-bits' ),
					'dark'  => esc_html__( 'Dark', 'bricks-react-bits' ),
				],
				'placeholder' => esc_html__( 'Light', 'bricks-react-bits' ),
				'description' => esc_html__( 'Palette of the component. A dark class on the page (Theme Toggle element) switches it to dark as well. The colors set below replace it.', 'bricks-react-bits' ),
			];
			$this->crafterui_controls( $rbb );
		}
		$this->part_controls( $rbb );

		if ( ! empty( $rbb['height'] ) ) {
			$this->controls['rbbHeight'] = [
				'tab'            => 'content',
				'group'          => 'rbbSize',
				'label'          => esc_html__( 'Height', 'bricks-react-bits' ),
				'type'           => 'text',
				'inline'         => true,
				'hasDynamicData' => false,
				'placeholder'    => (string) $rbb['height'],
				'description'    => esc_html__( 'This effect was designed to fill the screen. Any CSS height replaces the screen height: 600px, 80vh, auto…', 'bricks-react-bits' ),
			];
		}

		if ( self::has_text( $rbb ) ) {
			// Bricks' own Typography styles the element box, which the
			// component's stylesheet overrides; this one reaches its text.
			$this->controls['rbbTextFont'] = [
				'tab'         => 'content',
				'group'       => 'rbbText',
				'label'       => esc_html__( 'Typography', 'bricks-react-bits' ),
				'type'        => 'typography',
				'css'         => [ [ 'property' => 'font', 'selector' => self::inside( $rbb ) . ' *' ] ],
				'description' => esc_html__( 'Applies to all the text of the component, over its own styles.', 'bricks-react-bits' ),
			];
		}

		if ( Markup::has_heading( $rbb ) ) {
			$this->heading_controls();
		}

		$this->controls['rbbLoad'] = [
			'tab'         => 'content',
			'group'       => 'rbbLoading',
			'label'       => esc_html__( 'Load', 'bricks-react-bits' ),
			'type'        => 'select',
			'inline'      => true,
			'options'     => [
				'lazy'  => esc_html__( 'When near the viewport', 'bricks-react-bits' ),
				'eager' => esc_html__( 'Immediately', 'bricks-react-bits' ),
			],
			'placeholder' => ! empty( $this->rbb()['eager'] ) || in_array( $layout, [ 'cursor', 'overlay' ], true ) ? esc_html__( 'Immediately', 'bricks-react-bits' ) : esc_html__( 'When near the viewport', 'bricks-react-bits' ),
			'description' => esc_html__( 'Lazy loading keeps pages fast: the component code is downloaded only when it is about to be seen.', 'bricks-react-bits' ),
		];
		$this->controls['rbbMotion'] = [
			'tab'         => 'content',
			'group'       => 'rbbLoading',
			'label'       => esc_html__( 'Keep animated for reduced motion', 'bricks-react-bits' ),
			'type'        => 'checkbox',
			'description' => esc_html__( 'Only used when “Respect reduced motion” is enabled in Settings › React Bits.', 'bricks-react-bits' ),
		];
	}

	/** Heading and text added over, above or below the component (Markup::heading). */
	private function heading_controls() {
		$box   = '.rbb-heading';
		$title = '.rbb-heading > .rbb-heading-title';
		$text  = '.rbb-heading > .rbb-heading-text';
		$base  = [
			'tab'   => 'content',
			'group' => 'rbbHeading',
		];
		$css   = function ( $property, $selector ) {
			return [ [ 'property' => $property, 'selector' => $selector ] ];
		};
		$list  = [
			'rbbHeading'             => [
				'label'       => esc_html__( 'Heading', 'bricks-react-bits' ),
				'type'        => 'text',
				'description' => esc_html__( 'Empty: no heading.', 'bricks-react-bits' ),
			],
			'rbbHeadingTag'          => [
				'label'       => esc_html__( 'HTML tag', 'bricks-react-bits' ),
				'type'        => 'select',
				'inline'      => true,
				'options'     => [
					'h1'  => 'h1',
					'h2'  => 'h2',
					'h3'  => 'h3',
					'h4'  => 'h4',
					'h5'  => 'h5',
					'h6'  => 'h6',
					'p'   => 'p',
					'div' => 'div',
				],
				'placeholder' => 'h2',
			],
			'rbbHeadingText'         => [
				'label'       => esc_html__( 'Text under the heading', 'bricks-react-bits' ),
				'type'        => 'textarea',
				'description' => esc_html__( 'Optional. Line breaks are kept.', 'bricks-react-bits' ),
			],
			'rbbHeadingPosition'     => [
				'label'       => esc_html__( 'Position', 'bricks-react-bits' ),
				'type'        => 'select',
				'options'     => [
					'over-top'    => esc_html__( 'Over the element, top', 'bricks-react-bits' ),
					'over-center' => esc_html__( 'Over the element, middle', 'bricks-react-bits' ),
					'over-bottom' => esc_html__( 'Over the element, bottom', 'bricks-react-bits' ),
					'above'       => esc_html__( 'Above the element', 'bricks-react-bits' ),
					'below'       => esc_html__( 'Below the element', 'bricks-react-bits' ),
				],
				'placeholder' => esc_html__( 'Over the element, top', 'bricks-react-bits' ),
				'description' => esc_html__( 'Over the element, the heading lets clicks and drags through to the component.', 'bricks-react-bits' ),
			],
			'rbbHeadingAlign'        => [
				'label'       => esc_html__( 'Alignment', 'bricks-react-bits' ),
				'type'        => 'text-align',
				'inline'      => true,
				'css'         => array_merge( $css( 'text-align', $box ), $css( 'justify-items', $box ) ),
				'placeholder' => 'center',
			],
			'rbbHeadingTypography'   => [
				'label' => esc_html__( 'Heading typography', 'bricks-react-bits' ),
				'type'  => 'typography',
				'css'   => $css( 'font', $title ),
			],
			'rbbHeadingTextTypography' => [
				'label' => esc_html__( 'Text typography', 'bricks-react-bits' ),
				'type'  => 'typography',
				'css'   => $css( 'font', $text ),
			],
			'rbbHeadingMaxWidth'     => [
				'label'       => esc_html__( 'Max width', 'bricks-react-bits' ),
				'type'        => 'number',
				'units'       => true,
				'inline'      => true,
				'css'         => $css( 'max-width', $title . ', ' . $text ),
				'placeholder' => 'none',
			],
			'rbbHeadingGap'          => [
				'label'       => esc_html__( 'Space between heading and text', 'bricks-react-bits' ),
				'type'        => 'number',
				'units'       => true,
				'inline'      => true,
				'css'         => $css( 'row-gap', $box ),
				'placeholder' => '0.5em',
			],
			'rbbHeadingPadding'      => [
				'label' => esc_html__( 'Padding', 'bricks-react-bits' ),
				'type'  => 'dimensions',
				'css'   => $css( 'padding', $box ),
			],
			'rbbHeadingBackground'   => [
				'label' => esc_html__( 'Background', 'bricks-react-bits' ),
				'type'  => 'color',
				'css'   => $css( 'background-color', $box ),
			],
		];
		foreach ( $list as $key => $control ) {
			$this->controls[ $key ] = array_merge( $base, $control );
		}
	}

	/** The site's navigation menus, for the "WordPress menu" controls. */
	private static function menus() {
		$out = [];
		foreach ( (array) wp_get_nav_menus() as $menu ) {
			$out[ (string) $menu->term_id ] = $menu->name;
		}
		return $out;
	}

	public function get_nestable_children() {
		$rbb = $this->rbb();
		return isset( $rbb['children'] ) ? $rbb['children'] : [];
	}

	public function enqueue_scripts() {
		Assets::enqueue();

		// Icon fonts picked in icon controls (Bricks only auto-loads them for its own elements).
		$rbb     = $this->rbb();
		$demos   = array_filter( array_column( $rbb['props'], 'demo' ) );
		$encoded = wp_json_encode( [ $this->settings, $demos ] );
		if ( $encoded && false !== strpos( $encoded, '"library":"' ) ) {
			$handles = [
				'fontawesome' => [ 'bricks-font-awesome-6', 'bricks-font-awesome-6-brands', 'bricks-font-awesome' ],
				'ionicons'    => [ 'bricks-ionicons' ],
				'themify'     => [ 'bricks-themify-icons' ],
			];
			foreach ( $handles as $needle => $list ) {
				if ( false !== stripos( $encoded, '"library":"' . $needle ) ) {
					foreach ( $list as $handle ) {
						if ( wp_style_is( $handle, 'registered' ) ) {
							wp_enqueue_style( $handle );
						}
					}
				}
			}
		}
	}

	public function render() {
		$settings = is_array( $this->settings ) ? $this->settings : [];
		$rbb      = $this->rbb();

		$this->set_attribute( '_root', 'class', Markup::classes( $rbb ) );
		$children = $this->nestable && class_exists( '\Bricks\Frontend' ) ? \Bricks\Frontend::render_children( $this ) : ( $this->nestable ? '' : null );

		// First element of the page: inline CSS and preloads (front end only).
		$html  = Assets::page_head( $rbb['slug'], Markup::is_eager( $rbb, $settings ) );
		$html .= Markup::render( $rbb, $settings, $this->render_attributes( '_root' ), $children, $this );

		if ( ! Assets::is_built() && function_exists( 'current_user_can' ) && current_user_can( 'edit_posts' ) ) {
			// Only editors see this: the plugin was installed without its compiled scripts.
			$html .= '<div class="rbb-error">' . esc_html__( 'React Bits: compiled scripts missing (assets/dist). Install the bricks-react-bits.zip of a GitHub release.', 'bricks-react-bits' ) . '</div>';
		}

		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in Markup, children rendered by Bricks.
	}
}
