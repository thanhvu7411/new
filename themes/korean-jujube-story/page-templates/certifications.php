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

$target = home_url( '/hanh-trinh/' );
$journey = get_page_by_path( 'hanh-trinh' );
if ( $journey ) {
	$target = get_permalink( $journey );
}
$target = trailingslashit( (string) $target );
// Fragment is not sent by browsers on redirect Location; append via query then client, or keep in URL string after safe host check.
$dest = $target . '#certifications';
if ( function_exists( 'wp_validate_redirect' ) && wp_validate_redirect( $target, false ) ) {
	header( 'Location: ' . $dest, true, 301 );
	exit;
}
wp_safe_redirect( $target, 301 );
exit;
