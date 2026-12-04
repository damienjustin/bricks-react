<?php
/**
 * Converts Bricks element settings into React props.
 *
 * Every prop in the manifest has a `kind`; this class turns the raw Bricks
 * control value of that kind into the plain JSON value the component expects.
 * Empty values are left out so the component keeps its own default.
 *
 * @package BricksReactBits
 */

namespace BricksReactBits;

defined( 'ABSPATH' ) || exit;

final class Props {

	/**
	 * @param array       $config   Manifest entry.
	 * @param array       $settings Element settings.
	 * @param object|null $element  Bricks element (dynamic data context).
	 * @return array
	 */
	public static function build( array $config, array $settings, $element = null ) {
		$props = [];

		foreach ( $config['props'] as $name => $map ) {
			$value = self::convert( $name, $map, $settings, $element );
			if ( ( null === $value || '' === $value ) && ! empty( $map['fallback'] ) ) {
				// Required prop left empty: use the bundled or demo asset.
				$value = preg_match( '#^https?://#', $map['fallback'] ) ? $map['fallback'] : RBB_URL . $map['fallback'];
			}
			if ( null === $value || '' === $value || ( is_array( $value ) && ! $value ) ) {
				continue;
			}
			$props[ $name ] = $value;
		}

		if ( ! empty( $config['action'] ) && ! empty( $settings['rbbLink'] ) ) {
			$link = self::link( $settings['rbbLink'], $element );
			if ( $link['url'] ) {
				$props['$action'] = [
					'url'    => $link['url'],
					'newTab' => $link['newTab'],
					'delay'  => isset( $settings['rbbLinkDelay'] ) ? (int) $settings['rbbLinkDelay'] : 0,
				];
			}
		}

		if ( ! empty( $config['data'] ) && isset( $config['slug'] ) ) {
			// WooCommerce elements: product, cart, account data read here.
			$props = Woo::data( $config['slug'], $props, $settings );
		}

		return $props;
	}

	/**
	 * @return mixed|null
	 */
	private static function convert( $name, array $map, array $settings, $element ) {
		$kind = $map['kind'];

		if ( 'struct' === $kind ) {
			return self::struct( $name, $map, $settings, $element );
		}
		if ( 'media' === $kind ) {
			$url = isset( $settings[ $name . '__url' ] ) ? self::text( $settings[ $name . '__url' ], $element ) : '';
			if ( '' !== $url ) {
				return $url;
			}
			return isset( $settings[ $name ] ) ? self::image( $settings[ $name ], $element ) : null;
		}
		if ( ! array_key_exists( $name, $settings ) ) {
			if ( ! empty( $map['demo'] ) ) {
				// Repeater or gallery never filled in: show the demo content, as on reactbits.dev.
				$settings[ $name ] = $map['demo'];
			} else {
				// Unchecked Bricks checkboxes are simply absent.
				return 'bool' === $kind ? false : null;
			}
		}

		$raw = $settings[ $name ];

		switch ( $kind ) {
			case 'text':
			case 'textarea':
				return self::text( $raw, $element );

			case 'html':
				return self::html( $raw, $element );

			case 'number':
				return self::number( $raw );

			case 'bool':
				return ! empty( $raw );

			case 'select':
				if ( ! empty( $map['multiple'] ) ) {
					$list = array_values( array_filter( (array) $raw, 'strlen' ) );
					return $list ? $list : null;
				}
				if ( is_array( $raw ) ) {
					$raw = reset( $raw );
				}
				if ( '' === $raw || null === $raw ) {
					return null;
				}
				return ! empty( $map['numeric'] ) && is_numeric( $raw ) ? self::number( $raw ) : (string) $raw;

			case 'smart':
				return self::smart( self::text( $raw, $element ) );

			case 'color':
				return self::color( $raw );

			case 'colors':
				$out = [];
				foreach ( (array) $raw as $row ) {
					$c = isset( $row['color'] ) ? self::color( $row['color'] ) : null;
					if ( $c ) {
						$out[] = $c;
					}
				}
				return $out;

			case 'strings':
				$out = [];
				foreach ( (array) $raw as $row ) {
					$t = isset( $row['text'] ) ? self::text( $row['text'], $element ) : '';
					if ( '' !== $t ) {
						$out[] = $t;
					}
				}
				return $out;

			case 'image':
				return self::image( $raw, $element );

			case 'images':
				return self::gallery( $raw, $element );

			case 'link':
				$link = self::link( $raw, $element );
				return $link['url'];

			case 'icon':
				return self::icon( $raw );

			case 'menu':
				return self::menu( $raw );

			case 'items':
				return self::items( $raw, $map, $element );
		}

		return null;
	}

	/* ───────────── kinds ───────────── */

	public static function text( $raw, $element = null ) {
		if ( is_array( $raw ) || is_object( $raw ) ) {
			return '';
		}
		$raw = (string) $raw;
		if ( '' === $raw ) {
			return '';
		}
		if ( false !== strpos( $raw, '{' ) ) {
			$raw = self::dynamic( $raw, $element );
		}
		// Plain text props: React escapes on output, keep the characters as typed.
		return html_entity_decode( wp_strip_all_tags( $raw ), ENT_QUOTES, 'UTF-8' );
	}

	public static function html( $raw, $element = null ) {
		if ( ! is_string( $raw ) || '' === $raw ) {
			return '';
		}
		if ( false !== strpos( $raw, '{' ) ) {
			$raw = self::dynamic( $raw, $element );
		}
		return wp_kses_post( $raw );
	}

	public static function number( $raw ) {
		if ( is_array( $raw ) || '' === $raw || null === $raw ) {
			return null;
		}
		$raw = str_replace( ',', '.', trim( (string) $raw ) );
		if ( ! is_numeric( $raw ) ) {
			return null;
		}
		$num = 0 + $raw;
		return is_float( $num ) && floor( $num ) === $num && abs( $num ) < PHP_INT_MAX ? (int) $num : $num;
	}

	/** Free text that may mean a number, a boolean or a list of numbers. */
	public static function smart( $value ) {
		$value = trim( (string) $value );
		if ( '' === $value ) {
			return null;
		}
		$lower = strtolower( $value );
		if ( 'true' === $lower || 'false' === $lower ) {
			return 'true' === $lower;
		}
		if ( is_numeric( str_replace( ',', '.', $value ) ) && substr_count( $value, ',' ) <= 1 && false === strpos( $value, ' ' ) ) {
			return self::number( $value );
		}
		if ( preg_match( '/^-?[\d.]+(\s*[,;]\s*-?[\d.]+)+$/', $value ) ) {
			return array_map( [ __CLASS__, 'number' ], preg_split( '/\s*[,;]\s*/', $value ) );
		}
		return $value;
	}

	/**
	 * Bricks color control value → CSS color string.
	 * Global palette colors arrive as `var(--…)`; the browser resolves them.
	 */
	public static function color( $raw ) {
		if ( is_string( $raw ) ) {
			return '' === trim( $raw ) ? null : trim( $raw );
		}
		if ( ! is_array( $raw ) ) {
			return null;
		}
		foreach ( [ 'raw', 'rgb', 'hsl', 'hex' ] as $key ) {
			if ( ! empty( $raw[ $key ] ) && is_string( $raw[ $key ] ) ) {
				return trim( $raw[ $key ] );
			}
		}
		if ( ! empty( $raw['id'] ) && is_string( $raw['id'] ) ) {
			return 'var(--bricks-color-' . sanitize_key( $raw['id'] ) . ')';
		}
		return null;
	}

	/** Bricks image control value → URL. */
	public static function image( $raw, $element = null ) {
		if ( is_string( $raw ) ) {
			return esc_url_raw( self::dynamic( $raw, $element ) );
		}
		if ( ! is_array( $raw ) ) {
			return null;
		}
		$size = ! empty( $raw['size'] ) ? $raw['size'] : 'full';

		if ( ! empty( $raw['useDynamicData'] ) ) {
			$urls = self::dynamic_images( $raw['useDynamicData'], $element, $size );
			return $urls ? $urls[0] : null;
		}
		if ( ! empty( $raw['id'] ) ) {
			$url = wp_get_attachment_image_url( (int) $raw['id'], $size );
			if ( $url ) {
				return $url;
			}
		}
		return ! empty( $raw['url'] ) ? esc_url_raw( $raw['url'] ) : null;
	}

	/** Bricks image-gallery control value → list of URLs. */
	public static function gallery( $raw, $element = null ) {
		if ( ! is_array( $raw ) ) {
			return [];
		}
		$size = ! empty( $raw['size'] ) ? $raw['size'] : 'large';
		if ( ! empty( $raw['useDynamicData'] ) ) {
			return self::dynamic_images( $raw['useDynamicData'], $element, $size );
		}
		$images = isset( $raw['images'] ) && is_array( $raw['images'] ) ? $raw['images'] : [];
		$out    = [];
		foreach ( $images as $img ) {
			$url = null;
			if ( ! empty( $img['id'] ) ) {
				$url = wp_get_attachment_image_url( (int) $img['id'], $size );
			}
			if ( ! $url && ! empty( $img['url'] ) ) {
				$url = $img['url'];
			}
			if ( ! $url && ! empty( $img['full'] ) ) {
				$url = $img['full'];
			}
			if ( $url ) {
				$out[] = esc_url_raw( $url );
			}
		}
		return $out;
	}

	/**
	 * Bricks link control value → [ url, newTab ].
	 *
	 * @return array{url: string, newTab: bool}
	 */
	public static function link( $raw, $element = null ) {
		$out = [
			'url'    => '',
			'newTab' => false,
		];
		if ( is_string( $raw ) ) {
			$out['url'] = esc_url_raw( self::dynamic( $raw, $element ) );
			return $out;
		}
		if ( ! is_array( $raw ) ) {
			return $out;
		}
		$type = isset( $raw['type'] ) ? $raw['type'] : 'external';
		$url  = '';

		if ( 'internal' === $type && ! empty( $raw['postId'] ) ) {
			$url = get_permalink( (int) $raw['postId'] );
		} elseif ( 'taxonomy' === $type && ! empty( $raw['term'] ) ) {
			$parts = explode( '::', (string) $raw['term'] );
			$term  = count( $parts ) === 2 ? get_term( (int) $parts[1], $parts[0] ) : null;
			$link  = $term && ! is_wp_error( $term ) ? get_term_link( $term ) : '';
			$url   = is_wp_error( $link ) ? '' : $link;
		} elseif ( 'meta' === $type && ! empty( $raw['useDynamicData'] ) ) {
			$url = self::dynamic( $raw['useDynamicData'], $element, 'link' );
		} elseif ( ! empty( $raw['url'] ) ) {
			$url = self::dynamic( $raw['url'], $element, 'link' );
		}

		if ( $url && ! empty( $raw['url'] ) && 'internal' === $type && 0 === strpos( $raw['url'], '#' ) ) {
			$url .= $raw['url'];
		}

		$out['url']    = $url ? esc_url_raw( $url ) : '';
		$out['newTab'] = ! empty( $raw['newTab'] );
		return $out;
	}

	/**
	 * Selected WordPress menu → its items, in the shape of a links repeater:
	 * [ { label, link, newTab, children: [ … ] } ], two levels deep.
	 */
	public static function menu( $raw ) {
		$id = is_array( $raw ) ? reset( $raw ) : $raw;
		if ( ! $id || ! is_numeric( $id ) || ! function_exists( 'wp_get_nav_menu_items' ) ) {
			return null;
		}
		$items = wp_get_nav_menu_items( (int) $id );
		if ( ! $items ) {
			return null;
		}
		$top   = [];
		$index = [];
		foreach ( $items as $item ) {
			$entry = [
				'label'  => wp_strip_all_tags( $item->title ),
				'link'   => esc_url_raw( $item->url ),
				'newTab' => '_blank' === $item->target,
			];
			$parent = (int) $item->menu_item_parent;
			if ( ! $parent ) {
				$top[]                                  = $entry;
				$index[ isset( $item->ID ) ? (int) $item->ID : -1 ] = count( $top ) - 1;
			} elseif ( isset( $index[ $parent ] ) ) {
				$top[ $index[ $parent ] ]['children'][] = $entry;
			}
		}
		return $top ? $top : null;
	}

	/** Bricks icon control value → HTML markup. */
	public static function icon( $raw ) {
		if ( ! is_array( $raw ) || ( empty( $raw['icon'] ) && empty( $raw['svg'] ) ) ) {
			return null;
		}
		if ( class_exists( '\Bricks\Element' ) && method_exists( '\Bricks\Element', 'render_icon' ) ) {
			$html = \Bricks\Element::render_icon( $raw );
			return is_string( $html ) && '' !== $html ? $html : null;
		}
		if ( ! empty( $raw['icon'] ) ) {
			return '<i class="' . esc_attr( $raw['icon'] ) . '" aria-hidden="true"></i>';
		}
		return null;
	}

	/** Bricks repeater rows → list of objects shaped like the component's items. */
	private static function items( $raw, array $map, $element ) {
		if ( ! is_array( $raw ) ) {
			return [];
		}
		$out = [];
		$i   = 0;
		foreach ( $raw as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			++$i;
			$item = [];
			foreach ( $map['fields'] as $key => $field ) {
				if ( ! array_key_exists( $key, $row ) ) {
					continue;
				}
				$value = self::field( $row[ $key ], $field, $element );
				if ( null === $value || '' === $value || ( is_array( $value ) && ! $value ) ) {
					continue;
				}
				self::set_path( $item, isset( $field['path'] ) ? $field['path'] : $key, $value );
			}
			if ( ! $item ) {
				continue;
			}
			if ( ! empty( $map['autoId'] ) ) {
				$item[ $map['autoId'] ] = (string) $i;
			}
			$out[] = $item;
		}
		return $out;
	}

	private static function field( $raw, array $field, $element ) {
		switch ( $field['type'] ) {
			case 'image':
				return self::image( $raw, $element );
			case 'link':
				$link = self::link( $raw, $element );
				return $link['url'];
			case 'color':
				return self::color( $raw );
			case 'number':
				return self::number( $raw );
			case 'checkbox':
				return ! empty( $raw );
			case 'icon':
				return self::icon( $raw );
			case 'editor':
				return self::html( $raw, $element );
			case 'linklist':
				return self::link_list( (string) $raw, isset( $field['as'] ) ? $field['as'] : 'href', $element );
			case 'lines':
				// One entry per line.
				return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) self::text( $raw, $element ) ) ), 'strlen' ) );
			default:
				return self::text( $raw, $element );
		}
	}

	/** "Label | URL" lines → [ { label, href } ]. */
	private static function link_list( $text, $as, $element ) {
		$out = [];
		foreach ( preg_split( '/\r\n|\r|\n/', $text ) as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			$parts = array_map( 'trim', explode( '|', $line, 2 ) );
			$label = self::text( $parts[0], $element );
			$value = isset( $parts[1] ) ? self::text( $parts[1], $element ) : '';
			if ( 'href' === $as && '' !== $value ) {
				$value = esc_url_raw( $value );
			}
			$entry = [ 'label' => $label ];
			if ( '' !== $value ) {
				$entry[ $as ] = $value;
			} elseif ( 'value' === $as ) {
				$entry['value'] = sanitize_title( $label );
			}
			$out[] = $entry;
		}
		return $out;
	}

	private static function struct( $name, array $map, array $settings, $element ) {
		$out   = [];
		$found = false;
		foreach ( $map['fields'] as $key => $type ) {
			$setting = $name . '__' . $key;
			if ( ! array_key_exists( $setting, $settings ) || '' === $settings[ $setting ] ) {
				$out[ $key ] = null;
				continue;
			}
			$found = true;
			$raw   = $settings[ $setting ];
			if ( 'link' === $type ) {
				$link        = self::link( $raw, $element );
				$out[ $key ] = $link['url'];
			} elseif ( 'number' === $type ) {
				$out[ $key ] = self::number( $raw );
			} else {
				$out[ $key ] = self::text( $raw, $element );
			}
		}
		if ( ! $found ) {
			return null;
		}
		if ( ! empty( $map['array'] ) ) {
			return array_map(
				static function ( $v ) {
					return null === $v ? 0 : $v;
				},
				array_values( $out )
			);
		}
		return array_filter(
			$out,
			static function ( $v ) {
				return null !== $v && '' !== $v;
			}
		);
	}

	/* ───────────── helpers ───────────── */

	private static function set_path( array &$target, $path, $value ) {
		$keys = explode( '.', $path );
		$ref  = &$target;
		foreach ( $keys as $i => $key ) {
			if ( count( $keys ) - 1 === $i ) {
				$ref[ $key ] = $value;
				return;
			}
			if ( ! isset( $ref[ $key ] ) || ! is_array( $ref[ $key ] ) ) {
				$ref[ $key ] = [];
			}
			$ref = &$ref[ $key ];
		}
	}

	/** Renders Bricks dynamic data tags ({post_title}, {acf_…}) in a string. */
	private static function dynamic( $value, $element = null, $context = 'text' ) {
		if ( ! is_string( $value ) || false === strpos( $value, '{' ) ) {
			return $value;
		}
		if ( $element && method_exists( $element, 'render_dynamic_data' ) ) {
			return (string) $element->render_dynamic_data( $value );
		}
		if ( function_exists( 'bricks_render_dynamic_data' ) ) {
			$post_id = $element && isset( $element->post_id ) ? $element->post_id : get_the_ID();
			return (string) bricks_render_dynamic_data( $value, $post_id, $context );
		}
		return $value;
	}

	/** Resolves an image dynamic data tag to URLs. */
	private static function dynamic_images( $tag, $element, $size ) {
		$items = [];
		if ( $element && method_exists( $element, 'render_dynamic_data_tag' ) ) {
			$items = $element->render_dynamic_data_tag( $tag, 'image', [ 'size' => $size ] );
		} elseif ( function_exists( 'bricks_render_dynamic_data' ) ) {
			$items = [ bricks_render_dynamic_data( $tag, get_the_ID(), 'image' ) ];
		}
		$out = [];
		foreach ( (array) $items as $item ) {
			if ( is_numeric( $item ) ) {
				$url = wp_get_attachment_image_url( (int) $item, $size );
			} elseif ( is_array( $item ) && ! empty( $item['id'] ) ) {
				$url = wp_get_attachment_image_url( (int) $item['id'], $size );
			} else {
				$url = is_string( $item ) ? $item : '';
			}
			if ( $url ) {
				$out[] = esc_url_raw( $url );
			}
		}
		return $out;
	}
}
