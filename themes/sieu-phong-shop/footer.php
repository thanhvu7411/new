<?php
/**
 * Footer.
 *
 * @package Sieu_Phong_Shop
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sps_footer_lines = static function ( string $text ): string {
	$text = trim( $text );
	$pos  = strpos( $text, ',' );
	if ( false === $pos ) {
		return esc_html( $text );
	}
	return esc_html( substr( $text, 0, $pos + 1 ) ) . '<br>' . esc_html( ltrim( substr( $text, $pos + 1 ) ) );
};

$sps_social_icon = static function ( string $name ): string {
	$icons = array(
		'facebook'  => 'facebook-f',
		'instagram' => 'instagram',
		'pinterest' => 'pinterest-p',
		'x'         => 'x-twitter',
		'threads'   => 'threads',
		'youtube'   => 'youtube',
		'linkedin'  => 'linkedin-in',
	);
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<i class="fa-brands fa-' . esc_attr( $icons[ $name ] ) . '" aria-hidden="true"></i>';
};
?>
<footer class="footer-dark" id="lien-he"><div class="container">
	<div class="contact-strip">
		<div class="contact-item">
			<span class="contact-ico"><?php echo sps_icon( 'location-dot' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div><h3>Trụ Sở Chính</h3><p><?php echo $sps_footer_lines( (string) sps_get_option( 'office' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p></div>
		</div>
		<div class="contact-item">
			<span class="contact-ico"><?php echo sps_icon( 'location-dot' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div><h3>Showroom Cửa Hàng</h3><p><?php echo $sps_footer_lines( (string) sps_get_option( 'showroom' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p></div>
		</div>
		<div class="contact-item">
			<span class="contact-ico"><?php echo sps_icon( 'location-dot' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div><h3>Chi Nhánh Đà Nẵng</h3><p><?php echo $sps_footer_lines( (string) sps_get_option( 'branch' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p></div>
		</div>
		<div class="contact-item">
			<span class="contact-ico"><?php echo sps_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div><h3>Hotline 24/7</h3><p class="contact-strong"><a href="<?php echo esc_url( sps_tel_href( (string) sps_get_option( 'footer_hotline' ) ) ); ?>"><?php echo esc_html( sps_get_option( 'footer_hotline' ) ); ?></a></p></div>
		</div>
		<div class="contact-item">
			<span class="contact-ico"><?php echo sps_icon( 'envelope' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div><h3>Email</h3><p><a href="mailto:<?php echo esc_attr( sps_get_option( 'email' ) ); ?>"><?php echo esc_html( sps_get_option( 'email' ) ); ?></a></p></div>
		</div>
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
			<li><a href="<?php echo esc_url( sps_page_url( 'gioi-thieu' ) ); ?>">Giới thiệu</a></li>
			<li><a href="<?php echo esc_url( sps_shop_url() ); ?>">Sản phẩm</a></li>
			<li><a href="<?php echo esc_url( sps_page_url( 'lien-he' ) ); ?>">Liên hệ</a></li>
			<li><a href="<?php echo esc_url( sps_page_url( 'lien-he' ) ); ?>">Câu hỏi thường gặp</a></li>
		</ul></div>
		<div><h3>THỎA THUẬN &amp; CHÍNH SÁCH</h3><ul>
			<li>Hướng Dẫn Thanh Toán</li>
			<li>Chính Sách Giao Nhận</li>
			<li>Hướng Dẫn Mua Hàng Online</li>
			<li>Dịch Vụ Lắp Đặt Và Vận Chuyển</li>
			<li>Chính Sách Bảo Hành - Bảo Trì</li>
			<li><a href="<?php echo esc_url( home_url( '/chinh-sach-bao-mat/' ) ); ?>">Chính Sách Bảo Mật</a></li>
		</ul></div>
		<div><h3>KHÁM PHÁ</h3><ul>
			<li><a href="<?php echo esc_url( sps_shop_url() ); ?>">Hàng mới về</a></li>
			<li><a href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', sps_shop_url() ) ); ?>">Sản phẩm bán chạy nhất</a></li>
			<li><a href="<?php echo esc_url( sps_shop_url() ); ?>">Khuyến mãi</a></li>
			<li><a href="<?php echo esc_url( sps_term_url( 'may-bom-pccc' ) ); ?>">Sản phẩm Pccc</a></li>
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
	<div class="footer-social">
		<div class="socials">
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'facebook' ) ) ); ?>" aria-label="Facebook"><?php echo $sps_social_icon( 'facebook' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'instagram' ) ) ); ?>" aria-label="Instagram"><?php echo $sps_social_icon( 'instagram' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'pinterest' ) ) ); ?>" aria-label="Pinterest"><?php echo $sps_social_icon( 'pinterest' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'x' ) ) ); ?>" aria-label="X"><?php echo $sps_social_icon( 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'threads' ) ) ); ?>" aria-label="Threads"><?php echo $sps_social_icon( 'threads' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'youtube' ) ) ); ?>" aria-label="YouTube"><?php echo $sps_social_icon( 'youtube' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'linkedin' ) ) ); ?>" aria-label="LinkedIn"><?php echo $sps_social_icon( 'linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		</div>
		<button class="back-top" type="button" data-sps-top aria-label="Lên đầu trang"><?php echo sps_icon( 'arrow-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</div>
	<div class="footer-bottom">
		<span class="footer-license">
			<?php
			$moit_id  = absint( sps_get_option( 'moit_logo_id' ) );
			$moit_url = $moit_id ? wp_get_attachment_image_url( $moit_id, 'medium' ) : '';
			?>
			<?php if ( $moit_url ) : ?>
				<span class="moit-logo"><img src="<?php echo esc_url( $moit_url ); ?>" alt="Đã thông báo Bộ Công Thương"></span>
			<?php endif; ?>
			<span><?php echo esc_html( sps_get_option( 'license' ) ); ?></span>
		</span>
		<span class="footer-legal">
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'privacy_url' ) ) ); ?>"><?php echo esc_html( sps_get_option( 'privacy_label' ) ); ?></a>
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'terms_url' ) ) ); ?>"><?php echo esc_html( sps_get_option( 'terms_label' ) ); ?></a>
		</span>
	</div>
</div></footer>
<?php
$float_phone = sps_get_option( 'hotline_1' );
$float_zalo  = sps_zalo_href();
?>
<div class="sps-float" aria-label="Liên hệ nhanh">
	<?php if ( $float_phone ) : ?>
		<a class="sps-float-phone" href="<?php echo esc_url( sps_tel_href( $float_phone ) ); ?>" aria-label="<?php echo esc_attr( 'Hotline ' . $float_phone ); ?>"><?php echo sps_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
	<?php endif; ?>
	<a class="sps-float-quote" href="#bao-gia" aria-label="Yêu cầu báo giá"><?php echo sps_icon( 'file-lines' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
	<?php if ( $float_zalo ) : ?>
		<a class="sps-float-zalo" href="<?php echo esc_url( $float_zalo ); ?>" target="_blank" rel="noopener" aria-label="Zalo"><img src="<?php echo esc_url( SPS_THEME_URI . '/assets/images/zalo.svg' ); ?>" alt="" width="48" height="48"></a>
	<?php endif; ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
