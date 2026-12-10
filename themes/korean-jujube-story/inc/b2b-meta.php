<?php
/**
 * Hợp tác B2B page — 3 sections (ảnh, mô tả, CTA).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KJS_B2B_META_KEY = '_kjs_b2b';

/**
 * Built-in B2B section stock photos (theme assets).
 *
 * @param int $section 1–3.
 */
function kjs_b2b_stock_image_url( int $section ): string {
	$map = array(
		1 => 'sec-1-wholesale.jpg',
		2 => 'sec-2-oem.jpg',
		3 => 'sec-3-trade.jpg',
	);
	$file = $map[ $section ] ?? '';
	if ( '' === $file || ! defined( 'KJS_THEME_URI' ) ) {
		return '';
	}
	$path = KJS_THEME_DIR . '/assets/images/b2b/' . $file;
	if ( ! is_readable( $path ) ) {
		return '';
	}
	return KJS_THEME_URI . '/assets/images/b2b/' . $file;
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
	if ( '' !== $title || '' !== $text || $img > 0 || '' !== $cta ) {
		return true;
	}
	return (bool) kjs_b2b_stock_image_url( $section );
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
	if ( ! $img_url ) {
		$img_url = kjs_b2b_stock_image_url( $section );
	}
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
					onclick="if(window.kjsOpenB2BContact){kjsOpenB2BContact(<?php echo $cta_js; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>);}"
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