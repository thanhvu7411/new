<?php
/**
 * Homepage, menus, permalinks, reading settings.
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sps_ensure_page( string $title, string $slug, string $template ): int {
	$existing = get_page_by_path( $slug );
	if ( $existing ) {
		if ( $template ) {
			update_post_meta( $existing->ID, '_wp_page_template', $template );
		}
		return (int) $existing->ID;
	}
	$id = wp_insert_post(
		array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		),
		true
	);
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	if ( $template ) {
		update_post_meta( (int) $id, '_wp_page_template', $template );
	}
	return (int) $id;
}

function sps_activate_theme(): void {
	$page_id = sps_ensure_page( 'Trang chủ', 'trang-chu', SPS_HOME_TEMPLATE );
	if ( $page_id > 0 ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_id );
	}
	if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	sps_ensure_menu();
	sps_ensure_quote_form();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'sps_activate_theme' );

function sps_ensure_front_page(): void {
	if ( 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) > 0 ) {
		$page_id = (int) get_option( 'page_on_front' );
		if ( SPS_HOME_TEMPLATE !== get_page_template_slug( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', SPS_HOME_TEMPLATE );
		}
		return;
	}
	$page_id = sps_ensure_page( 'Trang chủ', 'trang-chu', SPS_HOME_TEMPLATE );
	if ( $page_id > 0 ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_id );
	}
}
add_action( 'init', 'sps_ensure_front_page', 20 );

function sps_ensure_menu(): void {
	$menu = wp_get_nav_menu_object( 'Menu shop' );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( 'Menu shop' );
		if ( is_wp_error( $menu_id ) ) {
			return;
		}
		$items = array(
			array( 'Trang Chủ', home_url( '/' ) ),
			array( 'Sản Phẩm', sps_shop_url() ),
			array( 'Thương Hiệu', home_url( '/thuong-hieu/' ) ),
			array( 'Tin Tức', home_url( '/#tin-tuc' ) ),
			array( 'Liên Hệ', home_url( '/#lien-he' ) ),
		);
		foreach ( $items as $item ) {
			wp_update_nav_menu_item(
				(int) $menu_id,
				0,
				array(
					'menu-item-title'  => $item[0],
					'menu-item-url'    => $item[1],
					'menu-item-type'   => 'custom',
					'menu-item-status' => 'publish',
				)
			);
		}
	} else {
		$menu_id = (int) $menu->term_id;
	}
	$locations            = get_theme_mod( 'nav_menu_locations' );
	$locations            = is_array( $locations ) ? $locations : array();
	$locations['primary'] = (int) $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}
