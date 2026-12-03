<?php
/**
 * Settings › React Bits: update token, loading and accessibility options.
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
		add_action( 'admin_menu', [ __CLASS__, 'menu' ] );
		add_action( 'admin_init', [ __CLASS__, 'register' ] );
		add_filter( 'plugin_action_links_' . RBB_BASENAME, [ __CLASS__, 'action_links' ] );
	}

	public static function get( $key ) {
		$opts = get_option( self::OPTION, [] );
		$opts = is_array( $opts ) ? array_merge( self::$defaults, $opts ) : self::$defaults;
		return isset( $opts[ $key ] ) ? $opts[ $key ] : null;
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

	public static function menu() {
		add_options_page(
			esc_html__( 'React Bits for Bricks', 'bricks-react-bits' ),
			esc_html__( 'React Bits', 'bricks-react-bits' ),
			'manage_options',
			self::PAGE,
			[ __CLASS__, 'page' ]
		);
	}

	public static function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=' . self::PAGE ) ) . '">' . esc_html__( 'Settings', 'bricks-react-bits' ) . '</a>' );
		return $links;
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
		$opts         = array_merge( self::$defaults, (array) get_option( self::OPTION, [] ) );
		$from_const   = defined( 'RBB_GITHUB_TOKEN' ) && RBB_GITHUB_TOKEN;
		$has_token    = '' !== (string) self::get( 'github_token' );
		$bundled      = '' !== self::bundled_token();
		$release      = Updater::latest( false );
		$check_url    = wp_nonce_url( admin_url( 'options-general.php?page=' . self::PAGE . '&rbb-check=1' ), 'rbb-check' );
		$bricks_ready = class_exists( '\Bricks\Elements' );
		$count        = count( Manifest::all() );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'React Bits for Bricks', 'bricks-react-bits' ); ?></h1>

			<?php if ( ! $bricks_ready ) : ?>
				<div class="notice notice-warning"><p><?php esc_html_e( 'Bricks is not the active theme: the elements appear once Bricks is active.', 'bricks-react-bits' ); ?></p></div>
			<?php endif; ?>

			<p>
				<?php
				printf(
					/* translators: %d: number of elements */
					esc_html__( '%d React Bits elements are available in the Bricks builder, under the “React Bits” categories.', 'bricks-react-bits' ),
					(int) $count
				);
				?>
			</p>

			<form method="post" action="options.php">
				<?php settings_fields( 'rbb' ); ?>

				<h2><?php esc_html_e( 'Performance', 'bricks-react-bits' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="rbb-lazy"><?php esc_html_e( 'Lazy-load distance', 'bricks-react-bits' ); ?></label></th>
						<td>
							<input id="rbb-lazy" type="number" min="0" max="3000" step="50" name="<?php echo esc_attr( self::OPTION ); ?>[lazy_margin]" value="<?php echo esc_attr( $opts['lazy_margin'] ); ?>" class="small-text"> px
							<p class="description"><?php esc_html_e( 'A component starts loading when it is this close to the viewport.', 'bricks-react-bits' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Accessibility', 'bricks-react-bits' ); ?></th>
						<td>
							<label><input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[reduced_motion]" value="1" <?php checked( $opts['reduced_motion'], 1 ); ?>>
							<?php esc_html_e( 'Respect “reduced motion”: visitors who ask their system for less motion get static content (text stays readable, backgrounds are not started).', 'bricks-react-bits' ); ?></label>
						</td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'Automatic updates', 'bricks-react-bits' ); ?></h2>
				<p>
					<?php
					printf(
						/* translators: %s: GitHub repository */
						esc_html__( 'Updates are published as GitHub releases of %s and appear in Dashboard › Updates like any plugin.', 'bricks-react-bits' ),
						'<code>' . esc_html( RBB_GITHUB_REPO ) . '</code>'
					);
					?>
				</p>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="rbb-token"><?php esc_html_e( 'GitHub token', 'bricks-react-bits' ); ?></label></th>
						<td>
							<?php if ( $from_const ) : ?>
								<p><?php esc_html_e( 'Set in wp-config.php (RBB_GITHUB_TOKEN).', 'bricks-react-bits' ); ?></p>
							<?php elseif ( $bundled && ! $has_token ) : ?>
								<p><?php esc_html_e( 'Built into this version of the plugin: nothing to do.', 'bricks-react-bits' ); ?></p>
							<?php else : ?>
								<input id="rbb-token" type="password" autocomplete="off" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[github_token]" value="<?php echo $has_token ? esc_attr( str_repeat( '•', 12 ) ) : ''; ?>">
								<?php if ( $has_token ) : ?>
									<label><input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[github_token_clear]" value="1"> <?php esc_html_e( 'Remove', 'bricks-react-bits' ); ?></label>
								<?php endif; ?>
								<p class="description">
									<?php esc_html_e( 'Needed while the repository is private: a fine-grained token with read-only “Contents” access to this repository. You can also define RBB_GITHUB_TOKEN in wp-config.php instead.', 'bricks-react-bits' ); ?>
								</p>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Install automatically', 'bricks-react-bits' ); ?></th>
						<td>
							<label><input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[auto_update]" value="1" <?php checked( $opts['auto_update'], 1 ); ?>>
							<?php esc_html_e( 'Install new releases in the background as soon as WordPress sees them (checked twice a day).', 'bricks-react-bits' ); ?></label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Status', 'bricks-react-bits' ); ?></th>
						<td>
							<?php
							echo esc_html( sprintf( /* translators: %s: version */ __( 'Installed: %s', 'bricks-react-bits' ), RBB_VERSION ) );
							echo ' — ';
							if ( is_wp_error( $release ) ) {
								echo esc_html( sprintf( /* translators: %s: error */ __( 'Could not reach GitHub: %s', 'bricks-react-bits' ), $release->get_error_message() ) );
							} elseif ( $release ) {
								echo esc_html( sprintf( /* translators: %s: version */ __( 'Latest release: %s', 'bricks-react-bits' ), $release['version'] ) );
							} else {
								esc_html_e( 'Not checked yet.', 'bricks-react-bits' );
							}
							?>
							<a class="button" style="margin-left:8px" href="<?php echo esc_url( $check_url ); ?>"><?php esc_html_e( 'Check now', 'bricks-react-bits' ); ?></a>
						</td>
					</tr>
				</table>

				<?php submit_button(); ?>
			</form>

			<p style="color:#646970">
				<?php esc_html_e( 'Components by React Bits (reactbits.dev), MIT + Commons Clause: use them in your websites and products, do not resell or redistribute the components themselves.', 'bricks-react-bits' ); ?>
			</p>
		</div>
		<?php
	}
}
