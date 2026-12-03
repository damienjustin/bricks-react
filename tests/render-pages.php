<?php
/**
 * Renders every element through the real plugin code (manifest → controls →
 * Props → render()) with a minimal stand-in for WordPress and Bricks, and writes
 * one test page per element to tests/pages/.
 *
 * Usage: php tests/render-pages.php
 * Then:  node tests/check-pages.mjs   (serves the repo and checks each page in Chromium)
 */

// phpcs:disable

namespace {
define( 'ABSPATH', __DIR__ . '/' );
define( 'WP_DEBUG', true );


/* ───────────── WordPress stand-ins ───────────── */
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url_raw( $s ) { return filter_var( $s, FILTER_SANITIZE_URL ); }
function esc_html__( $s ) { return $s; }
function __( $s ) { return $s; }
function wp_json_encode( $v, $f = 0 ) { return json_encode( $v, $f ); }
function wp_strip_all_tags( $s ) { return strip_tags( $s ); }
function wp_kses_post( $s ) { return $s; }
function wp_get_attachment_image_url() { return false; }
function get_permalink() { return '#'; }
function get_the_ID() { return 1; }
function sanitize_key( $s ) { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $s ) ); }
function sanitize_title( $s ) { return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $s ) ), '-' ); }
function wp_parse_url( $u, $c = -1 ) { return parse_url( $u, $c ); }
function wp_style_is() { return false; }
function plugin_dir_path( $f ) { return dirname( $f ) . '/'; }
function plugin_dir_url( $f ) { return '/'; }
function plugin_basename( $f ) { return 'bricks-react-bits/' . basename( $f ); }
function add_action() {}
function add_filter() {}
function is_admin() { return false; }

/* ───────────── Bricks stand-ins ───────────── */
}

namespace Bricks {
	class Elements { public static function register_element() {} }

	abstract class Element {
		public $name = '';
		public $id;
		public $element;
		public $settings = [];
		public $attributes = [];
		public $controls = [];
		public $control_groups = [];

		public function __construct( $element = null ) {
			$this->element  = $element;
			$this->id       = isset( $element['id'] ) ? $element['id'] : 'test';
			$this->settings = isset( $element['settings'] ) ? $element['settings'] : [];
		}
		public function set_attribute( $key, $attr, $value ) {
			foreach ( (array) $value as $v ) { $this->attributes[ $key ][ $attr ][] = $v; }
		}
		public function render_attributes( $key ) {
			$attrs = isset( $this->attributes[ $key ] ) ? $this->attributes[ $key ] : [];
			$attrs['id']    = [ 'brxe-' . $this->id ];
			$attrs['class'] = array_merge( [ 'brxe-' . $this->name ], isset( $attrs['class'] ) ? $attrs['class'] : [] );
			$out = [];
			foreach ( $attrs as $k => $v ) { $out[] = $k . '="' . esc_attr( implode( ' ', $v ) ) . '"'; }
			return implode( ' ', $out );
		}
		public static function render_icon( $icon ) {
			return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3 7h7l-5.5 4.5L18.5 21 12 16.8 5.5 21l2-7.5L2 9h7z"/></svg>';
		}
		public function render_dynamic_data( $s ) { return $s; }
	}

	class Frontend {
		public static function render_children( $el ) { return isset( $el->element['childrenHtml'] ) ? $el->element['childrenHtml'] : ''; }
	}
}

namespace {
	function esc_html_e( $s ) { echo $s; }
	$root = dirname( __DIR__ );
	define( 'RBB_DIR', $root . '/' );
	define( 'RBB_URL', '/' );
	require $root . '/includes/class-manifest.php';
	require $root . '/includes/class-props.php';
	require $root . '/includes/class-assets.php';
	require $root . '/includes/class-element.php';
	require $root . '/includes/generated/elements.php';

	/** Bricks child element specs (get_nestable_children) → HTML similar to Bricks output. */
	function children_html( array $children ) {
		$html = '';
		foreach ( $children as $c ) {
			$s = isset( $c['settings'] ) ? $c['settings'] : [];
			switch ( $c['name'] ) {
				case 'heading':
					$tag   = isset( $s['tag'] ) ? $s['tag'] : 'h3';
					$html .= "<$tag class=\"brxe-heading\">" . esc_html( $s['text'] ) . "</$tag>";
					break;
				case 'text-basic':
					$html .= '<div class="brxe-text-basic">' . esc_html( $s['text'] ) . '</div>';
					break;
				case 'image':
					$html .= '<img class="brxe-image" src="' . esc_attr( $s['image']['url'] ) . '" alt="">';
					break;
				case 'button':
					$html .= '<span class="brxe-button bricks-button bricks-background-primary">' . esc_html( $s['text'] ) . '</span>';
					break;
				default:
					$html .= '<div class="brxe-block">' . children_html( isset( $c['children'] ) ? $c['children'] : [] ) . '</div>';
			}
		}
		return $html;
	}

	$out = __DIR__ . '/pages';
	@mkdir( $out );
	array_map( 'unlink', glob( "$out/*.html" ) );

	$index = [];
	foreach ( BricksReactBits\Manifest::all() as $slug => $config ) {
		// Bricks stores control defaults in the settings when an element is inserted.
		$settings = [];
		foreach ( $config['controls'] as $key => $control ) {
			if ( array_key_exists( 'default', $control ) ) {
				$settings[ $key ] = $control['default'];
			}
		}
		$children = isset( $config['children'] ) ? $config['children'] : [];
		if ( 'background' === $config['layout'] && ! $children ) {
			$children = [ [ 'name' => 'heading', 'settings' => [ 'text' => $config['label'], 'tag' => 'h2' ] ] ];
		}
		$class = BricksReactBits\Manifest::class_name( $slug );
		$el    = new $class( [ 'id' => 'el', 'name' => 'rbb-' . $slug, 'settings' => $settings, 'childrenHtml' => children_html( $children ) ] );

		ob_start();
		$el->render();
		$html = ob_get_clean();

		$dark  = in_array( $config['layout'], [ 'background', 'cursor', 'fill' ], true ) || false !== strpos( wp_json_encode( $settings ), '"dark"' );
		$page  = '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width">';
		$page .= '<title>' . esc_html( $config['label'] ) . '</title><link rel="stylesheet" href="/assets/css/rbb.css">';
		$page .= '<style>html,body{margin:0;font-family:system-ui,sans-serif;background:' . ( $dark ? '#0b0b10;color:#f4f4f5' : '#f4f4f5;color:#111' ) . '}';
		$page .= 'main{min-height:100vh;display:flex;flex-direction:column;align-items:stretch;justify-content:center;text-align:center;gap:24px;padding:24px;box-sizing:border-box;position:relative}';
		$page .= '.brxe-heading{margin:0;font-size:40px;text-align:center}.rbb--text{font-size:48px;font-weight:700;text-align:center}.rbb--inline{align-self:center}.rbb--fill,.rbb--background{height:520px}';
		$page .= '.brxe-block{padding:24px 32px}.rbb--background{align-items:center;justify-content:center}</style>';
		$page .= '<script>window.rbbConfig={"lazyMargin":"300px 0px","debug":true};</script></head><body><main>' . $html . '</main>';
		$page .= '<script type="module" src="/assets/dist/runtime.js"></script></body></html>';
		file_put_contents( "$out/$slug.html", $page );
		$index[] = [ 'slug' => $slug, 'label' => $config['label'], 'layout' => $config['layout'], 'category' => $config['category'] ];
	}
	file_put_contents( "$out/index.json", json_encode( $index, JSON_PRETTY_PRINT ) );
	echo count( $index ) . " pages written to tests/pages/\n";
}
