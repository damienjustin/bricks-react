<?php
/**
 * Front-end assets: a ~2 KB module loader plus 2 KB of CSS inlined with the
 * first element. Component code is split into chunks the loader imports on
 * demand; the chunks every page needs are preloaded in parallel.
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

final class Assets {

	const HANDLE = 'rbb-runtime';

	/** @var bool Inline CSS and core preloads already printed on this page. */
	private static $head_done = false;

	/** @var array<string, true> Elements whose chunks were already preloaded. */
	private static $preloaded = [];

	/** @var array|null assets/dist/preload.php */
	private static $map = null;

	public static function init() {
		add_action( 'wp_enqueue_scripts', [ __CLASS__, 'register' ], 5 );
		add_action( 'wp_enqueue_scripts', [ __CLASS__, 'enqueue_in_builder' ], 20 );
		add_filter( 'script_loader_tag', [ __CLASS__, 'module_tag' ], 10, 2 );
		add_action( 'wp_head', [ __CLASS__, 'transition_head' ], 1 );
	}

	/** Page transition elements (Hyperiux): they cover the page as it is left, then reveal the next one. */
	const TRANSITIONS = [ 'hx-block-transition', 'hx-chess-grid-transition' ];

	/**
	 * When the site uses a page transition, keeps the page hidden until the
	 * transition reveals it, when the visitor arrives through one (flag set by
	 * src/hyperiux/next-transition-router.ts as the previous page is left).
	 * Never longer than 3 s, whatever happens to the scripts.
	 */
	public static function transition_head() {
		if ( self::in_builder() || is_admin() ) {
			return;
		}
		$used = array_intersect( self::TRANSITIONS, array_keys( Usage::map() ) );
		if ( ! $used ) {
			return;
		}
		if ( ! array_diff( $used, Settings::disabled() ) ) {
			return;
		}
		echo '<style id="rbb-transition">.rbb-transitioning body{visibility:hidden}.rbb-transitioning [data-rbb^="hx-"][data-rbb$="-transition"]{visibility:visible}</style>' . "\n";
		echo "<script id=\"rbb-transition-js\">try{if(sessionStorage.getItem('rbbTransition')==='1'){var d=document.documentElement;d.classList.add('rbb-transitioning');setTimeout(function(){d.classList.remove('rbb-transitioning')},3000)}}catch(e){}</script>\n";
	}

	public static function register() {
		$version = self::version();

		wp_register_style( self::HANDLE, self::css_url(), [], $version );
		wp_register_script( self::HANDLE, RBB_URL . 'assets/dist/runtime.js', [], $version, [ 'in_footer' => true ] );

		$config = [
			'builder'       => self::is_builder(),
			'lazyMargin'    => Settings::get( 'lazy_margin' ) . 'px 0px',
			'reducedMotion' => Settings::get( 'reduced_motion' ) ? 'static' : 'ignore',
			'debug'         => defined( 'WP_DEBUG' ) && WP_DEBUG,
		];
		$woo = Woo::config();
		if ( $woo ) {
			$config['woo'] = $woo;
		}
		// rbbMount exists before the module loads: Bricks may call it as soon as an element renders.
		wp_add_inline_script( self::HANDLE, 'window.rbbConfig=' . wp_json_encode( $config ) . ';window.rbbMount=window.rbbMount||function(){};', 'before' );
	}

	/** Called by each element while rendering: assets load only on pages that use them. */
	public static function enqueue() {
		if ( ! wp_script_is( self::HANDLE, 'registered' ) ) {
			self::register();
		}
		// On the front end the CSS is inlined by page_head(): no extra request.
		if ( self::in_builder() ) {
			wp_enqueue_style( self::HANDLE );
		}
		wp_enqueue_script( self::HANDLE );
	}

	/**
	 * Printed just before an element, front end only. The first element of a
	 * page brings the CSS (inline, so no render-blocking request and no layout
	 * shift) and preloads the loader with React, so they download in parallel
	 * instead of one after the other. Elements that start immediately (cursors,
	 * overlays, “Load: immediately”) also preload their own chunks.
	 *
	 * @param string $slug  Element slug.
	 * @param bool   $eager Whether the element loads immediately.
	 * @return string
	 */
	public static function page_head( $slug, $eager ) {
		if ( self::in_builder() || ! self::is_built() ) {
			return '';
		}
		$html = '';
		$map  = self::preload_map();
		$base = RBB_URL . 'assets/dist/';

		if ( ! self::$head_done ) {
			self::$head_done = true;
			$css             = self::inline_css();
			if ( '' !== $css ) {
				$html .= '<style id="rbb-css">' . $css . '</style>';
			}
			if ( $map ) {
				$html .= self::preload_link( add_query_arg( 'ver', self::version(), $base . $map['runtime'] ) );
				foreach ( $map['core'] as $file ) {
					$html .= self::preload_link( $base . $file );
				}
			}
		}

		if ( $eager && $map && empty( self::$preloaded[ $slug ] ) && isset( $map['elements'][ $slug ] ) ) {
			self::$preloaded[ $slug ] = true;
			foreach ( $map['elements'][ $slug ]['css'] as $file ) {
				$html .= '<link rel="stylesheet" href="' . esc_url( $base . $file ) . '">';
			}
			foreach ( $map['elements'][ $slug ]['js'] as $file ) {
				$html .= self::preload_link( $base . $file );
			}
		}
		return $html;
	}

	private static function preload_link( $url ) {
		return '<link rel="modulepreload" href="' . esc_url( $url ) . '">';
	}

	/** @return array{runtime: string, core: string[], elements: array}|array */
	public static function preload_map() {
		if ( null === self::$map ) {
			$file      = RBB_DIR . 'assets/dist/preload.php';
			self::$map = is_readable( $file ) ? (array) require $file : [];
		}
		return self::$map;
	}

	/** Minified build of assets/css/rbb.css (the source file during development). */
	private static function inline_css() {
		$file = RBB_DIR . 'assets/dist/rbb.css';
		if ( ! is_readable( $file ) ) {
			$file = RBB_DIR . 'assets/css/rbb.css';
		}
		$css = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
		return str_replace( '</', '<\\/', $css );
	}

	public static function css_url() {
		return is_readable( RBB_DIR . 'assets/dist/rbb.css' ) ? RBB_URL . 'assets/dist/rbb.css' : RBB_URL . 'assets/css/rbb.css';
	}

	/** Builder canvas or a builder render request: assets load the classic way there. */
	public static function in_builder() {
		return self::is_builder() || ( function_exists( 'bricks_is_builder_call' ) && bricks_is_builder_call() );
	}

	/** The builder canvas renders elements over AJAX: load the runtime upfront. */
	public static function enqueue_in_builder() {
		if ( self::is_builder() ) {
			self::enqueue();
		}
	}

	/** Chunks use `import`, so the loader must be an ES module. */
	public static function module_tag( $tag, $handle ) {
		if ( self::HANDLE !== $handle || false !== strpos( $tag, 'type="module"' ) ) {
			return $tag;
		}
		$tag = preg_replace( '/<script(?![^>]*\bid="rbb-runtime-js-(?:before|after)")([^>]*)\ssrc=/', '<script type="module"$1 src=', $tag, 1 );
		return str_replace( " type='text/javascript'", '', $tag );
	}

	/** False when installed from source without running the build. */
	public static function is_built() {
		return file_exists( RBB_DIR . 'assets/dist/runtime.js' );
	}

	public static function is_builder() {
		return function_exists( 'bricks_is_builder_iframe' ) && bricks_is_builder_iframe();
	}

	/** Cache-busting version: the plugin version, plus build time in development. */
	public static function version() {
		$file = RBB_DIR . 'assets/dist/runtime.js';
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG && file_exists( $file ) ) {
			return RBB_VERSION . '.' . filemtime( $file );
		}
		return RBB_VERSION;
	}
}
