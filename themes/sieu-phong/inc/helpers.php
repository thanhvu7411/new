<?php
/**
 * Shared helpers.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Find a Media Library attachment by file slug, ignoring extension.
 * WordPress may store the upload as .webp even when the HTML used .jpg or .png.
 */
function sp_media_id_by_slug( string $filename ): int {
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

/**
 * Attachment URL from a saved Media ID, or from a Media slug when the field is still empty.
 */
function sp_image_url( $attachment_id, string $media_slug = '', string $size = 'full' ): string {
	$id = absint( $attachment_id );
	if ( $id < 1 && '' !== $media_slug ) {
		$id = sp_media_id_by_slug( $media_slug );
	}
	if ( $id < 1 ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $id, $size );
	return $url ? $url : '';
}

/**
 * Allow plain anchors and site URLs.
 */
function sp_sanitize_link( string $url ): string {
	$url = trim( $url );
	if ( '' === $url || '#' === $url[0] ) {
		return sanitize_text_field( $url );
	}
	return esc_url_raw( $url );
}

/**
 * Homepage section link. Hash stays on the front page.
 */
function sp_home_link( string $url ): string {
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

/**
 * Font Awesome solid icon. Decorative icons stay hidden from assistive tech.
 */
function sp_icon( string $name, string $extra_class = '' ): string {
	$name = strtolower( preg_replace( '/[^a-z0-9-]/', '', $name ) );
	if ( '' === $name ) {
		return '';
	}
	$extra = strtolower( preg_replace( '/[^a-z0-9_ -]/', '', $extra_class ) );
	$class = trim( 'fa-solid fa-' . $name . ' ' . $extra );
	return '<i class="' . esc_attr( $class ) . '" aria-hidden="true"></i>';
}

/**
 * Print an image tag.
 */
function sp_img( string $url, string $alt, string $class = '' ): void {
	if ( '' === $url ) {
		return;
	}
	printf(
		'<img class="%1$s" src="%2$s" alt="%3$s">',
		esc_attr( $class ),
		esc_url( $url ),
		esc_attr( $alt )
	);
}
