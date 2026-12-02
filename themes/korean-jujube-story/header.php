<?php
/**
 * Header — shared document chrome + dual sticky headers (desktop / mobile).
 *
 * @package Korean_Jujube_Story
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if ( is_page_template( 'page-templates/homepage.php' ) ) : ?>
	<div class="kjs-desktop">
		<?php get_template_part( 'template-parts/desktop', 'header' ); ?>
	</div>
<?php else : ?>
	<header class="sticky top-0 z-40 bg-cream-light/95 backdrop-blur-md border-b border-champagne/25 shadow-sm">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2.5 font-serif font-extrabold text-burgundy text-lg tracking-wide">
				<?php get_template_part( 'template-parts/brand', 'mark', array( 'size_class' => 'w-9 h-9', 'svg_class' => 'w-7 h-7', 'variant' => 'auto' ) ); ?>
				<span><?php echo esc_html( kjs_get_option( 'site_name' ) ); ?></span>
			</a>
			<nav class="text-sm hidden md:block">
				<?php kjs_render_primary_nav( 'desktop' ); ?>
			</nav>
			<button type="button" class="md:hidden p-2 rounded-xl text-burgundy hover:bg-burgundy-soft transition-colors" aria-label="<?php echo esc_attr__( 'Mở menu', 'korean-jujube-story' ); ?>" onclick="toggleInnerMobileMenu()">
				<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
			</button>
		</div>
		<div id="kjs-inner-mobile-menu" class="hidden md:hidden border-t border-champagne/30 px-4 pt-3 pb-5 bg-cream-light">
			<?php kjs_render_primary_nav( 'inner-mobile' ); ?>
		</div>
	</header>
	<script>
	function toggleInnerMobileMenu(){
		var el=document.getElementById('kjs-inner-mobile-menu');
		if(el){el.classList.toggle('hidden');}
	}
	</script>
<?php endif; ?>
