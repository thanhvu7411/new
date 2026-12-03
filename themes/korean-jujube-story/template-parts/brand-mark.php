<?php
/**
 * Brand mark — logo từ theme options hoặc SVG mặc định.
 * Logo không padding / không viền.
 *
 * @package Korean_Jujube_Story
 *
 * @var string $args['size_class'] Wrapper size classes.
 * @var string $args['svg_class']  SVG size classes.
 * @var string $args['variant']    desktop|mobile|auto (responsive PC/mobile).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$size_class = isset( $args['size_class'] ) ? (string) $args['size_class'] : 'w-12 h-12';
$svg_class  = isset( $args['svg_class'] ) ? (string) $args['svg_class'] : 'w-10 h-10';
$variant    = isset( $args['variant'] ) ? (string) $args['variant'] : 'auto';

$size_class = trim( preg_replace( '/\b(border(?:-\S*)?|p-\S+|px-\S+|py-\S+|rounded-full|bg-cream|shadow-sm)\b/', '', $size_class ) );

$pc_logo  = function_exists( 'kjs_get_logo_url' ) ? kjs_get_logo_url( 'medium' ) : '';
$mob_logo = function_exists( 'kjs_get_mobile_logo_url' ) ? kjs_get_mobile_logo_url( 'medium' ) : $pc_logo;
$alt      = function_exists( 'kjs_get_option' ) ? kjs_get_option( 'site_name' ) : '';

if ( 'mobile' === $variant ) {
	$pc_logo  = '';
	$use_mob  = $mob_logo;
	$use_pc   = '';
} elseif ( 'desktop' === $variant ) {
	$use_pc  = $pc_logo;
	$use_mob = '';
} else {
	$use_pc  = $pc_logo;
	$use_mob = ( $mob_logo && $mob_logo !== $pc_logo ) ? $mob_logo : '';
}
?>
<div class="<?php echo esc_attr( $size_class ); ?> flex items-center justify-center overflow-hidden relative shrink-0">
	<?php if ( $use_pc || $use_mob ) : ?>
		<?php if ( $use_pc && $use_mob ) : ?>
			<img src="<?php echo esc_url( $use_pc ); ?>" alt="<?php echo esc_attr( $alt ); ?>" class="kjs-brand-logo-img kjs-logo--desktop">
			<img src="<?php echo esc_url( $use_mob ); ?>" alt="<?php echo esc_attr( $alt ); ?>" class="kjs-brand-logo-img kjs-logo--mobile">
		<?php elseif ( $use_mob ) : ?>
			<img src="<?php echo esc_url( $use_mob ); ?>" alt="<?php echo esc_attr( $alt ); ?>" class="kjs-brand-logo-img">
		<?php else : ?>
			<img src="<?php echo esc_url( $use_pc ); ?>" alt="<?php echo esc_attr( $alt ); ?>" class="kjs-brand-logo-img">
		<?php endif; ?>
	<?php else : ?>
		<svg viewBox="0 0 64 64" class="<?php echo esc_attr( $svg_class ); ?>" aria-hidden="true">
			<circle cx="32" cy="32" r="30" fill="#FFFDF9"/>
			<path d="M16 24 Q32 14 48 22" stroke="#2E5A36" stroke-width="2.5" fill="none" stroke-linecap="round"/>
			<path d="M24 20 C20 12, 12 14, 15 21 C18 23, 22 22, 24 20 Z" fill="#2E5A36"/>
			<path d="M40 19 C44 11, 52 13, 49 20 C46 22, 42 21, 40 19 Z" fill="#3B7345"/>
			<ellipse cx="26" cy="38" rx="9" ry="12" transform="rotate(-12 26 38)" fill="#7B1E26"/>
			<ellipse cx="24" cy="35" rx="2.5" ry="5" transform="rotate(-12 24 35)" fill="#A8323C" opacity="0.7"/>
			<ellipse cx="39" cy="40" rx="8.5" ry="11.5" transform="rotate(14 39 40)" fill="#94242E"/>
			<ellipse cx="37" cy="37" rx="2.2" ry="4.5" transform="rotate(14 37 37)" fill="#C24651" opacity="0.7"/>
		</svg>
	<?php endif; ?>
</div>
