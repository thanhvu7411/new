/* Korean Jujube Story — homepage */
        // Product Catalog focused strictly on Korean Jujube & Health Gift positioning
        const products = [
            {
                id: 1,
                name: "Táo đỏ sấy khô Hàn Quốc 500g",
                category: "dried",
                price: 335000,
                origin: "Hàn Quốc",
                region: "Boeun (Chungbuk)",
                weight: "Túi zip đứng 500g",
                feature: "100% táo đỏ tự nhiên, không thêm đường, không chất bảo quản",
                badge: "Chủ lực · Bán chạy",
                image: "https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=700&q=80"
            },
            {
                id: 2,
                name: "Hộp quà Táo đỏ cao cấp 1kg",
                category: "gift",
                price: 750000,
                origin: "Hàn Quốc",
                region: "Boeun (Tuyển chọn size đại)",
                weight: "Hộp cứng sang trọng 1kg (2 túi x 500g)",
                feature: "Trái to đồng đều, thịt dày dẻo ngọt, kèm túi xách quà biếu",
                badge: "Quà biếu cao cấp",
                image: "https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=700&q=80"
            },
            {
                id: 3,
                name: "Set Quà Sức Khỏe Táo Đỏ Boeun 750g",
                category: "gift",
                price: 590000,
                origin: "Hàn Quốc",
                region: "Boeun (Chungbuk)",
                weight: "Hộp quà thiết kế 750g",
                feature: "Không tẩm đường, giữ nguyên hương thơm tự nhiên, đủ nhãn phụ",
                badge: "Mẫu mới 2026",
                image: "https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=700&q=80"
            },
            {
                id: 4,
                name: "Combo Táo Đỏ Boeun & Trà Táo Thái Lát",
                category: "combo",
                price: 480000,
                origin: "Hàn Quốc",
                region: "Boeun (Chungbuk)",
                weight: "Túi 500g + Hũ trà táo sấy giòn 200g",
                feature: "Tiện lợi pha trà dưỡng nhan, hầm canh bồi bổ sức khỏe gia đình",
                badge: "Tiết kiệm 12%",
                image: "https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=700&q=80"
            }
        ];

        // Cart State
        let cart = [];
        let currentCategory = 'all';
        let currentSearch = '';

        // Format VND currency
        function formatVND(amount) {
            return amount.toLocaleString('vi-VN') + 'đ';
        }

        // Render Products with Rich Import Provenance Specs
        function renderProducts() {
            const grid = document.getElementById('product-grid');
            const filtered = products.filter(p => {
                const matchCat = currentCategory === 'all' || p.category === currentCategory;
                const matchSearch = p.name.toLowerCase().includes(currentSearch.toLowerCase()) || 
                                    p.region.toLowerCase().includes(currentSearch.toLowerCase());
                return matchCat && matchSearch;
            });

            if (filtered.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full text-center py-12 bg-white rounded-3xl border border-champagne/30">
                        <p class="text-stone-500 font-medium">Không tìm thấy sản phẩm phù hợp với từ khóa của bạn.</p>
                    </div>
                `;
                return;
            }

            grid.innerHTML = filtered.map(p => `
                <article class="group bg-white rounded-3xl overflow-hidden shadow-card hover:shadow-xl border border-champagne/30 flex flex-col justify-between transition-all duration-300">
                    <div>
                        <!-- Product Image & Brand Packaging Header -->
                        <div class="relative aspect-[4/3] bg-cream overflow-hidden">
                            <img src="${p.image}" 
                                 onerror="this.src='https://placehold.co/600x450/FAF6F0/7B1E26?text=Korean+Jujube+Story'"
                                 alt="${p.name}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 bg-burgundy text-white text-[11px] font-semibold px-3 py-1 rounded-full shadow">
                                ${p.badge}
                            </span>
                            <span class="absolute bottom-2.5 right-2.5 bg-cream-light/95 backdrop-blur-xs text-forest text-[10px] font-bold px-2.5 py-1 rounded-lg border border-forest/20">
                                Nhập khẩu chính ngạch
                            </span>
                        </div>

                        <!-- Product Info & Provenance Specs -->
                        <div class="p-5 space-y-3">
                            <h3 class="font-serif font-bold text-lg text-stone-900 group-hover:text-burgundy transition-colors leading-snug">
                                ${p.name}
                            </h3>

                            <!-- Transparency Metadata List (As requested in review D) -->
                            <ul class="space-y-1.5 text-xs text-stone-600 bg-cream/80 p-3 rounded-2xl border border-champagne/25">
                                <li class="flex items-center justify-between">
                                    <span class="text-stone-500">Xuất xứ:</span>
                                    <strong class="text-stone-800">${p.origin}</strong>
                                </li>
                                <li class="flex items-center justify-between">
                                    <span class="text-stone-500">Vùng trồng:</span>
                                    <strong class="text-forest">${p.region}</strong>
                                </li>
                                <li class="flex items-center justify-between">
                                    <span class="text-stone-500">Quy cách:</span>
                                    <strong class="text-stone-800">${p.weight}</strong>
                                </li>
                                <li class="pt-1 border-t border-champagne/20 text-[11px] text-stone-700 leading-relaxed">
                                    <span class="font-semibold text-burgundy">Đặc điểm:</span> ${p.feature}
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Price & Add to Cart -->
                    <div class="px-5 pb-5 pt-1 flex items-center justify-between gap-3">
                        <div>
                            <span class="text-[11px] text-stone-400 block">Giá niêm yết</span>
                            <span class="font-serif font-extrabold text-xl text-burgundy">${formatVND(p.price)}</span>
                        </div>
                        <button onclick="addToCart(${p.id})" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-burgundy hover:bg-burgundy-dark text-white text-xs font-semibold shadow-sm hover:shadow transition-all active:scale-95">
                            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                            <span>Thêm giỏ</span>
                        </button>
                    </div>
                </article>
            `).join('');

            lucide.createIcons();
        }

        // Filter Products by Category
        function filterProducts(category) {
            currentCategory = category;
            document.querySelectorAll('.cat-btn').forEach(btn => {
                if (btn.dataset.cat === category) {
                    btn.className = "cat-btn px-4 py-2 rounded-full text-sm font-semibold bg-burgundy text-white shadow-sm transition-all";
                } else {
                    btn.className = "cat-btn px-4 py-2 rounded-full text-sm font-medium bg-cream text-stone-700 hover:bg-cream-dark border border-champagne/30 transition-all";
                }
            });
            renderProducts();
        }

        // Filter Products by Search Input
        function filterProductsBySearch(query) {
            currentSearch = query;
            renderProducts();
        }

        // Cart Functions
        function updateCartUI() {
            const badge = document.getElementById('cart-badge');
            const container = document.getElementById('cart-items-container');
            const totalEl = document.getElementById('cart-total');

            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            badge.textContent = totalQty;

            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-12 space-y-3">
                        <div class="w-14 h-14 rounded-full bg-cream mx-auto flex items-center justify-center text-stone-400">
                            <i data-lucide="shopping-bag" class="w-7 h-7"></i>
                        </div>
                        <p class="text-sm text-stone-500">Giỏ hàng của bạn đang trống.</p>
                    </div>
                `;
                totalEl.textContent = '0đ';
                lucide.createIcons();
                return;
            }

            let totalAmount = 0;
            container.innerHTML = cart.map(item => {
                const product = products.find(p => p.id === item.id);
                if (!product) return '';
                totalAmount += product.price * item.qty;

                return `
                    <div class="flex gap-3.5 bg-white p-3.5 rounded-2xl border border-champagne/30 shadow-xs">
                        <img src="${product.image}" alt="${product.name}" class="w-16 h-16 rounded-xl object-cover shrink-0">
                        <div class="flex-1 min-w-0">
                            <h4 class="font-semibold text-sm text-stone-900 truncate">${product.name}</h4>
                            <p class="text-[11px] text-forest font-medium">${product.region} · ${product.weight}</p>
                            <div class="flex items-center justify-between mt-2">
                                <span class="font-bold text-sm text-burgundy">${formatVND(product.price * item.qty)}</span>
                                <div class="flex items-center gap-2 bg-cream rounded-lg px-2 py-0.5 border border-champagne/30">
                                    <button onclick="changeQty(${item.id}, -1)" class="text-stone-600 hover:text-burgundy font-bold px-1">-</button>
                                    <span class="text-xs font-bold w-4 text-center">${item.qty}</span>
                                    <button onclick="changeQty(${item.id}, 1)" class="text-stone-600 hover:text-burgundy font-bold px-1">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            totalEl.textContent = formatVND(totalAmount);
            lucide.createIcons();
        }

        function addToCart(productId) {
            const existing = cart.find(i => i.id === productId);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({ id: productId, qty: 1 });
            }
            updateCartUI();
            const product = products.find(p => p.id === productId);
            showToast(`Đã thêm "${product.name}" vào giỏ hàng`);
        }

        function changeQty(productId, delta) {
            const idx = cart.findIndex(i => i.id === productId);
            if (idx === -1) return;
            cart[idx].qty += delta;
            if (cart[idx].qty <= 0) {
                cart.splice(idx, 1);
            }
            updateCartUI();
        }

        function toggleCart(open) {
            const drawer = document.getElementById('cart-drawer');
            if (open) {
                drawer.classList.remove('hidden');
            } else {
                drawer.classList.add('hidden');
            }
        }

        function checkoutOrder() {
            if (cart.length === 0) {
                showToast('Vui lòng chọn sản phẩm trước khi đặt hàng');
                return;
            }
            toggleCart(false);
            cart = [];
            updateCartUI();
            showToast('Đặt hàng thành công! Nhân viên 2N VINA sẽ liên hệ xác nhận lô hàng.');
        }

        // Certification Document Modal Data
        const docDetails = {
            import: {
                title: "Hồ Sơ Nhập Khẩu Chính Ngạch (C/O & Tờ Khai Hải Quan)",
                issuer: "Phòng Thương mại & Công nghiệp Hàn Quốc (KCCI) & Cục Hải quan TP.HCM",
                code: "CO-KR-2026-88412 / TK-10672948120",
                date: "28/10/2026 — Thông quan ngày 04/11/2026",
                summary: "Xác nhận lô hàng Táo đỏ sấy khô nguyên trái được trồng, thu hoạch và chế biến 100% tại Hàn Quốc, nhập khẩu trực tiếp bởi Công ty TNHH TM DV 2N VINA theo đường chính ngạch.",
                items: [
                    "Nhà xuất khẩu: Boeun Jujube Agricultural Cooperative (Hàn Quốc)",
                    "Nhà nhập khẩu: CÔNG TY TNHH TM DV 2N VINA (MST: 0317274151)",
                    "Mã HS Code: 0813.40.90 — Trái cây sấy khô chính ngạch",
                    "Trạng thái: Đã thông quan & hoàn tất nghĩa vụ thuế nhập khẩu"
                ]
            },
            orchard: {
                title: "Chứng Nhận Vùng Trồng Boeun & Kiểm Dịch Thực Vật",
                issuer: "Cơ quan Kiểm dịch Động thực vật Hàn Quốc (APQA)",
                code: "PHYTO-KR-26-094821",
                date: "26/10/2026",
                summary: "Chứng nhận lô nguyên liệu thu hoạch tại vùng trồng Boeun, tỉnh Chungcheongbuk-do đã qua kiểm dịch thực vật nghiêm ngặt, không nhiễm sâu bệnh hại kiểm dịch.",
                items: [
                    "Vùng nguyên liệu: Boeun-gun, Chungcheongbuk-do, Republic of Korea",
                    "Mùa vụ thu hoạch: Vụ thu năm 2026 (Tháng 10/2026)",
                    "Phương pháp bảo quản: Sấy khô tiêu chuẩn xuất khẩu, độ ẩm < 18%",
                    "Kiểm dịch cửa khẩu Việt Nam: Đạt yêu cầu nhập khẩu"
                ]
            },
            quality: {
                title: "Phiếu Kết Quả Kiểm Nghiệm Chất Lượng Sản Phẩm",
                issuer: "Trung tâm Kỹ thuật Tiêu chuẩn Đo lường Chất lượng (QUATEST 3)",
                code: "QT26-11092-ATTP",
                date: "06/11/2026",
                summary: "Kết quả phân tích mẫu ngẫu nhiên từ lô hàng KJS-KR26-09B đáp ứng đầy đủ Quy chuẩn kỹ thuật quốc gia về an toàn thực phẩm đối với nông sản sấy khô.",
                items: [
                    "Chỉ tiêu vi sinh vật (Tổng số vi khuẩn hiếu khí, E.coli, Salmonella): Đạt / Không phát hiện",
                    "Độc tố vi nấm (Aflatoxin B1, B2, G1, G2): Không phát hiện",
                    "Kim loại nặng (Chì, Cadimi, Thủy ngân): Nằm dưới ngưỡng cho phép",
                    "Chất bảo quản & đường hóa học: Không sử dụng"
                ]
            },
            traceability: {
                title: "Hồ Sơ Tự Công Bố & Truy Xuất Nguồn Gốc Lô Hàng",
                issuer: "Công ty TNHH TM DV 2N VINA — Hệ thống quản lý chất lượng nội bộ",
                code: "01/2NVINA/2026 · Batch: KJS-KR26-09B",
                date: "Cập nhật ngày 08/11/2026",
                summary: "Bản tự công bố sản phẩm theo Nghị định 15/2018/NĐ-CP kèm quy cách ghi nhãn phụ tiếng Việt rõ ràng trên từng túi/hộp sản phẩm.",
                items: [
                    "Tên sản phẩm: Táo đỏ sấy khô Hàn Quốc — Korean Jujube Story",
                    "Thành phần: 100% Táo đỏ Hàn Quốc sấy khô tự nhiên",
                    "Quy cách đóng gói: 500g / 1kg tại cơ sở đạt chuẩn vệ sinh",
                    "Hạn sử dụng: 24 tháng kể từ ngày đóng gói in trên bao bì"
                ]
            }
        };

        function openDocModal(type) {
            const doc = docDetails[type];
            if (!doc) return;
            document.getElementById('doc-modal-title').textContent = doc.title;
            document.getElementById('doc-modal-body').innerHTML = `
                <div class="bg-white rounded-2xl p-5 border-2 border-dashed border-champagne space-y-4 shadow-inner">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-cream-dark">
                        <div>
                            <div class="text-[11px] uppercase font-bold text-stone-400">Cơ quan / Đơn vị cấp</div>
                            <div class="text-sm font-bold text-stone-800">${doc.issuer}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-[11px] uppercase font-bold text-stone-400">Mã hồ sơ</div>
                            <div class="text-sm font-mono font-bold text-burgundy">${doc.code}</div>
                        </div>
                    </div>
                    <p class="text-sm text-stone-700 leading-relaxed">${doc.summary}</p>
                    <div class="bg-cream rounded-xl p-4 space-y-2">
                        <div class="text-xs font-bold uppercase tracking-wider text-forest">Chi tiết xác minh:</div>
                        <ul class="space-y-1.5 text-xs text-stone-700">
                            ${doc.items.map(i => `<li class="flex items-start gap-2"><span class="text-burgundy font-bold">✓</span><span>${i}</span></li>`).join('')}
                        </ul>
                    </div>
                    <div class="flex items-center justify-between pt-2 text-xs text-stone-500">
                        <span>Ngày hiệu lực: <strong>${doc.date}</strong></span>
                        <span class="inline-flex items-center gap-1 text-forest font-bold">
                            <i data-lucide="badge-check" class="w-4 h-4"></i> Đã đối chiếu bản gốc tại 2N VINA
                        </span>
                    </div>
                </div>
            `;
            document.getElementById('doc-modal').classList.remove('hidden');
            lucide.createIcons();
        }

        function closeDocModal() {
            document.getElementById('doc-modal').classList.add('hidden');
        }

        // B2B Modal Functions
        function openB2BModal(title) {
            document.getElementById('b2b-modal-title').textContent = title;
            document.getElementById('b2b-modal').classList.remove('hidden');
        }

        function closeB2BModal() {
            document.getElementById('b2b-modal').classList.add('hidden');
        }

        function submitB2BForm(e) { /* lamda-extra */ }

        // Video Modal
        function openVideoModal() {
            document.getElementById('video-modal').classList.remove('hidden');
        }
        function closeVideoModal() {
            document.getElementById('video-modal').classList.add('hidden');
        }

        // Policy Info Modal via Doc Modal
        function openPolicyModal(policyName) {
            document.getElementById('doc-modal-title').textContent = policyName;
            document.getElementById('doc-modal-body').innerHTML = `
                <div class="bg-white rounded-2xl p-5 border border-champagne/40 space-y-3 text-sm text-stone-700 leading-relaxed">
                    <p><strong>CÔNG TY TNHH TM DV 2N VINA</strong> cam kết bảo vệ quyền lợi khách hàng khi mua sắm các sản phẩm thương hiệu <strong>Korean Jujube Story</strong>:</p>
                    <ul class="list-disc pl-5 space-y-1.5 text-xs sm:text-sm">
                        <li>100% sản phẩm giao đến tay khách hàng đều nguyên tem nhãn, đúng mã lô công bố và còn hạn sử dụng dài.</li>
                        <li>Hỗ trợ đổi trả miễn phí trong vòng 07 ngày nếu phát hiện lỗi bao bì hoặc chất lượng từ nhà sản xuất.</li>
                        <li>Bảo mật tuyệt đối thông tin cá nhân và thông tin đối tác B2B theo quy định pháp luật Việt Nam.</li>
                    </ul>
                </div>
            `;
            document.getElementById('doc-modal').classList.remove('hidden');
        }

        // Mobile Menu Toggle
        function toggleMobileMenu() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        }

        // Custom Toast Notification (No alert())
        function showToast(message) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'bg-burgundy text-white px-4 py-3 rounded-2xl shadow-xl border border-champagne/50 text-xs sm:text-sm font-medium flex items-center gap-2.5 transform transition-all duration-300 translate-y-2 opacity-0 pointer-events-auto';
            toast.innerHTML = `
                <i data-lucide="check-circle" class="w-4 h-4 text-champagne-light shrink-0"></i>
                <span>${message}</span>
            `;
            container.appendChild(toast);
            lucide.createIcons();

            requestAnimationFrame(() => {
                toast.classList.remove('translate-y-2', 'opacity-0');
            });

            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        // Initialize Page
        


/* Mobile layout */
        const mobileProducts = [
            {
                id: 1,
                name: "Táo đỏ sấy khô Hàn Quốc 500g",
                category: "dried",
                price: 335000,
                origin: "Hàn Quốc",
                region: "Boeun",
                weight: "500g",
                feature: "Không thêm đường, không chất bảo quản",
                badge: "Chủ lực",
                image: "https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=500&q=80"
            },
            {
                id: 2,
                name: "Hộp quà Táo đỏ cao cấp 1kg",
                category: "gift",
                price: 750000,
                origin: "Hàn Quốc",
                region: "Boeun (Size đại)",
                weight: "1kg (2 túi x 500g)",
                feature: "Trái to thịt dày, hộp cứng quà biếu sang trọng",
                badge: "Quà biếu",
                image: "https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=500&q=80"
            },
            {
                id: 3,
                name: "Combo Táo đỏ – Hồng sâm cao cấp",
                category: "combo",
                price: 850000,
                origin: "Hàn Quốc",
                region: "Boeun & Geumsan",
                weight: "Set quà phối hợp",
                feature: "Bồi bổ sức khỏe, đầy đủ hồ sơ nhập khẩu chính ngạch",
                badge: "Combo đặc biệt",
                image: "https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=500&q=80"
            },
            {
                id: 4,
                name: "Trà sâm & Táo đỏ Hàn Quốc",
                category: "combo",
                price: 280000,
                origin: "Hàn Quốc",
                region: "Boeun",
                weight: "Hộp 100 gói tiện lợi",
                feature: "Hương vị thanh ngọt tự nhiên, dễ pha hằng ngày",
                badge: "Tiện lợi",
                image: "https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=500&q=80"
            }
        ];

        let mobileCart = [];
        let mCat = 'all';
        let mSearch = '';

        function formatMoney(v) {
            return v.toLocaleString('vi-VN') + 'đ';
        }

        function renderMobileProducts() {
            const container = document.getElementById('mobile-product-list');
            const list = mobileProducts.filter(p => {
                const okCat = mCat === 'all' || p.category === mCat;
                const okSearch = p.name.toLowerCase().includes(mSearch.toLowerCase());
                return okCat && okSearch;
            });

            if (!list.length) {
                container.innerHTML = `<div class="text-center py-8 text-xs text-stone-500 bg-white rounded-2xl border border-champagne/30">Không tìm thấy sản phẩm phù hợp.</div>`;
                return;
            }

            container.innerHTML = list.map(p => `
                <article class="bg-white rounded-3xl p-3.5 shadow-xs border border-champagne/30 space-y-3">
                    <div class="flex gap-3.5">
                        <div class="relative w-24 h-24 rounded-2xl overflow-hidden bg-cream shrink-0">
                            <img src="${p.image}" onerror="this.src='https://placehold.co/200x200/FAF6F0/7B1E26?text=KJS'" alt="${p.name}" class="w-full h-full object-cover">
                            <span class="absolute top-1.5 left-1.5 bg-burgundy text-white text-[9px] font-bold px-2 py-0.5 rounded-full">${p.badge}</span>
                        </div>
                        <div class="flex-1 min-w-0 flex flex-col justify-between">
                            <div>
                                <h3 class="font-serif font-bold text-sm text-stone-900 leading-snug">${p.name}</h3>
                                <div class="mt-1.5 flex flex-wrap gap-1 text-[10px]">
                                    <span class="px-2 py-0.5 rounded-md bg-cream text-stone-700 font-medium">Xuất xứ: <strong>${p.origin}</strong></span>
                                    <span class="px-2 py-0.5 rounded-md bg-forest-light text-forest font-semibold">Vùng: ${p.region}</span>
                                </div>
                            </div>
                            <div class="text-[11px] text-stone-500 mt-1">Quy cách: <strong class="text-stone-700">${p.weight}</strong></div>
                        </div>
                    </div>

                    <!-- Highlighted Feature Line -->
                    <div class="px-3 py-2 rounded-xl bg-cream/90 border border-champagne/25 text-[11px] text-stone-700">
                        <span class="font-semibold text-burgundy">Đặc điểm:</span> ${p.feature}
                    </div>

                    <!-- Price & Touch-Friendly Add Button -->
                    <div class="flex items-center justify-between pt-0.5">
                        <div>
                            <span class="text-[10px] text-stone-400 block">Giá bán lẻ</span>
                            <span class="font-serif font-extrabold text-base text-burgundy">${formatMoney(p.price)}</span>
                        </div>
                        <button onclick="addMobileCart(${p.id})" class="px-4 py-2.5 rounded-xl bg-burgundy hover:bg-burgundy-dark active:scale-95 text-white text-xs font-semibold flex items-center gap-1.5 shadow-sm transition-all">
                            <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                            <span>Thêm vào giỏ</span>
                        </button>
                    </div>
                </article>
            `).join('');

            lucide.createIcons();
        }

        function filterMobileProducts(cat) {
            mCat = cat;
            document.querySelectorAll('.mcat-btn').forEach(btn => {
                if (btn.dataset.mcat === cat) {
                    btn.className = "mcat-btn shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-burgundy text-white";
                } else {
                    btn.className = "mcat-btn shrink-0 px-3.5 py-1.5 rounded-full text-xs font-medium bg-cream text-stone-700 border border-champagne/30";
                }
            });
            renderMobileProducts();
        }

        function handleMobileSearch(val) {
            mSearch = val;
            renderMobileProducts();
            scrollToSection('sec-products');
        }

        function toggleSearchBar() {
            const bar = document.getElementById('mobile-search-bar');
            bar.classList.toggle('hidden');
            if (!bar.classList.contains('hidden')) {
                document.getElementById('mobile-search-input').focus();
            }
        }

        function updateMobileCart() {
            const badge = document.getElementById('mobile-cart-badge');
            const list = document.getElementById('mobile-cart-items');
            const totalEl = document.getElementById('mobile-cart-total');

            const count = mobileCart.reduce((s, i) => s + i.qty, 0);
            badge.textContent = count;

            if (!mobileCart.length) {
                list.innerHTML = `<p class="text-center text-xs text-stone-500 py-8">Giỏ hàng của bạn đang trống.</p>`;
                totalEl.textContent = '0đ';
                return;
            }

            let total = 0;
            list.innerHTML = mobileCart.map(item => {
                const p = mobileProducts.find(x => x.id === item.id);
                total += p.price * item.qty;
                return `
                    <div class="flex items-center gap-3 bg-white p-3 rounded-2xl border border-champagne/30">
                        <img src="${p.image}" class="w-14 h-14 rounded-xl object-cover shrink-0">
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-xs text-stone-900 truncate">${p.name}</h4>
                            <span class="text-[11px] font-bold text-burgundy block mt-0.5">${formatMoney(p.price * item.qty)}</span>
                        </div>
                        <div class="flex items-center gap-2 bg-cream px-2 py-1 rounded-lg border border-champagne/30">
                            <button onclick="changeMobileQty(${p.id}, -1)" class="font-bold text-xs px-1">-</button>
                            <span class="text-xs font-bold">${item.qty}</span>
                            <button onclick="changeMobileQty(${p.id}, 1)" class="font-bold text-xs px-1">+</button>
                        </div>
                    </div>
                `;
            }).join('');
            totalEl.textContent = formatMoney(total);
        }

        function addMobileCart(id) {
            const found = mobileCart.find(i => i.id === id);
            if (found) found.qty++;
            else mobileCart.push({ id, qty: 1 });
            updateMobileCart();
            const p = mobileProducts.find(x => x.id === id);
            showMobileToast(`Đã thêm "${p.name}"`);
        }

        function changeMobileQty(id, delta) {
            const idx = mobileCart.findIndex(i => i.id === id);
            if (idx === -1) return;
            mobileCart[idx].qty += delta;
            if (mobileCart[idx].qty <= 0) mobileCart.splice(idx, 1);
            updateMobileCart();
        }

        function completeMobileOrder() {
            if (!mobileCart.length) return;
            closeSheet('cart-sheet');
            mobileCart = [];
            updateMobileCart();
            showMobileToast('Đặt hàng thành công! 2N VINA sẽ liên hệ xác nhận.');
        }

        // Document Bottom Sheet Details
        const mobileDocs = {
            import: {
                title: "Hồ Sơ Nhập Khẩu Chính Ngạch",
                code: "CO-KR-2026-88412 / TK-10672948120",
                issuer: "KCCI Hàn Quốc & Cục Hải quan TP.HCM",
                desc: "Chứng nhận xuất xứ C/O Form AK xác nhận 100% táo đỏ trồng & chế biến tại Hàn Quốc, nhập khẩu chính ngạch bởi Công ty TNHH TM DV 2N VINA."
            },
            orchard: {
                title: "Hồ Sơ Vùng Trồng Boeun",
                code: "PHYTO-KR-26-094821",
                issuer: "Cơ quan Kiểm dịch Động thực vật Hàn Quốc (APQA)",
                desc: "Giấy chứng nhận kiểm dịch thực vật cho vùng nguyên liệu Boeun, Chungcheongbuk-do, đảm bảo quy chuẩn xuất khẩu quốc tế."
            },
            quality: {
                title: "Kiểm Nghiệm Chất Lượng Sản Phẩm",
                code: "QT26-11092-ATTP",
                issuer: "Trung tâm Kỹ thuật Tiêu chuẩn Đo lường Chất lượng (QUATEST 3)",
                desc: "Đạt 100% chỉ tiêu vi sinh, không phát hiện độc tố vi nấm Aflatoxin, không dư lượng thuốc BVTV và không chất bảo quản."
            },
            traceability: {
                title: "Truy Xuất Nguồn Gốc Lô Hàng",
                code: "Batch: KJS-KR26-09B · Tự công bố 01/2NVINA/2026",
                issuer: "Công ty TNHH TM DV 2N VINA",
                desc: "Nhật ký truy xuất từ nông trại Boeun (thu hoạch 10/2026) đến nhập khẩu (04/11/2026) và đóng gói nhãn phụ tiếng Việt."
            }
        };

        function openDocBottomSheet(key) {
            const d = mobileDocs[key];
            document.getElementById('doc-sheet-title').textContent = d.title;
            document.getElementById('doc-sheet-content').innerHTML = `
                <div class="bg-white p-4 rounded-2xl border-2 border-dashed border-champagne space-y-2.5">
                    <div><span class="text-stone-400 block text-[10px] uppercase font-bold">Mã hồ sơ</span><strong class="text-burgundy font-mono">${d.code}</strong></div>
                    <div><span class="text-stone-400 block text-[10px] uppercase font-bold">Đơn vị cấp</span><strong class="text-stone-800">${d.issuer}</strong></div>
                    <p class="text-stone-600 leading-relaxed pt-1 border-t border-cream-dark">${d.desc}</p>
                    <div class="text-forest font-bold flex items-center gap-1 pt-1">
                        <i data-lucide="badge-check" class="w-4 h-4"></i> Đã đối chiếu bản gốc tại 2N VINA
                    </div>
                </div>
            `;
            openSheet('doc-sheet');
            lucide.createIcons();
        }

        function openB2BSheet(title) {
            if (typeof openB2BModal === 'function') {
                openB2BModal(title || 'Đăng ký làm đại lý');
                return;
            }
            openSheet('b2b-sheet');
        }

        function submitMobileB2B(e) { /* lamda-extra */ }

        // Navigation & Sheet Helpers
        function scrollToSection(id, btnEl) {
            const target = document.getElementById(id);
            const scrollArea = document.getElementById('mobile-scroll-area');
            if (target && scrollArea) {
                scrollArea.scrollTo({
                    top: target.offsetTop - 56,
                    behavior: 'smooth'
                });
            }
            if (btnEl) {
                document.querySelectorAll('.bnav-btn').forEach(b => {
                    b.className = "bnav-btn flex flex-col items-center justify-center py-1 text-stone-500 hover:text-burgundy";
                });
                btnEl.className = "bnav-btn flex flex-col items-center justify-center py-1 text-burgundy font-bold";
            }
        }

        function toggleDrawer(open) {
            const drawer = document.getElementById('mobile-drawer');
            drawer.classList.toggle('hidden', !open);
        }

        /** Map desktop / menu hashes → mobile section ids inside #mobile-scroll-area. */
        const KJS_MOBILE_SECTION_MAP = {
            '': 'sec-hero',
            home: 'sec-hero',
            'core-values': 'sec-journey',
            story: 'sec-journey',
            journey: 'sec-journey',
            products: 'sec-products',
            certifications: 'sec-certs',
            certs: 'sec-certs',
            commitment: 'sec-certs',
            'b2b-section': 'sec-b2b',
            b2b: 'sec-b2b',
            footer: 'sec-footer',
            'sec-hero': 'sec-hero',
            'sec-journey': 'sec-journey',
            'sec-products': 'sec-products',
            'sec-certs': 'sec-certs',
            'sec-b2b': 'sec-b2b',
            'sec-footer': 'sec-footer',
        };

        function kjsMobileSectionFromHref(href) {
            if (!href) return null;
            let hash = '';
            if (href.charAt(0) === '#') {
                hash = href.slice(1);
            } else {
                try {
                    const u = new URL(href, window.location.href);
                    if (u.origin !== window.location.origin) return null;
                    hash = (u.hash || '').replace(/^#/, '');
                    if (!hash && (u.pathname === '/' || u.pathname === '')) hash = '';
                    else if (!hash) return null;
                } catch (e) {
                    return null;
                }
            }
            if (Object.prototype.hasOwnProperty.call(KJS_MOBILE_SECTION_MAP, hash)) {
                return KJS_MOBILE_SECTION_MAP[hash];
            }
            return hash.indexOf('sec-') === 0 ? hash : null;
        }

        function drawerNav(id) {
            toggleDrawer(false);
            scrollToSection(id);
        }

        // Primary-menu links in the drawer use desktop hashes; route them to sec-* sections.
        document.addEventListener('click', function (ev) {
            const drawer = document.getElementById('mobile-drawer');
            if (!drawer || drawer.classList.contains('hidden')) return;
            const link = ev.target.closest && ev.target.closest('#mobile-drawer a');
            if (!link) return;
            const sec = kjsMobileSectionFromHref(link.getAttribute('href'));
            if (!sec || !document.getElementById(sec)) return;
            ev.preventDefault();
            drawerNav(sec);
        });

        function openSheet(id) {
            document.getElementById(id).classList.remove('hidden');
        }

        function closeSheet(id) {
            document.getElementById(id).classList.add('hidden');
        }

        function showMobileToast(msg) {
            const box = document.getElementById('mobile-toast');
            if (!box) return;
            const el = document.createElement('div');
            el.className = 'bg-burgundy text-white px-3.5 py-2 rounded-full shadow-lg border border-champagne/60 text-[11px] font-medium flex items-center gap-1.5 transition-all';
            el.innerHTML = `<i data-lucide="check-circle" class="w-3.5 h-3.5 text-champagne-light shrink-0"></i><span>${msg}</span>`;
            box.innerHTML = '';
            box.appendChild(el);
            lucide.createIcons();
            setTimeout(() => el.remove(), 2800);
        }

        


document.addEventListener('DOMContentLoaded', function () {
  if (typeof renderProducts === 'function') renderProducts();
  if (typeof updateCartUI === 'function') updateCartUI();
  if (typeof renderMobileProducts === 'function') renderMobileProducts();
  if (typeof updateMobileCart === 'function') updateMobileCart();
  if (typeof updateMobileCartUI === 'function') updateMobileCartUI();
  if (window.lucide && lucide.createIcons) lucide.createIcons();
});
