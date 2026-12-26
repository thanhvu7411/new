<?php
/**
 * Older lots — last block inside the certifications section.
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

$is_mobile = 'mobile' === $layout;
?>
<div class="kjs-batch-trace<?php echo $is_mobile ? ' kjs-batch-trace--mobile' : ''; ?>">
	<h3 class="kjs-batch-trace__title"><?php echo esc_html__( 'Truy xuất nguồn gốc theo lô', 'korean-jujube-story' ); ?></h3>
	<div class="kjs-batch-trace__grid">
		<?php foreach ( $older as $batch ) : ?>
		<article class="kjs-batch-trace__card">
			<div class="kjs-batch-trace__head">
				<span class="kjs-batch-trace__label">
					<i data-lucide="qr-code" class="<?php echo $is_mobile ? 'w-3.5 h-3.5' : 'w-4 h-4'; ?>"></i>
					<?php echo esc_html__( 'Lô hàng', 'korean-jujube-story' ); ?>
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
</div>
