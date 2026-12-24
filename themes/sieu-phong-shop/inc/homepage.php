<?php
/**
 * Homepage fields on the Trang chủ template.
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SPS_HOME_META_KEY = '_sps_homepage';
const SPS_HOME_TEMPLATE = 'page-templates/homepage.php';

/**
 * @return array<int,array<string,string>>
 */
function sps_default_categories(): array {
	return array(
		array( 'label' => 'Máy Bơm Tăng Áp', 'slug' => 'may-bom-tang-ap', 'image' => 'ban-hang-anh-007-rectangle-41', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Nước Đẩy Cao', 'slug' => 'may-bom-nuoc-day-cao', 'image' => 'ban-hang-anh-009-rectangle-42', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Chìm Hút Nước Thải', 'slug' => 'may-bom-chim-hut-nuoc-thai', 'image' => 'ban-hang-anh-011-rectangle-43', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Chìm Hút Bùn', 'slug' => 'may-bom-chim-hut-bun', 'image' => 'ban-hang-anh-013-rectangle-44', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Chìm Trục Ngang', 'slug' => 'may-bom-chim-truc-ngang', 'image' => 'ban-hang-anh-015-rectangle-45', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Hoả Tiễn', 'slug' => 'may-bom-hoa-tien', 'image' => 'ban-hang-anh-017-rectangle-46', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Định Lượng', 'slug' => 'may-bom-dinh-luong', 'image' => 'ban-hang-anh-047-image-42', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Hoá Chất', 'slug' => 'may-bom-hoa-chat', 'image' => 'ban-hang-anh-048-image-43', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Ly Tâm Trục Đứng', 'slug' => 'may-bom-ly-tam-truc-dung', 'image' => 'ban-hang-anh-020-rectangle-49', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Ly Tâm Ngang Đầu Inox', 'slug' => 'may-bom-ly-tam-ngang-dau-inox', 'image' => 'ban-hang-anh-022-rectangle-50', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Ly Tâm Trục Ngang Đầu Gang', 'slug' => 'may-bom-ly-tam-truc-ngang-dau-gang', 'image' => 'ban-hang-anh-008-rectangle-61', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Ly Tâm Trục Ngang Teco Việt Nam', 'slug' => 'may-bom-ly-tam-truc-ngang-teco-viet-nam', 'image' => 'ban-hang-anh-010-rectangle-62', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Màng Khí Nén', 'slug' => 'may-bom-mang-khi-nen', 'image' => 'ban-hang-anh-012-rectangle-63', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Nước Tuần Hoàn', 'slug' => 'may-bom-nuoc-tuan-hoan', 'image' => 'ban-hang-anh-014-rectangle-64', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Tự Hút', 'slug' => 'may-bom-tu-hut', 'image' => 'ban-hang-anh-016-rectangle-65', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Chữa Cháy', 'slug' => 'may-bom-chua-chay', 'image' => 'ban-hang-anh-049-image-44', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Hồ Bơi', 'slug' => 'may-bom-ho-boi', 'image' => 'ban-hang-anh-018-rectangle-67', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Nước Giếng', 'slug' => 'may-bom-nuoc-gieng', 'image' => 'ban-hang-anh-019-rectangle-68', 'image_id' => '' ),
		array( 'label' => 'Máy Bơm Nước Nông Nghiệp', 'slug' => 'may-bom-nuoc-nong-nghiep', 'image' => 'ban-hang-anh-021-rectangle-69', 'image_id' => '' ),
		array( 'label' => 'Máy Thổi Khí', 'slug' => 'may-thoi-khi', 'image' => 'ban-hang-anh-053-1796890897228-8893887034573683262-g546497577747843', 'image_id' => '' ),
	);
}

/**
 * @return array<string,mixed>
 */
function sps_home_defaults(): array {
	$news_title = 'Bơm tăng áp điện tử không ổn hoạt động thế nào? Vì sao hết tiếng “tạch tạch”?';
	return array(
		'hero_image'       => 0,
		'hero_title'       => 'Máy Bơm Dành Cho Nông Nghiệp',
		'hero_sub'         => 'Nguồn nước vững vàng – Mùa màng bội thu',
		'hero_btn'         => 'Khám Phá Sản Phẩm',
		'hero_btn_url'     => '#danh-muc',
		'cat_title'        => 'Danh Mục Sản Phẩm',
		'new_title'        => 'Sản Phẩm Mới',
		'new_all'          => 'Xem Tất Cả Sản Phẩm',
		'promo_image'      => 0,
		'promo_alt'        => 'Khuyến mãi tháng 12 giảm đến 30%',
		'tab_1'            => 'Máy Bơm Dân Dụng',
		'tab_1_slug'       => 'may-bom-dan-dung',
		'tab_2'            => 'Máy Bơm Nông Nghiệp',
		'tab_2_slug'       => 'may-bom-nong-nghiep',
		'tab_3'            => 'Máy Bơm Công Nghiệp',
		'tab_3_slug'       => 'may-bom-cong-nghiep',
		'tab_4'            => 'Máy Bơm PCCC',
		'tab_4_slug'       => 'may-bom-pccc',
		'tab_count'        => '10',
		'brand_1_image'    => 0,
		'brand_1_slug'     => 'wilo',
		'brand_1_alt'      => 'Máy bơm nước Wilo công nghệ Đức',
		'brand_2_image'    => 0,
		'brand_2_slug'     => 'varem',
		'brand_2_alt'      => 'Bình tích áp Varem nhập khẩu Ý',
		'brand_3_image'    => 0,
		'brand_3_slug'     => 'pentax',
		'brand_3_alt'      => 'Máy bơm Pentax nhập khẩu Ý',
		'news_title'       => 'Cập Nhật Tin Tức, Ưu Đãi Và Nhiều Thông Tin Khác',
		'testimonial'      => 'Đơn hàng đầu tiên của tôi đã được giao đến hôm nay trong tình trạng hoàn hảo. Từ lúc tôi gửi câu hỏi về sản phẩm, thực hiện mua hàng, cho đến khâu vận chuyển và cuối cùng là giao hàng, công ty các bạn luôn giữ liên lạc với tôi. Dịch vụ thật tuyệt vời. Tôi rất mong sẽ tiếp tục mua sắm trên trang web của các bạn trong tương lai và chắc chắn sẽ giới thiệu nơi này cho người khác.',
		'testimonial_cite' => '- KH.Nguyễn Văn A',
		'reviews_label'    => 'Xem tất cả đánh giá',
		'reviews_url'      => '#',
		'commit_1_title'   => 'Sản Phẩm Nhập Khẩu',
		'commit_1_text'    => 'Chất lượng cao cấp',
		'commit_2_title'   => 'Bảo Hành Chính Hãng',
		'commit_2_text'    => 'Lên đến 24 tháng',
		'commit_3_title'   => 'Giao Hàng Toàn Quốc',
		'commit_3_text'    => 'Nhanh chóng, an toàn',
		'commit_4_title'   => 'Hỗ Trợ 24/7',
		'commit_4_text'    => 'Tư vấn nhiệt tình',
		'stats_image'      => 0,
		'stats_title'      => 'Siêu Phong Chuyên Cung Cấp Giải Pháp Cấp Nước, Tăng Áp & PCCC Chính Hãng 100%.',
		'stats_text'       => 'Giải pháp cấp thoát nước toàn diện cho gia đình, nông nghiệp, công nghiệp và phòng cháy chữa cháy trên toàn quốc.',
		'stat_1_num'       => '+10',
		'stat_1_label'     => 'Năm Kinh Nghiệm Trong Ngành',
		'stat_2_num'       => '+2.000',
		'stat_2_label'     => 'Dòng Sản Phẩm Thương Hiệu Máy Bơm',
		'stat_3_num'       => '+10.000',
		'stat_3_label'     => 'Sản Phẩm Đã Bàn Giao',
		'consult_title'    => 'Liên Hệ Tư Vấn',
		'consult_text'     => 'Để lại họ tên và số điện thoại, Siêu Phong sẽ liên hệ tư vấn sản phẩm và báo giá phù hợp với nhu cầu của bạn.',
		'categories'       => sps_default_categories(),
		'brands'           => array(
			array( 'image' => 'ban-hang-anh-035-image-35', 'image_id' => '', 'alt' => 'Logo thương hiệu' ),
			array( 'image' => 'ban-hang-anh-036-image-36', 'image_id' => '', 'alt' => 'Logo thương hiệu' ),
			array( 'image' => 'ban-hang-anh-037-image-34', 'image_id' => '', 'alt' => 'Logo thương hiệu' ),
			array( 'image' => 'ban-hang-anh-038-image-37', 'image_id' => '', 'alt' => 'Logo thương hiệu' ),
			array( 'image' => 'ban-hang-anh-039-image-38', 'image_id' => '', 'alt' => 'Logo thương hiệu' ),
			array( 'image' => 'ban-hang-anh-040-image-39', 'image_id' => '', 'alt' => 'Logo thương hiệu' ),
		),
		'news'             => array(
			array( 'title' => $news_title, 'image' => 'ban-hang-anh-051-image-29', 'image_id' => '', 'url' => '#' ),
			array( 'title' => $news_title, 'image' => 'ban-hang-anh-052-image-29-1', 'image_id' => '', 'url' => '#' ),
			array( 'title' => $news_title, 'image' => 'ban-hang-anh-051-image-29', 'image_id' => '', 'url' => '#' ),
			array( 'title' => $news_title, 'image' => 'ban-hang-anh-052-image-29-1', 'image_id' => '', 'url' => '#' ),
			array( 'title' => $news_title, 'image' => 'ban-hang-anh-051-image-29', 'image_id' => '', 'url' => '#' ),
			array( 'title' => $news_title, 'image' => 'ban-hang-anh-052-image-29-1', 'image_id' => '', 'url' => '#' ),
			array( 'title' => $news_title, 'image' => 'ban-hang-anh-051-image-29', 'image_id' => '', 'url' => '#' ),
		),
	);
}

/**
 * @return array<string,string>
 */
function sps_home_image_fallbacks(): array {
	return array(
		'hero_image'    => 'ban-hang-anh-005-gemini-generated-image-f3726f3726f3726f-1',
		'promo_image'   => 'ban-hang-anh-004-gemini-generated-image-olqam5olqam5olqa-1',
		'brand_1_image' => 'ban-hang-anh-045-image-45',
		'brand_2_image' => 'ban-hang-anh-001-gemini-generated-image-s5ttods5ttods5tt-1',
		'brand_3_image' => 'ban-hang-anh-003-gemini-generated-image-v95r4gv95r4gv95r-1',
		'stats_image'   => 'ban-hang-anh-050-image-47',
	);
}

/**
 * @param array<string,mixed> $meta Meta.
 * @return array<string,mixed>
 */
function sps_bind_home_media_ids( array $meta ): array {
	foreach ( sps_home_image_fallbacks() as $key => $slug ) {
		if ( absint( isset( $meta[ $key ] ) ? $meta[ $key ] : 0 ) < 1 ) {
			$meta[ $key ] = sps_media_id_by_slug( $slug );
		}
	}
	foreach ( array( 'categories', 'brands', 'news' ) as $group ) {
		if ( empty( $meta[ $group ] ) || ! is_array( $meta[ $group ] ) ) {
			continue;
		}
		foreach ( $meta[ $group ] as $i => $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			if ( absint( isset( $row['image_id'] ) ? $row['image_id'] : 0 ) < 1 && ! empty( $row['image'] ) ) {
				$meta[ $group ][ $i ]['image_id'] = (string) sps_media_id_by_slug( (string) $row['image'] );
			}
		}
	}
	return $meta;
}

function sps_home_page_id(): int {
	$front = (int) get_option( 'page_on_front' );
	if ( $front > 0 && SPS_HOME_TEMPLATE === get_page_template_slug( $front ) ) {
		return $front;
	}
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template',
			'meta_value'     => SPS_HOME_TEMPLATE,
			'fields'         => 'ids',
		)
	);
	return $pages ? (int) $pages[0] : $front;
}

/**
 * @return array<string,mixed>
 */
function sps_get_home_meta( int $post_id = 0 ): array {
	$defaults = sps_home_defaults();
	if ( $post_id < 1 ) {
		$post_id = sps_home_page_id();
	}
	$stored = $post_id > 0 ? get_post_meta( $post_id, SPS_HOME_META_KEY, true ) : array();
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	$meta = array_merge( $defaults, $stored );
	foreach ( array( 'categories', 'brands', 'news' ) as $group ) {
		if ( empty( $meta[ $group ] ) || ! is_array( $meta[ $group ] ) ) {
			$meta[ $group ] = $defaults[ $group ];
		}
	}
	return sps_bind_home_media_ids( $meta );
}

/**
 * @param mixed $default Default.
 * @return mixed
 */
function sps_home( string $key, $default = '' ) {
	$meta = sps_get_home_meta();
	return array_key_exists( $key, $meta ) ? $meta[ $key ] : $default;
}

function sps_home_image( string $key ): string {
	$fallbacks = sps_home_image_fallbacks();
	$file      = isset( $fallbacks[ $key ] ) ? $fallbacks[ $key ] : '';
	return sps_image_url( sps_home( $key, 0 ), $file );
}

function sps_is_home_template( int $post_id ): bool {
	return SPS_HOME_TEMPLATE === get_page_template_slug( $post_id );
}

/**
 * Products for a homepage row. Falls back to the latest products when a term is empty.
 *
 * @return array<int,WC_Product>
 */
function sps_home_products( string $taxonomy = '', string $slug = '', int $limit = 5, bool $fallback = true ): array {
	$args = array( 'limit' => $limit );
	if ( '' !== $taxonomy && '' !== $slug ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $slug,
			),
		);
	}
	$products = sps_query_products( $args );
	if ( $fallback && count( $products ) < 1 && '' !== $slug ) {
		$products = sps_query_products( array( 'limit' => $limit ) );
	}
	return $products;
}

function sps_home_tab_count(): int {
	return sps_home_tab_count_from_meta( sps_get_home_meta() );
}

/**
 * @param array<string,mixed> $meta Meta.
 */
function sps_home_tab_count_from_meta( array $meta ): int {
	$count = isset( $meta['tab_count'] ) ? absint( $meta['tab_count'] ) : 10;
	return max( 1, min( 24, $count ? $count : 10 ) );
}

/**
 * @return array<int,array{label:string,slug:string}>
 */
function sps_home_tabs(): array {
	$tabs = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$slug  = sanitize_title( (string) sps_home( 'tab_' . $i . '_slug' ) );
		$label = trim( (string) sps_home( 'tab_' . $i ) );
		if ( '' === $slug && '' === $label ) {
			continue;
		}
		if ( '' === $label && '' !== $slug ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );
			$label = $term instanceof WP_Term ? $term->name : $slug;
		}
		$tabs[] = array(
			'label' => $label,
			'slug'  => $slug,
		);
	}
	return $tabs;
}

function sps_register_home_metabox(): void {
	add_meta_box(
		'sps-homepage',
		__( 'Nội dung trang chủ', 'sieu-phong-shop' ),
		'sps_render_home_metabox',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sps_register_home_metabox' );

function sps_render_home_metabox( WP_Post $post ): void {
	if ( ! sps_is_home_template( $post->ID ) ) {
		echo '<p>Chọn mẫu trang <strong>Trang chủ Siêu Phong Shop</strong> để sửa các khối của trang chủ.</p>';
		return;
	}
	$meta = sps_get_home_meta( $post->ID );
	wp_nonce_field( 'sps_save_home', 'sps_home_nonce' );
	echo '<div class="sp-home-meta">';
	sps_home_admin_section(
		'Hero',
		function () use ( $meta ) {
			sps_home_admin_image( 'hero_image', 'Ảnh nền', $meta );
			sps_home_admin_text( 'hero_title', 'Tiêu đề', $meta );
			sps_home_admin_text( 'hero_sub', 'Phụ đề', $meta );
			sps_home_admin_text( 'hero_btn', 'Nút', $meta );
			sps_home_admin_text( 'hero_btn_url', 'Link nút', $meta );
		}
	);
	sps_home_admin_section(
		'Danh mục',
		function () use ( $meta ) {
			sps_home_admin_text( 'cat_title', 'Tiêu đề', $meta );
			foreach ( $meta['categories'] as $i => $row ) {
				echo '<div class="sp-brand-row">';
				printf( '<input type="hidden" name="sps_home[categories][%1$d][image]" value="%2$s">', (int) $i, esc_attr( $row['image'] ) );
				printf(
					'<div class="sp-field" data-sp-image-field><input type="hidden" name="sps_home[categories][%1$d][image_id]" value="%2$s" data-sp-image-id><div class="sp-image-preview" data-sp-image-preview>%3$s</div><button type="button" class="button" data-sp-image-pick>Ảnh</button></div>',
					(int) $i,
					esc_attr( (string) $row['image_id'] ),
					sps_image_url( $row['image_id'], $row['image'] ) ? '<img src="' . esc_url( sps_image_url( $row['image_id'], $row['image'] ) ) . '" alt="">' : ''
				);
				printf( '<input type="text" name="sps_home[categories][%1$d][label]" value="%2$s">', (int) $i, esc_attr( $row['label'] ) );
				printf( '<input type="text" name="sps_home[categories][%1$d][slug]" value="%2$s" placeholder="slug danh mục">', (int) $i, esc_attr( $row['slug'] ) );
				echo '</div>';
			}
		}
	);
	sps_home_admin_section(
		'Sản phẩm và banner',
		function () use ( $meta ) {
			sps_home_admin_text( 'new_title', 'Tiêu đề sản phẩm mới', $meta );
			sps_home_admin_text( 'new_all', 'Link xem tất cả', $meta );
			sps_home_admin_image( 'promo_image', 'Banner khuyến mãi', $meta );
			sps_home_admin_text( 'promo_alt', 'Mô tả banner', $meta );
			echo '<p>Chọn tối đa 4 danh mục cho tab sản phẩm. Để trống danh mục nếu không hiện tab đó.</p>';
			$product_cats = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'hide_empty' => false,
				)
			);
			if ( ! is_array( $product_cats ) ) {
				$product_cats = array();
			}
			for ( $i = 1; $i <= 4; $i++ ) {
				sps_home_admin_text( 'tab_' . $i, 'Tên tab ' . $i, $meta );
				$current = (string) ( isset( $meta[ 'tab_' . $i . '_slug' ] ) ? $meta[ 'tab_' . $i . '_slug' ] : '' );
				echo '<label class="sp-field"><span class="sp-label">Danh mục tab ' . esc_html( (string) $i ) . '</span>';
				echo '<select class="widefat" name="sps_home[tab_' . esc_attr( (string) $i ) . '_slug]">';
				echo '<option value="">Không hiện tab</option>';
				foreach ( $product_cats as $term ) {
					if ( ! $term instanceof WP_Term || 'chua-phan-loai' === $term->slug ) {
						continue;
					}
					printf(
						'<option value="%1$s"%2$s>%3$s</option>',
						esc_attr( $term->slug ),
						selected( $current, $term->slug, false ),
						esc_html( $term->name )
					);
				}
				echo '</select></label>';
			}
			printf(
				'<label class="sp-field"><span class="sp-label">Số sản phẩm mỗi tab</span><input type="number" min="1" max="24" name="sps_home[tab_count]" value="%s"></label>',
				esc_attr( (string) sps_home_tab_count_from_meta( $meta ) )
			);
			for ( $i = 1; $i <= 3; $i++ ) {
				sps_home_admin_image( 'brand_' . $i . '_image', 'Banner thương hiệu ' . $i, $meta );
				sps_home_admin_text( 'brand_' . $i . '_slug', 'Slug thương hiệu ' . $i, $meta );
				sps_home_admin_text( 'brand_' . $i . '_alt', 'Mô tả banner ' . $i, $meta );
			}
		}
	);
	sps_home_admin_section(
		'Tin tức',
		function () use ( $meta ) {
			sps_home_admin_text( 'news_title', 'Tiêu đề', $meta );
			foreach ( $meta['news'] as $i => $row ) {
				echo '<div class="sp-home-sec">';
				printf( '<input type="hidden" name="sps_home[news][%1$d][image]" value="%2$s">', (int) $i, esc_attr( $row['image'] ) );
				printf(
					'<div class="sp-field" data-sp-image-field><span class="sp-label">Ảnh tin %1$d</span><input type="hidden" name="sps_home[news][%2$d][image_id]" value="%3$s" data-sp-image-id><div class="sp-image-preview" data-sp-image-preview>%4$s</div><button type="button" class="button" data-sp-image-pick>Chọn ảnh</button></div>',
					(int) $i + 1,
					(int) $i,
					esc_attr( (string) $row['image_id'] ),
					sps_image_url( $row['image_id'], $row['image'] ) ? '<img src="' . esc_url( sps_image_url( $row['image_id'], $row['image'] ) ) . '" alt="">' : ''
				);
				printf( '<label class="sp-field"><span class="sp-label">Tiêu đề</span><input type="text" class="large-text" name="sps_home[news][%1$d][title]" value="%2$s"></label>', (int) $i, esc_attr( $row['title'] ) );
				printf( '<label class="sp-field"><span class="sp-label">Link</span><input type="text" class="large-text" name="sps_home[news][%1$d][url]" value="%2$s"></label>', (int) $i, esc_attr( $row['url'] ) );
				echo '</div>';
			}
		}
	);
	sps_home_admin_section(
		'Đánh giá, cam kết, số liệu',
		function () use ( $meta ) {
			sps_home_admin_text( 'reviews_label', 'Nút đánh giá', $meta );
			sps_home_admin_text( 'reviews_url', 'Link đánh giá', $meta );
			for ( $i = 1; $i <= 4; $i++ ) {
				sps_home_admin_text( 'commit_' . $i . '_title', 'Cam kết ' . $i, $meta );
				sps_home_admin_text( 'commit_' . $i . '_text', 'Mô tả cam kết ' . $i, $meta );
			}
			sps_home_admin_image( 'stats_image', 'Ảnh số liệu', $meta );
			sps_home_admin_area( 'stats_title', 'Tiêu đề số liệu', $meta );
			sps_home_admin_area( 'stats_text', 'Mô tả số liệu', $meta );
			for ( $i = 1; $i <= 3; $i++ ) {
				sps_home_admin_text( 'stat_' . $i . '_num', 'Số ' . $i, $meta );
				sps_home_admin_text( 'stat_' . $i . '_label', 'Nhãn số ' . $i, $meta );
			}
			sps_home_admin_text( 'consult_title', 'Tiêu đề tư vấn', $meta );
			sps_home_admin_area( 'consult_text', 'Mô tả tư vấn', $meta );
		}
	);
	echo '</div>';
}

/**
 * @param callable $callback Section fields.
 */
function sps_home_admin_section( string $title, callable $callback ): void {
	echo '<section class="sp-home-sec"><h3>' . esc_html( $title ) . '</h3>';
	$callback();
	echo '</section>';
}

/**
 * @param array<string,mixed> $meta Meta.
 */
function sps_home_admin_text( string $key, string $label, array $meta ): void {
	printf(
		'<label class="sp-field"><span class="sp-label">%1$s</span><input type="text" class="large-text" name="sps_home[%2$s]" value="%3$s"></label>',
		esc_html( $label ),
		esc_attr( $key ),
		esc_attr( (string) ( isset( $meta[ $key ] ) ? $meta[ $key ] : '' ) )
	);
}

/**
 * @param array<string,mixed> $meta Meta.
 */
function sps_home_admin_area( string $key, string $label, array $meta ): void {
	printf(
		'<label class="sp-field"><span class="sp-label">%1$s</span><textarea class="large-text" rows="3" name="sps_home[%2$s]">%3$s</textarea></label>',
		esc_html( $label ),
		esc_attr( $key ),
		esc_textarea( (string) ( isset( $meta[ $key ] ) ? $meta[ $key ] : '' ) )
	);
}

/**
 * @param array<string,mixed> $meta Meta.
 */
function sps_home_admin_image( string $key, string $label, array $meta ): void {
	$url = sps_image_url( isset( $meta[ $key ] ) ? $meta[ $key ] : 0, isset( sps_home_image_fallbacks()[ $key ] ) ? sps_home_image_fallbacks()[ $key ] : '' );
	?>
	<div class="sp-field" data-sp-image-field>
		<span class="sp-label"><?php echo esc_html( $label ); ?></span>
		<input type="hidden" name="sps_home[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) absint( isset( $meta[ $key ] ) ? $meta[ $key ] : 0 ) ); ?>" data-sp-image-id>
		<div class="sp-image-preview" data-sp-image-preview>
			<?php if ( $url ) : ?>
				<img src="<?php echo esc_url( $url ); ?>" alt="">
			<?php endif; ?>
		</div>
		<button type="button" class="button" data-sp-image-pick>Chọn ảnh</button>
		<button type="button" class="button-link" data-sp-image-clear>Ảnh mặc định</button>
	</div>
	<?php
}

function sps_save_homepage_meta( int $post_id ): void {
	if ( ! isset( $_POST['sps_home_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sps_home_nonce'] ) ), 'sps_save_home' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	if ( ! sps_is_home_template( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['sps_home'] ) || ! is_array( $_POST['sps_home'] ) ) {
		return;
	}

	$defaults = sps_home_defaults();
	$raw      = wp_unslash( $_POST['sps_home'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$out      = array();
	$images   = array_keys( sps_home_image_fallbacks() );
	$areas    = array( 'testimonial', 'stats_title', 'stats_text', 'consult_text' );
	$links    = array( 'hero_btn_url', 'reviews_url' );

	foreach ( $defaults as $key => $default ) {
		if ( in_array( $key, array( 'categories', 'brands', 'news' ), true ) ) {
			continue;
		}
		$value = isset( $raw[ $key ] ) ? (string) $raw[ $key ] : (string) $default;
		if ( in_array( $key, $images, true ) ) {
			$out[ $key ] = absint( $value );
		} elseif ( in_array( $key, $areas, true ) ) {
			$out[ $key ] = sanitize_textarea_field( $value );
		} elseif ( in_array( $key, $links, true ) ) {
			$out[ $key ] = sps_sanitize_link( $value );
		} elseif ( 'tab_count' === $key ) {
			$out[ $key ] = (string) max( 1, min( 24, absint( $value ) ) );
		} elseif ( preg_match( '/^tab_[1-4]_slug$/', $key ) ) {
			$out[ $key ] = sanitize_title( $value );
		} else {
			$out[ $key ] = sanitize_text_field( $value );
		}
	}

	$cats_in = isset( $raw['categories'] ) && is_array( $raw['categories'] ) ? $raw['categories'] : array();
	$cats    = array();
	foreach ( $defaults['categories'] as $i => $fallback ) {
		$row    = isset( $cats_in[ $i ] ) && is_array( $cats_in[ $i ] ) ? $cats_in[ $i ] : array();
		$cats[] = array(
			'label'    => isset( $row['label'] ) ? sanitize_text_field( (string) $row['label'] ) : $fallback['label'],
			'slug'     => isset( $row['slug'] ) ? sanitize_title( (string) $row['slug'] ) : $fallback['slug'],
			'image'    => isset( $row['image'] ) ? sanitize_file_name( (string) $row['image'] ) : $fallback['image'],
			'image_id' => isset( $row['image_id'] ) ? (string) absint( $row['image_id'] ) : '',
		);
	}
	$out['categories'] = $cats;

	$news_in = isset( $raw['news'] ) && is_array( $raw['news'] ) ? $raw['news'] : array();
	$news    = array();
	foreach ( $defaults['news'] as $i => $fallback ) {
		$row    = isset( $news_in[ $i ] ) && is_array( $news_in[ $i ] ) ? $news_in[ $i ] : array();
		$news[] = array(
			'title'    => isset( $row['title'] ) ? sanitize_text_field( (string) $row['title'] ) : $fallback['title'],
			'url'      => isset( $row['url'] ) ? sps_sanitize_link( (string) $row['url'] ) : $fallback['url'],
			'image'    => isset( $row['image'] ) ? sanitize_file_name( (string) $row['image'] ) : $fallback['image'],
			'image_id' => isset( $row['image_id'] ) ? (string) absint( $row['image_id'] ) : '',
		);
	}
	$out['news']   = $news;
	$out['brands'] = $defaults['brands'];
	$previous      = get_post_meta( $post_id, SPS_HOME_META_KEY, true );
	if ( is_array( $previous ) && isset( $previous['reviews'] ) && is_array( $previous['reviews'] ) ) {
		$out['reviews'] = $previous['reviews'];
	}

	update_post_meta( $post_id, SPS_HOME_META_KEY, $out );
}
add_action( 'save_post_page', 'sps_save_homepage_meta' );

function sps_home_admin_assets( string $hook ): void {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'sps-admin', SPS_THEME_URI . '/assets/css/admin.css', array(), SPS_THEME_VERSION );
	wp_enqueue_script( 'sps-admin', SPS_THEME_URI . '/assets/js/admin.js', array( 'jquery' ), SPS_THEME_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'sps_home_admin_assets' );

function sps_hide_home_editor(): void {
	$screen = get_current_screen();
	if ( ! $screen || 'page' !== $screen->id ) {
		return;
	}
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $post_id && sps_is_home_template( $post_id ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
}
add_action( 'add_meta_boxes', 'sps_hide_home_editor', 20 );
