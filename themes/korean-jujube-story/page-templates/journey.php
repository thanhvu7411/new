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

<section class="kjs-page-section kjs-products-certs" id="certifications">
	<div class="text-center max-w-3xl mx-auto mb-10 space-y-3">
		<?php if ( $m['certs_badge'] ) : ?>
		<span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-forest bg-forest-light px-4 py-1.5 rounded-full"><?php echo esc_html( (string) $m['certs_badge'] ); ?></span>
		<?php endif; ?>
		<?php if ( $m['certs_title'] ) : ?>
		<h2 class="font-serif text-3xl sm:text-4xl font-extrabold text-burgundy m-0"><?php echo esc_html( (string) $m['certs_title'] ); ?></h2>
		<?php endif; ?>
		<?php if ( $m['certs_desc'] ) : ?>
		<p class="text-stone-600 text-base leading-relaxed m-0"><?php echo esc_html( (string) $m['certs_desc'] ); ?></p>
		<?php endif; ?>
	</div>

	<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">
		<div class="lg:col-span-5 flex flex-col">
			<div class="bg-white rounded-3xl p-4 sm:p-5 shadow-card border border-champagne/30 flex-1 flex flex-col justify-between">
				<div
					class="relative rounded-2xl overflow-hidden aspect-video lg:aspect-[4/3] bg-stone-900 group cursor-pointer"
					data-kjs-youtube="<?php echo esc_url( $youtube_embed ); ?>"
					onclick="typeof openVideoModal==='function'&&openVideoModal(this.getAttribute('data-kjs-youtube')||'')"
				>
					<img src="<?php echo esc_url( $video_cover ); ?>" alt="<?php echo esc_attr( (string) $m['video_title'] ); ?>" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500" loading="lazy">
					<div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-black/30"></div>
					<div class="absolute inset-0 flex items-center justify-center">
						<div class="w-16 h-12 rounded-2xl bg-red-600 group-hover:bg-burgundy text-white flex items-center justify-center shadow-xl">
							<i data-lucide="play" class="w-7 h-7 fill-current ml-0.5"></i>
						</div>
					</div>
					<?php if ( $m['video_note'] ) : ?>
					<div class="absolute bottom-3.5 left-3.5 bg-black/75 text-white text-xs px-3 py-1.5 rounded-lg flex items-center gap-2">
						<i data-lucide="video" class="w-3.5 h-3.5 text-champagne-light"></i>
						<span><?php echo esc_html( (string) $m['video_note'] ); ?></span>
					</div>
					<?php endif; ?>
				</div>
				<div class="mt-5 p-4 rounded-2xl bg-cream border border-champagne/30 space-y-2.5">
					<div class="flex items-center justify-between">
						<span class="text-xs font-bold uppercase tracking-wider text-forest flex items-center gap-1.5">
							<i data-lucide="qr-code" class="w-4 h-4"></i> <?php echo esc_html__( 'Lô hàng hiện tại', 'korean-jujube-story' ); ?>
						</span>
						<span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-forest text-white"><?php echo esc_html__( 'Đang lưu hành', 'korean-jujube-story' ); ?></span>
					</div>
					<div class="grid grid-cols-2 gap-2 text-xs text-stone-700 pt-1">
						<div><span class="text-stone-500"><?php echo esc_html__( 'Mã lô:', 'korean-jujube-story' ); ?></span> <strong class="text-burgundy"><?php echo esc_html( (string) $m['batch_code'] ); ?></strong></div>
						<div><span class="text-stone-500"><?php echo esc_html__( 'Vùng nguyên liệu:', 'korean-jujube-story' ); ?></span> <strong><?php echo esc_html( (string) $m['batch_region'] ); ?></strong></div>
						<div><span class="text-stone-500"><?php echo esc_html__( 'Thu hoạch:', 'korean-jujube-story' ); ?></span> <strong><?php echo esc_html( (string) $m['batch_harvest'] ); ?></strong></div>
						<div><span class="text-stone-500"><?php echo esc_html__( 'Nhập khẩu:', 'korean-jujube-story' ); ?></span> <strong><?php echo esc_html( (string) $m['batch_import'] ); ?></strong></div>
					</div>
				</div>
			</div>
		</div>

		<div class="lg:col-span-7 flex flex-col justify-between space-y-4">
			<?php
			$tones = array( 1 => 'burgundy', 2 => 'forest', 3 => 'champagne', 4 => 'burgundy' );
			$icons = array( 1 => 'file-check', 2 => 'trees', 3 => 'flask-conical', 4 => 'scan-line' );
			for ( $i = 1; $i <= 4; $i++ ) :
				$tone      = $tones[ $i ];
				$icon_wrap = 'burgundy' === $tone
					? 'bg-burgundy-soft text-burgundy'
					: ( 'forest' === $tone ? 'bg-forest-light text-forest' : 'bg-amber-50 text-champagne-dark' );
				$key = (string) $m[ "doc_{$i}_key" ];
				?>
			<div class="bg-white rounded-2xl p-5 shadow-card border border-champagne/25 hover:border-burgundy/40 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
				<div class="flex items-start gap-4">
					<div class="w-12 h-12 rounded-xl <?php echo esc_attr( $icon_wrap ); ?> flex items-center justify-center shrink-0">
						<i data-lucide="<?php echo esc_attr( $icons[ $i ] ); ?>" class="w-6 h-6"></i>
					</div>
					<div>
						<div class="flex flex-wrap items-center gap-2">
							<h3 class="font-bold text-base text-stone-900 m-0"><?php echo esc_html( (string) $m[ "doc_{$i}_title" ] ); ?></h3>
							<?php if ( $m[ "doc_{$i}_badge" ] ) : ?>
							<span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-forest-light text-forest"><?php echo esc_html( (string) $m[ "doc_{$i}_badge" ] ); ?></span>
							<?php endif; ?>
						</div>
						<?php if ( $m[ "doc_{$i}_text" ] ) : ?>
						<p class="text-xs text-stone-600 mt-1 mb-0"><?php echo esc_html( (string) $m[ "doc_{$i}_text" ] ); ?></p>
						<?php endif; ?>
						<?php if ( $m[ "doc_{$i}_meta" ] ) : ?>
						<p class="text-[11px] text-stone-500 mt-1.5 mb-0 font-medium"><?php echo esc_html( (string) $m[ "doc_{$i}_meta" ] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
				<button type="button" onclick="typeof openDocModal==='function'&&openDocModal('<?php echo esc_js( $key ); ?>')" class="shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-cream hover:bg-burgundy text-burgundy hover:text-white border border-burgundy/25 text-xs font-semibold transition-colors">
					<i data-lucide="eye" class="w-4 h-4"></i>
					<span><?php echo esc_html__( 'Xem bản gốc', 'korean-jujube-story' ); ?></span>
				</button>
			</div>
			<?php endfor; ?>
		</div>
	</div>
</section>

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
