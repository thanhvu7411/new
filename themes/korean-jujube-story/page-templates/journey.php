<?php
/**
 * Template Name: Hành trình
 * Template Post Type: page
 *
 * Standalone Journey page (not shared with homepage partials).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$steps = array(
	array(
		'num'   => '01',
		'img'   => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=700&q=80',
		'place' => 'Boeun, Chungbuk · Hàn Quốc',
		'title' => __( 'Vùng trồng tại Hàn Quốc', 'korean-jujube-story' ),
		'text'  => __( 'Liên kết trực tiếp với các nhà vườn tại thủ phủ táo đỏ Boeun — biên độ nhiệt ngày đêm lý tưởng, thu hoạch đúng mùa vụ tháng 10 hằng năm.', 'korean-jujube-story' ),
		'foot'  => __( 'Hợp tác nông trại bản địa', 'korean-jujube-story' ),
		'icon'  => 'map-pin',
	),
	array(
		'num'   => '02',
		'img'   => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=700&q=80',
		'place' => __( 'Sấy khô chuẩn nhiệt độ', 'korean-jujube-story' ),
		'title' => __( 'Thu hoạch và sơ chế', 'korean-jujube-story' ),
		'text'  => __( 'Táo chín đỏ tự nhiên được tuyển chọn, làm sạch và sấy khô ở nhiệt độ chuẩn — giữ độ dẻo ngọt nguyên bản, không tẩm đường hay phụ gia.', 'korean-jujube-story' ),
		'foot'  => __( 'Kiểm soát độ ẩm & phân loại', 'korean-jujube-story' ),
		'icon'  => 'thermometer-sun',
	),
	array(
		'num'   => '03',
		'img'   => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=700&q=80',
		'place' => __( 'Hải quan & Kiểm nghiệm', 'korean-jujube-story' ),
		'title' => __( 'Kiểm định và nhập khẩu', 'korean-jujube-story' ),
		'text'  => __( 'Mỗi lô hàng nhập về Việt Nam đi kèm C/O, kiểm dịch thực vật, tờ khai hải quan chính ngạch và phiếu kiểm nghiệm ATTP.', 'korean-jujube-story' ),
		'foot'  => __( 'Đủ hồ sơ pháp lý', 'korean-jujube-story' ),
		'icon'  => 'file-badge',
	),
	array(
		'num'   => '04',
		'img'   => 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=700&q=80',
		'place' => '2N VINA · TP. Hồ Chí Minh',
		'title' => __( 'Hoàn thiện tại Việt Nam', 'korean-jujube-story' ),
		'text'  => __( 'Đóng gói bao bì Korean Jujube Story, in nhãn phụ tiếng Việt, mã lô sản xuất, bảo quản kho mát trước khi giao khách hàng & đại lý.', 'korean-jujube-story' ),
		'foot'  => __( 'Nhãn phụ & truy xuất lô hàng', 'korean-jujube-story' ),
		'icon'  => 'package-check',
	),
);

ob_start();
?>
<header class="kjs-page-header p-6">
	<div class="kjs-page-header__eyebrow">
		<span class="kjs-page-header__rule"></span>
		<span><?php echo esc_html__( 'Chuỗi cung ứng', 'korean-jujube-story' ); ?></span>
	</div>
	<h1 class="kjs-page-header__title font-serif"><?php echo esc_html__( 'Hành trình sản phẩm', 'korean-jujube-story' ); ?></h1>
	<p class="kjs-page-header__desc"><?php echo esc_html__( 'Mỗi hộp táo đỏ Korean Jujube Story trải qua 4 bước kiểm soát nghiêm ngặt với đầy đủ bằng chứng nguồn gốc.', 'korean-jujube-story' ); ?></p>
</header>

<section class="kjs-page-section">
	<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7">
		<?php foreach ( $steps as $step ) : ?>
		<div class="group bg-white rounded-3xl overflow-hidden shadow-card hover:shadow-xl border border-champagne/25 transition-all duration-300 flex flex-col">
			<div class="relative h-52 overflow-hidden">
				<img src="<?php echo esc_url( $step['img'] ); ?>" alt="<?php echo esc_attr( $step['title'] ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy" decoding="async">
				<div class="absolute top-3.5 left-3.5 bg-burgundy text-white font-serif font-bold text-sm px-3.5 py-1 rounded-full shadow-md"><?php echo esc_html( $step['num'] ); ?></div>
				<span class="absolute bottom-3 left-3 bg-black/60 backdrop-blur-sm text-white text-[11px] font-medium px-2.5 py-1 rounded-lg"><?php echo esc_html( $step['place'] ); ?></span>
			</div>
			<div class="p-6 flex-1 flex flex-col justify-between space-y-4">
				<div>
					<h3 class="font-serif font-bold text-xl text-burgundy mb-2"><?php echo esc_html( $step['title'] ); ?></h3>
					<p class="text-sm text-stone-600 leading-relaxed m-0"><?php echo esc_html( $step['text'] ); ?></p>
				</div>
				<div class="pt-3 border-t border-cream-dark flex items-center gap-2 text-xs font-semibold text-forest">
					<i data-lucide="<?php echo esc_attr( $step['icon'] ); ?>" class="w-4 h-4"></i>
					<span><?php echo esc_html( $step['foot'] ); ?></span>
				</div>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
</section>
<?php
$html = ob_get_clean();
kjs_render_page_shell(
	static function () use ( $html ): void {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
);
get_footer();
