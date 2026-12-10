<?php
/**
 * Desktop footer — 4 cột; menu footer ở cột cuối; copyright căn giữa.
 *
 * @package Korean_Jujube_Story
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$intro        = kjs_get_option( 'intro' );
$company_name = kjs_get_option( 'company_name' );
$tax_id       = kjs_get_option( 'tax_id' );
$address      = kjs_get_option( 'address' );
$email        = kjs_get_option( 'email' );
$hotline      = kjs_get_option( 'hotline' );
$hotline_tel  = kjs_hotline_tel();
$website      = kjs_get_option( 'website' );
$footer_logo  = kjs_get_footer_logo_url( 'medium' );

$show_brand_col   = $footer_logo || $intro || kjs_footer_has_social();
$show_legal_col   = $company_name || $tax_id || $address;
$show_contact_col = $website || $email || $hotline || kjs_show_moit_badge();
$show_menu_col    = has_nav_menu( 'footer' );
$has_grid         = $show_brand_col || $show_legal_col || $show_contact_col || $show_menu_col;
?>
    <footer id="footer" class="bg-burgundy-dark text-cream-light border-t-4 border-champagne mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <?php if ( $has_grid ) : ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                <?php if ( $show_brand_col ) : ?>
                <div class="space-y-4">
                    <?php if ( $footer_logo ) : ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center">
                        <?php get_template_part( 'template-parts/brand', 'mark', array( 'size_class' => 'h-14 w-auto max-w-[220px]', 'variant' => 'footer' ) ); ?>
                    </a>
                    <?php endif; ?>
                    <?php if ( $intro ) : ?>
                    <p class="text-sm text-cream/85 leading-relaxed">
                        <?php echo esc_html( $intro ); ?>
                    </p>
                    <?php endif; ?>
                    <?php kjs_render_footer_social(); ?>
                </div>
                <?php endif; ?>

                <?php if ( $show_legal_col ) : ?>
                <div class="space-y-3">
                    <h4 class="font-serif font-bold text-base text-champagne-light uppercase tracking-wider">
                        <?php echo esc_html__( 'Nhập khẩu và phân phối', 'korean-jujube-story' ); ?>
                    </h4>
                    <?php if ( $company_name ) : ?>
                    <p class="font-bold text-white text-sm">
                        <?php echo esc_html( $company_name ); ?>
                    </p>
                    <?php endif; ?>
                    <ul class="space-y-2 text-sm text-cream/85">
                        <?php if ( $tax_id ) : ?>
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="building" class="w-4 h-4 text-champagne-light shrink-0 mt-0.5"></i>
                            <span><?php echo esc_html__( 'MST:', 'korean-jujube-story' ); ?> <strong class="text-white"><?php echo esc_html( $tax_id ); ?></strong></span>
                        </li>
                        <?php endif; ?>
                        <?php if ( $address ) : ?>
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="map-pin" class="w-4 h-4 text-champagne-light shrink-0 mt-0.5"></i>
                            <span><?php echo esc_html( $address ); ?></span>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <?php if ( $show_contact_col ) : ?>
                <div class="space-y-3">
                    <h4 class="font-serif font-bold text-base text-champagne-light uppercase tracking-wider">
                        <?php echo esc_html__( 'Thông tin liên hệ', 'korean-jujube-story' ); ?>
                    </h4>
                    <ul class="space-y-2 text-sm text-cream/85">
                        <?php if ( $website ) : ?>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="globe" class="w-4 h-4 text-champagne-light shrink-0"></i>
                            <a href="<?php echo esc_url( $website ); ?>" target="_blank" rel="noopener noreferrer" class="hover:text-champagne-light transition-colors break-all"><?php echo esc_html( $website ); ?></a>
                        </li>
                        <?php endif; ?>
                        <?php if ( $email ) : ?>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="mail" class="w-4 h-4 text-champagne-light shrink-0"></i>
                            <a href="mailto:<?php echo esc_attr( $email ); ?>" class="hover:text-champagne-light transition-colors break-all"><?php echo esc_html( $email ); ?></a>
                        </li>
                        <?php endif; ?>
                        <?php if ( $hotline ) : ?>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="phone-call" class="w-4 h-4 text-champagne-light shrink-0"></i>
                            <a href="tel:<?php echo esc_attr( $hotline_tel ); ?>" class="font-bold text-white hover:text-champagne-light transition-colors"><?php echo esc_html( $hotline ); ?></a>
                        </li>
                        <?php endif; ?>
                    </ul>

                    <?php if ( kjs_show_moit_badge() ) : ?>
                    <div class="pt-2">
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
                </div>
                <?php endif; ?>

                <?php if ( $show_menu_col ) : ?>
                <div class="space-y-3">
                    <h4 class="font-serif font-bold text-base text-champagne-light uppercase tracking-wider">
                        <?php echo esc_html__( 'Liên kết', 'korean-jujube-story' ); ?>
                    </h4>
                    <?php kjs_render_footer_nav( 'kjs-footer-nav kjs-footer-nav--column space-y-2 text-sm text-cream/85' ); ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="mt-10 pt-6 border-t border-white/15 text-center text-xs text-cream/75">
                <?php echo esc_html( kjs_footer_copyright_line() ); ?>
            </div>
        </div>
    </footer>