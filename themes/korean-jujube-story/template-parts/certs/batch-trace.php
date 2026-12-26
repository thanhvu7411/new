<?php
/**
 * Older lots band — lots 2 and 3 of the current certification batches.
 *
 * @package Korean_Jujube_Story
 *
 * @var string $args['source'] home|products
 * @var string $args['layout'] desktop|mobile
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$source  = isset( $args['source'] ) && 'products' === $args['source'] ? 'products' : 'home';
$layout  = isset( $args['layout'] ) && 'mobile' === $args['layout'] ? 'mobile' : 'desktop';
$ctx     = function_exists( 'kjs_get_cert_section_context' ) ? kjs_get_cert_section_context( $source ) : array();
$batches = isset( $ctx['batches'] ) && is_array( $ctx['batches'] ) ? $ctx['batches'] : array();
$older   = array();

foreach ( array( 2, 3 ) as $index ) {
	$batch = isset( $batches[ $index ] ) && is_array( $batches[ $index ] ) ? $batches[ $index ] : array();
	if ( function_exists( 'kjs_cert_batch_has_data' ) && kjs_cert_batch_has_data( $batch ) ) {
		$older[] = $batch;
	}
}

if ( ! $older ) {
	return;
}
?>
<section class="kjs-batch-trace<?php echo 'mobile' === $layout ? ' kjs-batch-trace--mobile' : ''; ?>" aria-label="<?php echo esc_attr__( 'Truy xuất nguồn gốc theo lô', 'korean-jujube-story' ); ?>">
	<h2 class="kjs-batch-trace__title"><?php echo esc_html__( 'Truy xuất nguồn gốc theo lô', 'korean-jujube-story' ); ?></h2>
	<div class="kjs-batch-trace__grid">
		<?php foreach ( $older as $batch ) : ?>
		<article class="kjs-batch-trace__card">
			<div class="kjs-batch-trace__head">
				<span class="kjs-batch-trace__label">
					<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/></svg>
					<?php echo esc_html__( 'Lô hàng hiện tại', 'korean-jujube-story' ); ?>
				</span>
				<span class="kjs-batch-trace__status"><?php echo esc_html__( 'Đang lưu hành', 'korean-jujube-story' ); ?></span>
			</div>
			<div class="kjs-batch-trace__meta">
				<div><span><?php echo esc_html__( 'Mã lô:', 'korean-jujube-story' ); ?></span> <strong class="kjs-batch-trace__code"><?php echo esc_html( (string) ( $batch['code'] ?? '' ) ); ?></strong></div>
				<div><span><?php echo esc_html__( 'Vùng nguyên liệu:', 'korean-jujube-story' ); ?></span> <strong><?php echo esc_html( (string) ( $batch['region'] ?? '' ) ); ?></strong></div>
				<div><span><?php echo esc_html__( 'Thu hoạch:', 'korean-jujube-story' ); ?></span> <strong><?php echo esc_html( (string) ( $batch['harvest'] ?? '' ) ); ?></strong></div>
				<div><span><?php echo esc_html__( 'Nhập khẩu:', 'korean-jujube-story' ); ?></span> <strong><?php echo esc_html( (string) ( $batch['import'] ?? '' ) ); ?></strong></div>
			</div>
		</article>
		<?php endforeach; ?>
	</div>
</section>
