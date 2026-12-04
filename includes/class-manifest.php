<?php
/**
 * Read access to the generated element manifest.
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

final class Manifest {

	/** @var array<string, array>|null Light index (generated/index.php). */
	private static $index = null;

	/** @var array<string, array> Full entries loaded so far. */
	private static $full = [];

	/** @var array<string, string>|null */
	private static $categories = null;

	/**
	 * Every element's light entry (label, category, layout…), keyed by slug.
	 * Controls and prop mapping are not included: see get().
	 *
	 * @return array<string, array>
	 */
	public static function all() {
		if ( null === self::$index ) {
			// Kept as the opcache-shared array: never modified, so never copied.
			self::$index = require RBB_DIR . 'includes/generated/index.php';
		}
		return self::$index;
	}

	/** Strips the `rbb-` prefix of a Bricks element name. */
	public static function slug( $name ) {
		return 0 === strpos( (string) $name, 'rbb-' ) ? substr( $name, 4 ) : (string) $name;
	}

	/**
	 * Light entry of one element.
	 *
	 * @param string $slug Element slug, with or without the `rbb-` prefix.
	 * @return array
	 */
	public static function meta( $slug ) {
		$all  = self::all();
		$slug = self::slug( $slug );
		if ( ! isset( $all[ $slug ] ) ) {
			return [];
		}
		$entry         = $all[ $slug ];
		$entry['slug'] = $slug;
		return $entry;
	}

	/**
	 * Whether what the element needs is there (WooCommerce elements need
	 * WooCommerce active). Unavailable elements are not registered.
	 *
	 * @param string $slug Element slug.
	 * @return bool
	 */
	public static function available( $slug ) {
		$meta = self::meta( $slug );
		if ( isset( $meta['requires'] ) && 'woocommerce' === $meta['requires'] ) {
			return class_exists( 'WooCommerce' );
		}
		return true;
	}

	/**
	 * Full entry of one element: light entry plus groups, controls, props and
	 * default children. Loaded from its own file, only when needed.
	 *
	 * @param string $slug Element slug, with or without the `rbb-` prefix.
	 * @return array
	 */
	public static function get( $slug ) {
		$slug = self::slug( $slug );
		if ( isset( self::$full[ $slug ] ) ) {
			return self::$full[ $slug ];
		}
		$meta = self::meta( $slug );
		if ( ! $meta || ! preg_match( '/^[a-z0-9-]+$/', $slug ) ) {
			return [];
		}
		$detail = require RBB_DIR . 'includes/generated/elements/' . $slug . '.php';
		self::$full[ $slug ] = array_merge( $meta, is_array( $detail ) ? $detail : [] );
		return self::$full[ $slug ];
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
