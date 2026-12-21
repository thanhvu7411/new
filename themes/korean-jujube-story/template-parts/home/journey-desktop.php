<?php
/**
 * Homepage journey steps — desktop (cert-style rows: image, burgundy title, forest foot).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$journey_fb = isset( $journey_fb ) && is_array( $journey_fb ) ? $journey_fb : array();
$certs_url  = function_exists( 'kjs_cert_traceability_page_url' ) ? kjs_cert_traceability_page_url() : home_url( '/chung-nhan-va-truy-xuat/' );
?>
<section id="journey" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
	<div class="kjs-journey-head text-center max-w-6xl mx-auto mb-10 sm:mb-14 space-y-3">
		<span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-forest bg-forest-light px-4 py-1.5 rounded-full">
			<?php echo esc_html( (string) kjs_home( 'journey_badge' ) ); ?>
		</span>
		<h2 class="font-serif text-3xl sm:text-4xl font-extrabold text-burgundy m-0">
			<?php echo esc_html( (string) kjs_home( 'journey_title' ) ); ?>
		</h2>
		<?php if ( kjs_home( 'journey_desc' ) ) : ?>
		<p class="text-stone-600 text-base leading-relaxed m-0">
			<?php echo esc_html( (string) kjs_home( 'journey_desc' ) ); ?>
		</p>
		<?php endif; ?>
	</div>

	<div class="max-w-4xl mx-auto space-y-4">
		<?php for ( $i = 1; $i <= 4; $i++ ) :
			$fallback = $journey_fb[ $i ] ?? '';
			$jimg     = kjs_home_img_url( kjs_home( "journey_{$i}_image_id" ), 'medium_large', (string) $fallback );
			$title    = (string) kjs_home( "journey_{$i}_title" );
			$place    = (string) kjs_home( "journey_{$i}_place" );
			$foot     = (string) kjs_home( "journey_{$i}_foot" );
			$icon     = (string) kjs_home( "journey_{$i}_icon" );
			?>
		<article class="kjs-journey-step-card bg-white rounded-2xl p-4 sm:p-5 shadow-card border border-champagne/25 hover:border-burgundy/40 transition-all">
			<div class="kjs-journey-step-card__inner">
				<div class="kjs-journey-step-card__media relative shrink-0 overflow-hidden rounded-xl">
					<img
						src="<?php echo esc_url( $jimg ); ?>"
						alt="<?php echo esc_attr( $title ); ?>"
						class="w-full h-full object-cover"
						loading="lazy"
						decoding="async"
					>
					<span class="absolute top-2 left-2 bg-burgundy text-white font-serif font-bold text-xs px-2.5 py-0.5 rounded-full shadow">
						<?php echo esc_html( sprintf( '%02d', $i ) ); ?>
					</span>
					<?php if ( $place ) : ?>
					<span class="absolute bottom-2 left-2 right-2 bg-black/60 backdrop-blur-sm text-white text-[10px] font-medium px-2 py-1 rounded-md line-clamp-2">
						<?php echo esc_html( $place ); ?>
					</span>
					<?php endif; ?>
				</div>
				<div class="kjs-journey-step-card__copy min-w-0">
					<?php if ( $title ) : ?>
					<h3 class="font-serif font-bold text-lg sm:text-xl text-burgundy m-0 leading-snug"><?php echo esc_html( $title ); ?></h3>
					<?php endif; ?>
					<?php if ( $foot ) : ?>
					<div class="pt-2 mt-2 border-t border-cream-dark flex flex-wrap items-center justify-between gap-2 text-xs font-semibold text-forest">
						<span class="inline-flex items-center gap-1.5 min-w-0">
							<?php echo kjs_fa_icon_html( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $foot ); ?></span>
						</span>
						<?php if ( 3 === $i ) : ?>
						<a href="<?php echo esc_url( $certs_url ); ?>" class="text-burgundy underline hover:text-burgundy-dark shrink-0"><?php echo esc_html__( 'Xem hồ sơ →', 'korean-jujube-story' ); ?></a>
						<?php endif; ?>
					</div>
					<?php endif; ?>
				</div>
			</div>
		</article>
		<?php endfor; ?>
	</div>
</section>