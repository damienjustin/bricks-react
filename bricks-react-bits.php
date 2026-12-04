<?php
/**
 * Plugin Name:       React Bits for Bricks
 * Plugin URI:        https://bloomin.agency
 * Description:       Every React Bits and CrafterUI component as a native, drag-and-drop Bricks Builder element, with a dashboard to turn each one on or off. Self-contained: React and all libraries are bundled and loaded only where used. By Bloomin.
 * Version:           1.9.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Bloomin
 * Author URI:        https://bloomin.agency
 * License:           Private use — see LICENSE (React Bits components: MIT + Commons Clause)
 * Text Domain:       bricks-react-bits
 * Update URI:        https://github.com/damienjustin/bricks-react
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

define( 'RBB_VERSION', '1.9.0' );
define( 'RBB_FILE', __FILE__ );
define( 'RBB_DIR', plugin_dir_path( __FILE__ ) );
define( 'RBB_URL', plugin_dir_url( __FILE__ ) );
define( 'RBB_BASENAME', plugin_basename( __FILE__ ) );

if ( ! defined( 'RBB_GITHUB_REPO' ) ) {
	// Repository that publishes the releases this plugin updates from.
	define( 'RBB_GITHUB_REPO', 'damienjustin/bricks-react' );
}

require_once RBB_DIR . 'includes/class-manifest.php';
require_once RBB_DIR . 'includes/class-props.php';
require_once RBB_DIR . 'includes/class-markup.php';
require_once RBB_DIR . 'includes/class-woo.php';
require_once RBB_DIR . 'includes/class-assets.php';
require_once RBB_DIR . 'includes/class-settings.php';
require_once RBB_DIR . 'includes/class-usage.php';
require_once RBB_DIR . 'includes/class-preview.php';
require_once RBB_DIR . 'includes/class-admin.php';
require_once RBB_DIR . 'includes/class-updater.php';
require_once RBB_DIR . 'includes/class-plugin.php';

BricksReactBits\Plugin::instance();
