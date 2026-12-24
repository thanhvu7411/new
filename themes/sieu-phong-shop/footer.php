<?php
/**
 * Footer.
 *
 * @package Sieu_Phong_Shop
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="footer-dark" id="lien-he"><div class="container">
	<div class="contact-strip">
		<div><h3>Showroom Cửa Hàng</h3><p><?php echo esc_html( sps_get_option( 'showroom' ) ); ?></p></div>
		<div><h3>Trụ Sở Chính</h3><p><?php echo esc_html( sps_get_option( 'office' ) ); ?></p></div>
		<div><h3>Chi Nhánh Đà Nẵng</h3><p><?php echo esc_html( sps_get_option( 'branch' ) ); ?></p></div>
		<div><h3>Hotline 24/7</h3><p><?php echo esc_html( sps_get_option( 'footer_hotline' ) ); ?></p></div>
		<div><h3>Email</h3><p><a href="mailto:<?php echo esc_attr( sps_get_option( 'email' ) ); ?>"><?php echo esc_html( sps_get_option( 'email' ) ); ?></a></p></div>
	</div>
	<div class="consult" id="bao-gia">
		<div>
			<h2><?php echo esc_html( sps_home( 'consult_title', 'Liên Hệ Tư Vấn' ) ); ?></h2>
			<p><?php echo esc_html( sps_home( 'consult_text' ) ); ?></p>
		</div>
		<div class="consult-form"><?php echo sps_render_quote_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
	</div>
	<div class="footer-links">
		<div><h3>THÔNG TIN</h3><ul>
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a></li>
			<li><a href="<?php echo esc_url( sps_shop_url() ); ?>">Cửa hàng</a></li>
			<li><a href="<?php echo esc_url( sps_page_url( 'lien-he' ) ); ?>">Liên hệ</a></li>
		</ul></div>
		<div><h3>THỎA THUẬN &amp; CHÍNH SÁCH</h3><ul>
			<li><a href="<?php echo esc_url( home_url( '/chinh-sach-bao-mat/' ) ); ?>">Chính Sách Bảo Mật</a></li>
			<li><a href="<?php echo esc_url( home_url( '/hoan-tien-tra-hang/' ) ); ?>">Chính sách đổi trả hàng</a></li>
		</ul></div>
		<div><h3>KHÁM PHÁ</h3><ul>
			<li><a href="<?php echo esc_url( sps_shop_url() ); ?>">Hàng mới về</a></li>
			<li><a href="<?php echo esc_url( sps_term_url( 'may-bom-pccc' ) ); ?>">Sản phẩm PCCC</a></li>
			<li><a href="<?php echo esc_url( sps_term_url( 'may-bom-dan-dung' ) ); ?>">Sản phẩm dân dụng</a></li>
			<li><a href="<?php echo esc_url( sps_term_url( 'may-bom-nong-nghiep' ) ); ?>">Sản phẩm cho Nông nghiệp</a></li>
		</ul></div>
		<div><h3>CHĂM SÓC KHÁCH HÀNG</h3><ul>
			<li><a href="<?php echo esc_url( home_url( '/#bao-gia' ) ); ?>">Liên hệ với chúng tôi</a></li>
			<li>Cam kết bán hàng chính hãng</li>
			<li>Giá cả cạnh tranh</li>
			<li>Giao hàng chuyên nghiệp</li>
			<li>Bảo hành chu đáo</li>
		</ul></div>
	</div>
	<div class="footer-bottom">
		<div class="socials">
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'facebook' ) ) ); ?>" aria-label="Facebook"><?php echo sps_icon( 'share-nodes' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'instagram' ) ) ); ?>" aria-label="Instagram"><?php echo sps_icon( 'camera' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<span>P</span><span>X</span><span>YouTube</span><span>in</span>
		</div>
		<span><?php echo esc_html( sps_get_option( 'license' ) ); ?></span>
		<span>
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'privacy_url' ) ) ); ?>"><?php echo esc_html( sps_get_option( 'privacy_label' ) ); ?></a>
			&nbsp;
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'terms_url' ) ) ); ?>"><?php echo esc_html( sps_get_option( 'terms_label' ) ); ?></a>
		</span>
	</div>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
