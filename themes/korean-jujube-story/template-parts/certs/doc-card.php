<?php
/**
 * Single certification document list card (shared home + products page).
 *
 * @package Korean_Jujube_Story
 *
 * @var array<string,mixed> $args['doc']
 * @var string              $args['trigger'] modal|sheet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$doc     = isset( $args['doc'] ) && is_array( $args['doc'] ) ? $args['doc'] : array();
$trigger = isset( $args['trigger'] ) && 'sheet' === $args['trigger'] ? 'sheet' : 'modal';
$index   = (int) ( $doc['index'] ?? 1 );
$key     = (string) ( $doc['key'] ?? '' );
$title   = (string) ( $doc['title'] ?? '' );
$badge   = (string) ( $doc['badge'] ?? '' );
$text    = (string) ( $doc['text'] ?? '' );
$meta    = (string) ( $doc['meta'] ?? '' );

if ( '' === $key ) {
	return;
}
if ( function_exists( 'kjs_cert_doc_has_content' ) && ! kjs_cert_doc_has_content( $doc ) ) {
	return;
}

$icon_wrap = function_exists( 'kjs_cert_doc_icon_wrap_class' ) ? kjs_cert_doc_icon_wrap_class( $index ) : 'bg-burgundy-soft text-burgundy';
$icon_name = function_exists( 'kjs_cert_doc_icon_name' ) ? kjs_cert_doc_icon_name( $index ) : 'file-check';
$onclick   = function_exists( 'kjs_cert_doc_open_onclick' ) ? kjs_cert_doc_open_onclick( $key, $trigger ) : '';
?>
<div class="kjs-cert-doc-card kjs-cert-doc-card--list bg-white rounded-2xl p-5 shadow-card border border-champagne/25 hover:border-burgundy/40 transition-all">
	<div class="kjs-cert-doc-card__body">
		<div class="kjs-cert-doc-card__icon w-12 h-12 rounded-xl <?php echo esc_attr( $icon_wrap ); ?> flex items-center justify-center shrink-0">
			<i data-lucide="<?php echo esc_attr( $icon_name ); ?>" class="w-6 h-6"></i>
		</div>
		<div class="kjs-cert-doc-card__copy">
			<div class="kjs-cert-doc-card__title-row flex flex-wrap items-center gap-2">
				<?php if ( $title ) : ?>
				<h3 class="font-bold text-base text-stone-900 m-0"><?php echo esc_html( $title ); ?></h3>
				<?php endif; ?>
				<?php if ( $badge ) : ?>
				<span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-forest-light text-forest"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( $text ) : ?>
			<p class="text-xs text-stone-600 mt-1 mb-0"><?php echo esc_html( $text ); ?></p>
			<?php endif; ?>
			<?php
			if ( function_exists( 'kjs_echo_cert_doc_list_meta' ) ) {
				kjs_echo_cert_doc_list_meta( $meta );
			}
			?>
		</div>
	</div>
	<button type="button" onclick="<?php echo esc_attr( $onclick ); ?>" class="kjs-cert-doc-card__cta shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-cream hover:bg-burgundy text-burgundy hover:text-white border border-burgundy/25 text-xs font-semibold transition-colors">
		<i data-lucide="eye" class="w-4 h-4"></i>
		<span><?php echo esc_html__( 'Xem bản gốc', 'korean-jujube-story' ); ?></span>
	</button>
</div>