<?php
/**
 * Giới thiệu and Liên hệ page templates and fields.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SP_ABOUT_META_KEY     = '_sp_about';
const SP_CONTACT_META_KEY   = '_sp_contact';
const SP_ABOUT_TEMPLATE     = 'page-templates/about.php';
const SP_CONTACT_TEMPLATE   = 'page-templates/contact.php';

/**
 * Permalink for a page slug, or the slug path when the page is missing.
 */
function sp_page_url( string $slug ): string {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		$link = get_permalink( $page );
		if ( $link ) {
			return $link;
		}
	}
	return home_url( '/' . $slug . '/' );
}

/**
 * Digits-only tel: link.
 */
function sp_tel_href( string $phone ): string {
	$digits = preg_replace( '/\D+/', '', $phone );
	return $digits ? 'tel:' . $digits : '';
}

/**
 * Phone numbers shown as contact hero buttons.
 *
 * @return array<int,string>
 */
function sp_contact_hero_phones(): array {
	$raw = sp_contact( 'hero_phones' );
	if ( '' === trim( $raw ) ) {
		$raw = (string) sp_contact_defaults()['hero_phones'];
	}
	$phones = array();
	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$line = trim( (string) $line );
		if ( '' !== $line ) {
			$phones[] = $line;
		}
	}
	return $phones;
}

/**
 * First Zalo phone from theme options, as digits.
 */
function sp_zalo_digits(): string {
	$lines = preg_split( '/\r\n|\r|\n/', sp_get_option( 'zalo_list' ) );
	foreach ( $lines as $line ) {
		$digits = preg_replace( '/\D+/', '', (string) $line );
		if ( $digits ) {
			return $digits;
		}
	}
	return '';
}

/**
 * Sticky contact icons on the right of every page.
 */
function sp_render_float_contacts(): void {
	$hotline = sp_get_option( 'hotline_1' );
	$quote   = sp_get_option( 'quote_url' );
	$zalo    = sp_zalo_digits();
	if ( '' === $hotline && '' === $quote && '' === $zalo ) {
		return;
	}
	echo '<div class="sp-float" aria-label="' . esc_attr__( 'Liên hệ nhanh', 'sieu-phong' ) . '">';
	if ( '' !== $hotline ) {
		printf(
			'<a class="sp-float-phone" href="%1$s" aria-label="%2$s">%3$s</a>',
			esc_url( sp_tel_href( $hotline ) ),
			esc_attr( 'Hotline ' . $hotline ),
			sp_icon( 'phone' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
	if ( '' !== $quote ) {
		printf(
			'<a class="sp-float-quote" href="%1$s" aria-label="%2$s">%3$s</a>',
			esc_url( sp_home_link( $quote ) ),
			esc_attr( sp_get_option( 'quote_label' ) ? sp_get_option( 'quote_label' ) : 'Yêu cầu báo giá' ),
			sp_icon( 'file-lines' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
	if ( '' !== $zalo ) {
		printf(
			'<a class="sp-float-zalo" href="%1$s" target="_blank" rel="noopener" aria-label="Zalo">Zalo</a>',
			esc_url( 'https://zalo.me/' . $zalo )
		);
	}
	echo '</div>';
}

/**
 * Pull a Google Maps URL out of an embed link or an iframe embed code.
 */
function sp_map_embed_src( string $saved ): string {
	$saved = trim( $saved );
	if ( '' === $saved ) {
		return '';
	}
	if ( preg_match( '/<iframe\b[^>]*\bsrc=(["\'])(.*?)\1/i', $saved, $match ) ) {
		$saved = html_entity_decode( $match[2], ENT_QUOTES | ENT_HTML5 );
	}
	$saved = trim( $saved );
	return sp_is_map_embed_url( $saved ) ? $saved : '';
}

/**
 * Keep a pasted Google Maps embed code, or the embed link inside it.
 */
function sp_sanitize_map_embed( string $saved ): string {
	$saved = trim( $saved );
	if ( '' === $saved || '' === sp_map_embed_src( $saved ) ) {
		return '';
	}
	return $saved;
}

/**
 * Google Maps embed for an address or a saved embed code.
 */
function sp_map_embed_url( string $saved, string $address ): string {
	$src = sp_map_embed_src( $saved );
	if ( '' !== $src ) {
		return $src;
	}
	$address = trim( $address );
	if ( '' === $address ) {
		return '';
	}
	return 'https://maps.google.com/maps?q=' . rawurlencode( $address ) . '&output=embed';
}

function sp_is_map_embed_url( string $url ): bool {
	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( ! is_string( $host ) || '' === $host ) {
		return false;
	}
	$host = strtolower( $host );
	return (bool) preg_match( '/(^|\.)google\.[a-z.]+$/', $host ) || 'maps.google.com' === $host;
}

/**
 * @return array<string,string>
 */
function sp_about_defaults(): array {
	return array(
		'hero_image'       => '0',
		'hero_eyebrow'     => 'Về chúng tôi',
		'hero_title'       => 'SIÊU PHONG',
		'hero_text'        => 'Nhà phân phối máy bơm nước chính hãng, đồng hành cùng công trình từ năm 2009.',
		'hero_btn1_label'  => 'Liên hệ tư vấn',
		'hero_btn1_url'    => '',
		'hero_btn2_label'  => 'Xem sản phẩm',
		'hero_btn2_url'    => '',
		'story_image'      => '0',
		'story_side_image' => '0',
		'story_eyebrow'    => 'Câu chuyện',
		'story_title'      => 'Từ năm 2009 đến mạng lưới trên cả nước',
		'story_text'       => 'Được thành lập từ năm 2009, Siêu Phong tự hào là đơn vị tiên phong trong lĩnh vực nhập khẩu và phân phối các dòng máy bơm nước chuyên dụng tại Việt Nam. Từ những ngày đầu với sứ mệnh mang nguồn nước sạch đến mọi công trình, đến nay Siêu Phong đã trở thành nhà phân phối ủy quyền của các thương hiệu Wilo (Đức), Pentax (Ý), Tsurumi (Nhật) và nhiều đối tác khác.',
		'story_text_2'     => 'Siêu Phong cung cấp giải pháp cấp thoát nước toàn diện, bền vững và tối ưu chi phí cho hàng ngàn dự án. Đội ngũ kỹ thuật tư vấn chọn bơm, lắp đặt và bảo hành để công trình vận hành ổn định.',
		'story_quote'      => 'Trở thành biểu tượng niềm tin số 1 tại Việt Nam trong ngành phân phối thiết bị máy bơm nước và giải pháp xử lý môi trường. Mở rộng mạng lưới đại lý phủ sóng toàn quốc.',
		'year'             => '2009',
		'year_label'       => 'Năm thành lập',
		'stat1_num'        => '15+',
		'stat1_label'      => 'Năm kinh nghiệm',
		'stat2_num'        => '5000+',
		'stat2_label'      => 'Dự án đã hoàn thành',
		'mission_title'    => 'Sứ mệnh',
		'mission_text'     => 'Mang nguồn nước sạch và giải pháp bơm phù hợp đến mọi công trình, với sản phẩm chính hãng và chi phí vận hành rõ ràng.',
		'vision_title'     => 'Tầm nhìn',
		'vision_text'      => 'Trở thành biểu tượng niềm tin số 1 tại Việt Nam trong ngành phân phối thiết bị máy bơm nước và giải pháp xử lý môi trường.',
		'value_title'      => 'Giá trị',
		'value_text'       => 'Tư vấn đúng nhu cầu, hàng chính hãng, bảo hành rõ ràng và mở rộng mạng lưới đại lý phủ sóng toàn quốc.',
		'why_image'        => '0',
		'why_eyebrow'      => 'Công ty TNHH Thương mại XNK Siêu Phong',
		'why_title'        => "Vì Sao Chọn\nMáy Bơm Nước Siêu Phong",
		'why_1_title'      => 'Nhà phân phối chính hãng',
		'why_2_title'      => 'Giải pháp toàn diện tối ưu',
		'why_3_title'      => 'Đội ngũ kỹ thuật giàu kinh nghiệm',
		'why_4_title'      => 'Bảo hành toàn diện',
		'why_5_title'      => 'Tư vấn chuyên sâu',
		'cta_title'        => 'Cần tư vấn giải pháp máy bơm?',
		'cta_text'         => 'Để lại thông tin, đội ngũ Siêu Phong sẽ liên hệ và báo giá trong thời gian sớm nhất.',
		'cta_label'        => 'Liên hệ ngay',
		'cta_url'          => '',
	);
}

/**
 * @return array<string,string>
 */
function sp_about_image_fallbacks(): array {
	return array(
		'hero_image'       => 'gioi-thieu-anh-021-bo-m-nu-o-c-tu-o-i-tie-u-giu-a-vu-o-n-ca-y-1',
		'story_image'      => 'gioi-thieu-anh-019-1797320311193-8893887034573683262-g546497577747843',
		'story_side_image' => 'gioi-thieu-anh-033-image-14',
		'why_image'        => 'gioi-thieu-anh-022-thie-t-bi-bo-m-chu-a-cha-y-giu-a-o-thi-1',
	);
}

/**
 * @return array<string,string>
 */
function sp_contact_defaults(): array {
	return array(
		'hero_image'      => '0',
		'hero_eyebrow'    => 'Liên hệ',
		'hero_title'      => 'Kết nối với Siêu Phong',
		'hero_text'       => 'Gọi hotline, nhắn Zalo hoặc để lại thông tin. Đội ngũ kỹ thuật sẽ tư vấn máy bơm và báo giá.',
		'hero_phones'     => "0909 228 373\n0909 228 350\n0909 228 356\n0909 228 359\n0936 987 911",
		'info_title'      => 'Thông tin liên hệ',
		'form_title'      => 'Gửi yêu cầu',
		'form_note'       => 'Chúng tôi sẽ liên hệ lại trong thời gian sớm nhất.',
		'map_title'       => 'Bản đồ',
		'map_url'         => '',
		'map_address_key' => 'address_showroom',
	);
}

/**
 * @return array<string,string>
 */
function sp_contact_image_fallbacks(): array {
	return array(
		'hero_image' => 'gioi-thieu-anh-030-image-10',
	);
}

function sp_inner_page_id( string $template ): int {
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template',
			'meta_value'     => $template,
			'fields'         => 'ids',
		)
	);
	return $pages ? (int) $pages[0] : 0;
}

/**
 * @param array<string,string> $defaults Defaults.
 * @return array<string,string>
 */
function sp_get_inner_meta( int $post_id, string $meta_key, array $defaults ): array {
	$stored = $post_id > 0 ? get_post_meta( $post_id, $meta_key, true ) : array();
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	$clean = array();
	foreach ( $stored as $key => $value ) {
		if ( is_string( $key ) && ( is_string( $value ) || is_numeric( $value ) ) ) {
			$clean[ $key ] = (string) $value;
		}
	}
	return array_merge( $defaults, $clean );
}

/**
 * @return array<string,string>
 */
function sp_get_about_meta( int $post_id = 0 ): array {
	if ( $post_id < 1 ) {
		$post_id = sp_inner_page_id( SP_ABOUT_TEMPLATE );
	}
	$meta = sp_get_inner_meta( $post_id, SP_ABOUT_META_KEY, sp_about_defaults() );
	if ( '' === trim( $meta['hero_btn1_url'] ) ) {
		$meta['hero_btn1_url'] = sp_page_url( 'lien-he' );
	}
	if ( '' === trim( $meta['hero_btn2_url'] ) ) {
		$meta['hero_btn2_url'] = sp_page_url( 'san-pham' );
	}
	if ( '' === trim( $meta['cta_url'] ) ) {
		$meta['cta_url'] = sp_page_url( 'lien-he' );
	}
	return $meta;
}

/**
 * @return array<string,string>
 */
function sp_get_contact_meta( int $post_id = 0 ): array {
	if ( $post_id < 1 ) {
		$post_id = sp_inner_page_id( SP_CONTACT_TEMPLATE );
	}
	return sp_get_inner_meta( $post_id, SP_CONTACT_META_KEY, sp_contact_defaults() );
}

function sp_about( string $key ): string {
	$meta = sp_get_about_meta();
	return isset( $meta[ $key ] ) ? (string) $meta[ $key ] : '';
}

function sp_contact( string $key ): string {
	$meta = sp_get_contact_meta();
	return isset( $meta[ $key ] ) ? (string) $meta[ $key ] : '';
}

function sp_about_image( string $key ): string {
	$fallbacks = sp_about_image_fallbacks();
	$file      = isset( $fallbacks[ $key ] ) ? $fallbacks[ $key ] : '';
	return sp_image_url( sp_about( $key ), $file );
}

function sp_contact_image( string $key ): string {
	$fallbacks = sp_contact_image_fallbacks();
	$file      = isset( $fallbacks[ $key ] ) ? $fallbacks[ $key ] : '';
	return sp_image_url( sp_contact( $key ), $file );
}

function sp_is_about_template( int $post_id ): bool {
	return SP_ABOUT_TEMPLATE === get_page_template_slug( $post_id );
}

function sp_is_contact_template( int $post_id ): bool {
	return SP_CONTACT_TEMPLATE === get_page_template_slug( $post_id );
}

/**
 * Assign the about and contact templates to the pages the menu already uses.
 */
function sp_assign_inner_page_templates(): void {
	$map = array(
		'gioi-thieu' => SP_ABOUT_TEMPLATE,
		'lien-he'    => SP_CONTACT_TEMPLATE,
		'du-an'      => 'page-templates/projects.php',
	);
	foreach ( $map as $slug => $template ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			continue;
		}
		$current = (string) get_page_template_slug( $page->ID );
		if ( '' === $current || 'default' === $current ) {
			update_post_meta( $page->ID, '_wp_page_template', $template );
		}
	}

	if ( get_option( 'sp_about_btn_linked' ) ) {
		return;
	}
	$home_id = function_exists( 'sp_home_page_id' ) ? sp_home_page_id() : 0;
	if ( $home_id < 1 ) {
		return;
	}
	$stored = get_post_meta( $home_id, SP_HOME_META_KEY, true );
	$meta   = is_array( $stored ) ? array_merge( sp_home_defaults(), $stored ) : sp_home_defaults();
	$current = isset( $meta['about_btn1_url'] ) ? (string) $meta['about_btn1_url'] : '#gioi-thieu';
	if ( '#gioi-thieu' === $current || '' === $current ) {
		$meta['about_btn1_url'] = '/gioi-thieu/';
		update_post_meta( $home_id, SP_HOME_META_KEY, $meta );
	}
	update_option( 'sp_about_btn_linked', '1', false );
}
add_action( 'init', 'sp_assign_inner_page_templates', 30 );

function sp_register_inner_metaboxes(): void {
	add_meta_box(
		'sp-about',
		__( 'Nội dung trang giới thiệu', 'sieu-phong' ),
		'sp_render_about_metabox',
		'page',
		'normal',
		'high'
	);
	add_meta_box(
		'sp-contact',
		__( 'Nội dung trang liên hệ', 'sieu-phong' ),
		'sp_render_contact_metabox',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sp_register_inner_metaboxes' );

/**
 * Mark the page editor so only the matching content box is shown.
 */
function sp_page_edit_body_class( string $classes ): string {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'page' !== $screen->id ) {
		return $classes;
	}
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $post_id < 1 ) {
		return $classes;
	}
	if ( function_exists( 'sp_is_home_template' ) && sp_is_home_template( $post_id ) ) {
		$classes .= ' sp-edit-home';
	} elseif ( sp_is_about_template( $post_id ) ) {
		$classes .= ' sp-edit-about';
	} elseif ( sp_is_contact_template( $post_id ) ) {
		$classes .= ' sp-edit-contact';
	} elseif ( function_exists( 'sp_is_products_template' ) && sp_is_products_template( $post_id ) ) {
		$classes .= ' sp-edit-products';
	}
	return $classes;
}
add_filter( 'admin_body_class', 'sp_page_edit_body_class' );

/**
 * Keep the page content boxes available. Screen Options are shared by every page,
 * so hiding Giới thiệu or Liên hệ on one page also hid those boxes on their own pages.
 *
 * @param mixed $hidden Hidden box ids.
 * @return mixed
 */
function sp_show_page_content_metaboxes( $hidden ) {
	if ( ! is_array( $hidden ) ) {
		return $hidden;
	}
	return array_values( array_diff( $hidden, array( 'sp-homepage', 'sp-about', 'sp-contact', 'sp-products', 'sp-product-service' ) ) );
}
add_filter( 'hidden_meta_boxes', 'sp_show_page_content_metaboxes' );

/**
 * Drop the saved Screen Options that hid the page content boxes.
 */
function sp_unhide_page_content_metaboxes(): void {
	$user_id = get_current_user_id();
	if ( $user_id < 1 ) {
		return;
	}
	$hidden = get_user_meta( $user_id, 'metaboxhidden_page', true );
	if ( ! is_array( $hidden ) ) {
		return;
	}
	$clean = array_values( array_diff( $hidden, array( 'sp-homepage', 'sp-about', 'sp-contact', 'sp-products', 'sp-product-service' ) ) );
	if ( $clean !== array_values( $hidden ) ) {
		update_user_meta( $user_id, 'metaboxhidden_page', $clean );
	}
}
add_action( 'admin_init', 'sp_unhide_page_content_metaboxes' );

/**
 * Open the page content boxes on load so a collapsed box is not mistaken for a missing one.
 *
 * @param mixed $closed Closed box ids.
 * @return mixed
 */
function sp_open_page_content_metaboxes( $closed ) {
	if ( ! is_array( $closed ) ) {
		return $closed;
	}
	return array_values( array_diff( $closed, array( 'sp-homepage', 'sp-about', 'sp-contact', 'sp-products', 'sp-product-service' ) ) );
}
add_filter( 'get_user_option_closedpostboxes_page', 'sp_open_page_content_metaboxes' );

function sp_render_about_metabox( WP_Post $post ): void {
	$meta = sp_get_about_meta( (int) $post->ID );
	wp_nonce_field( 'sp_save_about', 'sp_about_nonce' );
	echo '<div class="sp-home-meta">';
	echo '<p>Các field này hiện khi trang dùng template <strong>Giới thiệu Siêu Phong</strong>. Ảnh lấy từ Thư viện Media.</p>';

	sp_home_admin_section( 'Đầu trang', function () use ( $meta ) {
		sp_inner_admin_image( 'sp_about', 'hero_image', 'Ảnh nền', $meta, sp_about_image_fallbacks() );
		sp_inner_admin_text( 'sp_about', 'hero_eyebrow', 'Nhãn nhỏ', $meta );
		sp_inner_admin_text( 'sp_about', 'hero_title', 'Tiêu đề', $meta );
		sp_inner_admin_area( 'sp_about', 'hero_text', 'Mô tả', $meta );
		sp_inner_admin_text( 'sp_about', 'hero_btn1_label', 'Nút 1', $meta );
		sp_inner_admin_text( 'sp_about', 'hero_btn1_url', 'Link nút 1', $meta );
		sp_inner_admin_text( 'sp_about', 'hero_btn2_label', 'Nút 2', $meta );
		sp_inner_admin_text( 'sp_about', 'hero_btn2_url', 'Link nút 2', $meta );
	} );

	sp_home_admin_section( 'Câu chuyện', function () use ( $meta ) {
		sp_inner_admin_image( 'sp_about', 'story_image', 'Ảnh lớn', $meta, sp_about_image_fallbacks() );
		sp_inner_admin_image( 'sp_about', 'story_side_image', 'Ảnh phụ', $meta, sp_about_image_fallbacks() );
		sp_inner_admin_text( 'sp_about', 'story_eyebrow', 'Nhãn nhỏ', $meta );
		sp_inner_admin_text( 'sp_about', 'story_title', 'Tiêu đề', $meta );
		sp_inner_admin_area( 'sp_about', 'story_text', 'Đoạn 1', $meta );
		sp_inner_admin_area( 'sp_about', 'story_text_2', 'Đoạn 2', $meta );
		sp_inner_admin_area( 'sp_about', 'story_quote', 'Trích dẫn', $meta );
		sp_inner_admin_text( 'sp_about', 'year', 'Năm', $meta );
		sp_inner_admin_text( 'sp_about', 'year_label', 'Nhãn năm', $meta );
		sp_inner_admin_text( 'sp_about', 'stat1_num', 'Số liệu 1', $meta );
		sp_inner_admin_text( 'sp_about', 'stat1_label', 'Nhãn số liệu 1', $meta );
		sp_inner_admin_text( 'sp_about', 'stat2_num', 'Số liệu 2', $meta );
		sp_inner_admin_text( 'sp_about', 'stat2_label', 'Nhãn số liệu 2', $meta );
	} );

	sp_home_admin_section( 'Sứ mệnh', function () use ( $meta ) {
		sp_inner_admin_text( 'sp_about', 'mission_title', 'Tiêu đề sứ mệnh', $meta );
		sp_inner_admin_area( 'sp_about', 'mission_text', 'Nội dung sứ mệnh', $meta );
		sp_inner_admin_text( 'sp_about', 'vision_title', 'Tiêu đề tầm nhìn', $meta );
		sp_inner_admin_area( 'sp_about', 'vision_text', 'Nội dung tầm nhìn', $meta );
		sp_inner_admin_text( 'sp_about', 'value_title', 'Tiêu đề giá trị', $meta );
		sp_inner_admin_area( 'sp_about', 'value_text', 'Nội dung giá trị', $meta );
	} );

	sp_home_admin_section( 'Vì sao chọn', function () {
		$home_id  = function_exists( 'sp_home_page_id' ) ? sp_home_page_id() : 0;
		$edit_url = $home_id ? get_edit_post_link( $home_id, 'raw' ) : '';
		echo '<p>Mục này tự lấy nội dung từ trang chủ. Sửa trên trang chủ thì trang giới thiệu cập nhật theo.</p>';
		if ( $edit_url ) {
			echo '<p><a href="' . esc_url( $edit_url ) . '">Sửa mục Vì sao chọn ở trang chủ</a></p>';
		}
	} );

	sp_home_admin_section( 'Kêu gọi liên hệ', function () use ( $meta ) {
		sp_inner_admin_text( 'sp_about', 'cta_title', 'Tiêu đề', $meta );
		sp_inner_admin_area( 'sp_about', 'cta_text', 'Mô tả', $meta );
		sp_inner_admin_text( 'sp_about', 'cta_label', 'Nút', $meta );
		sp_inner_admin_text( 'sp_about', 'cta_url', 'Link nút', $meta );
	} );

	echo '</div>';
}

function sp_render_contact_metabox( WP_Post $post ): void {
	$meta = sp_get_contact_meta( (int) $post->ID );
	wp_nonce_field( 'sp_save_contact', 'sp_contact_nonce' );
	echo '<div class="sp-home-meta">';
	echo '<p>Các field này hiện khi trang dùng template <strong>Liên hệ Siêu Phong</strong>. Địa chỉ, hotline, email và Zalo lấy từ menu <strong>Tùy chỉnh</strong>. Form dùng Forms liên hệ của lamda-extra.</p>';

	sp_home_admin_section( 'Đầu trang', function () use ( $meta ) {
		sp_inner_admin_image( 'sp_contact', 'hero_image', 'Ảnh nền', $meta, sp_contact_image_fallbacks() );
		sp_inner_admin_text( 'sp_contact', 'hero_eyebrow', 'Nhãn nhỏ', $meta );
		sp_inner_admin_text( 'sp_contact', 'hero_title', 'Tiêu đề', $meta );
		sp_inner_admin_area( 'sp_contact', 'hero_text', 'Mô tả', $meta );
		$phones = preg_split( '/\r\n|\r|\n/', (string) ( $meta['hero_phones'] ?? '' ) );
		$phones = array_values( array_filter( array_map( 'trim', $phones ) ) );
		if ( ! $phones ) {
			$phones = sp_contact_hero_phones();
		}
		echo '<div class="sp-field" data-sp-phone-repeater>';
		echo '<span class="sp-label">Số điện thoại trên nút hero</span>';
		echo '<div data-sp-phone-rows>';
		foreach ( $phones as $phone ) {
			printf(
				'<div class="sp-phone-row"><input type="text" name="sp_contact[hero_phones][]" value="%1$s" class="large-text"><button type="button" class="button-link-delete" data-sp-phone-remove>Xóa</button></div>',
				esc_attr( $phone )
			);
		}
		echo '</div>';
		echo '<button type="button" class="button" data-sp-phone-add>Thêm số</button>';
		echo '</div>';
	} );

	sp_home_admin_section( 'Nội dung', function () use ( $meta ) {
		sp_inner_admin_text( 'sp_contact', 'info_title', 'Tiêu đề thông tin', $meta );
		sp_inner_admin_text( 'sp_contact', 'form_title', 'Tiêu đề form', $meta );
		sp_inner_admin_text( 'sp_contact', 'form_note', 'Ghi chú form', $meta );
		sp_inner_admin_text( 'sp_contact', 'map_title', 'Tiêu đề bản đồ', $meta );
		printf(
			'<label class="sp-field"><span class="sp-label">%1$s</span><textarea class="large-text" rows="5" name="sp_contact[map_url]">%2$s</textarea></label>',
			esc_html( 'Mã nhúng bản đồ Google (để trống sẽ dùng địa chỉ showroom)' ),
			esc_textarea( (string) ( $meta['map_url'] ?? '' ) )
		);
	} );

	echo '</div>';
}

/**
 * @param array<string,string> $meta Meta.
 */
function sp_inner_admin_text( string $group, string $key, string $label, array $meta ): void {
	printf(
		'<label class="sp-field"><span class="sp-label">%1$s</span><input type="text" class="large-text" name="%2$s[%3$s]" value="%4$s"></label>',
		esc_html( $label ),
		esc_attr( $group ),
		esc_attr( $key ),
		esc_attr( (string) ( $meta[ $key ] ?? '' ) )
	);
}

/**
 * @param array<string,string> $meta Meta.
 */
function sp_inner_admin_area( string $group, string $key, string $label, array $meta ): void {
	printf(
		'<label class="sp-field"><span class="sp-label">%1$s</span><textarea class="large-text" rows="3" name="%2$s[%3$s]">%4$s</textarea></label>',
		esc_html( $label ),
		esc_attr( $group ),
		esc_attr( $key ),
		esc_textarea( (string) ( $meta[ $key ] ?? '' ) )
	);
}

/**
 * @param array<string,string> $meta Meta.
 * @param array<string,string> $fallbacks Image slugs.
 */
function sp_inner_admin_image( string $group, string $key, string $label, array $meta, array $fallbacks ): void {
	$url = sp_image_url( $meta[ $key ] ?? 0, $fallbacks[ $key ] ?? '' );
	?>
	<div class="sp-field" data-sp-image-field>
		<span class="sp-label"><?php echo esc_html( $label ); ?></span>
		<input type="hidden" name="<?php echo esc_attr( $group ); ?>[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) absint( $meta[ $key ] ?? 0 ) ); ?>" data-sp-image-id>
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

/**
 * @param array<string,string> $defaults Defaults.
 * @param array<int,string>    $images Image keys.
 * @param array<int,string>    $areas Textarea keys.
 * @param array<int,string>    $links Link keys.
 * @return array<string,string>
 */
function sp_sanitize_inner_meta( array $defaults, array $raw, array $images, array $areas, array $links ): array {
	$out = array();
	foreach ( $defaults as $key => $default ) {
		$value = isset( $raw[ $key ] ) ? (string) $raw[ $key ] : (string) $default;
		if ( in_array( $key, $images, true ) ) {
			$out[ $key ] = (string) absint( $value );
		} elseif ( in_array( $key, $areas, true ) ) {
			$out[ $key ] = sanitize_textarea_field( $value );
		} elseif ( in_array( $key, $links, true ) ) {
			$out[ $key ] = sp_sanitize_link( $value );
		} else {
			$out[ $key ] = sanitize_text_field( $value );
		}
	}
	return $out;
}

function sp_save_about_meta( int $post_id ): void {
	if ( ! isset( $_POST['sp_about_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sp_about_nonce'] ) ), 'sp_save_about' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	if ( ! sp_is_about_template( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['sp_about'] ) || ! is_array( $_POST['sp_about'] ) ) {
		return;
	}
	$raw = wp_unslash( $_POST['sp_about'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$out = sp_sanitize_inner_meta(
		sp_about_defaults(),
		$raw,
		array_keys( sp_about_image_fallbacks() ),
		array( 'hero_text', 'story_text', 'story_text_2', 'story_quote', 'mission_text', 'vision_text', 'value_text', 'why_title', 'cta_text' ),
		array( 'hero_btn1_url', 'hero_btn2_url', 'cta_url' )
	);
	update_post_meta( $post_id, SP_ABOUT_META_KEY, $out );
}
add_action( 'save_post_page', 'sp_save_about_meta' );

function sp_save_contact_meta( int $post_id ): void {
	if ( ! isset( $_POST['sp_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sp_contact_nonce'] ) ), 'sp_save_contact' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	if ( ! sp_is_contact_template( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['sp_contact'] ) || ! is_array( $_POST['sp_contact'] ) ) {
		return;
	}
	$raw      = wp_unslash( $_POST['sp_contact'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$defaults = sp_contact_defaults();
	unset( $defaults['hero_phones'] );
	$out = sp_sanitize_inner_meta(
		$defaults,
		$raw,
		array_keys( sp_contact_image_fallbacks() ),
		array( 'hero_text' ),
		array()
	);
	$phones = array();
	if ( isset( $raw['hero_phones'] ) && is_array( $raw['hero_phones'] ) ) {
		foreach ( $raw['hero_phones'] as $phone ) {
			$phone = sanitize_text_field( (string) $phone );
			if ( '' !== $phone ) {
				$phones[] = $phone;
			}
		}
	}
	$out['hero_phones'] = implode( "\n", $phones );
	$map                = isset( $raw['map_url'] ) ? (string) $raw['map_url'] : '';
	$out['map_url']     = sp_sanitize_map_embed( $map );
	update_post_meta( $post_id, SP_CONTACT_META_KEY, $out );
}
add_action( 'save_post_page', 'sp_save_contact_meta' );

/**
 * Hide the editor on the about and contact templates, like the homepage.
 */
function sp_hide_inner_page_editor(): void {
	$screen = get_current_screen();
	if ( ! $screen || 'page' !== $screen->id ) {
		return;
	}
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $post_id && ( sp_is_about_template( $post_id ) || sp_is_contact_template( $post_id ) || ( function_exists( 'sp_is_products_template' ) && sp_is_products_template( $post_id ) ) || ( function_exists( 'sp_is_product_service_template' ) && sp_is_product_service_template( $post_id ) ) ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
}
add_action( 'add_meta_boxes', 'sp_hide_inner_page_editor', 20 );
