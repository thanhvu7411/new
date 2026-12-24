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
		'facebook'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M14.2 8.4V6.7c0-.8.2-1.2 1.3-1.2H17V2.2h-2.4C11.4 2.2 10 4 10 6.8v1.6H7.6V12H10v9.8h4.2V12h2.8l.4-3.6h-3.2z"/></svg>',
		'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M8.2 2.5h7.6A5.7 5.7 0 0 1 21.5 8.2v7.6a5.7 5.7 0 0 1-5.7 5.7H8.2A5.7 5.7 0 0 1 2.5 15.8V8.2A5.7 5.7 0 0 1 8.2 2.5zm0 2.1A3.6 3.6 0 0 0 4.6 8.2v7.6a3.6 3.6 0 0 0 3.6 3.6h7.6a3.6 3.6 0 0 0 3.6-3.6V8.2a3.6 3.6 0 0 0-3.6-3.6H8.2zm8.55 1.55a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5zM12 7.15A4.85 4.85 0 1 1 7.15 12 4.85 4.85 0 0 1 12 7.15zm0 2.1A2.75 2.75 0 1 0 14.75 12 2.75 2.75 0 0 0 12 9.25z"/></svg>',
		'pinterest' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12.1 2.2A9.8 9.8 0 0 0 8.4 21c-.1-.8-.2-2 0-2.9l1.3-5.4s-.3-.7-.3-1.6c0-1.5.9-2.7 2-2.7 1 0 1.4.7 1.4 1.6 0 1-.6 2.5-1 3.8-.3 1.2.6 2.1 1.7 2.1 2.1 0 3.5-2.6 3.5-5.8 0-2.4-1.6-4.2-4.6-4.2-3.3 0-5.4 2.5-5.4 5.2 0 1 .3 1.7.8 2.2.2.2.2.3.2.6l-.3 1c-.1.3-.3.4-.6.3-1.8-.7-2.6-2.8-2.6-5 0-3.7 3.1-8.2 9.3-8.2 5 0 8.2 3.6 8.2 7.5 0 5.1-2.8 8.9-7 8.9-1.4 0-2.7-.8-3.2-1.6l-.9 3.4c-.3 1.2-1.1 2.6-1.6 3.5A9.8 9.8 0 1 0 12.1 2.2z"/></svg>',
		'x'         => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M17.6 3h3.1l-6.8 7.8L22 21h-6.2l-4.9-6.4L5.4 21H2.3l7.3-8.3L2 3h6.4l4.4 5.8L17.6 3zm-1.1 16.2h1.7L7.6 4.7H5.8l10.7 14.5z"/></svg>',
		'threads'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M16.7 11.2c-.2-2.6-1.7-4.1-4.2-4.2-1.5-.1-2.8.6-3.6 1.8l1.7 1c.5-.7 1.1-1 2-1 1.3.1 2.1.9 2.2 2.3-.7-.2-1.5-.4-2.3-.4-2.5 0-4.2 1.3-4.2 3.4 0 2 1.6 3.3 3.9 3.3 1.8 0 3.1-.8 3.7-2.1.4.9.7 2 .7 3.1h2c0-1.9-.6-3.5-1.9-4.8zm-4.5 3.9c-1 0-1.8-.6-1.8-1.3 0-.9.8-1.5 2-1.5.7 0 1.3.1 1.9.4-.2 1.4-1.1 2.4-2.1 2.4zM12 3.4c3.5 0 5.9 1.5 7.1 4.1l1.8-.9C19.4 3.4 16.3 1.5 12 1.5 6.3 1.5 2.8 5.6 2.8 12S6.3 22.5 12 22.5c4.5 0 7.4-2.2 8.7-5.7l-1.9-.7c-1 2.6-3.2 4.3-6.8 4.3-4.6 0-7.3-3.3-7.3-8.4S7.4 3.4 12 3.4z"/></svg>',
		'youtube'   => '<svg class="social-youtube" viewBox="0 0 46 30" aria-hidden="true"><text x="23" y="13" text-anchor="middle" fill="currentColor" font-family="Bricolage Grotesque, Arial, sans-serif" font-size="13" font-weight="800">You</text><text x="23" y="27" text-anchor="middle" fill="currentColor" font-family="Bricolage Grotesque, Arial, sans-serif" font-size="13" font-weight="800">Tube</text></svg>',
		'linkedin'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6.7 9.2H3.8V21h2.9V9.2zM5.2 3.4A1.8 1.8 0 1 0 5.2 7a1.8 1.8 0 0 0 0-3.6zM20.2 13.6c0-3-1.6-4.9-4.6-4.9-1.6 0-2.7.8-3.2 1.8V9.2H9.6c0 .8 0 11.8 0 11.8h2.9v-6.6c0-.4 0-.8.1-1.1.3-.8.9-1.6 2.1-1.6 1.5 0 2.1 1.2 2.1 2.8V21h2.9v-7.4z"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
};
?>
<footer class="footer-dark" id="lien-he"><div class="container">
	<div class="contact-strip">
		<div class="contact-item">
			<span class="contact-ico"><?php echo sps_icon( 'location-dot' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div><h3>Showroom Cửa Hàng</h3><p><?php echo $sps_footer_lines( (string) sps_get_option( 'showroom' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p></div>
		</div>
		<div class="contact-item">
			<span class="contact-ico"><?php echo sps_icon( 'location-dot' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div><h3>Trụ Sở Chính</h3><p><?php echo $sps_footer_lines( (string) sps_get_option( 'office' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p></div>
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
			<li><a href="<?php echo esc_url( sps_shop_url() ); ?>">Cửa hàng</a></li>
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
		<span><?php echo esc_html( sps_get_option( 'license' ) ); ?></span>
		<span class="footer-legal">
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'privacy_url' ) ) ); ?>"><?php echo esc_html( sps_get_option( 'privacy_label' ) ); ?></a>
			<a href="<?php echo esc_url( sps_link( sps_get_option( 'terms_url' ) ) ); ?>"><?php echo esc_html( sps_get_option( 'terms_label' ) ); ?></a>
		</span>
	</div>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
