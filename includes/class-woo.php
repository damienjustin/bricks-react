<?php
/**
 * WooCommerce elements (Bloomin · WooCommerce): the data they read in PHP
 * (product, order, account) and the forms rendered here so that they post to
 * WooCommerce's own handlers (checkout, login, registration, account pages).
 *
 * Without WooCommerce (dashboard previews), every method returns demo data.
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

final class Woo {

	public static function active() {
		return class_exists( 'WooCommerce' ) && function_exists( 'WC' );
	}

	/** Builder canvas: elements without context (no product, no order) show demo data to be styled. */
	private static function builder() {
		return class_exists( __NAMESPACE__ . '\\Assets' ) && Assets::in_builder();
	}

	/* ───────────── front-end config ───────────── */

	/** window.rbbConfig.woo: Store API access, page URLs, translated labels. */
	public static function config() {
		if ( ! self::active() ) {
			return null;
		}
		return [
			'api'          => esc_url_raw( rest_url( 'wc/store/v1/' ) ),
			'nonce'        => wp_create_nonce( 'wc_store_api' ),
			'cart'         => wc_get_cart_url(),
			'checkout'     => wc_get_checkout_url(),
			'shop'         => wc_get_page_permalink( 'shop' ),
			'account'      => wc_get_page_permalink( 'myaccount' ),
			'taxIncl'      => 'incl' === get_option( 'woocommerce_tax_display_cart' ),
			'freeShipping' => self::free_shipping_min(),
			'placeholder'  => wc_placeholder_img_src( 'woocommerce_single' ),
			'i18n'         => self::strings(),
		];
	}

	/** Labels the shopper sees, used when the element's own text is left empty. */
	public static function strings() {
		return [
			'cartTitle'      => __( 'Your cart', 'bricks-react-bits' ),
			'cartEmpty'      => __( 'Your cart is empty.', 'bricks-react-bits' ),
			'continue'       => __( 'Continue shopping', 'bricks-react-bits' ),
			'checkout'       => __( 'Checkout', 'bricks-react-bits' ),
			'viewCart'       => __( 'View cart', 'bricks-react-bits' ),
			'subtotal'       => __( 'Subtotal', 'bricks-react-bits' ),
			'discount'       => __( 'Discount', 'bricks-react-bits' ),
			'remove'         => __( 'Remove', 'bricks-react-bits' ),
			'couponPlace'    => __( 'Coupon code', 'bricks-react-bits' ),
			'apply'          => __( 'Apply', 'bricks-react-bits' ),
			'shippingNote'   => __( 'Shipping and taxes calculated at checkout.', 'bricks-react-bits' ),
			'freeLeft'       => __( 'Add {amount} more for free shipping', 'bricks-react-bits' ),
			'freeDone'       => __( 'Free shipping unlocked', 'bricks-react-bits' ),
			'add'            => __( 'Add to cart', 'bricks-react-bits' ),
			'added'          => __( 'Added', 'bricks-react-bits' ),
			'options'        => __( 'Choose options', 'bricks-react-bits' ),
			'outOfStock'     => __( 'Out of stock', 'bricks-react-bits' ),
			'quickView'      => __( 'Quick view', 'bricks-react-bits' ),
			'viewProduct'    => __( 'View details', 'bricks-react-bits' ),
			'wishlistAdd'    => __( 'Add to wishlist', 'bricks-react-bits' ),
			'wishlistRemove' => __( 'Remove from wishlist', 'bricks-react-bits' ),
			'wishlistEmpty'  => __( 'Your wishlist is empty.', 'bricks-react-bits' ),
			'recent'         => __( 'Recently viewed', 'bricks-react-bits' ),
			'saleEnds'       => __( 'Offer ends in', 'bricks-react-bits' ),
			'days'           => __( 'days', 'bricks-react-bits' ),
			'hours'          => __( 'hours', 'bricks-react-bits' ),
			'minutes'        => __( 'min', 'bricks-react-bits' ),
			'seconds'        => __( 'sec', 'bricks-react-bits' ),
			'stockLeft'      => __( 'Only {count} left in stock', 'bricks-react-bits' ),
			'inStock'        => __( 'In stock', 'bricks-react-bits' ),
			'reviews'        => __( '{count} reviews', 'bricks-react-bits' ),
			'review'         => __( '{count} review', 'bricks-react-bits' ),
			'outOf'          => __( 'out of 5', 'bricks-react-bits' ),
			'addedToCart'    => __( '{name} has been added to your cart.', 'bricks-react-bits' ),
			'close'          => __( 'Close', 'bricks-react-bits' ),
			'quantity'       => __( 'Quantity', 'bricks-react-bits' ),
			'decrease'       => __( 'Decrease quantity', 'bricks-react-bits' ),
			'increase'       => __( 'Increase quantity', 'bricks-react-bits' ),
			'login'          => __( 'Log in', 'bricks-react-bits' ),
			'logout'         => __( 'Log out', 'bricks-react-bits' ),
			'account'        => __( 'My account', 'bricks-react-bits' ),
			'hello'          => __( 'Hello {name}', 'bricks-react-bits' ),
			'next'           => __( 'Continue', 'bricks-react-bits' ),
			'back'           => __( 'Back', 'bricks-react-bits' ),
			'stepDetails'    => __( 'Details', 'bricks-react-bits' ),
			'stepShipping'   => __( 'Shipping', 'bricks-react-bits' ),
			'stepPayment'    => __( 'Payment', 'bricks-react-bits' ),
			'summary'        => __( 'Order summary', 'bricks-react-bits' ),
			'showSummary'    => __( 'Show order summary', 'bricks-react-bits' ),
			'hideSummary'    => __( 'Hide order summary', 'bricks-react-bits' ),
			'required'       => __( 'Please fill in the required fields.', 'bricks-react-bits' ),
			'showPassword'   => __( 'Show password', 'bricks-react-bits' ),
			'hidePassword'   => __( 'Hide password', 'bricks-react-bits' ),
			'error'          => __( 'Something went wrong. Please try again.', 'bricks-react-bits' ),
			'wishlist'       => __( 'Wishlist', 'bricks-react-bits' ),
			'orderTitle'     => __( 'Order #{number}', 'bricks-react-bits' ),
			'placed'         => __( 'Order placed', 'bricks-react-bits' ),
			'paid'           => __( 'Payment received', 'bricks-react-bits' ),
			'preparing'      => __( 'Preparing', 'bricks-react-bits' ),
			'completed'      => __( 'Completed', 'bricks-react-bits' ),
		];
	}

	/** Minimum amount of the first "Free shipping" method that needs one, 0 if none. */
	public static function free_shipping_min() {
		if ( ! self::active() || ! class_exists( 'WC_Shipping_Zones' ) ) {
			return 0;
		}
		$zones   = \WC_Shipping_Zones::get_zones();
		$zones[] = [ 'zone_id' => 0 ];
		foreach ( $zones as $zone ) {
			$zone = \WC_Shipping_Zones::get_zone( $zone['zone_id'] );
			if ( ! $zone ) {
				continue;
			}
			foreach ( $zone->get_shipping_methods( true ) as $method ) {
				if ( 'free_shipping' === $method->id && in_array( $method->get_option( 'requires' ), [ 'min_amount', 'either', 'both' ], true ) ) {
					$min = (float) $method->get_option( 'min_amount' );
					if ( $min > 0 ) {
						return $min;
					}
				}
			}
		}
		return 0;
	}

	/* ───────────── data props ───────────── */

	/** Props computed in PHP, merged over the element's own. */
	public static function data( $slug, array $props, array $settings ) {
		switch ( $slug ) {
			case 'add-to-cart-button':
			case 'sticky-add-to-cart':
			case 'quick-view':
			case 'wishlist-button':
			case 'sale-countdown':
			case 'rating-summary':
			case 'stock-bar':
				$id               = isset( $props['product'] ) ? (int) $props['product'] : 0;
				$props['product'] = self::product( $id );
				break;
			case 'recently-viewed':
				$current          = self::active() && function_exists( 'is_product' ) && is_product() ? get_the_ID() : 0;
				$props['current'] = (int) $current;
				break;
			case 'free-shipping-bar':
			case 'side-cart':
				if ( empty( $props['threshold'] ) ) {
					$props['threshold'] = self::active() ? self::free_shipping_min() : 100;
				}
				break;
			case 'account-menu':
				$props['account'] = self::account();
				break;
			case 'order-timeline':
				$props['order'] = self::order( ! empty( $props['latest'] ) );
				break;
		}
		if ( ! self::active() || self::builder() ) {
			$props['demo'] = true;
		}
		return $props;
	}

	/**
	 * Product the element is about: the chosen one, else the product of the
	 * page or of the query loop. Null when there is none (demo in the builder).
	 */
	public static function product( $id = 0 ) {
		if ( ! self::active() ) {
			return self::demo_product();
		}
		$product = $id ? wc_get_product( $id ) : null;
		if ( ! $product ) {
			$product = isset( $GLOBALS['product'] ) && $GLOBALS['product'] instanceof \WC_Product ? $GLOBALS['product'] : wc_get_product( get_the_ID() );
		}
		if ( ! $product instanceof \WC_Product ) {
			return self::builder() ? self::demo_product() : null;
		}

		$image   = wp_get_attachment_image_src( $product->get_image_id(), 'woocommerce_thumbnail' );
		$sale_to = $product->get_date_on_sale_to();
		$counts  = $product->get_rating_counts();
		$stars   = [];
		for ( $i = 5; $i >= 1; $i-- ) {
			$stars[] = isset( $counts[ $i ] ) ? (int) $counts[ $i ] : 0;
		}

		return [
			'id'          => $product->get_id(),
			'type'        => $product->get_type(),
			'name'        => wp_strip_all_tags( $product->get_name() ),
			'link'        => $product->get_permalink(),
			'image'       => $image ? $image[0] : wc_placeholder_img_src( 'woocommerce_thumbnail' ),
			'price'       => wp_kses_post( $product->get_price_html() ),
			'purchasable' => $product->is_purchasable(),
			'inStock'     => $product->is_in_stock(),
			'simple'      => $product->is_type( 'simple' ),
			'stock'       => $product->managing_stock() ? (int) $product->get_stock_quantity() : null,
			'saleEnd'     => $sale_to && $product->is_on_sale() ? $sale_to->getTimestamp() * 1000 : null,
			'rating'      => (float) $product->get_average_rating(),
			'reviews'     => (int) $product->get_review_count(),
			'stars'       => $stars,
		];
	}

	private static function demo_product() {
		return [
			'id'          => 0,
			'type'        => 'simple',
			'name'        => 'Linen notebook',
			'link'        => '#',
			'image'       => '',
			'price'       => '<del><span class="woocommerce-Price-amount amount">CHF&nbsp;18.00</span></del> <ins><span class="woocommerce-Price-amount amount">CHF&nbsp;14.00</span></ins>',
			'purchasable' => true,
			'inStock'     => true,
			'simple'      => true,
			'stock'       => 3,
			'saleEnd'     => null,
			'rating'      => 4.4,
			'reviews'     => 27,
			'stars'       => [ 16, 7, 2, 1, 1 ],
		];
	}

	/** Logged-in visitor and the account pages, for the Account Menu. */
	public static function account() {
		if ( ! self::active() ) {
			return [
				'loggedIn' => true,
				'name'     => 'Léa',
				'avatar'   => '',
				'login'    => '#',
				'items'    => self::demo_menu(),
			];
		}
		$login = wc_get_page_permalink( 'myaccount' );
		if ( ! is_user_logged_in() ) {
			return [
				'loggedIn' => false,
				'login'    => $login,
				'register' => 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ),
			];
		}
		$user  = wp_get_current_user();
		$items = [];
		foreach ( wc_get_account_menu_items() as $endpoint => $label ) {
			$items[] = [
				'key'   => $endpoint,
				'label' => wp_strip_all_tags( $label ),
				'link'  => wc_get_account_endpoint_url( $endpoint ),
			];
		}
		return [
			'loggedIn' => true,
			'name'     => $user->first_name ? $user->first_name : $user->display_name,
			'avatar'   => get_avatar_url( $user->ID, [ 'size' => 96, 'default' => 'blank' ] ),
			'login'    => $login,
			'items'    => $items,
		];
	}

	private static function demo_menu() {
		$out = [];
		foreach ( [ 'dashboard' => 'Dashboard', 'orders' => 'Orders', 'downloads' => 'Downloads', 'edit-address' => 'Addresses', 'edit-account' => 'Account details', 'customer-logout' => 'Log out' ] as $key => $label ) {
			$out[] = [ 'key' => $key, 'label' => $label, 'link' => '#' ];
		}
		return $out;
	}

	/**
	 * Order of the page: the order viewed in My account, the order just
	 * placed (with its key), or the visitor's latest one when asked.
	 */
	public static function order( $latest = false ) {
		if ( ! self::active() ) {
			return self::demo_order();
		}
		$order = null;
		$view  = absint( get_query_var( 'view-order' ) );
		$recv  = absint( get_query_var( 'order-received' ) );
		if ( $view && current_user_can( 'view_order', $view ) ) {
			$order = wc_get_order( $view );
		} elseif ( $recv ) {
			$candidate = wc_get_order( $recv );
			$key       = isset( $_GET['key'] ) ? wc_clean( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only, checked against the order key.
			if ( $candidate && hash_equals( $candidate->get_order_key(), $key ) ) {
				$order = $candidate;
			}
		} elseif ( $latest && is_user_logged_in() ) {
			$orders = wc_get_orders(
				[
					'customer' => get_current_user_id(),
					'limit'    => 1,
					'orderby'  => 'date',
					'order'    => 'DESC',
				]
			);
			$order  = $orders ? $orders[0] : null;
		}
		if ( ! $order instanceof \WC_Order ) {
			return self::builder() ? self::demo_order() : null;
		}
		$date = function ( $d ) {
			return $d ? $d->getTimestamp() * 1000 : null;
		};
		return [
			'number'    => $order->get_order_number(),
			'status'    => $order->get_status(),
			'statusName'=> wc_get_order_status_name( $order->get_status() ),
			'total'     => wp_kses_post( $order->get_formatted_order_total() ),
			'created'   => $date( $order->get_date_created() ),
			'paid'      => $date( $order->get_date_paid() ),
			'completed' => $date( $order->get_date_completed() ),
			'link'      => is_user_logged_in() ? $order->get_view_order_url() : '',
		];
	}

	private static function demo_order() {
		$now = time() * 1000;
		return [
			'number'     => '1042',
			'status'     => 'processing',
			'statusName' => 'Processing',
			'total'      => 'CHF&nbsp;86.00',
			'created'    => $now - 86400000 * 2,
			'paid'       => $now - 86400000 * 2 + 600000,
			'completed'  => null,
			'link'       => '#',
		];
	}

	/* ───────────── server-rendered elements ───────────── */

	public static function render( $slug, array $props, array $settings ) {
		switch ( $slug ) {
			case 'checkout':
				return self::checkout( $props );
			case 'login-register':
				return self::login_register( $props );
			case 'account-dashboard':
				return self::account_dashboard( $props );
		}
		return '';
	}

	private static function text( array $props, $key, $fallback ) {
		return isset( $props[ $key ] ) && is_string( $props[ $key ] ) && '' !== trim( $props[ $key ] ) ? $props[ $key ] : $fallback;
	}

	/** Checkout: WooCommerce's own form, laid out and split in steps by the script. */
	private static function checkout( array $props ) {
		if ( ! self::active() ) {
			return self::demo_checkout();
		}
		if ( self::builder() && ( ! WC()->cart || WC()->cart->is_empty() ) ) {
			// An empty cart shows a notice instead of the form: the builder gets the demo to style.
			return self::demo_checkout();
		}
		return '<div class="w rbb-co" data-sticky="' . ( isset( $props['stickySummary'] ) && false === $props['stickySummary'] ? 'false' : 'true' ) . '">' . do_shortcode( '[woocommerce_checkout]' ) . '</div>';
	}

	/** Login and registration forms, posted to WooCommerce's form handler. */
	private static function login_register( array $props, $notices = true ) {
		$s       = self::strings();
		$active  = self::active();
		$account = $active ? wc_get_page_permalink( 'myaccount' ) : '#';

		if ( $active && is_user_logged_in() && ! self::builder() ) {
			$user = wp_get_current_user();
			return '<div class="w rbb-lr rbb-lr--in" data-rbb-part="card"><p>' . esc_html( str_replace( '{name}', $user->display_name, $s['hello'] ) ) . '</p><p class="rbb-lr-links"><a class="rbb-wbtn" data-rbb-part="button" href="' . esc_url( $account ) . '">' . esc_html( $s['account'] ) . '</a> <a href="' . esc_url( wc_logout_url() ) . '">' . esc_html( $s['logout'] ) . '</a></p></div>';
		}

		$register = $active ? 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) : true;
		if ( isset( $props['register'] ) && false === $props['register'] ) {
			$register = false;
		}
		$gen_user = $active && 'yes' === get_option( 'woocommerce_registration_generate_username' );
		$gen_pass = $active && 'yes' === get_option( 'woocommerce_registration_generate_password' );
		$redirect = isset( $props['redirect']['url'] ) ? $props['redirect']['url'] : ( isset( $props['redirect'] ) && is_string( $props['redirect'] ) ? $props['redirect'] : '' );
		$lost     = $active ? wp_lostpassword_url() : '#';

		$login_title    = self::text( $props, 'loginTitle', __( 'Log in', 'bricks-react-bits' ) );
		$register_title = self::text( $props, 'registerTitle', __( 'Create an account', 'bricks-react-bits' ) );
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- refills the fields after a failed attempt; WooCommerce checks the nonce.
		$posted_user  = ! empty( $_POST['username'] ) && isset( $_POST['login'] ) ? sanitize_user( wp_unslash( $_POST['username'] ) ) : '';
		$posted_email = ! empty( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		$posted_reg   = ! empty( $_POST['username'] ) && isset( $_POST['register'] ) ? sanitize_user( wp_unslash( $_POST['username'] ) ) : '';
		$start        = isset( $_POST['register'] ) && $register ? 'register' : self::text( $props, 'start', 'login' );
		// phpcs:enable

		$uid = wp_unique_id( 'rbb-lr-' );
		$pw  = function ( $id, $autocomplete ) use ( $s ) {
			return '<span class="rbb-pw"><input type="password" class="input-text" name="password" id="' . esc_attr( $id ) . '" autocomplete="' . esc_attr( $autocomplete ) . '" required data-rbb-part="field">'
				. '<button type="button" class="rbb-pw-toggle" aria-label="' . esc_attr( $s['showPassword'] ) . '" data-show="' . esc_attr( $s['showPassword'] ) . '" data-hide="' . esc_attr( $s['hidePassword'] ) . '" hidden>'
				. '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button></span>';
		};
		$capture = function ( $hook ) use ( $active ) {
			if ( ! $active ) {
				return '';
			}
			ob_start();
			do_action( $hook );
			return ob_get_clean();
		};

		$html = '<div class="w rbb-lr" data-tab="' . ( 'register' === $start && $register ? 'register' : 'login' ) . '" data-rbb-part="card">';
		if ( $register ) {
			$html .= '<div class="rbb-lr-tabs" role="tablist" data-rbb-part="tabs">'
				. '<button type="button" role="tab" id="' . $uid . '-t1" aria-controls="' . $uid . '-login" data-tab="login">' . esc_html( $login_title ) . '</button>'
				. '<button type="button" role="tab" id="' . $uid . '-t2" aria-controls="' . $uid . '-register" data-tab="register">' . esc_html( $register_title ) . '</button>'
				. '<span class="rbb-lr-ind" aria-hidden="true"></span></div>';
		} else {
			$html .= '<h2 class="rbb-lr-title" data-rbb-part="title">' . esc_html( $login_title ) . '</h2>';
		}
		if ( $active && $notices && function_exists( 'wc_print_notices' ) ) {
			$html .= wc_print_notices( true );
		}

		// Login.
		$html .= '<form class="woocommerce-form woocommerce-form-login login rbb-lr-panel" method="post" id="' . $uid . '-login" data-panel="login" role="tabpanel" aria-labelledby="' . $uid . '-t1">';
		$html .= $capture( 'woocommerce_login_form_start' );
		$html .= '<p class="form-row form-row-wide"><label for="' . $uid . '-u">' . esc_html__( 'Username or email address', 'bricks-react-bits' ) . '&nbsp;<span class="required" aria-hidden="true">*</span></label>'
			. '<input type="text" class="input-text" name="username" id="' . $uid . '-u" autocomplete="username" value="' . esc_attr( $posted_user ) . '" required data-rbb-part="field"></p>';
		$html .= '<p class="form-row form-row-wide"><label for="' . $uid . '-p">' . esc_html__( 'Password', 'bricks-react-bits' ) . '&nbsp;<span class="required" aria-hidden="true">*</span></label>' . $pw( $uid . '-p', 'current-password' ) . '</p>';
		$html .= $capture( 'woocommerce_login_form' );
		$html .= '<p class="rbb-lr-row"><label class="rbb-check"><input name="rememberme" type="checkbox" value="forever"> <span>' . esc_html__( 'Remember me', 'bricks-react-bits' ) . '</span></label>'
			. '<a class="rbb-lr-lost" href="' . esc_url( $lost ) . '">' . esc_html__( 'Lost your password?', 'bricks-react-bits' ) . '</a></p>';
		$html .= $active ? wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce', true, false ) : '';
		if ( $redirect ) {
			$html .= '<input type="hidden" name="redirect" value="' . esc_url( $redirect ) . '">';
		}
		$html .= '<button type="submit" class="rbb-wbtn rbb-lr-submit" name="login" value="1" data-rbb-part="button">' . esc_html( self::text( $props, 'loginButton', __( 'Log in', 'bricks-react-bits' ) ) ) . '</button>';
		$html .= $capture( 'woocommerce_login_form_end' );
		$html .= '</form>';

		// Registration.
		if ( $register ) {
			$html .= '<form class="woocommerce-form woocommerce-form-register register rbb-lr-panel" method="post" id="' . $uid . '-register" data-panel="register" role="tabpanel" aria-labelledby="' . $uid . '-t2">';
			$html .= $capture( 'woocommerce_register_form_start' );
			if ( ! $gen_user ) {
				$html .= '<p class="form-row form-row-wide"><label for="' . $uid . '-ru">' . esc_html__( 'Username', 'bricks-react-bits' ) . '&nbsp;<span class="required" aria-hidden="true">*</span></label>'
					. '<input type="text" class="input-text" name="username" id="' . $uid . '-ru" autocomplete="username" value="' . esc_attr( $posted_reg ) . '" required data-rbb-part="field"></p>';
			}
			$html .= '<p class="form-row form-row-wide"><label for="' . $uid . '-re">' . esc_html__( 'Email address', 'bricks-react-bits' ) . '&nbsp;<span class="required" aria-hidden="true">*</span></label>'
				. '<input type="email" class="input-text" name="email" id="' . $uid . '-re" autocomplete="email" value="' . esc_attr( $posted_email ) . '" required data-rbb-part="field"></p>';
			if ( ! $gen_pass ) {
				$html .= '<p class="form-row form-row-wide"><label for="' . $uid . '-rp">' . esc_html__( 'Password', 'bricks-react-bits' ) . '&nbsp;<span class="required" aria-hidden="true">*</span></label>' . $pw( $uid . '-rp', 'new-password' ) . '</p>';
			} else {
				$html .= '<p class="rbb-lr-note">' . esc_html__( 'A link to set a new password will be sent to your email address.', 'bricks-react-bits' ) . '</p>';
			}
			$html .= $capture( 'woocommerce_register_form' );
			$html .= $active ? wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce', true, false ) : '';
			$html .= '<button type="submit" class="rbb-wbtn rbb-lr-submit" name="register" value="1" data-rbb-part="button">' . esc_html( self::text( $props, 'registerButton', __( 'Create my account', 'bricks-react-bits' ) ) ) . '</button>';
			$html .= $capture( 'woocommerce_register_form_end' );
			$html .= '</form>';
		}
		return $html . '</div>';
	}

	/** Icon of an account page, by endpoint. */
	private static function icon( $endpoint ) {
		$paths = [
			'dashboard'       => '<path d="M3 3h7v9H3zM14 3h7v5h-7zM14 12h7v9h-7zM3 16h7v5H3z"/>',
			'orders'          => '<path d="M6 7h12l-1 13H7L6 7Z"/><path d="M9 7a3 3 0 0 1 6 0"/>',
			'downloads'       => '<path d="M12 4v11m0 0-4-4m4 4 4-4M5 20h14"/>',
			'edit-address'    => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
			'payment-methods' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/>',
			'edit-account'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
			'customer-logout' => '<path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/>',
		];
		$path = isset( $paths[ $endpoint ] ) ? $paths[ $endpoint ] : '<circle cx="12" cy="12" r="8"/>';
		return '<svg class="rbb-acc-icon" viewBox="0 0 24 24" aria-hidden="true">' . $path . '</svg>';
	}

	/** My account: navigation, overview and WooCommerce's own account pages. */
	private static function account_dashboard( array $props ) {
		$active = self::active();
		$demo   = ! $active || ( self::builder() && ! is_user_logged_in() );

		if ( ! $demo && ! is_user_logged_in() ) {
			// Lost and reset password pages of My account, then login.
			if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'lost-password' ) && class_exists( 'WC_Shortcode_My_Account' ) ) {
				ob_start();
				wc_print_notices();
				if ( ! empty( $_GET['show-reset-form'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- WooCommerce's own flow.
					\WC_Shortcode_My_Account::lost_password();
				} else {
					wc_get_template( 'myaccount/form-lost-password.php' );
				}
				return '<div class="w rbb-acc rbb-acc--lost woocommerce" data-rbb-part="card">' . ob_get_clean() . '</div>';
			}
			return '<div class="w rbb-acc rbb-acc--out">' . self::login_register( $props ) . '</div>';
		}

		$nav_style = self::text( $props, 'navStyle', 'sidebar' );
		$icons     = ! isset( $props['icons'] ) || false !== $props['icons'];

		if ( $demo ) {
			$items    = self::demo_menu();
			$current  = 'dashboard';
			$name     = 'Léa';
			$email    = 'lea@example.com';
			$avatar   = '';
			$content  = self::overview_demo( $props );
		} else {
			$user    = wp_get_current_user();
			$name    = $user->first_name ? $user->first_name : $user->display_name;
			$email   = $user->user_email;
			$avatar  = get_avatar_url( $user->ID, [ 'size' => 120, 'default' => 'blank' ] );
			$items   = [];
			foreach ( wc_get_account_menu_items() as $endpoint => $label ) {
				$items[] = [
					'key'   => $endpoint,
					'label' => $label,
					'link'  => wc_get_account_endpoint_url( $endpoint ),
				];
			}
			$current = WC()->query->get_current_endpoint();
			$current = $current ? $current : 'dashboard';
			if ( 'dashboard' === $current && ( ! isset( $props['overview'] ) || false !== $props['overview'] ) ) {
				$content = self::overview( $props, $user );
			} else {
				ob_start();
				do_action( 'woocommerce_account_content' );
				$content = ob_get_clean();
			}
			if ( function_exists( 'wc_print_notices' ) ) {
				$content = wc_print_notices( true ) . $content;
			}
		}

		$nav = '<nav class="rbb-acc-nav" aria-label="' . esc_attr__( 'Account pages', 'bricks-react-bits' ) . '" data-rbb-part="nav">';
		if ( ! isset( $props['profile'] ) || false !== $props['profile'] ) {
			$nav .= '<div class="rbb-acc-user">' . '<span class="rbb-acc-avatar" aria-hidden="true">' . esc_html( function_exists( 'mb_substr' ) ? mb_substr( $name, 0, 1 ) : substr( $name, 0, 1 ) ) . ( $avatar ? '<img src="' . esc_url( $avatar ) . '" alt="" width="48" height="48" loading="lazy" onerror="this.remove()">' : '' ) . '</span>'
				. '<span><strong>' . esc_html( $name ) . '</strong><small>' . esc_html( $email ) . '</small></span></div>';
		}
		$nav .= '<ul>';
		foreach ( $items as $item ) {
			$is   = $item['key'] === $current;
			$nav .= '<li class="rbb-acc-' . esc_attr( $item['key'] ) . '"><a href="' . esc_url( $item['link'] ) . '"' . ( $is ? ' aria-current="page"' : '' ) . ' data-rbb-part="navLink">' . ( $icons ? self::icon( $item['key'] ) : '' ) . '<span>' . esc_html( wp_strip_all_tags( $item['label'] ) ) . '</span></a></li>';
		}
		$nav .= '</ul></nav>';

		return '<div class="w rbb-acc woocommerce" data-nav="' . esc_attr( $nav_style ) . '">' . $nav . '<div class="rbb-acc-content woocommerce-MyAccount-content" data-rbb-part="content">' . $content . '</div></div>';
	}

	/** Dashboard page of My account: greeting, shortcuts and recent orders. */
	private static function overview( array $props, $user ) {
		$uid    = $user->ID;
		$count  = (int) count(
			wc_get_orders(
				[
					'customer' => $uid,
					'limit'    => -1,
					'return'   => 'ids',
				]
			)
		);
		$limit  = isset( $props['recentOrders'] ) ? max( 0, (int) $props['recentOrders'] ) : 3;
		$orders = $limit ? wc_get_orders(
			[
				'customer' => $uid,
				'limit'    => $limit,
				'orderby'  => 'date',
				'order'    => 'DESC',
			]
		) : [];
		$customer = new \WC_Customer( $uid );
		$city     = trim( $customer->get_billing_city() . ( $customer->get_billing_country() ? ', ' . $customer->get_billing_country() : '' ), ', ' );

		$rows = [];
		foreach ( $orders as $order ) {
			$rows[] = [
				'number' => $order->get_order_number(),
				'date'   => wc_format_datetime( $order->get_date_created() ),
				'status' => $order->get_status(),
				'label'  => wc_get_order_status_name( $order->get_status() ),
				'total'  => $order->get_formatted_order_total(),
				'link'   => $order->get_view_order_url(),
			];
		}
		$name = $user->first_name ? $user->first_name : $user->display_name;
		return self::overview_html(
			$props,
			$name,
			[
				[ 'orders', __( 'Orders', 'bricks-react-bits' ), (string) $count, wc_get_account_endpoint_url( 'orders' ) ],
				[ 'edit-address', __( 'Addresses', 'bricks-react-bits' ), $city ? $city : __( 'Add an address', 'bricks-react-bits' ), wc_get_account_endpoint_url( 'edit-address' ) ],
				[ 'edit-account', __( 'Account details', 'bricks-react-bits' ), $user->user_email, wc_get_account_endpoint_url( 'edit-account' ) ],
			],
			$rows,
			wc_get_account_endpoint_url( 'orders' )
		);
	}

	private static function overview_demo( array $props ) {
		$rows = [];
		foreach ( [ [ '1042', 'processing', 'Processing', 'CHF&nbsp;86.00' ], [ '1031', 'completed', 'Completed', 'CHF&nbsp;45.00' ], [ '1018', 'completed', 'Completed', 'CHF&nbsp;132.00' ] ] as $i => $o ) {
			$rows[] = [
				'number' => $o[0],
				'date'   => gmdate( 'j M Y', time() - 86400 * ( 2 + $i * 19 ) ),
				'status' => $o[1],
				'label'  => $o[2],
				'total'  => $o[3],
				'link'   => '#',
			];
		}
		return self::overview_html(
			$props,
			'Léa',
			[
				[ 'orders', 'Orders', '12', '#' ],
				[ 'edit-address', 'Addresses', 'Lausanne, CH', '#' ],
				[ 'edit-account', 'Account details', 'lea@example.com', '#' ],
			],
			array_slice( $rows, 0, isset( $props['recentOrders'] ) ? max( 0, (int) $props['recentOrders'] ) : 3 ),
			'#'
		);
	}

	private static function overview_html( array $props, $name, array $cards, array $rows, $all_link ) {
		$greeting = str_replace( '{name}', $name, self::text( $props, 'greeting', __( 'Hello {name}', 'bricks-react-bits' ) ) );
		$intro    = self::text( $props, 'intro', __( 'Follow your orders, manage your addresses and update your details.', 'bricks-react-bits' ) );
		$html     = '<div class="rbb-acc-over"><h2 class="rbb-acc-hello" data-rbb-part="title">' . esc_html( $greeting ) . '</h2><p class="rbb-acc-intro">' . esc_html( $intro ) . '</p>';
		$html    .= '<div class="rbb-acc-cards">';
		foreach ( $cards as $card ) {
			$html .= '<a class="rbb-acc-card" href="' . esc_url( $card[3] ) . '" data-rbb-part="card">' . self::icon( $card[0] ) . '<span class="rbb-acc-card-label">' . esc_html( $card[1] ) . '</span><strong>' . esc_html( $card[2] ) . '</strong></a>';
		}
		$html .= '</div>';
		if ( $rows ) {
			$html .= '<div class="rbb-acc-recent"><div class="rbb-acc-recent-head"><h3>' . esc_html__( 'Recent orders', 'bricks-react-bits' ) . '</h3><a href="' . esc_url( $all_link ) . '">' . esc_html__( 'See all', 'bricks-react-bits' ) . '</a></div><ul>';
			foreach ( $rows as $row ) {
				$html .= '<li><a href="' . esc_url( $row['link'] ) . '"><span class="rbb-acc-num">#' . esc_html( $row['number'] ) . '</span><span class="rbb-acc-date">' . esc_html( $row['date'] ) . '</span>'
					. '<span class="rbb-acc-status" data-status="' . esc_attr( $row['status'] ) . '">' . esc_html( $row['label'] ) . '</span><span class="rbb-acc-total">' . wp_kses_post( $row['total'] ) . '</span></a></li>';
			}
			$html .= '</ul></div>';
		}
		return $html . '</div>';
	}

	/** Checkout markup of the dashboard preview: WooCommerce's structure, with demo fields. */
	private static function demo_checkout() {
		$field = function ( $id, $label, $class = 'form-row-wide', $type = 'text', $value = '' ) {
			return '<p class="form-row ' . $class . ' validate-required" id="' . $id . '_field"><label for="' . $id . '">' . esc_html( $label ) . '&nbsp;<abbr class="required" title="required">*</abbr></label><span class="woocommerce-input-wrapper"><input type="' . $type . '" class="input-text" name="' . $id . '" id="' . $id . '" value="' . esc_attr( $value ) . '"></span></p>';
		};
		$billing = $field( 'billing_first_name', 'First name', 'form-row-first' ) . $field( 'billing_last_name', 'Last name', 'form-row-last' )
			. $field( 'billing_address_1', 'Street address' ) . $field( 'billing_postcode', 'Postcode', 'form-row-first' ) . $field( 'billing_city', 'Town / City', 'form-row-last' )
			. $field( 'billing_email', 'Email address', 'form-row-wide validate-email', 'email' );
		$row = function ( $name, $qty, $price ) {
			return '<tr class="cart_item"><td class="product-name">' . esc_html( $name ) . '&nbsp;<strong class="product-quantity">&times;&nbsp;' . $qty . '</strong></td><td class="product-total"><span class="woocommerce-Price-amount amount">' . $price . '</span></td></tr>';
		};
		return '<div class="w rbb-co" data-sticky="true"><div class="woocommerce"><form name="checkout" method="post" class="checkout woocommerce-checkout" action="#" onsubmit="return false">'
			. '<div class="col2-set" id="customer_details"><div class="col-1"><div class="woocommerce-billing-fields"><h3>Billing details</h3><div class="woocommerce-billing-fields__field-wrapper">' . $billing . '</div></div></div>'
			. '<div class="col-2"><div class="woocommerce-shipping-fields"><h3 id="ship-to-different-address"><label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox"><input class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" type="checkbox" name="ship_to_different_address" value="1"> <span>Ship to a different address?</span></label></h3></div>'
			. '<div class="woocommerce-additional-fields"><div class="woocommerce-additional-fields__field-wrapper"><p class="form-row notes" id="order_comments_field"><label for="order_comments">Order notes&nbsp;<span class="optional">(optional)</span></label><span class="woocommerce-input-wrapper"><textarea name="order_comments" class="input-text" id="order_comments" rows="2" cols="5"></textarea></span></p></div></div></div></div>'
			. '<h3 id="order_review_heading">Your order</h3><div id="order_review" class="woocommerce-checkout-review-order">'
			. '<table class="shop_table woocommerce-checkout-review-order-table"><thead><tr><th class="product-name">Product</th><th class="product-total">Subtotal</th></tr></thead><tbody>'
			. $row( 'Stoneware mug', 2, 'CHF&nbsp;48.00' ) . $row( 'Cedar candle', 1, 'CHF&nbsp;32.00' )
			. '</tbody><tfoot><tr class="cart-subtotal"><th>Subtotal</th><td><span class="woocommerce-Price-amount amount">CHF&nbsp;80.00</span></td></tr>'
			. '<tr class="woocommerce-shipping-totals shipping"><th>Shipping</th><td data-title="Shipping"><ul id="shipping_method" class="woocommerce-shipping-methods"><li><input type="radio" name="shipping_method[0]" id="shipping_method_0_flat" value="flat" class="shipping_method" checked><label for="shipping_method_0_flat">Standard: <span class="woocommerce-Price-amount amount">CHF&nbsp;9.00</span></label></li></ul></td></tr>'
			. '<tr class="order-total"><th>Total</th><td><strong><span class="woocommerce-Price-amount amount">CHF&nbsp;89.00</span></strong></td></tr></tfoot></table>'
			. '<div id="payment" class="woocommerce-checkout-payment"><ul class="wc_payment_methods payment_methods methods">'
			. '<li class="wc_payment_method payment_method_bacs"><input id="payment_method_bacs" type="radio" class="input-radio" name="payment_method" value="bacs" checked><label for="payment_method_bacs">Direct bank transfer</label><div class="payment_box payment_method_bacs"><p>Make your payment directly into our bank account.</p></div></li>'
			. '<li class="wc_payment_method payment_method_cod"><input id="payment_method_cod" type="radio" class="input-radio" name="payment_method" value="cod"><label for="payment_method_cod">Cash on delivery</label></li></ul>'
			. '<div class="form-row place-order"><button type="submit" class="button alt" name="woocommerce_checkout_place_order" id="place_order" value="Place order">Place order</button></div></div>'
			. '</div></form></div></div>';
	}
}
