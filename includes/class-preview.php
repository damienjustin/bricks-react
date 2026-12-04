<?php
/**
 * Stand-alone page showing one element with its default settings: the live
 * preview of the dashboard, the dashboard thumbnails and the browser tests
 * all use it. No Bricks needed.
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

final class Preview {

	const ACTION = 'rbb_preview';

	public static function init() {
		add_action( 'admin_post_' . self::ACTION, [ __CLASS__, 'serve' ] );
	}

	/** URL of the live preview page (admins only). */
	public static function url( $slug, $theme = '' ) {
		return add_query_arg(
			array_filter(
				[
					'action'   => self::ACTION,
					'element'  => $slug,
					'theme'    => $theme,
					'_wpnonce' => wp_create_nonce( self::ACTION ),
				]
			),
			admin_url( 'admin-post.php' )
		);
	}

	public static function serve() {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( self::ACTION ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'bricks-react-bits' ), 403 );
		}
		$slug  = isset( $_GET['element'] ) ? sanitize_key( wp_unslash( $_GET['element'] ) ) : '';
		$theme = isset( $_GET['theme'] ) ? sanitize_key( wp_unslash( $_GET['theme'] ) ) : '';
		if ( ! Manifest::meta( $slug ) ) {
			wp_die( esc_html__( 'Unknown element.', 'bricks-react-bits' ), 404 );
		}
		nocache_headers();
		header( 'Content-Type: text/html; charset=utf-8' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		echo self::page( $slug, $theme ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
		exit;
	}

	/**
	 * Settings Bricks stores when the element is dropped on a page: the
	 * control defaults.
	 *
	 * @param string $slug      Element slug.
	 * @param array  $overrides Settings to change.
	 * @return array
	 */
	public static function settings( $slug, array $overrides = [] ) {
		$rbb      = Manifest::get( $slug );
		$settings = [];
		foreach ( (array) ( isset( $rbb['controls'] ) ? $rbb['controls'] : [] ) as $key => $control ) {
			if ( array_key_exists( 'default', $control ) ) {
				$settings[ $key ] = $control['default'];
			}
		}
		return array_merge( $settings, $overrides );
	}

	/** Light or dark backdrop, whichever the component is designed for. */
	public static function theme( $slug, $settings = null ) {
		$meta = Manifest::meta( $slug );
		// Precomputed by tools/generate.mjs from the layout, the defaults and the measured previews.
		if ( isset( $meta['theme'] ) && 'dark' === $meta['theme'] ) {
			return 'dark';
		}
		if ( null === $settings ) {
			return isset( $meta['theme'] ) ? $meta['theme'] : 'light';
		}
		// A "dark" option picked in the settings asks for a dark backdrop.
		return false !== strpos( (string) wp_json_encode( $settings ), '"dark"' ) ? 'dark' : 'light';
	}

	/** Element HTML with default settings and demo children. */
	public static function element( $slug, array $settings ) {
		$rbb      = Manifest::get( $slug );
		$children = null;
		if ( ! empty( $rbb['nestable'] ) ) {
			$specs = isset( $rbb['children'] ) ? $rbb['children'] : [];
			if ( ! $specs && 'background' === Markup::layout( $rbb ) ) {
				$specs = [ [ 'name' => 'heading', 'settings' => [ 'text' => $rbb['label'], 'tag' => 'h2' ] ] ];
			}
			$children = self::children( $specs );
		}
		$attrs = 'class="' . esc_attr( implode( ' ', Markup::classes( $rbb ) ) ) . '"';
		return Markup::render( $rbb, $settings, $attrs, $children );
	}

	/**
	 * HTML resembling what Bricks outputs for default child elements.
	 *
	 * @param array $specs Child element specs (get_nestable_children format).
	 * @return string
	 */
	public static function children( array $specs ) {
		$html = '';
		foreach ( $specs as $c ) {
			$s = isset( $c['settings'] ) ? $c['settings'] : [];
			switch ( $c['name'] ) {
				case 'heading':
					$tag   = isset( $s['tag'] ) && preg_match( '/^h[1-6]$/', $s['tag'] ) ? $s['tag'] : 'h3';
					$html .= '<' . $tag . ' class="brxe-heading">' . esc_html( $s['text'] ) . '</' . $tag . '>';
					break;
				case 'text-basic':
					$html .= '<div class="brxe-text-basic">' . esc_html( $s['text'] ) . '</div>';
					break;
				case 'image':
					$html .= '<img class="brxe-image" src="' . esc_url( $s['image']['url'] ) . '" alt="">';
					break;
				case 'button':
					$html .= '<span class="brxe-button">' . esc_html( $s['text'] ) . '</span>';
					break;
				default:
					$html .= '<div class="brxe-block">' . self::children( isset( $c['children'] ) ? $c['children'] : [] ) . '</div>';
			}
		}
		return $html;
	}

	/**
	 * Complete HTML document.
	 *
	 * @param string $slug      Element slug.
	 * @param string $theme     'dark', 'light' or '' for the element's own.
	 * @param array  $overrides Settings to change.
	 * @param string $base      Plugin URL (RBB_URL by default).
	 * @return string
	 */
	public static function page( $slug, $theme = '', array $overrides = [], $base = null ) {
		$base     = null === $base ? RBB_URL : $base;
		$rbb      = Manifest::get( $slug );
		$settings = self::settings( $slug, $overrides );
		$theme    = in_array( $theme, [ 'dark', 'light' ], true ) ? $theme : self::theme( $slug, $overrides ? $settings : null );
		// CrafterUI elements follow the backdrop with their own palette.
		if ( Markup::is_crafterui( $rbb ) && ! isset( $overrides['rbbScheme'] ) ) {
			$settings['rbbScheme'] = $theme;
		}
		$layout   = Markup::layout( $rbb );
		$css      = is_readable( RBB_DIR . 'assets/dist/rbb.css' ) ? 'assets/dist/rbb.css' : 'assets/css/rbb.css';
		$config   = [
			'lazyMargin' => '0px',
			'debug'      => true,
		];

		$dark = 'dark' === $theme;
		$page = '<!doctype html><html lang="en" class="rbb-preview rbb-preview--' . esc_attr( $theme ) . '"><head><meta charset="utf-8">'
			. '<meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">'
			. '<title>' . esc_html( $rbb['label'] ) . '</title>'
			. '<link rel="stylesheet" href="' . esc_url( $base . $css ) . '">'
			. '<style>'
			. 'html,body{margin:0;height:100%}'
			. 'body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:' . ( $dark ? '#0b0b10;color:#f4f4f5' : '#f4f4f5;color:#111' ) . ';-webkit-font-smoothing:antialiased}'
			. '.rbb-stage{min-height:100%;display:flex;flex-direction:column;align-items:stretch;justify-content:center;text-align:center;padding:32px;box-sizing:border-box;position:relative}'
			. '.brxe-heading{margin:0;font-size:clamp(28px,5vw,44px);line-height:1.1;text-align:center}'
			. '.rbb--text{font-size:clamp(32px,6vw,56px);font-weight:700;line-height:1.1;text-align:center}'
			. '.rbb--inline{align-self:center}'
			. '.brxe-block{padding:24px 32px}.brxe-button{display:inline-block;padding:10px 18px;border-radius:999px;background:#fff;color:#111;font-weight:600}'
			. '.rbb--background{align-items:center;justify-content:center}'
			. ( in_array( $layout, [ 'fill', 'background' ], true ) ? '.rbb-stage{padding:0}.rbb--fill,.rbb--background{flex:1;min-height:100vh}' : '' )
			// Overlays (blur, grain) act on the content below them: show some.
			. ( 'overlay' === $layout ? '.rbb-sample{position:absolute;inset:0;display:flex;flex-direction:column;justify-content:flex-end;gap:18px;padding:48px 48px 28px;text-align:left;pointer-events:none}.rbb-sample b{font-size:clamp(36px,7vw,72px);line-height:1}.rbb-sample i{display:block;height:14px;border-radius:7px;background:currentColor;opacity:.18}' : '' )
			. '</style>'
			. '<script>window.rbbConfig=' . wp_json_encode( $config ) . ';window.rbbMount=function(){};</script>'
			. '</head><body><main class="rbb-stage">'
			. ( 'overlay' === $layout ? '<div class="rbb-sample" aria-hidden="true"><b>' . esc_html( $rbb['label'] ) . '</b><i></i><i style="width:86%"></i><i style="width:92%"></i><i style="width:64%"></i><i></i><i style="width:78%"></i><i style="width:88%"></i><i style="width:58%"></i></div>' : '' )
			. self::element( $slug, $settings ) . '</main>'
			. '<script type="module" src="' . esc_url( $base . 'assets/dist/runtime.js' ) . '"></script>'
			. '</body></html>';
		return $page;
	}
}
