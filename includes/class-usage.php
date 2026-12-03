<?php
/**
 * Where each element is used: pages, templates, headers and footers built
 * with Bricks, plus global elements and components. Shown in the dashboard
 * so nothing in use gets switched off by mistake.
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

final class Usage {

	const CACHE = 'rbb_usage';

	public static function init() {
		foreach ( [ 'added_post_meta', 'updated_post_meta', 'deleted_post_meta' ] as $hook ) {
			add_action( $hook, [ __CLASS__, 'meta_changed' ], 10, 3 );
		}
		foreach ( [ 'trashed_post', 'untrashed_post', 'deleted_post' ] as $hook ) {
			add_action( $hook, [ __CLASS__, 'flush' ] );
		}
		foreach ( self::option_keys() as $option ) {
			add_action( 'update_option_' . $option, [ __CLASS__, 'flush' ] );
		}
	}

	/** Post meta keys where Bricks stores its element trees. */
	private static function meta_keys() {
		return [
			defined( 'BRICKS_DB_PAGE_CONTENT' ) ? BRICKS_DB_PAGE_CONTENT : '_bricks_page_content_2',
			defined( 'BRICKS_DB_PAGE_HEADER' ) ? BRICKS_DB_PAGE_HEADER : '_bricks_page_header_2',
			defined( 'BRICKS_DB_PAGE_FOOTER' ) ? BRICKS_DB_PAGE_FOOTER : '_bricks_page_footer_2',
		];
	}

	/** Options holding reusable Bricks elements. */
	private static function option_keys() {
		return [
			defined( 'BRICKS_DB_GLOBAL_ELEMENTS' ) ? BRICKS_DB_GLOBAL_ELEMENTS : 'bricks_global_elements',
			defined( 'BRICKS_DB_COMPONENTS' ) ? BRICKS_DB_COMPONENTS : 'bricks_components',
		];
	}

	public static function meta_changed( $meta_id, $post_id, $key ) {
		if ( in_array( $key, self::meta_keys(), true ) ) {
			self::flush();
		}
	}

	public static function flush() {
		delete_transient( self::CACHE );
	}

	/**
	 * @return array<string, int[]> Slug → IDs of the posts using it (0 = global element or component).
	 */
	public static function map() {
		$cached = get_transient( self::CACHE );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		global $wpdb;
		$keys         = self::meta_keys();
		$placeholders = implode( ',', array_fill( 0, count( $keys ), '%s' ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- cached above, invalidated when Bricks saves.
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- placeholders built above.
				"SELECT m.post_id, m.meta_value FROM {$wpdb->postmeta} m INNER JOIN {$wpdb->posts} p ON p.ID = m.post_id
				WHERE m.meta_key IN ($placeholders) AND m.meta_value LIKE %s AND p.post_status NOT IN ('trash', 'auto-draft', 'inherit')",
				array_merge( $keys, [ '%' . $wpdb->esc_like( '"rbb-' ) . '%' ] )
			)
		);

		$map = [];
		foreach ( (array) $rows as $row ) {
			foreach ( self::names( maybe_unserialize( $row->meta_value ) ) as $slug ) {
				$map[ $slug ][ (int) $row->post_id ] = true;
			}
		}
		foreach ( self::option_keys() as $option ) {
			foreach ( self::names( get_option( $option, [] ) ) as $slug ) {
				$map[ $slug ][0] = true;
			}
		}
		$map = array_map( 'array_keys', $map );

		set_transient( self::CACHE, $map, DAY_IN_SECONDS );
		return $map;
	}

	/**
	 * Element slugs found anywhere in a Bricks element tree.
	 *
	 * @param mixed $data Element tree (array, or JSON in older data).
	 * @return string[]
	 */
	private static function names( $data ) {
		if ( is_string( $data ) && '' !== $data && ( '[' === $data[0] || '{' === $data[0] ) ) {
			$data = json_decode( $data, true );
		}
		if ( ! is_array( $data ) ) {
			return [];
		}
		$found = [];
		array_walk_recursive(
			$data,
			static function ( $value, $key ) use ( &$found ) {
				if ( 'name' === $key && is_string( $value ) && 0 === strpos( $value, 'rbb-' ) ) {
					$found[ substr( $value, 4 ) ] = true;
				}
			}
		);
		return array_keys( $found );
	}
}
