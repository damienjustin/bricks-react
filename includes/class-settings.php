<?php
/**
 * React Bits › Settings: loading, accessibility and update options.
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

final class Settings {

	const OPTION = 'rbb_settings';
	const PAGE   = 'bricks-react-bits';

	private static $defaults = [
		'github_token'   => '',
		'lazy_margin'    => 300,
		'reduced_motion' => 0,
		'auto_update'    => 1,
	];

	public static function init() {
		add_action( 'admin_init', [ __CLASS__, 'register' ] );
	}

	public static function get( $key ) {
		$opts = get_option( self::OPTION, [] );
		$opts = is_array( $opts ) ? array_merge( self::$defaults, $opts ) : self::$defaults;
		return isset( $opts[ $key ] ) ? $opts[ $key ] : null;
	}

	/** Option holding the slugs of the elements turned off in the dashboard. */
	const DISABLED = 'rbb_disabled';

	/** @return string[] Slugs of disabled elements. */
	public static function disabled() {
		$list = get_option( self::DISABLED, [] );
		return is_array( $list ) ? array_values( array_filter( $list, 'is_string' ) ) : [];
	}

	public static function is_enabled( $slug ) {
		return ! in_array( Manifest::slug( $slug ), self::disabled(), true );
	}

	/** @param string[] $slugs Disabled slugs (unknown ones are dropped). */
	public static function set_disabled( array $slugs ) {
		$known = Manifest::all();
		$slugs = array_values( array_unique( array_filter( array_map( 'strval', $slugs ), static function ( $s ) use ( $known ) {
			return isset( $known[ $s ] );
		} ) ) );
		sort( $slugs );
		update_option( self::DISABLED, $slugs, true );
		return $slugs;
	}

	/**
	 * GitHub token: wp-config constant, then the setting, then the read-only
	 * token the release workflow builds into each zip (so sites need no setup).
	 */
	public static function token() {
		if ( defined( 'RBB_GITHUB_TOKEN' ) && RBB_GITHUB_TOKEN ) {
			return (string) RBB_GITHUB_TOKEN;
		}
		$own = (string) self::get( 'github_token' );
		if ( '' !== $own ) {
			return $own;
		}
		return self::bundled_token();
	}

	/** Token built into the release zip by .github/workflows/release.yml. */
	public static function bundled_token() {
		$file = RBB_DIR . 'includes/update-token.php';
		if ( ! is_readable( $file ) ) {
			return '';
		}
		$token = include $file;
		return is_string( $token ) ? trim( $token ) : '';
	}

	public static function register() {
		register_setting(
			'rbb',
			self::OPTION,
			[
				'type'              => 'array',
				'sanitize_callback' => [ __CLASS__, 'sanitize' ],
				'default'           => self::$defaults,
			]
		);
	}

	public static function sanitize( $input ) {
		$input = is_array( $input ) ? $input : [];
		$old   = get_option( self::OPTION, [] );
		$out   = [
			'lazy_margin'    => isset( $input['lazy_margin'] ) ? max( 0, min( 3000, (int) $input['lazy_margin'] ) ) : 300,
			'reduced_motion' => empty( $input['reduced_motion'] ) ? 0 : 1,
			'auto_update'    => empty( $input['auto_update'] ) ? 0 : 1,
			'github_token'   => isset( $old['github_token'] ) ? $old['github_token'] : '',
		];
		if ( isset( $input['github_token'] ) && '' !== trim( $input['github_token'] ) && false === strpos( $input['github_token'], '•' ) ) {
			$out['github_token'] = sanitize_text_field( trim( $input['github_token'] ) );
		}
		if ( ! empty( $input['github_token_clear'] ) ) {
			$out['github_token'] = '';
		}
		Updater::flush();
		return $out;
	}

	public static function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$opts       = array_merge( self::$defaults, (array) get_option( self::OPTION, [] ) );
		$name       = self::OPTION;
		$from_const = defined( 'RBB_GITHUB_TOKEN' ) && RBB_GITHUB_TOKEN;
		$has_token  = '' !== (string) self::get( 'github_token' );
		$bundled    = '' !== self::bundled_token();
		$release    = Updater::latest( false );
		$check_url  = wp_nonce_url( add_query_arg( 'rbb-check', 1, Admin::url( Admin::SETTINGS ) ), 'rbb-check' );
		$saved      = isset( $_GET['settings-updated'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
		?>
		<div class="wrap rbb-admin">
			<h1 class="screen-reader-text"><?php esc_html_e( 'React Bits settings', 'bricks-react-bits' ); ?></h1>
			<?php Admin::header( Admin::SETTINGS ); ?>

			<form method="post" action="options.php" class="rbb-panels">
				<?php settings_fields( 'rbb' ); ?>

				<section class="rbb-panel">
					<h2><?php esc_html_e( 'Performance', 'bricks-react-bits' ); ?></h2>
					<p><?php esc_html_e( 'Components load only on the pages that use them, when they come near the screen. Out of view, animations stop drawing.', 'bricks-react-bits' ); ?></p>
					<div class="rbb-field">
						<label class="rbb-field__label" for="rbb-lazy"><?php esc_html_e( 'Lazy-load distance', 'bricks-react-bits' ); ?></label>
						<div class="rbb-field__control">
							<input id="rbb-lazy" type="number" min="0" max="3000" step="50" name="<?php echo esc_attr( $name ); ?>[lazy_margin]" value="<?php echo esc_attr( $opts['lazy_margin'] ); ?>" class="small-text"> px
							<p class="description"><?php esc_html_e( 'A component starts loading when it is this close to the screen.', 'bricks-react-bits' ); ?></p>
						</div>
					</div>
					<div class="rbb-field">
						<span class="rbb-field__label"><?php esc_html_e( 'Accessibility', 'bricks-react-bits' ); ?></span>
						<label class="rbb-field__control rbb-check">
							<input type="checkbox" role="switch" class="rbb-switch" name="<?php echo esc_attr( $name ); ?>[reduced_motion]" value="1" <?php checked( $opts['reduced_motion'], 1 ); ?>>
							<span><?php esc_html_e( 'Respect “reduced motion”: visitors who ask their system for less motion get static content (text stays readable, backgrounds are not started).', 'bricks-react-bits' ); ?></span>
						</label>
					</div>
				</section>

				<section class="rbb-panel">
					<h2><?php esc_html_e( 'Updates', 'bricks-react-bits' ); ?></h2>
					<p>
						<?php
						printf(
							/* translators: %s: GitHub repository */
							esc_html__( 'New versions are published on GitHub (%s) and show up in Dashboard › Updates like any plugin.', 'bricks-react-bits' ),
							'<code>' . esc_html( RBB_GITHUB_REPO ) . '</code>'
						);
						?>
					</p>
					<div class="rbb-field">
						<span class="rbb-field__label"><?php esc_html_e( 'Install automatically', 'bricks-react-bits' ); ?></span>
						<label class="rbb-field__control rbb-check">
							<input type="checkbox" role="switch" class="rbb-switch" name="<?php echo esc_attr( $name ); ?>[auto_update]" value="1" <?php checked( $opts['auto_update'], 1 ); ?>>
							<span><?php esc_html_e( 'Install new versions in the background as soon as WordPress sees them (checked twice a day).', 'bricks-react-bits' ); ?></span>
						</label>
					</div>
					<div class="rbb-field">
						<span class="rbb-field__label"><?php esc_html_e( 'Status', 'bricks-react-bits' ); ?></span>
						<div class="rbb-field__control">
							<?php
							echo esc_html( sprintf( /* translators: %s: version */ __( 'Installed: %s', 'bricks-react-bits' ), RBB_VERSION ) );
							echo '<br>';
							if ( is_wp_error( $release ) ) {
								echo esc_html( sprintf( /* translators: %s: error */ __( 'Could not reach GitHub: %s', 'bricks-react-bits' ), $release->get_error_message() ) );
							} elseif ( $release ) {
								echo esc_html( sprintf( /* translators: %s: version */ __( 'Latest version: %s', 'bricks-react-bits' ), $release['version'] ) );
							} else {
								esc_html_e( 'Not checked yet.', 'bricks-react-bits' );
							}
							?>
							<p><a class="rbb-btn" href="<?php echo esc_url( $check_url ); ?>"><?php esc_html_e( 'Check now', 'bricks-react-bits' ); ?></a></p>
						</div>
					</div>
					<div class="rbb-field">
						<label class="rbb-field__label" for="rbb-token"><?php esc_html_e( 'GitHub key', 'bricks-react-bits' ); ?></label>
						<div class="rbb-field__control">
							<?php if ( $from_const ) : ?>
								<?php esc_html_e( 'Set in wp-config.php (RBB_GITHUB_TOKEN).', 'bricks-react-bits' ); ?>
							<?php elseif ( $bundled && ! $has_token ) : ?>
								<?php esc_html_e( 'Built into this version of the plugin: nothing to do.', 'bricks-react-bits' ); ?>
							<?php else : ?>
								<input id="rbb-token" type="password" autocomplete="off" class="regular-text" name="<?php echo esc_attr( $name ); ?>[github_token]" value="<?php echo $has_token ? esc_attr( str_repeat( '•', 12 ) ) : ''; ?>">
								<?php if ( $has_token ) : ?>
									<label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[github_token_clear]" value="1"> <?php esc_html_e( 'Remove', 'bricks-react-bits' ); ?></label>
								<?php endif; ?>
								<p class="description"><?php esc_html_e( 'Only needed for a version installed without its key: a fine-grained GitHub token with read-only “Contents” access to the repository.', 'bricks-react-bits' ); ?></p>
							<?php endif; ?>
						</div>
					</div>
				</section>

				<div class="rbb-save">
					<button type="submit" class="rbb-btn rbb-btn--primary"><?php esc_html_e( 'Save changes', 'bricks-react-bits' ); ?></button>
					<?php if ( $saved ) : ?>
						<span class="rbb-pill rbb-pill--ok" role="status"><?php esc_html_e( 'Saved', 'bricks-react-bits' ); ?></span>
					<?php endif; ?>
				</div>
			</form>

			<p class="rbb-legal">
				<?php esc_html_e( 'Components by React Bits (reactbits.dev), MIT + Commons Clause: use them in your websites and products, do not resell or redistribute the components themselves.', 'bricks-react-bits' ); ?>
			</p>
		</div>
		<?php
	}
}
