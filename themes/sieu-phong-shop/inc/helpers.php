<?php
/**
 * Shared helpers.
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sps_media_id_by_slug( string $filename ): int {
	$slug = sanitize_title( (string) pathinfo( $filename, PATHINFO_FILENAME ) );
	if ( '' === $slug ) {
		return 0;
	}
	static $cache = array();
	if ( isset( $cache[ $slug ] ) ) {
		return $cache[ $slug ];
	}
	$found = get_posts(
		array(
			'post_type'              => 'attachment',
			'post_status'            => 'inherit',
			'name'                   => $slug,
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);
	$cache[ $slug ] = $found ? (int) $found[0] : 0;
	return $cache[ $slug ];
}

function sps_image_url( $attachment_id, string $media_slug = '', string $size = 'full' ): string {
	$id = absint( $attachment_id );
	if ( $id < 1 && '' !== $media_slug ) {
		$id = sps_media_id_by_slug( $media_slug );
	}
	if ( $id < 1 ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $id, $size );
	return $url ? $url : '';
}

function sps_sanitize_link( string $url ): string {
	$url = trim( $url );
	if ( '' === $url || '#' === $url[0] ) {
		return sanitize_text_field( $url );
	}
	return esc_url_raw( $url );
}

function sps_link( string $url ): string {
	$url = trim( $url );
	if ( '' === $url ) {
		return home_url( '/' );
	}
	if ( '#' === $url[0] ) {
		return home_url( '/' ) . $url;
	}
	if ( '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		return home_url( $url );
	}
	return $url;
}

function sps_icon( string $name, string $extra_class = '' ): string {
	$name = strtolower( preg_replace( '/[^a-z0-9-]/', '', $name ) );
	if ( '' === $name ) {
		return '';
	}
	$extra = strtolower( preg_replace( '/[^a-z0-9_ -]/', '', $extra_class ) );
	$class = trim( 'fa-solid fa-' . $name . ' ' . $extra );
	return '<i class="' . esc_attr( $class ) . '" aria-hidden="true"></i>';
}

function sps_shop_url(): string {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$url = wc_get_page_permalink( 'shop' );
		if ( $url ) {
			return $url;
		}
	}
	return home_url( '/cua-hang/' );
}

function sps_cart_url(): string {
	if ( function_exists( 'wc_get_cart_url' ) ) {
		return wc_get_cart_url();
	}
	return home_url( '/gio-hang/' );
}

function sps_cart_count(): int {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

/**
 * Visible product attributes for the technical specifications block.
 *
 * @return array<int,array{label:string,value:string}>
 */
function sps_product_spec_rows( WC_Product $product ): array {
	$rows = array();
	foreach ( $product->get_attributes() as $attribute ) {
		if ( ! $attribute instanceof WC_Product_Attribute || ! $attribute->get_visible() ) {
			continue;
		}
		if ( $attribute->is_taxonomy() ) {
			$values = wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) );
		} else {
			$values = $attribute->get_options();
		}
		if ( ! is_array( $values ) ) {
			continue;
		}
		$values = array_values(
			array_filter(
				array_map(
					static function ( $value ) {
						return trim( wp_strip_all_tags( (string) $value ) );
					},
					$values
				)
			)
		);
		if ( ! $values ) {
			continue;
		}
		$rows[] = array(
			'label' => wc_attribute_label( $attribute->get_name(), $product ),
			'value' => implode( ', ', $values ),
		);
	}
	return $rows;
}

/**
 * Header hotlines, in the same order as the top menu.
 *
 * @return array<int,string>
 */
function sps_header_hotlines(): array {
	$phones = array();
	foreach ( array( 'hotline_1', 'hotline_2' ) as $key ) {
		$phone = trim( sps_get_option( $key ) );
		if ( '' !== $phone ) {
			$phones[] = $phone;
		}
	}
	return $phones;
}

function sps_zalo_href(): string {
	$lines = preg_split( '/\r\n|\r|\n/', sps_get_option( 'zalo_list' ) );
	$phone = '';
	if ( is_array( $lines ) ) {
		foreach ( $lines as $line ) {
			$phone = preg_replace( '/\D+/', '', (string) $line );
			if ( $phone ) {
				break;
			}
		}
	}
	if ( ! $phone ) {
		$phone = preg_replace( '/\D+/', '', sps_get_option( 'hotline_1' ) );
	}
	return $phone ? 'https://zalo.me/' . $phone : '';
}

function sps_term_url( string $slug ): string {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( $term && ! is_wp_error( $term ) ) {
		$link = get_term_link( $term );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return sps_shop_url();
}
