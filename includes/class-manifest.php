<?php
/**
 * Read access to the generated element manifest.
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

final class Manifest {

	/** @var array<string, array>|null */
	private static $elements = null;

	/** @var array<string, string>|null */
	private static $categories = null;

	/**
	 * All elements, keyed by slug (element name without the `rbb-` prefix).
	 *
	 * @return array<string, array>
	 */
	public static function all() {
		if ( null === self::$elements ) {
			self::$elements = require RBB_DIR . 'includes/generated/manifest.php';
		}
		return self::$elements;
	}

	/**
	 * @param string $slug Element slug, with or without the `rbb-` prefix.
	 * @return array
	 */
	public static function get( $slug ) {
		$slug = 0 === strpos( $slug, 'rbb-' ) ? substr( $slug, 4 ) : $slug;
		$all  = self::all();
		return isset( $all[ $slug ] ) ? $all[ $slug ] : [];
	}

	/**
	 * Builder category labels, keyed by category id.
	 *
	 * @return array<string, string>
	 */
	public static function categories() {
		if ( null === self::$categories ) {
			self::$categories = require RBB_DIR . 'includes/generated/categories.php';
		}
		return self::$categories;
	}

	/** Element class name for a slug (see includes/generated/elements.php). */
	public static function class_name( $slug ) {
		return 'BricksReactBits\\Elements\\' . implode( '_', array_map( 'ucfirst', explode( '-', $slug ) ) );
	}
}
