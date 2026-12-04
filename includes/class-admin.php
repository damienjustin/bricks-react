<?php
/**
 * Admin: the “React Bits” menu with the elements dashboard (turn each element
 * on or off, live preview, where it is used) and the settings page.
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

final class Admin {

	const PAGE     = 'bricks-react-bits';
	const SETTINGS = 'bricks-react-bits-settings';
	const REST     = 'bricks-react-bits/v1';

	/** Bloomin, the studio behind the plugin. */
	const AUTHOR_URL = 'https://bloomin.agency';

	/** @var string[] Hook suffixes of our pages. */
	private static $hooks = [];

	public static function init() {
		add_action( 'admin_menu', [ __CLASS__, 'menu' ] );
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'assets' ] );
		add_filter( 'plugin_action_links_' . RBB_BASENAME, [ __CLASS__, 'action_links' ] );
		add_filter( 'admin_footer_text', [ __CLASS__, 'footer_text' ] );
		add_filter( 'admin_body_class', [ __CLASS__, 'body_class' ] );
	}

	public static function body_class( $classes ) {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		return $screen && in_array( $screen->id, self::$hooks, true ) ? $classes . ' rbb-screen' : $classes;
	}

	public static function url( $page = self::PAGE ) {
		return admin_url( 'admin.php?page=' . $page );
	}

	public static function menu() {
		self::$hooks[] = add_menu_page(
			esc_html__( 'React Bits for Bricks', 'bricks-react-bits' ),
			esc_html__( 'React Bits', 'bricks-react-bits' ),
			'manage_options',
			self::PAGE,
			[ __CLASS__, 'elements_page' ],
			self::menu_icon(),
			59
		);
		self::$hooks[] = add_submenu_page( self::PAGE, esc_html__( 'Elements', 'bricks-react-bits' ), esc_html__( 'Elements', 'bricks-react-bits' ), 'manage_options', self::PAGE, [ __CLASS__, 'elements_page' ] );
		self::$hooks[] = add_submenu_page( self::PAGE, esc_html__( 'Settings', 'bricks-react-bits' ), esc_html__( 'Settings', 'bricks-react-bits' ), 'manage_options', self::SETTINGS, [ 'BricksReactBits\\Settings', 'page' ] );
	}

	/** Four-point spark, recoloured by WordPress like core menu icons. */
	private static function menu_icon() {
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill="black" d="M10 1.5c.5 4.3 2.6 7.4 7.5 8.5-4.9 1.1-7 4.2-7.5 8.5-.5-4.3-2.6-7.4-7.5-8.5 4.9-1.1 7-4.2 7.5-8.5Z"/></svg>';
		return 'data:image/svg+xml;base64,' . base64_encode( $svg ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- data URI.
	}

	public static function action_links( $links ) {
		array_unshift(
			$links,
			'<a href="' . esc_url( self::url() ) . '">' . esc_html__( 'Elements', 'bricks-react-bits' ) . '</a>',
			'<a href="' . esc_url( self::url( self::SETTINGS ) ) . '">' . esc_html__( 'Settings', 'bricks-react-bits' ) . '</a>'
		);
		return $links;
	}

	public static function footer_text( $text ) {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || ! in_array( $screen->id, self::$hooks, true ) ) {
			return $text;
		}
		return sprintf(
			/* translators: %s: link to Bloomin */
			esc_html__( 'React Bits for Bricks, a plugin by %s.', 'bricks-react-bits' ),
			'<a href="' . esc_url( self::AUTHOR_URL ) . '" target="_blank" rel="noopener">Bloomin</a>'
		);
	}

	public static function assets( $hook ) {
		if ( ! in_array( $hook, self::$hooks, true ) ) {
			return;
		}
		$ver = Assets::version();
		wp_enqueue_style( 'rbb-admin', RBB_URL . 'assets/admin/admin.css', [], $ver );
		if ( self::$hooks[0] === $hook || self::$hooks[1] === $hook ) {
			wp_enqueue_script( 'rbb-admin', RBB_URL . 'assets/admin/admin.js', [], $ver, [ 'in_footer' => true ] );
		}
	}

	/* ───────────── REST: save which elements are on ───────────── */

	public static function routes() {
		register_rest_route(
			self::REST,
			'/elements',
			[
				'methods'             => 'POST',
				'permission_callback' => static function () {
					return current_user_can( 'manage_options' );
				},
				'args'                => [
					'disabled' => [
						'type'     => 'array',
						'items'    => [ 'type' => 'string' ],
						'required' => true,
					],
				],
				'callback'            => static function ( \WP_REST_Request $request ) {
					return [ 'disabled' => Settings::set_disabled( (array) $request->get_param( 'disabled' ) ) ];
				},
			]
		);
	}

	/* ───────────── Pages ───────────── */

	/** Brand header and tabs shared by both pages. */
	public static function header( $current ) {
		$release = Updater::latest( false );
		$latest  = is_array( $release ) ? $release['version'] : null;
		?>
		<header class="rbb-head">
			<div class="rbb-head__brand">
				<span class="rbb-head__mark" aria-hidden="true">
					<svg viewBox="0 0 20 20"><path d="M10 1.5c.5 4.3 2.6 7.4 7.5 8.5-4.9 1.1-7 4.2-7.5 8.5-.5-4.3-2.6-7.4-7.5-8.5 4.9-1.1 7-4.2 7.5-8.5Z"/></svg>
				</span>
				<div>
					<h1 class="rbb-head__title"><?php esc_html_e( 'React Bits for Bricks', 'bricks-react-bits' ); ?></h1>
					<p class="rbb-head__meta">
						<span class="rbb-pill">v<?php echo esc_html( RBB_VERSION ); ?></span>
						<?php if ( $latest && version_compare( $latest, RBB_VERSION, '>' ) ) : ?>
							<a class="rbb-pill rbb-pill--accent" href="<?php echo esc_url( admin_url( 'update-core.php' ) ); ?>">
								<?php echo esc_html( sprintf( /* translators: %s: version */ __( 'Version %s available', 'bricks-react-bits' ), $latest ) ); ?>
							</a>
						<?php elseif ( $latest ) : ?>
							<span class="rbb-pill rbb-pill--ok"><?php esc_html_e( 'Up to date', 'bricks-react-bits' ); ?></span>
						<?php endif; ?>
					</p>
				</div>
			</div>
			<a class="rbb-by" href="<?php echo esc_url( self::AUTHOR_URL ); ?>" target="_blank" rel="noopener">
				<span><?php esc_html_e( 'A plugin by', 'bricks-react-bits' ); ?></span>
				<strong>Bloomin</strong>
			</a>
		</header>
		<nav class="rbb-tabs" aria-label="<?php esc_attr_e( 'React Bits sections', 'bricks-react-bits' ); ?>">
			<a class="rbb-tab<?php echo self::PAGE === $current ? ' is-active' : ''; ?>" href="<?php echo esc_url( self::url() ); ?>"<?php echo self::PAGE === $current ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Elements', 'bricks-react-bits' ); ?></a>
			<a class="rbb-tab<?php echo self::SETTINGS === $current ? ' is-active' : ''; ?>" href="<?php echo esc_url( self::url( self::SETTINGS ) ); ?>"<?php echo self::SETTINGS === $current ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Settings', 'bricks-react-bits' ); ?></a>
		</nav>
		<?php
	}

	public static function elements_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap rbb-admin">
			<h1 class="screen-reader-text"><?php esc_html_e( 'React Bits for Bricks', 'bricks-react-bits' ); ?></h1>
			<?php self::header( self::PAGE ); ?>
			<?php if ( ! class_exists( '\Bricks\Elements' ) ) : ?>
				<div class="rbb-note"><?php esc_html_e( 'Bricks is not the active theme: the elements show up in the builder once it is.', 'bricks-react-bits' ); ?></div>
			<?php endif; ?>
			<div id="rbb-app" class="rbb-app" aria-live="polite">
				<p class="rbb-loading"><?php esc_html_e( 'Loading elements…', 'bricks-react-bits' ); ?></p>
			</div>
			<noscript><p><?php esc_html_e( 'This page needs JavaScript.', 'bricks-react-bits' ); ?></p></noscript>
			<script type="application/json" id="rbb-data"><?php echo wp_json_encode( self::data(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
		</div>
		<?php
	}

	/** Everything the dashboard script needs. */
	private static function data() {
		$disabled = array_flip( Settings::disabled() );
		$usage    = Usage::map();
		$cats     = Manifest::categories();
		$posts    = [];
		$elements = [];
		$counts   = [];

		foreach ( Manifest::all() as $slug => $meta ) {
			$used = [];
			foreach ( array_slice( isset( $usage[ $slug ] ) ? $usage[ $slug ] : [], 0, 20 ) as $id ) {
				if ( ! isset( $posts[ $id ] ) ) {
					$posts[ $id ] = self::post_ref( $id );
				}
				$used[] = $id;
			}
			$counts[ $meta['category'] ] = isset( $counts[ $meta['category'] ] ) ? $counts[ $meta['category'] ] + 1 : 1;
			$thumb                       = 'assets/previews/' . $slug . '.webp';
			$elements[]                  = [
				'slug'     => $slug,
				'label'    => $meta['label'],
				'category' => $meta['category'],
				'kind'     => self::kind( $meta ) . ( Manifest::available( $slug ) ? '' : ' ' . __( 'Needs WooCommerce, which is not active on this site.', 'bricks-react-bits' ) ),
				'theme'    => Preview::theme( $slug ),
				'enabled'  => ! isset( $disabled[ $slug ] ),
				'uses'     => isset( $usage[ $slug ] ) ? count( $usage[ $slug ] ) : 0,
				'used'     => $used,
				'thumb'    => is_readable( RBB_DIR . $thumb ) ? RBB_URL . $thumb . '?v=' . rawurlencode( RBB_VERSION ) : '',
			];
		}

		$categories = [];
		foreach ( $cats as $key => $label ) {
			$categories[] = [
				'key'   => $key,
				'label' => self::category_label( $key, $label ),
				'count' => isset( $counts[ $key ] ) ? $counts[ $key ] : 0,
			];
		}

		return [
			'elements'   => $elements,
			'categories' => $categories,
			'posts'      => (object) $posts,
			'rest'       => [
				'url'   => esc_url_raw( rest_url( self::REST . '/elements' ) ),
				'nonce' => wp_create_nonce( 'wp_rest' ),
			],
			'preview'    => Preview::url( '__slug__' ),
			'i18n'       => self::strings(),
		];
	}

	/** Short category names for the filter chips. */
	private static function category_label( $key, $fallback ) {
		$labels = [
			'rbb-text'        => __( 'Text', 'bricks-react-bits' ),
			'rbb-animations'  => __( 'Animations', 'bricks-react-bits' ),
			'rbb-components'  => __( 'Components', 'bricks-react-bits' ),
			'rbb-backgrounds' => __( 'Backgrounds', 'bricks-react-bits' ),
			'rbb-micro'       => __( 'Micro interactions', 'bricks-react-bits' ),
			'rbb-crafterui'   => 'CrafterUI',
			'rbb-hyperiux'    => 'Hyperiux',
			'rbb-bloomin'     => 'Bloomin',
			'rbb-woo'         => 'WooCommerce',
		];
		return isset( $labels[ $key ] ) ? $labels[ $key ] : $fallback;
	}

	/** What kind of element it is, in a few words, for the preview panel. */
	private static function kind( array $meta ) {
		if ( ! empty( $meta['server'] ) ) {
			return __( 'Built on WooCommerce\'s own forms: payment methods, fields and extensions keep working.', 'bricks-react-bits' );
		}
		if ( ! empty( $meta['slots'] ) ) {
			return 'wrap' === $meta['slots']
				? __( 'Wraps any Bricks element you drop inside it.', 'bricks-react-bits' )
				: __( 'Its cards or faces are Bricks elements you drop inside it.', 'bricks-react-bits' );
		}
		$kinds = [
			'text'       => __( 'Text animation. The text is also output as HTML, for search engines.', 'bricks-react-bits' ),
			'block'      => __( 'Full-width component.', 'bricks-react-bits' ),
			'inline'     => __( 'Compact component, sized by its content.', 'bricks-react-bits' ),
			'fill'       => __( 'Fills its container: give it a height in Bricks.', 'bricks-react-bits' ),
			'background' => __( 'Animated background: drop any Bricks element on top of it.', 'bricks-react-bits' ),
			'cursor'     => __( 'Cursor effect over the whole page.', 'bricks-react-bits' ),
			'overlay'    => __( 'Layer on top of its container.', 'bricks-react-bits' ),
		];
		return isset( $kinds[ $meta['layout'] ] ) ? $kinds[ $meta['layout'] ] : '';
	}

	/** Title, type and Bricks edit link of a post using an element (0: global element). */
	private static function post_ref( $id ) {
		if ( 0 === $id ) {
			return [
				'title' => __( 'Global element or component', 'bricks-react-bits' ),
				'type'  => 'Bricks',
				'edit'  => '',
			];
		}
		$type  = get_post_type_object( get_post_type( $id ) );
		$title = get_the_title( $id );
		$edit  = class_exists( '\Bricks\Helpers' ) && method_exists( '\Bricks\Helpers', 'get_builder_edit_link' )
			? \Bricks\Helpers::get_builder_edit_link( $id )
			: add_query_arg( 'bricks', 'run', get_permalink( $id ) );
		return [
			'title' => '' !== $title ? $title : __( '(no title)', 'bricks-react-bits' ),
			'type'  => $type ? $type->labels->singular_name : '',
			'edit'  => esc_url_raw( $edit ),
		];
	}

	/** Dashboard texts, translated server-side. */
	private static function strings() {
		return [
			'summary'        => __( '%1$s of %2$s elements on', 'bricks-react-bits' ),
			'summaryHint'    => __( 'Turn off what you do not use: the Bricks panel stays short and light.', 'bricks-react-bits' ),
			'usedTile'       => __( 'In use on your site', 'bricks-react-bits' ),
			'usedHint'       => __( 'Elements found in your pages, templates and global elements.', 'bricks-react-bits' ),
			'search'         => __( 'Search an element', 'bricks-react-bits' ),
			'all'            => __( 'All', 'bricks-react-bits' ),
			'show'           => __( 'Show', 'bricks-react-bits' ),
			'filterAll'      => __( 'Every element', 'bricks-react-bits' ),
			'filterOn'       => __( 'Enabled', 'bricks-react-bits' ),
			'filterOff'      => __( 'Disabled', 'bricks-react-bits' ),
			'filterUsed'     => __( 'In use', 'bricks-react-bits' ),
			'filterUnused'   => __( 'Never used', 'bricks-react-bits' ),
			'bulk'           => __( 'Bulk actions', 'bricks-react-bits' ),
			'bulkOn'         => __( 'Turn on the elements shown', 'bricks-react-bits' ),
			'bulkOff'        => __( 'Turn off the elements shown', 'bricks-react-bits' ),
			'bulkUnused'     => __( 'Turn off every unused element', 'bricks-react-bits' ),
			'count'          => __( '%s elements', 'bricks-react-bits' ),
			'countOne'       => __( '%s element', 'bricks-react-bits' ),
			'empty'          => __( 'No element matches “%s”.', 'bricks-react-bits' ),
			'emptyFilter'    => __( 'No element here.', 'bricks-react-bits' ),
			'reset'          => __( 'Clear the filters', 'bricks-react-bits' ),
			'usedOne'        => __( 'Used on %s page', 'bricks-react-bits' ),
			'usedMany'       => __( 'Used on %s pages', 'bricks-react-bits' ),
			'preview'        => __( 'Preview', 'bricks-react-bits' ),
			'toggle'         => __( 'Turn on %s', 'bricks-react-bits' ),
			'on'             => __( 'On', 'bricks-react-bits' ),
			'off'            => __( 'Off', 'bricks-react-bits' ),
			'livePreview'    => __( 'Live preview', 'bricks-react-bits' ),
			'light'          => __( 'Light', 'bricks-react-bits' ),
			'dark'           => __( 'Dark', 'bricks-react-bits' ),
			'replay'         => __( 'Replay', 'bricks-react-bits' ),
			'newTab'         => __( 'Open in a new tab', 'bricks-react-bits' ),
			'close'          => __( 'Close', 'bricks-react-bits' ),
			'previous'       => __( 'Previous element', 'bricks-react-bits' ),
			'next'           => __( 'Next element', 'bricks-react-bits' ),
			'inBuilder'      => __( 'Available in the Bricks builder', 'bricks-react-bits' ),
			'notInBuilder'   => __( 'Hidden from the Bricks builder', 'bricks-react-bits' ),
			'usedOn'         => __( 'Used on', 'bricks-react-bits' ),
			'notUsed'        => __( 'Not used on your site yet.', 'bricks-react-bits' ),
			'more'           => __( 'and %s more', 'bricks-react-bits' ),
			'previewNote'    => __( 'Shown with its default settings. Everything can be changed in the Bricks panel.', 'bricks-react-bits' ),
			'confirmTitle'   => __( 'Turn off an element in use?', 'bricks-react-bits' ),
			'confirmOne'     => __( '%1$s is used on %2$s. Once off, it disappears from those pages until you turn it back on.', 'bricks-react-bits' ),
			'confirmMany'    => __( '%s of these elements are in use. Once off, they disappear from your pages until you turn them back on.', 'bricks-react-bits' ),
			'confirmOk'      => __( 'Turn off', 'bricks-react-bits' ),
			'cancel'         => __( 'Cancel', 'bricks-react-bits' ),
			'saved'          => __( 'Saved', 'bricks-react-bits' ),
			'savedOff'       => __( '%s turned off', 'bricks-react-bits' ),
			'savedOn'        => __( '%s turned on', 'bricks-react-bits' ),
			'error'          => __( 'Could not save. Check your connection and try again.', 'bricks-react-bits' ),
			'onePage'        => __( '1 page', 'bricks-react-bits' ),
			'manyPages'      => __( '%s pages', 'bricks-react-bits' ),
		];
	}
}
