<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
    <!-- 1. Slide-over Shopping Cart -->
    <div id="cart-drawer" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-xs" onclick="toggleCart(false)"></div>
        <div class="absolute right-0 top-0 bottom-0 w-full max-w-md bg-cream-light shadow-2xl flex flex-col justify-between border-l border-champagne/40">
            <!-- Cart Header -->
            <div class="p-5 bg-burgundy text-white flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="shopping-bag" class="w-5 h-5 text-champagne-light"></i>
                    <h3 class="font-serif font-bold text-lg">Giỏ hàng của bạn</h3>
                </div>
                <button onclick="toggleCart(false)" class="p-1.5 rounded-lg hover:bg-white/15 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Cart Items List (WooCommerce) -->
            <div id="cart-items-container" class="flex-1 overflow-y-auto p-5 space-y-4">
                <?php
                if ( function_exists( 'kjs_get_cart_panel_html' ) ) {
                        echo kjs_get_cart_panel_html( 'desktop' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                }
                ?>
            </div>

            <!-- Cart Footer -->
            <div class="p-5 bg-white border-t border-champagne/30 space-y-4">
                <div class="flex items-center justify-between text-base">
                    <span class="text-stone-600 font-medium"><?php echo esc_html__( 'Tạm tính:', 'korean-jujube-story' ); ?></span>
                    <span id="cart-total" class="font-serif font-extrabold text-xl text-burgundy"><?php echo function_exists( 'kjs_get_cart_total_html' ) ? wp_kses_post( kjs_get_cart_total_html() ) : '0đ'; ?></span>
                </div>
                <p class="text-[11px] text-stone-500 flex items-center gap-1.5">
                    <i data-lucide="shield-check" class="w-4 h-4 text-forest shrink-0"></i>
                    <?php echo esc_html__( 'Sản phẩm kèm tem truy xuất lô hàng & hỗ trợ xuất hóa đơn VAT.', 'korean-jujube-story' ); ?>
                </p>
                <button type="button" onclick="checkoutOrder()" class="w-full py-3.5 rounded-full bg-burgundy hover:bg-burgundy-dark text-white font-semibold text-sm shadow-lg transition-all">
                    <?php echo esc_html__( 'Tiến hành thanh toán', 'korean-jujube-story' ); ?>
                </button>
            </div>
        </div>
    </div>

    <!-- 2. Original Certification Document Viewer Modal -->
    <div id="doc-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-xs" onclick="closeDocModal()"></div>
        <div class="relative bg-cream-light rounded-3xl max-w-3xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border-2 border-champagne p-6 sm:p-8 z-10">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-champagne/30">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-forest bg-forest-light px-3 py-1 rounded-full">Bản sao chứng từ đối chiếu</span>
                    <h3 id="doc-modal-title" class="font-serif font-bold text-2xl text-burgundy mt-2">Tiêu đề hồ sơ</h3>
                </div>
                <button onclick="closeDocModal()" class="p-2 rounded-full bg-cream hover:bg-burgundy hover:text-white text-stone-600 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div id="doc-modal-body" class="py-5 space-y-4">
                <!-- Dynamic official document preview card -->
            </div>

            <div class="pt-4 border-t border-champagne/30 flex flex-wrap items-center justify-between gap-3">
                <span class="text-xs text-stone-500">Đơn vị lưu trữ: Công ty TNHH TM DV 2N VINA</span>
                <button onclick="closeDocModal()" class="px-6 py-2.5 rounded-full bg-burgundy text-white text-sm font-semibold hover:bg-burgundy-dark transition-colors">
                    Đóng cửa sổ
                </button>
            </div>
        </div>
    </div>

    <div id="video-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-xs" onclick="closeVideoModal()"></div>
        <div class="relative bg-stone-900 rounded-3xl max-w-3xl w-full overflow-hidden shadow-2xl border border-champagne/40 z-10">
            <div class="flex items-center justify-between px-5 py-3.5 bg-burgundy text-white gap-3">
                <span id="video-modal-title" class="text-sm font-semibold">Tư liệu vùng trồng táo đỏ Boeun, Hàn Quốc — Korean Jujube Story</span>
                <button type="button" onclick="closeVideoModal()" class="p-1.5 rounded-lg hover:bg-white/15 shrink-0">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="p-4 sm:p-5">
                <div class="aspect-video rounded-2xl overflow-hidden relative border border-white/15 bg-black">
                    <iframe
                        id="video-modal-frame"
                        class="absolute inset-0 w-full h-full hidden"
                        src=""
                        title="YouTube video"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen
                        hidden
                    ></iframe>
                    <div id="video-modal-placeholder" class="absolute inset-0 z-[1] flex flex-col items-center justify-center p-6 text-center text-cream">
                        <div class="w-16 h-16 rounded-full bg-burgundy/90 border-2 border-champagne flex items-center justify-center mb-3">
                            <i data-lucide="film" class="w-7 h-7 text-champagne-light"></i>
                        </div>
                        <h4 class="font-serif text-xl sm:text-2xl font-bold text-white m-0">Chưa có video YouTube</h4>
                        <p class="text-xs sm:text-sm text-cream/90 max-w-md mt-2 mb-0">
                            Thêm URL YouTube trong editor trang Sản phẩm để phát tại đây.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

