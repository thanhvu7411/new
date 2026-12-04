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
		'letter_eyebrow'   => 'Thư ngỏ',
		'letter_title'     => 'Kính gửi Quý khách hàng và Đối tác',
		'letter_body'      => '<p>Korean Jujube Story được hình thành từ mong muốn mang táo đỏ Hàn Quốc chính gốc về Việt Nam theo đúng tinh thần minh bạch: kết nối trực tiếp với nhà vườn tại Boeun, nhập khẩu chính ngạch và công khai hồ sơ chất lượng trên từng lô hàng.</p><p>Chúng tôi tin rằng nông sản ngon phải đi cùng trách nhiệm — từ vườn táo tự nhiên đến nhà máy sản xuất, đóng gói và phân phối. Mỗi sản phẩm đến tay Quý khách đều mang theo câu chuyện nguồn gốc rõ ràng và cam kết đồng hành lâu dài.</p>',
		'letter_signoff'   => 'Trân trọng cảm ơn,',
		'letter_signature' => 'Ban lãnh đạo Korean Jujube Story',
		'letter_company'   => '',
		'orchard_title'    => 'Vườn táo tự nhiên',
		'orchard_ids'      => array(),
		'factory_title'    => 'Nhà máy sản xuất',
		'factory_ids'      => array(),
	);
}

/**
 * Normalize a list of attachment IDs.
 *
 * @param mixed $raw Raw value.
 * @return int[]
 */
function kjs_about_normalize_ids( $raw ): array {
	if ( is_string( $raw ) ) {
		$raw = preg_split( '/\s*,\s*/', $raw );
	}
	if ( ! is_array( $raw ) ) {
		return array();
	}
	$ids = array();
	foreach ( $raw as $id ) {
		$id = absint( $id );
		if ( $id > 0 ) {
			$ids[] = $id;
		}
	}
	return array_values( array_unique( $ids ) );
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

	// Migrate legacy single-image fields → galleries.
	if ( empty( $out['orchard_ids'] ) && ! empty( $stored['orchard_image_id'] ) ) {
		$out['orchard_ids'] = array( absint( $stored['orchard_image_id'] ) );
	}
	if ( empty( $out['factory_ids'] ) && ! empty( $stored['factory_image_id'] ) ) {
		$out['factory_ids'] = array( absint( $stored['factory_image_id'] ) );
	}
	if ( empty( $out['orchard_title'] ) && ! empty( $stored['orchard_caption'] ) ) {
		$out['orchard_title'] = (string) $stored['orchard_caption'];
	}
	if ( empty( $out['factory_title'] ) && ! empty( $stored['factory_caption'] ) ) {
		$out['factory_title'] = (string) $stored['factory_caption'];
	}

	$out['orchard_ids'] = kjs_about_normalize_ids( $out['orchard_ids'] ?? array() );
	$out['factory_ids'] = kjs_about_normalize_ids( $out['factory_ids'] ?? array() );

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
 * Render letter body HTML (supports legacy plain text).
 */
function kjs_about_letter_html( string $body ): string {
	$body = trim( $body );
	if ( '' === $body ) {
		return '';
	}
	if ( $body === wp_strip_all_tags( $body ) ) {
		return wpautop( esc_html( $body ) );
	}
	return wp_kses_post( $body );
}

/**
 * Attachment URLs for a gallery (thumb + full).
 *
 * @param int[]  $ids Attachment IDs.
 * @param string $fallback_url Optional single fallback when empty.
 * @return array<int,array{id:int,thumb:string,full:string,alt:string}>
 */
function kjs_about_gallery_items( array $ids, string $fallback_url = '' ): array {
	$items = array();
	foreach ( $ids as $id ) {
		$id = absint( $id );
		if ( $id < 1 ) {
			continue;
		}
		$full  = wp_get_attachment_image_url( $id, 'full' );
		$thumb = wp_get_attachment_image_url( $id, 'large' );
		if ( ! $full ) {
			continue;
		}
		$items[] = array(
			'id'    => $id,
			'thumb' => $thumb ? $thumb : $full,
			'full'  => $full,
			'alt'   => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
		);
	}
	if ( ! $items && $fallback_url ) {
		$items[] = array(
			'id'    => 0,
			'thumb' => $fallback_url,
			'full'  => $fallback_url,
			'alt'   => '',
		);
	}
	return $items;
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
		<p class="kjs-home-meta__intro description"><?php echo esc_html__( 'Thư ngỏ canh giữa + 2 section gallery (vườn táo / nhà máy) có lightbox. Bấm Cập nhật để lưu.', 'korean-jujube-story' ); ?></p>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">01</span><h3><?php echo esc_html__( 'Thư ngỏ (canh giữa)', 'korean-jujube-story' ); ?></h3></header>
			<div class="kjs-home-sec__intro">
				<?php
				kjs_about_field_text( 'letter_eyebrow', (string) $m['letter_eyebrow'], __( 'Eyebrow', 'korean-jujube-story' ) );
				kjs_about_field_text( 'letter_title', (string) $m['letter_title'], __( 'Tiêu đề thư', 'korean-jujube-story' ) );
				?>
				<div class="kjs-home-field kjs-home-field--editor">
					<label for="kjs_about_letter_body"><?php echo esc_html__( 'Nội dung thư ngỏ', 'korean-jujube-story' ); ?></label>
					<?php
					wp_editor(
						(string) $m['letter_body'],
						'kjs_about_letter_body',
						array(
							'textarea_name' => 'kjs_about[letter_body]',
							'textarea_rows' => 12,
							'media_buttons' => true,
							'teeny'         => false,
							'quicktags'     => true,
							'editor_height' => 280,
						)
					);
					?>
				</div>
				<?php
				kjs_about_field_text( 'letter_signoff', (string) $m['letter_signoff'], __( 'Dòng kết thư', 'korean-jujube-story' ) );
				kjs_about_field_text( 'letter_signature', (string) $m['letter_signature'], __( 'Chữ ký / chức danh', 'korean-jujube-story' ) );
				kjs_about_field_text( 'letter_company', (string) $m['letter_company'], __( 'Tên công ty (để trống = lấy từ Cài đặt theme)', 'korean-jujube-story' ) );
				?>
			</div>
		</section>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">02</span><h3><?php echo esc_html__( 'Gallery — Vườn táo tự nhiên', 'korean-jujube-story' ); ?></h3></header>
			<?php
			kjs_about_field_text( 'orchard_title', (string) $m['orchard_title'], __( 'Tiêu đề section', 'korean-jujube-story' ) );
			kjs_about_field_gallery( 'orchard_ids', $m['orchard_ids'], __( 'Ảnh gallery', 'korean-jujube-story' ) );
			?>
		</section>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">03</span><h3><?php echo esc_html__( 'Gallery — Nhà máy sản xuất', 'korean-jujube-story' ); ?></h3></header>
			<?php
			kjs_about_field_text( 'factory_title', (string) $m['factory_title'], __( 'Tiêu đề section', 'korean-jujube-story' ) );
			kjs_about_field_gallery( 'factory_ids', $m['factory_ids'], __( 'Ảnh gallery', 'korean-jujube-story' ) );
			?>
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
 * Multi-image gallery field.
 *
 * @param string $key   Field key.
 * @param int[]  $ids   Attachment IDs.
 * @param string $label Label.
 */
function kjs_about_field_gallery( string $key, array $ids, string $label ): void {
	$ids = kjs_about_normalize_ids( $ids );
	?>
	<div class="kjs-home-field kjs-home-field--gallery" data-kjs-gallery-field>
		<span class="kjs-home-field__label"><?php echo esc_html( $label ); ?></span>
		<div class="kjs-home-meta__gallery" data-kjs-gallery-preview>
			<?php if ( $ids ) : ?>
				<?php foreach ( $ids as $id ) : ?>
					<?php
					$url = wp_get_attachment_image_url( $id, 'thumbnail' );
					if ( ! $url ) {
						continue;
					}
					?>
					<figure class="kjs-home-meta__thumb" data-id="<?php echo esc_attr( (string) $id ); ?>">
						<img src="<?php echo esc_url( $url ); ?>" alt="">
						<button type="button" class="button-link kjs-home-meta__thumb-remove" data-kjs-gallery-remove aria-label="<?php echo esc_attr__( 'Xóa ảnh', 'korean-jujube-story' ); ?>">&times;</button>
					</figure>
				<?php endforeach; ?>
			<?php else : ?>
				<span class="kjs-home-meta__ph"><?php echo esc_html__( 'Chưa chọn ảnh', 'korean-jujube-story' ); ?></span>
			<?php endif; ?>
		</div>
		<input type="hidden" name="kjs_about[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>" data-kjs-gallery-ids>
		<p class="kjs-home-field__actions">
			<button type="button" class="button" data-kjs-gallery-pick><?php echo esc_html__( 'Chọn / thêm ảnh', 'korean-jujube-story' ); ?></button>
			<button type="button" class="button" data-kjs-gallery-clear><?php echo esc_html__( 'Xóa hết', 'korean-jujube-story' ); ?></button>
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
		if ( 'orchard_ids' === $key || 'factory_ids' === $key ) {
			$out[ $key ] = kjs_about_normalize_ids( $raw[ $key ] ?? array() );
			continue;
		}
		$val = isset( $raw[ $key ] ) ? (string) $raw[ $key ] : '';
		if ( 'letter_body' === $key ) {
			$out[ $key ] = wp_kses_post( $val );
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

/**
 * Enqueue editor + media for About metabox.
 *
 * @param string $hook Hook.
 */
function kjs_about_meta_admin_editor( string $hook ): void {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$post = get_post();
	if ( ! $post instanceof WP_Post || ! kjs_is_about_edit_screen( $post ) ) {
		return;
	}
	wp_enqueue_editor();
	wp_enqueue_media();
}
add_action( 'admin_enqueue_scripts', 'kjs_about_meta_admin_editor', 5 );
