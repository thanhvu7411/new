<?php
/**
 * Homepage editable fields (metabox on Trang chủ template).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KJS_HOME_META_KEY = '_kjs_homepage';

/**
 * Default homepage content (mirrors current static markup).
 *
 * @return array<string,mixed>
 */
function kjs_home_meta_defaults(): array {
	return array(
		// Hero.
		'hero_badge'          => 'Vùng trồng Boeun, Chungbuk · Hàn Quốc',
		'hero_script'         => 'Từ vườn táo Hàn Quốc',
		'hero_title'          => "ĐẾN THƯƠNG HIỆU\nTẠI VIỆT NAM",
		'hero_text'           => 'Korean Jujube Story là thương hiệu kết nối trực tiếp với vùng trồng Hàn Quốc và đưa nông sản về Việt Nam bằng quy trình nhập khẩu chính ngạch.',
		'hero_cta_label'      => 'Khám phá hành trình sản phẩm',
		'hero_cta_anchor'     => 'https://taohanquoc.exproweb.com/chung-nhan-va-truy-xuat/',
		'hero_image_id'       => 0,
		'hero_seal_title'     => 'KOREAN JUJUBE STORY',
		'hero_seal_sub'       => '100% Direct Orchard Sourcing',
		'hero_caption_label'  => 'Khảo sát & Tuyển chọn trực tiếp',
		'hero_caption_text'   => 'Đội ngũ đại diện làm việc trực tiếp cùng nhà vườn tại Boeun trong mùa thu hoạch chính vụ.',
		'hero_caption_img_id' => 0,
		'hero_pill'           => 'Chính ngạch',

		// Values.
		'value_1_title'       => 'Kết nối nhà vườn',
		'value_1_text'        => 'Hợp tác trực tiếp với nông trại táo đỏ tại Hàn Quốc, không qua thương lái trung gian.',
		'value_1_icon'        => 'seedling',
		'value_2_title'       => 'Nhập khẩu chính ngạch',
		'value_2_text'        => 'Đầy đủ chứng từ xuất xứ C/O, kiểm dịch thực vật và thông quan hải quan minh bạch.',
		'value_2_icon'        => 'file-circle-check',
		'value_3_title'       => 'Minh bạch chất lượng',
		'value_3_text'        => 'Công khai phiếu kiểm nghiệm an toàn thực phẩm và thông tin truy xuất từng lô hàng.',
		'value_3_icon'        => 'shield-halved',

		// Journey.
		'journey_badge'       => 'Chuỗi cung ứng khép kín & kiểm chứng thực tế',
		'journey_title'       => 'Hành Trình Sản Phẩm Từ Hàn Quốc Về Việt Nam',
		'journey_desc'        => 'Mỗi hộp táo đỏ mang thương hiệu Korean Jujube Story đều trải qua 4 bước kiểm soát nghiêm ngặt với đầy đủ bằng chứng nguồn gốc.',
		'journey_1_title'     => 'Vùng trồng tại Hàn Quốc',
		'journey_1_text'      => 'Liên kết trực tiếp với các nhà vườn tại thủ phủ táo đỏ Boeun — nơi có biên độ nhiệt ngày đêm lý tưởng và thổ nhưỡng giàu khoáng chất, thu hoạch đúng mùa vụ tháng 10 hằng năm.',
		'journey_1_place'     => 'Boeun, Chungbuk · Hàn Quốc',
		'journey_1_foot'      => 'Hợp tác nông trại bản địa',
		'journey_1_icon'      => 'location-dot',
		'journey_1_image_id'  => 0,
		'journey_2_title'     => 'Thu hoạch và sơ chế',
		'journey_2_text'      => 'Táo chín đỏ tự nhiên trên cây được tuyển chọn kích cỡ đồng đều, làm sạch và sấy khô ở nhiệt độ chuẩn giúp giữ trọn độ dẻo ngọt nguyên bản, không tẩm đường hay phụ gia.',
		'journey_2_place'     => 'Sấy khô chuẩn nhiệt độ',
		'journey_2_foot'      => 'Kiểm soát độ ẩm & phân loại',
		'journey_2_icon'      => 'temperature-high',
		'journey_2_image_id'  => 0,
		'journey_3_title'     => 'Kiểm định và nhập khẩu',
		'journey_3_text'      => 'Mỗi lô hàng nhập về Việt Nam đều đi kèm bộ chứng từ xuất xứ (C/O), kiểm dịch thực vật, tờ khai hải quan chính ngạch và phiếu kiểm nghiệm chỉ tiêu an toàn vệ sinh thực phẩm.',
		'journey_3_place'     => 'Hải quan & Kiểm nghiệm',
		'journey_3_foot'      => 'Đủ hồ sơ pháp lý',
		'journey_3_icon'      => 'file-shield',
		'journey_3_image_id'  => 0,
		'journey_4_title'     => 'Hoàn thiện tại Việt Nam',
		'journey_4_text'      => 'Đóng gói bao bì nhận diện Korean Jujube Story, in đầy đủ nhãn phụ tiếng Việt, mã lô sản xuất, bảo quản kho mát tiêu chuẩn trước khi giao đến tay khách hàng & đại lý.',
		'journey_4_place'     => '2N VINA · TP. Hồ Chí Minh',
		'journey_4_foot'      => 'Nhãn phụ & truy xuất lô hàng',
		'journey_4_icon'      => 'box',
		'journey_4_image_id'  => 0,

		// Products.
		'products_badge'      => 'Danh mục chính ngạch',
		'products_title'      => 'Sản Phẩm Nổi Bật',
		'products_desc'       => 'Tập trung chuyên sâu vào dòng Táo đỏ Hàn Quốc Boeun nguyên bản và các bộ quà tặng sức khỏe sang trọng, minh bạch nguồn gốc trên từng bao bì.',
		'products_limit'      => 8,
		'products_cat_ids'    => array(),
		'products_ids'        => array(),

		// Certifications.
		'certs_badge'         => 'Cam kết bằng hồ sơ thực tế',
		'certs_title'         => 'Chứng Nhận & Minh Bạch Nguồn Gốc',
		'certs_desc'          => 'Khách hàng và đối tác có thể kiểm tra trực tiếp hình ảnh vùng trồng và bấm xem từng bản sao hồ sơ nhập khẩu, kiểm nghiệm chất lượng của lô hàng hiện hành.',
		'certs_video_image_id'=> 0,
		'certs_video_youtube' => '',
		'certs_video_title'   => 'Giới thiệu vùng trồng táo đỏ tại Hàn Quốc | Korean Jujube Story',
		'certs_video_note'    => 'Xem tư liệu vùng trồng thực tế (02:45)',
		'certs_batch_1_code'    => '',
		'certs_batch_1_region'  => '',
		'certs_batch_1_harvest' => '',
		'certs_batch_1_import'  => '',
		'certs_batch_2_code'    => '',
		'certs_batch_2_region'  => '',
		'certs_batch_2_harvest' => '',
		'certs_batch_2_import'  => '',
		'certs_batch_3_code'    => '',
		'certs_batch_3_region'  => '',
		'certs_batch_3_harvest' => '',
		'certs_batch_3_import'  => '',
		'certs_doc_1_title'   => 'Giấy CO',
		'certs_doc_1_text'    => 'Giấy chứng nhận xuất xứ (C/O Form AK) và tờ khai hải quan thông quan cho lô táo đỏ sấy khô nhập khẩu chính ngạch.',
		'certs_doc_1_issuer'  => 'Phòng Thương mại & Công nghiệp Hàn Quốc (KCCI) & Cục Hải quan TP.HCM',
		'certs_doc_1_code'    => 'CO-KR-2026-88412 / TK-10672948120',
		'certs_doc_1_meta'    => 'Ngày cấp: 28/10/2026 · Thông quan: 04/11/2026',
		'certs_doc_1_badge'   => 'Đã xác thực',
		'certs_doc_1_ids'     => array(),
		'certs_doc_2_title'   => 'Giấy Phyto',
		'certs_doc_2_text'    => 'Giấy chứng nhận kiểm dịch thực vật (Phytosanitary Certificate) cho vùng nguyên liệu Boeun, Chungcheongbuk-do.',
		'certs_doc_2_issuer'  => 'Cơ quan Kiểm dịch Động thực vật Hàn Quốc (APQA)',
		'certs_doc_2_code'    => 'PHYTO-KR-26-094821',
		'certs_doc_2_meta'    => 'Ngày cấp: 26/10/2026',
		'certs_doc_2_badge'   => 'Hợp lệ',
		'certs_doc_2_ids'     => array(),
		'certs_doc_3_title'   => 'Phiếu Kết Quả Kiểm Nghiệm Chất Lượng Sản Phẩm',
		'certs_doc_3_text'    => 'Kết quả kiểm nghiệm vi sinh, kim loại nặng, độc tố vi nấm (Aflatoxin) và dư lượng thuốc bảo vệ thực vật đối với lô hàng đang lưu hành.',
		'certs_doc_3_issuer'  => 'Trung tâm Kỹ thuật Tiêu chuẩn Đo lường Chất lượng (QUATEST 3)',
		'certs_doc_3_code'    => 'QT26-11092-ATTP',
		'certs_doc_3_meta'    => 'Ngày cấp: 06/11/2026',
		'certs_doc_3_badge'   => 'Đạt chuẩn ATTP',
		'certs_doc_3_ids'     => array(),
		'certs_doc_4_title'   => 'Chứng nhận GAP',
		'certs_doc_4_text'    => 'Chứng nhận Thực hành nông nghiệp tốt (GAP) cho vùng trồng và quy trình canh tác táo đỏ Boeun.',
		'certs_doc_4_issuer'  => 'Kumgang Certification Co., Ltd. – Công ty TNHH/Cổ phần chứng nhận Kumgang.',
		'certs_doc_4_code'    => '1000094',
		'certs_doc_4_meta'    => 'Số chứng nhận GAP',
		'certs_doc_4_badge'   => 'GAP',
		'certs_doc_4_ids'     => array(),

		// B2B.
		'b2b_badge'           => 'Dành cho Đại lý · Nhà phân phối · Doanh nghiệp quà tặng',
		'b2b_title'           => 'HỢP TÁC CÙNG KOREAN JUJUBE STORY',
		'b2b_text'            => 'Chúng tôi kết nối trực tiếp với nhà vườn Hàn Quốc, chủ động nguồn hàng và kiểm soát quy trình nhập khẩu, mang đến giải pháp cung ứng nông sản Hàn Quốc minh bạch cho các đối tác tại Việt Nam.',
		'b2b_stat_1_value'    => '100%',
		'b2b_stat_1_text'     => 'Hóa đơn VAT & Chứng từ nhập khẩu đầy đủ',
		'b2b_stat_2_value'    => 'Chủ động',
		'b2b_stat_2_text'     => 'Nguồn hàng ổn định quanh năm từ Boeun',
		'b2b_stat_3_value'    => 'OEM / Quà Tết',
		'b2b_stat_3_text'     => 'Hỗ trợ thiết kế set quà doanh nghiệp riêng',
		'b2b_box_title'       => 'Kết nối hợp tác kinh doanh',
		'b2b_box_text'        => 'Chọn nhu cầu hợp tác phù hợp để nhận bảng chiết khấu, hồ sơ năng lực nhập khẩu và mẫu thử sản phẩm từ 2N VINA:',
		'b2b_btn_1'           => 'Đăng ký làm đại lý, sỉ',
		'b2b_btn_2'           => 'OEM / Set quà doanh nghiệp',
		'b2b_btn_3'           => 'Liên hệ hợp tác xuất nhập khẩu',
	);
}

/**
 * @param int|null $post_id Page ID.
 * @return array<string,mixed>
 */
function kjs_get_home_meta( ?int $post_id = null ): array {
	if ( null === $post_id ) {
		$post_id = (int) get_queried_object_id();
	}
	if ( $post_id < 1 ) {
		$post_id = (int) get_option( 'page_on_front' );
	}
	$stored = $post_id > 0 ? get_post_meta( $post_id, KJS_HOME_META_KEY, true ) : array();
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	$defaults = kjs_home_meta_defaults();
	$out      = array_merge( $defaults, $stored );
	if ( ! array_key_exists( 'certs_batch_1_code', $stored ) && ! empty( $stored['certs_batch_code'] ) ) {
		$out['certs_batch_1_code']    = (string) $stored['certs_batch_code'];
		$out['certs_batch_1_region']  = (string) ( $stored['certs_batch_region'] ?? '' );
		$out['certs_batch_1_harvest'] = (string) ( $stored['certs_batch_harvest'] ?? '' );
		$out['certs_batch_1_import']  = (string) ( $stored['certs_batch_import'] ?? '' );
	}
	// Normalize types.
	$out['hero_image_id']        = absint( $out['hero_image_id'] ?? 0 );
	$out['hero_caption_img_id']  = absint( $out['hero_caption_img_id'] ?? 0 );
	$out['certs_video_image_id'] = absint( $out['certs_video_image_id'] ?? 0 );
	$out['products_limit']       = max( 1, min( 24, absint( $out['products_limit'] ?? 8 ) ) );
	$cats                        = $out['products_cat_ids'] ?? array();
	if ( ! is_array( $cats ) ) {
		$cats = array();
	}
	$out['products_cat_ids'] = array_values( array_filter( array_map( 'absint', $cats ) ) );
	$out['products_ids']     = kjs_normalize_product_ids( $out['products_ids'] ?? array() );
	for ( $i = 1; $i <= 4; $i++ ) {
		$out[ "journey_{$i}_image_id" ] = absint( $out[ "journey_{$i}_image_id" ] ?? 0 );
		$out[ "journey_{$i}_icon" ]     = kjs_normalize_fa_icon( (string) ( $out[ "journey_{$i}_icon" ] ?? '' ), (string) $defaults[ "journey_{$i}_icon" ] );
		$out[ "certs_doc_{$i}_ids" ]    = kjs_home_normalize_ids( $out[ "certs_doc_{$i}_ids" ] ?? array() );
	}
	for ( $i = 1; $i <= 3; $i++ ) {
		$out[ "value_{$i}_icon" ] = kjs_normalize_fa_icon( (string) ( $out[ "value_{$i}_icon" ] ?? '' ), (string) $defaults[ "value_{$i}_icon" ] );
	}
	return $out;
}

/**
 * Normalize comma-string or array of attachment IDs.
 *
 * @param mixed $raw Raw IDs.
 * @return int[]
 */
function kjs_home_normalize_ids( $raw ): array {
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
 * Homepage certs docs payload for JS modals (desktop + mobile).
 *
 * @param array<string,mixed>|null $meta Meta; null = load current homepage.
 * @return array<string,array<string,mixed>>
 */
function kjs_home_certs_docs_js_payload( ?array $meta = null ): array {
	if ( null === $meta ) {
		$meta = kjs_get_home_meta();
	}
	$keys = array( 1 => 'import', 2 => 'orchard', 3 => 'quality', 4 => 'traceability' );
	$out  = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$key    = $keys[ $i ];
		$images = array();
		$ids    = kjs_home_normalize_ids( $meta[ "certs_doc_{$i}_ids" ] ?? array() );
		foreach ( $ids as $id ) {
			$full = wp_get_attachment_image_url( $id, 'full' );
			if ( ! $full ) {
				continue;
			}
			$alt = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
			$images[] = array(
				'src' => $full,
				'alt' => $alt ? $alt : (string) ( $meta[ "certs_doc_{$i}_title" ] ?? '' ),
			);
		}
		$out[ $key ] = array(
			'title'  => (string) ( $meta[ "certs_doc_{$i}_title" ] ?? '' ),
			'badge'  => (string) ( $meta[ "certs_doc_{$i}_badge" ] ?? '' ),
			'text'   => (string) ( $meta[ "certs_doc_{$i}_text" ] ?? '' ),
			'issuer' => (string) ( $meta[ "certs_doc_{$i}_issuer" ] ?? '' ),
			'code'   => (string) ( $meta[ "certs_doc_{$i}_code" ] ?? '' ),
			'meta'   => (string) ( $meta[ "certs_doc_{$i}_meta" ] ?? '' ),
			'images' => $images,
		);
	}
	return $out;
}

/**
 * Optional note on cert list cards (e.g. Ngày cấp) — not issuer/code.
 *
 * @param string $meta Note line.
 */
function kjs_echo_cert_doc_list_meta( string $meta ): void {
	$meta = trim( $meta );
	if ( '' === $meta ) {
		return;
	}
	echo '<p class="text-[11px] text-stone-500 mt-1.5 mb-0 font-medium">' . esc_html( $meta ) . '</p>';
}

/**
 * Chứng nhận & truy xuất marketing URL (hero CTA, journey step links).
 */
function kjs_cert_traceability_page_url(): string {
	return 'https://taohanquoc.exproweb.com/chung-nhan-va-truy-xuat/';
}

/**
 * Resolved hero CTA href (fallback when meta still uses #journey).
 */
function kjs_home_hero_cta_url(): string {
	$raw = trim( (string) kjs_home( 'hero_cta_anchor', '' ) );
	if ( '' === $raw || '#journey' === $raw ) {
		return kjs_cert_traceability_page_url();
	}
	if ( str_starts_with( $raw, '#' ) ) {
		return $raw;
	}
	return $raw;
}

/**
 * Point stored hero CTA at chứng nhận page after deploy.
 */
function kjs_upgrade_homepage_hero_cta(): void {
	$target = kjs_cert_traceability_page_url();
	$pages  = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => array( 'publish', 'draft', 'private' ),
			'posts_per_page' => -1,
			'meta_key'       => '_wp_page_template',
			'meta_value'     => 'page-templates/homepage.php',
			'fields'         => 'ids',
		)
	);
	foreach ( $pages as $page_id ) {
		$page_id = (int) $page_id;
		$meta    = get_post_meta( $page_id, KJS_HOME_META_KEY, true );
		if ( ! is_array( $meta ) ) {
			continue;
		}
		$anchor = trim( (string) ( $meta['hero_cta_anchor'] ?? '' ) );
		if ( '#journey' === $anchor || '' === $anchor ) {
			$meta['hero_cta_anchor'] = $target;
			update_post_meta( $page_id, KJS_HOME_META_KEY, $meta );
		}
	}
}

/**
 * @param string $key Meta key.
 * @param mixed  $default Fallback.
 * @return mixed
 */
function kjs_home( string $key, $default = '' ) {
	$meta = kjs_get_home_meta();
	return array_key_exists( $key, $meta ) ? $meta[ $key ] : $default;
}

/**
 * Whether a homepage text field has visible content.
 *
 * @param string $key Meta key.
 */
function kjs_home_filled( string $key ): bool {
	return '' !== trim( (string) kjs_home( $key ) );
}

/**
 * Attachment URL helper.
 */
function kjs_home_img_url( $id, string $size = 'large', string $fallback = '' ): string {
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
 * Hero overlay seal (góc trên ảnh) — ẩn khi không có chữ.
 */
function kjs_home_hero_seal_visible(): bool {
	return '' !== trim( (string) kjs_home( 'hero_seal_title' ) )
		|| '' !== trim( (string) kjs_home( 'hero_seal_sub' ) );
}

/**
 * Hero caption bar (khối dưới ảnh) — ẩn khi không có nhãn / mô tả / ảnh / pill.
 *
 * @param string $context `desktop` hoặc `mobile` (mobile không có pill).
 */
function kjs_home_hero_caption_visible( string $context = 'desktop' ): bool {
	if ( absint( kjs_home( 'hero_caption_img_id' ) ) > 0 ) {
		return true;
	}
	if ( kjs_home_filled( 'hero_caption_label' ) || kjs_home_filled( 'hero_caption_text' ) ) {
		return true;
	}
	if ( 'mobile' === $context && kjs_home_filled( 'hero_seal_title' ) ) {
		return true;
	}
	if ( 'desktop' === $context && kjs_home_filled( 'hero_pill' ) ) {
		return true;
	}
	return false;
}

/**
 * Whether current admin screen is the homepage editor.
 *
 * @param WP_Post|null $post Post.
 */
function kjs_is_homepage_edit_screen( $post = null ): bool {
	if ( ! $post instanceof WP_Post ) {
		global $post;
	}
	if ( ! $post instanceof WP_Post || 'page' !== $post->post_type ) {
		return false;
	}
	$tpl = get_page_template_slug( $post->ID );
	if ( 'page-templates/homepage.php' === $tpl ) {
		return true;
	}
	return (int) get_option( 'page_on_front' ) === (int) $post->ID;
}

/**
 * Product categories available for homepage filter.
 *
 * @return WP_Term[]
 */
function kjs_home_product_filter_terms( string $context = 'desktop' ): array {
	$meta = kjs_get_home_meta();
	$ids  = $meta['products_cat_ids'];
	$args = array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'orderby'    => 'name',
		'order'      => 'ASC',
	);
	if ( $ids ) {
		$args['include']    = $ids;
		$args['hide_empty'] = false;
	}
	$terms = get_terms( $args );
	if ( is_wp_error( $terms ) || ! is_array( $terms ) ) {
		return array();
	}
	if ( 'mobile' === $context ) {
		$terms = kjs_home_product_filter_terms_mobile_order( $terms );
	}
	return $terms;
}

/**
 * Mobile homepage tabs: dried jujube first, then combo, then gift boxes.
 *
 * @param WP_Term[] $terms Category terms.
 * @return WP_Term[]
 */
function kjs_home_product_filter_terms_mobile_order( array $terms ): array {
	$rank = array(
		'tao-do-say-kho'  => 0,
		'combo-suc-khoe'  => 1,
		'hop-qua-cao-cap' => 2,
	);
	usort(
		$terms,
		static function ( $a, $b ) use ( $rank ): int {
			$a_rank = $rank[ $a->slug ] ?? 100;
			$b_rank = $rank[ $b->slug ] ?? 100;
			if ( $a_rank === $b_rank ) {
				return strcasecmp( (string) $a->name, (string) $b->name );
			}
			return $a_rank <=> $b_rank;
		}
	);
	return $terms;
}

/**
 * Mobile featured products follow the same group order as the mobile tabs.
 *
 * @param WP_Query $query Homepage product query.
 */
function kjs_home_products_apply_mobile_order( WP_Query $query ): void {
	if ( empty( $query->posts ) || ! is_array( $query->posts ) ) {
		return;
	}
	$rank = array(
		'tao-do-say-kho'  => 0,
		'combo-suc-khoe'  => 1,
		'hop-qua-cao-cap' => 2,
	);
	usort(
		$query->posts,
		static function ( $a, $b ) use ( $rank ): int {
			$a_rank = 100;
			$b_rank = 100;
			foreach ( array( $a, $b ) as $index => $post ) {
				$slugs = wp_get_post_terms( (int) $post->ID, 'product_cat', array( 'fields' => 'slugs' ) );
				$best  = 100;
				if ( is_array( $slugs ) ) {
					foreach ( $slugs as $slug ) {
						if ( isset( $rank[ $slug ] ) && $rank[ $slug ] < $best ) {
							$best = $rank[ $slug ];
						}
					}
				}
				if ( 0 === $index ) {
					$a_rank = $best;
				} else {
					$b_rank = $best;
				}
			}
			if ( $a_rank === $b_rank ) {
				return ( (int) $a->menu_order <=> (int) $b->menu_order ) ?: strcasecmp( (string) $a->post_title, (string) $b->post_title );
			}
			return $a_rank <=> $b_rank;
		}
	);
	$query->rewind_posts();
}

/**
 * Normalize product ID lists from meta / form input.
 *
 * @param mixed $raw Raw IDs.
 * @param int   $max Max count (0 = unlimited).
 * @return int[]
 */
function kjs_normalize_product_ids( $raw, int $max = 48 ): array {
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
 * Published products for admin multi-select.
 *
 * @return array<int,string> ID => label.
 */
function kjs_admin_product_choices(): array {
	if ( ! post_type_exists( 'product' ) ) {
		return array();
	}
	$posts = get_posts(
		array(
			'post_type'              => 'product',
			'post_status'            => 'publish',
			'posts_per_page'         => 200,
			'orderby'                => 'title',
			'order'                  => 'ASC',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);
	$out = array();
	foreach ( $posts as $post ) {
		$out[ (int) $post->ID ] = $post->post_title ? $post->post_title : ( '#' . $post->ID );
	}
	return $out;
}

/**
 * Admin multi-select for products.
 *
 * @param string $name     Input name attribute, e.g. kjs_home[products_ids][].
 * @param int[]  $selected Selected IDs (order preserved).
 * @param string $label    Label.
 * @param string $help     Help text.
 */
function kjs_admin_product_multiselect( string $name, array $selected, string $label, string $help = '' ): void {
	$choices  = kjs_admin_product_choices();
	$selected = kjs_normalize_product_ids( $selected );
	// Keep selected-but-missing products visible.
	foreach ( $selected as $id ) {
		if ( ! isset( $choices[ $id ] ) ) {
			$choices[ $id ] = sprintf(
				/* translators: %d: product ID */
				__( 'Sản phẩm #%d (không còn xuất bản?)', 'korean-jujube-story' ),
				$id
			);
		}
	}
	// Selected first (saved order), then remaining A–Z.
	$ordered = array();
	foreach ( $selected as $id ) {
		if ( isset( $choices[ $id ] ) ) {
			$ordered[ $id ] = $choices[ $id ];
			unset( $choices[ $id ] );
		}
	}
	foreach ( $choices as $id => $title ) {
		$ordered[ $id ] = $title;
	}
	$field_id = 'kjs_pm_' . substr( md5( $name ), 0, 10 );
	?>
	<div class="kjs-home-field kjs-home-field--products">
		<label for="<?php echo esc_attr( $field_id ); ?>"><?php echo esc_html( $label ); ?></label>
		<?php if ( $help ) : ?>
		<p class="description"><?php echo esc_html( $help ); ?></p>
		<?php endif; ?>
		<?php if ( ! $ordered ) : ?>
			<p class="description"><?php echo esc_html__( 'Chưa có sản phẩm WooCommerce nào.', 'korean-jujube-story' ); ?></p>
		<?php else : ?>
			<select
				id="<?php echo esc_attr( $field_id ); ?>"
				class="kjs-product-multiselect widefat"
				name="<?php echo esc_attr( $name ); ?>"
				multiple
				size="10"
			>
				<?php foreach ( $ordered as $id => $title ) : ?>
					<option value="<?php echo esc_attr( (string) $id ); ?>" <?php selected( in_array( (int) $id, $selected, true ) ); ?>>
						<?php echo esc_html( $title ); ?>
					</option>
				<?php endforeach; ?>
			</select>
			<p class="description"><?php echo esc_html__( 'Giữ Ctrl/Cmd (Windows) hoặc Cmd (Mac) để chọn nhiều. Thứ tự hiển thị theo thứ tự các mục đã chọn trong danh sách đã lưu.', 'korean-jujube-story' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Query products by explicit IDs (preserves order).
 *
 * @param int[] $ids Product IDs.
 */
function kjs_products_query_by_ids( array $ids ): WP_Query {
	$ids = kjs_normalize_product_ids( $ids );
	if ( ! $ids ) {
		return new WP_Query( array( 'post__in' => array( 0 ) ) );
	}
	return new WP_Query(
		array(
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'post__in'            => $ids,
			'orderby'             => 'post__in',
			'posts_per_page'      => count( $ids ),
			'ignore_sticky_posts' => 1,
		)
	);
}

/**
 * Homepage product query.
 */
function kjs_home_products_query(): WP_Query {
	$meta = kjs_get_home_meta();
	$ids  = kjs_normalize_product_ids( $meta['products_ids'] ?? array() );
	if ( $ids ) {
		return kjs_products_query_by_ids( $ids );
	}

	$args = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'posts_per_page'      => (int) $meta['products_limit'],
		'ignore_sticky_posts' => 1,
		'orderby'             => 'menu_order title',
		'order'               => 'ASC',
	);
	if ( ! empty( $meta['products_cat_ids'] ) ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'product_cat',
				'field'    => 'term_id',
				'terms'    => $meta['products_cat_ids'],
			),
		);
	}
	return new WP_Query( $args );
}

/**
 * Category slugs for a product (space-separated for data-cats).
 */
function kjs_product_cat_slugs( int $product_id ): string {
	$terms = get_the_terms( $product_id, 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	return implode( ' ', wp_list_pluck( $terms, 'slug' ) );
}

/**
 * Homepage content metabox is registered centrally in page-editor-admin.php
 * so it can appear when the Trang chủ template is selected on any page.
 */

/**
 * Keep metabox expanded.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function kjs_homepage_metabox_classes( array $classes ): array {
	return array_values( array_diff( $classes, array( 'closed' ) ) );
}
add_filter( 'postbox_classes_page_kjs_homepage_fields', 'kjs_homepage_metabox_classes' );

/**
 * @param WP_Post $post Post.
 */
function kjs_render_homepage_metabox( $post ): void {
	$m = kjs_get_home_meta( (int) $post->ID );
	wp_nonce_field( 'kjs_home_meta_save', 'kjs_home_meta_nonce' );
	?>
	<div class="kjs-home-meta" data-kjs-home-meta>
		<p class="kjs-home-meta__intro description"><?php echo esc_html__( 'Layout field bám theo cấu trúc trang chủ. Phần Sản phẩm nổi bật: chọn thủ công nhiều sản phẩm (khuyến nghị). Bấm Cập nhật để lưu.', 'korean-jujube-story' ); ?></p>

		<section class="kjs-home-sec kjs-home-sec--hero">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">01</span><h3><?php echo esc_html__( 'Hero', 'korean-jujube-story' ); ?></h3></header>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--2">
				<div class="kjs-home-col">
					<p class="kjs-home-col__label"><?php echo esc_html__( 'Cột chữ (trái)', 'korean-jujube-story' ); ?></p>
					<?php
					kjs_home_field_text( 'hero_badge', (string) $m['hero_badge'], __( 'Badge', 'korean-jujube-story' ) );
					kjs_home_field_text( 'hero_script', (string) $m['hero_script'], __( 'Dòng script', 'korean-jujube-story' ) );
					kjs_home_field_textarea( 'hero_title', (string) $m['hero_title'], __( 'Tiêu đề lớn', 'korean-jujube-story' ), 2 );
					kjs_home_field_textarea( 'hero_text', (string) $m['hero_text'], __( 'Mô tả', 'korean-jujube-story' ), 3 );
					kjs_home_field_text( 'hero_cta_label', (string) $m['hero_cta_label'], __( 'Nút CTA', 'korean-jujube-story' ) );
					kjs_home_field_text( 'hero_cta_anchor', (string) $m['hero_cta_anchor'], __( 'Link CTA', 'korean-jujube-story' ) );
					?>
				</div>
				<div class="kjs-home-col kjs-home-col--visual">
					<p class="kjs-home-col__label"><?php echo esc_html__( 'Cột ảnh (phải)', 'korean-jujube-story' ); ?></p>
					<?php
					kjs_home_field_image( 'hero_image_id', (int) $m['hero_image_id'], __( 'Ảnh hero chính', 'korean-jujube-story' ) );
					kjs_home_field_text( 'hero_seal_title', (string) $m['hero_seal_title'], __( 'Seal — tiêu đề', 'korean-jujube-story' ) );
					kjs_home_field_text( 'hero_seal_sub', (string) $m['hero_seal_sub'], __( 'Seal — phụ đề', 'korean-jujube-story' ) );
					kjs_home_field_image( 'hero_caption_img_id', (int) $m['hero_caption_img_id'], __( 'Ảnh caption', 'korean-jujube-story' ) );
					kjs_home_field_text( 'hero_caption_label', (string) $m['hero_caption_label'], __( 'Caption — nhãn', 'korean-jujube-story' ) );
					kjs_home_field_textarea( 'hero_caption_text', (string) $m['hero_caption_text'], __( 'Caption — nội dung', 'korean-jujube-story' ), 2 );
					kjs_home_field_text( 'hero_pill', (string) $m['hero_pill'], __( 'Pill góc phải', 'korean-jujube-story' ) );
					?>
				</div>
			</div>
		</section>

		<section class="kjs-home-sec kjs-home-sec--values">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">02</span><h3><?php echo esc_html__( '3 giá trị cốt lõi', 'korean-jujube-story' ); ?></h3></header>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--3">
				<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
				<div class="kjs-home-card">
					<p class="kjs-home-card__title"><?php echo esc_html( sprintf( __( 'Trụ cột %d', 'korean-jujube-story' ), $i ) ); ?></p>
					<?php
					kjs_admin_fa_icon_picker( "kjs_home[value_{$i}_icon]", (string) $m[ "value_{$i}_icon" ], __( 'Icon Font Awesome', 'korean-jujube-story' ) );
					kjs_home_field_text( "value_{$i}_title", (string) $m[ "value_{$i}_title" ], __( 'Tiêu đề', 'korean-jujube-story' ) );
					kjs_home_field_textarea( "value_{$i}_text", (string) $m[ "value_{$i}_text" ], __( 'Mô tả', 'korean-jujube-story' ), 2 );
					?>
				</div>
				<?php endfor; ?>
			</div>
		</section>

		<section class="kjs-home-sec kjs-home-sec--journey">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">03</span><h3><?php echo esc_html__( 'Hành trình sản phẩm', 'korean-jujube-story' ); ?></h3></header>
			<div class="kjs-home-sec__intro">
				<?php
				kjs_home_field_text( 'journey_badge', (string) $m['journey_badge'], __( 'Badge', 'korean-jujube-story' ) );
				kjs_home_field_text( 'journey_title', (string) $m['journey_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
				kjs_home_field_textarea( 'journey_desc', (string) $m['journey_desc'], __( 'Mô tả', 'korean-jujube-story' ), 2 );
				?>
			</div>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--4">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<div class="kjs-home-card">
					<p class="kjs-home-card__title"><?php echo esc_html( sprintf( __( 'Bước %02d', 'korean-jujube-story' ), $i ) ); ?></p>
					<?php
					kjs_home_field_image( "journey_{$i}_image_id", (int) $m[ "journey_{$i}_image_id" ], __( 'Ảnh', 'korean-jujube-story' ) );
					kjs_home_field_text( "journey_{$i}_place", (string) $m[ "journey_{$i}_place" ], __( 'Nhãn ảnh dưới', 'korean-jujube-story' ) );
					kjs_home_field_text( "journey_{$i}_title", (string) $m[ "journey_{$i}_title" ], __( 'Tiêu đề', 'korean-jujube-story' ) );
					kjs_home_field_textarea( "journey_{$i}_text", (string) $m[ "journey_{$i}_text" ], __( 'Mô tả', 'korean-jujube-story' ), 3 );
					kjs_home_field_text( "journey_{$i}_foot", (string) $m[ "journey_{$i}_foot" ], __( 'Dòng chân', 'korean-jujube-story' ) );
					kjs_admin_fa_icon_picker( "kjs_home[journey_{$i}_icon]", (string) $m[ "journey_{$i}_icon" ], __( 'Icon Font Awesome', 'korean-jujube-story' ) );
					?>
				</div>
				<?php endfor; ?>
			</div>
		</section>

		<section class="kjs-home-sec kjs-home-sec--products">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">04</span><h3><?php echo esc_html__( 'Sản phẩm nổi bật', 'korean-jujube-story' ); ?></h3></header>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--2">
				<div class="kjs-home-col">
					<p class="kjs-home-col__label"><?php echo esc_html__( 'Tiêu đề section', 'korean-jujube-story' ); ?></p>
					<?php
					kjs_home_field_text( 'products_badge', (string) $m['products_badge'], __( 'Eyebrow', 'korean-jujube-story' ) );
					kjs_home_field_text( 'products_title', (string) $m['products_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
					kjs_home_field_textarea( 'products_desc', (string) $m['products_desc'], __( 'Mô tả', 'korean-jujube-story' ), 2 );
					kjs_home_field_text( 'products_limit', (string) $m['products_limit'], __( 'Số SP tối đa (khi chưa chọn thủ công)', 'korean-jujube-story' ) );
					?>
				</div>
				<div class="kjs-home-col">
					<p class="kjs-home-col__label"><?php echo esc_html__( 'Filter danh mục (pills)', 'korean-jujube-story' ); ?></p>
					<p class="description"><?php echo esc_html__( 'Chỉ dùng cho nút lọc trên giao diện. Query sản phẩm ưu tiên danh sách chọn thủ công bên dưới.', 'korean-jujube-story' ); ?></p>
					<div class="kjs-home-meta__checks">
						<?php
						$all_cats = get_terms(
							array(
								'taxonomy'   => 'product_cat',
								'hide_empty' => false,
								'orderby'    => 'name',
							)
						);
						$selected = $m['products_cat_ids'];
						if ( ! is_wp_error( $all_cats ) ) {
							foreach ( $all_cats as $term ) {
								if ( 'uncategorized' === $term->slug ) {
									continue;
								}
								printf(
									'<label class="kjs-home-pill-check"><input type="checkbox" name="kjs_home[products_cat_ids][]" value="%1$d"%2$s> %3$s <em>(%4$d)</em></label>',
									(int) $term->term_id,
									checked( in_array( (int) $term->term_id, $selected, true ), true, false ),
									esc_html( $term->name ),
									(int) $term->count
								);
							}
						}
						?>
					</div>
				</div>
			</div>
			<?php
			kjs_admin_product_multiselect(
				'kjs_home[products_ids][]',
				$m['products_ids'],
				__( 'Chọn sản phẩm nổi bật', 'korean-jujube-story' ),
				__( 'Chọn nhiều sản phẩm để hiển thị. Nếu để trống, hệ thống lấy theo danh mục + số lượng tối đa (cũ).', 'korean-jujube-story' )
			);
			?>
		</section>

		<section class="kjs-home-sec kjs-home-sec--certs">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">05</span><h3><?php echo esc_html__( 'Chứng nhận & truy xuất', 'korean-jujube-story' ); ?></h3></header>
			<div class="kjs-home-sec__intro">
				<?php
				kjs_home_field_text( 'certs_badge', (string) $m['certs_badge'], __( 'Badge', 'korean-jujube-story' ) );
				kjs_home_field_text( 'certs_title', (string) $m['certs_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
				kjs_home_field_textarea( 'certs_desc', (string) $m['certs_desc'], __( 'Mô tả', 'korean-jujube-story' ), 2 );
				?>
			</div>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--certs">
				<div class="kjs-home-col kjs-home-col--visual">
					<p class="kjs-home-col__label"><?php echo esc_html__( 'Cột trái — video & lô hàng', 'korean-jujube-story' ); ?></p>
					<?php
					kjs_home_field_image( 'certs_video_image_id', (int) $m['certs_video_image_id'], __( 'Ảnh cover video', 'korean-jujube-story' ) );
					kjs_home_field_text( 'certs_video_youtube', (string) $m['certs_video_youtube'], __( 'YouTube URL hoặc ID', 'korean-jujube-story' ) );
					kjs_home_field_text( 'certs_video_title', (string) $m['certs_video_title'], __( 'Tiêu đề video', 'korean-jujube-story' ) );
					kjs_home_field_text( 'certs_video_note', (string) $m['certs_video_note'], __( 'Ghi chú video', 'korean-jujube-story' ) );
					for ( $b = 1; $b <= 3; $b++ ) {
						echo '<p class="kjs-home-col__label">' . esc_html( sprintf( __( 'Lô hàng %d%s', 'korean-jujube-story' ), $b, 1 === $b ? ' — mới nhất' : '' ) ) . '</p>';
						kjs_home_field_text( "certs_batch_{$b}_code", (string) $m[ "certs_batch_{$b}_code" ], __( 'Mã lô', 'korean-jujube-story' ) );
						kjs_home_field_text( "certs_batch_{$b}_region", (string) $m[ "certs_batch_{$b}_region" ], __( 'Vùng nguyên liệu', 'korean-jujube-story' ) );
						kjs_home_field_text( "certs_batch_{$b}_harvest", (string) $m[ "certs_batch_{$b}_harvest" ], __( 'Thu hoạch', 'korean-jujube-story' ) );
						kjs_home_field_text( "certs_batch_{$b}_import", (string) $m[ "certs_batch_{$b}_import" ], __( 'Nhập khẩu', 'korean-jujube-story' ) );
					}
					?>
				</div>
				<div class="kjs-home-col">
					<p class="kjs-home-col__label"><?php echo esc_html__( 'Cột phải — 4 hồ sơ', 'korean-jujube-story' ); ?></p>
					<div class="kjs-home-docs">
						<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
						<div class="kjs-home-card kjs-home-card--doc">
							<p class="kjs-home-card__title"><?php echo esc_html( sprintf( __( 'Hồ sơ %d', 'korean-jujube-story' ), $i ) ); ?></p>
							<?php
							kjs_home_field_text( "certs_doc_{$i}_title", (string) $m[ "certs_doc_{$i}_title" ], __( 'Tiêu đề', 'korean-jujube-story' ) );
							kjs_home_field_text( "certs_doc_{$i}_badge", (string) $m[ "certs_doc_{$i}_badge" ], __( 'Badge', 'korean-jujube-story' ) );
							kjs_home_field_textarea( "certs_doc_{$i}_text", (string) $m[ "certs_doc_{$i}_text" ], __( 'Mô tả', 'korean-jujube-story' ), 2 );
							kjs_home_field_text( "certs_doc_{$i}_issuer", (string) $m[ "certs_doc_{$i}_issuer" ], __( 'Cơ quan / Đơn vị cấp', 'korean-jujube-story' ) );
							kjs_home_field_text( "certs_doc_{$i}_code", (string) $m[ "certs_doc_{$i}_code" ], __( 'Mã hồ sơ', 'korean-jujube-story' ) );
							kjs_home_field_text( "certs_doc_{$i}_meta", (string) $m[ "certs_doc_{$i}_meta" ], __( 'Ghi chú thêm (tuỳ chọn)', 'korean-jujube-story' ) );
							kjs_home_field_gallery( "certs_doc_{$i}_ids", $m[ "certs_doc_{$i}_ids" ], __( 'Ảnh giấy chứng nhận (hiện trong modal)', 'korean-jujube-story' ) );
							?>
						</div>
						<?php endfor; ?>
					</div>
				</div>
			</div>
		</section>

		<section class="kjs-home-sec kjs-home-sec--b2b">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">06</span><h3><?php echo esc_html__( 'Hợp tác B2B', 'korean-jujube-story' ); ?></h3></header>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--2">
				<div class="kjs-home-col">
					<p class="kjs-home-col__label"><?php echo esc_html__( 'Nội dung trái', 'korean-jujube-story' ); ?></p>
					<?php
					kjs_home_field_text( 'b2b_badge', (string) $m['b2b_badge'], __( 'Badge', 'korean-jujube-story' ) );
					kjs_home_field_text( 'b2b_title', (string) $m['b2b_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
					kjs_home_field_textarea( 'b2b_text', (string) $m['b2b_text'], __( 'Mô tả', 'korean-jujube-story' ), 3 );
					?>
					<div class="kjs-home-sec__grid kjs-home-sec__grid--3 kjs-home-stats">
						<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
						<div class="kjs-home-card kjs-home-card--stat">
							<?php
							kjs_home_field_text( "b2b_stat_{$i}_value", (string) $m[ "b2b_stat_{$i}_value" ], sprintf( __( 'Stat %d', 'korean-jujube-story' ), $i ) );
							kjs_home_field_text( "b2b_stat_{$i}_text", (string) $m[ "b2b_stat_{$i}_text" ], __( 'Mô tả', 'korean-jujube-story' ) );
							?>
						</div>
						<?php endfor; ?>
					</div>
				</div>
				<div class="kjs-home-col kjs-home-col--box">
					<p class="kjs-home-col__label"><?php echo esc_html__( 'Box nút phải', 'korean-jujube-story' ); ?></p>
					<?php
					kjs_home_field_text( 'b2b_box_title', (string) $m['b2b_box_title'], __( 'Tiêu đề box', 'korean-jujube-story' ) );
					kjs_home_field_textarea( 'b2b_box_text', (string) $m['b2b_box_text'], __( 'Mô tả box', 'korean-jujube-story' ), 2 );
					kjs_home_field_text( 'b2b_btn_1', (string) $m['b2b_btn_1'], __( 'Nút 1', 'korean-jujube-story' ) );
					kjs_home_field_text( 'b2b_btn_2', (string) $m['b2b_btn_2'], __( 'Nút 2', 'korean-jujube-story' ) );
					kjs_home_field_text( 'b2b_btn_3', (string) $m['b2b_btn_3'], __( 'Nút 3', 'korean-jujube-story' ) );
					?>
				</div>
			</div>
		</section>
	</div>
	<?php
}

function kjs_home_field_text( string $key, string $value, string $label ): void {
	?>
	<p class="kjs-home-field">
		<label for="kjs_home_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<input type="text" class="widefat" id="kjs_home_<?php echo esc_attr( $key ); ?>" name="kjs_home[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>">
	</p>
	<?php
}

function kjs_home_field_textarea( string $key, string $value, string $label, int $rows = 3 ): void {
	?>
	<p class="kjs-home-field">
		<label for="kjs_home_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<textarea class="widefat" rows="<?php echo (int) $rows; ?>" id="kjs_home_<?php echo esc_attr( $key ); ?>" name="kjs_home[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $value ); ?></textarea>
	</p>
	<?php
}

function kjs_home_field_image( string $key, int $id, string $label ): void {
	$url = $id > 0 ? wp_get_attachment_image_url( $id, 'medium' ) : '';
	?>
	<div class="kjs-home-field kjs-home-field--image" data-kjs-image-field>
		<span class="kjs-home-field__label"><?php echo esc_html( $label ); ?></span>
		<div class="kjs-home-meta__preview"><?php echo $url ? '<img src="' . esc_url( $url ) . '" alt="">' : '<span class="kjs-home-meta__ph">' . esc_html__( 'Chưa chọn ảnh', 'korean-jujube-story' ) . '</span>'; ?></div>
		<input type="hidden" name="kjs_home[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) $id ); ?>" data-kjs-image-id>
		<p class="kjs-home-field__actions">
			<button type="button" class="button" data-kjs-image-pick><?php echo esc_html__( 'Chọn ảnh', 'korean-jujube-story' ); ?></button>
			<button type="button" class="button" data-kjs-image-clear><?php echo esc_html__( 'Xóa', 'korean-jujube-story' ); ?></button>
		</p>
	</div>
	<?php
}

/**
 * Gallery field (multi-image) for homepage meta.
 *
 * @param string $key   Field key.
 * @param mixed  $ids   Attachment IDs.
 * @param string $label Label.
 */
function kjs_home_field_gallery( string $key, $ids, string $label ): void {
	$ids = kjs_home_normalize_ids( $ids );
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
		<input type="hidden" name="kjs_home[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>" data-kjs-gallery-ids>
		<p class="kjs-home-field__actions">
			<button type="button" class="button" data-kjs-gallery-pick><?php echo esc_html__( 'Chọn / thêm ảnh', 'korean-jujube-story' ); ?></button>
			<button type="button" class="button" data-kjs-gallery-clear><?php echo esc_html__( 'Xóa hết', 'korean-jujube-story' ); ?></button>
		</p>
	</div>
	<?php
}

/**
 * Sanitize homepage meta input array.
 *
 * @param array<string,mixed> $raw Raw input.
 * @return array<string,mixed>
 */
function kjs_sanitize_home_meta_input( array $raw ): array {
	$defaults = kjs_home_meta_defaults();
	$out      = array();

	foreach ( $defaults as $key => $default ) {
		if ( 'products_cat_ids' === $key ) {
			$cats          = isset( $raw['products_cat_ids'] ) && is_array( $raw['products_cat_ids'] ) ? $raw['products_cat_ids'] : array();
			$out[ $key ] = array_values( array_unique( array_filter( array_map( 'absint', $cats ) ) ) );
			continue;
		}
		if ( 'products_ids' === $key ) {
			$out[ $key ] = kjs_normalize_product_ids( $raw['products_ids'] ?? array() );
			continue;
		}
		if ( strlen( $key ) >= 4 && substr( $key, -4 ) === '_ids' ) {
			$out[ $key ] = kjs_home_normalize_ids( $raw[ $key ] ?? array() );
			continue;
		}
		$is_id_key = ( strlen( $key ) >= 3 && substr( $key, -3 ) === '_id' );
		if ( $is_id_key || 'products_limit' === $key ) {
			$out[ $key ] = isset( $raw[ $key ] ) ? absint( $raw[ $key ] ) : 0;
			if ( 'products_limit' === $key ) {
				$out[ $key ] = max( 1, min( 24, $out[ $key ] ? $out[ $key ] : 8 ) );
			}
			continue;
		}
		$val = isset( $raw[ $key ] ) ? (string) $raw[ $key ] : '';
		if ( strlen( $key ) >= 5 && substr( $key, -5 ) === '_icon' ) {
			$out[ $key ] = kjs_normalize_fa_icon( $val, (string) $default );
			continue;
		}
		if ( 'certs_video_youtube' === $key ) {
			$out[ $key ] = esc_url_raw( trim( $val ) );
			if ( '' === $out[ $key ] && preg_match( '/^[a-zA-Z0-9_-]{11}$/', trim( $val ) ) ) {
				$out[ $key ] = sanitize_text_field( trim( $val ) );
			}
			continue;
		}
		if ( false !== strpos( $key, 'text' ) || false !== strpos( $key, 'desc' ) || 'hero_title' === $key ) {
			$out[ $key ] = sanitize_textarea_field( $val );
		} else {
			$out[ $key ] = sanitize_text_field( $val );
		}
	}

	return $out;
}

/**
 * Persist homepage meta for a page.
 *
 * @param int                 $post_id Page ID.
 * @param array<string,mixed> $raw     Raw input.
 */
function kjs_update_home_meta_for_page( int $post_id, array $raw ): void {
	if ( $post_id < 1 || 'page' !== get_post_type( $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, KJS_HOME_META_KEY, kjs_sanitize_home_meta_input( $raw ) );
}

/**
 * Homepage page ID used for front content meta.
 */
/**
 * Push default cert titles, issuer, codes to homepage + products page meta (deploy upgrade).
 */
function kjs_upgrade_cert_document_fields(): void {
	$field_suffixes = array( 'title', 'text', 'issuer', 'code', 'meta', 'badge' );

	$home_id = kjs_homepage_content_page_id();
	if ( $home_id > 0 ) {
		$defaults = kjs_home_meta_defaults();
		$stored   = get_post_meta( $home_id, KJS_HOME_META_KEY, true );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}
		for ( $i = 1; $i <= 4; $i++ ) {
			foreach ( $field_suffixes as $field ) {
				$key = "certs_doc_{$i}_{$field}";
				if ( array_key_exists( $key, $defaults ) ) {
					$stored[ $key ] = $defaults[ $key ];
				}
			}
		}
		update_post_meta( $home_id, KJS_HOME_META_KEY, $stored );
	}

	$products = get_page_by_path( 'san-pham' );
	if ( ! $products ) {
		$products = get_page_by_path( 'hanh-trinh' );
	}
	if ( $products instanceof WP_Post && function_exists( 'kjs_products_page_meta_defaults' ) ) {
		$page_id  = (int) $products->ID;
		$defaults = kjs_products_page_meta_defaults();
		$stored   = get_post_meta( $page_id, KJS_PRODUCTS_PAGE_META_KEY, true );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}
		for ( $i = 1; $i <= 4; $i++ ) {
			foreach ( $field_suffixes as $field ) {
				$key = "doc_{$i}_{$field}";
				if ( array_key_exists( $key, $defaults ) ) {
					$stored[ $key ] = $defaults[ $key ];
				}
			}
		}
		update_post_meta( $page_id, KJS_PRODUCTS_PAGE_META_KEY, $stored );
	}
}

function kjs_homepage_content_page_id(): int {
	$front = (int) get_option( 'page_on_front' );
	if ( $front > 0 ) {
		return $front;
	}
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template',
			'meta_value'     => 'page-templates/homepage.php',
			'fields'         => 'ids',
		)
	);
	return $pages ? (int) $pages[0] : 0;
}

/**
 * @param int $post_id Post ID.
 */
function kjs_save_homepage_meta( int $post_id ): void {
	if ( ! isset( $_POST['kjs_home_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kjs_home_meta_nonce'] ) ), 'kjs_home_meta_save' ) ) {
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
	if ( ! isset( $_POST['kjs_home'] ) || ! is_array( $_POST['kjs_home'] ) ) {
		return;
	}

	$raw = wp_unslash( $_POST['kjs_home'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	kjs_update_home_meta_for_page( $post_id, is_array( $raw ) ? $raw : array() );
}
add_action( 'save_post_page', 'kjs_save_homepage_meta' );

/**
 * Page editor admin assets (media, FA picker, template toggle) live in
 * page-editor-admin.php so every page screen gets them when templates switch.
 */
