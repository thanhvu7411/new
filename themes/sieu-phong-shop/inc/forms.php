<?php
/**
 * Consult form via lamda-extra. No hand-coded form.
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SPS_QUOTE_FORM_SLUG = 'lien-he-tu-van-sieu-phong-shop';

/**
 * @return array<int,WP_Post>
 */
function sps_list_lamda_forms(): array {
	if ( ! post_type_exists( 'lamda_form' ) ) {
		return array();
	}
	$forms = get_posts(
		array(
			'post_type'      => 'lamda_form',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	return is_array( $forms ) ? $forms : array();
}

function sps_render_lamda_form( int $form_id ): string {
	if ( $form_id > 0 && 'lamda_form' === get_post_type( $form_id ) && 'publish' === get_post_status( $form_id ) && shortcode_exists( 'lamda_form' ) ) {
		return do_shortcode( '[lamda_form id="' . $form_id . '"]' );
	}
	return sps_render_quote_form();
}

function sps_get_quote_form_id(): int {
	$id = absint( sps_get_option( 'quote_form_id' ) );
	if ( $id > 0 && 'lamda_form' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) {
		return $id;
	}
	return 0;
}

function sps_store_quote_form_id( int $form_id ): void {
	$opts                  = sps_get_options();
	$opts['quote_form_id'] = (string) $form_id;
	update_option( SPS_OPTIONS_KEY, $opts );
}

function sps_ensure_quote_form(): int {
	$existing = sps_get_quote_form_id();
	if ( $existing > 0 ) {
		return $existing;
	}
	if ( ! class_exists( 'Lamda_Extra_Forms' ) || ! post_type_exists( 'lamda_form' ) ) {
		return 0;
	}
	$found = get_posts(
		array(
			'post_type'      => 'lamda_form',
			'post_status'    => 'publish',
			'name'           => SPS_QUOTE_FORM_SLUG,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( $found ) {
		sps_store_quote_form_id( (int) $found[0] );
		return (int) $found[0];
	}
	$form_id = wp_insert_post(
		array(
			'post_type'   => 'lamda_form',
			'post_status' => 'publish',
			'post_title'  => 'Liên hệ tư vấn — Siêu Phong Shop',
			'post_name'   => SPS_QUOTE_FORM_SLUG,
		),
		true
	);
	if ( is_wp_error( $form_id ) || ! $form_id ) {
		return 0;
	}
	$config           = Lamda_Extra_Forms::get_default_form_config();
	$config['fields'] = array(
		array(
			'id'      => 'f_row',
			'type'    => 'layout_12_12',
			'columns' => array(
				array(
					array(
						'id'             => 'f_name',
						'type'           => 'text',
						'label'          => 'Họ tên',
						'name'           => 'hoten',
						'required'       => true,
						'placeholder'    => 'Họ tên',
						'label_position' => 'hide',
					),
				),
				array(
					array(
						'id'             => 'f_phone',
						'type'           => 'tel',
						'label'          => 'Số điện thoại',
						'name'           => 'phone',
						'required'       => true,
						'placeholder'    => 'Số điện thoại',
						'label_position' => 'hide',
					),
				),
			),
		),
		array(
			'id'    => 'f_submit',
			'type'  => 'submit',
			'label' => 'Liên Hệ Ngay',
			'name'  => 'submit',
		),
	);
	$config['messages'] = array(
		'success'    => 'Đã gửi thông tin. Chúng tôi sẽ liên hệ sớm.',
		'error'      => 'Chưa gửi được. Vui lòng thử lại.',
		'validation' => 'Kiểm tra họ tên và số điện thoại rồi gửi lại.',
	);
	$to = sps_get_option( 'email' );
	if ( ! is_email( $to ) ) {
		$to = (string) get_option( 'admin_email' );
	}
	$config['mail'] = array(
		'to'       => $to,
		'subject'  => 'Liên hệ tư vấn — Siêu Phong Shop',
		'body'     => "Họ tên: {hoten}\nĐiện thoại: {phone}\n",
		'from'     => '',
		'reply_to' => '',
	);
	$config['design'] = array(
		'accent'        => '#0b9ddf',
		'bg'            => '#2b2b2b',
		'bg_opacity'    => 0,
		'backdrop_blur' => 0,
		'border'        => '#2b2b2b',
		'border_width'  => 0,
		'button'        => '#0b9ddf',
		'input_bg'      => '#3a3a3a',
		'label'         => '#ffffff',
		'radius'        => 8,
	);
	Lamda_Extra_Forms::save_form_config( (int) $form_id, $config );
	sps_store_quote_form_id( (int) $form_id );
	return (int) $form_id;
}
add_action( 'wp_loaded', 'sps_ensure_quote_form' );

function sps_render_quote_form(): string {
	$form_id = sps_ensure_quote_form();
	if ( $form_id < 1 || ! shortcode_exists( 'lamda_form' ) ) {
		if ( current_user_can( 'edit_theme_options' ) ) {
			return '<p class="sps-form-missing">Chưa có form liên hệ. Bật plugin lamda-extra rồi tạo form trong Forms liên hệ.</p>';
		}
		return '';
	}
	return do_shortcode( '[lamda_form id="' . $form_id . '"]' );
}
