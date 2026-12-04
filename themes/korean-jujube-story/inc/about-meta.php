<?php
/**
 * About page editable fields (metabox on "Về chúng tôi" template).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KJS_ABOUT_META_KEY = '_kjs_about';

/**
 * Default About page content.
 *
 * @return array<string,mixed>
 */
function kjs_about_meta_defaults(): array {
	return array(
		'letter_eyebrow'    => 'Thư ngỏ',
		'letter_title'      => 'Kính gửi Quý khách hàng và Đối tác',
		'letter_body'       => "Korean Jujube Story được hình thành từ mong muốn mang táo đỏ Hàn Quốc chính gốc về Việt Nam theo đúng tinh thần minh bạch: kết nối trực tiếp với nhà vườn tại Boeun, nhập khẩu chính ngạch và công khai hồ sơ chất lượng trên từng lô hàng.\n\nChúng tôi tin rằng nông sản ngon phải đi cùng trách nhiệm — từ vườn táo tự nhiên đến nhà máy sản xuất, đóng gói và phân phối. Mỗi sản phẩm đến tay Quý khách đều mang theo câu chuyện nguồn gốc rõ ràng và cam kết đồng hành lâu dài.",
		'letter_signoff'    => 'Trân trọng cảm ơn,',
		'letter_signature'  => 'Ban lãnh đạo Korean Jujube Story',
		'letter_company'    => '',
		'orchard_image_id'  => 0,
		'orchard_caption'   => 'Vườn táo tự nhiên tại Boeun, Chungbuk',
		'orchard_alt'       => 'Vườn táo đỏ tự nhiên tại Hàn Quốc',
		'factory_image_id'  => 0,
		'factory_caption'   => 'Nhà máy sản xuất & hoàn thiện sản phẩm',
		'factory_alt'       => 'Nhà máy sản xuất và đóng gói',
	);
}

/**
 * @param int|null $post_id Page ID.
 * @return array<string,mixed>
 */
function kjs_get_about_meta( ?int $post_id = null ): array {
	if ( null === $post_id ) {
		$post_id = (int) get_queried_object_id();
	}
	if ( $post_id < 1 && is_page() ) {
		$post_id = (int) get_the_ID();
	}
	$stored = $post_id > 0 ? get_post_meta( $post_id, KJS_ABOUT_META_KEY, true ) : array();
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	$defaults = kjs_about_meta_defaults();
	$out      = array_merge( $defaults, $stored );
	$out['orchard_image_id'] = absint( $out['orchard_image_id'] ?? 0 );
	$out['factory_image_id'] = absint( $out['factory_image_id'] ?? 0 );
	return $out;
}

/**
 * @param string $key Meta key.
 * @param mixed  $default Fallback.
 * @return mixed
 */
function kjs_about( string $key, $default = '' ) {
	$meta = kjs_get_about_meta();
	return array_key_exists( $key, $meta ) ? $meta[ $key ] : $default;
}

/**
 * Attachment URL helper for About images.
 */
function kjs_about_img_url( $id, string $size = 'large', string $fallback = '' ): string {
	$id = absint( $id );
	if ( $id > 0 ) {
		$url = wp_get_attachment_image_url( $id, $size );
		if ( is_string( $url ) && $url ) {
			return $url;
		}
	}
	return $fallback;
}

/**
 * Whether current admin screen is the About page editor.
 *
 * @param WP_Post|null $post Post.
 */
function kjs_is_about_edit_screen( $post = null ): bool {
	if ( ! $post instanceof WP_Post ) {
		global $post;
	}
	if ( ! $post instanceof WP_Post || 'page' !== $post->post_type ) {
		return false;
	}
	return 'page-templates/about.php' === get_page_template_slug( $post->ID );
}

/**
 * Register classic metabox on About page.
 */
function kjs_register_about_metabox(): void {
	$post = get_post();
	if ( ! $post instanceof WP_Post || ! kjs_is_about_edit_screen( $post ) ) {
		return;
	}

	add_meta_box(
		'kjs_about_fields',
		__( 'Nội dung Về chúng tôi', 'korean-jujube-story' ),
		'kjs_render_about_metabox',
		'page',
		'normal',
		'high',
		array(
			'__block_editor_compatible_meta_box' => true,
		)
	);
}
add_action( 'add_meta_boxes_page', 'kjs_register_about_metabox' );

/**
 * Keep metabox expanded.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function kjs_about_metabox_classes( array $classes ): array {
	return array_values( array_diff( $classes, array( 'closed' ) ) );
}
add_filter( 'postbox_classes_page_kjs_about_fields', 'kjs_about_metabox_classes' );

/**
 * @param WP_Post $post Post.
 */
function kjs_render_about_metabox( $post ): void {
	$m = kjs_get_about_meta( (int) $post->ID );
	wp_nonce_field( 'kjs_about_meta_save', 'kjs_about_meta_nonce' );
	?>
	<div class="kjs-home-meta" data-kjs-about-meta>
		<p class="kjs-home-meta__intro description"><?php echo esc_html__( 'Trang chỉ gồm thư ngỏ canh giữa và hai hình ảnh (vườn táo / nhà máy). Bấm Cập nhật để lưu.', 'korean-jujube-story' ); ?></p>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">01</span><h3><?php echo esc_html__( 'Thư ngỏ (canh giữa)', 'korean-jujube-story' ); ?></h3></header>
			<div class="kjs-home-sec__intro">
				<?php
				kjs_about_field_text( 'letter_eyebrow', (string) $m['letter_eyebrow'], __( 'Eyebrow', 'korean-jujube-story' ) );
				kjs_about_field_text( 'letter_title', (string) $m['letter_title'], __( 'Tiêu đề thư', 'korean-jujube-story' ) );
				kjs_about_field_textarea( 'letter_body', (string) $m['letter_body'], __( 'Nội dung thư', 'korean-jujube-story' ), 8 );
				kjs_about_field_text( 'letter_signoff', (string) $m['letter_signoff'], __( 'Dòng kết thư', 'korean-jujube-story' ) );
				kjs_about_field_text( 'letter_signature', (string) $m['letter_signature'], __( 'Chữ ký / chức danh', 'korean-jujube-story' ) );
				kjs_about_field_text( 'letter_company', (string) $m['letter_company'], __( 'Tên công ty (để trống = lấy từ Cài đặt theme)', 'korean-jujube-story' ) );
				?>
			</div>
		</section>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">02</span><h3><?php echo esc_html__( 'Hình ảnh', 'korean-jujube-story' ); ?></h3></header>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--2">
				<div class="kjs-home-col kjs-home-col--visual">
					<p class="kjs-home-col__label"><?php echo esc_html__( 'Vườn táo tự nhiên', 'korean-jujube-story' ); ?></p>
					<?php
					kjs_about_field_image( 'orchard_image_id', (int) $m['orchard_image_id'], __( 'Ảnh vườn táo', 'korean-jujube-story' ) );
					kjs_about_field_text( 'orchard_caption', (string) $m['orchard_caption'], __( 'Chú thích', 'korean-jujube-story' ) );
					kjs_about_field_text( 'orchard_alt', (string) $m['orchard_alt'], __( 'Alt ảnh', 'korean-jujube-story' ) );
					?>
				</div>
				<div class="kjs-home-col kjs-home-col--visual">
					<p class="kjs-home-col__label"><?php echo esc_html__( 'Nhà máy sản xuất', 'korean-jujube-story' ); ?></p>
					<?php
					kjs_about_field_image( 'factory_image_id', (int) $m['factory_image_id'], __( 'Ảnh nhà máy', 'korean-jujube-story' ) );
					kjs_about_field_text( 'factory_caption', (string) $m['factory_caption'], __( 'Chú thích', 'korean-jujube-story' ) );
					kjs_about_field_text( 'factory_alt', (string) $m['factory_alt'], __( 'Alt ảnh', 'korean-jujube-story' ) );
					?>
				</div>
			</div>
		</section>
	</div>
	<?php
}

/**
 * @param string $key   Field key.
 * @param string $value Value.
 * @param string $label Label.
 */
function kjs_about_field_text( string $key, string $value, string $label ): void {
	?>
	<p class="kjs-home-field">
		<label for="kjs_about_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<input type="text" class="widefat" id="kjs_about_<?php echo esc_attr( $key ); ?>" name="kjs_about[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>">
	</p>
	<?php
}

/**
 * @param string $key   Field key.
 * @param string $value Value.
 * @param string $label Label.
 * @param int    $rows  Rows.
 */
function kjs_about_field_textarea( string $key, string $value, string $label, int $rows = 3 ): void {
	?>
	<p class="kjs-home-field">
		<label for="kjs_about_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<textarea class="widefat" rows="<?php echo (int) $rows; ?>" id="kjs_about_<?php echo esc_attr( $key ); ?>" name="kjs_about[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $value ); ?></textarea>
	</p>
	<?php
}

/**
 * @param string $key   Field key.
 * @param int    $id    Attachment ID.
 * @param string $label Label.
 */
function kjs_about_field_image( string $key, int $id, string $label ): void {
	$url = $id > 0 ? wp_get_attachment_image_url( $id, 'medium' ) : '';
	?>
	<div class="kjs-home-field kjs-home-field--image" data-kjs-image-field>
		<span class="kjs-home-field__label"><?php echo esc_html( $label ); ?></span>
		<div class="kjs-home-meta__preview"><?php echo $url ? '<img src="' . esc_url( $url ) . '" alt="">' : '<span class="kjs-home-meta__ph">' . esc_html__( 'Chưa chọn ảnh', 'korean-jujube-story' ) . '</span>'; ?></div>
		<input type="hidden" name="kjs_about[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) $id ); ?>" data-kjs-image-id>
		<p class="kjs-home-field__actions">
			<button type="button" class="button" data-kjs-image-pick><?php echo esc_html__( 'Chọn ảnh', 'korean-jujube-story' ); ?></button>
			<button type="button" class="button" data-kjs-image-clear><?php echo esc_html__( 'Xóa', 'korean-jujube-story' ); ?></button>
		</p>
	</div>
	<?php
}

/**
 * @param array<string,mixed> $raw Raw input.
 * @return array<string,mixed>
 */
function kjs_sanitize_about_meta_input( array $raw ): array {
	$defaults = kjs_about_meta_defaults();
	$out      = array();
	foreach ( $defaults as $key => $default ) {
		$is_id_key = ( strlen( $key ) >= 3 && substr( $key, -3 ) === '_id' );
		if ( $is_id_key ) {
			$out[ $key ] = isset( $raw[ $key ] ) ? absint( $raw[ $key ] ) : 0;
			continue;
		}
		$val = isset( $raw[ $key ] ) ? (string) $raw[ $key ] : '';
		if ( 'letter_body' === $key ) {
			$out[ $key ] = sanitize_textarea_field( $val );
		} else {
			$out[ $key ] = sanitize_text_field( $val );
		}
	}
	return $out;
}

/**
 * @param int $post_id Post ID.
 */
function kjs_save_about_meta( int $post_id ): void {
	if ( ! isset( $_POST['kjs_about_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kjs_about_meta_nonce'] ) ), 'kjs_about_meta_save' ) ) {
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
	if ( ! isset( $_POST['kjs_about'] ) || ! is_array( $_POST['kjs_about'] ) ) {
		return;
	}

	$raw = wp_unslash( $_POST['kjs_about'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	update_post_meta( $post_id, KJS_ABOUT_META_KEY, kjs_sanitize_about_meta_input( is_array( $raw ) ? $raw : array() ) );
}
add_action( 'save_post_page', 'kjs_save_about_meta' );
