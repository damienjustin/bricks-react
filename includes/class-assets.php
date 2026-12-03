<?php
/**
 * Front-end assets: a ~2 KB module loader plus a small stylesheet.
 * Component code is split into chunks the loader imports on demand.
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

final class Assets {

	const HANDLE = 'rbb-runtime';

	public static function init() {
		add_action( 'wp_enqueue_scripts', [ __CLASS__, 'register' ], 5 );
		add_action( 'wp_enqueue_scripts', [ __CLASS__, 'enqueue_in_builder' ], 20 );
		add_filter( 'script_loader_tag', [ __CLASS__, 'module_tag' ], 10, 2 );
	}

	public static function register() {
		$version = self::version();

		wp_register_style( self::HANDLE, RBB_URL . 'assets/css/rbb.css', [], $version );
		wp_register_script( self::HANDLE, RBB_URL . 'assets/dist/runtime.js', [], $version, [ 'in_footer' => true ] );

		$config = [
			'builder'       => self::is_builder(),
			'lazyMargin'    => Settings::get( 'lazy_margin' ) . 'px 0px',
			'reducedMotion' => Settings::get( 'reduced_motion' ) ? 'static' : 'ignore',
			'debug'         => defined( 'WP_DEBUG' ) && WP_DEBUG,
		];
		// rbbMount exists before the module loads: Bricks may call it as soon as an element renders.
		wp_add_inline_script( self::HANDLE, 'window.rbbConfig=' . wp_json_encode( $config ) . ';window.rbbMount=window.rbbMount||function(){};', 'before' );
	}

	/** Called by each element while rendering: assets load only on pages that use them. */
	public static function enqueue() {
		if ( ! wp_script_is( self::HANDLE, 'registered' ) ) {
			self::register();
		}
		wp_enqueue_style( self::HANDLE );
		wp_enqueue_script( self::HANDLE );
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
	private static function version() {
		$file = RBB_DIR . 'assets/dist/runtime.js';
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG && file_exists( $file ) ) {
			return RBB_VERSION . '.' . filemtime( $file );
		}
		return RBB_VERSION;
	}
}
