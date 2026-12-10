<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_logo  = kjs_get_footer_logo_url( 'medium' );
$intro        = kjs_get_option( 'intro' );
$company_name = kjs_get_option( 'company_name' );
$tax_id       = kjs_get_option( 'tax_id' );
$address      = kjs_get_option( 'address' );
$show_legal   = $company_name || $tax_id || $address;
$show_contact = kjs_get_option( 'hotline' ) || kjs_get_option( 'email' ) || kjs_get_option( 'website' );
?>
            <footer id="sec-footer" class="mt-6 bg-burgundy-dark text-cream-light border-t-4 border-champagne px-5 pt-8 pb-10 space-y-5">
                <?php if ( $footer_logo ) : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex">
                    <?php get_template_part( 'template-parts/brand', 'mark', array( 'size_class' => 'h-12 w-auto max-w-[200px]', 'variant' => 'footer' ) ); ?>
                </a>
                <?php endif; ?>

                <?php if ( $intro ) : ?>
                <p class="text-xs text-cream/90 leading-relaxed<?php echo ( $footer_logo || kjs_footer_has_social() ) ? ' border-t border-white/15 pt-4' : ''; ?>"><?php echo esc_html( $intro ); ?></p>
                <?php endif; ?>

                <?php if ( kjs_footer_has_social() ) : ?>
                <div class="<?php echo $intro ? '' : 'border-t border-white/15 pt-4'; ?>">
                    <?php kjs_render_footer_social(); ?>
                </div>
                <?php endif; ?>

                <?php if ( $show_legal ) : ?>
                <div class="space-y-2 text-xs text-cream/90 border-t border-white/15 pt-4">
                    <div class="font-bold text-champagne-light uppercase tracking-wider text-[11px]"><?php echo esc_html__( 'Nhập khẩu & Phân phối', 'korean-jujube-story' ); ?></div>
                    <?php if ( $company_name ) : ?>
                    <div class="font-bold text-white"><?php echo esc_html( $company_name ); ?></div>
                    <?php endif; ?>
                    <?php if ( $tax_id ) : ?>
                    <div><?php echo esc_html__( 'MST:', 'korean-jujube-story' ); ?> <strong class="text-white"><?php echo esc_html( $tax_id ); ?></strong></div>
                    <?php endif; ?>
                    <?php if ( $address ) : ?>
                    <div class="flex items-start gap-2">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-champagne-light shrink-0 mt-0.5"></i>
                        <span><?php echo esc_html( $address ); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <?php if ( $show_contact ) : ?>
                <div class="space-y-2 text-xs text-cream/90 border-t border-white/15 pt-4">
                    <div class="font-bold text-champagne-light uppercase tracking-wider text-[11px]"><?php echo esc_html__( 'Thông tin liên hệ', 'korean-jujube-story' ); ?></div>
                    <?php if ( kjs_get_option( 'hotline' ) ) : ?>
                    <div class="flex items-center gap-2">
                        <i data-lucide="phone-call" class="w-3.5 h-3.5 text-champagne-light shrink-0"></i>
                        <a href="tel:<?php echo esc_attr( kjs_hotline_tel() ); ?>" class="font-bold text-white"><?php echo esc_html( kjs_get_option( 'hotline' ) ); ?></a>
                    </div>
                    <?php endif; ?>
                    <?php if ( kjs_get_option( 'email' ) ) : ?>
                    <div class="flex items-center gap-2">
                        <i data-lucide="mail" class="w-3.5 h-3.5 text-champagne-light shrink-0"></i>
                        <a href="mailto:<?php echo esc_attr( kjs_get_option( 'email' ) ); ?>" class="text-white break-all"><?php echo esc_html( kjs_get_option( 'email' ) ); ?></a>
                    </div>
                    <?php endif; ?>
                    <?php if ( kjs_get_option( 'website' ) ) : ?>
                    <div class="flex items-center gap-2">
                        <i data-lucide="globe" class="w-3.5 h-3.5 text-champagne-light shrink-0"></i>
                        <a href="<?php echo esc_url( kjs_get_option( 'website' ) ); ?>" class="text-white break-all" target="_blank" rel="noopener noreferrer"><?php echo esc_html( preg_replace( '#^https?://#', '', kjs_get_option( 'website' ) ) ); ?></a>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <?php if ( has_nav_menu( 'footer' ) ) : ?>
                <div class="text-xs text-cream/80 border-t border-white/10 pt-3">
                    <?php kjs_render_footer_nav( 'kjs-footer-nav kjs-footer-nav--column space-y-2' ); ?>
                </div>
                <?php endif; ?>

                <?php if ( kjs_show_moit_badge() ) : ?>
                <div class="pt-1 border-t border-white/10">
                    <img
                        src="<?php echo esc_url( kjs_moit_mark_url() ); ?>"
                        alt="<?php echo esc_attr__( 'Đã đăng ký với Bộ Công Thương', 'korean-jujube-story' ); ?>"
                        width="200"
                        height="auto"
                        class="kjs-moit-mark max-w-full"
                        style="width:200px;height:auto"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
                <?php endif; ?>

                <div class="text-[10px] text-cream/65 pt-3 border-t border-white/10 text-center">
                    <?php echo esc_html( kjs_footer_copyright_line() ); ?>
                </div>
            </footer>