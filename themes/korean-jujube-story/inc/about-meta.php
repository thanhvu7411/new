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
	$out = array(
		'letter_eyebrow'   => 'Thư ngỏ',
		'letter_title'     => 'Kính gửi Quý khách hàng và Đối tác',
		'letter_body'      => '<p>Korean Jujube Story được hình thành từ mong muốn mang táo đỏ Hàn Quốc chính gốc về Việt Nam theo đúng tinh thần minh bạch: kết nối trực tiếp với nhà vườn tại Boeun, nhập khẩu chính ngạch và công khai hồ sơ chất lượng trên từng lô hàng.</p><p>Chúng tôi tin rằng nông sản ngon phải đi cùng trách nhiệm — từ vườn táo tự nhiên đến nhà máy sản xuất, đóng gói và phân phối. Mỗi sản phẩm đến tay Quý khách đều mang theo câu chuyện nguồn gốc rõ ràng và cam kết đồng hành lâu dài.</p><p>Đội ngũ 2N VINA không chỉ phân phối sản phẩm, mà còn xây dựng cầu nối tin cậy giữa nông hộ Hàn Quốc và người tiêu dùng Việt Nam — để mỗi hộp táo đỏ là một lời khẳng định về chất lượng, nguồn gốc và sự tận tâm.</p>',
		'letter_signoff'   => 'Trân trọng cảm ơn,',
		'letter_signature' => 'Ban lãnh đạo Korean Jujube Story',
		'letter_company'   => '',

		'mission_badge' => 'Sứ mệnh',
		'mission_title' => 'Mang táo đỏ chính gốc đến gần hơn với mọi nhà',
		'mission_text'  => 'Chúng tôi chọn con đường dài hơi: hợp tác nông trại, kiểm soát chuỗi cung ứng và công bố hồ sơ rõ ràng — để Quý khách an tâm thưởng thức và đối tác yên tâm kinh doanh.',
		'mission_ids'   => array(),

		'values_badge' => 'Giá trị cốt lõi',
		'values_title' => 'Ba trụ cột tạo nên Korean Jujube Story',
		'values_desc'  => 'Mỗi quyết định từ chọn giống, thu hoạch đến đóng gói đều bám theo các giá trị này.',

		'milestones_badge' => 'Dấu mốc',
		'milestones_title' => 'Hành trình xây dựng thương hiệu',
		'milestones_desc'  => 'Từ những chuyến kết nối nông trại đầu tiên đến hệ thống phân phối tại Việt Nam.',

		'orchard_title' => 'Vườn táo tự nhiên',
		'orchard_desc'  => 'Boeun — thủ phủ táo đỏ với biên độ nhiệt ngày đêm lý tưởng, thổ nhưỡng giàu khoáng và mùa thu hoạch tháng 10 hằng năm.',
		'orchard_ids'   => array(),

		'factory_title' => 'Nhà máy sản xuất',
		'factory_desc'  => 'Quy trình sấy, phân loại và đóng gói được kiểm soát nhiệt độ — giữ độ dẻo ngọt tự nhiên, không tẩm đường hay phụ gia.',
		'factory_ids'   => array(),

		'promise_badge' => 'Cam kết',
		'promise_title' => 'Những điều chúng tôi giữ lời với Quý khách',
		'promise_desc'  => 'Minh bạch không chỉ là khẩu hiệu — mà là hồ sơ, mã lô và trách nhiệm trên từng bao bì.',

		'cta_title'   => 'Sẵn sàng trải nghiệm táo đỏ Boeun?',
		'cta_text'    => 'Khám phá sản phẩm chính ngạch hoặc liên hệ đội ngũ 2N VINA để hợp tác phân phối, OEM và quà doanh nghiệp.',
		'cta_btn_1'   => 'Xem cửa hàng',
		'cta_btn_1_url'=> '',
		'cta_btn_2'   => 'Liên hệ với chúng tôi',
		'cta_btn_2_url'=> '',
	);

	$value_defaults = array(
		1 => array(
			'icon'  => 'seedling',
			'title' => 'Nguồn gốc rõ ràng',
			'text'  => 'Liên kết trực tiếp nông trại Boeun, kèm C/O, kiểm dịch và hồ sơ nhập khẩu chính ngạch cho từng lô.',
		),
		2 => array(
			'icon'  => 'certificate',
			'title' => 'Chất lượng khép kín',
			'text'  => 'Thu hoạch đúng vụ, sấy chuẩn nhiệt độ, kiểm nghiệm ATTP và đóng gói nhãn phụ tiếng Việt đầy đủ.',
		),
		3 => array(
			'icon'  => 'handshake',
			'title' => 'Đồng hành lâu dài',
			'text'  => 'Hỗ trợ đại lý, doanh nghiệp quà tặng và người tiêu dùng bằng dịch vụ tận tâm, ổn định nguồn hàng quanh năm.',
		),
	);
	for ( $i = 1; $i <= 3; $i++ ) {
		$out[ "value_{$i}_icon" ]  = $value_defaults[ $i ]['icon'];
		$out[ "value_{$i}_title" ] = $value_defaults[ $i ]['title'];
		$out[ "value_{$i}_text" ]  = $value_defaults[ $i ]['text'];
	}

	$mile_defaults = array(
		1 => array(
			'icon'  => 'tree',
			'year'  => 'Khởi nguồn',
			'title' => 'Kết nối nhà vườn Boeun',
			'text'  => 'Lựa chọn vùng trồng nổi tiếng với táo đỏ chín đỏ tự nhiên, hợp tác nông hộ bản địa.',
		),
		2 => array(
			'icon'  => 'file-shield',
			'year'  => 'Chuẩn hóa',
			'title' => 'Xây dựng chuỗi nhập khẩu',
			'text'  => 'Hoàn thiện bộ hồ sơ xuất xứ, kiểm dịch và kiểm nghiệm cho từng lô hàng về Việt Nam.',
		),
		3 => array(
			'icon'  => 'tags',
			'year'  => 'Ra mắt',
			'title' => 'Korean Jujube Story',
			'text'  => 'Ra mắt thương hiệu với bao bì nhận diện, nhãn phụ tiếng Việt và truy xuất mã lô.',
		),
		4 => array(
			'icon'  => 'truck',
			'year'  => 'Mở rộng',
			'title' => 'Phân phối & hợp tác B2B',
			'text'  => 'Đồng hành cùng đại lý, chuỗi bán lẻ và doanh nghiệp trên toàn quốc.',
		),
	);
	for ( $i = 1; $i <= 4; $i++ ) {
		$out[ "mile_{$i}_icon" ]  = $mile_defaults[ $i ]['icon'];
		$out[ "mile_{$i}_year" ]  = $mile_defaults[ $i ]['year'];
		$out[ "mile_{$i}_title" ] = $mile_defaults[ $i ]['title'];
		$out[ "mile_{$i}_text" ]  = $mile_defaults[ $i ]['text'];
	}

	$promise_defaults = array(
		1 => array(
			'title' => '100% nhập khẩu chính ngạch',
			'text'  => 'Đầy đủ tờ khai hải quan, C/O và chứng từ kiểm dịch theo từng lô.',
		),
		2 => array(
			'title' => 'Công khai hồ sơ chất lượng',
			'text'  => 'Phiếu kiểm nghiệm và thông tin truy xuất được cập nhật theo lô hàng hiện hành.',
		),
		3 => array(
			'title' => 'Không tẩm phụ gia',
			'text'  => 'Giữ hương vị táo đỏ tự nhiên — không tẩm đường, không chất bảo quản không cần thiết.',
		),
		4 => array(
			'title' => 'Hỗ trợ đổi trả rõ ràng',
			'text'  => 'Cam kết đồng hành khi phát hiện lỗi bao bì hoặc chất lượng từ nhà sản xuất.',
		),
	);
	for ( $i = 1; $i <= 4; $i++ ) {
		$out[ "promise_{$i}_title" ] = $promise_defaults[ $i ]['title'];
		$out[ "promise_{$i}_text" ]  = $promise_defaults[ $i ]['text'];
	}

	return $out;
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

	$out['mission_ids'] = kjs_about_normalize_ids( $out['mission_ids'] ?? array() );
	$out['orchard_ids'] = kjs_about_normalize_ids( $out['orchard_ids'] ?? array() );
	$out['factory_ids'] = kjs_about_normalize_ids( $out['factory_ids'] ?? array() );

	for ( $i = 1; $i <= 3; $i++ ) {
		$out[ "value_{$i}_icon" ] = kjs_normalize_fa_icon(
			(string) ( $out[ "value_{$i}_icon" ] ?? '' ),
			(string) $defaults[ "value_{$i}_icon" ]
		);
	}
	for ( $i = 1; $i <= 4; $i++ ) {
		$out[ "mile_{$i}_icon" ] = kjs_normalize_fa_icon(
			(string) ( $out[ "mile_{$i}_icon" ] ?? '' ),
			(string) $defaults[ "mile_{$i}_icon" ]
		);
	}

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
 * @param int[]               $ids            Attachment IDs.
 * @param string|string[]     $fallback_urls  Optional fallback image URL(s) when empty.
 * @return array<int,array{id:int,thumb:string,full:string,alt:string}>
 */
function kjs_about_gallery_items( array $ids, $fallback_urls = '' ): array {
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
	if ( ! $items && $fallback_urls ) {
		$urls = is_array( $fallback_urls ) ? $fallback_urls : array( $fallback_urls );
		foreach ( $urls as $url ) {
			$url = trim( (string) $url );
			if ( '' === $url ) {
				continue;
			}
			$items[] = array(
				'id'    => 0,
				'thumb' => $url,
				'full'  => $url,
				'alt'   => '',
			);
		}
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
		<p class="kjs-home-meta__intro description"><?php echo esc_html__( 'Thư ngỏ, sứ mệnh, giá trị, dấu mốc, gallery và cam kết. Bấm Cập nhật để lưu.', 'korean-jujube-story' ); ?></p>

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
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">02</span><h3><?php echo esc_html__( 'Sứ mệnh', 'korean-jujube-story' ); ?></h3></header>
			<?php
			kjs_about_field_text( 'mission_badge', (string) $m['mission_badge'], __( 'Badge', 'korean-jujube-story' ) );
			kjs_about_field_text( 'mission_title', (string) $m['mission_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
			kjs_about_field_textarea( 'mission_text', (string) $m['mission_text'], __( 'Nội dung', 'korean-jujube-story' ), 3 );
			kjs_about_field_gallery( 'mission_ids', $m['mission_ids'], __( 'Ảnh sứ mệnh (khuyến nghị 2–4 ảnh)', 'korean-jujube-story' ) );
			?>
		</section>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">03</span><h3><?php echo esc_html__( 'Giá trị cốt lõi (3 mục)', 'korean-jujube-story' ); ?></h3></header>
			<?php
			kjs_about_field_text( 'values_badge', (string) $m['values_badge'], __( 'Badge', 'korean-jujube-story' ) );
			kjs_about_field_text( 'values_title', (string) $m['values_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
			kjs_about_field_textarea( 'values_desc', (string) $m['values_desc'], __( 'Mô tả ngắn', 'korean-jujube-story' ), 2 );
			?>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--3">
				<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
				<div class="kjs-home-col">
					<p class="kjs-home-col__label"><?php echo esc_html( sprintf( __( 'Giá trị %d', 'korean-jujube-story' ), $i ) ); ?></p>
					<?php
					kjs_admin_fa_icon_picker( "kjs_about[value_{$i}_icon]", (string) $m[ "value_{$i}_icon" ], __( 'Icon Font Awesome', 'korean-jujube-story' ) );
					kjs_about_field_text( "value_{$i}_title", (string) $m[ "value_{$i}_title" ], __( 'Tiêu đề', 'korean-jujube-story' ) );
					kjs_about_field_textarea( "value_{$i}_text", (string) $m[ "value_{$i}_text" ], __( 'Mô tả', 'korean-jujube-story' ), 3 );
					?>
				</div>
				<?php endfor; ?>
			</div>
		</section>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">04</span><h3><?php echo esc_html__( 'Dấu mốc hành trình (4 mục)', 'korean-jujube-story' ); ?></h3></header>
			<?php
			kjs_about_field_text( 'milestones_badge', (string) $m['milestones_badge'], __( 'Badge', 'korean-jujube-story' ) );
			kjs_about_field_text( 'milestones_title', (string) $m['milestones_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
			kjs_about_field_textarea( 'milestones_desc', (string) $m['milestones_desc'], __( 'Mô tả ngắn', 'korean-jujube-story' ), 2 );
			?>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--2">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<div class="kjs-home-col">
					<p class="kjs-home-col__label"><?php echo esc_html( sprintf( __( 'Mốc %d', 'korean-jujube-story' ), $i ) ); ?></p>
					<?php
					kjs_admin_fa_icon_picker( "kjs_about[mile_{$i}_icon]", (string) $m[ "mile_{$i}_icon" ], __( 'Icon Font Awesome', 'korean-jujube-story' ) );
					kjs_about_field_text( "mile_{$i}_year", (string) $m[ "mile_{$i}_year" ], __( 'Nhãn / năm', 'korean-jujube-story' ) );
					kjs_about_field_text( "mile_{$i}_title", (string) $m[ "mile_{$i}_title" ], __( 'Tiêu đề', 'korean-jujube-story' ) );
					kjs_about_field_textarea( "mile_{$i}_text", (string) $m[ "mile_{$i}_text" ], __( 'Mô tả', 'korean-jujube-story' ), 2 );
					?>
				</div>
				<?php endfor; ?>
			</div>
		</section>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">05</span><h3><?php echo esc_html__( 'Gallery — Vườn táo tự nhiên', 'korean-jujube-story' ); ?></h3></header>
			<?php
			kjs_about_field_text( 'orchard_title', (string) $m['orchard_title'], __( 'Tiêu đề section', 'korean-jujube-story' ) );
			kjs_about_field_textarea( 'orchard_desc', (string) $m['orchard_desc'], __( 'Mô tả ngắn', 'korean-jujube-story' ), 2 );
			kjs_about_field_gallery( 'orchard_ids', $m['orchard_ids'], __( 'Ảnh gallery', 'korean-jujube-story' ) );
			?>
		</section>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">06</span><h3><?php echo esc_html__( 'Gallery — Nhà máy sản xuất', 'korean-jujube-story' ); ?></h3></header>
			<?php
			kjs_about_field_text( 'factory_title', (string) $m['factory_title'], __( 'Tiêu đề section', 'korean-jujube-story' ) );
			kjs_about_field_textarea( 'factory_desc', (string) $m['factory_desc'], __( 'Mô tả ngắn', 'korean-jujube-story' ), 2 );
			kjs_about_field_gallery( 'factory_ids', $m['factory_ids'], __( 'Ảnh gallery', 'korean-jujube-story' ) );
			?>
		</section>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">07</span><h3><?php echo esc_html__( 'Cam kết (4 mục)', 'korean-jujube-story' ); ?></h3></header>
			<?php
			kjs_about_field_text( 'promise_badge', (string) $m['promise_badge'], __( 'Badge', 'korean-jujube-story' ) );
			kjs_about_field_text( 'promise_title', (string) $m['promise_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
			kjs_about_field_textarea( 'promise_desc', (string) $m['promise_desc'], __( 'Mô tả ngắn', 'korean-jujube-story' ), 2 );
			?>
			<div class="kjs-home-sec__grid kjs-home-sec__grid--2">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<div class="kjs-home-col">
					<p class="kjs-home-col__label"><?php echo esc_html( sprintf( __( 'Cam kết %d', 'korean-jujube-story' ), $i ) ); ?></p>
					<?php
					kjs_about_field_text( "promise_{$i}_title", (string) $m[ "promise_{$i}_title" ], __( 'Tiêu đề', 'korean-jujube-story' ) );
					kjs_about_field_textarea( "promise_{$i}_text", (string) $m[ "promise_{$i}_text" ], __( 'Mô tả', 'korean-jujube-story' ), 2 );
					?>
				</div>
				<?php endfor; ?>
			</div>
		</section>

		<section class="kjs-home-sec">
			<header class="kjs-home-sec__head"><span class="kjs-home-sec__num">08</span><h3><?php echo esc_html__( 'CTA cuối trang', 'korean-jujube-story' ); ?></h3></header>
			<?php
			kjs_about_field_text( 'cta_title', (string) $m['cta_title'], __( 'Tiêu đề', 'korean-jujube-story' ) );
			kjs_about_field_textarea( 'cta_text', (string) $m['cta_text'], __( 'Mô tả', 'korean-jujube-story' ), 2 );
			kjs_about_field_text( 'cta_btn_1', (string) $m['cta_btn_1'], __( 'Nút 1 — nhãn', 'korean-jujube-story' ) );
			kjs_about_field_text( 'cta_btn_1_url', (string) $m['cta_btn_1_url'], __( 'Nút 1 — URL (trống = Cửa hàng)', 'korean-jujube-story' ) );
			kjs_about_field_text( 'cta_btn_2', (string) $m['cta_btn_2'], __( 'Nút 2 — nhãn', 'korean-jujube-story' ) );
			kjs_about_field_text( 'cta_btn_2_url', (string) $m['cta_btn_2_url'], __( 'Nút 2 — URL (trống = Liên hệ)', 'korean-jujube-story' ) );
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
 * @param string $key   Field key.
 * @param string $value Value.
 * @param string $label Label.
 * @param int    $rows  Rows.
 */
function kjs_about_field_textarea( string $key, string $value, string $label, int $rows = 3 ): void {
	?>
	<p class="kjs-home-field">
		<label for="kjs_about_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<textarea class="widefat" rows="<?php echo (int) $rows; ?>" id="kjs_about_<?php echo esc_attr( $key ); ?>" name="kjs_about[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $value ); ?></textarea>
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
		if ( in_array( $key, array( 'mission_ids', 'orchard_ids', 'factory_ids' ), true ) ) {
			$out[ $key ] = kjs_about_normalize_ids( $raw[ $key ] ?? array() );
			continue;
		}
		$val = isset( $raw[ $key ] ) ? (string) $raw[ $key ] : '';
		if ( 'letter_body' === $key ) {
			$out[ $key ] = wp_kses_post( $val );
		} elseif ( false !== strpos( $key, '_icon' ) ) {
			$out[ $key ] = kjs_normalize_fa_icon( $val, (string) $default );
		} elseif ( false !== strpos( $key, '_url' ) ) {
			$out[ $key ] = esc_url_raw( $val );
		} elseif ( false !== strpos( $key, 'text' ) || false !== strpos( $key, 'desc' ) || false !== strpos( $key, 'body' ) ) {
			$out[ $key ] = sanitize_textarea_field( $val );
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
