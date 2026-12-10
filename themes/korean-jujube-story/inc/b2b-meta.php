<?php
/**
 * Hợp tác B2B page — 3 sections (ảnh, mô tả, CTA).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KJS_B2B_META_KEY           = '_kjs_b2b';
const KJS_B2B_STOCK_MEDIA_VER    = '2';
const KJS_B2B_STOCK_MEDIA_OPTION = 'kjs_b2b_stock_media_ids';

/**
 * One-time stock files (bundled only until imported to Media).
 *
 * @return array<int,array{file:string,title:string}>
 */
function kjs_b2b_stock_file_map(): array {
	return array(
		1 => array(
			'file'  => 'sec-1-wholesale.jpg',
			'title' => 'B2B — Đại lý, sỉ',
		),
		2 => array(
			'file'  => 'sec-2-oem.jpg',
			'title' => 'B2B — OEM / Set quà',
		),
		3 => array(
			'file'  => 'sec-3-trade.jpg',
			'title' => 'B2B — Xuất nhập khẩu',
		),
	);
}

/**
 * Copy a local image into wp-content/uploads and register attachment.
 *
 * @param string $source_path Absolute path to image file.
 * @param string $title       Attachment title.
 */
function kjs_media_import_from_path( string $source_path, string $title ): int {
	if ( ! is_readable( $source_path ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$contents = file_get_contents( $source_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( false === $contents ) {
		return 0;
	}

	$filename = basename( $source_path );
	$upload   = wp_upload_bits( $filename, null, $contents );
	if ( ! empty( $upload['error'] ) || empty( $upload['file'] ) ) {
		return 0;
	}

	$filetype   = wp_check_filetype( $upload['file'], null );
	$attachment = array(
		'post_mime_type' => $filetype['type'] ?: 'image/jpeg',
		'post_title'     => sanitize_text_field( $title ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	);
	$attach_id = wp_insert_attachment( $attachment, $upload['file'] );
	if ( is_wp_error( $attach_id ) || ! $attach_id ) {
		return 0;
	}
	$metadata = wp_generate_attachment_metadata( (int) $attach_id, $upload['file'] );
	wp_update_attachment_metadata( (int) $attach_id, $metadata );

	return (int) $attach_id;
}

/**
 * Import B2B demo images into Media Library and bind to hop-tac-b2b metabox.
 */
function kjs_import_b2b_stock_images_to_uploads(): void {
	if ( (string) get_option( 'kjs_b2b_stock_media_ver', '' ) === KJS_B2B_STOCK_MEDIA_VER ) {
		return;
	}

	$ids = get_option( KJS_B2B_STOCK_MEDIA_OPTION, array() );
	if ( ! is_array( $ids ) ) {
		$ids = array();
	}

	foreach ( kjs_b2b_stock_file_map() as $section => $info ) {
		$existing = isset( $ids[ $section ] ) ? absint( $ids[ $section ] ) : 0;
		if ( $existing > 0 && wp_attachment_is_image( $existing ) ) {
			continue;
		}
		if ( ! defined( 'KJS_THEME_DIR' ) ) {
			continue;
		}
		$path = KJS_THEME_DIR . '/assets/images/b2b/' . $info['file'];
		$new  = kjs_media_import_from_path( $path, $info['title'] );
		if ( $new > 0 ) {
			$ids[ $section ] = $new;
		}
	}

	if ( $ids ) {
		update_option( KJS_B2B_STOCK_MEDIA_OPTION, $ids, false );
	}

	$page = get_page_by_path( 'hop-tac-b2b', OBJECT, 'page' );
	if ( $page instanceof WP_Post ) {
		$stored = get_post_meta( (int) $page->ID, KJS_B2B_META_KEY, true );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}
		$meta = array_merge( kjs_b2b_meta_defaults(), $stored );
		for ( $i = 1; $i <= 3; $i++ ) {
			if ( empty( $meta[ "sec_{$i}_image_id" ] ) && ! empty( $ids[ $i ] ) ) {
				$meta[ "sec_{$i}_image_id" ] = absint( $ids[ $i ] );
			}
		}
		update_post_meta( (int) $page->ID, KJS_B2B_META_KEY, $meta );
	}

	update_option( 'kjs_b2b_stock_media_ver', KJS_B2B_STOCK_MEDIA_VER, false );
}

/**
 * @return array<string,mixed>
 */
function kjs_b2b_meta_defaults(): array {
	$out = array(
		'intro' => '',
	);
	$sections = array(
		1 => array(
			'title' => 'Đăng ký làm đại lý, sỉ',
			'text'  => 'Nhận chính sách chiết khấu, hồ sơ nhập khẩu và hỗ trợ trưng bày — phù hợp cửa hàng, đại lý khu vực và nhà phân phối.',
			'cta'   => 'Liên hệ đăng ký',
		),
		2 => array(
			'title' => 'OEM / Set quà doanh nghiệp',
			'text'  => 'Thiết kế set quà Tết, quà tri ân và quà sự kiện theo thương hiệu doanh nghiệp — từ quy cách đến nhãn hiệu riêng.',
			'cta'   => 'Nhận tư vấn OEM',
		),
		3 => array(
			'title' => 'Liên hệ hợp tác xuất nhập khẩu',
			'text'  => 'Kết nối nguồn táo đỏ Hàn Quốc, chứng từ nhập khẩu chính ngạch và tư vấn chuỗi cung ứng cho đối tác thương mại.',
			'cta'   => 'Liên hệ hợp tác',
		),
	);
	foreach ( $sections as $i => $row ) {
		$out[ "sec_{$i}_title" ]    = $row['title'];
		$out[ "sec_{$i}_text" ]     = $row['text'];
		$out[ "sec_{$i}_image_id" ] = 0;
		$out[ "sec_{$i}_form_id" ]  = 0;
		$out[ "sec_{$i}_cta" ]      = $row['cta'];
	}
	return $out;
}

/**
 * @param int|null $post_id Page ID.
 * @return array<string,mixed>
 */
function kjs_get_b2b_meta( ?int $post_id = null ): array {
	if ( null === $post_id ) {
		$post_id = (int) get_queried_object_id();
	}
	if ( $post_id < 1 && is_page() ) {
		$post_id = (int) get_the_ID();
	}
	$stored = $post_id > 0 ? get_post_meta( $post_id, KJS_B2B_META_KEY, true ) : array();
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	$out = array_merge( kjs_b2b_meta_defaults(), $stored );
	for ( $i = 1; $i <= 3; $i++ ) {
		$out[ "sec_{$i}_image_id" ] = absint( $out[ "sec_{$i}_image_id" ] ?? 0 );
		$out[ "sec_{$i}_form_id" ]  = absint( $out[ "sec_{$i}_form_id" ] ?? 0 );
		$out[ "sec_{$i}_title" ]    = (string) ( $out[ "sec_{$i}_title" ] ?? '' );
		$out[ "sec_{$i}_text" ]     = (string) ( $out[ "sec_{$i}_text" ] ?? '' );
		$out[ "sec_{$i}_cta" ]      = (string) ( $out[ "sec_{$i}_cta" ] ?? '' );
	}
	$out['intro'] = (string) ( $out['intro'] ?? '' );
	return $out;
}

/**
 * Whether a B2B section has any front-facing content.
 *
 * @param array<string,mixed> $m       Full meta.
 * @param int                 $section 1–3.
 */
function kjs_b2b_section_visible( array $m, int $section ): bool {
	$title = trim( (string) ( $m[ "sec_{$section}_title" ] ?? '' ) );
	$text  = trim( (string) ( $m[ "sec_{$section}_text" ] ?? '' ) );
	$img   = absint( $m[ "sec_{$section}_image_id" ] ?? 0 );
	$cta   = trim( (string) ( $m[ "sec_{$section}_cta" ] ?? '' ) );
	return '' !== $title || '' !== $text || $img > 0 || '' !== $cta;
}

/**
 * Lamda form ID for a B2B section (0 metabox = form B2B mặc định theme).
 *
 * @param array<string,mixed> $m       Meta.
 * @param int                 $section 1–3.
 */
function kjs_b2b_section_form_id( array $m, int $section ): int {
	$id = absint( $m[ "sec_{$section}_form_id" ] ?? 0 );
	if ( $id > 0 && get_post( $id ) && 'lamda_form' === get_post_type( $id ) ) {
		return $id;
	}
	return kjs_get_b2b_form_id();
}

/**
 * Hidden markup: one lamda_form per ID used on this page.
 *
 * @param array<string,mixed> $m Page meta.
 */
function kjs_render_b2b_form_templates( array $m ): void {
	$form_ids = array();
	for ( $i = 1; $i <= 3; $i++ ) {
		if ( ! kjs_b2b_section_visible( $m, $i ) ) {
			continue;
		}
		$form_ids[ kjs_b2b_section_form_id( $m, $i ) ] = true;
	}
	$form_ids = array_filter( array_map( 'absint', array_keys( $form_ids ) ) );
	if ( ! $form_ids ) {
		return;
	}
	?>
	<div id="kjs-b2b-form-templates" class="hidden" aria-hidden="true">
		<?php foreach ( $form_ids as $form_id ) : ?>
		<div data-b2b-form-id="<?php echo (int) $form_id; ?>">
			<?php echo kjs_render_lamda_form_by_id( (int) $form_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * @param string $key   Field key inside kjs_b2b[].
 * @param string $value Value.
 * @param string $label Label.
 */
function kjs_b2b_field_text( string $key, string $value, string $label ): void {
	?>
	<p class="kjs-home-field">
		<label for="kjs_b2b_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<input type="text" class="widefat" id="kjs_b2b_<?php echo esc_attr( $key ); ?>" name="kjs_b2b[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>">
	</p>
	<?php
}

/**
 * @param string $key   Field key.
 * @param string $value Value.
 * @param string $label Label.
 * @param int    $rows  Rows.
 */
function kjs_b2b_field_textarea( string $key, string $value, string $label, int $rows = 3 ): void {
	?>
	<p class="kjs-home-field">
		<label for="kjs_b2b_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<textarea class="widefat" rows="<?php echo (int) $rows; ?>" id="kjs_b2b_<?php echo esc_attr( $key ); ?>" name="kjs_b2b[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $value ); ?></textarea>
	</p>
	<?php
}

/**
 * @param string $key   image_id key.
 * @param int    $id    Attachment ID.
 * @param string $label Label.
 */
function kjs_b2b_field_form_select( string $key, int $selected_id, string $label ): void {
	$forms           = function_exists( 'kjs_contact_available_forms' ) ? kjs_contact_available_forms() : array();
	$default_form_id = kjs_get_b2b_form_id();
	?>
	<p class="kjs-home-field">
		<label for="kjs_b2b_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<select class="widefat" id="kjs_b2b_<?php echo esc_attr( $key ); ?>" name="kjs_b2b[<?php echo esc_attr( $key ); ?>]">
			<option value="0"><?php echo esc_html__( '— Form B2B mặc định —', 'korean-jujube-story' ); ?><?php echo $default_form_id ? ' (#' . (int) $default_form_id . ')' : ''; ?></option>
			<?php foreach ( $forms as $form ) : ?>
			<option value="<?php echo (int) $form->ID; ?>" <?php selected( $selected_id, (int) $form->ID ); ?>>
				<?php echo esc_html( get_the_title( $form ) . ' (#' . (int) $form->ID . ')' ); ?>
			</option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}

/**
 * @param string $key   image_id key.
 * @param int    $id    Attachment ID.
 * @param string $label Label.
 */
function kjs_b2b_field_image( string $key, int $id, string $label ): void {
	if ( function_exists( 'kjs_home_field_image' ) ) {
		$url = $id > 0 ? wp_get_attachment_image_url( $id, 'medium' ) : '';
		?>
		<div class="kjs-home-field kjs-home-field--image" data-kjs-image-field>
			<span class="kjs-home-field__label"><?php echo esc_html( $label ); ?></span>
			<div class="kjs-home-meta__preview"><?php echo $url ? '<img src="' . esc_url( $url ) . '" alt="">' : '<span class="kjs-home-meta__ph">' . esc_html__( 'Chưa chọn ảnh', 'korean-jujube-story' ) . '</span>'; ?></div>
			<input type="hidden" name="kjs_b2b[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) $id ); ?>" data-kjs-image-id>
			<p class="kjs-home-field__actions">
				<button type="button" class="button" data-kjs-image-pick><?php echo esc_html__( 'Chọn ảnh', 'korean-jujube-story' ); ?></button>
				<button type="button" class="button" data-kjs-image-clear><?php echo esc_html__( 'Xóa', 'korean-jujube-story' ); ?></button>
			</p>
		</div>
		<?php
	}
}

/**
 * @param WP_Post $post Post.
 */
function kjs_render_b2b_metabox( $post ): void {
	$m = kjs_get_b2b_meta( (int) $post->ID );
	wp_nonce_field( 'kjs_b2b_meta_save', 'kjs_b2b_meta_nonce' );
	$labels = array(
		1 => __( 'Đăng ký đại lý, sỉ', 'korean-jujube-story' ),
		2 => __( 'OEM / Set quà doanh nghiệp', 'korean-jujube-story' ),
		3 => __( 'Hợp tác xuất nhập khẩu', 'korean-jujube-story' ),
	);
	?>
	<div class="kjs-home-meta" data-kjs-b2b-meta>
		<p class="description"><?php echo esc_html__( 'Mỗi khối: ảnh minh họa, giới thiệu ngắn và nút mở popup liên hệ (form B2B). Để trống = ẩn trên web.', 'korean-jujube-story' ); ?></p>
		<?php kjs_b2b_field_textarea( 'intro', (string) $m['intro'], __( 'Giới thiệu chung (dưới page header)', 'korean-jujube-story' ), 2 ); ?>
		<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head">
				<span class="kjs-home-sec__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
				<h3><?php echo esc_html( $labels[ $i ] ); ?></h3>
			</header>
			<?php
			kjs_b2b_field_text( "sec_{$i}_title", (string) $m[ "sec_{$i}_title" ], __( 'Tiêu đề section', 'korean-jujube-story' ) );
			kjs_b2b_field_textarea( "sec_{$i}_text", (string) $m[ "sec_{$i}_text" ], __( 'Giới thiệu ngắn', 'korean-jujube-story' ), 3 );
			kjs_b2b_field_image( "sec_{$i}_image_id", (int) $m[ "sec_{$i}_image_id" ], __( 'Hình minh họa', 'korean-jujube-story' ) );
			kjs_b2b_field_form_select( "sec_{$i}_form_id", (int) $m[ "sec_{$i}_form_id" ], __( 'Form popup (lamda-extra)', 'korean-jujube-story' ) );
			kjs_b2b_field_text( "sec_{$i}_cta", (string) $m[ "sec_{$i}_cta" ], __( 'Nhãn nút CTA', 'korean-jujube-story' ) );
			?>
		</section>
		<?php endfor; ?>
	</div>
	<?php
}

/**
 * @param int $post_id Post ID.
 */
function kjs_save_b2b_meta( int $post_id ): void {
	if ( ! isset( $_POST['kjs_b2b_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kjs_b2b_meta_nonce'] ) ), 'kjs_b2b_meta_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['kjs_b2b'] ) || ! is_array( $_POST['kjs_b2b'] ) ) {
		return;
	}
	$raw = wp_unslash( $_POST['kjs_b2b'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$out = array( 'intro' => isset( $raw['intro'] ) ? sanitize_textarea_field( (string) $raw['intro'] ) : '' );
	for ( $i = 1; $i <= 3; $i++ ) {
		$out[ "sec_{$i}_title" ]    = isset( $raw[ "sec_{$i}_title" ] ) ? sanitize_text_field( (string) $raw[ "sec_{$i}_title" ] ) : '';
		$out[ "sec_{$i}_text" ]     = isset( $raw[ "sec_{$i}_text" ] ) ? sanitize_textarea_field( (string) $raw[ "sec_{$i}_text" ] ) : '';
		$out[ "sec_{$i}_image_id" ] = isset( $raw[ "sec_{$i}_image_id" ] ) ? absint( $raw[ "sec_{$i}_image_id" ] ) : 0;
		$out[ "sec_{$i}_form_id" ]  = isset( $raw[ "sec_{$i}_form_id" ] ) ? absint( $raw[ "sec_{$i}_form_id" ] ) : 0;
		$out[ "sec_{$i}_cta" ]      = isset( $raw[ "sec_{$i}_cta" ] ) ? sanitize_text_field( (string) $raw[ "sec_{$i}_cta" ] ) : '';
	}
	update_post_meta( $post_id, KJS_B2B_META_KEY, $out );
}
add_action( 'save_post_page', 'kjs_save_b2b_meta' );

/**
 * Render one B2B section card.
 *
 * @param array<string,mixed> $m       Meta.
 * @param int                 $section 1–3.
 */
function kjs_render_b2b_section( array $m, int $section ): void {
	if ( ! kjs_b2b_section_visible( $m, $section ) ) {
		return;
	}
	$title   = trim( (string) $m[ "sec_{$section}_title" ] );
	$text    = trim( (string) $m[ "sec_{$section}_text" ] );
	$img_id  = absint( $m[ "sec_{$section}_image_id" ] );
	$cta     = trim( (string) $m[ "sec_{$section}_cta" ] );
	$modal   = $title ?: __( 'Liên hệ hợp tác B2B', 'korean-jujube-story' );
	$flip    = ( 2 === $section );
	$img_url = $img_id > 0 ? wp_get_attachment_image_url( $img_id, 'large' ) : '';
	$form_id = kjs_b2b_section_form_id( $m, $section );
	$cta_js  = esc_attr( wp_json_encode( $modal ) );
	$cta_lbl = $cta ?: __( 'Liên hệ', 'korean-jujube-story' );
	?>
	<article class="kjs-b2b-section<?php echo $flip ? ' kjs-b2b-section--flip' : ''; ?>">
		<div class="kjs-b2b-section__grid">
			<?php if ( $img_url ) : ?>
			<div class="kjs-b2b-section__media">
				<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" decoding="async">
			</div>
			<?php endif; ?>
			<div class="kjs-b2b-section__body">
				<?php if ( $title ) : ?>
				<h2 class="kjs-b2b-section__title font-serif"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( $text ) : ?>
				<p class="kjs-b2b-section__text"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>
				<button
					type="button"
					class="kjs-b2b-section__cta kjs-b2b-open"
					data-b2b-title="<?php echo esc_attr( $modal ); ?>"
					data-b2b-form-id="<?php echo (int) $form_id; ?>"
					onclick="if(window.kjsOpenB2BContact){kjsOpenB2BContact(<?php echo $cta_js; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>, <?php echo (int) $form_id; ?>);}"
				>
					<span><?php echo esc_html( $cta_lbl ); ?></span>
					<i data-lucide="arrow-right" class="w-4 h-4"></i>
				</button>
			</div>
		</div>
	</article>
	<?php
}

add_filter(
	'postbox_classes_page_kjs_b2b_fields',
	static function ( array $classes ): array {
		return array_values( array_diff( $classes, array( 'closed' ) ) );
	}
);