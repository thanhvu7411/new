<?php
/**
 * lamda-extra form helpers — do not hand-code contact forms.
 *
 * Shortcode: [lamda_form id="N"]
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Option key storing the B2B lamda_form post ID.
 */
const KJS_B2B_FORM_OPTION = 'kjs_b2b_form_id';

/**
 * Get B2B form ID (0 if missing).
 */
function kjs_get_b2b_form_id(): int {
	return absint( get_option( KJS_B2B_FORM_OPTION, 0 ) );
}

/**
 * Render B2B partnership form via lamda-extra shortcode.
 */
/**
 * Render a lamda_form shortcode by post ID (0 = default B2B form).
 */
function kjs_render_lamda_form_by_id( int $form_id ): string {
	if ( $form_id < 1 ) {
		return kjs_render_b2b_form();
	}
	if ( ! get_post( $form_id ) || 'lamda_form' !== get_post_type( $form_id ) ) {
		return kjs_render_b2b_form();
	}
	if ( ! shortcode_exists( 'lamda_form' ) ) {
		if ( current_user_can( 'edit_theme_options' ) ) {
			return '<p class="text-sm text-burgundy">' . esc_html__( 'Plugin lamda-extra chưa bật — shortcode [lamda_form] không khả dụng.', 'korean-jujube-story' ) . '</p>';
		}
		return '';
	}
	return do_shortcode( '[lamda_form id="' . $form_id . '"]' );
}

function kjs_render_b2b_form(): string {
	$form_id = kjs_get_b2b_form_id();

	if ( $form_id < 1 ) {
		if ( current_user_can( 'edit_theme_options' ) ) {
			return '<p class="text-sm text-burgundy">' . esc_html__( 'Chưa gán form B2B. Tạo form lamda-extra rồi lưu ID vào option kjs_b2b_form_id.', 'korean-jujube-story' ) . '</p>';
		}
		return '';
	}

	if ( ! shortcode_exists( 'lamda_form' ) ) {
		if ( current_user_can( 'edit_theme_options' ) ) {
			return '<p class="text-sm text-burgundy">' . esc_html__( 'Plugin lamda-extra chưa bật — shortcode [lamda_form] không khả dụng.', 'korean-jujube-story' ) . '</p>';
		}
		return '';
	}

	return do_shortcode( '[lamda_form id="' . $form_id . '"]' );
}

/**
 * Ensure a published B2B form exists and option is set.
 * Safe to call repeatedly (idempotent).
 *
 * @return int Form post ID.
 */
function kjs_ensure_b2b_form(): int {
	$existing = kjs_get_b2b_form_id();
	if ( $existing > 0 && get_post( $existing ) && 'lamda_form' === get_post_type( $existing ) ) {
		return $existing;
	}

	if ( ! class_exists( 'Lamda_Extra_Forms' ) ) {
		return 0;
	}

	$form_id = wp_insert_post(
		array(
			'post_type'   => 'lamda_form',
			'post_status' => 'publish',
			'post_title'  => 'Hợp tác B2B — Korean Jujube Story',
			'post_name'   => 'hop-tac-b2b-kjs',
		),
		true
	);

	if ( is_wp_error( $form_id ) || ! $form_id ) {
		return 0;
	}

	$config = Lamda_Extra_Forms::get_default_form_config();
	$config['fields'] = array(
		array(
			'id'          => 'f_type',
			'type'        => 'hidden',
			'label'       => 'Loại hợp tác',
			'name'        => 'loai_hop_tac',
			'required'    => false,
			'default'     => '',
		),
		array(
			'id'          => 'f_name',
			'type'        => 'text',
			'label'       => 'Họ và tên',
			'name'        => 'hoten',
			'required'    => true,
			'placeholder' => 'Nguyễn Văn A',
		),
		array(
			'id'          => 'f_phone',
			'type'        => 'tel',
			'label'       => 'Số điện thoại',
			'name'        => 'phone',
			'required'    => true,
			'placeholder' => '09xx xxx xxx',
		),
		array(
			'id'          => 'f_company',
			'type'        => 'text',
			'label'       => 'Tên doanh nghiệp',
			'name'        => 'company',
			'required'    => false,
			'placeholder' => 'Công ty / cửa hàng của bạn',
		),
		array(
			'id'          => 'f_msg',
			'type'        => 'textarea',
			'label'       => 'Nội dung yêu cầu',
			'name'        => 'message',
			'required'    => false,
			'placeholder' => 'Mô tả nhu cầu hợp tác, sản lượng hoặc thời gian cần hàng…',
		),
		array(
			'id'    => 'f_submit',
			'type'  => 'submit',
			'label' => 'Gửi yêu cầu hợp tác ngay',
			'name'  => 'submit',
		),
	);
	$config['messages']['success'] = 'Đã gửi thông tin hợp tác B2B! Bộ phận kinh doanh 2N VINA sẽ phản hồi sớm.';
	$config['mail']['subject']     = 'Yêu cầu B2B mới từ {hoten}';
	$config['mail']['body']        = "Loại hợp tác: {loai_hop_tac}\nHọ tên: {hoten}\nĐiện thoại: {phone}\nDoanh nghiệp: {company}\n\n{message}";

	Lamda_Extra_Forms::save_form_config( (int) $form_id, $config );
	update_option( KJS_B2B_FORM_OPTION, (int) $form_id, false );

	return (int) $form_id;
}

/**
 * After theme switch: create B2B form if lamda-extra is available.
 */
function kjs_after_switch_theme(): void {
	kjs_ensure_b2b_form();
}
add_action( 'after_switch_theme', 'kjs_after_switch_theme' );
