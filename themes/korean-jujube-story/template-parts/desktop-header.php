<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- =====================================================================
         1. HEADER & NAVIGATION (Tinh gọn, cao cấp)
    ====================================================================== -->
    <header class="sticky top-0 z-40 bg-cream-light/95 backdrop-blur-md border-b border-champagne/25 shadow-sm">
        <!-- Top Brand Bar -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo & Slogan -->
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-3.5 group">
                    <?php get_template_part( 'template-parts/brand', 'mark', array( 'size_class' => 'w-12 h-12', 'svg_class' => 'w-10 h-10', 'variant' => 'desktop' ) ); ?>
                    <div class="flex flex-col">
                        <span class="font-serif font-extrabold text-lg sm:text-xl tracking-wide text-burgundy leading-none">
                            <?php echo esc_html( kjs_get_option( 'site_name' ) ); ?>
                        </span>
                        <?php if ( kjs_get_option( 'tagline' ) ) : ?>
                        <span class="hidden md:inline-block text-xs text-stone-600 mt-1.5 pl-3 border-l-2 border-champagne font-medium">
                            <?php echo esc_html( kjs_get_option( 'tagline' ) ); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </a>

                <!-- Utility Icons (Search & Cart) + Mobile Menu Button -->
                <div class="flex items-center gap-2 sm:gap-4">
                    <!-- Search Toggle -->
                    <div class="relative hidden sm:block">
                        <input type="text" id="quick-search" onkeyup="filterProductsBySearch(this.value)" placeholder="Tìm táo đỏ, hộp quà..." 
                               class="w-44 lg:w-56 pl-9 pr-3 py-1.5 text-sm bg-cream border border-champagne/40 rounded-full focus:outline-none focus:border-burgundy focus:ring-1 focus:ring-burgundy transition-all placeholder:text-stone-400">
                        <i data-lucide="search" class="w-4 h-4 text-stone-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    </div>

                    <!-- B2B Quick Badge -->
                    <a href="<?php echo esc_url( home_url( '/#b2b-section' ) ); ?>" class="hidden xl:inline-flex items-center gap-1.5 text-xs font-semibold text-burgundy bg-burgundy-soft px-3 py-1.5 rounded-full border border-burgundy/15 hover:bg-burgundy hover:text-white transition-colors">
                        <i data-lucide="handshake" class="w-3.5 h-3.5"></i>
                        <span>Đối tác B2B</span>
                    </a>

                    <!-- Cart Button (WooCommerce) -->
                    <?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
                    <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="relative flex items-center gap-2 px-3.5 py-2 rounded-full bg-cream hover:bg-cream-dark border border-champagne/40 text-stone-800 transition-all group" aria-label="<?php echo esc_attr__( 'Giỏ hàng', 'korean-jujube-story' ); ?>">
                        <i data-lucide="shopping-bag" class="w-4 h-4 text-burgundy group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium hidden sm:inline"><?php echo esc_html__( 'Giỏ hàng', 'korean-jujube-story' ); ?></span>
                        <span id="cart-badge" class="inline-flex items-center justify-center w-5 h-5 text-[11px] font-bold text-white bg-burgundy rounded-full"><?php echo esc_html( (string) ( function_exists( 'kjs_wc_cart_count' ) ? kjs_wc_cart_count() : 0 ) ); ?></span>
                    </a>
                    <?php else : ?>
                    <button onclick="toggleCart(true)" class="relative flex items-center gap-2 px-3.5 py-2 rounded-full bg-cream hover:bg-cream-dark border border-champagne/40 text-stone-800 transition-all group" aria-label="Giỏ hàng">
                        <i data-lucide="shopping-bag" class="w-4 h-4 text-burgundy group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium hidden sm:inline">Giỏ hàng</span>
                        <span id="cart-badge" class="inline-flex items-center justify-center w-5 h-5 text-[11px] font-bold text-white bg-burgundy rounded-full">0</span>
                    </button>
                    <?php endif; ?>

                    <!-- Mobile Hamburger -->
                    <button onclick="toggleMobileMenu()" class="lg:hidden p-2 rounded-xl text-burgundy hover:bg-burgundy-soft transition-colors" aria-label="Mở menu">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Primary Navigation Bar (Desktop) -->
        <nav class="hidden lg:block bg-burgundy text-cream-light border-t border-burgundy-dark">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <?php kjs_render_primary_nav( 'desktop' ); ?>
            </div>
        </nav>

        <!-- Mobile Dropdown Navigation -->
        <div id="mobile-menu" class="hidden lg:hidden bg-cream-light border-t border-champagne/30 px-4 pt-3 pb-5 space-y-2 shadow-lg">
            <div class="pb-2">
                <input type="text" onkeyup="filterProductsBySearch(this.value)" placeholder="Tìm kiếm sản phẩm..." 
                       class="w-full px-4 py-2 text-sm bg-cream border border-champagne/40 rounded-xl focus:outline-none focus:border-burgundy">
            </div>
            <?php kjs_render_primary_nav( 'mobile' ); ?>
        </div>
    </header>