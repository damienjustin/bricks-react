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

	/** @var array Manifest entry. */
	protected $rbb = [];

	public function __construct( $element = null ) {
		$this->rbb      = Manifest::get( $this->name );
		$this->category = isset( $this->rbb['category'] ) ? $this->rbb['category'] : $this->category;
		$this->icon     = isset( $this->rbb['icon'] ) ? $this->rbb['icon'] : $this->icon;
		$this->nestable = ! empty( $this->rbb['nestable'] );
		parent::__construct( $element );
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
		foreach ( (array) ( isset( $this->rbb['groups'] ) ? $this->rbb['groups'] : [] ) as $key => $title ) {
			$this->control_groups[ $key ] = [
				'title' => esc_html( $title ),
				'tab'   => 'content',
			];
		}
		$this->control_groups['rbbLoading'] = [
			'title' => esc_html__( 'Loading & behaviour', 'bricks-react-bits' ),
			'tab'   => 'content',
		];
	}

	public function set_controls() {
		$layout = $this->layout();

		if ( 'text' === $layout && ! isset( $this->rbb['controls']['tag'] ) ) {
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

		foreach ( (array) $this->rbb['controls'] as $key => $control ) {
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
			'placeholder' => in_array( $layout, [ 'cursor', 'overlay' ], true ) ? esc_html__( 'Immediately', 'bricks-react-bits' ) : esc_html__( 'When near the viewport', 'bricks-react-bits' ),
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

	public function get_nestable_children() {
		return isset( $this->rbb['children'] ) ? $this->rbb['children'] : [];
	}

	public function enqueue_scripts() {
		Assets::enqueue();

		// Icon fonts picked in icon controls (Bricks only auto-loads them for its own elements).
		$demos   = array_filter( array_column( $this->rbb['props'], 'demo' ) );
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
		$layout   = $this->layout();
		$slug     = substr( $this->name, 4 );
		$props    = Props::build( $this->rbb, $settings, $this );

		$classes = [ 'rbb', 'rbb--' . $layout ];
		if ( ! empty( $this->rbb['slots'] ) ) {
			$classes[] = 'rbb--slots';
			$classes[] = 'rbb--slots-' . $this->rbb['slots'];
		}
		$this->set_attribute( '_root', 'class', $classes );

		$load = ! empty( $settings['rbbLoad'] ) ? $settings['rbbLoad'] : ( in_array( $layout, [ 'cursor', 'overlay' ], true ) ? 'eager' : 'lazy' );

		$data = sprintf(
			' data-rbb="%1$s" data-rbb-label="%2$s" data-rbb-props="%3$s"%4$s%5$s',
			esc_attr( $slug ),
			esc_attr( $this->get_label() ),
			esc_attr( wp_json_encode( (object) $props, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ),
			'eager' === $load ? ' data-rbb-load="eager"' : '',
			! empty( $settings['rbbMotion'] ) ? ' data-rbb-motion="keep"' : ''
		);

		$tag = 'div';
		if ( 'text' === $layout && ! empty( $settings['rbbTag'] ) && preg_match( '/^(div|h[1-6]|p|span)$/', $settings['rbbTag'] ) ) {
			$tag = $settings['rbbTag'];
		}
		$mount_tag = 'text' === $layout || 'inline' === $layout ? 'span' : 'div';
		$aria      = in_array( $layout, [ 'background', 'cursor', 'overlay' ], true ) ? ' aria-hidden="true"' : '';

		$html  = '<' . $tag . ' ' . $this->render_attributes( '_root' ) . $data . '>';
		$html .= '<' . $mount_tag . ' class="rbb-mount"' . $aria . '>' . $this->fallback( $props, $tag ) . '</' . $mount_tag . '>';

		if ( $this->nestable ) {
			$children = class_exists( '\Bricks\Frontend' ) ? \Bricks\Frontend::render_children( $this ) : '';
			$class    = 'background' === $layout ? 'rbb-content' : 'rbb-children';
			$html    .= '<div class="' . $class . '">' . $children . '</div>';
		}

		$html .= '</' . $tag . '>';

		if ( ! Assets::is_built() && function_exists( 'current_user_can' ) && current_user_can( 'edit_posts' ) ) {
			// Only editors see this: the plugin was installed without its compiled scripts.
			$html .= '<div class="rbb-error">' . esc_html__( 'React Bits: compiled scripts missing (assets/dist). Install the bricks-react-bits.zip of a GitHub release.', 'bricks-react-bits' ) . '</div>';
		}

		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributes and fallback escaped above, children rendered by Bricks.
	}

	/**
	 * Server-rendered content shown until React takes over: real text for
	 * search engines and no layout shift for text animations.
	 */
	protected function fallback( array $props, $root_tag = 'div' ) {
		if ( 'text' !== $this->layout() ) {
			return '';
		}
		$text = '';
		foreach ( [ 'text', 'children', 'sentence', 'label', 'marqueeText', 'texts', 'words' ] as $key ) {
			if ( empty( $props[ $key ] ) ) {
				continue;
			}
			$text = is_array( $props[ $key ] ) ? (string) reset( $props[ $key ] ) : (string) $props[ $key ];
			break;
		}
		if ( '' === $text ) {
			return '';
		}
		$tag = ! empty( $props['tag'] ) && preg_match( '/^(h[1-6]|p|span|div)$/', $props['tag'] ) ? $props['tag'] : 'span';
		if ( ! empty( $props['as'] ) && preg_match( '/^(h[1-6]|p|span|div)$/', $props['as'] ) ) {
			$tag = $props['as'];
		}
		// Block tags inside <p>/<span> would break the HTML parser's nesting.
		if ( in_array( $root_tag, [ 'p', 'span' ], true ) ) {
			$tag = 'span';
		}
		return '<' . $tag . ' class="rbb-fallback">' . esc_html( $text ) . '</' . $tag . '>';
	}
}
