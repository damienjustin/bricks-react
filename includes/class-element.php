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
		if ( Markup::is_crafterui( $rbb ) && ! isset( $this->control_groups['rbbAppearance'] ) ) {
			$this->control_groups['rbbAppearance'] = [
				'title' => esc_html__( 'Appearance', 'bricks-react-bits' ),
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
				'group'       => 'rbbAppearance',
				'label'       => esc_html__( 'Color scheme', 'bricks-react-bits' ),
				'type'        => 'select',
				'inline'      => true,
				'options'     => [
					'light' => esc_html__( 'Light', 'bricks-react-bits' ),
					'dark'  => esc_html__( 'Dark', 'bricks-react-bits' ),
				],
				'placeholder' => esc_html__( 'Light', 'bricks-react-bits' ),
				'description' => esc_html__( 'Palette of the component. A dark class on the page (Theme Toggle element) switches it to dark as well.', 'bricks-react-bits' ),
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
