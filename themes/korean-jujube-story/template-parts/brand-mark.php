<?php
/**
 * Brand mark — logo from theme options only (no demo SVG).
 *
 * @package Korean_Jujube_Story
 *
 * @var string $args['size_class'] Wrapper size classes.
 * @var string $args['svg_class']  Unused (kept for BC).
 * @var string $args['variant']    desktop|mobile|footer|auto.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$size_class = isset( $args['size_class'] ) ? (string) $args['size_class'] : '';
$variant    = isset( $args['variant'] ) ? (string) $args['variant'] : 'auto';

$size_class = trim( preg_replace( '/\b(border(?:-\S*)?|p-\S+|px-\S+|py-\S+|rounded-full|bg-cream|shadow-sm)\b/', '', $size_class ) );
$wrap_class = 'kjs-brand-logo-wrap';
if ( 'footer' === $variant ) {
	$wrap_class .= ' kjs-brand-logo-wrap--footer';
}
if ( '' !== $size_class ) {
	$wrap_class .= ' ' . $size_class;
}

$pc_logo     = function_exists( 'kjs_get_logo_url' ) ? kjs_get_logo_url( 'medium' ) : '';
$mob_logo    = function_exists( 'kjs_get_mobile_logo_url' ) ? kjs_get_mobile_logo_url( 'medium' ) : $pc_logo;
$footer_logo = function_exists( 'kjs_get_footer_logo_url' ) ? kjs_get_footer_logo_url( 'medium' ) : $pc_logo;

$alt = function_exists( 'kjs_get_option' ) ? trim( kjs_get_option( 'site_name' ) ) : '';
if ( '' === $alt ) {
	$alt = get_bloginfo( 'name', 'display' );
}

$use_pc  = '';
$use_mob = '';

if ( 'footer' === $variant ) {
	$use_pc = $footer_logo;
} elseif ( 'mobile' === $variant ) {
	$use_mob = $mob_logo ?: $pc_logo;
} elseif ( 'desktop' === $variant ) {
	$use_pc = $pc_logo;
} else {
	$use_pc  = $pc_logo;
	$use_mob = ( $mob_logo && $mob_logo !== $pc_logo ) ? $mob_logo : '';
}

if ( ! $use_pc && ! $use_mob ) {
	return;
}
?>
<div class="<?php echo esc_attr( $wrap_class ); ?>">
	<?php if ( $use_pc && $use_mob ) : ?>
		<img src="<?php echo esc_url( $use_pc ); ?>" alt="<?php echo esc_attr( $alt ); ?>" class="kjs-brand-logo-img kjs-logo--desktop">
		<img src="<?php echo esc_url( $use_mob ); ?>" alt="<?php echo esc_attr( $alt ); ?>" class="kjs-brand-logo-img kjs-logo--mobile">
	<?php elseif ( $use_mob ) : ?>
		<img src="<?php echo esc_url( $use_mob ); ?>" alt="<?php echo esc_attr( $alt ); ?>" class="kjs-brand-logo-img">
	<?php else : ?>
		<img src="<?php echo esc_url( $use_pc ); ?>" alt="<?php echo esc_attr( $alt ); ?>" class="kjs-brand-logo-img<?php echo 'footer' === $variant ? ' kjs-footer-logo-img' : ''; ?>">
	<?php endif; ?>
</div>