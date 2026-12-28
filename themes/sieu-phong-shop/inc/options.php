<?php
/**
 * Theme options — menu Tùy chỉnh.
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SPS_OPTIONS_KEY  = 'sps_theme_options';
const SPS_OPTIONS_SLUG = 'sps-tuy-chinh';

/**
 * @return array<string,string>
 */
function sps_default_options(): array {
	return array(
		'logo_id'        => '',
		'brand_small'    => 'Công ty TNHH TM XNK',
		'brand_name'     => 'SIÊU PHONG',
		'slogan'         => 'Thời gian làm việc: 8h Sáng - 5h Chiều',
		'quote_label'    => 'Yêu Cầu Báo Giá',
		'quote_url'      => '#bao-gia',
		'hotline_label'  => 'HOTLINE 24/7',
		'hotline_1'      => '0909 228 350',
		'hotline_2'      => '0909 228 356',
		'showroom'       => '396 Lý Thường Kiệt, Phường Tân Sơn Nhất, TP. HCM',
		'office'         => '415 Vườn Lài, Phường Phú Thọ Hòa, TP. Hồ Chí Minh',
		'branch'         => '324 Phạm Hùng, Phường Hòa Xuân, TP. Đà Nẵng',
		'footer_hotline' => '0909 228 217',
		'email'          => 'sieuphong.ttd@gmail.com',
		'license'        => 'Số giấy phép ĐKKD: 0310968407-001 · Ngày cấp 24/07/2009 · Nơi cấp Sở Kế Hoạch và Đầu Tư TP.HCM',
		'facebook'       => '#',
		'instagram'      => '#',
		'pinterest'      => '#',
		'x'              => '#',
		'threads'        => '#',
		'youtube'        => '#',
		'linkedin'       => '#',
		'privacy_label'  => 'Chính sách bảo mật',
		'privacy_url'    => '#',
		'terms_label'    => 'Điều khoản sử dụng',
		'terms_url'      => '#',
		'quote_form_id'  => '',
		'moit_logo_id'   => '',
		'zalo_list'      => "Lý: 0909 228 373\nChâu: 0909 228 350\nQuỳnh: 0909 228 356\nVân: 0909 228 359\nHải: 0909 228 323\nVõ: 0941 616 198\nH.Anh: 0901 185 785",
	);
}

/**
 * @return array<string,string>
 */
function sps_get_options(): array {
	$stored = get_option( SPS_OPTIONS_KEY, array() );
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	return array_merge( sps_default_options(), array_map( 'strval', $stored ) );
}

function sps_get_option( string $key ): string {
	$opts = sps_get_options();
	return isset( $opts[ $key ] ) ? (string) $opts[ $key ] : '';
}

function sps_logo_url(): string {
	$id = absint( sps_get_option( 'logo_id' ) );
	if ( $id > 0 ) {
		$url = wp_get_attachment_image_url( $id, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	$corporate = sps_image_url( 0, 'gioi-thieu-anh-020-1796013564866-8893887034573683262-g546497577747843' );
	if ( $corporate ) {
		return $corporate;
	}
	return sps_image_url( 0, 'ban-hang-anh-054-1796013564866-8893887034573683262-g546497577747843' );
}

function sps_options_bootstrap(): void {
	add_action( 'admin_menu', 'sps_register_options_page' );
	add_action( 'admin_init', 'sps_register_options_settings' );
	add_action( 'admin_enqueue_scripts', 'sps_enqueue_options_assets' );
}
add_action( 'after_setup_theme', 'sps_options_bootstrap', 20 );

function sps_register_options_page(): void {
	add_menu_page(
		__( 'Tùy chỉnh', 'sieu-phong-shop' ),
		__( 'Tùy chỉnh', 'sieu-phong-shop' ),
		'edit_theme_options',
		SPS_OPTIONS_SLUG,
		'sps_render_options_page',
		'dashicons-admin-customizer',
		3
	);
}

function sps_register_options_settings(): void {
	register_setting(
		'sps_theme_options_group',
		SPS_OPTIONS_KEY,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'sps_sanitize_options',
			'default'           => sps_default_options(),
		)
	);
}

/**
 * @param mixed $input Raw POST.
 * @return array<string,string>
 */
function sps_sanitize_options( $input ): array {
	$defaults = sps_default_options();
	$input    = is_array( $input ) ? $input : array();
	$out      = array();
	foreach ( $defaults as $key => $default ) {
		$raw = isset( $input[ $key ] ) ? (string) $input[ $key ] : $default;
		if ( 'logo_id' === $key || 'quote_form_id' === $key || 'moit_logo_id' === $key ) {
			$out[ $key ] = (string) absint( $raw );
		} elseif ( 'email' === $key ) {
			$out[ $key ] = sanitize_email( $raw );
		} elseif ( in_array( $key, array( 'quote_url', 'privacy_url', 'terms_url', 'facebook', 'instagram', 'pinterest', 'x', 'threads', 'youtube', 'linkedin' ), true ) ) {
			$out[ $key ] = sps_sanitize_link( $raw );
		} else {
			$out[ $key ] = ( 'zalo_list' === $key ) ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
		}
	}
	return $out;
}

function sps_enqueue_options_assets( string $hook ): void {
	if ( 'toplevel_page_' . SPS_OPTIONS_SLUG !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'sps-admin', SPS_THEME_URI . '/assets/css/admin.css', array(), SPS_THEME_VERSION );
	wp_enqueue_script( 'sps-admin', SPS_THEME_URI . '/assets/js/admin.js', array( 'jquery' ), SPS_THEME_VERSION, true );
}

function sps_render_options_page(): void {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$opts = sps_get_options();
	$logo = sps_logo_url();
	?>
	<div class="wrap sp-admin-wrap">
		<h1><?php echo esc_html__( 'Tùy chỉnh', 'sieu-phong-shop' ); ?></h1>
		<p>Thông tin chung hiện trên header và footer. Ảnh lấy từ Thư viện Media. Nội dung trang chủ sửa ở trang Trang chủ.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'sps_theme_options_group' ); ?>
			<div class="sp-admin-card">
				<h2>Thông tin chung</h2>
				<div class="sp-field" data-sp-image-field>
					<span class="sp-label">Logo</span>
					<input type="hidden" name="<?php echo esc_attr( SPS_OPTIONS_KEY ); ?>[logo_id]" value="<?php echo esc_attr( $opts['logo_id'] ); ?>" data-sp-image-id>
					<div class="sp-image-preview" data-sp-image-preview>
						<?php if ( $logo ) : ?><img src="<?php echo esc_url( $logo ); ?>" alt=""><?php endif; ?>
					</div>
					<button type="button" class="button" data-sp-image-pick>Chọn ảnh</button>
					<button type="button" class="button-link" data-sp-image-clear>Ảnh mặc định</button>
				</div>
				<?php
				$moit_id  = absint( $opts['moit_logo_id'] );
				$moit_url = $moit_id ? wp_get_attachment_image_url( $moit_id, 'medium' ) : '';
				?>
				<div class="sp-field" data-sp-image-field data-sp-image-optional>
					<span class="sp-label">Logo đã thông báo Bộ Công Thương</span>
					<input type="hidden" name="<?php echo esc_attr( SPS_OPTIONS_KEY ); ?>[moit_logo_id]" value="<?php echo esc_attr( $opts['moit_logo_id'] ); ?>" data-sp-image-id>
					<div class="sp-image-preview" data-sp-image-preview>
						<?php if ( $moit_url ) : ?><img src="<?php echo esc_url( $moit_url ); ?>" alt=""><?php endif; ?>
					</div>
					<button type="button" class="button" data-sp-image-pick>Chọn ảnh</button>
					<button type="button" class="button-link" data-sp-image-clear>Bỏ ảnh</button>
				</div>
				<?php
				$fields = array(
					'brand_small'    => 'Dòng nhỏ logo',
					'brand_name'     => 'Tên thương hiệu',
					'slogan'         => 'Giờ mở cửa',
					'quote_label'    => 'Nút báo giá',
					'quote_url'      => 'Link báo giá',
					'hotline_label'  => 'Nhãn hotline',
					'hotline_1'      => 'Hotline 1',
					'hotline_2'      => 'Hotline 2',
					'showroom'       => 'Showroom',
					'office'         => 'Trụ sở',
					'branch'         => 'Chi nhánh',
					'footer_hotline' => 'Hotline footer',
					'email'          => 'Email',
					'zalo_list'      => 'Zalo sale (mỗi dòng một số)',
					'license'        => 'Giấy phép',
					'facebook'       => 'Facebook',
					'instagram'      => 'Instagram',
					'pinterest'      => 'Pinterest',
					'x'              => 'X',
					'threads'        => 'Threads',
					'youtube'        => 'YouTube',
					'linkedin'       => 'LinkedIn',
					'privacy_label'  => 'Nhãn bảo mật',
					'privacy_url'    => 'Link bảo mật',
					'terms_label'    => 'Nhãn điều khoản',
					'terms_url'      => 'Link điều khoản',
				);
				foreach ( $fields as $key => $label ) {
					if ( 'zalo_list' === $key ) {
						printf(
							'<label class="sp-field"><span class="sp-label">%1$s</span><textarea class="large-text" rows="7" name="%2$s[%3$s]">%4$s</textarea></label>',
							esc_html( $label ),
							esc_attr( SPS_OPTIONS_KEY ),
							esc_attr( $key ),
							esc_textarea( $opts[ $key ] )
						);
						continue;
					}
					printf(
						'<label class="sp-field"><span class="sp-label">%1$s</span><input type="text" class="large-text" name="%2$s[%3$s]" value="%4$s"></label>',
						esc_html( $label ),
						esc_attr( SPS_OPTIONS_KEY ),
						esc_attr( $key ),
						esc_attr( $opts[ $key ] )
					);
				}
				?>
			</div>
			<?php submit_button( 'Lưu thay đổi' ); ?>
		</form>
	</div>
	<?php
}
