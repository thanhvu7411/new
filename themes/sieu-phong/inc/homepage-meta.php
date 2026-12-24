<?php
/**
 * Homepage fields on the Trang chủ template.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SP_HOME_META_KEY = '_sp_homepage';
const SP_HOME_TEMPLATE = 'page-templates/homepage.php';

/**
 * @return array<string,mixed>
 */
function sp_home_defaults(): array {
	$brands = array(
		array( 'label' => 'MARO', 'color' => 'green', 'image' => '', 'x' => '24', 'y' => '10' ),
		array( 'label' => 'WALRUS', 'color' => 'blue', 'image' => '', 'x' => '40', 'y' => '7' ),
		array( 'label' => 'MARO', 'color' => 'green', 'image' => '', 'x' => '56', 'y' => '12' ),
		array( 'label' => 'WALRUS', 'color' => 'blue', 'image' => '', 'x' => '70', 'y' => '7' ),
		array( 'label' => 'MARO', 'color' => 'green', 'image' => '', 'x' => '84', 'y' => '10' ),
		array( 'label' => 'MASTRA', 'color' => 'blue', 'image' => '', 'x' => '12', 'y' => '28' ),
		array( 'label' => 'EMAUX', 'color' => 'blue', 'image' => '', 'x' => '30', 'y' => '26' ),
		array( 'label' => 'DAB', 'color' => 'red', 'image' => '', 'x' => '50', 'y' => '24' ),
		array( 'label' => 'NTP', 'color' => 'red', 'image' => '', 'x' => '70', 'y' => '26' ),
		array( 'label' => 'MASTRA', 'color' => 'blue', 'image' => '', 'x' => '88', 'y' => '28' ),
		array( 'label' => 'Panasonic', 'color' => 'blue', 'image' => 'ban-hang-anh-037-image-34', 'x' => '8', 'y' => '50' ),
		array( 'label' => 'WALRUS', 'color' => 'blue', 'image' => '', 'x' => '22', 'y' => '42' ),
		array( 'label' => 'EBARA', 'color' => 'blue', 'image' => '', 'x' => '33', 'y' => '56' ),
		array( 'label' => 'Pentax', 'color' => 'blue', 'image' => '', 'x' => '67', 'y' => '56' ),
		array( 'label' => 'WALRUS', 'color' => 'blue', 'image' => '', 'x' => '78', 'y' => '42' ),
		array( 'label' => 'EBARA', 'color' => 'blue', 'image' => '', 'x' => '92', 'y' => '50' ),
		array( 'label' => 'MASTRA', 'color' => 'blue', 'image' => '', 'x' => '12', 'y' => '68' ),
		array( 'label' => 'EMAUX', 'color' => 'blue', 'image' => '', 'x' => '30', 'y' => '70' ),
		array( 'label' => 'HITACHI', 'color' => '', 'image' => '', 'x' => '50', 'y' => '74' ),
		array( 'label' => 'NTP', 'color' => 'red', 'image' => '', 'x' => '70', 'y' => '70' ),
		array( 'label' => 'MASTRA', 'color' => 'blue', 'image' => '', 'x' => '88', 'y' => '68' ),
		array( 'label' => 'MARO', 'color' => 'green', 'image' => '', 'x' => '16', 'y' => '88' ),
		array( 'label' => 'WALRUS', 'color' => 'blue', 'image' => '', 'x' => '32', 'y' => '90' ),
		array( 'label' => 'APP', 'color' => 'green', 'image' => '', 'x' => '50', 'y' => '92' ),
		array( 'label' => 'WALRUS', 'color' => 'blue', 'image' => '', 'x' => '68', 'y' => '90' ),
		array( 'label' => 'MARO', 'color' => 'green', 'image' => '', 'x' => '84', 'y' => '88' ),
	);

	return array(
		'hero_image'          => 0,
		'hero_title'          => 'SIÊU PHONG',
		'hero_sub'            => 'Nhà phân phối máy bơm nước chính hãng tại Việt Nam',
		'hero_btn1_label'     => 'Sản Phẩm Dân Dụng',
		'hero_btn1_url'       => '#san-pham',
		'hero_btn2_label'     => 'Sản Phẩm Công Nghiệp',
		'hero_btn2_url'       => '#san-pham',
		'about_image_tall'    => 0,
		'about_image_small'   => 0,
		'about_image_red'     => 0,
		'about_year'          => '2009',
		'about_year_label'    => 'Năm thành lập',
		'about_eyebrow'       => 'Về chúng tôi',
		'about_title'         => 'SIÊU PHONG',
		'about_text'          => 'Được thành lập từ năm 2009, Siêu Phong tự hào là đơn vị tiên phong trong lĩnh vực nhập khẩu và phân phối các dòng máy bơm nước chuyên dụng tại Việt Nam. Từ những ngày đầu khởi nghiệp với sứ mệnh mang nguồn nước sạch đến mọi công trình, đến nay Siêu Phong đã trở thành Nhà phân phối ủy quyền chính thức của hàng loạt thương hiệu danh tiếng thế giới như: Wilo (Đức), Pentax (Ý), Tsurumi (Nhật)... Siêu Phong không chỉ cung cấp sản phẩm, chúng tôi cung cấp giải pháp cấp thoát nước toàn diện, bền vững và tối ưu chi phí cho hàng ngàn dự án trên khắp cả nước.',
		'about_stat1_num'     => '15+',
		'about_stat1_label'   => 'Năm kinh nghiệm',
		'about_stat2_num'     => '5000+',
		'about_stat2_label'   => 'Dự án đã hoàn thành',
		'about_quote'         => '“Trở thành biểu tượng niềm tin số 1 tại Việt Nam trong ngành phân phối thiết bị máy bơm nước và giải pháp xử lý môi trường. Mở rộng mạng lưới đại lý phủ sóng toàn quốc.”',
		'about_btn1_label'    => 'Về Chúng Tôi',
		'about_btn1_url'      => '/gioi-thieu/',
		'about_btn2_label'    => 'Hồ Sơ Năng Lực',
		'about_btn2_url'      => '/du-an/',
		'solutions_accent'    => 'Giải Pháp',
		'solutions_rest'      => 'Cho Từng Dịch Vụ',
		'sol_1_image'         => 0,
		'sol_1_title'         => "Máy Bơm Nước\nGia Đình & Nhà Phố",
		'sol_1_text'          => 'Giải pháp tăng áp ổn định, vận hành êm ái cho sinh hoạt hằng ngày.',
		'sol_2_image'         => 0,
		'sol_2_title'         => "Máy Bơm Nước\nBiệt Thự & Khách Sạn",
		'sol_2_text'          => 'Cấp nước mạnh mẽ, tiết kiệm điện cho công trình cao cấp.',
		'sol_3_image'         => 0,
		'sol_3_title'         => "Máy Bơm Nước\nNông Nghiệp",
		'sol_3_text'          => 'Tưới tiêu hiệu quả, bền bỉ trong mọi điều kiện đồng ruộng.',
		'sol_4_image'         => 0,
		'sol_4_title'         => "Máy Bơm Nước\nCông Nghiệp & PCCC",
		'sol_4_text'          => 'Hệ thống bơm chữa cháy và công nghiệp đạt chuẩn an toàn.',
		'why_image'           => 0,
		'why_eyebrow'         => 'Công ty TNHH Thương mại XNK Siêu Phong',
		'why_title'           => "Vì Sao Chọn\nMáy Bơm Nước Siêu Phong",
		'why_1_title'         => 'Nhà phân phối chính hãng',
		'why_2_title'         => 'Giải pháp toàn diện tối ưu',
		'why_3_title'         => 'Đội ngũ kỹ thuật giàu kinh nghiệm',
		'why_4_title'         => 'Bảo Hành Toàn Diện',
		'why_5_title'         => 'Tư Vấn Chuyên Sâu',
		'why_1_media'         => 'icon',
		'why_1_icon'          => 'filter',
		'why_1_image'         => 0,
		'why_2_media'         => 'icon',
		'why_2_icon'          => 'hand-holding-heart',
		'why_2_image'         => 0,
		'why_3_media'         => 'icon',
		'why_3_icon'          => 'shield',
		'why_3_image'         => 0,
		'why_4_media'         => 'icon',
		'why_4_icon'          => 'gear',
		'why_4_image'         => 0,
		'why_5_media'         => 'icon',
		'why_5_icon'          => 'bullseye',
		'why_5_image'         => 0,
		'project_1_image'     => 0,
		'project_1_place'     => 'Bình Thạnh, TP.HCM',
		'project_1_title'     => 'Công Trình PCCC Vinhome Central Park - Toà Landmark 81',
		'project_1_url'       => '#',
		'project_2_image'     => 0,
		'project_2_place'     => 'Phú Quốc, Kiên Giang',
		'project_2_title'     => 'Công Trình PCCC VinPearl Phú Quốc',
		'project_3_image'     => 0,
		'project_3_place'     => 'Cầu Giấy, Hà Nội',
		'project_3_title'     => 'Công Trình PCCC Viện Kiểm Soát Nhân Dân Tối Cao Hà Nội',
		'project_4_image'     => 0,
		'project_4_place'     => 'Hạnh Thông, Hồ Chí Minh',
		'project_4_title'     => 'Bệnh viện quân y 175',
		'news_accent'         => 'Tin Tức',
		'news_rest'           => '& Kiến Thức Ứng Dụng',
		'news_use_posts'      => '0',
		'news_1_image'        => 0,
		'news_1_title'        => 'Cách tính công suất máy bơm nước phù hợp với nhà cao tầng',
		'news_1_text'         => 'Kiến thức chọn bơm, lắp đặt và vận hành hiệu quả từ đội ngũ kỹ thuật Siêu Phong.',
		'news_1_url'          => '#',
		'news_2_image'        => 0,
		'news_2_title'        => 'Bơm tăng áp siêu êm Wilo: Vì sao được ví là “bom tàng hình” với chuẩn ồn dưới 50dB?',
		'news_2_text'         => 'Kiến thức chọn bơm, lắp đặt và vận hành hiệu quả từ đội ngũ kỹ thuật Siêu Phong.',
		'news_2_url'          => '#',
		'news_3_image'        => 0,
		'news_3_title'        => 'Giải pháp bơm tăng áp biệt thự Wilo cho 6–8 phòng tắm đồng thời',
		'news_3_text'         => 'Kiến thức chọn bơm, lắp đặt và vận hành hiệu quả từ đội ngũ kỹ thuật Siêu Phong.',
		'news_3_url'          => '#',
		'news_all_label'      => 'XEM TẤT CẢ',
		'news_all_url'        => '/tin-tuc/',
		'brand_watermark'     => 'SIÊU PHONG',
		'brand_center_image'  => 0,
		'brand_center_id'     => '0',
		'brand_child_ids'     => array(),
		'brands'              => $brands,
		'quote_image'         => 0,
		'quote_eyebrow'       => 'Chuyên phân phối máy bơm chính hãng',
		'quote_title'         => "Bạn Cần Siêu Phong\nHỗ Trợ Tư Vấn ?",
		'quote_text'          => 'Để lại thông tin, đội ngũ kỹ thuật Siêu Phong sẽ liên hệ tư vấn giải pháp máy bơm phù hợp và báo giá trong thời gian sớm nhất.',
		'quote_form_title'    => 'Yêu cầu báo giá',
		'quote_form_note'     => '*** Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất có thể',
	);
}

/**
 * Media Library slugs for the homepage images already uploaded by the site owner.
 *
 * @return array<string,string>
 */
function sp_home_image_fallbacks(): array {
	return array(
		'hero_image'         => 'gioi-thieu-anh-021-bo-m-nu-o-c-tu-o-i-tie-u-giu-a-vu-o-n-ca-y-1',
		'about_image_tall'   => 'gioi-thieu-anh-019-1797320311193-8893887034573683262-g546497577747843',
		'about_image_small'  => 'gioi-thieu-anh-001-gemini-generated-image-iijw63iijw63iijw-1',
		'about_image_red'    => 'gioi-thieu-anh-033-image-14',
		'sol_1_image'        => 'gioi-thieu-anh-002-gemini-generated-image-ot7syqot7syqot7s-1',
		'sol_2_image'        => 'gioi-thieu-anh-005-gemini-generated-image-zfhrt1zfhrt1zfhr-1',
		'sol_3_image'        => 'gioi-thieu-anh-031-image-11',
		'sol_4_image'        => 'gioi-thieu-anh-006-gemini-generated-image-kou340kou340kou3-1',
		'why_image'          => 'gioi-thieu-anh-022-thie-t-bi-bo-m-chu-a-cha-y-giu-a-o-thi-1',
		'project_1_image'    => 'gioi-thieu-anh-015-ab6axuborv7xrljkprdhstwnesolbk8i3w-2pbqmuifrij8-ud',
		'project_2_image'    => 'gioi-thieu-anh-026-image-3',
		'project_3_image'    => 'gioi-thieu-anh-034-image-15',
		'project_4_image'    => 'gioi-thieu-anh-035-image-16',
		'news_1_image'       => 'gioi-thieu-anh-011-rectangle-32',
		'news_2_image'       => 'gioi-thieu-anh-012-rectangle-33',
		'news_3_image'       => 'gioi-thieu-anh-013-rectangle-34',
		'brand_center_image' => 'ban-hang-anh-035-image-35',
		'quote_image'        => 'gioi-thieu-anh-030-image-10',
	);
}

/**
 * Store the current Media IDs on the homepage so the editor shows the linked files.
 *
 * @param array<string,mixed> $meta Homepage meta.
 * @return array<string,mixed>
 */
function sp_bind_home_media_ids( array $meta ): array {
	foreach ( sp_home_image_fallbacks() as $key => $slug ) {
		if ( absint( $meta[ $key ] ?? 0 ) < 1 ) {
			$meta[ $key ] = sp_media_id_by_slug( $slug );
		}
	}
	if ( ! empty( $meta['brands'] ) && is_array( $meta['brands'] ) ) {
		foreach ( $meta['brands'] as $i => $brand ) {
			if ( ! is_array( $brand ) ) {
				continue;
			}
			if ( absint( $brand['image_id'] ?? 0 ) < 1 && ! empty( $brand['image'] ) ) {
				$meta['brands'][ $i ]['image_id'] = (string) sp_media_id_by_slug( (string) $brand['image'] );
			}
		}
	}
	return $meta;
}

function sp_home_page_id(): int {
	$front = (int) get_option( 'page_on_front' );
	if ( $front > 0 && SP_HOME_TEMPLATE === get_page_template_slug( $front ) ) {
		return $front;
	}
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template',
			'meta_value'     => SP_HOME_TEMPLATE,
			'fields'         => 'ids',
		)
	);
	return $pages ? (int) $pages[0] : $front;
}

/**
 * @return array<string,mixed>
 */
function sp_get_home_meta( int $post_id = 0 ): array {
	$defaults = sp_home_defaults();
	if ( $post_id < 1 ) {
		$post_id = sp_home_page_id();
	}
	$stored = $post_id > 0 ? get_post_meta( $post_id, SP_HOME_META_KEY, true ) : array();
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	$meta = array_merge( $defaults, $stored );
	if ( empty( $meta['brands'] ) || ! is_array( $meta['brands'] ) ) {
		$meta['brands'] = $defaults['brands'];
	}
	return sp_bind_home_media_ids( $meta );
}

/**
 * @param mixed $default Default.
 * @return mixed
 */
function sp_home( string $key, $default = '' ) {
	$meta = sp_get_home_meta();
	return array_key_exists( $key, $meta ) ? $meta[ $key ] : $default;
}

function sp_home_image( string $key ): string {
	$fallbacks = sp_home_image_fallbacks();
	$file      = isset( $fallbacks[ $key ] ) ? $fallbacks[ $key ] : '';
	return sp_image_url( sp_home( $key, 0 ), $file );
}

function sp_is_home_template( int $post_id ): bool {
	return SP_HOME_TEMPLATE === get_page_template_slug( $post_id );
}

function sp_register_home_metabox(): void {
	add_meta_box(
		'sp-homepage',
		__( 'Nội dung trang chủ', 'sieu-phong' ),
		'sp_render_home_metabox',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sp_register_home_metabox' );

function sp_render_home_metabox( WP_Post $post ): void {
	$meta = sp_get_home_meta( (int) $post->ID );
	wp_nonce_field( 'sp_save_home', 'sp_home_nonce' );
	echo '<div class="sp-home-meta" data-sp-home-meta>';
	echo '<p>Các field này hiện trên trang chủ khi trang dùng template <strong>Trang chủ Siêu Phong</strong>. Ảnh mặc định lấy từ Thư viện Media theo tên file đã upload. Bấm Chọn ảnh để đổi sang file khác trong Media.</p>';

	sp_home_admin_section( 'Hero', function () use ( $meta ) {
		sp_home_admin_image( 'hero_image', 'Ảnh nền', $meta );
		sp_home_admin_text( 'hero_title', 'Tiêu đề', $meta );
		sp_home_admin_text( 'hero_sub', 'Mô tả', $meta );
		sp_home_admin_text( 'hero_btn1_label', 'Nút 1', $meta );
		sp_home_admin_text( 'hero_btn1_url', 'Link nút 1', $meta );
		sp_home_admin_text( 'hero_btn2_label', 'Nút 2', $meta );
		sp_home_admin_text( 'hero_btn2_url', 'Link nút 2', $meta );
	} );

	sp_home_admin_section( 'Giới thiệu', function () use ( $meta ) {
		sp_home_admin_image( 'about_image_tall', 'Ảnh lớn', $meta );
		sp_home_admin_image( 'about_image_small', 'Ảnh nhỏ', $meta );
		sp_home_admin_image( 'about_image_red', 'Ảnh hệ thống bơm', $meta );
		sp_home_admin_text( 'about_year', 'Năm', $meta );
		sp_home_admin_text( 'about_year_label', 'Nhãn năm', $meta );
		sp_home_admin_text( 'about_eyebrow', 'Nhãn nhỏ', $meta );
		sp_home_admin_text( 'about_title', 'Tiêu đề', $meta );
		sp_home_admin_area( 'about_text', 'Đoạn giới thiệu', $meta );
		sp_home_admin_text( 'about_stat1_num', 'Số liệu 1', $meta );
		sp_home_admin_text( 'about_stat1_label', 'Nhãn số liệu 1', $meta );
		sp_home_admin_text( 'about_stat2_num', 'Số liệu 2', $meta );
		sp_home_admin_text( 'about_stat2_label', 'Nhãn số liệu 2', $meta );
		sp_home_admin_area( 'about_quote', 'Trích dẫn', $meta );
		sp_home_admin_text( 'about_btn1_label', 'Nút 1', $meta );
		sp_home_admin_text( 'about_btn1_url', 'Link nút 1', $meta );
		sp_home_admin_text( 'about_btn2_label', 'Nút 2', $meta );
		sp_home_admin_text( 'about_btn2_url', 'Link nút 2', $meta );
	} );

	sp_home_admin_section( 'Giải pháp', function () use ( $meta ) {
		sp_home_admin_text( 'solutions_accent', 'Tiêu đề nhấn', $meta );
		sp_home_admin_text( 'solutions_rest', 'Tiêu đề còn lại', $meta );
		for ( $i = 1; $i <= 4; $i++ ) {
			echo '<h4>Thẻ ' . esc_html( (string) $i ) . '</h4>';
			sp_home_admin_image( "sol_{$i}_image", 'Ảnh', $meta );
			sp_home_admin_area( "sol_{$i}_title", 'Tiêu đề', $meta );
			sp_home_admin_area( "sol_{$i}_text", 'Mô tả', $meta );
		}
	} );

	sp_home_admin_section( 'Vì sao chọn', function () use ( $meta ) {
		sp_home_admin_image( 'why_image', 'Ảnh nền', $meta );
		sp_home_admin_text( 'why_eyebrow', 'Nhãn nhỏ', $meta );
		sp_home_admin_area( 'why_title', 'Tiêu đề', $meta );
		for ( $i = 1; $i <= 5; $i++ ) {
			echo '<h4>Mục ' . esc_html( (string) $i ) . '</h4>';
			sp_home_admin_text( "why_{$i}_title", 'Tiêu đề', $meta );
			sp_home_admin_why_media( $i, $meta );
		}
	} );

	sp_home_admin_section( 'Dự án', function () {
		echo '<p>Trang chủ tự lấy 4 dự án mới nhất từ mục <strong>Dự án</strong>. Ảnh đại diện và địa điểm lấy từ từng dự án.</p>';
	} );

	sp_home_admin_section( 'Tin tức', function () use ( $meta ) {
		sp_home_admin_text( 'news_accent', 'Tiêu đề nhấn', $meta );
		sp_home_admin_text( 'news_rest', 'Tiêu đề còn lại', $meta );
		sp_home_admin_text( 'news_all_label', 'Nút xem tất cả', $meta );
		echo '<p>Trang chủ tự lấy 6 bài viết mới nhất và hiện dạng slider, mỗi lần 3 bài.</p>';
	} );

	sp_home_admin_section( 'Thương hiệu', function () use ( $meta ) {
		sp_home_admin_text( 'brand_watermark', 'Chữ nền', $meta );
		$brands    = function_exists( 'sp_published_brands' ) ? sp_published_brands() : array();
		$center_id = absint( $meta['brand_center_id'] ?? 0 );
		if ( $center_id < 1 && function_exists( 'sp_home_center_brand_id' ) ) {
			$center_id = sp_home_center_brand_id();
		}
		$child_ids = array();
		if ( ! empty( $meta['brand_child_ids'] ) && is_array( $meta['brand_child_ids'] ) ) {
			$child_ids = array_map( 'absint', $meta['brand_child_ids'] );
		} elseif ( function_exists( 'sp_home_child_brand_ids' ) ) {
			$child_ids = sp_home_child_brand_ids();
		}
		echo '<p class="sp-brand-help">Chọn thương hiệu từ mục Thương hiệu. Logo lấy từ ảnh đại diện của thương hiệu; chưa có ảnh thì hiện tên.</p>';
		echo '<label class="sp-field"><span class="sp-label">Thương hiệu trung tâm</span><select name="sp_home[brand_center_id]">';
		echo '<option value="0">— Chọn —</option>';
		foreach ( $brands as $brand ) {
			printf(
				'<option value="%1$d" %2$s>%3$s</option>',
				(int) $brand->ID,
				selected( $center_id, (int) $brand->ID, false ),
				esc_html( get_the_title( $brand ) )
			);
		}
		echo '</select></label>';
		echo '<div class="sp-field"><span class="sp-label">Thương hiệu con</span><div class="sp-brand-picks">';
		foreach ( $brands as $brand ) {
			printf(
				'<label><input type="checkbox" name="sp_home[brand_child_ids][]" value="%1$d" %2$s> %3$s</label>',
				(int) $brand->ID,
				checked( in_array( (int) $brand->ID, $child_ids, true ), true, false ),
				esc_html( get_the_title( $brand ) )
			);
		}
		if ( ! $brands ) {
			echo '<p>Chưa có thương hiệu. Thêm trong mục Thương hiệu.</p>';
		}
		echo '</div></div>';
	} );

	sp_home_admin_section( 'Báo giá', function () use ( $meta ) {
		sp_home_admin_image( 'quote_image', 'Ảnh nền', $meta );
		sp_home_admin_text( 'quote_eyebrow', 'Nhãn nhỏ', $meta );
		sp_home_admin_area( 'quote_title', 'Tiêu đề', $meta );
		sp_home_admin_area( 'quote_text', 'Mô tả', $meta );
		sp_home_admin_text( 'quote_form_title', 'Tiêu đề form', $meta );
		sp_home_admin_text( 'quote_form_note', 'Ghi chú form', $meta );
	} );

	echo '</div>';
}

/**
 * @param callable $callback Section fields.
 */
function sp_home_admin_section( string $title, callable $callback ): void {
	echo '<section class="sp-home-sec"><h3>' . esc_html( $title ) . '</h3>';
	$callback();
	echo '</section>';
}

/**
 * @param array<string,mixed> $meta Meta.
 */
function sp_home_admin_text( string $key, string $label, array $meta ): void {
	printf(
		'<label class="sp-field"><span class="sp-label">%1$s</span><input type="text" class="large-text" name="sp_home[%2$s]" value="%3$s"></label>',
		esc_html( $label ),
		esc_attr( $key ),
		esc_attr( (string) ( $meta[ $key ] ?? '' ) )
	);
}

/**
 * @param array<string,mixed> $meta Meta.
 */
function sp_home_admin_area( string $key, string $label, array $meta ): void {
	printf(
		'<label class="sp-field"><span class="sp-label">%1$s</span><textarea class="large-text" rows="3" name="sp_home[%2$s]">%3$s</textarea></label>',
		esc_html( $label ),
		esc_attr( $key ),
		esc_textarea( (string) ( $meta[ $key ] ?? '' ) )
	);
}

/**
 * @return array<string,string>
 */
function sp_home_why_icons(): array {
	return array(
		'filter'             => 'Lọc',
		'hand-holding-heart' => 'Hỗ trợ',
		'shield'             => 'Khiên',
		'gear'               => 'Bánh răng',
		'bullseye'           => 'Mục tiêu',
		'certificate'        => 'Chứng nhận',
		'screwdriver-wrench' => 'Kỹ thuật',
		'comments'           => 'Tư vấn',
		'award'              => 'Giải thưởng',
		'check'              => 'Đạt chuẩn',
		'truck'              => 'Giao hàng',
		'headset'            => 'Hotline',
		'industry'           => 'Công nghiệp',
		'droplet'            => 'Nước',
		'gauge-high'         => 'Áp lực',
	);
}

/**
 * @param array<string,mixed> $meta Meta.
 */
function sp_home_admin_why_media( int $index, array $meta ): void {
	$media_key = 'why_' . $index . '_media';
	$icon_key  = 'why_' . $index . '_icon';
	$image_key = 'why_' . $index . '_image';
	$media     = 'image' === (string) ( $meta[ $media_key ] ?? 'icon' ) ? 'image' : 'icon';
	$icon      = (string) ( $meta[ $icon_key ] ?? '' );
	$icons     = sp_home_why_icons();
	if ( '' !== $icon && ! isset( $icons[ $icon ] ) ) {
		$icons[ $icon ] = $icon;
	}
	$image_id = absint( $meta[ $image_key ] ?? 0 );
	$url      = $image_id ? (string) wp_get_attachment_image_url( $image_id, 'medium' ) : '';
	?>
	<div class="sp-why-media" data-sp-why-media>
		<div class="sp-field">
			<span class="sp-label">Hiển thị</span>
			<label><input type="radio" name="sp_home[<?php echo esc_attr( $media_key ); ?>]" value="icon" data-sp-why-choice <?php checked( $media, 'icon' ); ?>> Icon</label>
			<label><input type="radio" name="sp_home[<?php echo esc_attr( $media_key ); ?>]" value="image" data-sp-why-choice <?php checked( $media, 'image' ); ?>> Ảnh</label>
		</div>
		<div class="sp-field" data-sp-why-icons <?php echo 'icon' === $media ? '' : 'hidden'; ?>>
			<span class="sp-label">Icon</span>
			<div class="sp-why-icons">
				<?php foreach ( $icons as $name => $label ) : ?>
					<label title="<?php echo esc_attr( $label ); ?>">
						<input type="radio" name="sp_home[<?php echo esc_attr( $icon_key ); ?>]" value="<?php echo esc_attr( $name ); ?>" <?php checked( $icon, $name ); ?>>
						<?php echo sp_icon( $name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="screen-reader-text"><?php echo esc_html( $label ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="sp-field" data-sp-image-field data-sp-image-optional data-sp-why-image <?php echo 'image' === $media ? '' : 'hidden'; ?>>
			<span class="sp-label">Ảnh</span>
			<input type="hidden" name="sp_home[<?php echo esc_attr( $image_key ); ?>]" value="<?php echo esc_attr( (string) $image_id ); ?>" data-sp-image-id>
			<div class="sp-image-preview" data-sp-image-preview>
				<?php if ( $url ) : ?>
					<img src="<?php echo esc_url( $url ); ?>" alt="">
				<?php endif; ?>
			</div>
			<button type="button" class="button" data-sp-image-pick><?php echo esc_html__( 'Chọn ảnh', 'sieu-phong' ); ?></button>
			<button type="button" class="button-link" data-sp-image-clear><?php echo esc_html__( 'Bỏ ảnh', 'sieu-phong' ); ?></button>
		</div>
	</div>
	<?php
}

function sp_home_admin_image( string $key, string $label, array $meta ): void {
	$url = sp_image_url( $meta[ $key ] ?? 0, sp_home_image_fallbacks()[ $key ] ?? '' );
	?>
	<div class="sp-field" data-sp-image-field>
		<span class="sp-label"><?php echo esc_html( $label ); ?></span>
		<input type="hidden" name="sp_home[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) absint( $meta[ $key ] ?? 0 ) ); ?>" data-sp-image-id>
		<div class="sp-image-preview" data-sp-image-preview>
			<?php if ( $url ) : ?>
				<img src="<?php echo esc_url( $url ); ?>" alt="">
			<?php endif; ?>
		</div>
		<button type="button" class="button" data-sp-image-pick><?php echo esc_html__( 'Chọn ảnh', 'sieu-phong' ); ?></button>
		<button type="button" class="button-link" data-sp-image-clear><?php echo esc_html__( 'Ảnh mặc định', 'sieu-phong' ); ?></button>
	</div>
	<?php
}

function sp_save_homepage_meta( int $post_id ): void {
	if ( ! isset( $_POST['sp_home_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sp_home_nonce'] ) ), 'sp_save_home' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	if ( ! sp_is_home_template( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['sp_home'] ) || ! is_array( $_POST['sp_home'] ) ) {
		return;
	}

	$defaults = sp_home_defaults();
	$raw      = wp_unslash( $_POST['sp_home'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$out      = array();
	$images   = array_merge( array_keys( sp_home_image_fallbacks() ), array( 'why_1_image', 'why_2_image', 'why_3_image', 'why_4_image', 'why_5_image' ) );
	$areas    = array( 'about_text', 'about_quote', 'why_title', 'quote_title', 'quote_text', 'sol_1_title', 'sol_1_text', 'sol_2_title', 'sol_2_text', 'sol_3_title', 'sol_3_text', 'sol_4_title', 'sol_4_text', 'news_1_text', 'news_2_text', 'news_3_text' );
	$links    = array( 'hero_btn1_url', 'hero_btn2_url', 'about_btn1_url', 'about_btn2_url', 'project_1_url', 'news_1_url', 'news_2_url', 'news_3_url', 'news_all_url' );

	foreach ( $defaults as $key => $default ) {
		if ( 'brands' === $key || 'brand_child_ids' === $key ) {
			continue;
		}
		if ( 'brand_center_id' === $key ) {
			$out[ $key ] = (string) absint( isset( $raw[ $key ] ) ? $raw[ $key ] : 0 );
			continue;
		}
		if ( 'news_use_posts' === $key ) {
			$out[ $key ] = ! empty( $raw[ $key ] ) ? '1' : '0';
			continue;
		}
		$value = isset( $raw[ $key ] ) ? (string) $raw[ $key ] : (string) $default;
		if ( preg_match( '/^why_[1-5]_media$/', $key ) ) {
			$out[ $key ] = 'image' === $value ? 'image' : 'icon';
			continue;
		}
		if ( preg_match( '/^why_[1-5]_icon$/', $key ) ) {
			$icon = strtolower( preg_replace( '/[^a-z0-9-]/', '', $value ) );
			$out[ $key ] = '' !== $icon ? $icon : (string) $default;
			continue;
		}
		if ( in_array( $key, $images, true ) ) {
			$out[ $key ] = absint( $value );
		} elseif ( in_array( $key, $areas, true ) ) {
			$out[ $key ] = sanitize_textarea_field( $value );
		} elseif ( in_array( $key, $links, true ) ) {
			$out[ $key ] = sp_sanitize_link( $value );
		} else {
			$out[ $key ] = sanitize_text_field( $value );
		}
	}

	$child_in = isset( $raw['brand_child_ids'] ) && is_array( $raw['brand_child_ids'] ) ? $raw['brand_child_ids'] : array();
	$child_ids = array();
	foreach ( $child_in as $child_id ) {
		$child_id = absint( $child_id );
		if ( $child_id > 0 ) {
			$child_ids[] = $child_id;
		}
	}
	$out['brand_child_ids'] = array_values( array_unique( $child_ids ) );
	$stored_brands          = get_post_meta( $post_id, SP_HOME_META_KEY, true );
	$out['brands']          = ( is_array( $stored_brands ) && ! empty( $stored_brands['brands'] ) && is_array( $stored_brands['brands'] ) ) ? $stored_brands['brands'] : $defaults['brands'];

	update_post_meta( $post_id, SP_HOME_META_KEY, $out );
}
add_action( 'save_post_page', 'sp_save_homepage_meta' );

/**
 * Homepage and about page share this section, so editing the homepage updates both.
 */
function sp_render_why_section(): void {
	?>
	<section class="why section">
		<img class="bg" src="<?php echo esc_url( sp_home_image( 'why_image' ) ); ?>" alt="">
		<div class="container">
			<p class="eyebrow" style="color:#cfeeff"><?php echo esc_html( sp_home( 'why_eyebrow' ) ); ?></p>
			<h2><?php echo nl2br( esc_html( (string) sp_home( 'why_title' ) ) ); ?></h2>
			<div class="why-grid">
				<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
					<article class="why-card">
						<?php
						$why_media = 'image' === (string) sp_home( "why_{$i}_media" ) ? 'image' : 'icon';
						$why_image = 'image' === $why_media ? sp_home_image( "why_{$i}_image" ) : '';
						if ( $why_image ) :
							?>
							<img src="<?php echo esc_url( $why_image ); ?>" alt="">
						<?php else : ?>
							<?php echo sp_icon( (string) sp_home( "why_{$i}_icon", 'circle-check' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
						<h3><?php echo esc_html( sp_home( "why_{$i}_title" ) ); ?></h3>
					</article>
				<?php endfor; ?>
			</div>
		</div>
	</section>
	<?php
}

function sp_home_admin_assets( string $hook ): void {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'sp-fontawesome', SP_THEME_URI . '/assets/vendor/fontawesome/css/fontawesome.min.css', array(), '6.7.2' );
	wp_enqueue_style( 'sp-fontawesome-solid', SP_THEME_URI . '/assets/vendor/fontawesome/css/solid.min.css', array( 'sp-fontawesome' ), '6.7.2' );
	wp_enqueue_style( 'sp-admin', SP_THEME_URI . '/assets/css/admin.css', array( 'sp-fontawesome-solid' ), SP_THEME_VERSION );
	wp_enqueue_script( 'sp-admin', SP_THEME_URI . '/assets/js/admin.js', array( 'jquery' ), SP_THEME_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'sp_home_admin_assets' );

/**
 * Hide the block editor on the homepage template, like the Korean theme.
 */
function sp_hide_home_editor(): void {
	$screen = get_current_screen();
	if ( ! $screen || 'page' !== $screen->id ) {
		return;
	}
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $post_id && sp_is_home_template( $post_id ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
}
add_action( 'add_meta_boxes', 'sp_hide_home_editor', 20 );
