<?php
/**
 * Journey 4-step cards (same markup on desktop + mobile homepage).
 *
 * Expects $journey_fb array and optional $journey_cert_href (step 03 link).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$journey_fb         = isset( $journey_fb ) && is_array( $journey_fb ) ? $journey_fb : array();
$journey_cert_href  = isset( $journey_cert_href ) ? (string) $journey_cert_href : '#certifications';
$journey_show_text  = ! isset( $journey_show_text ) || (bool) $journey_show_text;
?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7 relative">
	<?php for ( $i = 1; $i <= 4; $i++ ) :
		$title = trim( (string) kjs_home( "journey_{$i}_title" ) );
		$text  = trim( (string) kjs_home( "journey_{$i}_text" ) );
		$place = trim( (string) kjs_home( "journey_{$i}_place" ) );
		$foot  = trim( (string) kjs_home( "journey_{$i}_foot" ) );
		if ( '' === $title && '' === $text && '' === $place && '' === $foot && absint( kjs_home( "journey_{$i}_image_id" ) ) < 1 ) {
			continue;
		}
		$fallback = $journey_fb[ $i ] ?? '';
		$jimg     = kjs_home_img_url( kjs_home( "journey_{$i}_image_id" ), 'large', (string) $fallback );
		?>
	<div class="group bg-white rounded-3xl overflow-hidden shadow-card hover:shadow-xl border border-champagne/25 transition-all duration-300 flex flex-col">
		<div class="relative h-52 overflow-hidden">
			<img src="<?php echo esc_url( $jimg ); ?>"
				 alt="<?php echo esc_attr( $title ); ?>"
				 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
				 loading="lazy"
				 decoding="async">
			<div class="absolute top-3.5 left-3.5 bg-burgundy text-white font-serif font-bold text-sm px-3.5 py-1 rounded-full shadow-md">
				<?php echo esc_html( sprintf( '%02d', $i ) ); ?>
			</div>
			<?php if ( '' !== $place ) : ?>
			<span class="absolute bottom-3 left-3 bg-black/60 backdrop-blur-sm text-white text-[11px] font-medium px-2.5 py-1 rounded-lg">
				<?php echo esc_html( $place ); ?>
			</span>
			<?php endif; ?>
		</div>
		<div class="p-6 flex-1 flex flex-col justify-between space-y-4">
			<div>
				<?php if ( '' !== $title ) : ?>
				<h3 class="font-serif font-bold text-xl text-burgundy <?php echo $journey_show_text && '' !== $text ? 'mb-2' : 'mb-0'; ?>"><?php echo esc_html( $title ); ?></h3>
				<?php endif; ?>
				<?php if ( $journey_show_text && '' !== $text ) : ?>
				<p class="text-sm text-stone-600 leading-relaxed m-0">
					<?php echo esc_html( $text ); ?>
				</p>
				<?php endif; ?>
			</div>
			<?php if ( 3 === $i ) : ?>
			<div class="pt-3 border-t border-cream-dark flex items-center justify-between text-xs font-semibold gap-2">
				<?php if ( '' !== $foot ) : ?>
				<span class="text-forest flex items-center gap-1.5 min-w-0">
					<?php echo kjs_fa_icon_html( (string) kjs_home( "journey_{$i}_icon" ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo esc_html( $foot ); ?>
				</span>
				<?php endif; ?>
				<a href="<?php echo esc_url( $journey_cert_href ); ?>" class="text-burgundy underline hover:text-burgundy-dark shrink-0"><?php echo esc_html__( 'Xem hồ sơ →', 'korean-jujube-story' ); ?></a>
			</div>
			<?php elseif ( '' !== $foot ) : ?>
			<div class="pt-3 border-t border-cream-dark flex items-center gap-2 text-xs font-semibold text-forest">
				<?php echo kjs_fa_icon_html( (string) kjs_home( "journey_{$i}_icon" ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php echo esc_html( $foot ); ?></span>
			</div>
			<?php endif; ?>
		</div>
	</div>
	<?php endfor; ?>
</div>