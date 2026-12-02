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
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="font-serif font-extrabold text-burgundy text-lg tracking-wide">
				<?php bloginfo( 'name' ); ?>
			</a>
			<nav class="text-sm">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		</div>
	</header>
<?php endif; ?>
