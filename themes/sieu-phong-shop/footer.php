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
		'facebook'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg>',
		'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M8 3h8a5 5 0 0 1 5 5v8a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8a5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3H8zm9.2 1.3a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2zM12 8.2A3.8 3.8 0 1 1 8.2 12 3.8 3.8 0 0 1 12 8.2zm0 2A1.8 1.8 0 1 0 13.8 12 1.8 1.8 0 0 0 12 10.2z"/></svg>',
		'pinterest' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 3a9 9 0 0 0-3.3 17.4c-.1-.7-.2-1.9 0-2.7l1.2-5s-.3-.6-.3-1.5c0-1.4.8-2.5 1.9-2.5.9 0 1.3.7 1.3 1.5 0 .9-.6 2.3-.9 3.5-.3 1.1.5 1.9 1.6 1.9 1.9 0 3.2-2.4 3.2-5.3 0-2.2-1.5-3.8-4.2-3.8-3.1 0-5 2.3-5 4.8 0 .9.3 1.5.7 2 .2.2.2.3.1.6l-.2.9c-.1.3-.3.4-.6.3-1.7-.7-2.5-2.6-2.5-4.7 0-3.5 3-7.7 8.8-7.7 4.7 0 7.8 3.4 7.8 7 0 4.8-2.7 8.4-6.6 8.4-1.3 0-2.6-.7-3-1.5l-.8 3.2c-.3 1.1-1 2.4-1.5 3.2A9 9 0 1 0 12 3z"/></svg>',
		'x'         => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M14.7 10.3 21.2 3h-1.8l-5.5 6.2L9.4 3H3.5l6.9 9.8L3.5 21h1.8l6-6.8 4.8 6.8h5.9l-7.3-10.7zm-2.1 2.4-.7-1L6.2 4.3h2.4l4.5 6.3.7 1 5.9 8.2h-2.4l-4.7-6.5z"/></svg>',
		'threads'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M16.3 11.3c-.1-2.4-1.5-3.8-3.8-3.9-1.4-.1-2.6.5-3.3 1.6l1.5.9c.4-.6 1-.9 1.8-.9 1.2.1 1.9.8 2 2.1-.6-.2-1.3-.4-2.1-.4-2.3 0-3.8 1.2-3.8 3.1 0 1.8 1.5 3 3.5 3 1.6 0 2.8-.7 3.4-1.9.4.8.6 1.8.6 2.8h1.8c0-1.7-.5-3.2-1.6-4.4zm-4.1 3.6c-.9 0-1.6-.5-1.6-1.2 0-.8.7-1.3 1.8-1.3.6 0 1.2.1 1.7.3-.2 1.3-1 2.2-1.9 2.2zM12 4.2c3.2 0 5.4 1.4 6.5 3.8l1.6-.8C18.6 4.1 15.8 2.4 12 2.4 6.6 2.4 3.4 6.2 3.4 12S6.6 21.6 12 21.6c4.1 0 6.8-2 8-5.2l-1.7-.6c-.9 2.4-2.9 3.9-6.3 3.9-4.2 0-6.7-3-6.7-7.7S7.8 4.2 12 4.2z"/></svg>',
		'youtube'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M22 12.2s0-3.2-.4-4.6c-.2-.9-.9-1.6-1.8-1.8C18.2 5.4 12 5.4 12 5.4s-6.2 0-7.8.4c-.9.2-1.6.9-1.8 1.8C2 9 2 12.2 2 12.2s0 3.2.4 4.6c.2.9.9 1.6 1.8 1.8 1.6.4 7.8.4 7.8.4s6.2 0 7.8-.4c.9-.2 1.6-.9 1.8-1.8.4-1.4.4-4.6.4-4.6zM10 15.2V9.2l5.2 3-5.2 3z"/></svg>',
		'linkedin'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6.5 9H4v11h2.5V9zM5.2 4A1.6 1.6 0 1 0 5.2 7.2 1.6 1.6 0 0 0 5.2 4zM20 13.3c0-2.7-1.4-4.5-4.1-4.5-1.5 0-2.5.7-3 1.6V9H10.5c0 .7 0 11 0 11H13v-6.1c0-.3 0-.7.1-1 .3-.7.9-1.5 2-1.5 1.4 0 2 1.1 2 2.6V20H20v-6.7z"/></svg>',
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
			<a href="#" aria-label="Pinterest"><?php echo $sps_social_icon( 'pinterest' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a href="#" aria-label="X"><?php echo $sps_social_icon( 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a href="#" aria-label="Threads"><?php echo $sps_social_icon( 'threads' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a href="#" aria-label="YouTube"><?php echo $sps_social_icon( 'youtube' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a href="#" aria-label="LinkedIn"><?php echo $sps_social_icon( 'linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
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
