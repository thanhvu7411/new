<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
        <div id="mobile-toast" class="absolute top-20 left-4 right-4 z-50 pointer-events-none flex justify-center"></div>
        <header class="sticky top-0 z-30 bg-cream-light/95 backdrop-blur-md border-b border-champagne/30 px-3.5 h-14 flex items-center justify-between shrink-0">
            <!-- Left: Hamburger Menu Button -->
            <button onclick="toggleDrawer(true)" class="w-10 h-10 rounded-xl flex items-center justify-center text-burgundy hover:bg-burgundy-soft active:scale-95 transition-all" aria-label="Mở menu">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>

            <!-- Center: Brand Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2 max-w-[58%]">
                <?php get_template_part( 'template-parts/brand', 'mark', array( 'size_class' => 'w-8 h-8', 'svg_class' => 'w-6 h-6', 'variant' => 'mobile' ) ); ?>
                <div class="text-left leading-none min-w-0">
                    <span class="font-serif font-extrabold text-[12px] tracking-tight text-burgundy block truncate"><?php echo esc_html( kjs_get_option( 'site_name' ) ); ?></span>
                    <?php if ( kjs_get_option( 'tagline' ) ) : ?>
                    <span class="text-[9px] font-medium text-champagne-dark block mt-0.5 truncate"><?php echo esc_html( kjs_get_option( 'tagline' ) ); ?></span>
                    <?php endif; ?>
                </div>
            </a>

            <!-- Right: Search & Cart with Badge -->
            <div class="flex items-center gap-1">
                <button onclick="toggleSearchBar()" class="w-9 h-9 rounded-xl flex items-center justify-center text-stone-700 hover:bg-cream active:scale-95 transition-all" aria-label="Tìm kiếm">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </button>
                <?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
                <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="relative w-10 h-10 rounded-xl flex items-center justify-center text-burgundy hover:bg-burgundy-soft active:scale-95 transition-all" aria-label="<?php echo esc_attr__( 'Giỏ hàng', 'korean-jujube-story' ); ?>">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    <span id="mobile-cart-badge" class="absolute top-1.5 right-1 min-w-[16px] h-4 px-1 rounded-full bg-burgundy text-white text-[10px] font-bold flex items-center justify-center shadow-xs"><?php echo esc_html( (string) ( function_exists( 'kjs_wc_cart_count' ) ? kjs_wc_cart_count() : 0 ) ); ?></span>
                </a>
                <?php else : ?>
                <button onclick="openSheet('cart-sheet')" class="relative w-10 h-10 rounded-xl flex items-center justify-center text-burgundy hover:bg-burgundy-soft active:scale-95 transition-all" aria-label="Giỏ hàng">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    <span id="mobile-cart-badge" class="absolute top-1.5 right-1 min-w-[16px] h-4 px-1 rounded-full bg-burgundy text-white text-[10px] font-bold flex items-center justify-center shadow-xs">0</span>
                </button>
                <?php endif; ?>
            </div>
        </header>
        <!-- Expandable Quick Search Bar -->
        <div id="mobile-search-bar" class="hidden bg-cream-light border-b border-champagne/30 px-4 py-2.5 shrink-0">
            <div class="relative">
                <input type="text" id="mobile-search-input" onkeyup="handleMobileSearch(this.value)" placeholder="Tìm táo đỏ Boeun, hộp quà 1kg..." 
                       class="w-full pl-9 pr-8 py-2 text-xs bg-white border border-champagne/40 rounded-xl focus:outline-none focus:border-burgundy">
                <i data-lucide="search" class="w-3.5 h-3.5 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <button onclick="toggleSearchBar()" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-burgundy">
                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </div>


