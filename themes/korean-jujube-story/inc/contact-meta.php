<?php
/**
 * Contact page editable fields (map HTML + form picker).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KJS_CONTACT_META_KEY = '_kjs_contact';

/**
 * @return array<string,mixed>
 */
function kjs_contact_meta_defaults(): array {
	return array(
		'map_html'     => '',
		'form_id'      => 0,
		'form_title'   => 'Gửi tin nhắn',
		'form_intro'   => 'Điền form bên dưới — chúng tôi sẽ phản hồi trong giờ làm việc.',
		'map_link_text'=> 'Mở trên Google Maps',
	);
}

/**
 * @param int|null $post_id Page ID.
 * @return array<string,mixed>
 */
function kjs_get_contact_meta( ?int $post_id = null ): array {
	if ( null === $post_id ) {
		$post_id = (int) get_queried_object_id();
	}
	if ( $post_id < 1 && is_page() ) {
		$post_id = (int) get_the_ID();
	}
	$stored = $post_id > 0 ? get_post_meta( $post_id, KJS_CONTACT_META_KEY, true ) : array();
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	$out               = array_merge( kjs_contact_meta_defaults(), $stored );
	$out['form_id']    = absint( $out['form_id'] ?? 0 );
	$out['map_html']   = (string) ( $out['map_html'] ?? '' );
	$out['form_title'] = (string) ( $out['form_title'] ?? '' );
	$out['form_intro'] = (string) ( $out['form_intro'] ?? '' );
	$out['map_link_text'] = (string) ( $out['map_link_text'] ?? '' );
	return $out;
}

/**
 * Allowed HTML for map embed field.
 *
 * @return array<string,array<string,bool>>
 */
function kjs_contact_map_allowed_html(): array {
	$allowed = wp_kses_allowed_html( 'post' );
	$allowed['iframe'] = array(
		'src'             => true,
		'width'           => true,
		'height'          => true,
		'style'           => true,
		'class'           => true,
		'id'              => true,
		'title'           => true,
		'loading'         => true,
		'referrerpolicy'  => true,
		'allowfullscreen' => true,
		'allow'           => true,
		'frameborder'     => true,
		'scrolling'       => true,
		'aria-label'      => true,
		'aria-hidden'     => true,
	);
	$allowed['div'] = array_merge(
		isset( $allowed['div'] ) && is_array( $allowed['div'] ) ? $allowed['div'] : array(),
		array(
			'style' => true,
			'class' => true,
			'id'    => true,
		)
	);
	return $allowed;
}

/**
 * Sanitize map embed HTML.
 */
function kjs_sanitize_contact_map_html( string $html ): string {
	$html = trim( $html );
	if ( '' === $html ) {
		return '';
	}
	return wp_kses( $html, kjs_contact_map_allowed_html() );
}

/**
 * Published lamda_form posts for the picker.
 *
 * @return WP_Post[]
 */
function kjs_contact_available_forms(): array {
	$posts = get_posts(
		array(
			'post_type'      => 'lamda_form',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	return is_array( $posts ) ? $posts : array();
}

/**
 * Render form for the contact page (page meta overrides theme default).
 */
function kjs_render_contact_page_form( ?int $post_id = null ): string {
	$meta    = kjs_get_contact_meta( $post_id );
	$form_id = absint( $meta['form_id'] );
	if ( $form_id < 1 ) {
		return kjs_render_contact_form();
	}
	if ( ! get_post( $form_id ) || 'lamda_form' !== get_post_type( $form_id ) ) {
		return kjs_render_contact_form();
	}
	if ( ! shortcode_exists( 'lamda_form' ) ) {
		return '';
	}
	return do_shortcode( '[lamda_form id="' . $form_id . '"]' );
}

/**
 * Render map block: custom HTML or default iframe.
 *
 * @param array<string,mixed> $meta Contact meta.
 * @param string              $fallback_src Default iframe src.
 */
function kjs_render_contact_map( array $meta, string $fallback_src ): void {
	$map_html = trim( (string) ( $meta['map_html'] ?? '' ) );
	?>
	<div class="kjs-contact-map">
		<?php if ( $map_html ) : ?>
			<?php echo kjs_sanitize_contact_map_html( $map_html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php else : ?>
			<iframe
				src="<?php echo esc_url( $fallback_src ); ?>"
				title="<?php echo esc_attr__( 'Bản đồ liên hệ', 'korean-jujube-story' ); ?>"
				loading="lazy"
				referrerpolicy="no-referrer-when-downgrade"
				allowfullscreen
			></iframe>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * @param WP_Post|null $post Post.
 */
function kjs_is_contact_edit_screen( $post = null ): bool {
	if ( ! $post instanceof WP_Post ) {
		global $post;
	}
	if ( ! $post instanceof WP_Post || 'page' !== $post->post_type ) {
		return false;
	}
	return 'page-templates/contact.php' === get_page_template_slug( $post->ID );
}

/**
 * Register metabox.
 */
function kjs_register_contact_metabox(): void {
	$post = get_post();
	if ( ! $post instanceof WP_Post || ! kjs_is_contact_edit_screen( $post ) ) {
		return;
	}

	add_meta_box(
		'kjs_contact_fields',
		__( 'Nội dung trang Liên hệ', 'korean-jujube-story' ),
		'kjs_render_contact_metabox',
		'page',
		'normal',
		'high',
		array(
			'__block_editor_compatible_meta_box' => true,
		)
	);
}
add_action( 'add_meta_boxes_page', 'kjs_register_contact_metabox' );

/**
 * @param string[] $classes Classes.
 * @return string[]
 */
function kjs_contact_metabox_classes( array $classes ): array {
	return array_values( array_diff( $classes, array( 'closed' ) ) );
}
add_filter( 'postbox_classes_page_kjs_contact_fields', 'kjs_contact_metabox_classes' );

/**
 * @param WP_Post $post Post.
 */
function kjs_render_contact_metabox( $post ): void {
	$m     = kjs_get_contact_meta( (int) $post->ID );
	$forms = kjs_contact_available_forms();
	$default_form_id = function_exists( 'kjs_get_contact_form_id' ) ? kjs_get_contact_form_id() : 0;
	wp_nonce_field( 'kjs_contact_meta_save', 'kjs_contact_meta_nonce' );
	?>
	<div class="kjs-home-meta" data-kjs-contact-meta>
		<p class="kjs-home-meta__intro description"><?php echo esc_html__( 'Dán mã HTML embed bản đồ (Google Maps / OpenStreetMap…) và chọn form lamda-extra hiển thị bên phải.', 'korean-jujube-story' ); ?></p>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">01</span><h3><?php echo esc_html__( 'Bản đồ', 'korean-jujube-story' ); ?></h3></header>
			<p class="kjs-home-field">
				<label for="kjs_contact_map_html"><?php echo esc_html__( 'Mã HTML bản đồ (iframe)', 'korean-jujube-story' ); ?></label>
				<textarea class="widefat code" rows="8" id="kjs_contact_map_html" name="kjs_contact[map_html]" placeholder="<?php echo esc_attr( '<iframe src="https://www.google.com/maps/embed?…" …></iframe>' ); ?>"><?php echo esc_textarea( (string) $m['map_html'] ); ?></textarea>
			</p>
			<p class="description" style="margin-top:0"><?php echo esc_html__( 'Để trống = dùng bản đồ mặc định theo địa chỉ trong Cài đặt theme.', 'korean-jujube-story' ); ?></p>
			<p class="kjs-home-field">
				<label for="kjs_contact_map_link_text"><?php echo esc_html__( 'Nhãn link mở Google Maps', 'korean-jujube-story' ); ?></label>
				<input type="text" class="widefat" id="kjs_contact_map_link_text" name="kjs_contact[map_link_text]" value="<?php echo esc_attr( (string) $m['map_link_text'] ); ?>">
			</p>
		</section>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">02</span><h3><?php echo esc_html__( 'Form liên hệ', 'korean-jujube-story' ); ?></h3></header>
			<p class="kjs-home-field">
				<label for="kjs_contact_form_id"><?php echo esc_html__( 'Chọn form (lamda-extra)', 'korean-jujube-story' ); ?></label>
				<select class="widefat" id="kjs_contact_form_id" name="kjs_contact[form_id]">
					<option value="0"><?php echo esc_html__( '— Mặc định theme —', 'korean-jujube-story' ); ?><?php echo $default_form_id ? ' (#' . (int) $default_form_id . ')' : ''; ?></option>
					<?php foreach ( $forms as $form ) : ?>
						<option value="<?php echo (int) $form->ID; ?>" <?php selected( (int) $m['form_id'], (int) $form->ID ); ?>>
							<?php echo esc_html( get_the_title( $form ) . ' (#' . (int) $form->ID . ')' ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</p>
			<?php if ( ! $forms ) : ?>
				<p class="description"><?php echo esc_html__( 'Chưa có form lamda_form nào. Tạo form trong lamda-extra rồi quay lại chọn.', 'korean-jujube-story' ); ?></p>
			<?php endif; ?>
			<p class="kjs-home-field">
				<label for="kjs_contact_form_title"><?php echo esc_html__( 'Tiêu đề khối form', 'korean-jujube-story' ); ?></label>
				<input type="text" class="widefat" id="kjs_contact_form_title" name="kjs_contact[form_title]" value="<?php echo esc_attr( (string) $m['form_title'] ); ?>">
			</p>
			<p class="kjs-home-field">
				<label for="kjs_contact_form_intro"><?php echo esc_html__( 'Mô tả ngắn trên form', 'korean-jujube-story' ); ?></label>
				<textarea class="widefat" rows="2" id="kjs_contact_form_intro" name="kjs_contact[form_intro]"><?php echo esc_textarea( (string) $m['form_intro'] ); ?></textarea>
			</p>
		</section>
	</div>
	<?php
}

/**
 * @param int $post_id Post ID.
 */
function kjs_save_contact_meta( int $post_id ): void {
	if ( ! isset( $_POST['kjs_contact_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kjs_contact_meta_nonce'] ) ), 'kjs_contact_meta_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( 'page' !== get_post_type( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['kjs_contact'] ) || ! is_array( $_POST['kjs_contact'] ) ) {
		return;
	}

	$raw = wp_unslash( $_POST['kjs_contact'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$out = array(
		'map_html'      => isset( $raw['map_html'] ) ? kjs_sanitize_contact_map_html( (string) $raw['map_html'] ) : '',
		'form_id'       => isset( $raw['form_id'] ) ? absint( $raw['form_id'] ) : 0,
		'form_title'    => isset( $raw['form_title'] ) ? sanitize_text_field( (string) $raw['form_title'] ) : '',
		'form_intro'    => isset( $raw['form_intro'] ) ? sanitize_textarea_field( (string) $raw['form_intro'] ) : '',
		'map_link_text' => isset( $raw['map_link_text'] ) ? sanitize_text_field( (string) $raw['map_link_text'] ) : '',
	);
	update_post_meta( $post_id, KJS_CONTACT_META_KEY, $out );
}
add_action( 'save_post_page', 'kjs_save_contact_meta' );
