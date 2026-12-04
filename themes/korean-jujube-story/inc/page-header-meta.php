<?php
/**
 * Shared page-header fields (title, intro, banner) for marketing pages.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KJS_PAGE_HEADER_META_KEY = '_kjs_page_header';

/**
 * Default empty header meta.
 *
 * @return array<string,mixed>
 */
function kjs_page_header_meta_defaults(): array {
	return array(
		'title'     => '',
		'desc'      => '',
		'banner_id' => 0,
	);
}

/**
 * @param int|null $post_id Page ID.
 * @return array<string,mixed>
 */
function kjs_get_page_header_meta( ?int $post_id = null ): array {
	if ( null === $post_id ) {
		$post_id = (int) get_queried_object_id();
	}
	if ( $post_id < 1 && is_page() ) {
		$post_id = (int) get_the_ID();
	}
	$stored = $post_id > 0 ? get_post_meta( $post_id, KJS_PAGE_HEADER_META_KEY, true ) : array();
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	$out              = array_merge( kjs_page_header_meta_defaults(), $stored );
	$out['banner_id'] = absint( $out['banner_id'] ?? 0 );
	$out['title']     = (string) ( $out['title'] ?? '' );
	$out['desc']      = (string) ( $out['desc'] ?? '' );
	return $out;
}

/**
 * Whether the page editor should show page-header fields.
 *
 * @param WP_Post|null $post Post.
 */
function kjs_is_page_header_edit_screen( $post = null ): bool {
	if ( ! $post instanceof WP_Post ) {
		global $post;
	}
	if ( ! $post instanceof WP_Post || 'page' !== $post->post_type ) {
		return false;
	}
	if ( function_exists( 'kjs_is_homepage_edit_screen' ) && kjs_is_homepage_edit_screen( $post ) ) {
		return false;
	}
	return true;
}

/**
 * Resolve header content from meta + template defaults.
 *
 * @param array<string,string> $defaults Keys: eyebrow, title, desc.
 * @return array{eyebrow:string,title:string,desc:string,banner_url:string}
 */
function kjs_resolve_page_header( array $defaults = array() ): array {
	$meta     = kjs_get_page_header_meta();
	$eyebrow = isset( $defaults['eyebrow'] ) ? (string) $defaults['eyebrow'] : '';
	$title    = trim( $meta['title'] ) !== '' ? $meta['title'] : (string) ( $defaults['title'] ?? get_the_title() );
	$desc     = trim( $meta['desc'] ) !== '' ? $meta['desc'] : (string) ( $defaults['desc'] ?? '' );
	$banner   = '';
	if ( $meta['banner_id'] > 0 ) {
		$url = wp_get_attachment_image_url( $meta['banner_id'], 'large' );
		if ( is_string( $url ) && $url ) {
			$banner = $url;
		}
	}
	return array(
		'eyebrow'    => $eyebrow,
		'title'      => $title,
		'desc'       => $desc,
		'banner_url' => $banner,
	);
}

/**
 * Echo the shared marketing page header.
 *
 * @param array<string,string> $defaults Keys: eyebrow, title, desc.
 */
function kjs_render_page_header( array $defaults = array() ): void {
	$h     = kjs_resolve_page_header( $defaults );
	$style = '';
	if ( $h['banner_url'] ) {
		$style = '--kjs-header-banner:url(\'' . esc_url( $h['banner_url'] ) . '\')';
	}
	?>
	<header class="kjs-page-header p-6"<?php echo $style ? ' style="' . esc_attr( $style ) . '"' : ''; ?>>
		<?php if ( $h['eyebrow'] ) : ?>
		<div class="kjs-page-header__eyebrow">
			<span class="kjs-page-header__rule"></span>
			<span><?php echo esc_html( $h['eyebrow'] ); ?></span>
		</div>
		<?php endif; ?>
		<?php if ( $h['title'] ) : ?>
		<h1 class="kjs-page-header__title font-serif"><?php echo esc_html( $h['title'] ); ?></h1>
		<?php endif; ?>
		<?php if ( $h['desc'] ) : ?>
		<p class="kjs-page-header__desc"><?php echo esc_html( $h['desc'] ); ?></p>
		<?php endif; ?>
	</header>
	<?php
}

/**
 * Google Maps embed URL from theme address (or custom query).
 */
function kjs_contact_map_embed_url( string $query = '' ): string {
	if ( '' === trim( $query ) ) {
		$query = (string) kjs_get_option( 'address' );
	}
	$query = trim( $query );
	if ( '' === $query ) {
		$query = 'Ho Chi Minh City, Vietnam';
	}
	return 'https://maps.google.com/maps?q=' . rawurlencode( $query ) . '&z=15&output=embed';
}

/**
 * Register metabox.
 */
function kjs_register_page_header_metabox(): void {
	$post = get_post();
	if ( ! $post instanceof WP_Post || ! kjs_is_page_header_edit_screen( $post ) ) {
		return;
	}

	add_meta_box(
		'kjs_page_header_fields',
		__( 'Nội dung page header', 'korean-jujube-story' ),
		'kjs_render_page_header_metabox',
		'page',
		'normal',
		'high',
		array(
			'__block_editor_compatible_meta_box' => true,
		)
	);
}
add_action( 'add_meta_boxes_page', 'kjs_register_page_header_metabox' );

/**
 * @param string[] $classes Classes.
 * @return string[]
 */
function kjs_page_header_metabox_classes( array $classes ): array {
	return array_values( array_diff( $classes, array( 'closed' ) ) );
}
add_filter( 'postbox_classes_page_kjs_page_header_fields', 'kjs_page_header_metabox_classes' );

/**
 * @param WP_Post $post Post.
 */
function kjs_render_page_header_metabox( $post ): void {
	$m = kjs_get_page_header_meta( (int) $post->ID );
	wp_nonce_field( 'kjs_page_header_save', 'kjs_page_header_nonce' );
	?>
	<div class="kjs-home-meta" data-kjs-page-header-meta>
		<p class="kjs-home-meta__intro description"><?php echo esc_html__( 'Tiêu đề hiển thị, giới thiệu ngắn và ảnh banner (góc phải header). Để trống tiêu đề/giới thiệu = dùng nội dung mặc định của template.', 'korean-jujube-story' ); ?></p>
		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">01</span><h3><?php echo esc_html__( 'Page header', 'korean-jujube-story' ); ?></h3></header>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--2">
				<div class="kjs-home-col">
					<?php
					kjs_page_header_field_text( 'title', (string) $m['title'], __( 'Tiêu đề hiển thị', 'korean-jujube-story' ) );
					kjs_page_header_field_textarea( 'desc', (string) $m['desc'], __( 'Giới thiệu ngắn', 'korean-jujube-story' ), 3 );
					?>
				</div>
				<div class="kjs-home-col kjs-home-col--visual">
					<?php kjs_page_header_field_image( 'banner_id', (int) $m['banner_id'], __( 'Ảnh banner (góc phải)', 'korean-jujube-story' ) ); ?>
				</div>
			</div>
		</section>
	</div>
	<?php
}

/**
 * @param string $key   Key.
 * @param string $value Value.
 * @param string $label Label.
 */
function kjs_page_header_field_text( string $key, string $value, string $label ): void {
	?>
	<p class="kjs-home-field">
		<label for="kjs_ph_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<input type="text" class="widefat" id="kjs_ph_<?php echo esc_attr( $key ); ?>" name="kjs_page_header[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>">
	</p>
	<?php
}

/**
 * @param string $key   Key.
 * @param string $value Value.
 * @param string $label Label.
 * @param int    $rows  Rows.
 */
function kjs_page_header_field_textarea( string $key, string $value, string $label, int $rows = 3 ): void {
	?>
	<p class="kjs-home-field">
		<label for="kjs_ph_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<textarea class="widefat" rows="<?php echo (int) $rows; ?>" id="kjs_ph_<?php echo esc_attr( $key ); ?>" name="kjs_page_header[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $value ); ?></textarea>
	</p>
	<?php
}

/**
 * @param string $key   Key.
 * @param int    $id    Attachment ID.
 * @param string $label Label.
 */
function kjs_page_header_field_image( string $key, int $id, string $label ): void {
	$url = $id > 0 ? wp_get_attachment_image_url( $id, 'medium' ) : '';
	?>
	<div class="kjs-home-field kjs-home-field--image" data-kjs-image-field>
		<span class="kjs-home-field__label"><?php echo esc_html( $label ); ?></span>
		<div class="kjs-home-meta__preview"><?php echo $url ? '<img src="' . esc_url( $url ) . '" alt="">' : '<span class="kjs-home-meta__ph">' . esc_html__( 'Chưa chọn ảnh', 'korean-jujube-story' ) . '</span>'; ?></div>
		<input type="hidden" name="kjs_page_header[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) $id ); ?>" data-kjs-image-id>
		<p class="kjs-home-field__actions">
			<button type="button" class="button" data-kjs-image-pick><?php echo esc_html__( 'Chọn ảnh', 'korean-jujube-story' ); ?></button>
			<button type="button" class="button" data-kjs-image-clear><?php echo esc_html__( 'Xóa', 'korean-jujube-story' ); ?></button>
		</p>
	</div>
	<?php
}

/**
 * @param int $post_id Post ID.
 */
function kjs_save_page_header_meta( int $post_id ): void {
	if ( ! isset( $_POST['kjs_page_header_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kjs_page_header_nonce'] ) ), 'kjs_page_header_save' ) ) {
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
	if ( ! isset( $_POST['kjs_page_header'] ) || ! is_array( $_POST['kjs_page_header'] ) ) {
		return;
	}

	$raw = wp_unslash( $_POST['kjs_page_header'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$out = array(
		'title'     => isset( $raw['title'] ) ? sanitize_text_field( (string) $raw['title'] ) : '',
		'desc'      => isset( $raw['desc'] ) ? sanitize_textarea_field( (string) $raw['desc'] ) : '',
		'banner_id' => isset( $raw['banner_id'] ) ? absint( $raw['banner_id'] ) : 0,
	);
	update_post_meta( $post_id, KJS_PAGE_HEADER_META_KEY, $out );
}
add_action( 'save_post_page', 'kjs_save_page_header_meta' );
