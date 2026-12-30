<?php
/**
 * Product page sections for the four homepage services.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SP_PRODUCTS_META_KEY              = '_sp_products';
const SP_PRODUCTS_TEMPLATE              = 'page-templates/products.php';
const SP_PRODUCT_SERVICE_TEMPLATE       = 'page-templates/product-service.php';
const SP_PRODUCT_SERVICE_META_KEY       = '_sp_product_service';
const SP_PRODUCT_SERVICE_FIELDS_KEY     = '_sp_product_service_fields';
const SP_PRODUCT_SERVICE_FIELDS_MIGRATED = 'sp_product_service_fields_migrated';

/**
 * @return array<int,string>
 */
function sp_product_section_anchors(): array {
	return array(
		1 => 'gia-dinh',
		2 => 'biet-thu',
		3 => 'nong-nghiep',
		4 => 'cong-nghiep',
	);
}

/**
 * Default page titles when a service title has not been saved yet.
 *
 * @return array<int,string>
 */
function sp_product_service_default_titles(): array {
	return array(
		1 => 'Máy bơm nước gia đình & nhà phố',
		2 => 'Máy bơm nước biệt thự & khách sạn',
		3 => 'Máy bơm nước nông nghiệp',
		4 => 'Máy bơm nước công nghiệp & PCCC',
	);
}

function sp_product_plain_title( string $title ): string {
	$title = wp_strip_all_tags( str_replace( array( "\r\n", "\n", "\r" ), ' ', $title ) );
	$title = preg_replace( '/\s+/', ' ', $title );
	return trim( (string) $title );
}

/**
 * @return array<string,mixed>
 */
function sp_products_defaults(): array {
	$sections = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$sections[ $i ] = array(
			'image'     => '0',
			'title'     => '',
			'text'      => '',
			'brand_ids' => array(),
			'images'    => array( '0', '0', '0', '0' ),
		);
	}

	return array(
		'hero_image'   => '0',
		'hero_eyebrow' => 'Sản phẩm',
		'hero_title'   => 'Giải pháp cho từng dịch vụ',
		'hero_text'    => 'Bốn nhóm máy bơm theo nhu cầu sử dụng, kèm thương hiệu và hình ảnh sản phẩm tương ứng.',
		'sections'     => $sections,
	);
}

/**
 * Default brand slugs and product image slugs for each service.
 *
 * @return array<int,array{brands:array<int,string>,images:array<int,string>}>
 */
function sp_products_section_fallbacks(): array {
	return array(
		1 => array(
			'brands' => array( 'panasonic', 'hitachi', 'walrus', 'maro', 'wilo' ),
			'images' => array( 'gioi-thieu-panasonic', 'gioi-thieu-hitachi', 'gioi-thieu-walrus', 'gioi-thieu-maro' ),
		),
		2 => array(
			'brands' => array( 'wilo', 'emaux', 'dab', 'walrus', 'pentax' ),
			'images' => array( 'gioi-thieu-wilo', 'gioi-thieu-emaux', 'gioi-thieu-dab', 'gioi-thieu-walrus' ),
		),
		3 => array(
			'brands' => array( 'mastra', 'wilo', 'ntp', 'walrus', 'app' ),
			'images' => array( 'gioi-thieu-mastra', 'gioi-thieu-anh-032-image-13', 'gioi-thieu-anh-021-bo-m-nu-o-c-tu-o-i-tie-u-giu-a-vu-o-n-ca-y-1', 'gioi-thieu-ntp' ),
		),
		4 => array(
			'brands' => array( 'wilo', 'ebara', 'ntp', 'pentax', 'app', 'dab' ),
			'images' => array( 'gioi-thieu-ebara', 'gioi-thieu-ntp', 'gioi-thieu-pentax', 'gioi-thieu-app' ),
		),
	);
}

function sp_products_page_id(): int {
	$page = get_page_by_path( 'san-pham' );
	return $page ? (int) $page->ID : 0;
}

function sp_is_products_template( int $post_id ): bool {
	return SP_PRODUCTS_TEMPLATE === get_page_template_slug( $post_id );
}

function sp_is_product_service_template( int $post_id ): bool {
	return SP_PRODUCT_SERVICE_TEMPLATE === get_page_template_slug( $post_id );
}

/**
 * Service number for a detail page, or 0 when the page is not one of the four services.
 */
function sp_product_service_index_from_page( int $post_id ): int {
	$stored = absint( get_post_meta( $post_id, SP_PRODUCT_SERVICE_META_KEY, true ) );
	if ( $stored >= 1 && $stored <= 4 ) {
		return $stored;
	}
	$slug  = (string) get_post_field( 'post_name', $post_id );
	$flip  = array_flip( sp_product_section_anchors() );
	return isset( $flip[ $slug ] ) ? (int) $flip[ $slug ] : 0;
}

function sp_find_product_service_page( int $index ): int {
	$anchors = sp_product_section_anchors();
	if ( ! isset( $anchors[ $index ] ) ) {
		return 0;
	}
	$slug = $anchors[ $index ];

	$by_meta = get_posts(
		array(
			'post_type'              => 'page',
			'post_status'            => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'meta_key'               => SP_PRODUCT_SERVICE_META_KEY,
			'meta_value'             => (string) $index,
		)
	);
	if ( $by_meta ) {
		return (int) $by_meta[0];
	}

	$parent = sp_products_page_id();
	if ( $parent > 0 ) {
		$child = get_page_by_path( 'san-pham/' . $slug );
		if ( $child ) {
			return (int) $child->ID;
		}
	}
	$page = get_page_by_path( $slug );
	return $page ? (int) $page->ID : 0;
}

function sp_product_service_page_id( int $index ): int {
	static $cache = array();
	if ( isset( $cache[ $index ] ) ) {
		return $cache[ $index ];
	}
	$cache[ $index ] = sp_find_product_service_page( $index );
	return $cache[ $index ];
}

function sp_product_service_url( int $index ): string {
	$page_id = sp_product_service_page_id( $index );
	if ( $page_id > 0 ) {
		$link = get_permalink( $page_id );
		if ( $link ) {
			return $link;
		}
	}
	$anchors = sp_product_section_anchors();
	if ( isset( $anchors[ $index ] ) ) {
		return home_url( '/' . $anchors[ $index ] . '/' );
	}
	return sp_page_url( 'san-pham' );
}

function sp_product_service_url_by_anchor( string $anchor ): string {
	$flip = array_flip( sp_product_section_anchors() );
	if ( ! isset( $flip[ $anchor ] ) ) {
		return '';
	}
	return sp_product_service_url( (int) $flip[ $anchor ] );
}

/**
 * @return array<string,mixed>
 */
function sp_get_products_meta( int $post_id = 0 ): array {
	if ( $post_id < 1 ) {
		$post_id = sp_products_page_id();
	}
	$defaults = sp_products_defaults();
	$stored   = $post_id > 0 ? get_post_meta( $post_id, SP_PRODUCTS_META_KEY, true ) : array();
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	$meta = $defaults;
	foreach ( array( 'hero_image', 'hero_eyebrow', 'hero_title', 'hero_text' ) as $key ) {
		if ( isset( $stored[ $key ] ) && is_string( $stored[ $key ] ) && '' !== $stored[ $key ] ) {
			$meta[ $key ] = $stored[ $key ];
		}
	}
	if ( absint( $meta['hero_image'] ) < 1 ) {
		$meta['hero_image'] = (string) sp_media_id_by_slug( 'gioi-thieu-anh-022-thie-t-bi-bo-m-chu-a-cha-y-giu-a-o-thi-1' );
	}

	$fallbacks = sp_products_section_fallbacks();
	$stored_sections = isset( $stored['sections'] ) && is_array( $stored['sections'] ) ? $stored['sections'] : array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$row = isset( $stored_sections[ $i ] ) && is_array( $stored_sections[ $i ] ) ? $stored_sections[ $i ] : array();
		$meta['sections'][ $i ]['title'] = ( isset( $row['title'] ) && '' !== trim( (string) $row['title'] ) ) ? (string) $row['title'] : (string) sp_home( "sol_{$i}_title" );
		$meta['sections'][ $i ]['text']  = ( isset( $row['text'] ) && '' !== trim( (string) $row['text'] ) ) ? (string) $row['text'] : (string) sp_home( "sol_{$i}_text" );
		$image_id = isset( $row['image'] ) ? absint( $row['image'] ) : 0;
		if ( $image_id < 1 ) {
			$image_id = absint( sp_home( "sol_{$i}_image", 0 ) );
		}
		$meta['sections'][ $i ]['image'] = (string) $image_id;

		$brand_ids = array();
		if ( ! empty( $row['brand_ids'] ) && is_array( $row['brand_ids'] ) ) {
			foreach ( $row['brand_ids'] as $brand_id ) {
				$brand_id = absint( $brand_id );
				if ( $brand_id > 0 && 'brand' === get_post_type( $brand_id ) && 'publish' === get_post_status( $brand_id ) ) {
					$brand_ids[] = $brand_id;
				}
			}
		}
		if ( ! $brand_ids ) {
			foreach ( $fallbacks[ $i ]['brands'] as $slug ) {
				$brand_id = sp_brand_id_by_slug( $slug );
				if ( $brand_id > 0 ) {
					$brand_ids[] = $brand_id;
				}
			}
		}
		$meta['sections'][ $i ]['brand_ids'] = array_values( array_unique( $brand_ids ) );

		$images = array();
		$stored_images = isset( $row['images'] ) && is_array( $row['images'] ) ? $row['images'] : array();
		for ( $n = 0; $n < 4; $n++ ) {
			$image_id = isset( $stored_images[ $n ] ) ? absint( $stored_images[ $n ] ) : 0;
			if ( $image_id < 1 && isset( $fallbacks[ $i ]['images'][ $n ] ) ) {
				$image_id = sp_media_id_by_slug( $fallbacks[ $i ]['images'][ $n ] );
			}
			$images[] = (string) $image_id;
		}
		$meta['sections'][ $i ]['images'] = $images;
	}

	return $meta;
}

/**
 * Empty service-page fields before saved values or fallbacks are applied.
 *
 * @return array<string,mixed>
 */
function sp_product_service_field_defaults(): array {
	return array(
		'image'     => '0',
		'title'     => '',
		'text'      => '',
		'brand_ids' => array(),
		'images'    => array( '0', '0', '0', '0' ),
	);
}

/**
 * Service detail fields stored on that service page.
 *
 * Does not read the products page metabox.
 *
 * @return array<string,mixed>
 */
function sp_get_product_service_meta( int $post_id ): array {
	$index     = sp_product_service_index_from_page( $post_id );
	$defaults  = sp_product_service_field_defaults();
	$stored    = $post_id > 0 ? get_post_meta( $post_id, SP_PRODUCT_SERVICE_FIELDS_KEY, true ) : array();
	$fallbacks = sp_products_section_fallbacks();
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	$meta          = $defaults;
	$meta['title'] = ( isset( $stored['title'] ) && '' !== trim( (string) $stored['title'] ) ) ? (string) $stored['title'] : '';
	if ( '' === $meta['title'] && $index >= 1 ) {
		$meta['title'] = (string) sp_home( "sol_{$index}_title" );
	}
	if ( '' === trim( $meta['title'] ) && $post_id > 0 ) {
		$meta['title'] = (string) get_the_title( $post_id );
	}

	$meta['text'] = ( isset( $stored['text'] ) && '' !== trim( (string) $stored['text'] ) ) ? (string) $stored['text'] : '';
	if ( '' === $meta['text'] && $index >= 1 ) {
		$meta['text'] = (string) sp_home( "sol_{$index}_text" );
	}

	$image_id = isset( $stored['image'] ) ? absint( $stored['image'] ) : 0;
	if ( $image_id < 1 && $index >= 1 ) {
		$image_id = absint( sp_home( "sol_{$index}_image", 0 ) );
	}
	$meta['image'] = (string) $image_id;

	$brand_ids = array();
	if ( ! empty( $stored['brand_ids'] ) && is_array( $stored['brand_ids'] ) ) {
		foreach ( $stored['brand_ids'] as $brand_id ) {
			$brand_id = absint( $brand_id );
			if ( $brand_id > 0 && 'brand' === get_post_type( $brand_id ) && 'publish' === get_post_status( $brand_id ) ) {
				$brand_ids[] = $brand_id;
			}
		}
	}
	if ( ! $brand_ids && $index >= 1 && isset( $fallbacks[ $index ] ) ) {
		foreach ( $fallbacks[ $index ]['brands'] as $slug ) {
			$brand_id = sp_brand_id_by_slug( $slug );
			if ( $brand_id > 0 ) {
				$brand_ids[] = $brand_id;
			}
		}
	}
	$meta['brand_ids'] = array_values( array_unique( $brand_ids ) );

	$images        = array();
	$stored_images = isset( $stored['images'] ) && is_array( $stored['images'] ) ? $stored['images'] : array();
	for ( $n = 0; $n < 4; $n++ ) {
		$shot_id = isset( $stored_images[ $n ] ) ? absint( $stored_images[ $n ] ) : 0;
		if ( $shot_id < 1 && $index >= 1 && isset( $fallbacks[ $index ]['images'][ $n ] ) ) {
			$shot_id = sp_media_id_by_slug( $fallbacks[ $index ]['images'][ $n ] );
		}
		$images[] = (string) $shot_id;
	}
	$meta['images'] = $images;

	return $meta;
}

/**
 * Listing card image and title for one service.
 *
 * Prefers that service page's own fields, then the products page card, then the homepage.
 *
 * @return array{image:string,title:string}
 */
function sp_product_service_listing_card( int $index ): array {
	$page_id = sp_product_service_page_id( $index );
	if ( $page_id > 0 ) {
		$stored = get_post_meta( $page_id, SP_PRODUCT_SERVICE_FIELDS_KEY, true );
		if ( is_array( $stored ) && ( absint( $stored['image'] ?? 0 ) > 0 || '' !== trim( (string) ( $stored['title'] ?? '' ) ) ) ) {
			$meta = sp_get_product_service_meta( $page_id );
			return array(
				'image' => (string) $meta['image'],
				'title' => (string) $meta['title'],
			);
		}
	}

	$products = sp_get_products_meta();
	$section  = isset( $products['sections'][ $index ] ) ? $products['sections'][ $index ] : array();
	return array(
		'image' => (string) ( $section['image'] ?? '0' ),
		'title' => (string) ( $section['title'] ?? '' ),
	);
}

/**
 * Normalize one service field row for storage.
 *
 * @param array<string,mixed> $row Raw row.
 * @return array<string,mixed>
 */
function sp_sanitize_product_service_fields( array $row ): array {
	$out              = sp_product_service_field_defaults();
	$out['image']     = (string) absint( $row['image'] ?? 0 );
	$out['title']     = sanitize_textarea_field( (string) ( $row['title'] ?? '' ) );
	$out['text']      = sanitize_textarea_field( (string) ( $row['text'] ?? '' ) );
	$brand_ids        = array();
	if ( ! empty( $row['brand_ids'] ) && is_array( $row['brand_ids'] ) ) {
		foreach ( $row['brand_ids'] as $brand_id ) {
			$brand_id = absint( $brand_id );
			if ( $brand_id > 0 ) {
				$brand_ids[] = $brand_id;
			}
		}
	}
	$out['brand_ids'] = array_values( array_unique( $brand_ids ) );
	$images           = array();
	$raw_images       = isset( $row['images'] ) && is_array( $row['images'] ) ? $row['images'] : array();
	for ( $n = 0; $n < 4; $n++ ) {
		$images[] = (string) absint( $raw_images[ $n ] ?? 0 );
	}
	$out['images'] = $images;
	return $out;
}

/**
 * Copy the current products-page service values onto each service page once.
 */
function sp_migrate_product_service_fields(): void {
	if ( get_option( SP_PRODUCT_SERVICE_FIELDS_MIGRATED ) ) {
		return;
	}

	$products = sp_get_products_meta();
	$ready    = true;
	foreach ( sp_product_section_anchors() as $index => $slug ) {
		$page_id = sp_find_product_service_page( (int) $index );
		if ( $page_id < 1 ) {
			$ready = false;
			continue;
		}

		$existing = get_post_meta( $page_id, SP_PRODUCT_SERVICE_FIELDS_KEY, true );
		if ( ! is_array( $existing ) || ! $existing ) {
			$section = isset( $products['sections'][ $index ] ) && is_array( $products['sections'][ $index ] ) ? $products['sections'][ $index ] : array();
			update_post_meta( $page_id, SP_PRODUCT_SERVICE_FIELDS_KEY, sp_sanitize_product_service_fields( $section ) );
		}

		$page  = get_post( $page_id );
		$text  = '';
		$saved = get_post_meta( $page_id, SP_PRODUCT_SERVICE_FIELDS_KEY, true );
		if ( is_array( $saved ) && isset( $saved['text'] ) ) {
			$text = trim( (string) $saved['text'] );
		}
		if ( $page && '' === trim( (string) $page->post_content ) && '' !== $text ) {
			wp_update_post(
				array(
					'ID'           => $page_id,
					'post_content' => wp_kses_post( wpautop( $text ) ),
				)
			);
		}
	}

	if ( $ready ) {
		update_option( SP_PRODUCT_SERVICE_FIELDS_MIGRATED, '1', false );
	}
}

function sp_products_image_url( $image_id ): string {
	$image_id = absint( $image_id );
	if ( $image_id < 1 ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $image_id, 'large' );
	return $url ? $url : '';
}

function sp_assign_products_template(): void {
	$page = get_page_by_path( 'san-pham' );
	if ( ! $page ) {
		return;
	}
	$current = (string) get_page_template_slug( $page->ID );
	if ( '' === $current || 'default' === $current ) {
		update_post_meta( $page->ID, '_wp_page_template', SP_PRODUCTS_TEMPLATE );
	}
}
add_action( 'init', 'sp_assign_products_template', 31 );

/**
 * Create or reuse one published page per service and keep the detail template assigned.
 */
function sp_ensure_product_service_pages(): void {
	$anchors  = sp_product_section_anchors();
	$defaults = sp_product_service_default_titles();
	$meta     = sp_get_products_meta();
	$parent   = sp_products_page_id();
	$created  = false;

	foreach ( $anchors as $index => $slug ) {
		$page_id = sp_find_product_service_page( (int) $index );
		$title   = sp_product_plain_title( (string) $meta['sections'][ $index ]['title'] );
		if ( '' === $title ) {
			$title = $defaults[ $index ];
		}

		if ( $page_id < 1 ) {
			$inserted = wp_insert_post(
				array(
					'post_title'  => $title,
					'post_name'   => $slug,
					'post_status' => 'publish',
					'post_type'   => 'page',
					'post_parent' => $parent,
					'post_content'=> '',
				),
				true
			);
			if ( is_wp_error( $inserted ) || ! $inserted ) {
				continue;
			}
			$page_id = (int) $inserted;
			$created = true;
		} else {
			$page = get_post( $page_id );
			if ( $page && 'publish' !== $page->post_status ) {
				wp_update_post(
					array(
						'ID'          => $page_id,
						'post_status' => 'publish',
					)
				);
			}
		}

		update_post_meta( $page_id, '_wp_page_template', SP_PRODUCT_SERVICE_TEMPLATE );
		update_post_meta( $page_id, SP_PRODUCT_SERVICE_META_KEY, (string) $index );
	}

	if ( $created ) {
		flush_rewrite_rules( false );
	}

	sp_migrate_product_service_fields();
}
add_action( 'init', 'sp_ensure_product_service_pages', 32 );

/**
 * Point the footer product menu at the service pages instead of the old anchors.
 */
function sp_sync_footer_product_service_links(): void {
	$locations = get_nav_menu_locations();
	$menu_id   = isset( $locations['footer_products'] ) ? (int) $locations['footer_products'] : 0;
	if ( $menu_id < 1 ) {
		return;
	}
	$items = wp_get_nav_menu_items( $menu_id );
	if ( ! is_array( $items ) ) {
		return;
	}

	$anchors = sp_product_section_anchors();
	foreach ( $items as $item ) {
		$url   = (string) $item->url;
		$index = 0;
		foreach ( $anchors as $i => $anchor ) {
			if ( false !== strpos( $url, '#' . $anchor ) || preg_match( '#/' . preg_quote( $anchor, '#' ) . '/?$#', $url ) ) {
				$index = (int) $i;
				break;
			}
		}
		if ( $index < 1 ) {
			continue;
		}
		$page_id = sp_product_service_page_id( $index );
		if ( $page_id < 1 ) {
			continue;
		}
		if ( 'post_type' === $item->type && 'page' === $item->object && (int) $item->object_id === $page_id ) {
			continue;
		}
		wp_update_nav_menu_item(
			$menu_id,
			(int) $item->ID,
			array(
				'menu-item-title'     => $item->post_title ? $item->post_title : wp_specialchars_decode( (string) $item->title ),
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
add_action( 'init', 'sp_sync_footer_product_service_links', 33 );

/**
 * Send old products-page anchors to the matching service page.
 *
 * @param array<string,string> $urls Service URLs keyed by anchor.
 */
function sp_product_anchor_redirect_map(): array {
	$map = array();
	foreach ( sp_product_section_anchors() as $index => $anchor ) {
		$map[ $anchor ] = sp_product_service_url( (int) $index );
	}
	return $map;
}

function sp_admin_editing_page_id(): int {
	if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return absint( $_GET['post'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	if ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return absint( $_POST['post_ID'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	}
	return 0;
}

function sp_admin_is_new_page(): bool {
	return sp_admin_editing_page_id() < 1;
}

function sp_register_products_metabox(): void {
	$post_id = sp_admin_editing_page_id();
	if ( $post_id > 0 && ! sp_is_products_template( $post_id ) ) {
		return;
	}
	if ( $post_id < 1 && ! sp_admin_is_new_page() ) {
		return;
	}
	add_meta_box(
		'sp-products',
		__( 'Nội dung trang sản phẩm', 'sieu-phong' ),
		'sp_render_products_metabox',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sp_register_products_metabox' );

function sp_render_products_metabox( WP_Post $post ): void {
	$meta   = sp_get_products_meta( (int) $post->ID );
	$brands = function_exists( 'sp_published_brands' ) ? sp_published_brands() : array();
	wp_nonce_field( 'sp_save_products', 'sp_products_nonce' );
	echo '<div class="sp-home-meta">';
	echo '<p>Các field này hiện khi trang dùng template <strong>Sản phẩm Siêu Phong</strong>. Trang Sản phẩm hiện 4 ảnh dịch vụ; mỗi ảnh mở trang chi tiết của dịch vụ đó. Ảnh và tiêu đề trên danh sách lấy từ field của từng trang dịch vụ khi đã lưu. Nội dung chi tiết từng dịch vụ chỉnh trên trang dịch vụ đó. Ảnh lấy từ Thư viện Media. Tiêu đề và mô tả để trống sẽ lấy từ mục Giải pháp trên trang chủ.</p>';

	sp_home_admin_section(
		'Đầu trang',
		function () use ( $meta ) {
			sp_products_admin_image( 'hero_image', 'Ảnh nền', (string) $meta['hero_image'] );
			sp_products_admin_text( 'hero_eyebrow', 'Nhãn nhỏ', (string) $meta['hero_eyebrow'] );
			sp_products_admin_text( 'hero_title', 'Tiêu đề', (string) $meta['hero_title'] );
			sp_products_admin_area( 'hero_text', 'Mô tả', (string) $meta['hero_text'] );
		}
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$section = $meta['sections'][ $i ];
		sp_home_admin_section(
			'Dịch vụ ' . $i,
			function () use ( $i, $section, $brands ) {
				sp_products_admin_image( "sections[{$i}][image]", 'Hình ảnh', (string) $section['image'] );
				sp_products_admin_area( "sections[{$i}][title]", 'Tiêu đề', (string) $section['title'] );
				sp_products_admin_area( "sections[{$i}][text]", 'Mô tả', (string) $section['text'] );
				echo '<div class="sp-field"><span class="sp-label">Thương hiệu</span><div class="sp-brand-picks">';
				foreach ( $brands as $brand ) {
					printf(
						'<label><input type="checkbox" name="sp_products[sections][%1$d][brand_ids][]" value="%2$d" %3$s> %4$s</label>',
						$i,
						(int) $brand->ID,
						checked( in_array( (int) $brand->ID, $section['brand_ids'], true ), true, false ),
						esc_html( get_the_title( $brand ) )
					);
				}
				if ( ! $brands ) {
					echo '<p>Chưa có thương hiệu.</p>';
				}
				echo '</div></div>';
				for ( $n = 0; $n < 4; $n++ ) {
					sp_products_admin_image( "sections[{$i}][images][{$n}]", 'Ảnh sản phẩm ' . ( $n + 1 ), (string) $section['images'][ $n ] );
				}
			}
		);
	}

	echo '</div>';
}

function sp_products_field_name( string $key ): string {
	$parts = preg_split( '/\[|\]/', $key, -1, PREG_SPLIT_NO_EMPTY );
	$name  = 'sp_products';
	if ( ! is_array( $parts ) ) {
		return $name;
	}
	foreach ( $parts as $part ) {
		$name .= '[' . $part . ']';
	}
	return $name;
}

function sp_products_admin_text( string $key, string $label, string $value ): void {
	printf(
		'<label class="sp-field"><span class="sp-label">%1$s</span><input type="text" class="large-text" name="%2$s" value="%3$s"></label>',
		esc_html( $label ),
		esc_attr( sp_products_field_name( $key ) ),
		esc_attr( $value )
	);
}

function sp_products_admin_area( string $key, string $label, string $value ): void {
	printf(
		'<label class="sp-field"><span class="sp-label">%1$s</span><textarea class="large-text" rows="3" name="%2$s">%3$s</textarea></label>',
		esc_html( $label ),
		esc_attr( sp_products_field_name( $key ) ),
		esc_textarea( $value )
	);
}

function sp_products_admin_image( string $key, string $label, string $image_id ): void {
	$url = sp_products_image_url( $image_id );
	?>
	<div class="sp-field" data-sp-image-field>
		<span class="sp-label"><?php echo esc_html( $label ); ?></span>
		<input type="hidden" name="<?php echo esc_attr( sp_products_field_name( $key ) ); ?>" value="<?php echo esc_attr( (string) absint( $image_id ) ); ?>" data-sp-image-id>
		<div class="sp-image-preview" data-sp-image-preview>
			<?php if ( $url ) : ?>
				<img src="<?php echo esc_url( $url ); ?>" alt="">
			<?php endif; ?>
		</div>
		<button type="button" class="button" data-sp-image-pick><?php echo esc_html__( 'Chọn ảnh', 'sieu-phong' ); ?></button>
		<button type="button" class="button-link" data-sp-image-clear><?php echo esc_html__( 'Ảnh mặc định', 'sieu-phong' ); ?></button>
	</div>
	<?php
}

function sp_save_products_meta( int $post_id ): void {
	if ( ! isset( $_POST['sp_products_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sp_products_nonce'] ) ), 'sp_save_products' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	if ( ! sp_is_products_template( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['sp_products'] ) || ! is_array( $_POST['sp_products'] ) ) {
		return;
	}

	$raw  = wp_unslash( $_POST['sp_products'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$out  = sp_products_defaults();
	$out['hero_image']   = (string) absint( $raw['hero_image'] ?? 0 );
	$out['hero_eyebrow'] = sanitize_text_field( (string) ( $raw['hero_eyebrow'] ?? '' ) );
	$out['hero_title']   = sanitize_text_field( (string) ( $raw['hero_title'] ?? '' ) );
	$out['hero_text']    = sanitize_textarea_field( (string) ( $raw['hero_text'] ?? '' ) );

	$sections = isset( $raw['sections'] ) && is_array( $raw['sections'] ) ? $raw['sections'] : array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$row = isset( $sections[ $i ] ) && is_array( $sections[ $i ] ) ? $sections[ $i ] : array();
		$out['sections'][ $i ]['image'] = (string) absint( $row['image'] ?? 0 );
		$out['sections'][ $i ]['title'] = sanitize_textarea_field( (string) ( $row['title'] ?? '' ) );
		$out['sections'][ $i ]['text']  = sanitize_textarea_field( (string) ( $row['text'] ?? '' ) );
		$brand_ids = array();
		if ( ! empty( $row['brand_ids'] ) && is_array( $row['brand_ids'] ) ) {
			foreach ( $row['brand_ids'] as $brand_id ) {
				$brand_id = absint( $brand_id );
				if ( $brand_id > 0 ) {
					$brand_ids[] = $brand_id;
				}
			}
		}
		$out['sections'][ $i ]['brand_ids'] = array_values( array_unique( $brand_ids ) );
		$images = array();
		$raw_images = isset( $row['images'] ) && is_array( $row['images'] ) ? $row['images'] : array();
		for ( $n = 0; $n < 4; $n++ ) {
			$images[] = (string) absint( $raw_images[ $n ] ?? 0 );
		}
		$out['sections'][ $i ]['images'] = $images;
	}

	update_post_meta( $post_id, SP_PRODUCTS_META_KEY, $out );
}
add_action( 'save_post_page', 'sp_save_products_meta' );

function sp_hide_products_editor(): void {
	$screen = get_current_screen();
	if ( ! $screen || 'page' !== $screen->id ) {
		return;
	}
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $post_id && sp_is_products_template( $post_id ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
}
add_action( 'add_meta_boxes', 'sp_hide_products_editor', 20 );

function sp_register_product_service_metabox(): void {
	$post_id = sp_admin_editing_page_id();
	if ( $post_id > 0 && ! sp_is_product_service_template( $post_id ) ) {
		return;
	}
	if ( $post_id < 1 && ! sp_admin_is_new_page() ) {
		return;
	}
	add_meta_box(
		'sp-product-service',
		__( 'Nội dung dịch vụ', 'sieu-phong' ),
		'sp_render_product_service_metabox',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sp_register_product_service_metabox' );

function sp_product_service_field_name( string $key ): string {
	$parts = preg_split( '/\[|\]/', $key, -1, PREG_SPLIT_NO_EMPTY );
	$name  = 'sp_product_service';
	if ( ! is_array( $parts ) ) {
		return $name;
	}
	foreach ( $parts as $part ) {
		$name .= '[' . $part . ']';
	}
	return $name;
}

function sp_product_service_admin_text( string $key, string $label, string $value ): void {
	printf(
		'<label class="sp-field"><span class="sp-label">%1$s</span><input type="text" class="large-text" name="%2$s" value="%3$s"></label>',
		esc_html( $label ),
		esc_attr( sp_product_service_field_name( $key ) ),
		esc_attr( $value )
	);
}

function sp_product_service_admin_area( string $key, string $label, string $value ): void {
	printf(
		'<label class="sp-field"><span class="sp-label">%1$s</span><textarea class="large-text" rows="3" name="%2$s">%3$s</textarea></label>',
		esc_html( $label ),
		esc_attr( sp_product_service_field_name( $key ) ),
		esc_textarea( $value )
	);
}

function sp_product_service_admin_image( string $key, string $label, string $image_id ): void {
	$url = sp_products_image_url( $image_id );
	?>
	<div class="sp-field" data-sp-image-field>
		<span class="sp-label"><?php echo esc_html( $label ); ?></span>
		<input type="hidden" name="<?php echo esc_attr( sp_product_service_field_name( $key ) ); ?>" value="<?php echo esc_attr( (string) absint( $image_id ) ); ?>" data-sp-image-id>
		<div class="sp-image-preview" data-sp-image-preview>
			<?php if ( $url ) : ?>
				<img src="<?php echo esc_url( $url ); ?>" alt="">
			<?php endif; ?>
		</div>
		<button type="button" class="button" data-sp-image-pick><?php echo esc_html__( 'Chọn ảnh', 'sieu-phong' ); ?></button>
		<button type="button" class="button-link" data-sp-image-clear><?php echo esc_html__( 'Ảnh mặc định', 'sieu-phong' ); ?></button>
	</div>
	<?php
}

function sp_render_product_service_metabox( WP_Post $post ): void {
	$meta   = sp_get_product_service_meta( (int) $post->ID );
	$brands = function_exists( 'sp_published_brands' ) ? sp_published_brands() : array();
	wp_nonce_field( 'sp_save_product_service', 'sp_product_service_nonce' );
	echo '<div class="sp-home-meta">';
	echo '<p>Các field này chỉ dùng cho trang dịch vụ này. Ảnh, tiêu đề, mô tả ngắn, thương hiệu và ảnh sản phẩm lưu trên trang này. Phần nội dung WordPress bên dưới hiện dưới gallery ảnh sản phẩm.</p>';

	sp_home_admin_section(
		'Chi tiết dịch vụ',
		function () use ( $meta, $brands ) {
			sp_product_service_admin_image( 'image', 'Hình ảnh', (string) $meta['image'] );
			sp_product_service_admin_area( 'title', 'Tiêu đề', (string) $meta['title'] );
			sp_product_service_admin_area( 'text', 'Mô tả ngắn', (string) $meta['text'] );
			echo '<div class="sp-field"><span class="sp-label">Thương hiệu</span><div class="sp-brand-picks">';
			foreach ( $brands as $brand ) {
				printf(
					'<label><input type="checkbox" name="sp_product_service[brand_ids][]" value="%1$d" %2$s> %3$s</label>',
					(int) $brand->ID,
					checked( in_array( (int) $brand->ID, $meta['brand_ids'], true ), true, false ),
					esc_html( get_the_title( $brand ) )
				);
			}
			if ( ! $brands ) {
				echo '<p>Chưa có thương hiệu.</p>';
			}
			echo '</div></div>';
			for ( $n = 0; $n < 4; $n++ ) {
				sp_product_service_admin_image( "images[{$n}]", 'Ảnh sản phẩm ' . ( $n + 1 ), (string) $meta['images'][ $n ] );
			}
		}
	);

	echo '</div>';
}

function sp_save_product_service_meta( int $post_id ): void {
	if ( ! isset( $_POST['sp_product_service_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sp_product_service_nonce'] ) ), 'sp_save_product_service' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	if ( ! sp_is_product_service_template( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['sp_product_service'] ) || ! is_array( $_POST['sp_product_service'] ) ) {
		return;
	}

	$raw = wp_unslash( $_POST['sp_product_service'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	update_post_meta( $post_id, SP_PRODUCT_SERVICE_FIELDS_KEY, sp_sanitize_product_service_fields( is_array( $raw ) ? $raw : array() ) );
}
add_action( 'save_post_page', 'sp_save_product_service_meta' );

function sp_product_service_admin_body_class( string $classes ): string {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'page' !== $screen->id ) {
		return $classes;
	}
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $post_id && sp_is_product_service_template( $post_id ) ) {
		$classes .= ' sp-edit-product-service';
	}
	return $classes;
}
add_filter( 'admin_body_class', 'sp_product_service_admin_body_class' );
