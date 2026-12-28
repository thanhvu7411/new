<?php
/**
 * Quote form via lamda-extra Forms liên hệ. No hand-coded contact form.
 *
 * Shortcode: [lamda_form id="N"]
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SP_QUOTE_FORM_SLUG = 'yeu-cau-bao-gia-sieu-phong';

/**
 * Published lamda_form posts for the options picker.
 *
 * @return array<int,WP_Post>
 */
function sp_list_lamda_forms(): array {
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

/**
 * Saved quote form ID, or 0.
 */
function sp_get_quote_form_id(): int {
	$id = absint( sp_get_option( 'quote_form_id' ) );
	if ( $id > 0 && 'lamda_form' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) {
		return $id;
	}
	return 0;
}

/**
 * Create the quote form once and store its ID.
 */
function sp_ensure_quote_form(): int {
	$existing = sp_get_quote_form_id();
	if ( $existing > 0 ) {
		sp_require_quote_email( $existing );
		return $existing;
	}

	if ( ! class_exists( 'Lamda_Extra_Forms' ) || ! post_type_exists( 'lamda_form' ) ) {
		return 0;
	}

	$found = get_posts(
		array(
			'post_type'      => 'lamda_form',
			'post_status'    => 'publish',
			'name'           => SP_QUOTE_FORM_SLUG,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( $found ) {
		sp_store_quote_form_id( (int) $found[0] );
		sp_require_quote_email( (int) $found[0] );
		return (int) $found[0];
	}

	$form_id = wp_insert_post(
		array(
			'post_type'   => 'lamda_form',
			'post_status' => 'publish',
			'post_title'  => 'Yêu cầu báo giá — Siêu Phong',
			'post_name'   => SP_QUOTE_FORM_SLUG,
		),
		true
	);
	if ( is_wp_error( $form_id ) || ! $form_id ) {
		return 0;
	}

	$config            = Lamda_Extra_Forms::get_default_form_config();
	$config['fields']  = array(
		array(
			'id'      => 'f_row_name',
			'type'    => 'layout_12_12',
			'columns' => array(
				array(
					array(
						'id'             => 'f_name',
						'type'           => 'text',
						'label'          => 'Họ & tên',
						'name'           => 'hoten',
						'required'       => true,
						'placeholder'    => 'Họ & tên *',
						'label_position' => 'hide',
					),
				),
				array(
					array(
						'id'             => 'f_company',
						'type'           => 'text',
						'label'          => 'Tên công ty',
						'name'           => 'congty',
						'required'       => false,
						'placeholder'    => 'Tên công ty',
						'label_position' => 'hide',
					),
				),
			),
		),
		array(
			'id'             => 'f_email',
			'type'           => 'email',
			'label'          => 'Email',
			'name'           => 'email',
			'required'       => true,
			'placeholder'    => 'Email *',
			'label_position' => 'hide',
		),
		array(
			'id'             => 'f_phone',
			'type'           => 'tel',
			'label'          => 'Số điện thoại',
			'name'           => 'phone',
			'required'       => true,
			'placeholder'    => 'Số điện thoại *',
			'label_position' => 'hide',
		),
		array(
			'id'             => 'f_need',
			'type'           => 'textarea',
			'label'          => 'Nhu cầu',
			'name'           => 'nhucau',
			'required'       => false,
			'placeholder'    => 'Bạn đang có nhu cầu ...',
			'label_position' => 'hide',
		),
		array(
			'id'    => 'f_submit',
			'type'  => 'submit',
			'label' => 'GỬI YÊU CẦU',
			'name'  => 'submit',
		),
	);
	$config['messages'] = array(
		'success'    => 'Đã gửi yêu cầu. Chúng tôi sẽ liên hệ sớm.',
		'error'      => 'Chưa gửi được. Vui lòng thử lại.',
		'validation' => 'Kiểm tra họ tên, số điện thoại và email rồi gửi lại.',
	);
	$to = sp_get_option( 'email' );
	if ( ! is_email( $to ) ) {
		$to = (string) get_option( 'admin_email' );
	}
	$config['mail'] = array(
		'to'       => $to,
		'subject'  => 'Yêu cầu báo giá — Siêu Phong',
		'body'     => "Họ tên: {hoten}\nCông ty: {congty}\nEmail: {email}\nĐiện thoại: {phone}\nNhu cầu:\n{nhucau}\n",
		'from'     => '',
		'reply_to' => '{email}',
	);
	$config['design'] = array(
		'accent'        => '#1c8dc8',
		'bg'            => '#ffffff',
		'bg_opacity'    => 0,
		'backdrop_blur' => 0,
		'border'        => '#ffffff',
		'border_width'  => 0,
		'button'        => '#1c8dc8',
		'input_bg'      => '#ffffff',
		'label'         => '#ffffff',
		'radius'        => 9,
	);

	Lamda_Extra_Forms::save_form_config( (int) $form_id, $config );
	sp_store_quote_form_id( (int) $form_id );

	sp_require_quote_email( (int) $form_id );

	return (int) $form_id;
}
add_action( 'wp_loaded', 'sp_ensure_quote_form' );

/**
 * Existing quote forms were created with email optional. Require it once.
 */
function sp_require_quote_email( int $form_id ): void {
	if ( $form_id < 1 || ! class_exists( 'Lamda_Extra_Forms' ) ) {
		return;
	}
	if ( '1' === (string) get_option( 'sp_quote_email_required_' . $form_id, '' ) ) {
		return;
	}

	$config = Lamda_Extra_Forms::get_form_config( $form_id );
	if ( empty( $config['fields'] ) || ! is_array( $config['fields'] ) ) {
		return;
	}

	$changed = sp_mark_email_required( $config['fields'] );
	if ( isset( $config['messages']['validation'] ) && false !== strpos( (string) $config['messages']['validation'], 'họ tên và số điện thoại' ) ) {
		$config['messages']['validation'] = 'Kiểm tra họ tên, số điện thoại và email rồi gửi lại.';
		$changed                          = true;
	}
	if ( $changed ) {
		Lamda_Extra_Forms::save_form_config( $form_id, $config );
	}
	update_option( 'sp_quote_email_required_' . $form_id, '1', false );
}

/**
 * @param array<int,mixed> $fields Form fields, including layout columns.
 */
function sp_mark_email_required( array &$fields ): bool {
	$changed = false;
	foreach ( $fields as &$field ) {
		if ( ! is_array( $field ) ) {
			continue;
		}
		if ( isset( $field['name'], $field['type'] ) && 'email' === $field['name'] && 'email' === $field['type'] && empty( $field['required'] ) ) {
			$field['required'] = true;
			$changed           = true;
		}
		if ( ! empty( $field['columns'] ) && is_array( $field['columns'] ) ) {
			foreach ( $field['columns'] as &$column ) {
				if ( is_array( $column ) && sp_mark_email_required( $column ) ) {
					$changed = true;
				}
			}
			unset( $column );
		}
	}
	unset( $field );
	return $changed;
}

/**
 * Persist the quote form ID in theme options.
 */
function sp_store_quote_form_id( int $form_id ): void {
	$opts                  = sp_get_options();
	$opts['quote_form_id'] = (string) $form_id;
	update_option( SP_OPTIONS_KEY, $opts );
}

/**
 * Render the lamda-extra quote form.
 */
function sp_render_quote_form(): string {
	$form_id = sp_ensure_quote_form();
	if ( $form_id < 1 || ! shortcode_exists( 'lamda_form' ) ) {
		if ( current_user_can( 'edit_theme_options' ) ) {
			return '<p class="sp-form-missing">Chưa có form báo giá. Bật plugin lamda-extra rồi tạo form trong Forms liên hệ.</p>';
		}
		return '';
	}
	return do_shortcode( '[lamda_form id="' . $form_id . '"]' );
}
