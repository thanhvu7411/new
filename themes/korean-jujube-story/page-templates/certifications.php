<?php
/**
 * Template Name: Chứng nhận
 * Template Post Type: page
 *
 * Standalone Certifications page (not shared with homepage partials).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$docs = array(
	array(
		'key'   => 'import',
		'icon'  => 'file-check',
		'tone'  => 'burgundy',
		'title' => __( 'Hồ sơ nhập khẩu chính ngạch', 'korean-jujube-story' ),
		'badge' => __( 'Đã xác thực', 'korean-jujube-story' ),
		'text'  => __( 'Tờ khai hải quan thông quan & Giấy chứng nhận xuất xứ (C/O Form AK) cấp bởi Phòng Thương mại & Công nghiệp Hàn Quốc (KCCI).', 'korean-jujube-story' ),
		'meta'  => 'CO-KR-2026-88412 · 28/10/2026',
	),
	array(
		'key'   => 'orchard',
		'icon'  => 'trees',
		'tone'  => 'forest',
		'title' => __( 'Hồ sơ vùng trồng Boeun & Kiểm dịch thực vật', 'korean-jujube-story' ),
		'badge' => __( 'Hợp lệ', 'korean-jujube-story' ),
		'text'  => __( 'Giấy chứng nhận kiểm dịch thực vật (Phytosanitary Certificate) do APQA Korea cấp cho vùng nguyên liệu Boeun.', 'korean-jujube-story' ),
		'meta'  => 'APQA Korea · lô KJS-KR26-09B',
	),
	array(
		'key'   => 'quality',
		'icon'  => 'flask-conical',
		'tone'  => 'champagne',
		'title' => __( 'Kiểm nghiệm chất lượng sản phẩm', 'korean-jujube-story' ),
		'badge' => __( 'Đạt chuẩn ATTP', 'korean-jujube-story' ),
		'text'  => __( 'Phiếu kết quả thử nghiệm vi sinh, kim loại nặng, aflatoxin và dư lượng thuốc BVTV tại trung tâm kiểm nghiệm được chỉ định.', 'korean-jujube-story' ),
		'meta'  => 'QUATEST 3 / Eurofins · QT26-11092',
	),
	array(
		'key'   => 'traceability',
		'icon'  => 'scan-line',
		'tone'  => 'burgundy',
		'title' => __( 'Hồ sơ tự công bố & Truy xuất lô hàng', 'korean-jujube-story' ),
		'badge' => __( 'Minh bạch', 'korean-jujube-story' ),
		'text'  => __( 'Bản tự công bố sản phẩm của 2N VINA, quy cách nhãn phụ tiếng Việt và nhật ký truy xuất từ nông trại đến kho phân phối.', 'korean-jujube-story' ),
		'meta'  => '01/2NVINA/2026 · HSD 24 tháng',
	),
);

ob_start();
?>
<header class="kjs-page-header p-6">
	<div class="kjs-page-header__eyebrow">
		<span class="kjs-page-header__rule"></span>
		<span><?php echo esc_html__( 'Minh bạch nguồn gốc', 'korean-jujube-story' ); ?></span>
	</div>
	<h1 class="kjs-page-header__title font-serif"><?php echo esc_html__( 'Chứng nhận & hồ sơ', 'korean-jujube-story' ); ?></h1>
	<p class="kjs-page-header__desc"><?php echo esc_html__( 'Kiểm tra tư liệu vùng trồng và xem bản sao hồ sơ nhập khẩu, kiểm nghiệm chất lượng của lô hàng hiện hành.', 'korean-jujube-story' ); ?></p>
</header>

<section class="kjs-page-section">
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">
		<div class="lg:col-span-5 flex flex-col">
			<div class="bg-white rounded-3xl p-4 sm:p-5 shadow-card border border-champagne/30 flex-1 flex flex-col justify-between">
				<div class="relative rounded-2xl overflow-hidden aspect-video lg:aspect-[4/3] bg-stone-900 group cursor-pointer" onclick="typeof openVideoModal==='function'&&openVideoModal()">
					<img src="https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=900&q=80" alt="<?php echo esc_attr__( 'Vùng trồng táo đỏ tại Hàn Quốc', 'korean-jujube-story' ); ?>" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500" loading="lazy">
					<div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-black/30"></div>
					<div class="absolute inset-0 flex items-center justify-center">
						<div class="w-16 h-12 rounded-2xl bg-red-600 group-hover:bg-burgundy text-white flex items-center justify-center shadow-xl">
							<i data-lucide="play" class="w-7 h-7 fill-current ml-0.5"></i>
						</div>
					</div>
					<div class="absolute bottom-3.5 left-3.5 bg-black/75 text-white text-xs px-3 py-1.5 rounded-lg flex items-center gap-2">
						<i data-lucide="video" class="w-3.5 h-3.5 text-champagne-light"></i>
						<span><?php echo esc_html__( 'Xem tư liệu vùng trồng thực tế', 'korean-jujube-story' ); ?></span>
					</div>
				</div>
				<div class="mt-5 p-4 rounded-2xl bg-cream border border-champagne/30 space-y-2.5">
					<div class="flex items-center justify-between">
						<span class="text-xs font-bold uppercase tracking-wider text-forest flex items-center gap-1.5">
							<i data-lucide="qr-code" class="w-4 h-4"></i> <?php echo esc_html__( 'Lô hàng hiện tại', 'korean-jujube-story' ); ?>
						</span>
						<span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-forest text-white"><?php echo esc_html__( 'Đang lưu hành', 'korean-jujube-story' ); ?></span>
					</div>
					<div class="grid grid-cols-2 gap-2 text-xs text-stone-700 pt-1">
						<div><span class="text-stone-500"><?php echo esc_html__( 'Mã lô:', 'korean-jujube-story' ); ?></span> <strong class="text-burgundy">KJS-KR26-09B</strong></div>
						<div><span class="text-stone-500"><?php echo esc_html__( 'Vùng nguyên liệu:', 'korean-jujube-story' ); ?></span> <strong>Boeun</strong></div>
						<div><span class="text-stone-500"><?php echo esc_html__( 'Thu hoạch:', 'korean-jujube-story' ); ?></span> <strong>10/2026</strong></div>
						<div><span class="text-stone-500"><?php echo esc_html__( 'Nhập khẩu:', 'korean-jujube-story' ); ?></span> <strong>04/11/2026</strong></div>
					</div>
				</div>
			</div>
		</div>

		<div class="lg:col-span-7 flex flex-col justify-between space-y-4">
			<?php foreach ( $docs as $doc ) :
				$icon_wrap = 'burgundy' === $doc['tone']
					? 'bg-burgundy-soft text-burgundy'
					: ( 'forest' === $doc['tone'] ? 'bg-forest-light text-forest' : 'bg-amber-50 text-champagne-dark' );
				?>
			<div class="bg-white rounded-2xl p-5 shadow-card border border-champagne/25 hover:border-burgundy/40 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
				<div class="flex items-start gap-4">
					<div class="w-12 h-12 rounded-xl <?php echo esc_attr( $icon_wrap ); ?> flex items-center justify-center shrink-0">
						<i data-lucide="<?php echo esc_attr( $doc['icon'] ); ?>" class="w-6 h-6"></i>
					</div>
					<div>
						<div class="flex flex-wrap items-center gap-2">
							<h3 class="font-bold text-base text-stone-900 m-0"><?php echo esc_html( $doc['title'] ); ?></h3>
							<span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-forest-light text-forest"><?php echo esc_html( $doc['badge'] ); ?></span>
						</div>
						<p class="text-xs text-stone-600 mt-1 mb-0"><?php echo esc_html( $doc['text'] ); ?></p>
						<p class="text-[11px] text-stone-500 mt-1.5 mb-0 font-medium"><?php echo esc_html( $doc['meta'] ); ?></p>
					</div>
				</div>
				<button type="button" onclick="typeof openDocModal==='function'&&openDocModal('<?php echo esc_js( $doc['key'] ); ?>')" class="shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-cream hover:bg-burgundy text-burgundy hover:text-white border border-burgundy/25 text-xs font-semibold transition-colors">
					<i data-lucide="eye" class="w-4 h-4"></i>
					<span><?php echo esc_html__( 'Xem bản gốc', 'korean-jujube-story' ); ?></span>
				</button>
			</div>
			<?php endforeach; ?>
		</div>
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
