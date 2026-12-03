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
		if ( is_admin() ) {
			Settings::init();
		}
		// Bricks registers its own elements on init (10).
		add_action( 'init', [ $this, 'register_elements' ], 11 );
		add_filter( 'bricks/builder/i18n', [ $this, 'categories' ] );
		add_action( 'admin_notices', [ $this, 'missing_build_notice' ] );
	}

	public function register_elements() {
		if ( ! class_exists( '\Bricks\Elements' ) || ! class_exists( '\Bricks\Element' ) ) {
			return;
		}
		require_once RBB_DIR . 'includes/class-element.php';

		$file = RBB_DIR . 'includes/generated/elements.php';
		foreach ( array_keys( Manifest::all() ) as $slug ) {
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
		if ( file_exists( RBB_DIR . 'assets/dist/runtime.js' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-error"><p>';
		echo esc_html__( 'React Bits for Bricks: compiled assets are missing. Install the plugin from the bricks-react-bits.zip file of a GitHub release (or run “npm run build”).', 'bricks-react-bits' );
		echo '</p></div>';
	}
}
