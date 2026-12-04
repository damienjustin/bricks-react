<?php
/**
 * Bootstrap: registers the Bricks elements and wires the services.
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

final class Plugin {

	/** @var Plugin|null */
	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		Assets::init();
		Updater::init();
		Usage::init();
		add_action( 'rest_api_init', [ 'BricksReactBits\\Admin', 'routes' ] );
		if ( is_admin() ) {
			Settings::init();
			Admin::init();
			Preview::init();
		}
		add_action( 'init', [ $this, 'load_translations' ], 1 );
		// Bricks registers its own elements on init (10).
		add_action( 'init', [ $this, 'register_elements' ], 11 );
		add_filter( 'bricks/builder/i18n', [ $this, 'categories' ] );
		add_action( 'admin_notices', [ $this, 'missing_build_notice' ] );
	}

	public function load_translations() {
		load_plugin_textdomain( 'bricks-react-bits', false, dirname( RBB_BASENAME ) . '/languages' );
	}

	public function register_elements() {
		if ( ! class_exists( '\Bricks\Elements' ) || ! class_exists( '\Bricks\Element' ) ) {
			return;
		}
		require_once RBB_DIR . 'includes/class-element.php';

		// Elements turned off in the dashboard are not registered at all: lighter builder, less work per request.
		$file     = RBB_DIR . 'includes/generated/elements.php';
		$disabled = array_flip( Settings::disabled() );
		foreach ( array_keys( Manifest::all() ) as $slug ) {
			if ( isset( $disabled[ $slug ] ) || ! Manifest::available( $slug ) ) {
				continue;
			}
			\Bricks\Elements::register_element( $file, 'rbb-' . $slug, Manifest::class_name( $slug ) );
		}
	}

	/** Builder labels of the "React Bits · …" element categories. */
	public function categories( $i18n ) {
		foreach ( Manifest::categories() as $key => $label ) {
			$i18n[ $key ] = $label;
		}
		return $i18n;
	}

	/** Installed from the source code instead of a release zip: the compiled scripts are missing. */
	public function missing_build_notice() {
		if ( Assets::is_built() || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-error"><p>';
		echo esc_html__( 'React Bits for Bricks: compiled assets are missing. Install the plugin from the bricks-react-bits.zip file of a GitHub release (or run “npm run build”).', 'bricks-react-bits' );
		echo '</p></div>';
	}
}
