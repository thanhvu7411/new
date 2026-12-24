<?php
/**
 * About, contact, projects, and news pages following the Siêu Phong layout.
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SPS_ABOUT_META_KEY   = '_sps_about';
const SPS_CONTACT_META_KEY = '_sps_contact';
const SPS_ABOUT_TEMPLATE   = 'page-templates/about.php';
const SPS_CONTACT_TEMPLATE = 'page-templates/contact.php';
const SPS_PROJECTS_TEMPLATE = 'page-templates/projects.php';
const SPS_NEWS_TEMPLATE    = 'page-templates/news.php';

function sps_page_url( string $slug ): string {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		$link = get_permalink( $page );
		if ( $link ) {
			return $link;
		}
	}
	return home_url( '/' . $slug . '/' );
}

function sps_tel_href( string $phone ): string {
	$digits = preg_replace( '/\D+/', '', $phone );
	return $digits ? 'tel:' . $digits : '';
}

/**
 * Pull a Google Maps URL out of an embed link or an iframe embed code.
 */
function sps_map_embed_src( string $saved ): string {
	$saved = trim( $saved );
	if ( '' === $saved ) {
		return '';
	}
	if ( preg_match( '/<iframe\b[^>]*\bsrc=(["\'])(.*?)\1/i', $saved, $match ) ) {
		$saved = html_entity_decode( $match[2], ENT_QUOTES | ENT_HTML5 );
	}
	$saved = trim( $saved );
	return sps_is_map_embed_url( $saved ) ? $saved : '';
}

/**
 * Keep a pasted store embed code, or the embed link inside it.
 */
function sps_sanitize_map_embed( string $saved ): string {
	$saved = trim( $saved );
	if ( '' === $saved || '' === sps_map_embed_src( $saved ) ) {
		return '';
	}
	return $saved;
}

function sps_is_map_embed_url( string $url ): bool {
	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( ! is_string( $host ) || '' === $host ) {
		return false;
	}
	$host = strtolower( $host );
	return (bool) preg_match( '/(^|\.)google\.[a-z.]+$/', $host ) || 'maps.google.com' === $host;
}

/**
 * Store embed when saved, otherwise a map of the showroom address.
 */
function sps_map_embed_url( string $address, string $saved = '' ): string {
	$src = sps_map_embed_src( $saved );
	if ( '' !== $src ) {
		return $src;
	}
	$address = trim( $address );
	if ( '' === $address ) {
		return '';
	}
	return 'https://maps.google.com/maps?q=' . rawurlencode( $address ) . '&output=embed';
}

/**
 * @return array<string,string>
 */
function sps_about_defaults(): array {
	return array(
		'hero_image'       => '0',
		'hero_eyebrow'     => 'Về chúng tôi',
		'hero_title'       => 'SIÊU PHONG',
		'hero_text'        => 'Nhà phân phối máy bơm nước chính hãng, đồng hành cùng công trình từ năm 2009.',
		'hero_btn1_label'  => 'Liên hệ tư vấn',
		'hero_btn1_url'    => '',
		'hero_btn2_label'  => 'Xem sản phẩm',
		'hero_btn2_url'    => '',
		'story_image'      => '0',
		'story_side_image' => '0',
		'story_eyebrow'    => 'Câu chuyện',
		'story_title'      => 'Từ năm 2009 đến mạng lưới trên cả nước',
		'story_text'       => 'Được thành lập từ năm 2009, Siêu Phong tự hào là đơn vị tiên phong trong lĩnh vực nhập khẩu và phân phối các dòng máy bơm nước chuyên dụng tại Việt Nam. Từ những ngày đầu với sứ mệnh mang nguồn nước sạch đến mọi công trình, đến nay Siêu Phong đã trở thành nhà phân phối ủy quyền của các thương hiệu Wilo (Đức), Pentax (Ý), Tsurumi (Nhật) và nhiều đối tác khác.',
		'story_text_2'     => 'Siêu Phong cung cấp giải pháp cấp thoát nước toàn diện, bền vững và tối ưu chi phí cho hàng ngàn dự án. Đội ngũ kỹ thuật tư vấn chọn bơm, lắp đặt và bảo hành để công trình vận hành ổn định.',
		'story_quote'      => 'Trở thành biểu tượng niềm tin số 1 tại Việt Nam trong ngành phân phối thiết bị máy bơm nước và giải pháp xử lý môi trường. Mở rộng mạng lưới đại lý phủ sóng toàn quốc.',
		'year'             => '2009',
		'year_label'       => 'Năm thành lập',
		'stat1_num'        => '15+',
		'stat1_label'      => 'Năm kinh nghiệm',
		'stat2_num'        => '5000+',
		'stat2_label'      => 'Dự án đã hoàn thành',
		'mission_title'    => 'Sứ mệnh',
		'mission_text'     => 'Mang nguồn nước sạch và giải pháp bơm phù hợp đến mọi công trình, với sản phẩm chính hãng và chi phí vận hành rõ ràng.',
		'vision_title'     => 'Tầm nhìn',
		'vision_text'      => 'Trở thành biểu tượng niềm tin số 1 tại Việt Nam trong ngành phân phối thiết bị máy bơm nước và giải pháp xử lý môi trường.',
		'value_title'      => 'Giá trị',
		'value_text'       => 'Tư vấn đúng nhu cầu, hàng chính hãng, bảo hành rõ ràng và mở rộng mạng lưới đại lý phủ sóng toàn quốc.',
		'why_image'        => '0',
		'why_eyebrow'      => 'Công ty TNHH Thương mại XNK Siêu Phong',
		'why_title'        => "Vì Sao Chọn\nMáy Bơm Nước Siêu Phong",
		'why_1_title'      => 'Nhà phân phối chính hãng',
		'why_2_title'      => 'Giải pháp toàn diện tối ưu',
		'why_3_title'      => 'Đội ngũ kỹ thuật giàu kinh nghiệm',
		'why_4_title'      => 'Bảo hành toàn diện',
		'why_5_title'      => 'Tư vấn chuyên sâu',
		'cta_title'        => 'Cần tư vấn giải pháp máy bơm?',
		'cta_text'         => 'Để lại thông tin, đội ngũ Siêu Phong sẽ liên hệ và báo giá trong thời gian sớm nhất.',
		'cta_label'        => 'Liên hệ ngay',
		'cta_url'          => '',
	);
}

/**
 * @return array<string,string>
 */
function sps_about_image_fallbacks(): array {
	return array(
		'hero_image'       => 'gioi-thieu-anh-021-bo-m-nu-o-c-tu-o-i-tie-u-giu-a-vu-o-n-ca-y-1',
		'story_image'      => 'gioi-thieu-anh-019-1797320311193-8893887034573683262-g546497577747843',
		'story_side_image' => 'gioi-thieu-anh-033-image-14',
		'why_image'        => 'gioi-thieu-anh-022-thie-t-bi-bo-m-chu-a-cha-y-giu-a-o-thi-1',
	);
}

/**
 * @return array<string,string>
 */
function sps_contact_defaults(): array {
	return array(
		'hero_image'   => '0',
		'hero_eyebrow' => 'Liên hệ',
		'hero_title'   => 'Kết nối với Siêu Phong',
		'hero_text'    => 'Gọi hotline, nhắn Zalo hoặc để lại thông tin. Đội ngũ kỹ thuật sẽ tư vấn máy bơm và báo giá.',
		'info_title'   => 'Thông tin liên hệ',
		'form_title'   => 'Gửi yêu cầu',
		'form_note'    => 'Chúng tôi sẽ liên hệ lại trong thời gian sớm nhất.',
		'form_id'      => '0',
		'map_title'    => 'Bản đồ',
		'map_url'      => '',
	);
}

function sps_inner_page_id( string $template ): int {
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template',
			'meta_value'     => $template,
			'fields'         => 'ids',
		)
	);
	return $pages ? (int) $pages[0] : 0;
}

/**
 * @param array<string,string> $defaults Defaults.
 * @return array<string,string>
 */
function sps_get_inner_meta( int $post_id, string $meta_key, array $defaults ): array {
	$stored = $post_id > 0 ? get_post_meta( $post_id, $meta_key, true ) : array();
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	$clean = array();
	foreach ( $stored as $key => $value ) {
		if ( is_string( $key ) && ( is_string( $value ) || is_numeric( $value ) ) ) {
			$clean[ $key ] = (string) $value;
		}
	}
	return array_merge( $defaults, $clean );
}

/**
 * @return array<string,string>
 */
function sps_get_about_meta( int $post_id = 0 ): array {
	if ( $post_id < 1 ) {
		$post_id = sps_inner_page_id( SPS_ABOUT_TEMPLATE );
	}
	$meta = sps_get_inner_meta( $post_id, SPS_ABOUT_META_KEY, sps_about_defaults() );
	if ( '' === trim( $meta['hero_btn1_url'] ) ) {
		$meta['hero_btn1_url'] = sps_page_url( 'lien-he' );
	}
	if ( '' === trim( $meta['hero_btn2_url'] ) ) {
		$meta['hero_btn2_url'] = sps_shop_url();
	}
	if ( '' === trim( $meta['cta_url'] ) ) {
		$meta['cta_url'] = sps_page_url( 'lien-he' );
	}
	return $meta;
}

/**
 * @return array<string,string>
 */
function sps_get_contact_meta( int $post_id = 0 ): array {
	if ( $post_id < 1 ) {
		$post_id = sps_inner_page_id( SPS_CONTACT_TEMPLATE );
	}
	return sps_get_inner_meta( $post_id, SPS_CONTACT_META_KEY, sps_contact_defaults() );
}

function sps_about( string $key ): string {
	$meta = sps_get_about_meta();
	return isset( $meta[ $key ] ) ? (string) $meta[ $key ] : '';
}

function sps_contact( string $key ): string {
	$meta = sps_get_contact_meta();
	return isset( $meta[ $key ] ) ? (string) $meta[ $key ] : '';
}

function sps_about_image( string $key ): string {
	$fallbacks = sps_about_image_fallbacks();
	$file      = isset( $fallbacks[ $key ] ) ? $fallbacks[ $key ] : '';
	return sps_image_url( sps_about( $key ), $file );
}

function sps_contact_image( string $key ): string {
	return sps_image_url( sps_contact( $key ), 'gioi-thieu-anh-030-image-10' );
}

/**
 * @return array<int,WP_Post>
 */
function sps_latest_posts( string $post_type, int $count ): array {
	if ( ! post_type_exists( $post_type ) ) {
		return array();
	}
	$posts = get_posts(
		array(
			'post_type'           => $post_type,
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'ignore_sticky_posts' => true,
		)
	);
	return is_array( $posts ) ? $posts : array();
}

function sps_project_place( int $post_id ): string {
	$terms = get_the_terms( $post_id, 'location' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	$names = array();
	foreach ( $terms as $term ) {
		$names[] = $term->name;
	}
	return implode( ', ', $names );
}

function sps_render_project_card( WP_Post $post, bool $main = false, bool $more = false ): void {
	$image = get_the_post_thumbnail_url( $post, 'large' );
	$place = sps_project_place( (int) $post->ID );
	$class = $main ? 'project project-main' : 'project';
	?>
	<figure class="<?php echo esc_attr( $class ); ?>">
		<a class="project-link" href="<?php echo esc_url( get_permalink( $post ) ); ?>">
			<?php if ( $image ) : ?>
				<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title( $post ) ); ?>">
			<?php endif; ?>
			<figcaption>
				<?php if ( $place ) : ?>
					<small><?php echo esc_html( $place ); ?></small>
				<?php endif; ?>
				<h3><?php echo esc_html( get_the_title( $post ) ); ?></h3>
				<?php if ( $more ) : ?>
					<span class="more">Xem chi tiết <?php echo sps_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<?php endif; ?>
			</figcaption>
		</a>
	</figure>
	<?php
}

/**
 * @param array<int,WP_Post> $projects Projects.
 */
function sps_render_project_mosaic( array $projects ): void {
	if ( ! $projects ) {
		return;
	}
	$first = array_shift( $projects );
	?>
	<div class="project-grid">
		<?php sps_render_project_card( $first, true, true ); ?>
		<?php if ( $projects ) : ?>
			<div class="project-side">
				<?php
				$side = array_shift( $projects );
				if ( $side ) {
					sps_render_project_card( $side );
				}
				if ( $projects ) :
					?>
					<div class="project-row">
						<?php foreach ( $projects as $project ) : ?>
							<?php sps_render_project_card( $project ); ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

function sps_render_news_card( WP_Post $post ): void {
	$thumb   = get_the_post_thumbnail_url( $post, 'large' );
	$excerpt = $post->post_excerpt ? $post->post_excerpt : $post->post_content;
	?>
	<article class="news-card">
		<?php if ( $thumb ) : ?>
			<a href="<?php echo esc_url( get_permalink( $post ) ); ?>">
				<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $post ) ); ?>">
			</a>
		<?php endif; ?>
		<h3><a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $excerpt ), 24 ) ); ?></p>
		<a href="<?php echo esc_url( get_permalink( $post ) ); ?>">Xem Thêm <?php echo sps_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
	</article>
	<?php
}

function sps_project_intro_html( int $post_id ): string {
	$intro = get_post_meta( $post_id, '_lamda_gioi_thieu_duan', true );
	if ( ! is_string( $intro ) || '' === trim( wp_strip_all_tags( $intro ) ) ) {
		$intro = get_post_meta( $post_id, '_lamda_wysiwyg_uz5q', true );
	}
	if ( ! is_string( $intro ) || '' === trim( (string) $intro ) ) {
		$post  = get_post( $post_id );
		$intro = $post ? (string) $post->post_content : '';
	}
	return is_string( $intro ) ? $intro : '';
}

/**
 * @return array<int,int>
 */
function sps_project_gallery_ids( int $post_id ): array {
	$raw = get_post_meta( $post_id, '_lamda_gallery_duan', true );
	if ( '' === $raw || false === $raw || array() === $raw ) {
		$raw = get_post_meta( $post_id, '_lamda_gallery_a9y7', true );
	}
	$ids = array();
	if ( is_array( $raw ) ) {
		foreach ( $raw as $id ) {
			$id = absint( $id );
			if ( $id > 0 ) {
				$ids[] = $id;
			}
		}
	} elseif ( is_string( $raw ) && '' !== $raw ) {
		foreach ( preg_split( '/\s*,\s*/', $raw ) as $id ) {
			$id = absint( $id );
			if ( $id > 0 ) {
				$ids[] = $id;
			}
		}
	}
	$thumb = (int) get_post_thumbnail_id( $post_id );
	if ( ! $ids && $thumb > 0 ) {
		$ids[] = $thumb;
	}
	return array_values( array_unique( $ids ) );
}

function sps_register_portfolio(): void {
	register_post_type(
		'portfolio',
		array(
			'labels'       => array(
				'name'          => 'Dự án',
				'singular_name' => 'Dự án',
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'du-an' ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest' => true,
		)
	);
	register_taxonomy(
		'location',
		'portfolio',
		array(
			'label'        => 'Địa điểm',
			'public'       => true,
			'hierarchical' => false,
			'rewrite'      => array( 'slug' => 'dia-diem' ),
		)
	);
}
add_action( 'init', 'sps_register_portfolio' );

function sps_ensure_inner_pages(): void {
	$pages = array(
		array( 'Giới thiệu', 'gioi-thieu', SPS_ABOUT_TEMPLATE ),
		array( 'Dự án', 'du-an', SPS_PROJECTS_TEMPLATE ),
		array( 'Tin tức', 'tin-tuc', SPS_NEWS_TEMPLATE ),
		array( 'Liên hệ', 'lien-he', SPS_CONTACT_TEMPLATE ),
		array( 'Ý kiến khách hàng', 'y-kien-khach-hang', SPS_REVIEWS_TEMPLATE ),
	);
	foreach ( $pages as $page ) {
		sps_ensure_page( $page[0], $page[1], $page[2] );
	}
}
add_action( 'init', 'sps_ensure_inner_pages', 25 );

function sps_register_inner_metaboxes(): void {
	add_meta_box( 'sps-about', 'Nội dung trang giới thiệu', 'sps_render_about_metabox', 'page', 'normal', 'high' );
	add_meta_box( 'sps-contact', 'Nội dung trang liên hệ', 'sps_render_contact_metabox', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'sps_register_inner_metaboxes' );

function sps_render_about_metabox( WP_Post $post ): void {
	if ( SPS_ABOUT_TEMPLATE !== get_page_template_slug( $post->ID ) ) {
		echo '<p>Chọn mẫu <strong>Giới thiệu Siêu Phong Shop</strong> để sửa trang này.</p>';
		return;
	}
	$meta = sps_get_about_meta( (int) $post->ID );
	wp_nonce_field( 'sps_save_about', 'sps_about_nonce' );
	foreach ( sps_about_defaults() as $key => $default ) {
		$label = $key;
		if ( false !== strpos( $key, 'image' ) ) {
			$url = sps_image_url( $meta[ $key ], isset( sps_about_image_fallbacks()[ $key ] ) ? sps_about_image_fallbacks()[ $key ] : '' );
			echo '<div class="sp-field" data-sp-image-field><span class="sp-label">' . esc_html( $label ) . '</span>';
			echo '<input type="hidden" name="sps_about[' . esc_attr( $key ) . ']" value="' . esc_attr( (string) absint( $meta[ $key ] ) ) . '" data-sp-image-id>';
			echo '<div class="sp-image-preview" data-sp-image-preview>' . ( $url ? '<img src="' . esc_url( $url ) . '" alt="">' : '' ) . '</div>';
			echo '<button type="button" class="button" data-sp-image-pick>Chọn ảnh</button></div>';
			continue;
		}
		printf(
			'<label class="sp-field"><span class="sp-label">%1$s</span><textarea class="large-text" rows="2" name="sps_about[%2$s]">%3$s</textarea></label>',
			esc_html( $label ),
			esc_attr( $key ),
			esc_textarea( $meta[ $key ] )
		);
	}
}

function sps_render_contact_metabox( WP_Post $post ): void {
	if ( SPS_CONTACT_TEMPLATE !== get_page_template_slug( $post->ID ) ) {
		echo '<p>Chọn mẫu <strong>Liên hệ Siêu Phong Shop</strong> để sửa trang này.</p>';
		return;
	}
	$meta = sps_get_contact_meta( (int) $post->ID );
	wp_nonce_field( 'sps_save_contact', 'sps_contact_nonce' );
	foreach ( sps_contact_defaults() as $key => $default ) {
		if ( 'hero_image' === $key ) {
			$url = sps_contact_image( 'hero_image' );
			echo '<div class="sp-field" data-sp-image-field><span class="sp-label">Ảnh nền</span>';
			echo '<input type="hidden" name="sps_contact[hero_image]" value="' . esc_attr( (string) absint( $meta['hero_image'] ) ) . '" data-sp-image-id>';
			echo '<div class="sp-image-preview" data-sp-image-preview>' . ( $url ? '<img src="' . esc_url( $url ) . '" alt="">' : '' ) . '</div>';
			echo '<button type="button" class="button" data-sp-image-pick>Chọn ảnh</button></div>';
			continue;
		}
		if ( 'form_id' === $key ) {
			echo '<label class="sp-field"><span class="sp-label">Form liên hệ</span><select class="large-text" name="sps_contact[form_id]">';
			echo '<option value="0">Form tư vấn hiện tại</option>';
			foreach ( sps_list_lamda_forms() as $form ) {
				printf(
					'<option value="%1$s"%2$s>%3$s</option>',
					esc_attr( (string) $form->ID ),
					selected( (string) $form->ID, (string) $meta['form_id'], false ),
					esc_html( $form->post_title . ' (ID ' . $form->ID . ')' )
				);
			}
			echo '</select></label>';
			continue;
		}
		if ( 'map_url' === $key ) {
			printf(
				'<label class="sp-field"><span class="sp-label">%1$s</span><textarea class="large-text" rows="5" name="sps_contact[map_url]">%2$s</textarea></label>',
				esc_html( 'Mã nhúng cửa hàng (để trống sẽ dùng địa chỉ showroom)' ),
				esc_textarea( $meta['map_url'] )
			);
			continue;
		}
		printf(
			'<label class="sp-field"><span class="sp-label">%1$s</span><input type="text" class="large-text" name="sps_contact[%2$s]" value="%3$s"></label>',
			esc_html( $key ),
			esc_attr( $key ),
			esc_attr( $meta[ $key ] )
		);
	}
}

/**
 * @param array<string,string> $defaults Defaults.
 * @param array<string,mixed>  $raw Raw.
 * @return array<string,string>
 */
function sps_sanitize_inner_meta( array $defaults, array $raw ): array {
	$out = array();
	foreach ( $defaults as $key => $default ) {
		$value = isset( $raw[ $key ] ) ? (string) $raw[ $key ] : (string) $default;
		if ( 'map_url' === $key ) {
			$out[ $key ] = sps_sanitize_map_embed( $value );
		} elseif ( 'form_id' === $key || false !== strpos( $key, 'image' ) ) {
			$out[ $key ] = (string) absint( $value );
		} elseif ( false !== strpos( $key, 'url' ) ) {
			$out[ $key ] = sps_sanitize_link( $value );
		} elseif ( false !== strpos( $key, 'text' ) || false !== strpos( $key, 'quote' ) || false !== strpos( $key, 'title' ) ) {
			$out[ $key ] = sanitize_textarea_field( $value );
		} else {
			$out[ $key ] = sanitize_text_field( $value );
		}
	}
	return $out;
}

function sps_save_inner_meta( int $post_id ): void {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	$template = (string) get_page_template_slug( $post_id );
	if ( SPS_ABOUT_TEMPLATE === $template && isset( $_POST['sps_about_nonce'], $_POST['sps_about'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sps_about_nonce'] ) ), 'sps_save_about' ) && is_array( $_POST['sps_about'] ) ) {
		update_post_meta( $post_id, SPS_ABOUT_META_KEY, sps_sanitize_inner_meta( sps_about_defaults(), wp_unslash( $_POST['sps_about'] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	}
	if ( SPS_CONTACT_TEMPLATE === $template && isset( $_POST['sps_contact_nonce'], $_POST['sps_contact'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sps_contact_nonce'] ) ), 'sps_save_contact' ) && is_array( $_POST['sps_contact'] ) ) {
		update_post_meta( $post_id, SPS_CONTACT_META_KEY, sps_sanitize_inner_meta( sps_contact_defaults(), wp_unslash( $_POST['sps_contact'] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	}
}
add_action( 'save_post_page', 'sps_save_inner_meta' );
