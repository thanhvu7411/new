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
                    <!-- Custom Brand Emblem SVG -->
                    <div class="w-12 h-12 rounded-full bg-cream border-2 border-burgundy/20 flex items-center justify-center shadow-sm group-hover:border-champagne transition-colors overflow-hidden relative">
                        <svg viewBox="0 0 64 64" class="w-10 h-10">
                            <circle cx="32" cy="32" r="30" fill="#FFFDF9"/>
                            <!-- Branch & Leaves -->
                            <path d="M16 24 Q32 14 48 22" stroke="#2E5A36" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <path d="M24 20 C20 12, 12 14, 15 21 C18 23, 22 22, 24 20 Z" fill="#2E5A36"/>
                            <path d="M40 19 C44 11, 52 13, 49 20 C46 22, 42 21, 40 19 Z" fill="#3B7345"/>
                            <!-- Two Plump Jujubes -->
                            <ellipse cx="26" cy="38" rx="9" ry="12" transform="rotate(-12 26 38)" fill="#7B1E26"/>
                            <ellipse cx="24" cy="35" rx="2.5" ry="5" transform="rotate(-12 24 35)" fill="#A8323C" opacity="0.7"/>
                            <ellipse cx="39" cy="40" rx="8.5" ry="11.5" transform="rotate(14 39 40)" fill="#94242E"/>
                            <ellipse cx="37" cy="37" rx="2.2" ry="4.5" transform="rotate(14 37 37)" fill="#C24651" opacity="0.7"/>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-serif font-extrabold text-lg sm:text-xl tracking-wide text-burgundy leading-none">
                            KOREAN JUJUBE STORY
                        </span>
                        <span class="hidden md:inline-block text-xs text-stone-600 mt-1.5 pl-3 border-l-2 border-champagne font-medium">
                            Từ vùng trồng Hàn Quốc đến sản phẩm hoàn chỉnh tại Việt Nam
                        </span>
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
                    <a href="#b2b-section" class="hidden xl:inline-flex items-center gap-1.5 text-xs font-semibold text-burgundy bg-burgundy-soft px-3 py-1.5 rounded-full border border-burgundy/15 hover:bg-burgundy hover:text-white transition-colors">
                        <i data-lucide="handshake" class="w-3.5 h-3.5"></i>
                        <span>Đối tác B2B</span>
                    </a>

                    <!-- Cart Button -->
                    <button onclick="toggleCart(true)" class="relative flex items-center gap-2 px-3.5 py-2 rounded-full bg-cream hover:bg-cream-dark border border-champagne/40 text-stone-800 transition-all group" aria-label="Giỏ hàng">
                        <i data-lucide="shopping-bag" class="w-4 h-4 text-burgundy group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium hidden sm:inline">Giỏ hàng</span>
                        <span id="cart-badge" class="inline-flex items-center justify-center w-5 h-5 text-[11px] font-bold text-white bg-burgundy rounded-full">0</span>
                    </button>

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
                <ul class="flex items-center justify-center gap-10 h-11 text-sm font-medium tracking-wide">
                    <li>
                        <a href="#" class="flex items-center gap-1.5 text-champagne-light font-semibold py-2 border-b-2 border-champagne">
                            <i data-lucide="home" class="w-3.5 h-3.5"></i> Trang chủ
                        </a>
                    </li>
                    <li><a href="#core-values" class="hover:text-champagne-light transition-colors py-2">Về chúng tôi</a></li>
                    <li><a href="#journey" class="hover:text-champagne-light transition-colors py-2">Hành trình & Chất lượng</a></li>
                    <li><a href="#products" class="hover:text-champagne-light transition-colors py-2">Sản phẩm</a></li>
                    <li><a href="#certifications" class="hover:text-champagne-light transition-colors py-2">Chứng nhận & Truy xuất</a></li>
                    <li><a href="#b2b-section" class="hover:text-champagne-light transition-colors py-2">Hợp tác B2B</a></li>
                    <li><a href="#footer" class="hover:text-champagne-light transition-colors py-2">Liên hệ</a></li>
                </ul>
            </div>
        </nav>

        <!-- Mobile Dropdown Navigation -->
        <div id="mobile-menu" class="hidden lg:hidden bg-cream-light border-t border-champagne/30 px-4 pt-3 pb-5 space-y-2 shadow-lg">
            <div class="pb-2">
                <input type="text" onkeyup="filterProductsBySearch(this.value)" placeholder="Tìm kiếm sản phẩm..." 
                       class="w-full px-4 py-2 text-sm bg-cream border border-champagne/40 rounded-xl focus:outline-none focus:border-burgundy">
            </div>
            <a href="#" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg font-semibold text-burgundy bg-burgundy-soft">Trang chủ</a>
            <a href="#core-values" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-stone-700 hover:bg-cream">Về chúng tôi</a>
            <a href="#journey" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-stone-700 hover:bg-cream">Hành trình & Chất lượng</a>
            <a href="#products" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-stone-700 hover:bg-cream">Sản phẩm</a>
            <a href="#certifications" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-stone-700 hover:bg-cream">Chứng nhận & Truy xuất</a>
            <a href="#b2b-section" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-stone-700 hover:bg-cream">Hợp tác B2B</a>
            <a href="#footer" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-stone-700 hover:bg-cream">Liên hệ</a>
        </div>
    </header>