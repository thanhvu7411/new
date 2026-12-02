<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
    <!-- =====================================================================
         7. FOOTER — THÔNG TIN DOANH NGHIỆP (Giữ đầy đủ pháp nhân chuẩn)
    ====================================================================== -->
    <footer id="footer" class="bg-burgundy-dark text-cream-light border-t-4 border-champagne mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
                
                <!-- Col 1: Brand Identity -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-cream-light flex items-center justify-center shrink-0">
                            <span class="font-serif font-extrabold text-burgundy text-base">KJS</span>
                        </div>
                        <div>
                            <div class="font-serif font-extrabold text-lg tracking-wide text-white leading-tight">
                                KOREAN JUJUBE STORY
                            </div>
                            <div class="text-[11px] text-champagne-light tracking-wider uppercase">
                                Authentic Korean Orchard
                            </div>
                        </div>
                    </div>
                    <p class="text-sm text-cream/85 leading-relaxed">
                        Táo đỏ Hàn Quốc – Tuyển chọn từ vùng trồng đến sản phẩm hoàn chỉnh tại Việt Nam. Cam kết nhập khẩu chính ngạch và minh bạch chất lượng trên từng lô hàng.
                    </p>
                </div>

                <!-- Col 2: Legal & Importer Info -->
                <div class="lg:col-span-4 space-y-3">
                    <h4 class="font-serif font-bold text-base text-champagne-light uppercase tracking-wider">
                        Nhập khẩu và phân phối
                    </h4>
                    <p class="font-bold text-white text-sm">
                        CÔNG TY TNHH TM DV 2N VINA
                    </p>
                    <ul class="space-y-2 text-sm text-cream/85">
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="building" class="w-4 h-4 text-champagne-light shrink-0 mt-0.5"></i>
                            <span>MST: <strong class="text-white">0317274151</strong></span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="map-pin" class="w-4 h-4 text-champagne-light shrink-0 mt-0.5"></i>
                            <span>212 Trương Công Định, P. Tân Bình, TP.HCM</span>
                        </li>
                    </ul>
                </div>

                <!-- Col 3: Contact & Ministry Badge -->
                <div class="lg:col-span-4 space-y-3">
                    <h4 class="font-serif font-bold text-base text-champagne-light uppercase tracking-wider">
                        Thông tin liên hệ
                    </h4>
                    <ul class="space-y-2 text-sm text-cream/85">
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="globe" class="w-4 h-4 text-champagne-light shrink-0"></i>
                            <a href="https://taodohanquoc.vn" target="_blank" class="hover:text-champagne-light transition-colors">https://taodohanquoc.vn</a>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="mail" class="w-4 h-4 text-champagne-light shrink-0"></i>
                            <a href="mailto:koreadriedjujubes@gmail.com" class="hover:text-champagne-light transition-colors">koreadriedjujubes@gmail.com</a>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="phone-call" class="w-4 h-4 text-champagne-light shrink-0"></i>
                            <a href="tel:0938850258" class="font-bold text-white hover:text-champagne-light transition-colors">0938 850 258</a>
                        </li>
                    </ul>

                    <!-- Ministry of Industry and Trade Registered Badge -->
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

            <!-- Bottom Policies & Copyright -->
            <div class="mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-cream/75">
                <div class="flex flex-wrap justify-center sm:justify-start gap-x-5 gap-y-2">
                    <button onclick="openPolicyModal('Chính sách mua hàng')" class="hover:text-champagne-light transition-colors">Chính sách mua hàng</button>
                    <span>|</span>
                    <button onclick="openPolicyModal('Chính sách đổi trả')" class="hover:text-champagne-light transition-colors">Chính sách đổi trả</button>
                    <span>|</span>
                    <button onclick="openPolicyModal('Chính sách bảo mật')" class="hover:text-champagne-light transition-colors">Chính sách bảo mật</button>
                    <span>|</span>
                    <button onclick="openPolicyModal('Điều khoản sử dụng')" class="hover:text-champagne-light transition-colors">Điều khoản sử dụng</button>
                </div>
                <div>
                    © 2026 Korean Jujube Story — Công ty TNHH TM DV 2N VINA. All rights reserved.
                </div>
            </div>
        </div>
    </footer>