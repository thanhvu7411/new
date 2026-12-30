<?php
/**
 * Footer.
 *
 * @package Sieu_Phong
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$zalo_lines = preg_split( '/\r\n|\r|\n/', sp_get_option( 'zalo_list' ) );
?>
<footer class="footer-blue" id="lien-he"><div class="container">
	<h2><?php echo esc_html( sp_get_option( 'company_name' ) ); ?></h2>
	<div class="footer-grid">
		<div>
			<h3><?php echo esc_html__( 'Về Chúng Tôi', 'sieu-phong' ); ?></h3>
			<?php
			if ( has_nav_menu( 'footer_about' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer_about',
						'container'      => false,
						'depth'          => 1,
					)
				);
			} else {
				echo '<ul><li><a href="' . esc_url( sp_page_url( 'gioi-thieu' ) ) . '">Giới thiệu</a></li><li><a href="' . esc_url( sp_page_url( 'san-pham' ) ) . '">Sản phẩm</a></li><li><a href="' . esc_url( sp_page_url( 'du-an' ) ) . '">Dự án</a></li><li><a href="' . esc_url( sp_page_url( 'tin-tuc' ) ) . '">Tin tức</a></li></ul>';
			}
			?>
		</div>
		<div>
			<h3><?php echo esc_html__( 'Sản Phẩm', 'sieu-phong' ); ?></h3>
			<?php
			if ( has_nav_menu( 'footer_products' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer_products',
						'container'      => false,
						'depth'          => 1,
					)
				);
			} else {
				echo '<ul>';
				echo '<li><a href="' . esc_url( function_exists( 'sp_product_service_url' ) ? sp_product_service_url( 1 ) : sp_page_url( 'san-pham' ) ) . '">Máy bơm nước gia đình &amp; nhà phố</a></li>';
				echo '<li><a href="' . esc_url( function_exists( 'sp_product_service_url' ) ? sp_product_service_url( 2 ) : sp_page_url( 'san-pham' ) ) . '">Máy bơm nước biệt thự &amp; khách sạn</a></li>';
				echo '<li><a href="' . esc_url( function_exists( 'sp_product_service_url' ) ? sp_product_service_url( 3 ) : sp_page_url( 'san-pham' ) ) . '">Máy bơm nước nông nghiệp</a></li>';
				echo '<li><a href="' . esc_url( function_exists( 'sp_product_service_url' ) ? sp_product_service_url( 4 ) : sp_page_url( 'san-pham' ) ) . '">Máy bơm nước công nghiệp &amp; PCCC</a></li>';
				echo '</ul>';
			}
			?>
		</div>
		<div>
			<h3><?php echo esc_html__( 'Liên Hệ', 'sieu-phong' ); ?></h3>
			<?php if ( sp_get_option( 'address_office' ) ) : ?><p><?php echo esc_html( sp_get_option( 'address_office' ) ); ?></p><?php endif; ?>
			<?php if ( sp_get_option( 'address_showroom' ) ) : ?><p><?php echo esc_html( sp_get_option( 'address_showroom' ) ); ?></p><?php endif; ?>
			<?php if ( sp_get_option( 'address_branch' ) ) : ?><p><?php echo esc_html( sp_get_option( 'address_branch' ) ); ?></p><?php endif; ?>
			<?php if ( sp_get_option( 'footer_hotline' ) ) : ?><p>Hotline: <strong><?php echo esc_html( sp_get_option( 'footer_hotline' ) ); ?></strong></p><?php endif; ?>
			<?php if ( sp_get_option( 'email' ) ) : ?><p>Email: <a href="mailto:<?php echo esc_attr( sp_get_option( 'email' ) ); ?>"><?php echo esc_html( sp_get_option( 'email' ) ); ?></a></p><?php endif; ?>
		</div>
		<div>
			<h3><?php echo esc_html__( 'HOTLINE | ZALO', 'sieu-phong' ); ?></h3>
			<ul>
				<?php foreach ( $zalo_lines as $line ) : ?>
					<?php $line = trim( (string) $line ); ?>
					<?php if ( '' !== $line ) : ?>
						<li><?php echo esc_html( $line ); ?></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
	<div class="footer-bottom">
		<span><?php echo esc_html( sp_get_option( 'copyright' ) ); ?></span>
		<span>
			<a href="<?php echo esc_url( sp_home_link( sp_get_option( 'privacy_url' ) ) ); ?>"><?php echo esc_html( sp_get_option( 'privacy_label' ) ); ?></a>
			&nbsp;
			<a href="<?php echo esc_url( sp_home_link( sp_get_option( 'terms_url' ) ) ); ?>"><?php echo esc_html( sp_get_option( 'terms_label' ) ); ?></a>
		</span>
	</div>
</div></footer>
<?php sp_render_float_contacts(); ?>
<?php wp_footer(); ?>
</body>
</html>
