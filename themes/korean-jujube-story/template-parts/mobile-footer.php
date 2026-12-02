<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
            <!-- =============================================================
                 8. MOBILE FOOTER (Đầy đủ thông tin pháp nhân 2N VINA)
            ============================================================== -->
            <footer id="sec-footer" class="mt-6 bg-burgundy-dark text-cream-light border-t-4 border-champagne px-5 pt-8 pb-10 space-y-5">
                <div class="flex items-center gap-3">
                    <?php get_template_part( 'template-parts/brand', 'mark', array( 'size_class' => 'w-10 h-10', 'svg_class' => 'w-8 h-8', 'variant' => 'mobile' ) ); ?>
                    <div>
                        <div class="font-serif font-extrabold text-sm text-white"><?php echo esc_html( kjs_get_option( 'site_name' ) ); ?></div>
                        <?php if ( kjs_get_option( 'tagline' ) ) : ?>
                        <div class="text-[10px] text-champagne-light"><?php echo esc_html( kjs_get_option( 'tagline' ) ); ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="space-y-2 text-xs text-cream/90 border-t border-white/15 pt-4">
                    <div class="font-bold text-champagne-light uppercase tracking-wider text-[11px]"><?php echo esc_html__( 'Nhập khẩu & Phân phối', 'korean-jujube-story' ); ?></div>
                    <?php if ( kjs_get_option( 'company_name' ) ) : ?>
                    <div class="font-bold text-white"><?php echo esc_html( kjs_get_option( 'company_name' ) ); ?></div>
                    <?php endif; ?>
                    <?php if ( kjs_get_option( 'tax_id' ) ) : ?>
                    <div>MST: <strong class="text-white"><?php echo esc_html( kjs_get_option( 'tax_id' ) ); ?></strong></div>
                    <?php endif; ?>
                    <?php if ( kjs_get_option( 'address' ) ) : ?>
                    <div class="flex items-start gap-2">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-champagne-light shrink-0 mt-0.5"></i>
                        <span><?php echo esc_html( kjs_get_option( 'address' ) ); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ( kjs_get_option( 'hotline' ) ) : ?>
                    <div class="flex items-center gap-2">
                        <i data-lucide="phone-call" class="w-3.5 h-3.5 text-champagne-light shrink-0"></i>
                        <a href="tel:<?php echo esc_attr( kjs_hotline_tel() ); ?>" class="font-bold text-white">Hotline: <?php echo esc_html( kjs_get_option( 'hotline' ) ); ?></a>
                    </div>
                    <?php endif; ?>
                    <?php if ( kjs_get_option( 'email' ) ) : ?>
                    <div class="flex items-center gap-2">
                        <i data-lucide="mail" class="w-3.5 h-3.5 text-champagne-light shrink-0"></i>
                        <a href="mailto:<?php echo esc_attr( kjs_get_option( 'email' ) ); ?>" class="text-white"><?php echo esc_html( kjs_get_option( 'email' ) ); ?></a>
                    </div>
                    <?php endif; ?>
                    <?php if ( kjs_get_option( 'website' ) ) : ?>
                    <div class="flex items-center gap-2">
                        <i data-lucide="globe" class="w-3.5 h-3.5 text-champagne-light shrink-0"></i>
                        <a href="<?php echo esc_url( kjs_get_option( 'website' ) ); ?>" class="text-white" target="_blank" rel="noopener noreferrer"><?php echo esc_html( preg_replace( '#^https?://#', '', kjs_get_option( 'website' ) ) ); ?></a>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if ( has_nav_menu( 'footer' ) ) : ?>
                <div class="text-xs text-cream/80 border-t border-white/10 pt-3">
                    <?php kjs_render_footer_nav(); ?>
                </div>
                <?php endif; ?>

                <div class="pt-1">
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-white text-stone-900 shadow-sm">
                        <div class="w-7 h-7 rounded-full bg-red-600 text-white flex items-center justify-center shrink-0">
                            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        </div>
                        <div class="leading-tight">
                            <div class="text-[9px] font-extrabold text-blue-900">ĐÃ ĐĂNG KÝ VỚI</div>
                            <div class="text-[11px] font-black text-red-700">BỘ CÔNG THƯƠNG</div>
                        </div>
                    </div>
                </div>

                <div class="text-[10px] text-cream/65 pt-3 border-t border-white/10">
                    © <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( kjs_get_option( 'site_name' ) ); ?><?php echo kjs_get_option( 'company_name' ) ? ' — ' . esc_html( kjs_get_option( 'company_name' ) ) : ''; ?>.
                </div>
            </footer>
