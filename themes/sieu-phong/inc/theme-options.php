<?php
/**
 * Theme options — menu cha «Tùy chỉnh».
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SP_OPTIONS_KEY  = 'sp_theme_options';
const SP_OPTIONS_SLUG = 'sp-tuy-chinh';

/**
 * @return array<string,string>
 */
function sp_default_options(): array {
	return array(
		'logo_id'          => '',
		'brand_small'      => 'Công ty TNHH TM XNK',
		'brand_name'       => 'SIÊU PHONG',
		'slogan'           => 'Chuyên Phân Phối Máy Bơm Nước Chính Hãng',
		'quote_label'      => 'Yêu Cầu Báo Giá',
		'quote_url'        => '#bao-gia',
		'hotline_label'    => 'HOTLINE 24/7',
		'hotline_1'        => '0909 228 350',
		'hotline_2'        => '0909 228 356',
		'company_name'     => 'Công ty TNHH Thương mại XNK Siêu Phong',
		'address_office'   => 'Văn phòng: 415 Vườn Lài, Phường Phú Thọ Hòa, TP.HCM',
		'address_showroom' => 'Showroom: 396 Lý Thường Kiệt, P. Tân Sơn Nhất, TP.HCM',
		'address_branch'   => 'Chi nhánh Đà Nẵng: 324 Phạm Hùng, Phường Hòa Xuân, TP. Đà Nẵng',
		'footer_hotline'   => '0909 228 373 - 0909 228 359',
		'email'            => 'sieuphongltd@gmail.com',
		'zalo_list'        => "Lý: 0909 228 373\nChâu: 0909 228 350\nQuỳnh: 0909 228 356\nVân: 0909 228 359\nHải: 0909 228 323\nVõ: 0941 616 198\nH.Anh: 0901 185 785",
		'copyright'        => '© 2026 CÔNG TY TNHH THƯƠNG MẠI XNK SIÊU PHONG. All Rights Reserved.',
		'privacy_label'    => 'Chính sách bảo mật',
		'privacy_url'      => '#',
		'terms_label'      => 'Các điều khoản & điều kiện',
		'terms_url'        => '#',
		'quote_form_id'    => '',
	);
}

/**
 * @return array<string,string>
 */
function sp_get_options(): array {
	$stored = get_option( SP_OPTIONS_KEY, array() );
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	$merged = array_merge( sp_default_options(), array_map( 'strval', $stored ) );
	return $merged;
}

function sp_get_option( string $key ): string {
	$opts = sp_get_options();
	return isset( $opts[ $key ] ) ? (string) $opts[ $key ] : '';
}

function sp_logo_url(): string {
	$id = absint( sp_get_option( 'logo_id' ) );
	if ( $id > 0 ) {
		$url = wp_get_attachment_image_url( $id, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	return sp_image_url( 0, 'gioi-thieu-anh-020-1796013564866-8893887034573683262-g546497577747843' );
}

function sp_options_bootstrap(): void {
	register_nav_menus(
		array(
			'primary'         => __( 'Menu chính (header)', 'sieu-phong' ),
			'footer_about'    => __( 'Menu footer — Về chúng tôi', 'sieu-phong' ),
			'footer_products' => __( 'Menu footer — Sản phẩm', 'sieu-phong' ),
		)
	);
	add_action( 'admin_menu', 'sp_register_options_page' );
	add_action( 'admin_init', 'sp_register_options_settings' );
	add_action( 'admin_enqueue_scripts', 'sp_enqueue_options_assets' );
}
add_action( 'after_setup_theme', 'sp_options_bootstrap', 20 );

function sp_register_options_page(): void {
	add_menu_page(
		__( 'Tùy chỉnh', 'sieu-phong' ),
		__( 'Tùy chỉnh', 'sieu-phong' ),
		'edit_theme_options',
		SP_OPTIONS_SLUG,
		'sp_render_options_page',
		'dashicons-admin-customizer',
		3
	);
}

function sp_register_options_settings(): void {
	register_setting(
		'sp_theme_options_group',
		SP_OPTIONS_KEY,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'sp_sanitize_options',
			'default'           => sp_default_options(),
		)
	);
}

/**
 * @param mixed $input Raw POST.
 * @return array<string,string>
 */
function sp_sanitize_options( $input ): array {
	$defaults = sp_default_options();
	$input    = is_array( $input ) ? $input : array();
	$out      = array();
	foreach ( $defaults as $key => $default ) {
		$raw = isset( $input[ $key ] ) ? (string) $input[ $key ] : $default;
		if ( 'logo_id' === $key || 'quote_form_id' === $key ) {
			$out[ $key ] = (string) absint( $raw );
		} elseif ( 'email' === $key ) {
			$out[ $key ] = sanitize_email( $raw );
		} elseif ( in_array( $key, array( 'quote_url', 'privacy_url', 'terms_url' ), true ) ) {
			$out[ $key ] = sp_sanitize_link( $raw );
		} elseif ( 'zalo_list' === $key ) {
			$out[ $key ] = sanitize_textarea_field( $raw );
		} else {
			$out[ $key ] = sanitize_text_field( $raw );
		}
	}
	return $out;
}

function sp_enqueue_options_assets( string $hook ): void {
	if ( 'toplevel_page_' . SP_OPTIONS_SLUG !== $hook && false === strpos( $hook, 'page' ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'sp-admin', SP_THEME_URI . '/assets/css/admin.css', array(), SP_THEME_VERSION );
	wp_enqueue_script( 'sp-admin', SP_THEME_URI . '/assets/js/admin.js', array( 'jquery' ), SP_THEME_VERSION, true );
}

/**
 * Options page.
 */
function sp_render_options_page(): void {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$opts = sp_get_options();
	$logo = sp_logo_url();
	?>
	<div class="wrap sp-admin-wrap">
		<h1><?php echo esc_html__( 'Tùy chỉnh', 'sieu-phong' ); ?></h1>
		<p><?php echo esc_html__( 'Thông tin chung hiện trên header và footer. Ảnh lấy từ Thư viện Media. Nội dung từng khối trang chủ sửa ở trang Trang chủ.', 'sieu-phong' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'sp_theme_options_group' ); ?>
			<div class="sp-admin-card">
				<h2><?php echo esc_html__( 'Thông tin chung', 'sieu-phong' ); ?></h2>
				<div class="sp-field" data-sp-image-field>
					<span class="sp-label"><?php echo esc_html__( 'Logo', 'sieu-phong' ); ?></span>
					<input type="hidden" name="<?php echo esc_attr( SP_OPTIONS_KEY ); ?>[logo_id]" value="<?php echo esc_attr( $opts['logo_id'] ); ?>" data-sp-image-id>
					<div class="sp-image-preview" data-sp-image-preview>
						<?php if ( $logo ) : ?>
							<img src="<?php echo esc_url( $logo ); ?>" alt="">
						<?php endif; ?>
					</div>
					<button type="button" class="button" data-sp-image-pick><?php echo esc_html__( 'Chọn ảnh', 'sieu-phong' ); ?></button>
					<button type="button" class="button-link" data-sp-image-clear><?php echo esc_html__( 'Dùng logo mặc định', 'sieu-phong' ); ?></button>
				</div>
				<?php
				sp_admin_text( 'brand_small', 'Dòng nhỏ trên logo', $opts['brand_small'] );
				sp_admin_text( 'brand_name', 'Tên thương hiệu', $opts['brand_name'] );
				sp_admin_text( 'slogan', 'Slogan header', $opts['slogan'] );
				sp_admin_text( 'quote_label', 'Nút báo giá', $opts['quote_label'] );
				sp_admin_text( 'quote_url', 'Link nút báo giá', $opts['quote_url'] );
				sp_admin_text( 'hotline_label', 'Nhãn hotline', $opts['hotline_label'] );
				sp_admin_text( 'hotline_1', 'Hotline 1', $opts['hotline_1'] );
				sp_admin_text( 'hotline_2', 'Hotline 2', $opts['hotline_2'] );
				?>
			</div>
			<div class="sp-admin-card">
				<h2><?php echo esc_html__( 'Footer', 'sieu-phong' ); ?></h2>
				<?php
				sp_admin_text( 'company_name', 'Tên công ty', $opts['company_name'] );
				sp_admin_text( 'address_office', 'Văn phòng', $opts['address_office'] );
				sp_admin_text( 'address_showroom', 'Showroom', $opts['address_showroom'] );
				sp_admin_text( 'address_branch', 'Chi nhánh', $opts['address_branch'] );
				sp_admin_text( 'footer_hotline', 'Hotline footer', $opts['footer_hotline'] );
				sp_admin_text( 'email', 'Email', $opts['email'] );
				?>
				<label class="sp-field">
					<span class="sp-label"><?php echo esc_html__( 'Hotline Zalo Sale (mỗi dòng một người)', 'sieu-phong' ); ?></span>
					<textarea name="<?php echo esc_attr( SP_OPTIONS_KEY ); ?>[zalo_list]" rows="8" class="large-text"><?php echo esc_textarea( $opts['zalo_list'] ); ?></textarea>
				</label>
				<?php
				sp_admin_text( 'copyright', 'Dòng bản quyền', $opts['copyright'] );
				sp_admin_text( 'privacy_label', 'Nhãn chính sách', $opts['privacy_label'] );
				sp_admin_text( 'privacy_url', 'Link chính sách', $opts['privacy_url'] );
				sp_admin_text( 'terms_label', 'Nhãn điều khoản', $opts['terms_label'] );
				sp_admin_text( 'terms_url', 'Link điều khoản', $opts['terms_url'] );
				?>
				<label class="sp-field">
					<span class="sp-label"><?php echo esc_html__( 'Form báo giá (Forms liên hệ)', 'sieu-phong' ); ?></span>
					<select name="<?php echo esc_attr( SP_OPTIONS_KEY ); ?>[quote_form_id]" class="large-text">
						<option value="0"><?php echo esc_html__( 'Tự tạo form Yêu cầu báo giá', 'sieu-phong' ); ?></option>
						<?php foreach ( sp_list_lamda_forms() as $form ) : ?>
							<option value="<?php echo esc_attr( (string) $form->ID ); ?>" <?php selected( (string) $form->ID, (string) $opts['quote_form_id'] ); ?>><?php echo esc_html( $form->post_title . ' (ID ' . $form->ID . ')' ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<p><?php echo esc_html__( 'Form trang chủ lấy từ Forms liên hệ của lamda-extra. Sửa trường, email nhận và tin nhắn thành công trong menu Forms liên hệ.', 'sieu-phong' ); ?></p>
			</div>
			<?php submit_button( __( 'Lưu thay đổi', 'sieu-phong' ) ); ?>
		</form>
		<p><?php echo esc_html__( 'Menu: Giao diện → Menu. Gán Menu chính (header), Menu footer — Về chúng tôi, Menu footer — Sản phẩm.', 'sieu-phong' ); ?></p>
	</div>
	<?php
}

function sp_admin_text( string $key, string $label, string $value ): void {
	?>
	<label class="sp-field">
		<span class="sp-label"><?php echo esc_html( $label ); ?></span>
		<input type="text" class="large-text" name="<?php echo esc_attr( SP_OPTIONS_KEY ); ?>[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>">
	</label>
	<?php
}

/**
 * Fallback header links when no menu is assigned.
 *
 * @return array<int,array{label:string,url:string}>
 */
function sp_fallback_primary_links(): array {
	return array(
		array( 'label' => 'Trang Chủ', 'url' => home_url( '/' ) ),
		array( 'label' => 'Giới Thiệu', 'url' => sp_home_link( '#gioi-thieu' ) ),
		array( 'label' => 'Sản Phẩm', 'url' => sp_home_link( '#san-pham' ) ),
		array( 'label' => 'Thương Hiệu', 'url' => sp_home_link( '#thuong-hieu' ) ),
		array( 'label' => 'Dự Án', 'url' => sp_home_link( '#du-an' ) ),
		array( 'label' => 'Tin Tức', 'url' => sp_home_link( '#tin-tuc' ) ),
		array( 'label' => 'Liên Hệ', 'url' => sp_home_link( '#lien-he' ) ),
	);
}
