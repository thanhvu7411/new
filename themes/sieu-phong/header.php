<?php
/**
 * Header.
 *
 * @package Sieu_Phong
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
	<div class="header-container">
		<a class="logo-wedge" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( sp_logo_url() ); ?>" alt="<?php echo esc_attr( sp_get_option( 'brand_name' ) ); ?>">
			<span>
				<small><?php echo esc_html( sp_get_option( 'brand_small' ) ); ?></small>
				<b><?php echo esc_html( sp_get_option( 'brand_name' ) ); ?></b>
			</span>
		</a>
		<div class="header-right">
			<div class="topbar-row"><span class="slogan"><?php echo esc_html( sp_get_option( 'slogan' ) ); ?></span></div>
			<div class="nav-row">
				<button class="menu-toggle" type="button" aria-label="<?php echo esc_attr__( 'Mở menu', 'sieu-phong' ); ?>" aria-expanded="false"><?php echo sp_icon( 'bars' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				<nav class="nav" aria-label="<?php echo esc_attr__( 'Menu chính', 'sieu-phong' ); ?>">
					<?php
					if ( has_nav_menu( 'primary' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'container'      => false,
								'menu_class'     => 'sp-menu',
								'fallback_cb'    => false,
								'depth'          => 2,
							)
						);
					} else {
						echo '<ul class="sp-menu">';
						foreach ( sp_fallback_primary_links() as $link ) {
							printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( $link['url'] ), esc_html( $link['label'] ) );
						}
						echo '</ul>';
					}
					?>
				</nav>
				<a class="quote-link" href="<?php echo esc_url( sp_home_link( sp_get_option( 'quote_url' ) ) ); ?>"><?php echo esc_html( sp_get_option( 'quote_label' ) ); ?> <?php echo sp_icon( 'arrow-up', 'sp-icon-ne' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		</div>
		<div class="hotline-box">
			<span class="ph"><img src="https://sieuphong.exproweb.com/wp-content/uploads/2026/12/gioi-thieu-icon-002-energy-icons-phone-call-20-bold.svg" alt=""></span>
			<span>
				<small><?php echo esc_html( sp_get_option( 'hotline_label' ) ); ?></small>
				<strong><?php echo esc_html( sp_get_option( 'hotline_1' ) ); ?></strong>
				<?php if ( sp_get_option( 'hotline_2' ) ) : ?>
					<strong><?php echo esc_html( sp_get_option( 'hotline_2' ) ); ?></strong>
				<?php endif; ?>
			</span>
		</div>
	</div>
</header>
