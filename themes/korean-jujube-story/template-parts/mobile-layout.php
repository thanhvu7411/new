<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<div class="kjs-mobile-shell">
        <div id="mobile-toast" class="absolute top-20 left-4 right-4 z-50 pointer-events-none flex justify-center"></div>
        <header class="sticky top-0 z-30 bg-cream-light/95 backdrop-blur-md border-b border-champagne/30 px-3.5 h-14 flex items-center justify-between shrink-0">
            <!-- Left: Hamburger Menu Button -->
            <button onclick="toggleDrawer(true)" class="w-10 h-10 rounded-xl flex items-center justify-center text-burgundy hover:bg-burgundy-soft active:scale-95 transition-all" aria-label="Mở menu">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>

            <!-- Center: Brand Logo -->
            <a href="#sec-hero" onclick="scrollToSection('sec-hero')" class="flex items-center gap-2 max-w-[58%]">
                <?php get_template_part( 'template-parts/brand', 'mark', array( 'size_class' => 'w-8 h-8 border', 'svg_class' => 'w-6 h-6' ) ); ?>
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
                <button onclick="openSheet('cart-sheet')" class="relative w-10 h-10 rounded-xl flex items-center justify-center text-burgundy hover:bg-burgundy-soft active:scale-95 transition-all" aria-label="Giỏ hàng">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    <span id="mobile-cart-badge" class="absolute top-1.5 right-1 min-w-[16px] h-4 px-1 rounded-full bg-burgundy text-white text-[10px] font-bold flex items-center justify-center shadow-xs">0</span>
                </button>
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


        <main id="mobile-scroll-area" class="flex-1 overflow-y-auto no-scrollbar pb-24">

            <!-- =============================================================
                 2. MOBILE HERO SECTION (Bố cục dọc tinh gọn, 1 CTA chính)
            ============================================================== -->
            <section id="sec-hero" class="px-4 pt-4 pb-6 bg-gradient-to-b from-cream-light to-cream">
                <!-- Visual Card: Orchard & Representative with Brand Emblem -->
                <div class="relative rounded-3xl overflow-hidden shadow-lg border-2 border-white aspect-[4/3] bg-forest-light">
                    <img src="https://images.unsplash.com/photo-1596591606975-97ee5cef3a1e?auto=format&fit=crop&w=800&q=85" 
                         onerror="this.src='https://placehold.co/600x450/2E5A36/FFFDF9?text=Vuon+Tao+Do+Boeun+Han+Quoc'"
                         alt="Vườn táo đỏ Boeun Hàn Quốc" 
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent"></div>

                    <!-- Top Left Origin Pill -->
                    <div class="absolute top-3 left-3 bg-cream-light/95 backdrop-blur-xs px-3 py-1 rounded-full border border-champagne/40 flex items-center gap-1.5 shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-forest animate-pulse"></span>
                        <span class="text-[10px] font-bold text-forest tracking-wide uppercase">Boeun · Hàn Quốc</span>
                    </div>

                    <!-- Representative Badge Overlay at Bottom of Photo -->
                    <div class="absolute bottom-3 left-3 right-3 bg-cream-light/95 backdrop-blur-md p-2.5 rounded-2xl border border-champagne/40 flex items-center gap-2.5 shadow-md">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=150&q=80"
                             onerror="this.src='https://placehold.co/80x80/7B1E26/FFFDF9?text=KJS'"
                             alt="Đại diện tại vườn táo Hàn Quốc"
                             class="w-10 h-10 rounded-full object-cover border-2 border-burgundy shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1">
                                <span class="text-[10px] font-extrabold text-burgundy uppercase tracking-wider">Korean Jujube Story</span>
                            </div>
                            <p class="text-[11px] text-stone-700 leading-tight line-clamp-2 mt-0.5">
                                Khảo sát & tuyển chọn trực tiếp cùng nhà vườn tại thủ phủ táo đỏ Boeun.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Hero Typography & Single Full-Width Primary CTA -->
                <div class="mt-5 space-y-3 text-left">
                    <p class="font-script text-2xl text-burgundy font-semibold leading-none">
                        Từ vườn táo Hàn Quốc
                    </p>
                    <h1 class="font-serif text-[28px] font-extrabold text-burgundy leading-[1.18] tracking-tight">
                        ĐẾN THƯƠNG HIỆU TẠI VIỆT NAM
                    </h1>
                    <p class="text-[13px] text-stone-700 leading-relaxed pt-0.5">
                        <strong class="text-burgundy font-semibold">Korean Jujube Story</strong> kết nối trực tiếp với vùng trồng Hàn Quốc và đưa nông sản về Việt Nam bằng quy trình nhập khẩu chính ngạch.
                    </p>

                    <!-- Single Prominent Full-Width CTA -->
                    <div class="pt-2">
                        <button onclick="scrollToSection('sec-journey')" class="w-full py-3.5 px-5 rounded-full bg-burgundy hover:bg-burgundy-dark active:scale-[0.98] text-white font-semibold text-sm shadow-lg shadow-burgundy/25 flex items-center justify-center gap-2 transition-all">
                            <span>Khám phá hành trình sản phẩm</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </section>

            <!-- =============================================================
                 3. 3 GIÁ TRỊ CỐT LÕI (3 Core Values - Compact 3-Column Grid)
            ============================================================== -->
            <section class="px-4 py-2">
                <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-champagne/30 grid grid-cols-3 gap-2 text-center divide-x divide-champagne/25">
                    <div class="flex flex-col items-center px-1">
                        <div class="w-9 h-9 rounded-xl bg-forest-light text-forest flex items-center justify-center mb-1.5">
                            <i data-lucide="sprout" class="w-4 h-4"></i>
                        </div>
                        <span class="text-[11px] font-bold text-burgundy leading-tight">Kết nối nhà vườn</span>
                        <span class="text-[9px] text-stone-500 mt-0.5 leading-tight">Trực tiếp Hàn Quốc</span>
                    </div>

                    <div class="flex flex-col items-center px-1 pl-2">
                        <div class="w-9 h-9 rounded-xl bg-burgundy-soft text-burgundy flex items-center justify-center mb-1.5">
                            <i data-lucide="file-check-2" class="w-4 h-4"></i>
                        </div>
                        <span class="text-[11px] font-bold text-burgundy leading-tight">Nhập khẩu chính ngạch</span>
                        <span class="text-[9px] text-stone-500 mt-0.5 leading-tight">Đủ C/O & Hải quan</span>
                    </div>

                    <div class="flex flex-col items-center px-1 pl-2">
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-champagne-dark flex items-center justify-center mb-1.5">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                        </div>
                        <span class="text-[11px] font-bold text-burgundy leading-tight">Minh bạch chất lượng</span>
                        <span class="text-[9px] text-stone-500 mt-0.5 leading-tight">Truy xuất từng lô</span>
                    </div>
                </div>
            </section>

            <!-- =============================================================
                 4. HÀNH TRÌNH SẢN PHẨM 4 BƯỚC (Horizontal Snap Carousel 01 -> 04)
            ============================================================== -->
            <section id="sec-journey" class="pt-7 pb-4">
                <div class="px-4 mb-3.5 flex items-end justify-between">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-forest block">Chuỗi cung ứng thực tế</span>
                        <h2 class="font-serif text-xl font-extrabold text-burgundy mt-0.5">Hành Trình Sản Phẩm</h2>
                    </div>
                    <span class="text-[11px] text-stone-500 flex items-center gap-1 font-medium">
                        <span>Vuốt xem</span>
                        <i data-lucide="move-horizontal" class="w-3.5 h-3.5 text-champagne-dark"></i>
                    </span>
                </div>

                <!-- Horizontal Swipe Snap Carousel -->
                <div class="flex gap-3.5 overflow-x-auto snap-x snap-mandatory px-4 pb-3 no-scrollbar">
                    
                    <!-- Step 01 -->
                    <div class="snap-center shrink-0 w-[285px] bg-white rounded-3xl overflow-hidden shadow-sm border border-champagne/30 flex flex-col">
                        <div class="relative h-36">
                            <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=600&q=80"
                                 onerror="this.src='https://placehold.co/500x300/2E5A36/FFFDF9?text=01+Vung+Trong+Boeun'"
                                 alt="Vùng trồng Boeun" class="w-full h-full object-cover">
                            <span class="absolute top-2.5 left-2.5 bg-burgundy text-white font-serif font-bold text-xs px-3 py-1 rounded-full shadow">01</span>
                            <span class="absolute bottom-2 left-2.5 bg-black/65 text-white text-[10px] px-2 py-0.5 rounded-md">Boeun, Chungbuk</span>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-serif font-bold text-base text-burgundy">Vùng trồng tại Hàn Quốc</h3>
                                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                                    Liên kết trực tiếp nông trại táo đỏ tại thủ phủ Boeun, khí hậu ôn đới chênh lệch nhiệt ngày đêm giúp trái ngọt đậm tự nhiên.
                                </p>
                            </div>
                            <div class="mt-3 pt-2.5 border-t border-cream-dark text-[11px] font-semibold text-forest flex items-center gap-1.5">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i> Thu hoạch chính vụ tháng 10
                            </div>
                        </div>
                    </div>

                    <!-- Step 02 -->
                    <div class="snap-center shrink-0 w-[285px] bg-white rounded-3xl overflow-hidden shadow-sm border border-champagne/30 flex flex-col">
                        <div class="relative h-36">
                            <img src="https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=600&q=80"
                                 onerror="this.src='https://placehold.co/500x300/7B1E26/FFFDF9?text=02+Thu+Hoach+%26+Say+Kho'"
                                 alt="Thu hoạch & sấy khô" class="w-full h-full object-cover">
                            <span class="absolute top-2.5 left-2.5 bg-burgundy text-white font-serif font-bold text-xs px-3 py-1 rounded-full shadow">02</span>
                            <span class="absolute bottom-2 left-2.5 bg-black/65 text-white text-[10px] px-2 py-0.5 rounded-md">Sấy khô chuẩn nhiệt</span>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-serif font-bold text-base text-burgundy">Thu hoạch & Sấy khô</h3>
                                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                                    Tuyển chọn trái chín đỏ đồng đều, làm sạch và sấy khô khép kín giữ trọn thịt quả dẻo ngọt, không tẩm đường hay phụ gia.
                                </p>
                            </div>
                            <div class="mt-3 pt-2.5 border-t border-cream-dark text-[11px] font-semibold text-forest flex items-center gap-1.5">
                                <i data-lucide="thermometer-sun" class="w-3.5 h-3.5"></i> Kiểm soát độ ẩm < 18%
                            </div>
                        </div>
                    </div>

                    <!-- Step 03 -->
                    <div class="snap-center shrink-0 w-[285px] bg-white rounded-3xl overflow-hidden shadow-sm border border-champagne/30 flex flex-col">
                        <div class="relative h-36">
                            <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=600&q=80"
                                 onerror="this.src='https://placehold.co/500x300/A68238/FFFDF9?text=03+Kiem+Dinh+%26+Nhap+Khau'"
                                 alt="Kiểm định & nhập khẩu" class="w-full h-full object-cover">
                            <span class="absolute top-2.5 left-2.5 bg-burgundy text-white font-serif font-bold text-xs px-3 py-1 rounded-full shadow">03</span>
                            <span class="absolute bottom-2 left-2.5 bg-black/65 text-white text-[10px] px-2 py-0.5 rounded-md">Hải quan chính ngạch</span>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-serif font-bold text-base text-burgundy">Kiểm định & Nhập khẩu</h3>
                                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                                    Đầy đủ chứng nhận xuất xứ C/O Hàn Quốc, kiểm dịch thực vật và kiểm nghiệm an toàn thực phẩm tại Việt Nam trước khi lưu hành.
                                </p>
                            </div>
                            <div class="mt-3 pt-2.5 border-t border-cream-dark text-[11px] font-semibold text-burgundy flex items-center justify-between">
                                <span>Đủ chứng từ pháp lý</span>
                                <button onclick="scrollToSection('sec-certs')" class="underline">Xem hồ sơ →</button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 04 -->
                    <div class="snap-center shrink-0 w-[285px] bg-white rounded-3xl overflow-hidden shadow-sm border border-champagne/30 flex flex-col">
                        <div class="relative h-36">
                            <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=600&q=80"
                                 onerror="this.src='https://placehold.co/500x300/5E151B/FFFDF9?text=04+Dong+Goi+Viet+Nam'"
                                 alt="Hoàn thiện đóng gói tại Việt Nam" class="w-full h-full object-cover">
                            <span class="absolute top-2.5 left-2.5 bg-burgundy text-white font-serif font-bold text-xs px-3 py-1 rounded-full shadow">04</span>
                            <span class="absolute bottom-2 left-2.5 bg-black/65 text-white text-[10px] px-2 py-0.5 rounded-md">2N VINA · TP.HCM</span>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-serif font-bold text-base text-burgundy">Hoàn thiện tại Việt Nam</h3>
                                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                                    Đóng gói bao bì nhận diện Korean Jujube Story, dán nhãn phụ tiếng Việt, mã lô truy xuất và bảo quản kho mát tiêu chuẩn.
                                </p>
                            </div>
                            <div class="mt-3 pt-2.5 border-t border-cream-dark text-[11px] font-semibold text-forest flex items-center gap-1.5">
                                <i data-lucide="package-check" class="w-3.5 h-3.5"></i> Giao hàng toàn quốc
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            <!-- =============================================================
                 5. SẢN PHẨM NỔI BẬT (Thumb-friendly cards with full provenance)
            ============================================================== -->
            <section id="sec-products" class="px-4 py-6 bg-cream-light border-y border-champagne/25">
                <div class="mb-4">
                    <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-burgundy block">Danh mục chính ngạch</span>
                    <h2 class="font-serif text-xl font-extrabold text-burgundy mt-0.5">Sản Phẩm Nổi Bật</h2>
                </div>

                <!-- Horizontal Filter Pills -->
                <div class="flex gap-2 overflow-x-auto pb-3 no-scrollbar">
                    <button onclick="filterMobileProducts('all')" data-mcat="all" class="mcat-btn shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-burgundy text-white">Tất cả</button>
                    <button onclick="filterMobileProducts('dried')" data-mcat="dried" class="mcat-btn shrink-0 px-3.5 py-1.5 rounded-full text-xs font-medium bg-cream text-stone-700 border border-champagne/30">Táo đỏ 500g</button>
                    <button onclick="filterMobileProducts('gift')" data-mcat="gift" class="mcat-btn shrink-0 px-3.5 py-1.5 rounded-full text-xs font-medium bg-cream text-stone-700 border border-champagne/30">Hộp quà 1kg</button>
                    <button onclick="filterMobileProducts('combo')" data-mcat="combo" class="mcat-btn shrink-0 px-3.5 py-1.5 rounded-full text-xs font-medium bg-cream text-stone-700 border border-champagne/30">Combo & Trà sâm</button>
                </div>

                <!-- Product Cards Stack -->
                <div id="mobile-product-list" class="space-y-4 mt-2">
                    <!-- Rendered dynamically via JS -->
                </div>
            </section>

            <!-- =============================================================
                 6. CHỨNG NHẬN & MINH BẠCH NGUỒN GỐC (16:9 Video + Batch + Docs)
            ============================================================== -->
            <section id="sec-certs" class="px-4 py-7 space-y-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-forest block">Đối chiếu thực tế</span>
                    <h2 class="font-serif text-xl font-extrabold text-burgundy mt-0.5">Chứng Nhận & Truy Xuất</h2>
                </div>

                <!-- 16:9 Orchard Video Player Card -->
                <div class="bg-white rounded-3xl p-3 shadow-sm border border-champagne/30 space-y-3">
                    <div onclick="openSheet('video-sheet')" class="relative rounded-2xl overflow-hidden aspect-video bg-stone-900 cursor-pointer group">
                        <img src="https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=700&q=80"
                             onerror="this.src='https://placehold.co/640x360/2E5A36/FFFDF9?text=Video+Vung+Trong+Han+Quoc'"
                             alt="Video vùng trồng táo đỏ Hàn Quốc" class="w-full h-full object-cover opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/15 to-transparent"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-12 h-9 rounded-xl bg-red-600 text-white flex items-center justify-center shadow-lg group-active:scale-95 transition-transform">
                                <i data-lucide="play" class="w-5 h-5 fill-current ml-0.5"></i>
                            </div>
                        </div>
                        <div class="absolute bottom-2.5 left-3 right-3 text-white">
                            <p class="text-xs font-semibold line-clamp-1">Giới thiệu vùng trồng táo đỏ Boeun | Korean Jujube Story</p>
                            <span class="text-[10px] text-champagne-light">Chạm để xem tư liệu thực tế (02:45)</span>
                        </div>
                    </div>

                    <!-- Current Batch Traceability Card -->
                    <div class="bg-cream rounded-2xl p-3.5 border border-champagne/30">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-forest uppercase tracking-wider flex items-center gap-1">
                                <i data-lucide="qr-code" class="w-3.5 h-3.5"></i> Lô hàng lưu hành
                            </span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-forest text-white">Batch: KJS-KR26-09B</span>
                        </div>
                        <div class="grid grid-cols-2 gap-y-1 text-[11px] text-stone-700">
                            <div>Vùng trồng: <strong>Boeun, Hàn Quốc</strong></div>
                            <div>Nhập khẩu: <strong>04/11/2026</strong></div>
                        </div>
                    </div>
                </div>

                <!-- 4 Legal Documents List with Bottom Sheet Preview -->
                <div class="space-y-2.5">
                    <!-- Doc 1 -->
                    <div class="bg-white rounded-2xl p-3.5 shadow-xs border border-champagne/25 flex items-center justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-burgundy-soft text-burgundy flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="file-check" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-xs text-stone-900">Hồ sơ nhập khẩu chính ngạch</h3>
                                <p class="text-[11px] text-stone-500 truncate mt-0.5">C/O Form AK & Tờ khai hải quan</p>
                            </div>
                        </div>
                        <button onclick="openDocBottomSheet('import')" class="shrink-0 px-3 py-2 rounded-xl bg-cream hover:bg-burgundy text-burgundy hover:text-white border border-burgundy/25 text-[11px] font-semibold transition-colors">
                            Xem bản gốc
                        </button>
                    </div>

                    <!-- Doc 2 -->
                    <div class="bg-white rounded-2xl p-3.5 shadow-xs border border-champagne/25 flex items-center justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-forest-light text-forest flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="trees" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-xs text-stone-900">Hồ sơ vùng trồng Boeun</h3>
                                <p class="text-[11px] text-stone-500 truncate mt-0.5">Kiểm dịch thực vật APQA Hàn Quốc</p>
                            </div>
                        </div>
                        <button onclick="openDocBottomSheet('orchard')" class="shrink-0 px-3 py-2 rounded-xl bg-cream hover:bg-burgundy text-burgundy hover:text-white border border-burgundy/25 text-[11px] font-semibold transition-colors">
                            Xem bản gốc
                        </button>
                    </div>

                    <!-- Doc 3 -->
                    <div class="bg-white rounded-2xl p-3.5 shadow-xs border border-champagne/25 flex items-center justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-amber-50 text-champagne-dark flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="flask-conical" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-xs text-stone-900">Kiểm nghiệm chất lượng</h3>
                                <p class="text-[11px] text-stone-500 truncate mt-0.5">Phiếu kết quả QUATEST 3 đạt chuẩn</p>
                            </div>
                        </div>
                        <button onclick="openDocBottomSheet('quality')" class="shrink-0 px-3 py-2 rounded-xl bg-cream hover:bg-burgundy text-burgundy hover:text-white border border-burgundy/25 text-[11px] font-semibold transition-colors">
                            Xem bản gốc
                        </button>
                    </div>

                    <!-- Doc 4 -->
                    <div class="bg-white rounded-2xl p-3.5 shadow-xs border border-champagne/25 flex items-center justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-burgundy-soft text-burgundy flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="scan-line" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-xs text-stone-900">Truy xuất nguồn gốc lô hàng</h3>
                                <p class="text-[11px] text-stone-500 truncate mt-0.5">Tự công bố & nhãn phụ 2N VINA</p>
                            </div>
                        </div>
                        <button onclick="openDocBottomSheet('traceability')" class="shrink-0 px-3 py-2 rounded-xl bg-cream hover:bg-burgundy text-burgundy hover:text-white border border-burgundy/25 text-[11px] font-semibold transition-colors">
                            Xem bản gốc
                        </button>
                    </div>
                </div>
            </section>

            <!-- =============================================================
                 7. KHU VỰC HỢP TÁC B2B (3 nút bấm xếp dọc dễ chạm)
            ============================================================== -->
            <section id="sec-b2b" class="px-4 py-3">
                <div class="rounded-3xl bg-burgundy text-cream-light p-6 shadow-xl border-2 border-champagne/60 space-y-4 relative overflow-hidden">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-champagne/40 text-champagne-light text-[10px] font-bold uppercase tracking-wider">
                        <i data-lucide="handshake" class="w-3 h-3"></i>
                        <span>Đối tác Đại lý · Phân phối · B2B</span>
                    </div>

                    <h2 class="font-serif text-xl font-extrabold text-white leading-snug">
                        HỢP TÁC CÙNG <span class="text-champagne-light">KOREAN JUJUBE STORY</span>
                    </h2>

                    <p class="text-xs text-cream/90 leading-relaxed">
                        Kết nối trực tiếp nhà vườn Hàn Quốc, chủ động nguồn hàng chính ngạch và hóa đơn chứng từ đầy đủ cho các đại lý, cửa hàng thực phẩm sạch & doanh nghiệp quà tặng.
                    </p>

                    <!-- 3 Stacked Touch-Optimized B2B Buttons -->
                    <div class="space-y-2.5 pt-1">
                        <button onclick="openB2BSheet('Đăng ký làm đại lý')" class="w-full py-3.5 px-4 rounded-2xl bg-cream-light text-burgundy font-bold text-xs flex items-center justify-between shadow active:scale-[0.98] transition-all">
                            <span class="flex items-center gap-2">
                                <i data-lucide="store" class="w-4 h-4 text-burgundy"></i>
                                Đăng ký làm đại lý
                            </span>
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>

                        <button onclick="openB2BSheet('Nhận chính sách phân phối')" class="w-full py-3.5 px-4 rounded-2xl bg-white/15 hover:bg-white/20 text-white border border-champagne/50 font-semibold text-xs flex items-center justify-between active:scale-[0.98] transition-all">
                            <span class="flex items-center gap-2">
                                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-champagne-light"></i>
                                Nhận chính sách phân phối
                            </span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-champagne-light"></i>
                        </button>

                        <button onclick="openB2BSheet('Liên hệ hợp tác nhập khẩu')" class="w-full py-3.5 px-4 rounded-2xl bg-forest text-white border border-white/20 font-semibold text-xs flex items-center justify-between shadow active:scale-[0.98] transition-all">
                            <span class="flex items-center gap-2">
                                <i data-lucide="ship" class="w-4 h-4 text-champagne-light"></i>
                                Liên hệ hợp tác nhập khẩu
                            </span>
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </section>

            <!-- =============================================================
                 8. MOBILE FOOTER (Đầy đủ thông tin pháp nhân 2N VINA)
            ============================================================== -->
            <footer class="mt-6 bg-burgundy-dark text-cream-light border-t-4 border-champagne px-5 pt-8 pb-10 space-y-5">
                <div class="flex items-center gap-3">
                    <?php get_template_part( 'template-parts/brand', 'mark', array( 'size_class' => 'w-10 h-10', 'svg_class' => 'w-8 h-8' ) ); ?>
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

        </main>
        <nav class="absolute bottom-0 left-0 right-0 z-30 bg-cream-light/95 backdrop-blur-md border-t border-champagne/35 px-1 py-1.5 grid grid-cols-5 items-center shadow-[0_-4px_15px_rgba(0,0,0,0.05)]">
            <button onclick="scrollToSection('sec-hero', this)" class="bnav-btn flex flex-col items-center justify-center py-1 text-burgundy font-bold">
                <i data-lucide="home" class="w-4 h-4"></i>
                <span class="text-[10px] mt-1">Trang chủ</span>
            </button>
            <button onclick="scrollToSection('sec-journey', this)" class="bnav-btn flex flex-col items-center justify-center py-1 text-stone-500 hover:text-burgundy">
                <i data-lucide="route" class="w-4 h-4"></i>
                <span class="text-[10px] mt-1">Hành trình</span>
            </button>
            <button onclick="scrollToSection('sec-products', this)" class="bnav-btn flex flex-col items-center justify-center py-1 text-stone-500 hover:text-burgundy">
                <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                <span class="text-[10px] mt-1">Sản phẩm</span>
            </button>
            <button onclick="scrollToSection('sec-certs', this)" class="bnav-btn flex flex-col items-center justify-center py-1 text-stone-500 hover:text-burgundy">
                <i data-lucide="shield-check" class="w-4 h-4"></i>
                <span class="text-[10px] mt-1">Chứng nhận</span>
            </button>
            <button onclick="scrollToSection('sec-b2b', this)" class="bnav-btn flex flex-col items-center justify-center py-1 text-stone-500 hover:text-burgundy">
                <i data-lucide="handshake" class="w-4 h-4"></i>
                <span class="text-[10px] mt-1">Hợp tác B2B</span>
            </button>
        </nav>
        <div id="mobile-drawer" class="absolute inset-0 z-40 hidden">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-xs" onclick="toggleDrawer(false)"></div>
            <div class="relative w-72 h-full bg-cream-light shadow-2xl border-r border-champagne/40 flex flex-col justify-between p-5">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-champagne/30">
                        <div>
                            <div class="font-serif font-extrabold text-sm text-burgundy">KOREAN JUJUBE STORY</div>
                            <div class="text-[10px] text-forest font-semibold">Vùng trồng Hàn Quốc → Việt Nam</div>
                        </div>
                        <button onclick="toggleDrawer(false)" class="p-1.5 rounded-lg bg-cream text-stone-600">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <ul class="mt-4 space-y-1.5 text-sm font-medium">
                        <li><button onclick="drawerNav('sec-hero')" class="w-full text-left px-3.5 py-2.5 rounded-xl bg-burgundy-soft text-burgundy font-bold flex items-center gap-2.5"><i data-lucide="home" class="w-4 h-4"></i> Trang chủ</button></li>
                        <li><button onclick="drawerNav('sec-journey')" class="w-full text-left px-3.5 py-2.5 rounded-xl text-stone-700 hover:bg-cream flex items-center gap-2.5"><i data-lucide="route" class="w-4 h-4 text-forest"></i> Hành trình sản phẩm</button></li>
                        <li><button onclick="drawerNav('sec-products')" class="w-full text-left px-3.5 py-2.5 rounded-xl text-stone-700 hover:bg-cream flex items-center gap-2.5"><i data-lucide="package" class="w-4 h-4 text-burgundy"></i> Sản phẩm nổi bật</button></li>
                        <li><button onclick="drawerNav('sec-certs')" class="w-full text-left px-3.5 py-2.5 rounded-xl text-stone-700 hover:bg-cream flex items-center gap-2.5"><i data-lucide="file-check-2" class="w-4 h-4 text-champagne-dark"></i> Chứng nhận & Truy xuất</button></li>
                        <li><button onclick="drawerNav('sec-b2b')" class="w-full text-left px-3.5 py-2.5 rounded-xl text-stone-700 hover:bg-cream flex items-center gap-2.5"><i data-lucide="handshake" class="w-4 h-4 text-burgundy"></i> Hợp tác B2B & Đại lý</button></li>
                    </ul>
                </div>

                <div class="p-3.5 rounded-2xl bg-burgundy text-white text-xs space-y-1.5">
                    <div class="text-[10px] uppercase tracking-wider text-champagne-light font-bold">Hotline tư vấn trực tiếp</div>
                    <a href="tel:0938850258" class="font-bold text-base block">0938 850 258</a>
                    <div class="text-[10px] text-cream/80">CÔNG TY TNHH TM DV 2N VINA</div>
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
                <div id="mobile-cart-items" class="flex-1 overflow-y-auto py-3 space-y-3 no-scrollbar"></div>
                <div class="pt-3 border-t border-champagne/30 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-stone-600 font-medium">Tổng thanh toán:</span>
                        <span id="mobile-cart-total" class="font-serif font-extrabold text-lg text-burgundy">0đ</span>
                    </div>
                    <button onclick="completeMobileOrder()" class="w-full py-3.5 rounded-full bg-burgundy text-white font-semibold text-xs shadow-lg">
                        Đặt hàng ngay
                    </button>
                </div>
            </div>
        </div>

        <!-- 4. Video Preview Sheet -->
        <div id="video-sheet" class="absolute inset-0 z-50 hidden flex flex-col justify-center p-4">
            <div class="absolute inset-0 bg-black/80 backdrop-blur-xs" onclick="closeSheet('video-sheet')"></div>
            <div class="relative bg-stone-900 rounded-3xl overflow-hidden border border-champagne/50 z-10 text-white">
                <div class="px-4 py-3 bg-burgundy flex items-center justify-between">
                    <span class="text-xs font-semibold">Tư liệu vùng trồng Boeun, Hàn Quốc</span>
                    <button onclick="closeSheet('video-sheet')"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                <div class="p-5 text-center space-y-3">
                    <img src="https://images.unsplash.com/photo-1596591606975-97ee5cef3a1e?auto=format&fit=crop&w=700&q=80" alt="Vườn táo Boeun" class="w-full h-44 object-cover rounded-2xl">
                    <h4 class="font-serif font-bold text-base text-champagne-light">Thu hoạch trực tiếp tại nông trại Boeun</h4>
                    <p class="text-xs text-cream/85 leading-relaxed">
                        Đội ngũ Korean Jujube Story ghi hình thực tế quá trình thu hoạch táo chín cây và kiểm tra độ ngọt tự nhiên trước khi đưa vào nhà máy sấy.
                    </p>
                </div>
            </div>
        </div>

    </div>


</div>
