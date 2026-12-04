<?php
/**
 * HTML of a React Bits element, shared by the Bricks element (front end and
 * builder) and the dashboard's live preview.
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

final class Markup {

	/** Layouts whose root is display: contents (no box of their own). */
	const BOXLESS = [ 'cursor', 'overlay' ];

	/** Root classes, merged by Bricks with its own (brxe-…, user classes). */
	public static function classes( array $rbb ) {
		$classes = [ 'rbb', 'rbb--' . self::layout( $rbb ) ];
		if ( ! empty( $rbb['slots'] ) ) {
			$classes[] = 'rbb--slots';
			$classes[] = 'rbb--slots-' . $rbb['slots'];
		}
		return $classes;
	}

	/**
	 * Classes of the mount: CrafterUI and Hyperiux elements get the scope of
	 * their stylesheet (.rbb-cui, .rbb-hx); CrafterUI ones with a dark Color
	 * scheme get .dark.
	 */
	public static function mount_classes( array $rbb, array $settings ) {
		$classes = 'rbb-mount';
		if ( self::is_hyperiux( $rbb ) ) {
			$classes .= ' rbb-hx';
		}
		if ( self::is_crafterui( $rbb ) ) {
			$classes .= ' rbb-cui';
			if ( isset( $settings['rbbScheme'] ) && 'dark' === $settings['rbbScheme'] ) {
				$classes .= ' dark';
			}
		}
		return $classes;
	}

	/** CrafterUI palette tokens a Bricks setting can override, as CSS variables. */
	const PALETTE = [ 'background', 'foreground', 'muted-foreground', 'muted', 'border', 'primary', 'primary-foreground' ];

	public static function palette_key( $token ) {
		return 'rbbPalette_' . str_replace( '-', '_', $token );
	}

	/**
	 * Inline style of a CrafterUI mount: the palette colours set on the element
	 * (`--background: …`), ahead of the light and dark palettes.
	 */
	public static function mount_style( array $rbb, array $settings ) {
		if ( self::is_hyperiux( $rbb ) ) {
			$height = self::height( $rbb, $settings );
			return '' !== $height && '100vh' !== $height ? '--rbb-vh:' . $height . ';' : '';
		}
		if ( ! self::is_crafterui( $rbb ) ) {
			return '';
		}
		$style = '';
		foreach ( self::PALETTE as $token ) {
			$key = self::palette_key( $token );
			if ( empty( $settings[ $key ] ) ) {
				continue;
			}
			$color = Props::color( $settings[ $key ] );
			if ( is_string( $color ) && '' !== $color && ! preg_match( '/[;{}<>"]/', $color ) ) {
				$style .= '--' . $token . ':' . $color . ';';
			}
		}
		return $style;
	}

	/**
	 * Height that replaces the screen height a Hyperiux effect was designed
	 * for (its h-screen, min-h-dvh… read --rbb-vh): the Height setting, else
	 * the element's default. A bare number is in pixels.
	 */
	public static function height( array $rbb, array $settings ) {
		if ( empty( $rbb['height'] ) ) {
			return '';
		}
		$value = isset( $settings['rbbHeight'] ) && is_scalar( $settings['rbbHeight'] ) ? trim( (string) $settings['rbbHeight'] ) : '';
		if ( '' === $value ) {
			return (string) $rbb['height'];
		}
		if ( is_numeric( $value ) ) {
			return $value . 'px';
		}
		return preg_match( '/^[a-z0-9.%()+\-*\/ ,]+$/i', $value ) ? $value : (string) $rbb['height'];
	}

	public static function is_hyperiux( array $rbb ) {
		return isset( $rbb['library'] ) && 'hyperiux' === $rbb['library'];
	}

	public static function is_crafterui( array $rbb ) {
		return isset( $rbb['library'] ) && 'crafterui' === $rbb['library'];
	}

	public static function layout( array $rbb ) {
		return isset( $rbb['layout'] ) ? $rbb['layout'] : 'block';
	}

	/** Whether the element starts loading right away instead of near the viewport. */
	public static function is_eager( array $rbb, array $settings ) {
		if ( ! empty( $settings['rbbLoad'] ) ) {
			return 'eager' === $settings['rbbLoad'];
		}
		return ! empty( $rbb['eager'] ) || in_array( self::layout( $rbb ), self::BOXLESS, true );
	}

	/**
	 * @param array       $rbb        Full manifest entry.
	 * @param array       $settings   Element settings.
	 * @param string      $root_attrs Rendered root attributes, including classes().
	 * @param string|null $children   Children HTML for nestable elements, null otherwise.
	 * @param object|null $element    Bricks element (dynamic data context).
	 * @return string
	 */
	public static function render( array $rbb, array $settings, $root_attrs, $children = null, $element = null ) {
		$layout = self::layout( $rbb );
		$slug   = isset( $rbb['slug'] ) ? $rbb['slug'] : '';
		$props  = Props::build( $rbb, $settings, $element );

		$data = sprintf(
			' data-rbb="%1$s" data-rbb-label="%2$s" data-rbb-props="%3$s"%4$s%5$s',
			esc_attr( $slug ),
			esc_attr( isset( $rbb['label'] ) ? $rbb['label'] : $slug ),
			esc_attr( wp_json_encode( (object) $props, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ),
			self::is_eager( $rbb, $settings ) ? ' data-rbb-load="eager"' : '',
			! empty( $settings['rbbMotion'] ) ? ' data-rbb-motion="keep"' : ''
		);

		$tag = 'div';
		if ( 'text' === $layout && ! empty( $settings['rbbTag'] ) && preg_match( '/^(div|h[1-6]|p|span)$/', $settings['rbbTag'] ) ) {
			$tag = $settings['rbbTag'];
		}
		$mount_tag = 'text' === $layout || 'inline' === $layout ? 'span' : 'div';
		$aria      = in_array( $layout, [ 'background', 'cursor', 'overlay' ], true ) ? ' aria-hidden="true"' : '';

		$html  = '<' . $tag . ' ' . trim( $root_attrs ) . $data . '>';
		if ( 'theme-toggle' === $slug ) {
			// Restores the visitor's choice as early as possible (the toggle sits high on the page).
			$html .= '<script>try{var t=localStorage.getItem("rbb-theme");if(t){document.documentElement.classList.toggle("dark",t==="dark");document.documentElement.style.colorScheme=t}}catch(e){}</script>';
		}
		$style = self::mount_style( $rbb, $settings );
		if ( ! empty( $rbb['server'] ) ) {
			// WooCommerce forms (checkout, account, login): rendered here so they
			// work with WooCommerce's own handlers, scripts and payment gateways;
			// the script (mounted next to them) only enhances them in place.
			$html .= '<div class="rbb-server">' . Woo::render( $slug, $props, $settings ) . '</div><div class="rbb-mount"></div>';
			return $html . '</' . $tag . '>';
		}
		list( $heading, $heading_at ) = self::heading( $rbb, $settings, $element );
		if ( 'below' !== $heading_at ) {
			$html .= $heading;
		}
		$html .= '<' . $mount_tag . ' class="' . esc_attr( self::mount_classes( $rbb, $settings ) ) . '"' . ( $style ? ' style="' . esc_attr( $style ) . '"' : '' ) . $aria . '>' . self::fallback( $layout, $props, $tag ) . '</' . $mount_tag . '>';
		if ( null !== $children ) {
			$html .= '<div class="' . ( 'background' === $layout ? 'rbb-content' : 'rbb-children' ) . '">' . $children . '</div>';
		}
		if ( 'below' === $heading_at ) {
			$html .= $heading;
		}
		return $html . '</' . $tag . '>';
	}

	/** Layouts that can get a heading from the element's Heading settings. */
	const HEADING_LAYOUTS = [ 'block', 'fill', 'background' ];

	public static function has_heading( array $rbb ) {
		return empty( $rbb['server'] ) && in_array( self::layout( $rbb ), self::HEADING_LAYOUTS, true );
	}

	/**
	 * Heading and text set in the element's Heading group, over the component
	 * or above or below it. Returns [ html, placement ].
	 */
	private static function heading( array $rbb, array $settings, $element ) {
		$title = isset( $settings['rbbHeading'] ) ? trim( (string) $settings['rbbHeading'] ) : '';
		$text  = isset( $settings['rbbHeadingText'] ) ? trim( (string) $settings['rbbHeadingText'] ) : '';
		if ( ( '' === $title && '' === $text ) || ! self::has_heading( $rbb ) ) {
			return [ '', '' ];
		}
		$at = isset( $settings['rbbHeadingPosition'] ) && preg_match( '/^(over-top|over-center|over-bottom|above|below)$/', $settings['rbbHeadingPosition'] ) ? $settings['rbbHeadingPosition'] : 'over-top';
		if ( 'block' !== self::layout( $rbb ) && in_array( $at, [ 'above', 'below' ], true ) ) {
			// The canvas of fill and background layouts covers the whole element.
			$at = 'above' === $at ? 'over-top' : 'over-bottom';
		}
		$tag    = isset( $settings['rbbHeadingTag'] ) && preg_match( '/^(h[1-6]|p|div)$/', $settings['rbbHeadingTag'] ) ? $settings['rbbHeadingTag'] : 'h2';
		$inline = [
			'a'      => [ 'href' => true, 'target' => true, 'rel' => true ],
			'br'     => [],
			'em'     => [],
			'strong' => [],
			'span'   => [ 'class' => true ],
			'mark'   => [],
		];
		$html = '<div class="rbb-heading" data-at="' . esc_attr( $at ) . '">';
		if ( '' !== $title ) {
			$html .= '<' . $tag . ' class="rbb-heading-title">' . wp_kses( Props::dynamic( $title, $element ), $inline ) . '</' . $tag . '>';
		}
		if ( '' !== $text ) {
			$html .= '<p class="rbb-heading-text">' . nl2br( wp_kses( Props::dynamic( $text, $element ), $inline ) ) . '</p>';
		}
		return [ $html . '</div>', $at ];
	}

	/**
	 * Server-rendered content shown until React takes over: real text for
	 * search engines and no layout shift for text animations.
	 */
	private static function fallback( $layout, array $props, $root_tag ) {
		if ( 'text' !== $layout ) {
			return '';
		}
		$text = '';
		foreach ( [ 'text', 'children', 'sentence', 'label', 'marqueeText', 'texts', 'words' ] as $key ) {
			if ( empty( $props[ $key ] ) ) {
				continue;
			}
			$text = is_array( $props[ $key ] ) ? (string) reset( $props[ $key ] ) : (string) $props[ $key ];
			break;
		}
		// Highlight Text marks its words with == ==: not part of the text.
		$text = str_replace( '==', '', $text );
		if ( '' === $text ) {
			return '';
		}
		$tag = ! empty( $props['tag'] ) && preg_match( '/^(h[1-6]|p|span|div)$/', $props['tag'] ) ? $props['tag'] : 'span';
		if ( ! empty( $props['as'] ) && preg_match( '/^(h[1-6]|p|span|div)$/', $props['as'] ) ) {
			$tag = $props['as'];
		}
		// Block tags inside <p>/<span> would break the HTML parser's nesting.
		if ( in_array( $root_tag, [ 'p', 'span' ], true ) ) {
			$tag = 'span';
		}
		return '<' . $tag . ' class="rbb-fallback">' . esc_html( $text ) . '</' . $tag . '>';
	}
}
