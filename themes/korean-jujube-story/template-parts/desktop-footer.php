<?php
/**
 * Desktop footer — dữ liệu từ Giao diện KJS.
 *
 * @package Korean_Jujube_Story
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$site_name    = kjs_get_option( 'site_name' );
$intro        = kjs_get_option( 'intro' );
$company_name = kjs_get_option( 'company_name' );
$tax_id       = kjs_get_option( 'tax_id' );
$address      = kjs_get_option( 'address' );
$email        = kjs_get_option( 'email' );
$hotline      = kjs_get_option( 'hotline' );
$hotline_tel  = kjs_hotline_tel();
$website      = kjs_get_option( 'website' );
$initials     = function_exists( 'mb_substr' )
	? mb_strtoupper( mb_substr( preg_replace( '/\s+/', '', $site_name ), 0, 3 ) )
	: strtoupper( substr( preg_replace( '/\s+/', '', $site_name ), 0, 3 ) );
?>
    <footer id="footer" class="bg-burgundy-dark text-cream-light border-t-4 border-champagne mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">

                <div class="lg:col-span-4 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-cream-light flex items-center justify-center shrink-0 overflow-hidden">
                            <?php
                            $logo = kjs_get_logo_url( 'thumbnail' );
                            if ( $logo ) :
                                ?>
                                <img src="<?php echo esc_url( $logo ); ?>" alt="" class="w-full h-full object-contain p-1">
                            <?php else : ?>
                                <span class="font-serif font-extrabold text-burgundy text-base"><?php echo esc_html( $initials ?: 'KJS' ); ?></span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="font-serif font-extrabold text-lg tracking-wide text-white leading-tight">
                                <?php echo esc_html( $site_name ); ?>
                            </div>
                            <div class="text-[11px] text-champagne-light tracking-wider uppercase">
                                Authentic Korean Orchard
                            </div>
                        </div>
                    </div>
                    <?php if ( $intro ) : ?>
                    <p class="text-sm text-cream/85 leading-relaxed">
                        <?php echo esc_html( $intro ); ?>
                    </p>
                    <?php endif; ?>
                </div>

                <div class="lg:col-span-4 space-y-3">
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
                            <span>MST: <strong class="text-white"><?php echo esc_html( $tax_id ); ?></strong></span>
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

                <div class="lg:col-span-4 space-y-3">
                    <h4 class="font-serif font-bold text-base text-champagne-light uppercase tracking-wider">
                        <?php echo esc_html__( 'Thông tin liên hệ', 'korean-jujube-story' ); ?>
                    </h4>
                    <ul class="space-y-2 text-sm text-cream/85">
                        <?php if ( $website ) : ?>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="globe" class="w-4 h-4 text-champagne-light shrink-0"></i>
                            <a href="<?php echo esc_url( $website ); ?>" target="_blank" rel="noopener noreferrer" class="hover:text-champagne-light transition-colors"><?php echo esc_html( $website ); ?></a>
                        </li>
                        <?php endif; ?>
                        <?php if ( $email ) : ?>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="mail" class="w-4 h-4 text-champagne-light shrink-0"></i>
                            <a href="mailto:<?php echo esc_attr( $email ); ?>" class="hover:text-champagne-light transition-colors"><?php echo esc_html( $email ); ?></a>
                        </li>
                        <?php endif; ?>
                        <?php if ( $hotline ) : ?>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="phone-call" class="w-4 h-4 text-champagne-light shrink-0"></i>
                            <a href="tel:<?php echo esc_attr( $hotline_tel ); ?>" class="font-bold text-white hover:text-champagne-light transition-colors"><?php echo esc_html( $hotline ); ?></a>
                        </li>
                        <?php endif; ?>
                    </ul>

                    <div class="pt-2">
                        <div class="inline-flex items-center gap-3 px-4 py-2 rounded-xl bg-white text-stone-900 shadow-md border border-champagne">
                            <div class="w-8 h-8 rounded-full bg-red-600 text-white flex items-center justify-center shrink-0">
                                <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                            </div>
                            <div class="leading-tight">
                                <div class="text-[10px] font-extrabold text-blue-900 uppercase">ĐÃ ĐĂNG KÝ VỚI</div>
                                <div class="text-xs font-black text-red-700 uppercase">BỘ CÔNG THƯƠNG</div>
                                <div class="text-[9px] font-semibold text-stone-500">ONLINE.GOV.VN</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-cream/75">
                <div class="flex flex-wrap justify-center sm:justify-start gap-x-5 gap-y-2 items-center">
                    <?php if ( has_nav_menu( 'footer' ) ) : ?>
                        <?php kjs_render_footer_nav(); ?>
                    <?php else : ?>
                        <button type="button" onclick="openPolicyModal('Chính sách mua hàng')" class="hover:text-champagne-light transition-colors">Chính sách mua hàng</button>
                        <span>|</span>
                        <button type="button" onclick="openPolicyModal('Chính sách đổi trả')" class="hover:text-champagne-light transition-colors">Chính sách đổi trả</button>
                        <span>|</span>
                        <button type="button" onclick="openPolicyModal('Chính sách bảo mật')" class="hover:text-champagne-light transition-colors">Chính sách bảo mật</button>
                        <span>|</span>
                        <button type="button" onclick="openPolicyModal('Điều khoản sử dụng')" class="hover:text-champagne-light transition-colors">Điều khoản sử dụng</button>
                    <?php endif; ?>
                </div>
                <div>
                    © <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $site_name ); ?><?php echo $company_name ? ' — ' . esc_html( $company_name ) : ''; ?>. All rights reserved.
                </div>
            </div>
        </div>
    </footer>
