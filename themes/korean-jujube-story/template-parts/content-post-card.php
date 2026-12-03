<?php
/**
 * Post card — aligned with product archive cards.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'large' );
if ( ! $thumb_url ) {
	$thumb_url = KJS_THEME_URI . '/assets/images/post-placeholder.svg';
}
$date_display = get_the_date();
$date_iso     = get_the_date( DATE_W3C );
?>
<article <?php post_class( 'kjs-post-card' ); ?>>
	<div class="kjs-post-card__inner group bg-white rounded-3xl overflow-hidden shadow-card hover:shadow-xl border border-champagne/30 flex flex-col transition-all duration-300 h-full">
		<a href="<?php the_permalink(); ?>" class="kjs-post-card__media relative aspect-[4/3] bg-cream overflow-hidden block shrink-0" aria-hidden="true" tabindex="-1">
			<img
				src="<?php echo esc_url( $thumb_url ); ?>"
				alt=""
				class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
				loading="lazy"
				decoding="async"
			>
		</a>

		<div class="kjs-post-card__body p-5 flex flex-col flex-1 gap-3">
			<div class="kjs-post-card__date inline-flex items-center gap-2 text-xs font-semibold text-stone-500">
				<i data-lucide="calendar-days" class="w-3.5 h-3.5 text-burgundy shrink-0" aria-hidden="true"></i>
				<time datetime="<?php echo esc_attr( $date_iso ); ?>"><?php echo esc_html( $date_display ); ?></time>
			</div>

			<h2 class="kjs-post-card__title font-serif font-bold text-lg text-stone-900 group-hover:text-burgundy transition-colors leading-snug m-0">
				<a href="<?php the_permalink(); ?>" class="text-inherit no-underline">
					<?php the_title(); ?>
				</a>
			</h2>

			<div class="kjs-post-card__footer mt-auto pt-1">
				<a href="<?php the_permalink(); ?>" class="kjs-post-card__more inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-burgundy hover:bg-burgundy-dark text-white text-xs font-semibold shadow-sm hover:shadow transition-all active:scale-95 no-underline">
					<span><?php echo esc_html__( 'Xem thêm', 'korean-jujube-story' ); ?></span>
					<i data-lucide="arrow-right" class="w-3.5 h-3.5 shrink-0" aria-hidden="true"></i>
				</a>
			</div>
		</div>
	</div>
</article>
