<?php
/**
 * Show only the content metabox that belongs to the page template.
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Content box ids that Screen Options must not hide for every page.
 *
 * @return array<int,string>
 */
function sps_page_content_box_ids(): array {
	return array( 'sps-homepage', 'sps-reviews', 'sps-about', 'sps-contact' );
}

/**
 * @param int $post_id Page id.
 */
function sps_page_edit_kind( int $post_id ): string {
	$template = (string) get_page_template_slug( $post_id );
	if ( SPS_HOME_TEMPLATE === $template ) {
		return 'home';
	}
	if ( SPS_REVIEWS_TEMPLATE === $template ) {
		return 'reviews';
	}
	if ( SPS_ABOUT_TEMPLATE === $template ) {
		return 'about';
	}
	if ( SPS_CONTACT_TEMPLATE === $template ) {
		return 'contact';
	}
	return '';
}

/**
 * @param string $classes Body classes.
 */
function sps_page_edit_body_class( string $classes ): string {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'page' !== $screen->id ) {
		return $classes;
	}
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$kind    = $post_id > 0 ? sps_page_edit_kind( $post_id ) : '';
	if ( '' !== $kind ) {
		$classes .= ' sps-edit-' . $kind;
	}
	return $classes;
}
add_filter( 'admin_body_class', 'sps_page_edit_body_class' );

/**
 * Screen Options are shared by every page. Keep these boxes available.
 *
 * @param mixed $hidden Hidden box ids.
 * @return mixed
 */
function sps_show_page_content_metaboxes( $hidden ) {
	if ( ! is_array( $hidden ) ) {
		return $hidden;
	}
	return array_values( array_diff( $hidden, sps_page_content_box_ids() ) );
}
add_filter( 'hidden_meta_boxes', 'sps_show_page_content_metaboxes' );

function sps_unhide_page_content_metaboxes(): void {
	$user_id = get_current_user_id();
	if ( $user_id < 1 ) {
		return;
	}
	$hidden = get_user_meta( $user_id, 'metaboxhidden_page', true );
	if ( ! is_array( $hidden ) ) {
		return;
	}
	$clean = array_values( array_diff( $hidden, sps_page_content_box_ids() ) );
	if ( $clean !== array_values( $hidden ) ) {
		update_user_meta( $user_id, 'metaboxhidden_page', $clean );
	}
}
add_action( 'admin_init', 'sps_unhide_page_content_metaboxes' );

/**
 * @param mixed $closed Closed box ids.
 * @return mixed
 */
function sps_open_page_content_metaboxes( $closed ) {
	if ( ! is_array( $closed ) ) {
		return $closed;
	}
	return array_values( array_diff( $closed, sps_page_content_box_ids() ) );
}
add_filter( 'get_user_option_closedpostboxes_page', 'sps_open_page_content_metaboxes' );

/**
 * Templates that edit content in their own metabox do not need the block editor.
 */
function sps_hide_template_editor(): void {
	$screen = get_current_screen();
	if ( ! $screen || 'page' !== $screen->id ) {
		return;
	}
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $post_id < 1 ) {
		return;
	}
	$kind = sps_page_edit_kind( $post_id );
	if ( in_array( $kind, array( 'about', 'contact', 'reviews' ), true ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
}
add_action( 'add_meta_boxes', 'sps_hide_template_editor', 20 );
