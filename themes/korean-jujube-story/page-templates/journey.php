<?php
/**
 * Template Name: Sản phẩm
 * Template Post Type: page
 *
 * Products marketing page — journey steps (full sections) + certifications.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m            = kjs_get_products_page_meta();
$step_fallbacks = array(
	1 => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=80',
	2 => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=1200&q=80',
	3 => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
	4 => 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=1200&q=80',
);
$video_cover = '';
if ( (int) $m['video_cover_id'] > 0 ) {
	$video_cover = (string) wp_get_attachment_image_url( (int) $m['video_cover_id'], 'large' );
}
if ( ! $video_cover ) {
	$video_cover = 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=900&q=80';
}
$youtube_embed = kjs_youtube_embed_url( (string) $m['video_youtube'] );
$docs_payload  = kjs_products_docs_js_payload( $m );

ob_start();
kjs_render_page_header(
	array(
		'eyebrow' => __( 'Chuỗi cung ứng & minh bạch', 'korean-jujube-story' ),
		'title'   => __( 'Sản phẩm', 'korean-jujube-story' ),
		'desc'    => __( 'Hành trình từ vườn táo Hàn Quốc đến Việt Nam và hồ sơ chứng nhận nguồn gốc.', 'korean-jujube-story' ),
	)
);
?>

<section class="kjs-page-section kjs-products-intro kjs-journey-head text-center max-w-6xl mx-auto mb-10 space-y-3">
	<?php if ( $m['steps_badge'] ) : ?>
	<span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-forest bg-forest-light px-4 py-1.5 rounded-full"><?php echo esc_html( (string) $m['steps_badge'] ); ?></span>
	<?php endif; ?>
	<?php if ( $m['steps_title'] ) : ?>
	<h2 class="font-serif text-3xl sm:text-4xl font-extrabold text-burgundy m-0"><?php echo esc_html( (string) $m['steps_title'] ); ?></h2>
	<?php endif; ?>
	<?php if ( $m['steps_desc'] ) : ?>
	<p class="text-stone-600 text-base leading-relaxed m-0"><?php echo esc_html( (string) $m['steps_desc'] ); ?></p>
	<?php endif; ?>
</section>

<?php for ( $i = 1; $i <= 4; $i++ ) :
	$main = '';
	if ( (int) $m[ "step_{$i}_image_id" ] > 0 ) {
		$main = (string) wp_get_attachment_image_url( (int) $m[ "step_{$i}_image_id" ], 'large' );
	}
	if ( ! $main ) {
		$main = $step_fallbacks[ $i ];
	}
	$thumbs = kjs_products_gallery_items( $m[ "step_{$i}_ids" ] );
	$rev    = 0 === $i % 2;
	?>
<section class="kjs-page-section kjs-journey-step<?php echo $rev ? ' kjs-journey-step--rev' : ''; ?>" id="journey-step-<?php echo (int) $i; ?>">
	<div class="kjs-journey-step__grid">
		<div class="kjs-journey-step__media">
			<figure class="kjs-journey-step__hero">
				<img src="<?php echo esc_url( $main ); ?>" alt="<?php echo esc_attr( (string) $m[ "step_{$i}_title" ] ); ?>" loading="lazy" decoding="async">
				<span class="kjs-journey-step__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
				<?php if ( $m[ "step_{$i}_place" ] ) : ?>
				<span class="kjs-journey-step__place"><?php echo esc_html( (string) $m[ "step_{$i}_place" ] ); ?></span>
				<?php endif; ?>
			</figure>
			<?php if ( $thumbs ) : ?>
			<div class="kjs-journey-step__thumbs" data-kjs-lightbox-gallery>
				<?php foreach ( $thumbs as $item ) : ?>
				<a class="kjs-journey-step__thumb" href="<?php echo esc_url( $item['full'] ); ?>" data-kjs-lightbox data-alt="<?php echo esc_attr( $item['alt'] ); ?>">
					<img src="<?php echo esc_url( $item['thumb'] ); ?>" alt="<?php echo esc_attr( $item['alt'] ); ?>" loading="lazy" decoding="async">
				</a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>
		<div class="kjs-journey-step__copy">
			<?php if ( $m[ "step_{$i}_title" ] ) : ?>
			<h3 class="kjs-journey-step__title font-serif"><?php echo esc_html( (string) $m[ "step_{$i}_title" ] ); ?></h3>
			<?php endif; ?>
			<?php if ( $m[ "step_{$i}_text" ] ) : ?>
			<p class="kjs-journey-step__text"><?php echo esc_html( (string) $m[ "step_{$i}_text" ] ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endfor; ?>

<?php
get_template_part(
	'template-parts/certs/section',
	null,
	array(
		'source'        => 'products',
		'layout'        => 'desktop',
		'section_id'    => 'certifications',
		'section_class' => 'kjs-page-section kjs-products-certs',
		'trigger'       => 'modal',
	)
);
?>

<?php
get_template_part( 'template-parts/products', 'featured' );
?>

<div id="kjs-lightbox" class="kjs-lightbox" hidden>
	<button type="button" class="kjs-lightbox__close" data-kjs-lightbox-close aria-label="<?php echo esc_attr__( 'Đóng', 'korean-jujube-story' ); ?>">&times;</button>
	<button type="button" class="kjs-lightbox__nav kjs-lightbox__nav--prev" data-kjs-lightbox-prev aria-label="<?php echo esc_attr__( 'Ảnh trước', 'korean-jujube-story' ); ?>">&#10094;</button>
	<figure class="kjs-lightbox__figure">
		<img src="" alt="" data-kjs-lightbox-img>
		<figcaption data-kjs-lightbox-cap></figcaption>
	</figure>
	<button type="button" class="kjs-lightbox__nav kjs-lightbox__nav--next" data-kjs-lightbox-next aria-label="<?php echo esc_attr__( 'Ảnh sau', 'korean-jujube-story' ); ?>">&#10095;</button>
	<div class="kjs-lightbox__backdrop" data-kjs-lightbox-close></div>
</div>

<script>
window.kjsCertDocs = <?php echo wp_json_encode( $docs_payload ); ?>;
window.kjsVideoTitle = <?php echo wp_json_encode( (string) $m['video_title'] ); ?>;
</script>
<?php
$html = ob_get_clean();
kjs_render_page_shell(
	static function () use ( $html ): void {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
);
get_footer();
