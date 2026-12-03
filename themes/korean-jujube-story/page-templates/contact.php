<?php
/**
 * Template Name: Liên hệ
 * Template Post Type: page
 *
 * Standalone Contact page (not shared with homepage partials).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$company = kjs_get_option( 'company_name' );
$address = kjs_get_option( 'address' );
$email   = kjs_get_option( 'email' );
$hotline = kjs_get_option( 'hotline' );
$website = kjs_get_option( 'website' );
$tel     = kjs_hotline_tel();

ob_start();
?>
<header class="kjs-page-header p-6">
	<div class="kjs-page-header__eyebrow">
		<span class="kjs-page-header__rule"></span>
		<span><?php echo esc_html__( 'Kết nối', 'korean-jujube-story' ); ?></span>
	</div>
	<h1 class="kjs-page-header__title font-serif"><?php echo esc_html__( 'Liên hệ', 'korean-jujube-story' ); ?></h1>
	<p class="kjs-page-header__desc"><?php echo esc_html__( 'Liên hệ đội ngũ Korean Jujube Story để được tư vấn sản phẩm, đặt hàng hoặc hợp tác phân phối.', 'korean-jujube-story' ); ?></p>
</header>

<section class="kjs-page-section">
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
		<div class="lg:col-span-5 space-y-4">
			<div class="bg-white rounded-3xl border border-champagne/30 shadow-card p-6 space-y-5">
				<h2 class="font-serif text-2xl font-extrabold text-burgundy m-0"><?php echo esc_html__( 'Thông tin liên hệ', 'korean-jujube-story' ); ?></h2>
				<?php if ( $company ) : ?>
				<div class="flex items-start gap-3 text-sm text-stone-700">
					<i data-lucide="building-2" class="w-4 h-4 text-burgundy shrink-0 mt-0.5"></i>
					<span><?php echo esc_html( $company ); ?></span>
				</div>
				<?php endif; ?>
				<?php if ( $address ) : ?>
				<div class="flex items-start gap-3 text-sm text-stone-700">
					<i data-lucide="map-pin" class="w-4 h-4 text-burgundy shrink-0 mt-0.5"></i>
					<span><?php echo esc_html( $address ); ?></span>
				</div>
				<?php endif; ?>
				<?php if ( $hotline ) : ?>
				<div class="flex items-start gap-3 text-sm text-stone-700">
					<i data-lucide="phone" class="w-4 h-4 text-burgundy shrink-0 mt-0.5"></i>
					<a class="text-burgundy font-semibold no-underline hover:underline" href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo esc_html( $hotline ); ?></a>
				</div>
				<?php endif; ?>
				<?php if ( $email ) : ?>
				<div class="flex items-start gap-3 text-sm text-stone-700">
					<i data-lucide="mail" class="w-4 h-4 text-burgundy shrink-0 mt-0.5"></i>
					<a class="text-burgundy no-underline hover:underline" href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
				</div>
				<?php endif; ?>
				<?php if ( $website ) : ?>
				<div class="flex items-start gap-3 text-sm text-stone-700">
					<i data-lucide="globe" class="w-4 h-4 text-burgundy shrink-0 mt-0.5"></i>
					<a class="text-burgundy no-underline hover:underline" href="<?php echo esc_url( $website ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( preg_replace( '#^https?://#', '', $website ) ); ?></a>
				</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="lg:col-span-7">
			<div class="bg-white rounded-3xl border border-champagne/30 shadow-card p-6 sm:p-8">
				<h2 class="font-serif text-2xl font-extrabold text-burgundy m-0 mb-2"><?php echo esc_html__( 'Gửi tin nhắn', 'korean-jujube-story' ); ?></h2>
				<p class="text-sm text-stone-600 mt-0 mb-5"><?php echo esc_html__( 'Điền form bên dưới — chúng tôi sẽ phản hồi trong giờ làm việc.', 'korean-jujube-story' ); ?></p>
				<div class="kjs-lamda-form">
					<?php echo kjs_render_contact_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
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
