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

$target = home_url( '/hanh-trinh/#certifications' );
$journey = get_page_by_path( 'hanh-trinh' );
if ( $journey ) {
	$target = trailingslashit( get_permalink( $journey ) ) . '#certifications';
}

wp_safe_redirect( $target, 301 );
exit;
