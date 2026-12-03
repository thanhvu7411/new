<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>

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

