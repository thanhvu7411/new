<?php
/**
 * Marketing page helpers — shell + contact form.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KJS_CONTACT_FORM_OPTION = 'kjs_contact_form_id';

/**
 * Render a marketing page body inside desktop + mobile chrome.
 *
 * @param callable $callback Echoes page inner HTML.
 */
function kjs_render_page_shell( callable $callback ): void {
	ob_start();
	$callback();
	$html = ob_get_clean();
	?>
	<div class="kjs-desktop">
		<div class="kjs-post-shell">
			<?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>

	<div class="kjs-mobile">
		<div class="kjs-mobile-shell">
			<?php get_template_part( 'template-parts/mobile', 'header' ); ?>
			<main id="mobile-scroll-area" class="flex-1 overflow-y-auto no-scrollbar">
				<div class="kjs-post-shell kjs-post-shell--mobile px-4 pt-5 pb-6">
					<?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<?php get_template_part( 'template-parts/mobile', 'footer' ); ?>
			</main>
			<?php get_template_part( 'template-parts/mobile', 'overlays' ); ?>
		</div>
	</div>
	<?php
}

/**
 * Contact form ID.
 */
function kjs_get_contact_form_id(): int {
	return absint( get_option( KJS_CONTACT_FORM_OPTION, 0 ) );
}

/**
 * Render contact form shortcode.
 */
function kjs_render_contact_form(): string {
	$form_id = kjs_get_contact_form_id();
	if ( $form_id < 1 ) {
		$form_id = kjs_get_b2b_form_id();
	}
	if ( $form_id < 1 ) {
		return '';
	}
	if ( ! shortcode_exists( 'lamda_form' ) ) {
		return '';
	}
	return do_shortcode( '[lamda_form id="' . $form_id . '"]' );
}

/**
 * Ensure a published contact form exists.
 */
function kjs_ensure_contact_form(): int {
	$existing = kjs_get_contact_form_id();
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
			'post_title'  => 'Liên hệ — Korean Jujube Story',
			'post_name'   => 'lien-he-kjs',
		),
		true
	);
	if ( is_wp_error( $form_id ) || ! $form_id ) {
		return 0;
	}

	$config           = Lamda_Extra_Forms::get_default_form_config();
	$config['fields'] = array(
		array(
			'id'          => 'c_name',
			'type'        => 'text',
			'label'       => 'Họ và tên',
			'name'        => 'hoten',
			'required'    => true,
			'placeholder' => 'Nguyễn Văn A',
		),
		array(
			'id'          => 'c_phone',
			'type'        => 'tel',
			'label'       => 'Số điện thoại / Zalo',
			'name'        => 'phone',
			'required'    => true,
			'placeholder' => '09xx xxx xxx',
		),
		array(
			'id'          => 'c_email',
			'type'        => 'email',
			'label'       => 'Email',
			'name'        => 'email',
			'required'    => false,
			'placeholder' => 'ban@email.com',
		),
		array(
			'id'          => 'c_msg',
			'type'        => 'textarea',
			'label'       => 'Nội dung liên hệ',
			'name'        => 'message',
			'required'    => true,
			'placeholder' => 'Tôi muốn tư vấn sản phẩm / đặt hàng / hợp tác…',
		),
		array(
			'id'    => 'c_submit',
			'type'  => 'submit',
			'label' => 'Gửi liên hệ',
			'name'  => 'submit',
		),
	);
	$config['messages']['success'] = 'Đã nhận liên hệ! Đội ngũ Korean Jujube Story sẽ phản hồi sớm.';
	$config['mail']['subject']     = 'Liên hệ mới từ {hoten}';
	$config['mail']['body']        = "Họ tên: {hoten}\nĐiện thoại: {phone}\nEmail: {email}\n\n{message}";

	Lamda_Extra_Forms::save_form_config( (int) $form_id, $config );
	update_option( KJS_CONTACT_FORM_OPTION, (int) $form_id, false );

	return (int) $form_id;
}

/**
 * Assign marketing templates to known pages (idempotent).
 */
function kjs_assign_marketing_page_templates(): void {
	$map = array(
		've-chung-toi' => 'page-templates/about.php',
		'san-pham'     => 'page-templates/journey.php',
		'hanh-trinh'   => 'page-templates/journey.php',
		'chung-nhan'   => 'page-templates/certifications.php',
		'lien-he'      => 'page-templates/contact.php',
		'hop-tac-b2b'  => 'page-templates/b2b.php',
	);
	foreach ( $map as $slug => $template ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			continue;
		}
		update_post_meta( (int) $page->ID, '_wp_page_template', $template );
	}
}

add_action(
	'after_switch_theme',
	static function (): void {
		kjs_ensure_contact_form();
		kjs_assign_marketing_page_templates();
	}
);
