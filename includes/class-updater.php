<?php
/**
 * Updates from GitHub releases.
 *
 * Each release of RBB_GITHUB_REPO carries a `bricks-react-bits.zip` asset built
 * by .github/workflows/release.yml. WordPress sees new releases like any other
 * plugin update (Dashboard › Updates, auto-updates, WP-CLI). Private
 * repositories work with a read-only token (Settings › React Bits or the
 * RBB_GITHUB_TOKEN constant).
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

final class Updater {

	const SLUG      = 'bricks-react-bits';
	const ASSET     = 'bricks-react-bits.zip';
	const TRANSIENT = 'rbb_latest_release';

	public static function init() {
		// Plugins with an "Update URI" header ask the filter named after its host.
		add_filter( 'update_plugins_github.com', [ __CLASS__, 'update_info' ], 10, 3 );
		add_filter( 'plugins_api', [ __CLASS__, 'plugin_info' ], 20, 3 );
		add_filter( 'http_request_args', [ __CLASS__, 'auth_download' ], 10, 2 );
		add_action( 'requests-requests.before_redirect', [ __CLASS__, 'strip_auth_on_redirect' ], 10, 2 );
		add_filter( 'upgrader_source_selection', [ __CLASS__, 'fix_folder' ], 10, 4 );
		add_filter( 'auto_update_plugin', [ __CLASS__, 'auto_update' ], 10, 2 );
		add_action( 'upgrader_process_complete', [ __CLASS__, 'after_update' ], 10, 2 );
		add_action( 'admin_init', [ __CLASS__, 'manual_check' ] );
	}

	/**
	 * Latest release, cached for 6 hours (15 minutes after an error).
	 *
	 * @param bool $remote Query GitHub when nothing is cached.
	 * @return array|\WP_Error|null { version, package, url, notes, date }
	 */
	public static function latest( $remote = true ) {
		$cached = get_site_transient( self::TRANSIENT );
		if ( is_array( $cached ) ) {
			return isset( $cached['error'] ) ? new \WP_Error( 'rbb_github', $cached['error'] ) : $cached;
		}
		if ( ! $remote ) {
			return null;
		}

		// Not /releases/latest: a release made by hand (any tag, no zip) would hide the real ones.
		$response = wp_remote_get( 'https://api.github.com/repos/' . RBB_GITHUB_REPO . '/releases?per_page=30', [
			'timeout' => 10,
			'headers' => self::headers( 'application/vnd.github+json' ),
		] );

		$code  = (int) wp_remote_retrieve_response_code( $response );
		$error = null;
		if ( is_wp_error( $response ) ) {
			$error = $response->get_error_message();
		} elseif ( 404 === $code ) {
			$error = '' === Settings::token()
				? __( 'no release found, or the repository is private and no token is set', 'bricks-react-bits' )
				: __( 'no release found, or the token cannot read this repository', 'bricks-react-bits' );
		} elseif ( 200 !== $code ) {
			/* translators: %d: HTTP status */
			$error = sprintf( __( 'GitHub answered HTTP %d', 'bricks-react-bits' ), $code );
		}

		if ( $error ) {
			set_site_transient( self::TRANSIENT, [ 'error' => $error ], 15 * MINUTE_IN_SECONDS );
			return new \WP_Error( 'rbb_github', $error );
		}

		$release = self::pick( json_decode( wp_remote_retrieve_body( $response ), true ), '' !== Settings::token() );
		if ( ! $release ) {
			$error = __( 'no release with a version number and the plugin zip yet', 'bricks-react-bits' );
			set_site_transient( self::TRANSIENT, [ 'error' => $error ], 15 * MINUTE_IN_SECONDS );
			return new \WP_Error( 'rbb_github', $error );
		}
		set_site_transient( self::TRANSIENT, $release, 6 * HOUR_IN_SECONDS );
		return $release;
	}

	/**
	 * Highest published release whose tag is a version (1.2.0 or v1.2.0) and
	 * that carries the plugin zip; drafts, pre-releases and others are skipped.
	 *
	 * @param mixed $list    Decoded GitHub /releases answer.
	 * @param bool  $api_url Use the API URL of the zip (private repositories).
	 * @return array|null { version, package, url, notes, date }
	 */
	public static function pick( $list, $api_url ) {
		$best = null;
		foreach ( is_array( $list ) ? $list : [] as $data ) {
			if ( ! is_array( $data ) || ! empty( $data['draft'] ) || ! empty( $data['prerelease'] ) ) {
				continue;
			}
			$version = ltrim( (string) ( isset( $data['tag_name'] ) ? $data['tag_name'] : '' ), 'vV' );
			if ( ! preg_match( '/^\d+\.\d+\.\d+$/', $version ) || ( $best && version_compare( $version, $best['version'], '<=' ) ) ) {
				continue;
			}
			$package = '';
			foreach ( (array) ( isset( $data['assets'] ) ? $data['assets'] : [] ) as $asset ) {
				if ( isset( $asset['name'] ) && self::ASSET === $asset['name'] ) {
					// Private repositories only serve assets through the API URL.
					$package = $api_url ? $asset['url'] : $asset['browser_download_url'];
				}
			}
			if ( '' === $package ) {
				continue;
			}
			$best = [
				'version' => $version,
				'package' => $package,
				'url'     => isset( $data['html_url'] ) ? $data['html_url'] : 'https://github.com/' . RBB_GITHUB_REPO,
				'notes'   => isset( $data['body'] ) ? (string) $data['body'] : '',
				'date'    => isset( $data['published_at'] ) ? $data['published_at'] : '',
			];
		}
		return $best;
	}

	public static function flush() {
		delete_site_transient( self::TRANSIENT );
	}

	private static function headers( $accept ) {
		$headers = [
			'Accept'               => $accept,
			'User-Agent'           => 'WordPress-ReactBits-Bricks-Updater',
			'X-GitHub-Api-Version' => '2022-11-28',
		];
		$token = Settings::token();
		if ( '' !== $token ) {
			$headers['Authorization'] = 'Bearer ' . $token;
		}
		return $headers;
	}

	/** Answers WordPress' update check for this plugin. */
	public static function update_info( $update, $plugin_data, $plugin_file ) {
		if ( RBB_BASENAME !== $plugin_file ) {
			return $update;
		}
		$release = self::latest();
		if ( ! is_array( $release ) || ! $release['version'] || ! $release['package'] ) {
			return $update;
		}
		return [
			'slug'         => self::SLUG,
			'version'      => $release['version'],
			'url'          => $release['url'],
			'package'      => $release['package'],
			'requires_php' => '7.4',
			'icons'        => [],
		];
	}

	/** "View details" popup in the plugins list. */
	public static function plugin_info( $result, $action, $args ) {
		if ( 'plugin_information' !== $action || empty( $args->slug ) || self::SLUG !== $args->slug ) {
			return $result;
		}
		$release = self::latest();
		$version = is_array( $release ) && $release['version'] ? $release['version'] : RBB_VERSION;
		$notes   = is_array( $release ) && $release['notes'] ? $release['notes'] : __( 'See the GitHub releases.', 'bricks-react-bits' );

		return (object) [
			'name'          => 'React Bits for Bricks',
			'slug'          => self::SLUG,
			'version'       => $version,
			'author'        => '<a href="' . esc_url( Admin::AUTHOR_URL ) . '">Bloomin</a>',
			'homepage'      => Admin::AUTHOR_URL,
			'requires'      => '6.3',
			'requires_php'  => '7.4',
			'last_updated'  => is_array( $release ) ? $release['date'] : '',
			'download_link' => is_array( $release ) ? $release['package'] : '',
			'sections'      => [
				'description' => esc_html__( 'All React Bits components as native Bricks Builder elements.', 'bricks-react-bits' ),
				'changelog'   => wpautop( esc_html( $notes ) ),
			],
		];
	}

	/** Adds the token to GitHub API downloads of this repository. */
	public static function auth_download( $args, $url ) {
		if ( 0 !== strpos( $url, 'https://api.github.com/repos/' . RBB_GITHUB_REPO . '/' ) || '' === Settings::token() ) {
			return $args;
		}
		$accept = false !== strpos( $url, '/releases/assets/' ) ? 'application/octet-stream' : 'application/vnd.github+json';
		$args['headers'] = array_merge( isset( $args['headers'] ) ? (array) $args['headers'] : [], self::headers( $accept ) );
		return $args;
	}

	/** GitHub redirects asset downloads to signed storage URLs, which reject a second credential. */
	public static function strip_auth_on_redirect( &$location, &$headers ) {
		if ( isset( $headers['Authorization'] ) && 'api.github.com' !== wp_parse_url( $location, PHP_URL_HOST ) ) {
			unset( $headers['Authorization'] );
		}
	}

	/** Keeps the installed folder name, whatever the archive's root folder is called. */
	public static function fix_folder( $source, $remote_source, $upgrader, $hook_extra = [] ) {
		global $wp_filesystem;
		if ( empty( $hook_extra['plugin'] ) || RBB_BASENAME !== $hook_extra['plugin'] || ! $wp_filesystem ) {
			return $source;
		}
		$wanted = trailingslashit( $remote_source ) . dirname( RBB_BASENAME );
		if ( untrailingslashit( $source ) === $wanted ) {
			return $source;
		}
		if ( $wp_filesystem->move( untrailingslashit( $source ), $wanted, true ) ) {
			return trailingslashit( $wanted );
		}
		return new \WP_Error( 'rbb_folder', __( 'Could not prepare the update folder.', 'bricks-react-bits' ) );
	}

	public static function auto_update( $update, $item ) {
		if ( isset( $item->plugin ) && RBB_BASENAME === $item->plugin && Settings::get( 'auto_update' ) ) {
			return true;
		}
		return $update;
	}

	public static function after_update( $upgrader, $options ) {
		if ( isset( $options['type'] ) && 'plugin' === $options['type'] ) {
			self::flush();
		}
	}

	/** Settings › React Bits › "Check now". */
	public static function manual_check() {
		if ( empty( $_GET['rbb-check'] ) || ! current_user_can( 'update_plugins' ) ) {
			return;
		}
		check_admin_referer( 'rbb-check' );
		self::flush();
		self::latest();
		delete_site_transient( 'update_plugins' );
		wp_update_plugins();
		wp_safe_redirect( Admin::url( Admin::SETTINGS ) );
		exit;
	}
}
