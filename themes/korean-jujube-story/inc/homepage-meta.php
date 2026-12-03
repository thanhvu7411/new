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
		'hero_cta_anchor'     => '#journey',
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
		'value_1_icon'        => 'sprout',
		'value_2_title'       => 'Nhập khẩu chính ngạch',
		'value_2_text'        => 'Đầy đủ chứng từ xuất xứ C/O, kiểm dịch thực vật và thông quan hải quan minh bạch.',
		'value_2_icon'        => 'file-check-2',
		'value_3_title'       => 'Minh bạch chất lượng',
		'value_3_text'        => 'Công khai phiếu kiểm nghiệm an toàn thực phẩm và thông tin truy xuất từng lô hàng.',
		'value_3_icon'        => 'shield-check',

		// Journey.
		'journey_badge'       => 'Chuỗi cung ứng khép kín & kiểm chứng thực tế',
		'journey_title'       => 'Hành Trình Sản Phẩm Từ Hàn Quốc Về Việt Nam',
		'journey_desc'        => 'Mỗi hộp táo đỏ mang thương hiệu Korean Jujube Story đều trải qua 4 bước kiểm soát nghiêm ngặt với đầy đủ bằng chứng nguồn gốc.',
		'journey_1_title'     => 'Vùng trồng tại Hàn Quốc',
		'journey_1_text'      => 'Liên kết trực tiếp với các nhà vườn tại thủ phủ táo đỏ Boeun — nơi có biên độ nhiệt ngày đêm lý tưởng và thổ nhưỡng giàu khoáng chất, thu hoạch đúng mùa vụ tháng 10 hằng năm.',
		'journey_1_place'     => 'Boeun, Chungbuk · Hàn Quốc',
		'journey_1_foot'      => 'Hợp tác nông trại bản địa',
		'journey_1_icon'      => 'map-pin',
		'journey_1_image_id'  => 0,
		'journey_2_title'     => 'Thu hoạch và sơ chế',
		'journey_2_text'      => 'Táo chín đỏ tự nhiên trên cây được tuyển chọn kích cỡ đồng đều, làm sạch và sấy khô ở nhiệt độ chuẩn giúp giữ trọn độ dẻo ngọt nguyên bản, không tẩm đường hay phụ gia.',
		'journey_2_place'     => 'Sấy khô chuẩn nhiệt độ',
		'journey_2_foot'      => 'Kiểm soát độ ẩm & phân loại',
		'journey_2_icon'      => 'thermometer-sun',
		'journey_2_image_id'  => 0,
		'journey_3_title'     => 'Kiểm định và nhập khẩu',
		'journey_3_text'      => 'Mỗi lô hàng nhập về Việt Nam đều đi kèm bộ chứng từ xuất xứ (C/O), kiểm dịch thực vật, tờ khai hải quan chính ngạch và phiếu kiểm nghiệm chỉ tiêu an toàn vệ sinh thực phẩm.',
		'journey_3_place'     => 'Hải quan & Kiểm nghiệm',
		'journey_3_foot'      => 'Đủ hồ sơ pháp lý',
		'journey_3_icon'      => 'file-badge',
		'journey_3_image_id'  => 0,
		'journey_4_title'     => 'Hoàn thiện tại Việt Nam',
		'journey_4_text'      => 'Đóng gói bao bì nhận diện Korean Jujube Story, in đầy đủ nhãn phụ tiếng Việt, mã lô sản xuất, bảo quản kho mát tiêu chuẩn trước khi giao đến tay khách hàng & đại lý.',
		'journey_4_place'     => '2N VINA · TP. Hồ Chí Minh',
		'journey_4_foot'      => 'Nhãn phụ & truy xuất lô hàng',
		'journey_4_icon'      => 'package-check',
		'journey_4_image_id'  => 0,

		// Products.
		'products_badge'      => 'Danh mục chính ngạch',
		'products_title'      => 'Sản Phẩm Nổi Bật',
		'products_desc'       => 'Tập trung chuyên sâu vào dòng Táo đỏ Hàn Quốc Boeun nguyên bản và các bộ quà tặng sức khỏe sang trọng, minh bạch nguồn gốc trên từng bao bì.',
		'products_limit'      => 8,
		'products_cat_ids'    => array(),

		// Certifications.
		'certs_badge'         => 'Cam kết bằng hồ sơ thực tế',
		'certs_title'         => 'Chứng Nhận & Minh Bạch Nguồn Gốc',
		'certs_desc'          => 'Khách hàng và đối tác có thể kiểm tra trực tiếp hình ảnh vùng trồng và bấm xem từng bản sao hồ sơ nhập khẩu, kiểm nghiệm chất lượng của lô hàng hiện hành.',
		'certs_video_image_id'=> 0,
		'certs_video_title'   => 'Giới thiệu vùng trồng táo đỏ tại Hàn Quốc | Korean Jujube Story',
		'certs_video_note'    => 'Xem tư liệu vùng trồng thực tế (02:45)',
		'certs_batch_code'    => 'KJS-KR26-09B',
		'certs_batch_region'  => 'Boeun, Hàn Quốc',
		'certs_batch_harvest' => '10/2026',
		'certs_batch_import'  => '04/11/2026',
		'certs_doc_1_title'   => 'Hồ sơ nhập khẩu chính ngạch',
		'certs_doc_1_text'    => 'Tờ khai hải quan thông quan & Giấy chứng nhận xuất xứ (C/O Form AK) cấp bởi Phòng Thương mại & Công nghiệp Hàn Quốc (KCCI).',
		'certs_doc_1_meta'    => 'Số chứng từ: CO-KR-2026-88412 · Ngày cấp: 28/10/2026',
		'certs_doc_1_badge'   => 'Đã xác thực',
		'certs_doc_2_title'   => 'Hồ sơ vùng trồng Boeun & Kiểm dịch thực vật',
		'certs_doc_2_text'    => 'Giấy chứng nhận kiểm dịch thực vật (Phytosanitary Certificate) do Cơ quan Kiểm dịch Động thực vật Hàn Quốc (APQA) cấp cho vùng nguyên liệu Boeun.',
		'certs_doc_2_meta'    => 'Đơn vị cấp: APQA Korea · Hiệu lực theo lô hàng KJS-KR26-09B',
		'certs_doc_2_badge'   => 'Hợp lệ',
		'certs_doc_3_title'   => 'Kiểm nghiệm chất lượng sản phẩm',
		'certs_doc_3_text'    => 'Phiếu kết quả thử nghiệm chỉ tiêu vi sinh, kim loại nặng, độc tố vi nấm (Aflatoxin) và dư lượng thuốc bảo vệ thực vật tại trung tâm kiểm nghiệm được chỉ định.',
		'certs_doc_3_meta'    => 'Đơn vị kiểm nghiệm: QUATEST 3 / Eurofins · Mã phiếu: QT26-11092',
		'certs_doc_3_badge'   => 'Đạt chuẩn ATTP',
		'certs_doc_4_title'   => 'Hồ sơ tự công bố & Truy xuất lô hàng',
		'certs_doc_4_text'    => 'Bản tự công bố sản phẩm của Công ty TNHH TM DV 2N VINA, quy cách nhãn phụ tiếng Việt và nhật ký truy xuất từ nông trại đến kho phân phối.',
		'certs_doc_4_meta'    => 'Số tự công bố: 01/2NVINA/2026 · Hạn sử dụng: 24 tháng',
		'certs_doc_4_badge'   => 'Minh bạch',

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
		'b2b_btn_1'           => 'Đăng ký làm đại lý',
		'b2b_btn_2'           => 'Nhận chính sách phân phối',
		'b2b_btn_3'           => 'Liên hệ hợp tác nhập khẩu',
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
	for ( $i = 1; $i <= 4; $i++ ) {
		$out[ "journey_{$i}_image_id" ] = absint( $out[ "journey_{$i}_image_id" ] ?? 0 );
	}
	return $out;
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
function kjs_home_product_filter_terms(): array {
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
	return ( ! is_wp_error( $terms ) && is_array( $terms ) ) ? $terms : array();
}

/**
 * Homepage product query.
 */
function kjs_home_products_query(): WP_Query {
	$meta = kjs_get_home_meta();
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

function kjs_register_homepage_metabox(): void {
	add_meta_box(
		'kjs_homepage_fields',
		__( 'Nội dung trang chủ', 'korean-jujube-story' ),
		'kjs_render_homepage_metabox',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'kjs_register_homepage_metabox' );

/**
 * Ensure the metabox stays visible in the block editor.
 *
 * @param array<string,mixed> $settings Settings.
 * @return array<string,mixed>
 */
function kjs_homepage_meta_box_editor_settings( array $settings ): array {
	if ( empty( $settings['enableCustomFields'] ) ) {
		$settings['enableCustomFields'] = true;
	}
	return $settings;
}
add_filter( 'block_editor_settings_all', 'kjs_homepage_meta_box_editor_settings' );

/**
 * @param WP_Post $post Post.
 */
function kjs_render_homepage_metabox( $post ): void {
	if ( ! kjs_is_homepage_edit_screen( $post ) ) {
		echo '<p class="description">' . esc_html__( 'Metabox này chỉ dùng cho trang có template «Trang chủ Korean Jujube Story» hoặc trang chủ tĩnh. Gán template rồi lưu / tải lại trang để mở các field.', 'korean-jujube-story' ) . '</p>';
		return;
	}

	$m = kjs_get_home_meta( (int) $post->ID );
	wp_nonce_field( 'kjs_home_meta_save', 'kjs_home_meta_nonce' );
	echo '<p class="description" style="margin:0 0 12px">' . esc_html__( 'Sửa nội dung từng phần trang chủ bên dưới, rồi bấm Cập nhật. Tab Sản phẩm lấy sản phẩm WooCommerce theo danh mục.', 'korean-jujube-story' ) . '</p>';

	$tabs = array(
		'hero'     => __( '1. Hero', 'korean-jujube-story' ),
		'values'   => __( '2. Giá trị', 'korean-jujube-story' ),
		'journey'  => __( '3. Hành trình', 'korean-jujube-story' ),
		'products' => __( '4. Sản phẩm', 'korean-jujube-story' ),
		'certs'    => __( '5. Chứng nhận', 'korean-jujube-story' ),
		'b2b'      => __( '6. B2B', 'korean-jujube-story' ),
	);
	?>
	<div class="kjs-home-meta" data-kjs-home-meta>
		<nav class="kjs-home-meta__tabs" role="tablist">
			<?php $i = 0; foreach ( $tabs as $id => $label ) : ?>
				<button type="button" class="kjs-home-meta__tab<?php echo 0 === $i ? ' is-active' : ''; ?>" data-tab="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></button>
			<?php ++$i; endforeach; ?>
		</nav>

		<section class="kjs-home-meta__panel is-active" data-panel="hero">
			<?php
			kjs_home_field_text( 'hero_badge', $m['hero_badge'], __( 'Badge / pill', 'korean-jujube-story' ) );
			kjs_home_field_text( 'hero_script', $m['hero_script'], __( 'Dòng chữ script', 'korean-jujube-story' ) );
			kjs_home_field_textarea( 'hero_title', $m['hero_title'], __( 'Tiêu đề lớn (xuống dòng = &lt;br&gt;)', 'korean-jujube-story' ), 2 );
			kjs_home_field_textarea( 'hero_text', $m['hero_text'], __( 'Mô tả', 'korean-jujube-story' ), 3 );
			kjs_home_field_text( 'hero_cta_label', $m['hero_cta_label'], __( 'Nút CTA', 'korean-jujube-story' ) );
			kjs_home_field_text( 'hero_cta_anchor', $m['hero_cta_anchor'], __( 'Link / anchor CTA', 'korean-jujube-story' ) );
			kjs_home_field_image( 'hero_image_id', (int) $m['hero_image_id'], __( 'Ảnh hero chính', 'korean-jujube-story' ) );
			kjs_home_field_text( 'hero_seal_title', $m['hero_seal_title'], __( 'Seal — tiêu đề', 'korean-jujube-story' ) );
			kjs_home_field_text( 'hero_seal_sub', $m['hero_seal_sub'], __( 'Seal — phụ đề', 'korean-jujube-story' ) );
			kjs_home_field_image( 'hero_caption_img_id', (int) $m['hero_caption_img_id'], __( 'Ảnh đại diện caption', 'korean-jujube-story' ) );
			kjs_home_field_text( 'hero_caption_label', $m['hero_caption_label'], __( 'Caption — nhãn', 'korean-jujube-story' ) );
			kjs_home_field_textarea( 'hero_caption_text', $m['hero_caption_text'], __( 'Caption — nội dung', 'korean-jujube-story' ), 2 );
			kjs_home_field_text( 'hero_pill', $m['hero_pill'], __( 'Pill góc phải', 'korean-jujube-story' ) );
			?>
		</section>

		<section class="kjs-home-meta__panel" data-panel="values">
			<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
				<h4 class="kjs-home-meta__h"><?php echo esc_html( sprintf( __( 'Giá trị %d', 'korean-jujube-story' ), $i ) ); ?></h4>
				<?php
				kjs_home_field_text( "value_{$i}_icon", (string) $m[ "value_{$i}_icon" ], __( 'Icon (Lucide name)', 'korean-jujube-story' ) );
				kjs_home_field_text( "value_{$i}_title", (string) $m[ "value_{$i}_title" ], __( 'Tiêu đề', 'korean-jujube-story' ) );
				kjs_home_field_textarea( "value_{$i}_text", (string) $m[ "value_{$i}_text" ], __( 'Mô tả', 'korean-jujube-story' ), 2 );
			endfor;
			?>
		</section>

		<section class="kjs-home-meta__panel" data-panel="journey">
			<?php
			kjs_home_field_text( 'journey_badge', $m['journey_badge'], __( 'Badge', 'korean-jujube-story' ) );
			kjs_home_field_text( 'journey_title', $m['journey_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
			kjs_home_field_textarea( 'journey_desc', $m['journey_desc'], __( 'Mô tả', 'korean-jujube-story' ), 2 );
			for ( $i = 1; $i <= 4; $i++ ) :
				?>
				<h4 class="kjs-home-meta__h"><?php echo esc_html( sprintf( __( 'Bước %d', 'korean-jujube-story' ), $i ) ); ?></h4>
				<?php
				kjs_home_field_image( "journey_{$i}_image_id", (int) $m[ "journey_{$i}_image_id" ], __( 'Ảnh', 'korean-jujube-story' ) );
				kjs_home_field_text( "journey_{$i}_title", (string) $m[ "journey_{$i}_title" ], __( 'Tiêu đề', 'korean-jujube-story' ) );
				kjs_home_field_textarea( "journey_{$i}_text", (string) $m[ "journey_{$i}_text" ], __( 'Mô tả', 'korean-jujube-story' ), 3 );
				kjs_home_field_text( "journey_{$i}_place", (string) $m[ "journey_{$i}_place" ], __( 'Nhãn ảnh dưới', 'korean-jujube-story' ) );
				kjs_home_field_text( "journey_{$i}_foot", (string) $m[ "journey_{$i}_foot" ], __( 'Dòng chân', 'korean-jujube-story' ) );
				kjs_home_field_text( "journey_{$i}_icon", (string) $m[ "journey_{$i}_icon" ], __( 'Icon Lucide', 'korean-jujube-story' ) );
			endfor;
			?>
		</section>

		<section class="kjs-home-meta__panel" data-panel="products">
			<p class="description"><?php echo esc_html__( 'Sản phẩm lấy từ WooCommerce. Chọn danh mục để giới hạn + tạo filter; để trống = tất cả danh mục có sản phẩm.', 'korean-jujube-story' ); ?></p>
			<?php
			kjs_home_field_text( 'products_badge', $m['products_badge'], __( 'Eyebrow', 'korean-jujube-story' ) );
			kjs_home_field_text( 'products_title', $m['products_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
			kjs_home_field_textarea( 'products_desc', $m['products_desc'], __( 'Mô tả', 'korean-jujube-story' ), 2 );
			kjs_home_field_text( 'products_limit', (string) $m['products_limit'], __( 'Số sản phẩm tối đa', 'korean-jujube-story' ) );
			?>
			<div class="kjs-home-meta__field">
				<span class="kjs-home-meta__label"><?php echo esc_html__( 'Lọc theo danh mục sản phẩm', 'korean-jujube-story' ); ?></span>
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
								'<label><input type="checkbox" name="kjs_home[products_cat_ids][]" value="%1$d"%2$s> %3$s <em>(%4$d)</em></label>',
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
		</section>

		<section class="kjs-home-meta__panel" data-panel="certs">
			<?php
			kjs_home_field_text( 'certs_badge', $m['certs_badge'], __( 'Badge', 'korean-jujube-story' ) );
			kjs_home_field_text( 'certs_title', $m['certs_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
			kjs_home_field_textarea( 'certs_desc', $m['certs_desc'], __( 'Mô tả', 'korean-jujube-story' ), 2 );
			kjs_home_field_image( 'certs_video_image_id', (int) $m['certs_video_image_id'], __( 'Ảnh cover video', 'korean-jujube-story' ) );
			kjs_home_field_text( 'certs_video_title', $m['certs_video_title'], __( 'Tiêu đề video', 'korean-jujube-story' ) );
			kjs_home_field_text( 'certs_video_note', $m['certs_video_note'], __( 'Ghi chú video', 'korean-jujube-story' ) );
			kjs_home_field_text( 'certs_batch_code', $m['certs_batch_code'], __( 'Mã lô', 'korean-jujube-story' ) );
			kjs_home_field_text( 'certs_batch_region', $m['certs_batch_region'], __( 'Vùng nguyên liệu', 'korean-jujube-story' ) );
			kjs_home_field_text( 'certs_batch_harvest', $m['certs_batch_harvest'], __( 'Ngày thu hoạch', 'korean-jujube-story' ) );
			kjs_home_field_text( 'certs_batch_import', $m['certs_batch_import'], __( 'Ngày nhập khẩu', 'korean-jujube-story' ) );
			for ( $i = 1; $i <= 4; $i++ ) :
				?>
				<h4 class="kjs-home-meta__h"><?php echo esc_html( sprintf( __( 'Hồ sơ %d', 'korean-jujube-story' ), $i ) ); ?></h4>
				<?php
				kjs_home_field_text( "certs_doc_{$i}_title", (string) $m[ "certs_doc_{$i}_title" ], __( 'Tiêu đề', 'korean-jujube-story' ) );
				kjs_home_field_text( "certs_doc_{$i}_badge", (string) $m[ "certs_doc_{$i}_badge" ], __( 'Badge', 'korean-jujube-story' ) );
				kjs_home_field_textarea( "certs_doc_{$i}_text", (string) $m[ "certs_doc_{$i}_text" ], __( 'Mô tả', 'korean-jujube-story' ), 2 );
				kjs_home_field_text( "certs_doc_{$i}_meta", (string) $m[ "certs_doc_{$i}_meta" ], __( 'Meta / số chứng từ', 'korean-jujube-story' ) );
			endfor;
			?>
		</section>

		<section class="kjs-home-meta__panel" data-panel="b2b">
			<?php
			kjs_home_field_text( 'b2b_badge', $m['b2b_badge'], __( 'Badge', 'korean-jujube-story' ) );
			kjs_home_field_text( 'b2b_title', $m['b2b_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
			kjs_home_field_textarea( 'b2b_text', $m['b2b_text'], __( 'Mô tả', 'korean-jujube-story' ), 3 );
			for ( $i = 1; $i <= 3; $i++ ) {
				kjs_home_field_text( "b2b_stat_{$i}_value", (string) $m[ "b2b_stat_{$i}_value" ], sprintf( __( 'Stat %d — giá trị', 'korean-jujube-story' ), $i ) );
				kjs_home_field_text( "b2b_stat_{$i}_text", (string) $m[ "b2b_stat_{$i}_text" ], sprintf( __( 'Stat %d — mô tả', 'korean-jujube-story' ), $i ) );
			}
			kjs_home_field_text( 'b2b_box_title', $m['b2b_box_title'], __( 'Box — tiêu đề', 'korean-jujube-story' ) );
			kjs_home_field_textarea( 'b2b_box_text', $m['b2b_box_text'], __( 'Box — mô tả', 'korean-jujube-story' ), 2 );
			kjs_home_field_text( 'b2b_btn_1', $m['b2b_btn_1'], __( 'Nút 1', 'korean-jujube-story' ) );
			kjs_home_field_text( 'b2b_btn_2', $m['b2b_btn_2'], __( 'Nút 2', 'korean-jujube-story' ) );
			kjs_home_field_text( 'b2b_btn_3', $m['b2b_btn_3'], __( 'Nút 3', 'korean-jujube-story' ) );
			?>
		</section>
	</div>
	<?php
}

function kjs_home_field_text( string $key, string $value, string $label ): void {
	printf(
		'<label class="kjs-home-meta__field"><span class="kjs-home-meta__label">%1$s</span><input type="text" class="widefat" name="kjs_home[%2$s]" value="%3$s"></label>',
		esc_html( $label ),
		esc_attr( $key ),
		esc_attr( $value )
	);
}

function kjs_home_field_textarea( string $key, string $value, string $label, int $rows = 3 ): void {
	printf(
		'<label class="kjs-home-meta__field"><span class="kjs-home-meta__label">%1$s</span><textarea class="widefat" rows="%4$d" name="kjs_home[%2$s]">%3$s</textarea></label>',
		esc_html( $label ),
		esc_attr( $key ),
		esc_textarea( $value ),
		(int) $rows
	);
}

function kjs_home_field_image( string $key, int $id, string $label ): void {
	$url = $id > 0 ? wp_get_attachment_image_url( $id, 'medium' ) : '';
	?>
	<div class="kjs-home-meta__field kjs-home-meta__image" data-kjs-image-field>
		<span class="kjs-home-meta__label"><?php echo esc_html( $label ); ?></span>
		<div class="kjs-home-meta__image-row">
			<div class="kjs-home-meta__preview"><?php echo $url ? '<img src="' . esc_url( $url ) . '" alt="">' : ''; ?></div>
			<input type="hidden" name="kjs_home[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) $id ); ?>" data-kjs-image-id>
			<button type="button" class="button" data-kjs-image-pick><?php echo esc_html__( 'Chọn ảnh', 'korean-jujube-story' ); ?></button>
			<button type="button" class="button" data-kjs-image-clear><?php echo esc_html__( 'Xóa', 'korean-jujube-story' ); ?></button>
		</div>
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
		$is_id_key = ( strlen( $key ) >= 3 && substr( $key, -3 ) === '_id' );
		if ( $is_id_key || 'products_limit' === $key ) {
			$out[ $key ] = isset( $raw[ $key ] ) ? absint( $raw[ $key ] ) : 0;
			if ( 'products_limit' === $key ) {
				$out[ $key ] = max( 1, min( 24, $out[ $key ] ? $out[ $key ] : 8 ) );
			}
			continue;
		}
		$val = isset( $raw[ $key ] ) ? (string) $raw[ $key ] : '';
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
 * Dedicated admin screen under Pages — always visible (Gutenberg metabox dễ bị khuất).
 */
function kjs_register_homepage_admin_page(): void {
	add_submenu_page(
		'edit.php?post_type=page',
		__( 'Nội dung trang chủ', 'korean-jujube-story' ),
		__( 'Nội dung trang chủ', 'korean-jujube-story' ),
		'edit_pages',
		'kjs-homepage-content',
		'kjs_render_homepage_admin_page'
	);
	if ( defined( 'KJS_OPTIONS_SLUG' ) ) {
		add_submenu_page(
			KJS_OPTIONS_SLUG,
			__( 'Nội dung trang chủ', 'korean-jujube-story' ),
			__( 'Trang chủ', 'korean-jujube-story' ),
			'edit_pages',
			'kjs-homepage-content',
			'kjs_render_homepage_admin_page'
		);
	}
}
add_action( 'admin_menu', 'kjs_register_homepage_admin_page', 30 );

/**
 * Standalone editor UI.
 */
function kjs_render_homepage_admin_page(): void {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	$page_id = kjs_homepage_content_page_id();
	if ( $page_id < 1 ) {
		echo '<div class="wrap"><h1>' . esc_html__( 'Nội dung trang chủ', 'korean-jujube-story' ) . '</h1>';
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Chưa có trang chủ. Vào Cài đặt → Đọc, chọn trang tĩnh làm trang chủ (template «Trang chủ Korean Jujube Story»).', 'korean-jujube-story' ) . '</p></div></div>';
		return;
	}

	if ( isset( $_GET['kjs_home_saved'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Đã lưu nội dung trang chủ.', 'korean-jujube-story' ) . '</p></div>';
	}

	$edit_link = get_edit_post_link( $page_id, 'raw' );
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'Nội dung trang chủ', 'korean-jujube-story' ); ?></h1>
		<p>
			<?php
			echo esc_html__( 'Các field dưới đây map đúng từng phần trên front. Sản phẩm lấy từ WooCommerce theo danh mục đã chọn.', 'korean-jujube-story' );
			?>
			<?php if ( $edit_link ) : ?>
				<a href="<?php echo esc_url( $edit_link ); ?>"><?php echo esc_html__( 'Mở trang trong editor', 'korean-jujube-story' ); ?></a>
			<?php endif; ?>
		</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="kjs_save_homepage_content">
			<input type="hidden" name="kjs_home_page_id" value="<?php echo esc_attr( (string) $page_id ); ?>">
			<?php
			$post = get_post( $page_id );
			if ( $post ) {
				kjs_render_homepage_metabox( $post );
			}
			submit_button( __( 'Lưu nội dung trang chủ', 'korean-jujube-story' ) );
			?>
		</form>
	</div>
	<?php
}

/**
 * Handle standalone form save.
 */
function kjs_handle_homepage_admin_save(): void {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( esc_html__( 'Bạn không có quyền.', 'korean-jujube-story' ) );
	}
	check_admin_referer( 'kjs_home_meta_save', 'kjs_home_meta_nonce' );

	$page_id = isset( $_POST['kjs_home_page_id'] ) ? absint( $_POST['kjs_home_page_id'] ) : kjs_homepage_content_page_id();
	if ( $page_id < 1 || ! current_user_can( 'edit_post', $page_id ) ) {
		wp_die( esc_html__( 'Không lưu được trang chủ.', 'korean-jujube-story' ) );
	}

	$raw = isset( $_POST['kjs_home'] ) && is_array( $_POST['kjs_home'] ) ? wp_unslash( $_POST['kjs_home'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	kjs_update_home_meta_for_page( $page_id, is_array( $raw ) ? $raw : array() );

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'           => 'kjs-homepage-content',
				'kjs_home_saved' => '1',
			),
			admin_url( 'edit.php?post_type=page' )
		)
	);
	exit;
}
add_action( 'admin_post_kjs_save_homepage_content', 'kjs_handle_homepage_admin_save' );

/**
 * Loud notice on homepage edit screen — Gutenberg hay giấu metabox phía dưới.
 */
function kjs_homepage_editor_notice(): void {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'page' !== $screen->id || 'page' !== $screen->post_type ) {
		return;
	}
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $post_id < 1 ) {
		return;
	}
	$post = get_post( $post_id );
	if ( ! $post || ! kjs_is_homepage_edit_screen( $post ) ) {
		return;
	}
	$url = admin_url( 'edit.php?post_type=page&page=kjs-homepage-content' );
	echo '<div class="notice notice-info" style="border-left-color:#7b1e26"><p><strong>' . esc_html__( 'Nội dung trang chủ', 'korean-jujube-story' ) . ':</strong> ';
	echo esc_html__( 'Kéo xuống dưới editor để thấy metabox các field, hoặc dùng trang riêng:', 'korean-jujube-story' );
	echo ' <a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Sửa nội dung trang chủ', 'korean-jujube-story' ) . '</a></p></div>';
}
add_action( 'admin_notices', 'kjs_homepage_editor_notice' );

/**
 * Admin assets for homepage metabox / standalone page.
 *
 * @param string $hook Hook.
 */
function kjs_homepage_meta_admin_assets( string $hook ): void {
	$is_standalone = ( 'pages_page_kjs-homepage-content' === $hook ) || ( false !== strpos( $hook, 'kjs-homepage-content' ) );
	$is_page_edit  = in_array( $hook, array( 'post.php', 'post-new.php' ), true );
	if ( ! $is_standalone && ! $is_page_edit ) {
		return;
	}
	if ( $is_page_edit ) {
		$screen = get_current_screen();
		if ( ! $screen || 'page' !== $screen->post_type ) {
			return;
		}
	}
	wp_enqueue_media();
	wp_enqueue_style(
		'kjs-home-meta',
		KJS_THEME_URI . '/assets/css/home-meta.css',
		array(),
		KJS_THEME_VERSION
	);
	wp_enqueue_script(
		'kjs-home-meta',
		KJS_THEME_URI . '/assets/js/home-meta.js',
		array( 'jquery' ),
		KJS_THEME_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'kjs_homepage_meta_admin_assets' );
