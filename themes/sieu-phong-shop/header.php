<?php
/**
 * Header. Markup matches the Siêu Phong corporate theme.
 *
 * @package Sieu_Phong_Shop
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$logo = sps_logo_url();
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
			<?php if ( $logo ) : ?>
				<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( sps_get_option( 'brand_name' ) ); ?>">
			<?php endif; ?>
			<span>
				<small><?php echo esc_html( sps_get_option( 'brand_small' ) ); ?></small>
				<b><?php echo esc_html( sps_get_option( 'brand_name' ) ); ?></b>
			</span>
		</a>
		<div class="header-right">
			<div class="topbar-row"><span class="slogan"><?php echo esc_html( sps_get_option( 'slogan' ) ); ?></span></div>
			<div class="nav-row">
				<button class="menu-toggle" type="button" aria-label="<?php echo esc_attr__( 'Mở menu', 'sieu-phong-shop' ); ?>" aria-expanded="false"><?php echo sps_icon( 'bars' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				<nav class="nav" aria-label="<?php echo esc_attr__( 'Menu chính', 'sieu-phong-shop' ); ?>">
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
						printf( '<li><a href="%s">Trang Chủ</a></li>', esc_url( home_url( '/' ) ) );
						printf( '<li><a href="%s">Sản Phẩm</a></li>', esc_url( sps_shop_url() ) );
						echo '<li><a href="' . esc_url( home_url( '/#thuong-hieu' ) ) . '">Thương Hiệu</a></li>';
						echo '<li><a href="' . esc_url( home_url( '/#tin-tuc' ) ) . '">Tin Tức</a></li>';
						echo '<li><a href="' . esc_url( home_url( '/#lien-he' ) ) . '">Liên Hệ</a></li>';
						echo '</ul>';
					}
					?>
				</nav>
				<a class="quote-link" href="<?php echo esc_url( sps_link( sps_get_option( 'quote_url' ) ) ); ?>"><?php echo esc_html( sps_get_option( 'quote_label' ) ); ?> <?php echo sps_icon( 'arrow-up', 'sp-icon-ne' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		</div>
		<div class="hotline-box">
			<span class="ph"><?php echo sps_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span>
				<small><?php echo esc_html( sps_get_option( 'hotline_label' ) ); ?></small>
				<strong><?php echo esc_html( sps_get_option( 'hotline_1' ) ); ?></strong>
				<?php if ( sps_get_option( 'hotline_2' ) ) : ?>
					<strong><?php echo esc_html( sps_get_option( 'hotline_2' ) ); ?></strong>
				<?php endif; ?>
			</span>
		</div>
	</div>
</header>
