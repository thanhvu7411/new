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
 * Marketing pages: slug → title, template, optional meta seeder.
 *
 * @return array<string,array{title:string,template:string,seed?:callable(int):void}>
 */
function kjs_marketing_pages_map(): array {
	return array(
		've-chung-toi' => array(
			'title'    => 'Về chúng tôi',
			'template' => 'page-templates/about.php',
		),
		'san-pham'     => array(
			'title'    => 'Sản phẩm',
			'template' => 'page-templates/journey.php',
		),
		'hanh-trinh'   => array(
			'title'    => 'Hành trình',
			'template' => 'page-templates/journey.php',
		),
		'chung-nhan'   => array(
			'title'    => 'Chứng nhận',
			'template' => 'page-templates/certifications.php',
		),
		'lien-he'      => array(
			'title'    => 'Liên hệ',
			'template' => 'page-templates/contact.php',
		),
		'hop-tac-b2b'  => array(
			'title'    => 'Hợp tác B2B',
			'template' => 'page-templates/b2b.php',
			'seed'     => 'kjs_seed_b2b_page_meta',
		),
	);
}

/**
 * Seed B2B metabox defaults when page has no saved meta yet.
 */
function kjs_seed_b2b_page_meta( int $post_id ): void {
	$stored = get_post_meta( $post_id, KJS_B2B_META_KEY, true );
	if ( is_array( $stored ) && array_filter( $stored ) ) {
		return;
	}
	update_post_meta( $post_id, KJS_B2B_META_KEY, kjs_b2b_meta_defaults() );
}

/**
 * Create missing marketing pages and assign templates (idempotent).
 */
function kjs_ensure_marketing_pages(): void {
	foreach ( kjs_marketing_pages_map() as $slug => $config ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $page instanceof WP_Post ) {
			$post_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $config['title'],
					'post_name'    => $slug,
					'post_content' => '',
				),
				true
			);
			if ( is_wp_error( $post_id ) || ! $post_id ) {
				continue;
			}
			$page = get_post( (int) $post_id );
		}
		if ( ! $page instanceof WP_Post ) {
			continue;
		}
		$post_id  = (int) $page->ID;
		$current  = (string) get_page_template_slug( $post_id );
		$template = $config['template'];
		if ( $current !== $template ) {
			update_post_meta( $post_id, '_wp_page_template', $template );
		}
		if ( ! empty( $config['seed'] ) && is_callable( $config['seed'] ) ) {
			call_user_func( $config['seed'], $post_id );
		}
	}
}

/**
 * @deprecated 1.10.26 Use kjs_ensure_marketing_pages().
 */
function kjs_assign_marketing_page_templates(): void {
	kjs_ensure_marketing_pages();
}

/**
 * Run theme data upgrades when version bumps (deploy-safe without re-activating theme).
 */
function kjs_maybe_run_theme_upgrades(): void {
	if ( wp_installing() ) {
		return;
	}
	$done = (string) get_option( 'kjs_theme_upgrade_version', '' );
	if ( '' !== $done && version_compare( $done, KJS_THEME_VERSION, '>=' ) ) {
		return;
	}
	kjs_ensure_contact_form();
	if ( function_exists( 'kjs_ensure_b2b_form' ) ) {
		kjs_ensure_b2b_form();
	}
	kjs_ensure_marketing_pages();
	if ( function_exists( 'kjs_import_b2b_stock_images_to_uploads' ) ) {
		kjs_import_b2b_stock_images_to_uploads();
	}
	if ( function_exists( 'kjs_upgrade_cert_document_fields' ) ) {
		kjs_upgrade_cert_document_fields();
	}
	if ( function_exists( 'kjs_upgrade_homepage_hero_cta' ) ) {
		kjs_upgrade_homepage_hero_cta();
	}
	update_option( 'kjs_theme_upgrade_version', KJS_THEME_VERSION, false );
}
add_action( 'init', 'kjs_maybe_run_theme_upgrades', 20 );

add_action(
	'after_switch_theme',
	static function (): void {
		delete_option( 'kjs_theme_upgrade_version' );
		kjs_maybe_run_theme_upgrades();
	}
);
