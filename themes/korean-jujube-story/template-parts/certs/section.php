<?php
/**
 * Certifications block — video/batch panel + document cards.
 *
 * @package Korean_Jujube_Story
 *
 * @var string $args['source']        home|products
 * @var string $args['layout']        desktop|mobile
 * @var string $args['section_id']    HTML id
 * @var string $args['section_class'] Extra section classes
 * @var string $args['trigger']       modal|sheet — document open handler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$source         = isset( $args['source'] ) && 'products' === $args['source'] ? 'products' : 'home';
$layout         = isset( $args['layout'] ) && 'mobile' === $args['layout'] ? 'mobile' : 'desktop';
$section_id     = isset( $args['section_id'] ) ? (string) $args['section_id'] : ( 'home' === $source ? 'certifications' : 'certifications' );
$section_class  = isset( $args['section_class'] ) ? (string) $args['section_class'] : '';
$trigger        = isset( $args['trigger'] ) && 'sheet' === $args['trigger'] ? 'sheet' : 'modal';

$ctx  = function_exists( 'kjs_get_cert_section_context' ) ? kjs_get_cert_section_context( $source ) : array();
$docs = function_exists( 'kjs_get_cert_documents' ) ? kjs_get_cert_documents( $source ) : array();

$badge         = (string) ( $ctx['badge'] ?? '' );
$title         = (string) ( $ctx['title'] ?? '' );
$desc          = (string) ( $ctx['desc'] ?? '' );
$video_cover   = (string) ( $ctx['video_cover'] ?? '' );
$video_title   = (string) ( $ctx['video_title'] ?? '' );
$video_note    = (string) ( $ctx['video_note'] ?? '' );
$youtube_embed = (string) ( $ctx['youtube_embed'] ?? '' );
$batch_code    = (string) ( $ctx['batch_code'] ?? '' );
$batch_region  = (string) ( $ctx['batch_region'] ?? '' );
$batch_harvest = (string) ( $ctx['batch_harvest'] ?? '' );
$batch_import  = (string) ( $ctx['batch_import'] ?? '' );

if ( 'mobile' === $layout ) :
	?>
<section id="<?php echo esc_attr( $section_id ); ?>" class="px-4 py-7 space-y-4 <?php echo esc_attr( $section_class ); ?>">
	<div class="text-center max-w-3xl mx-auto space-y-2">
		<?php if ( $badge ) : ?>
		<span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-forest bg-forest-light px-4 py-1.5 rounded-full"><?php echo esc_html( $badge ); ?></span>
		<?php endif; ?>
		<?php if ( $title ) : ?>
		<h2 class="font-serif text-xl sm:text-2xl font-extrabold text-burgundy m-0"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<?php if ( $desc ) : ?>
		<p class="text-sm text-stone-600 m-0"><?php echo esc_html( $desc ); ?></p>
		<?php endif; ?>
	</div>

	<div class="bg-white rounded-3xl p-3 shadow-sm border border-champagne/30 space-y-3">
		<div
			class="relative rounded-2xl overflow-hidden aspect-video bg-stone-900 cursor-pointer group"
			data-kjs-youtube="<?php echo esc_url( $youtube_embed ); ?>"
			onclick="typeof openVideoModal==='function'&&openVideoModal(this.getAttribute('data-kjs-youtube')||'')"
		>
			<img src="<?php echo esc_url( $video_cover ); ?>" alt="<?php echo esc_attr( $video_title ); ?>" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500" loading="lazy">
			<div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/15 to-transparent"></div>
			<div class="absolute inset-0 flex items-center justify-center">
				<div class="w-12 h-9 rounded-xl bg-red-600 text-white flex items-center justify-center shadow-lg group-active:scale-95 transition-transform">
					<i data-lucide="play" class="w-5 h-5 fill-current ml-0.5"></i>
				</div>
			</div>
			<?php if ( $video_title || $video_note ) : ?>
			<div class="absolute bottom-2.5 left-3 right-3 text-white">
				<?php if ( $video_title ) : ?>
				<p class="text-xs font-semibold line-clamp-1 m-0"><?php echo esc_html( $video_title ); ?></p>
				<?php endif; ?>
				<?php if ( $video_note ) : ?>
				<span class="text-[10px] text-champagne-light"><?php echo esc_html( $video_note ); ?></span>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>

		<div class="bg-cream rounded-2xl p-3.5 border border-champagne/30">
			<div class="flex items-center justify-between mb-2 gap-2">
				<span class="text-[11px] font-bold text-forest uppercase tracking-wider flex items-center gap-1">
					<i data-lucide="qr-code" class="w-3.5 h-3.5"></i>
					<?php echo esc_html__( 'Lô hàng hiện tại', 'korean-jujube-story' ); ?>
				</span>
				<span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-forest text-white"><?php echo esc_html__( 'Đang lưu hành', 'korean-jujube-story' ); ?></span>
			</div>
			<div class="grid grid-cols-2 gap-y-1 text-[11px] text-stone-700">
				<div><span class="text-stone-500"><?php echo esc_html__( 'Mã lô:', 'korean-jujube-story' ); ?></span> <strong class="text-burgundy"><?php echo esc_html( $batch_code ); ?></strong></div>
				<div><span class="text-stone-500"><?php echo esc_html__( 'Vùng nguyên liệu:', 'korean-jujube-story' ); ?></span> <strong><?php echo esc_html( $batch_region ); ?></strong></div>
				<div><span class="text-stone-500"><?php echo esc_html__( 'Thu hoạch:', 'korean-jujube-story' ); ?></span> <strong><?php echo esc_html( $batch_harvest ); ?></strong></div>
				<div><span class="text-stone-500"><?php echo esc_html__( 'Nhập khẩu:', 'korean-jujube-story' ); ?></span> <strong><?php echo esc_html( $batch_import ); ?></strong></div>
			</div>
		</div>
	</div>

	<div class="space-y-4">
		<?php foreach ( $docs as $doc ) : ?>
			<?php get_template_part( 'template-parts/certs/doc', 'card', array( 'doc' => $doc, 'trigger' => $trigger ) ); ?>
		<?php endforeach; ?>
	</div>

	<?php
	if ( 'products' === $source ) {
		get_template_part(
			'template-parts/certs/batch',
			'trace',
			array(
				'source' => $source,
				'layout' => $layout,
			)
		);
	}
	?>
</section>
	<?php
	return;
endif;
?>
<section id="<?php echo esc_attr( $section_id ); ?>" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 <?php echo esc_attr( $section_class ); ?>">
	<div class="text-center mx-auto mb-10 sm:mb-14 space-y-3">
		<?php if ( $badge ) : ?>
		<span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-forest bg-forest-light px-4 py-1.5 rounded-full"><?php echo esc_html( $badge ); ?></span>
		<?php endif; ?>
		<?php if ( $title ) : ?>
		<h2 class="font-serif text-3xl sm:text-4xl font-extrabold text-burgundy m-0"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<?php if ( $desc ) : ?>
		<p class="text-stone-600 text-base leading-relaxed m-0"><?php echo esc_html( $desc ); ?></p>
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
					<img src="<?php echo esc_url( $video_cover ); ?>" alt="<?php echo esc_attr( $video_title ); ?>" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500" loading="lazy">
					<div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-black/30"></div>
					<div class="absolute inset-0 flex items-center justify-center">
						<div class="w-16 h-12 rounded-2xl bg-red-600 group-hover:bg-burgundy text-white flex items-center justify-center shadow-xl group-hover:scale-110 transition-all">
							<i data-lucide="play" class="w-7 h-7 fill-current ml-0.5"></i>
						</div>
					</div>
					<?php if ( $video_note ) : ?>
					<div class="absolute bottom-3.5 left-3.5 bg-black/75 text-white text-xs px-3 py-1.5 rounded-lg flex items-center gap-2">
						<i data-lucide="video" class="w-3.5 h-3.5 text-champagne-light"></i>
						<span><?php echo esc_html( $video_note ); ?></span>
					</div>
					<?php endif; ?>
				</div>

				<div class="mt-5 p-4 rounded-2xl bg-cream border border-champagne/30 space-y-2.5">
					<div class="flex items-center justify-between">
						<span class="text-xs font-bold uppercase tracking-wider text-forest flex items-center gap-1.5">
							<i data-lucide="qr-code" class="w-4 h-4"></i>
							<?php echo esc_html__( 'Lô hàng hiện tại', 'korean-jujube-story' ); ?>
						</span>
						<span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-forest text-white"><?php echo esc_html__( 'Đang lưu hành', 'korean-jujube-story' ); ?></span>
					</div>
					<div class="grid grid-cols-2 gap-2 text-xs text-stone-700 pt-1">
						<div><span class="text-stone-500"><?php echo esc_html__( 'Mã lô:', 'korean-jujube-story' ); ?></span> <strong class="text-burgundy"><?php echo esc_html( $batch_code ); ?></strong></div>
						<div><span class="text-stone-500"><?php echo esc_html__( 'Vùng nguyên liệu:', 'korean-jujube-story' ); ?></span> <strong><?php echo esc_html( $batch_region ); ?></strong></div>
						<div><span class="text-stone-500"><?php echo esc_html__( 'Thu hoạch:', 'korean-jujube-story' ); ?></span> <strong><?php echo esc_html( $batch_harvest ); ?></strong></div>
						<div><span class="text-stone-500"><?php echo esc_html__( 'Nhập khẩu:', 'korean-jujube-story' ); ?></span> <strong><?php echo esc_html( $batch_import ); ?></strong></div>
					</div>
				</div>
			</div>
		</div>

		<div class="lg:col-span-7 flex flex-col justify-between space-y-4">
			<?php foreach ( $docs as $doc ) : ?>
				<?php get_template_part( 'template-parts/certs/doc', 'card', array( 'doc' => $doc, 'trigger' => $trigger ) ); ?>
			<?php endforeach; ?>
		</div>
	</div>

	<?php
	if ( 'products' === $source ) {
		get_template_part(
			'template-parts/certs/batch',
			'trace',
			array(
				'source' => $source,
				'layout' => $layout,
			)
		);
	}
	?>
</section>