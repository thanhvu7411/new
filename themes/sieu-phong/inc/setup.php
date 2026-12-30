<?php
/**
 * First activation: homepage, menus, reading settings.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sp_activate_theme(): void {
	$page_id = sp_ensure_page( 'Trang chủ', 'trang-chu', SP_HOME_TEMPLATE );
	sp_ensure_page( 'Giới thiệu', 'gioi-thieu', SP_ABOUT_TEMPLATE );
	sp_ensure_page( 'Sản phẩm', 'san-pham', 'page-templates/products.php' );
	if ( function_exists( 'sp_ensure_product_service_pages' ) ) {
		sp_ensure_product_service_pages();
	}
	sp_ensure_page( 'Dự án', 'du-an', 'page-templates/projects.php' );
	sp_ensure_page( 'Tin tức', 'tin-tuc', '' );
	sp_ensure_page( 'Liên hệ', 'lien-he', SP_CONTACT_TEMPLATE );
	sp_ensure_page( 'Thương hiệu', 'danh-sach-thuong-hieu', 'page-templates/brands.php' );

	if ( $page_id > 0 ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_id );
		$stored = get_post_meta( $page_id, SP_HOME_META_KEY, true );
		$meta   = is_array( $stored ) ? array_merge( sp_home_defaults(), $stored ) : sp_home_defaults();
		update_post_meta( $page_id, SP_HOME_META_KEY, sp_bind_home_media_ids( $meta ) );
	}

	$news = get_page_by_path( 'tin-tuc' );
	if ( $news ) {
		update_option( 'page_for_posts', (int) $news->ID );
	}

	sp_ensure_menus();
	sp_ensure_quote_form();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'sp_activate_theme' );

/**
 * Create the brands listing page on sites that already activated the theme.
 */
function sp_ensure_brands_listing_page(): void {
	if ( get_option( 'sp_brands_page_ready' ) ) {
		return;
	}
	$page_id = sp_ensure_page( 'Thương hiệu', 'danh-sach-thuong-hieu', 'page-templates/brands.php' );
	if ( $page_id < 1 ) {
		return;
	}
	$locations = get_nav_menu_locations();
	$menu_id   = isset( $locations['primary'] ) ? (int) $locations['primary'] : 0;
	if ( $menu_id > 0 ) {
		$items = wp_get_nav_menu_items( $menu_id );
		if ( is_array( $items ) ) {
			foreach ( $items as $item ) {
				$url = (string) $item->url;
				if ( 'Thương Hiệu' !== $item->title && false === strpos( $url, '#thuong-hieu' ) ) {
					continue;
				}
				if ( 'Thương Hiệu' !== $item->title ) {
					continue;
				}
				wp_update_nav_menu_item(
					$menu_id,
					(int) $item->ID,
					array(
						'menu-item-title'     => $item->title,
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $page_id,
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-parent-id' => (int) $item->menu_item_parent,
						'menu-item-position'  => (int) $item->menu_order,
					)
				);
			}
		}
	}
	update_option( 'sp_brands_page_ready', '1', false );
}
add_action( 'init', 'sp_ensure_brands_listing_page', 30 );

function sp_ensure_page( string $title, string $slug, string $template ): int {
	$existing = get_page_by_path( $slug );
	if ( $existing ) {
		if ( $template ) {
			update_post_meta( $existing->ID, '_wp_page_template', $template );
		}
		return (int) $existing->ID;
	}
	$id = wp_insert_post(
		array(
			'post_title'  => $title,
			'post_name'   => $slug,
			'post_status' => 'publish',
			'post_type'   => 'page',
			'post_content'=> '',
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

function sp_ensure_menus(): void {
	$locations = get_theme_mod( 'nav_menu_locations' );
	if ( ! is_array( $locations ) ) {
		$locations = array();
	}

	$primary_id = sp_ensure_menu(
		'Menu chính',
		array(
			array( 'title' => 'Trang Chủ', 'url' => home_url( '/' ) ),
			array( 'title' => 'Giới Thiệu', 'page' => 'gioi-thieu' ),
			array( 'title' => 'Sản Phẩm', 'page' => 'san-pham' ),
			array( 'title' => 'Thương Hiệu', 'page' => 'danh-sach-thuong-hieu' ),
			array( 'title' => 'Dự Án', 'page' => 'du-an' ),
			array( 'title' => 'Tin Tức', 'page' => 'tin-tuc' ),
			array( 'title' => 'Liên Hệ', 'page' => 'lien-he' ),
		)
	);
	$about_id = sp_ensure_menu(
		'Footer Về chúng tôi',
		array(
			array( 'title' => 'Giới thiệu', 'page' => 'gioi-thieu' ),
			array( 'title' => 'Sản phẩm', 'page' => 'san-pham' ),
			array( 'title' => 'Dự án', 'page' => 'du-an' ),
			array( 'title' => 'Tin tức', 'page' => 'tin-tuc' ),
		)
	);
	$products_id = sp_ensure_menu(
		'Footer Sản phẩm',
		array(
			array( 'title' => 'Máy bơm', 'url' => home_url( '/san-pham/' ) ),
			array( 'title' => 'Máy bơm tăng áp điện tử', 'url' => home_url( '/san-pham/' ) ),
			array( 'title' => 'Máy bơm tăng áp tự động', 'url' => home_url( '/san-pham/' ) ),
		)
	);

	if ( $primary_id ) {
		$locations['primary'] = $primary_id;
	}
	if ( $about_id ) {
		$locations['footer_about'] = $about_id;
	}
	if ( $products_id ) {
		$locations['footer_products'] = $products_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * @param array<int,array<string,string>> $items Items.
 */
function sp_ensure_menu( string $name, array $items ): int {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		return (int) $menu->term_id;
	}
	$menu_id = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return 0;
	}
	foreach ( $items as $item ) {
		$args = array(
			'menu-item-title'  => $item['title'],
			'menu-item-status' => 'publish',
		);
		if ( ! empty( $item['page'] ) ) {
			$page = get_page_by_path( $item['page'] );
			if ( $page ) {
				$args['menu-item-object']    = 'page';
				$args['menu-item-object-id'] = (int) $page->ID;
				$args['menu-item-type']      = 'post_type';
			}
		}
		if ( empty( $args['menu-item-type'] ) ) {
			$args['menu-item-type'] = 'custom';
			$args['menu-item-url']  = isset( $item['url'] ) ? $item['url'] : home_url( '/' );
		}
		wp_update_nav_menu_item( (int) $menu_id, 0, $args );
	}
	return (int) $menu_id;
}
