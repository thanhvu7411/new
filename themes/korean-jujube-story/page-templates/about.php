<?php
/**
 * Template Name: Về chúng tôi
 * Template Post Type: page
 *
 * Standalone About page (not shared with homepage partials).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$company = kjs_get_option( 'company_name' );
$intro   = kjs_get_option( 'intro' );

ob_start();
?>
<header class="kjs-page-header p-6">
	<div class="kjs-page-header__eyebrow">
		<span class="kjs-page-header__rule"></span>
		<span><?php echo esc_html__( 'Thương hiệu', 'korean-jujube-story' ); ?></span>
	</div>
	<h1 class="kjs-page-header__title font-serif"><?php echo esc_html__( 'Về chúng tôi', 'korean-jujube-story' ); ?></h1>
	<p class="kjs-page-header__desc"><?php echo esc_html__( 'Korean Jujube Story kết nối trực tiếp vùng trồng Hàn Quốc với thị trường Việt Nam qua nhập khẩu chính ngạch và minh bạch chất lượng.', 'korean-jujube-story' ); ?></p>
</header>

<section class="kjs-page-section space-y-10">
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
		<div class="lg:col-span-6 space-y-5">
			<span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-forest-light border border-forest/20 text-forest text-xs font-semibold tracking-wider uppercase">
				<span class="w-2 h-2 rounded-full bg-forest"></span>
				<span><?php echo esc_html__( 'Boeun, Chungbuk · Hàn Quốc', 'korean-jujube-story' ); ?></span>
			</span>
			<h2 class="font-serif text-3xl sm:text-4xl font-extrabold text-burgundy leading-tight m-0">
				<?php echo esc_html__( 'Từ vườn táo Hàn Quốc đến thương hiệu tại Việt Nam', 'korean-jujube-story' ); ?>
			</h2>
			<p class="text-stone-600 leading-relaxed m-0">
				<?php echo esc_html( $intro ?: __( 'Từ vùng trồng Hàn Quốc đến sản phẩm hoàn chỉnh tại Việt Nam. Cam kết nhập khẩu chính ngạch và minh bạch chất lượng trên từng lô hàng.', 'korean-jujube-story' ) ); ?>
			</p>
			<?php if ( $company ) : ?>
			<p class="text-sm text-stone-500 m-0">
				<?php
				printf(
					/* translators: %s company name */
					esc_html__( 'Đơn vị vận hành: %s', 'korean-jujube-story' ),
					esc_html( $company )
				);
				?>
			</p>
			<?php endif; ?>
		</div>
		<div class="lg:col-span-6">
			<div class="relative rounded-3xl overflow-hidden shadow-card border border-champagne/30 aspect-[4/3] bg-cream">
				<img
					src="https://images.unsplash.com/photo-1596591606975-97ee5cef3a1e?auto=format&fit=crop&w=1200&q=85"
					alt="<?php echo esc_attr__( 'Vườn táo đỏ Hàn Quốc tại Boeun', 'korean-jujube-story' ); ?>"
					class="w-full h-full object-cover"
					loading="lazy"
					decoding="async"
				>
				<div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
				<div class="absolute bottom-4 left-4 right-4 bg-cream-light/95 backdrop-blur-md p-4 rounded-2xl border border-champagne/40">
					<div class="text-xs font-bold uppercase tracking-wider text-champagne-dark"><?php echo esc_html__( 'Cam kết cốt lõi', 'korean-jujube-story' ); ?></div>
					<p class="text-sm font-semibold text-stone-800 m-0 mt-1"><?php echo esc_html__( 'Kết nối nhà vườn · Nhập khẩu chính ngạch · Minh bạch chất lượng', 'korean-jujube-story' ); ?></p>
				</div>
			</div>
		</div>
	</div>

	<div class="bg-white rounded-2xl shadow-soft border border-champagne/30 p-6 sm:p-8">
		<div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 divide-y md:divide-y-0 md:divide-x divide-champagne/25">
			<div class="flex items-start gap-4 pt-2 md:pt-0">
				<div class="w-12 h-12 rounded-2xl bg-forest-light text-forest flex items-center justify-center shrink-0 border border-forest/15">
					<i data-lucide="sprout" class="w-6 h-6"></i>
				</div>
				<div>
					<h3 class="font-serif font-bold text-lg text-burgundy m-0"><?php echo esc_html__( 'Kết nối nhà vườn', 'korean-jujube-story' ); ?></h3>
					<p class="text-sm text-stone-600 mt-1 mb-0 leading-relaxed"><?php echo esc_html__( 'Hợp tác trực tiếp với nông trại táo đỏ tại Hàn Quốc, không qua thương lái trung gian.', 'korean-jujube-story' ); ?></p>
				</div>
			</div>
			<div class="flex items-start gap-4 pt-6 md:pt-0 md:pl-8">
				<div class="w-12 h-12 rounded-2xl bg-burgundy-soft text-burgundy flex items-center justify-center shrink-0 border border-burgundy/15">
					<i data-lucide="file-check-2" class="w-6 h-6"></i>
				</div>
				<div>
					<h3 class="font-serif font-bold text-lg text-burgundy m-0"><?php echo esc_html__( 'Nhập khẩu chính ngạch', 'korean-jujube-story' ); ?></h3>
					<p class="text-sm text-stone-600 mt-1 mb-0 leading-relaxed"><?php echo esc_html__( 'Đầy đủ chứng từ xuất xứ C/O, kiểm dịch thực vật và thông quan hải quan minh bạch.', 'korean-jujube-story' ); ?></p>
				</div>
			</div>
			<div class="flex items-start gap-4 pt-6 md:pt-0 md:pl-8">
				<div class="w-12 h-12 rounded-2xl bg-amber-50 text-champagne-dark flex items-center justify-center shrink-0 border border-champagne/30">
					<i data-lucide="shield-check" class="w-6 h-6"></i>
				</div>
				<div>
					<h3 class="font-serif font-bold text-lg text-burgundy m-0"><?php echo esc_html__( 'Minh bạch chất lượng', 'korean-jujube-story' ); ?></h3>
					<p class="text-sm text-stone-600 mt-1 mb-0 leading-relaxed"><?php echo esc_html__( 'Công khai phiếu kiểm nghiệm an toàn thực phẩm và thông tin truy xuất từng lô hàng.', 'korean-jujube-story' ); ?></p>
				</div>
			</div>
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
