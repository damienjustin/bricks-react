<?php
/**
 * Writes one test page per element to tests/pages/, using the plugin's own
 * Preview page (the dashboard's live preview): manifest → default settings →
 * Props → Markup. WordPress is replaced by a few stand-ins.
 *
 * Usage: php tests/render-pages.php [--capture]
 *   --capture  settings tweaks for thumbnails (no network-only features)
 * Then:  node tests/check-pages.mjs   (checks each page in Chromium)
 */

// phpcs:disable
define( 'ABSPATH', __DIR__ . '/' );

function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return esc_attr( $s ); }
function esc_url_raw( $s ) { return filter_var( $s, FILTER_SANITIZE_URL ); }
function esc_html__( $s ) { return $s; }
function __( $s ) { return $s; }
function esc_attr__( $s ) { return esc_attr( $s ); }
function wp_unique_id( $p = '' ) { static $n = 0; return $p . ( ++$n ); }
function wp_json_encode( $v, $f = 0 ) { return json_encode( $v, $f ); }
function wp_strip_all_tags( $s ) { return strip_tags( $s ); }
function wp_kses_post( $s ) { return $s; }
function wp_get_attachment_image_url() { return false; }
function get_permalink() { return '#'; }
function get_the_ID() { return 1; }
function sanitize_key( $s ) { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $s ) ); }
function sanitize_title( $s ) { return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $s ) ), '-' ); }
function wp_parse_url( $u, $c = -1 ) { return parse_url( $u, $c ); }
function add_action() {}
function add_filter() {}

$root = dirname( __DIR__ );
define( 'RBB_DIR', $root . '/' );
define( 'RBB_URL', '/' );
require $root . '/includes/class-manifest.php';
require $root . '/includes/class-props.php';
require $root . '/includes/class-markup.php';
require $root . '/includes/class-woo.php';
require $root . '/includes/class-preview.php';

use BricksReactBits\Manifest;
use BricksReactBits\Preview;

$capture = in_array( '--capture', $argv, true );
// Thumbnails are taken offline: no CDN lighting for the 3D model.
$tweaks = $capture ? [ 'model-viewer' => [ 'environment' => 'none' ] ] : [];

$out = __DIR__ . '/pages';
@mkdir( $out );
array_map( 'unlink', glob( "$out/*.html" ) );

$index = [];
foreach ( Manifest::all() as $slug => $meta ) {
	$overrides = isset( $tweaks[ $slug ] ) ? $tweaks[ $slug ] : [];
	file_put_contents( "$out/$slug.html", Preview::page( $slug, '', $overrides, '/' ) );
	$index[] = [
		'slug'     => $slug,
		'label'    => $meta['label'],
		'layout'   => $meta['layout'],
		'category' => $meta['category'],
		'library'  => isset( $meta['library'] ) ? $meta['library'] : 'react-bits',
		'text'     => ! ( isset( $meta['text'] ) && false === $meta['text'] ),
		'theme'    => Preview::theme( $slug, $overrides ? Preview::settings( $slug, $overrides ) : null ),
	];
	$full = Manifest::get( $slug );
	if ( ! empty( $full['parts'] ) ) {
		$index[ count( $index ) - 1 ]['parts'] = array_map( function ( $p ) { return [ 'key' => $p['key'], 'type' => $p['type'] ]; }, $full['parts'] );
	}
}
file_put_contents( "$out/index.json", json_encode( $index, JSON_PRETTY_PRINT ) );
echo count( $index ) . " pages written to tests/pages/\n";
