<?php
/**
 * Template Name: Chứng nhận
 * Template Post Type: page
 *
 * Legacy certs page — redirects into the Products page certifications section.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve Products marketing page (legacy journey template).
 */
$products = get_page_by_path( 'san-pham' );
if ( ! $products ) {
	$products = get_page_by_path( 'hanh-trinh' );
}
if ( ! $products ) {
	$q = new WP_Query(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_wp_page_template',
			'meta_value'     => 'page-templates/journey.php',
			'no_found_rows'  => true,
		)
	);
	if ( $q->have_posts() ) {
		$products = get_post( (int) $q->posts[0] );
	}
	wp_reset_postdata();
}

$target = $products ? get_permalink( $products ) : home_url( '/san-pham/' );
$target = trailingslashit( (string) $target );
$dest   = $target . '#certifications';

if ( function_exists( 'wp_validate_redirect' ) && wp_validate_redirect( $target, false ) ) {
	header( 'Location: ' . $dest, true, 301 );
	exit;
}
wp_safe_redirect( $target, 301 );
exit;
