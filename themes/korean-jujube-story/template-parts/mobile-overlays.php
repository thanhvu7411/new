<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<div id="mobile-drawer" class="absolute inset-0 z-50 hidden">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-xs" onclick="toggleDrawer(false)"></div>
            <div class="relative w-72 h-full bg-cream-light shadow-2xl border-r border-champagne/40 flex flex-col justify-between p-5">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-champagne/30 gap-2">
                        <div class="min-w-0">
                            <div class="font-serif font-extrabold text-sm text-burgundy truncate"><?php echo esc_html( kjs_get_option( 'site_name' ) ); ?></div>
                            <?php if ( kjs_get_option( 'tagline' ) ) : ?>
                            <div class="text-[10px] text-forest font-semibold line-clamp-2"><?php echo esc_html( kjs_get_option( 'tagline' ) ); ?></div>
                            <?php endif; ?>
                        </div>
                        <button onclick="toggleDrawer(false)" class="p-1.5 rounded-lg bg-cream text-stone-600 shrink-0">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div class="mt-4 text-sm font-medium">
                        <?php kjs_render_primary_nav( 'drawer' ); ?>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-burgundy text-white text-xs space-y-1.5">
                    <div class="text-[10px] uppercase tracking-wider text-champagne-light font-bold"><?php echo esc_html__( 'Hotline tư vấn trực tiếp', 'korean-jujube-story' ); ?></div>
                    <?php if ( kjs_get_option( 'hotline' ) ) : ?>
                    <a href="tel:<?php echo esc_attr( kjs_hotline_tel() ); ?>" class="font-bold text-base block"><?php echo esc_html( kjs_get_option( 'hotline' ) ); ?></a>
                    <?php endif; ?>
                    <?php if ( kjs_get_option( 'company_name' ) ) : ?>
                    <div class="text-[10px] text-cream/80"><?php echo esc_html( kjs_get_option( 'company_name' ) ); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- =================================================================
             BOTTOM SHEET MODALS (Document Viewer, B2B Form, Cart, Video)
        ================================================================== -->
        <!-- 1. Document Viewer Bottom Sheet -->
        <div id="doc-sheet" class="absolute inset-0 z-50 hidden flex flex-col justify-end">
            <div class="absolute inset-0 bg-black/55 backdrop-blur-xs" onclick="closeSheet('doc-sheet')"></div>
            <div class="relative bg-cream-light rounded-t-3xl p-5 max-h-[82%] overflow-y-auto shadow-2xl border-t-2 border-champagne z-10 space-y-4">
                <div class="w-10 h-1 bg-stone-300 rounded-full mx-auto"></div>
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-forest bg-forest-light px-2.5 py-0.5 rounded-full">Bản sao đối chiếu</span>
                        <h3 id="doc-sheet-title" class="font-serif font-bold text-lg text-burgundy mt-1.5">Tên hồ sơ</h3>
                    </div>
                    <button onclick="closeSheet('doc-sheet')" class="p-1.5 rounded-full bg-cream text-stone-600">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
                <div id="doc-sheet-content" class="space-y-3 text-xs"></div>
                <button onclick="closeSheet('doc-sheet')" class="w-full py-3 rounded-full bg-burgundy text-white font-semibold text-xs">Đóng</button>
            </div>
        </div>

        <!-- 2. B2B Registration Bottom Sheet -->
        <div id="b2b-sheet" class="absolute inset-0 z-50 hidden flex flex-col justify-end">
            <div class="absolute inset-0 bg-black/55 backdrop-blur-xs" onclick="closeSheet('b2b-sheet')"></div>
            <div class="relative bg-cream-light rounded-t-3xl p-5 max-h-[88%] overflow-y-auto shadow-2xl border-t-2 border-champagne z-10 space-y-4">
                <div class="w-10 h-1 bg-stone-300 rounded-full mx-auto"></div>
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-burgundy">Hợp tác B2B · 2N VINA</span>
                        <h3 id="b2b-sheet-title" class="font-serif font-bold text-lg text-burgundy mt-0.5">Đăng ký làm đại lý</h3>
                    </div>
                    <button onclick="closeSheet('b2b-sheet')" class="p-1.5 rounded-full bg-cream text-stone-600">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
                <p class="text-xs text-stone-600 mb-3">Nhấn tiếp tục để mở form hợp tác B2B (lamda-extra).</p>
                <button type="button" onclick="closeSheet('b2b-sheet'); if(typeof openB2BModal==='function'){openB2BModal(document.getElementById('b2b-sheet-title')?.textContent||'Đăng ký làm đại lý');}" class="w-full py-3 rounded-full bg-burgundy text-white text-sm font-semibold">Mở form đăng ký</button>
            </div>
        </div>

        <!-- 3. Cart Bottom Sheet -->
        <div id="cart-sheet" class="absolute inset-0 z-50 hidden flex flex-col justify-end">
            <div class="absolute inset-0 bg-black/55 backdrop-blur-xs" onclick="closeSheet('cart-sheet')"></div>
            <div class="relative bg-cream-light rounded-t-3xl p-5 max-h-[82%] flex flex-col shadow-2xl border-t-2 border-champagne z-10">
                <div class="w-10 h-1 bg-stone-300 rounded-full mx-auto mb-3"></div>
                <div class="flex items-center justify-between pb-3 border-b border-champagne/30">
                    <h3 class="font-serif font-bold text-lg text-burgundy">Giỏ hàng của bạn</h3>
                    <button onclick="closeSheet('cart-sheet')" class="p-1.5 rounded-full bg-cream text-stone-600">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
                <div id="mobile-cart-items" class="flex-1 overflow-y-auto py-3 space-y-3 no-scrollbar">
                    <?php
                    if ( function_exists( 'kjs_get_cart_panel_html' ) ) {
                            echo kjs_get_cart_panel_html( 'mobile' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    }
                    ?>
                </div>
                <div class="pt-3 border-t border-champagne/30 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-stone-600 font-medium"><?php echo esc_html__( 'Tổng thanh toán:', 'korean-jujube-story' ); ?></span>
                        <span id="mobile-cart-total" class="font-serif font-extrabold text-lg text-burgundy"><?php echo function_exists( 'kjs_get_cart_total_html' ) ? wp_kses_post( kjs_get_cart_total_html() ) : '0đ'; ?></span>
                    </div>
                    <button type="button" onclick="completeMobileOrder()" class="w-full py-3.5 rounded-full bg-burgundy text-white font-semibold text-xs shadow-lg">
                        <?php echo esc_html__( 'Tiến hành thanh toán', 'korean-jujube-story' ); ?>
                    </button>
                </div>
            </div>
        </div>

        <!-- 4. Video Preview Sheet -->
        <div id="video-sheet" class="absolute inset-0 z-50 hidden flex flex-col justify-center p-4">
            <div class="absolute inset-0 bg-black/80 backdrop-blur-xs" onclick="closeSheet('video-sheet')"></div>
            <div class="relative bg-stone-900 rounded-3xl overflow-hidden border border-champagne/50 z-10 text-white">
                <div class="px-4 py-3 bg-burgundy flex items-center justify-between gap-3">
                    <span id="video-sheet-title" class="text-xs font-semibold line-clamp-1"><?php echo esc_html( (string) kjs_home( 'certs_video_title' ) ); ?></span>
                    <button type="button" onclick="closeSheet('video-sheet')" aria-label="<?php echo esc_attr__( 'Đóng', 'korean-jujube-story' ); ?>"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                <div class="relative aspect-video bg-black">
                    <iframe
                        id="video-sheet-frame"
                        class="absolute inset-0 w-full h-full hidden"
                        title="<?php echo esc_attr( (string) kjs_home( 'certs_video_title' ) ); ?>"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        hidden
                    ></iframe>
                    <div id="video-sheet-placeholder" class="absolute inset-0 z-[1] flex flex-col items-center justify-center p-6 text-center text-cream">
                        <i data-lucide="video-off" class="w-8 h-8 text-champagne-light mb-3"></i>
                        <p class="text-sm font-semibold m-0"><?php echo esc_html__( 'Chưa có link video', 'korean-jujube-story' ); ?></p>
                        <p class="text-xs text-cream/80 mt-2 mb-0 leading-relaxed"><?php echo esc_html__( 'Thêm YouTube URL trong editor trang chủ → Chứng nhận & truy xuất.', 'korean-jujube-story' ); ?></p>
                    </div>
                </div>
            </div>
        </div>
