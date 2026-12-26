<?php
/**
 * Products page (ex-Journey) editable fields — steps + certifications.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KJS_PRODUCTS_PAGE_META_KEY = '_kjs_products_page';

/**
 * @return array<string,mixed>
 */
function kjs_products_page_meta_defaults(): array {
	$out = array(
		'steps_badge'        => 'Chuỗi cung ứng khép kín',
		'steps_title'        => 'Hành trình sản phẩm',
		'steps_desc'         => 'Mỗi hộp táo đỏ Korean Jujube Story trải qua các bước kiểm soát nghiêm ngặt với đầy đủ bằng chứng nguồn gốc.',
		'certs_badge'        => 'Cam kết bằng hồ sơ thực tế',
		'certs_title'        => 'Chứng nhận & minh bạch nguồn gốc',
		'certs_desc'         => 'Kiểm tra tư liệu vùng trồng và xem bản sao hồ sơ nhập khẩu, kiểm nghiệm chất lượng của lô hàng hiện hành.',
		'video_cover_id'     => 0,
		'video_youtube'      => '',
		'video_title'        => 'Giới thiệu vùng trồng táo đỏ tại Hàn Quốc',
		'video_note'         => 'Xem tư liệu vùng trồng thực tế',
		'batch_1_code'       => 'KJS-KR26-09B',
		'batch_1_region'     => 'Boeun, Hàn Quốc',
		'batch_1_harvest'    => '10/2026',
		'batch_1_import'     => '04/11/2026',
		'batch_2_code'       => 'KJS-KR26-09B',
		'batch_2_region'     => 'Boeun, Hàn Quốc',
		'batch_2_harvest'    => '10/2026',
		'batch_2_import'     => '04/11/2026',
		'batch_3_code'       => 'KJS-KR26-09B',
		'batch_3_region'     => 'Boeun, Hàn Quốc',
		'batch_3_harvest'    => '10/2026',
		'batch_3_import'     => '04/11/2026',
		'featured_badge'     => 'Danh mục chính ngạch',
		'featured_title'     => 'Sản phẩm nổi bật',
		'featured_desc'      => 'Táo đỏ Hàn Quốc Boeun nguyên bản và bộ quà tặng sức khỏe — minh bạch nguồn gốc trên từng bao bì.',
		'featured_cta'       => 'Xem tất cả',
		'featured_ids'       => array(),
	);

	$step_defaults = array(
		1 => array(
			'title' => 'Vùng trồng tại Hàn Quốc',
			'text'  => 'Liên kết trực tiếp với các nhà vườn tại thủ phủ táo đỏ Boeun — biên độ nhiệt ngày đêm lý tưởng, thu hoạch đúng mùa vụ tháng 10 hằng năm.',
			'place' => 'Boeun, Chungbuk · Hàn Quốc',
		),
		2 => array(
			'title' => 'Thu hoạch và sơ chế',
			'text'  => 'Táo chín đỏ tự nhiên được tuyển chọn, làm sạch và sấy khô ở nhiệt độ chuẩn — giữ độ dẻo ngọt nguyên bản, không tẩm đường hay phụ gia.',
			'place' => 'Sấy khô chuẩn nhiệt độ',
		),
		3 => array(
			'title' => 'Kiểm định và nhập khẩu',
			'text'  => 'Mỗi lô hàng nhập về Việt Nam đi kèm C/O, kiểm dịch thực vật, tờ khai hải quan chính ngạch và phiếu kiểm nghiệm ATTP.',
			'place' => 'Hải quan & Kiểm nghiệm',
		),
		4 => array(
			'title' => 'Hoàn thiện tại Việt Nam',
			'text'  => 'Đóng gói bao bì Korean Jujube Story, in nhãn phụ tiếng Việt, mã lô sản xuất, bảo quản kho mát trước khi giao khách hàng & đại lý.',
			'place' => '2N VINA · TP. Hồ Chí Minh',
		),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$out[ "step_{$i}_title" ]    = $step_defaults[ $i ]['title'];
		$out[ "step_{$i}_text" ]     = $step_defaults[ $i ]['text'];
		$out[ "step_{$i}_place" ]    = $step_defaults[ $i ]['place'];
		$out[ "step_{$i}_image_id" ] = 0;
		$out[ "step_{$i}_ids" ]      = array();
	}

	$doc_defaults = array(
		1 => array(
			'key'    => 'import',
			'title'  => 'Giấy CO',
			'badge'  => 'Đã xác thực',
			'text'   => 'Giấy chứng nhận xuất xứ (C/O Form AK) và tờ khai hải quan thông quan cho lô táo đỏ sấy khô nhập khẩu chính ngạch.',
			'issuer' => 'Phòng Thương mại & Công nghiệp Hàn Quốc (KCCI) & Cục Hải quan TP.HCM',
			'code'   => 'CO-KR-2026-88412 / TK-10672948120',
			'meta'   => 'Ngày cấp: 28/10/2026 · Thông quan: 04/11/2026',
		),
		2 => array(
			'key'    => 'orchard',
			'title'  => 'Giấy Phyto',
			'badge'  => 'Hợp lệ',
			'text'   => 'Giấy chứng nhận kiểm dịch thực vật (Phytosanitary Certificate) cho vùng nguyên liệu Boeun, Chungcheongbuk-do.',
			'issuer' => 'Cơ quan Kiểm dịch Động thực vật Hàn Quốc (APQA)',
			'code'   => 'PHYTO-KR-26-094821',
			'meta'   => 'Ngày cấp: 26/10/2026',
		),
		3 => array(
			'key'    => 'quality',
			'title'  => 'Phiếu Kết Quả Kiểm Nghiệm Chất Lượng Sản Phẩm',
			'badge'  => 'Đạt chuẩn ATTP',
			'text'   => 'Kết quả kiểm nghiệm vi sinh, kim loại nặng, độc tố vi nấm (Aflatoxin) và dư lượng thuốc BVTV đối với lô hàng đang lưu hành.',
			'issuer' => 'Trung tâm Kỹ thuật Tiêu chuẩn Đo lường Chất lượng (QUATEST 3)',
			'code'   => 'QT26-11092-ATTP',
			'meta'   => 'Ngày cấp: 06/11/2026',
		),
		4 => array(
			'key'    => 'traceability',
			'title'  => 'Chứng nhận GAP',
			'badge'  => 'GAP',
			'text'   => 'Chứng nhận Thực hành nông nghiệp tốt (GAP) cho vùng trồng và quy trình canh tác táo đỏ Boeun.',
			'issuer' => 'Kumgang Certification Co., Ltd. – Công ty TNHH/Cổ phần chứng nhận Kumgang.',
			'code'   => '1000094',
			'meta'   => 'Số chứng nhận GAP',
		),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$out[ "doc_{$i}_key" ]    = $doc_defaults[ $i ]['key'];
		$out[ "doc_{$i}_title" ]  = $doc_defaults[ $i ]['title'];
		$out[ "doc_{$i}_badge" ]  = $doc_defaults[ $i ]['badge'];
		$out[ "doc_{$i}_text" ]   = $doc_defaults[ $i ]['text'];
		$out[ "doc_{$i}_issuer" ] = $doc_defaults[ $i ]['issuer'];
		$out[ "doc_{$i}_code" ]   = $doc_defaults[ $i ]['code'];
		$out[ "doc_{$i}_meta" ]   = $doc_defaults[ $i ]['meta'];
		$out[ "doc_{$i}_ids" ]    = array();
	}

	return $out;
}

/**
 * @param mixed $raw Raw IDs.
 * @param int   $max Max count.
 * @return int[]
 */
function kjs_products_normalize_ids( $raw, int $max = 0 ): array {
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
	$ids = array_values( array_unique( $ids ) );
	if ( $max > 0 ) {
		$ids = array_slice( $ids, 0, $max );
	}
	return $ids;
}

/**
 * @param int|null $post_id Page ID.
 * @return array<string,mixed>
 */
function kjs_get_products_page_meta( ?int $post_id = null ): array {
	if ( null === $post_id ) {
		$post_id = (int) get_queried_object_id();
	}
	if ( $post_id < 1 && is_page() ) {
		$post_id = (int) get_the_ID();
	}
	$stored = $post_id > 0 ? get_post_meta( $post_id, KJS_PRODUCTS_PAGE_META_KEY, true ) : array();
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	$defaults = kjs_products_page_meta_defaults();
	$out      = array_merge( $defaults, $stored );
	if ( empty( $stored['batch_1_code'] ) && ! empty( $stored['batch_code'] ) ) {
		$out['batch_1_code']    = (string) $stored['batch_code'];
		$out['batch_1_region']  = (string) ( $stored['batch_region'] ?? '' );
		$out['batch_1_harvest'] = (string) ( $stored['batch_harvest'] ?? '' );
		$out['batch_1_import']  = (string) ( $stored['batch_import'] ?? '' );
	}
	$out['video_cover_id'] = absint( $out['video_cover_id'] ?? 0 );
	$out['featured_ids']   = function_exists( 'kjs_normalize_product_ids' )
		? kjs_normalize_product_ids( $out['featured_ids'] ?? array() )
		: kjs_products_normalize_ids( $out['featured_ids'] ?? array() );
	for ( $i = 1; $i <= 4; $i++ ) {
		$out[ "step_{$i}_image_id" ] = absint( $out[ "step_{$i}_image_id" ] ?? 0 );
		$out[ "step_{$i}_ids" ]      = kjs_products_normalize_ids( $out[ "step_{$i}_ids" ] ?? array(), 6 );
		$out[ "doc_{$i}_ids" ]       = kjs_products_normalize_ids( $out[ "doc_{$i}_ids" ] ?? array() );
	}
	return $out;
}

/**
 * Featured products query for Products marketing page.
 */
function kjs_products_page_featured_query(): WP_Query {
	$meta = kjs_get_products_page_meta();
	$ids  = function_exists( 'kjs_normalize_product_ids' )
		? kjs_normalize_product_ids( $meta['featured_ids'] ?? array() )
		: kjs_products_normalize_ids( $meta['featured_ids'] ?? array() );
	if ( $ids && function_exists( 'kjs_products_query_by_ids' ) ) {
		return kjs_products_query_by_ids( $ids );
	}
	if ( function_exists( 'kjs_home_products_query' ) ) {
		return kjs_home_products_query();
	}
	return new WP_Query( array( 'post__in' => array( 0 ) ) );
}

/**
 * @param WP_Post|null $post Post.
 */
function kjs_is_products_page_edit_screen( $post = null ): bool {
	if ( ! $post instanceof WP_Post ) {
		global $post;
	}
	if ( ! $post instanceof WP_Post || 'page' !== $post->post_type ) {
		return false;
	}
	return 'page-templates/journey.php' === get_page_template_slug( $post->ID );
}

/**
 * YouTube embed URL from watch/share/embed URL or raw ID.
 */
function kjs_youtube_embed_url( string $input ): string {
	$input = trim( $input );
	if ( '' === $input ) {
		return '';
	}
	$id = '';
	if ( preg_match( '/^[a-zA-Z0-9_-]{11}$/', $input ) ) {
		$id = $input;
	} elseif ( preg_match( '/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $input, $m ) ) {
		$id = $m[1];
	}
	if ( '' === $id ) {
		return '';
	}
	return 'https://www.youtube.com/embed/' . $id . '?autoplay=1&rel=0';
}

/**
 * Gallery items from attachment IDs.
 *
 * @param int[] $ids IDs.
 * @return array<int,array{id:int,thumb:string,full:string,alt:string}>
 */
function kjs_products_gallery_items( array $ids ): array {
	$items = array();
	foreach ( $ids as $id ) {
		$id = absint( $id );
		if ( $id < 1 ) {
			continue;
		}
		$full  = wp_get_attachment_image_url( $id, 'full' );
		$thumb = wp_get_attachment_image_url( $id, 'medium' );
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
	return $items;
}

/**
 * Docs payload for JS modal (images in #doc-modal-body).
 *
 * @param array<string,mixed> $meta Meta.
 * @return array<string,array<string,mixed>>
 */
function kjs_products_docs_js_payload( array $meta ): array {
	$out = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$key = (string) $meta[ "doc_{$i}_key" ];
		if ( '' === $key ) {
			$key = 'doc_' . $i;
		}
		$images = array();
		foreach ( kjs_products_gallery_items( $meta[ "doc_{$i}_ids" ] ) as $item ) {
			$images[] = array(
				'src' => $item['full'],
				'alt' => $item['alt'] ? $item['alt'] : (string) $meta[ "doc_{$i}_title" ],
			);
		}
		$out[ $key ] = array(
			'title'  => (string) $meta[ "doc_{$i}_title" ],
			'badge'  => (string) $meta[ "doc_{$i}_badge" ],
			'text'   => (string) $meta[ "doc_{$i}_text" ],
			'issuer' => (string) $meta[ "doc_{$i}_issuer" ],
			'code'   => (string) $meta[ "doc_{$i}_code" ],
			'meta'   => (string) $meta[ "doc_{$i}_meta" ],
			'images' => $images,
		);
	}
	return $out;
}

/**
 * Products page content metabox is registered centrally in page-editor-admin.php.
 */

/**
 * @param string[] $classes Classes.
 * @return string[]
 */
function kjs_products_page_metabox_classes( array $classes ): array {
	return array_values( array_diff( $classes, array( 'closed' ) ) );
}
add_filter( 'postbox_classes_page_kjs_products_page_fields', 'kjs_products_page_metabox_classes' );

/**
 * @param WP_Post $post Post.
 */
function kjs_render_products_page_metabox( $post ): void {
	$m = kjs_get_products_page_meta( (int) $post->ID );
	wp_nonce_field( 'kjs_products_page_save', 'kjs_products_page_nonce' );
	?>
	<div class="kjs-home-meta" data-kjs-products-page-meta>
		<p class="kjs-home-meta__intro description"><?php echo esc_html__( 'Chứng nhận (tiêu đề, video, lô hàng, hồ sơ), rồi hành trình (mỗi bước 1 section + 6 ảnh lightbox), rồi sản phẩm nổi bật.', 'korean-jujube-story' ); ?></p>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">01</span><h3><?php echo esc_html__( 'Chứng nhận — tiêu đề & video', 'korean-jujube-story' ); ?></h3></header>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--2">
				<div class="kjs-home-col">
					<?php
					kjs_pp_field_text( 'certs_badge', (string) $m['certs_badge'], __( 'Badge', 'korean-jujube-story' ) );
					kjs_pp_field_text( 'certs_title', (string) $m['certs_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
					kjs_pp_field_textarea( 'certs_desc', (string) $m['certs_desc'], __( 'Mô tả', 'korean-jujube-story' ), 2 );
					kjs_pp_field_text( 'video_youtube', (string) $m['video_youtube'], __( 'YouTube URL hoặc ID', 'korean-jujube-story' ) );
					kjs_pp_field_text( 'video_title', (string) $m['video_title'], __( 'Tiêu đề video', 'korean-jujube-story' ) );
					kjs_pp_field_text( 'video_note', (string) $m['video_note'], __( 'Ghi chú video', 'korean-jujube-story' ) );
					?>
				</div>
				<div class="kjs-home-col kjs-home-col--visual">
					<?php
					kjs_pp_field_image( 'video_cover_id', (int) $m['video_cover_id'], __( 'Ảnh cover video', 'korean-jujube-story' ) );
					?>
				</div>
			</div>
		</section>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">02</span><h3><?php echo esc_html__( 'Lô hàng', 'korean-jujube-story' ); ?></h3></header>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--3">
				<?php for ( $b = 1; $b <= 3; $b++ ) : ?>
				<div class="kjs-home-col">
					<p class="kjs-home-col__label"><?php echo esc_html( sprintf( __( 'Lô hàng %d%s', 'korean-jujube-story' ), $b, 1 === $b ? ' — mới nhất' : '' ) ); ?></p>
					<?php
					kjs_pp_field_text( "batch_{$b}_code", (string) $m[ "batch_{$b}_code" ], __( 'Mã lô', 'korean-jujube-story' ) );
					kjs_pp_field_text( "batch_{$b}_region", (string) $m[ "batch_{$b}_region" ], __( 'Vùng nguyên liệu', 'korean-jujube-story' ) );
					kjs_pp_field_text( "batch_{$b}_harvest", (string) $m[ "batch_{$b}_harvest" ], __( 'Thu hoạch', 'korean-jujube-story' ) );
					kjs_pp_field_text( "batch_{$b}_import", (string) $m[ "batch_{$b}_import" ], __( 'Nhập khẩu', 'korean-jujube-story' ) );
					?>
				</div>
				<?php endfor; ?>
			</div>
		</section>

		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num"><?php echo esc_html( sprintf( '%02d', 2 + $i ) ); ?></span><h3><?php echo esc_html( sprintf( __( 'Hồ sơ chứng nhận %d', 'korean-jujube-story' ), $i ) ); ?></h3></header>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--2">
				<div class="kjs-home-col">
					<?php
					kjs_pp_field_text( "doc_{$i}_title", (string) $m[ "doc_{$i}_title" ], __( 'Tiêu đề', 'korean-jujube-story' ) );
					kjs_pp_field_text( "doc_{$i}_badge", (string) $m[ "doc_{$i}_badge" ], __( 'Badge', 'korean-jujube-story' ) );
					kjs_pp_field_textarea( "doc_{$i}_text", (string) $m[ "doc_{$i}_text" ], __( 'Mô tả', 'korean-jujube-story' ), 3 );
					kjs_pp_field_text( "doc_{$i}_issuer", (string) $m[ "doc_{$i}_issuer" ], __( 'Cơ quan / Đơn vị cấp', 'korean-jujube-story' ) );
					kjs_pp_field_text( "doc_{$i}_code", (string) $m[ "doc_{$i}_code" ], __( 'Mã hồ sơ', 'korean-jujube-story' ) );
					kjs_pp_field_text( "doc_{$i}_meta", (string) $m[ "doc_{$i}_meta" ], __( 'Ghi chú thêm (tuỳ chọn)', 'korean-jujube-story' ) );
					?>
					<input type="hidden" name="kjs_products[<?php echo esc_attr( "doc_{$i}_key" ); ?>]" value="<?php echo esc_attr( (string) $m[ "doc_{$i}_key" ] ); ?>">
				</div>
				<div class="kjs-home-col kjs-home-col--visual">
					<?php kjs_pp_field_gallery( "doc_{$i}_ids", $m[ "doc_{$i}_ids" ], __( 'Ảnh chứng nhận (hiện trong modal)', 'korean-jujube-story' ) ); ?>
				</div>
			</div>
		</section>
		<?php endfor; ?>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">07</span><h3><?php echo esc_html__( 'Tiêu đề khối hành trình', 'korean-jujube-story' ); ?></h3></header>
			<?php
			kjs_pp_field_text( 'steps_badge', (string) $m['steps_badge'], __( 'Badge', 'korean-jujube-story' ) );
			kjs_pp_field_text( 'steps_title', (string) $m['steps_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
			kjs_pp_field_textarea( 'steps_desc', (string) $m['steps_desc'], __( 'Mô tả', 'korean-jujube-story' ), 2 );
			?>
		</section>

		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num"><?php echo esc_html( sprintf( '%02d', $i + 7 ) ); ?></span><h3><?php echo esc_html( sprintf( __( 'Bước hành trình %d', 'korean-jujube-story' ), $i ) ); ?></h3></header>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--2">
				<div class="kjs-home-col">
					<?php
					kjs_pp_field_text( "step_{$i}_title", (string) $m[ "step_{$i}_title" ], __( 'Tiêu đề', 'korean-jujube-story' ) );
					kjs_pp_field_text( "step_{$i}_place", (string) $m[ "step_{$i}_place" ], __( 'Nhãn / địa điểm', 'korean-jujube-story' ) );
					kjs_pp_field_textarea( "step_{$i}_text", (string) $m[ "step_{$i}_text" ], __( 'Nội dung giới thiệu', 'korean-jujube-story' ), 4 );
					?>
				</div>
				<div class="kjs-home-col kjs-home-col--visual">
					<?php
					kjs_pp_field_image( "step_{$i}_image_id", (int) $m[ "step_{$i}_image_id" ], __( 'Ảnh chính', 'korean-jujube-story' ) );
					kjs_pp_field_gallery( "step_{$i}_ids", $m[ "step_{$i}_ids" ], __( 'Ảnh nhỏ liên quan (tối đa 6)', 'korean-jujube-story' ) );
					?>
				</div>
			</div>
		</section>
		<?php endfor; ?>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">12</span><h3><?php echo esc_html__( 'Sản phẩm nổi bật (cuối trang)', 'korean-jujube-story' ); ?></h3></header>
			<?php
			kjs_pp_field_text( 'featured_badge', (string) $m['featured_badge'], __( 'Badge', 'korean-jujube-story' ) );
			kjs_pp_field_text( 'featured_title', (string) $m['featured_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
			kjs_pp_field_textarea( 'featured_desc', (string) $m['featured_desc'], __( 'Mô tả', 'korean-jujube-story' ), 2 );
			kjs_pp_field_text( 'featured_cta', (string) $m['featured_cta'], __( 'Nút “Xem tất cả”', 'korean-jujube-story' ) );
			if ( function_exists( 'kjs_admin_product_multiselect' ) ) {
				kjs_admin_product_multiselect(
					'kjs_products[featured_ids][]',
					$m['featured_ids'],
					__( 'Chọn sản phẩm nổi bật', 'korean-jujube-story' ),
					__( 'Chọn nhiều sản phẩm để hiển thị cuối trang. Nếu để trống, dùng danh sách sản phẩm nổi bật của trang chủ.', 'korean-jujube-story' )
				);
			}
			?>
		</section>
	</div>
	<?php
}

/**
 * @param string $key   Key.
 * @param string $value Value.
 * @param string $label Label.
 */
function kjs_pp_field_text( string $key, string $value, string $label ): void {
	?>
	<p class="kjs-home-field">
		<label for="kjs_pp_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<input type="text" class="widefat" id="kjs_pp_<?php echo esc_attr( $key ); ?>" name="kjs_products[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>">
	</p>
	<?php
}

/**
 * @param string $key   Key.
 * @param string $value Value.
 * @param string $label Label.
 * @param int    $rows  Rows.
 */
function kjs_pp_field_textarea( string $key, string $value, string $label, int $rows = 3 ): void {
	?>
	<p class="kjs-home-field">
		<label for="kjs_pp_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<textarea class="widefat" rows="<?php echo (int) $rows; ?>" id="kjs_pp_<?php echo esc_attr( $key ); ?>" name="kjs_products[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $value ); ?></textarea>
	</p>
	<?php
}

/**
 * @param string $key   Key.
 * @param int    $id    Attachment ID.
 * @param string $label Label.
 */
function kjs_pp_field_image( string $key, int $id, string $label ): void {
	$url = $id > 0 ? wp_get_attachment_image_url( $id, 'medium' ) : '';
	?>
	<div class="kjs-home-field kjs-home-field--image" data-kjs-image-field>
		<span class="kjs-home-field__label"><?php echo esc_html( $label ); ?></span>
		<div class="kjs-home-meta__preview"><?php echo $url ? '<img src="' . esc_url( $url ) . '" alt="">' : '<span class="kjs-home-meta__ph">' . esc_html__( 'Chưa chọn ảnh', 'korean-jujube-story' ) . '</span>'; ?></div>
		<input type="hidden" name="kjs_products[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) $id ); ?>" data-kjs-image-id>
		<p class="kjs-home-field__actions">
			<button type="button" class="button" data-kjs-image-pick><?php echo esc_html__( 'Chọn ảnh', 'korean-jujube-story' ); ?></button>
			<button type="button" class="button" data-kjs-image-clear><?php echo esc_html__( 'Xóa', 'korean-jujube-story' ); ?></button>
		</p>
	</div>
	<?php
}

/**
 * @param string $key   Key.
 * @param int[]  $ids   IDs.
 * @param string $label Label.
 */
function kjs_pp_field_gallery( string $key, array $ids, string $label ): void {
	$ids = kjs_products_normalize_ids( $ids );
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
		<input type="hidden" name="kjs_products[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>" data-kjs-gallery-ids>
		<p class="kjs-home-field__actions">
			<button type="button" class="button" data-kjs-gallery-pick><?php echo esc_html__( 'Chọn / thêm ảnh', 'korean-jujube-story' ); ?></button>
			<button type="button" class="button" data-kjs-gallery-clear><?php echo esc_html__( 'Xóa hết', 'korean-jujube-story' ); ?></button>
		</p>
	</div>
	<?php
}

/**
 * @param int $post_id Post ID.
 */
function kjs_save_products_page_meta( int $post_id ): void {
	if ( ! isset( $_POST['kjs_products_page_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kjs_products_page_nonce'] ) ), 'kjs_products_page_save' ) ) {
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
	if ( ! isset( $_POST['kjs_products'] ) || ! is_array( $_POST['kjs_products'] ) ) {
		return;
	}

	$raw      = wp_unslash( $_POST['kjs_products'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$defaults = kjs_products_page_meta_defaults();
	$out      = array();
	foreach ( $defaults as $key => $default ) {
		if ( 'featured_ids' === $key ) {
			$out[ $key ] = function_exists( 'kjs_normalize_product_ids' )
				? kjs_normalize_product_ids( $raw[ $key ] ?? array() )
				: kjs_products_normalize_ids( $raw[ $key ] ?? array() );
			continue;
		}
		if ( false !== strpos( $key, '_ids' ) ) {
			$max         = 0 === strpos( $key, 'step_' ) ? 6 : 0;
			$out[ $key ] = kjs_products_normalize_ids( $raw[ $key ] ?? array(), $max );
			continue;
		}
		$is_id = ( strlen( $key ) >= 3 && substr( $key, -3 ) === '_id' );
		if ( $is_id ) {
			$out[ $key ] = isset( $raw[ $key ] ) ? absint( $raw[ $key ] ) : 0;
			continue;
		}
		$val = isset( $raw[ $key ] ) ? (string) $raw[ $key ] : '';
		if ( false !== strpos( $key, 'text' ) || false !== strpos( $key, 'desc' ) ) {
			$out[ $key ] = sanitize_textarea_field( $val );
		} else {
			$out[ $key ] = sanitize_text_field( $val );
		}
	}
	update_post_meta( $post_id, KJS_PRODUCTS_PAGE_META_KEY, $out );
}
add_action( 'save_post_page', 'kjs_save_products_page_meta' );
