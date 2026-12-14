<?php
/**
 * Mobile homepage sections — driven by `_kjs_homepage` meta.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_img     = kjs_home_img_url( kjs_home( 'hero_image_id' ), 'large', 'https://images.unsplash.com/photo-1596591606975-97ee5cef3a1e?auto=format&fit=crop&w=800&q=85' );
$hero_cap_img = kjs_home_img_url( kjs_home( 'hero_caption_img_id' ), 'thumbnail', '' );
$certs_vid    = kjs_home_img_url( kjs_home( 'certs_video_image_id' ), 'large', 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=700&q=80' );
$certs_yt     = function_exists( 'kjs_youtube_embed_url' ) ? kjs_youtube_embed_url( (string) kjs_home( 'certs_video_youtube' ) ) : '';

$journey_fb = array(
	1 => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=600&q=80',
	2 => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=600&q=80',
	3 => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=600&q=80',
	4 => 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=600&q=80',
);

$doc_keys  = array( 1 => 'import', 2 => 'orchard', 3 => 'quality', 4 => 'traceability' );
$doc_icons = array( 1 => 'file-check', 2 => 'trees', 3 => 'flask-conical', 4 => 'scan-line' );
$doc_bg    = array(
	1 => 'bg-burgundy-soft text-burgundy',
	2 => 'bg-forest-light text-forest',
	3 => 'bg-amber-50 text-champagne-dark',
	4 => 'bg-burgundy-soft text-burgundy',
);
?>

            <section id="sec-hero" class="px-4 pt-4 pb-6 bg-gradient-to-b from-cream-light to-cream">
                <div class="relative rounded-3xl overflow-hidden shadow-lg border-2 border-white aspect-[4/3] bg-forest-light">
                    <img src="<?php echo esc_url( $hero_img ); ?>"
                         alt="<?php echo esc_attr( (string) kjs_home( 'hero_script' ) ); ?>"
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent"></div>

                    <?php if ( kjs_home( 'hero_badge' ) ) : ?>
                    <div class="absolute top-3 left-3 bg-cream-light/95 backdrop-blur-xs px-3 py-1 rounded-full border border-champagne/40 flex items-center gap-1.5 shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-forest animate-pulse"></span>
                        <span class="text-[10px] font-bold text-forest tracking-wide uppercase"><?php echo esc_html( (string) kjs_home( 'hero_badge' ) ); ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if ( kjs_home_hero_caption_visible( 'mobile' ) ) : ?>
                    <div class="absolute bottom-3 left-3 right-3 bg-cream-light/95 backdrop-blur-md p-2.5 rounded-2xl border border-champagne/40 flex items-center gap-2.5 shadow-md">
                        <?php if ( $hero_cap_img ) : ?>
                        <img src="<?php echo esc_url( $hero_cap_img ); ?>"
                             alt=""
                             class="w-10 h-10 rounded-full object-cover border-2 border-burgundy shrink-0">
                        <?php endif; ?>
                        <?php if ( kjs_home( 'hero_seal_title' ) || kjs_home( 'hero_caption_text' ) ) : ?>
                        <div class="min-w-0 flex-1">
                            <?php if ( kjs_home( 'hero_seal_title' ) ) : ?>
                            <p class="text-[10px] font-extrabold text-burgundy uppercase tracking-wider m-0">
                                <?php echo esc_html( (string) kjs_home( 'hero_seal_title' ) ); ?>
                            </p>
                            <?php endif; ?>
                            <?php if ( kjs_home( 'hero_caption_text' ) ) : ?>
                            <p class="text-[11px] text-stone-700 leading-tight line-clamp-2<?php echo kjs_home( 'hero_seal_title' ) ? ' mt-0.5' : ' m-0'; ?>">
                                <?php echo esc_html( (string) kjs_home( 'hero_caption_text' ) ); ?>
                            </p>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="mt-5 space-y-3 text-left">
                    <p class="font-script text-2xl text-burgundy font-semibold leading-none">
                        <?php echo esc_html( (string) kjs_home( 'hero_script' ) ); ?>
                    </p>
                    <h1 class="font-serif text-[28px] font-extrabold text-burgundy leading-[1.18] tracking-tight">
                        <?php echo nl2br( esc_html( (string) kjs_home( 'hero_title' ) ) ); ?>
                    </h1>
                    <p class="text-[13px] text-stone-700 leading-relaxed pt-0.5">
                        <?php echo esc_html( (string) kjs_home( 'hero_text' ) ); ?>
                    </p>

                    <div class="pt-2">
                        <button type="button" onclick="scrollToSection('sec-journey')" class="w-full py-3.5 px-5 rounded-full bg-burgundy hover:bg-burgundy-dark active:scale-[0.98] text-white font-semibold text-sm shadow-lg shadow-burgundy/25 flex items-center justify-center gap-2 transition-all">
                            <span><?php echo esc_html( (string) kjs_home( 'hero_cta_label' ) ); ?></span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </section>

            <section class="px-4 py-2">
                <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-champagne/30 grid grid-cols-3 gap-2 text-center divide-x divide-champagne/25">
                    <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
                    <div class="flex flex-col items-center px-1 <?php echo $i > 1 ? 'pl-2' : ''; ?>">
                        <div class="w-9 h-9 rounded-xl <?php echo 1 === $i ? 'bg-forest-light text-forest' : ( 2 === $i ? 'bg-burgundy-soft text-burgundy' : 'bg-amber-50 text-champagne-dark' ); ?> flex items-center justify-center mb-1.5">
                            <?php echo kjs_fa_icon_html( (string) kjs_home( "value_{$i}_icon" ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>
                        <span class="text-[11px] font-bold text-burgundy leading-tight"><?php echo esc_html( (string) kjs_home( "value_{$i}_title" ) ); ?></span>
                        <span class="text-[9px] text-stone-500 mt-0.5 leading-tight line-clamp-2"><?php echo esc_html( wp_trim_words( (string) kjs_home( "value_{$i}_text" ), 4, '' ) ); ?></span>
                    </div>
                    <?php endfor; ?>
                </div>
            </section>

            <section id="sec-journey" class="pt-7 pb-4">
                <div class="px-4 mb-3.5 flex items-end justify-between">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-forest block"><?php echo esc_html( (string) kjs_home( 'journey_badge' ) ); ?></span>
                        <h2 class="font-serif text-xl font-extrabold text-burgundy mt-0.5"><?php echo esc_html( (string) kjs_home( 'journey_title' ) ); ?></h2>
                    </div>
                    <span class="text-[11px] text-stone-500 flex items-center gap-1 font-medium">
                        <span>Vuốt xem</span>
                        <i data-lucide="move-horizontal" class="w-3.5 h-3.5 text-champagne-dark"></i>
                    </span>
                </div>

                <div class="flex gap-3.5 overflow-x-auto snap-x snap-mandatory px-4 pb-3 no-scrollbar">
                    <?php for ( $i = 1; $i <= 4; $i++ ) :
						$jimg = kjs_home_img_url( kjs_home( "journey_{$i}_image_id" ), 'medium', $journey_fb[ $i ] );
						?>
                    <div class="snap-center shrink-0 w-[285px] bg-white rounded-3xl overflow-hidden shadow-sm border border-champagne/30 flex flex-col">
                        <div class="relative h-36">
                            <img src="<?php echo esc_url( $jimg ); ?>"
                                 alt="<?php echo esc_attr( (string) kjs_home( "journey_{$i}_title" ) ); ?>" class="w-full h-full object-cover">
                            <span class="absolute top-2.5 left-2.5 bg-burgundy text-white font-serif font-bold text-xs px-3 py-1 rounded-full shadow"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
                            <span class="absolute bottom-2 left-2.5 bg-black/65 text-white text-[10px] px-2 py-0.5 rounded-md"><?php echo esc_html( (string) kjs_home( "journey_{$i}_place" ) ); ?></span>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-serif font-bold text-base text-burgundy"><?php echo esc_html( (string) kjs_home( "journey_{$i}_title" ) ); ?></h3>
                                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                                    <?php echo esc_html( (string) kjs_home( "journey_{$i}_text" ) ); ?>
                                </p>
                            </div>
                            <?php if ( 3 === $i ) : ?>
                            <div class="mt-3 pt-2.5 border-t border-cream-dark text-[11px] font-semibold text-burgundy flex items-center justify-between">
                                <span><?php echo esc_html( (string) kjs_home( "journey_{$i}_foot" ) ); ?></span>
                                <button type="button" onclick="scrollToSection('sec-certs')" class="underline">Xem hồ sơ →</button>
                            </div>
                            <?php else : ?>
                            <div class="mt-3 pt-2.5 border-t border-cream-dark text-[11px] font-semibold text-forest flex items-center gap-1.5">
                                <?php echo kjs_fa_icon_html( (string) kjs_home( "journey_{$i}_icon" ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( (string) kjs_home( "journey_{$i}_foot" ) ); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
            </section>

            <?php
			$kjs_home_products_context = 'mobile';
			include get_theme_file_path( 'template-parts/home/products.php' );
			?>

            <section id="sec-certs" class="px-4 py-7 space-y-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-forest block"><?php echo esc_html( (string) kjs_home( 'certs_badge' ) ); ?></span>
                    <h2 class="font-serif text-xl font-extrabold text-burgundy mt-0.5"><?php echo esc_html( (string) kjs_home( 'certs_title' ) ); ?></h2>
                </div>

                <div class="bg-white rounded-3xl p-3 shadow-sm border border-champagne/30 space-y-3">
                    <div
                        class="relative rounded-2xl overflow-hidden aspect-video bg-stone-900 cursor-pointer group"
                        data-kjs-youtube="<?php echo esc_url( $certs_yt ); ?>"
                        onclick="typeof openVideoModal==='function'&&openVideoModal(this.getAttribute('data-kjs-youtube')||'')"
                    >
                        <img src="<?php echo esc_url( $certs_vid ); ?>"
                             alt="<?php echo esc_attr( (string) kjs_home( 'certs_video_title' ) ); ?>" class="w-full h-full object-cover opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/15 to-transparent"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-12 h-9 rounded-xl bg-red-600 text-white flex items-center justify-center shadow-lg group-active:scale-95 transition-transform">
                                <i data-lucide="play" class="w-5 h-5 fill-current ml-0.5"></i>
                            </div>
                        </div>
                        <div class="absolute bottom-2.5 left-3 right-3 text-white">
                            <p class="text-xs font-semibold line-clamp-1"><?php echo esc_html( (string) kjs_home( 'certs_video_title' ) ); ?></p>
                            <span class="text-[10px] text-champagne-light"><?php echo esc_html( (string) kjs_home( 'certs_video_note' ) ); ?></span>
                        </div>
                    </div>

                    <div class="bg-cream rounded-2xl p-3.5 border border-champagne/30">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold text-forest uppercase tracking-wider flex items-center gap-1">
                                <i data-lucide="qr-code" class="w-3.5 h-3.5"></i> Lô hàng lưu hành
                            </span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-forest text-white">Batch: <?php echo esc_html( (string) kjs_home( 'certs_batch_code' ) ); ?></span>
                        </div>
                        <div class="grid grid-cols-2 gap-y-1 text-[11px] text-stone-700">
                            <div>Vùng trồng: <strong><?php echo esc_html( (string) kjs_home( 'certs_batch_region' ) ); ?></strong></div>
                            <div>Nhập khẩu: <strong><?php echo esc_html( (string) kjs_home( 'certs_batch_import' ) ); ?></strong></div>
                        </div>
                    </div>
                </div>

                <div class="space-y-2.5">
                    <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
                    <div class="bg-white rounded-2xl p-3.5 shadow-xs border border-champagne/25 flex items-center justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl <?php echo esc_attr( $doc_bg[ $i ] ); ?> flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="<?php echo esc_attr( $doc_icons[ $i ] ); ?>" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-xs text-stone-900"><?php echo esc_html( (string) kjs_home( "certs_doc_{$i}_title" ) ); ?></h3>
                                <?php if ( kjs_home( "certs_doc_{$i}_code" ) ) : ?>
                                <p class="text-[10px] text-burgundy font-mono font-semibold truncate mt-0.5"><?php echo esc_html( (string) kjs_home( "certs_doc_{$i}_code" ) ); ?></p>
                                <?php else : ?>
                                <p class="text-[11px] text-stone-500 truncate mt-0.5"><?php echo esc_html( (string) kjs_home( "certs_doc_{$i}_badge" ) ); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <button type="button" onclick="openDocBottomSheet('<?php echo esc_js( $doc_keys[ $i ] ); ?>')" class="shrink-0 px-3 py-2 rounded-xl bg-cream hover:bg-burgundy text-burgundy hover:text-white border border-burgundy/25 text-[11px] font-semibold transition-colors">
                            Xem bản gốc
                        </button>
                    </div>
                    <?php endfor; ?>
                </div>
            </section>

            <section id="sec-b2b" class="px-4 py-3">
                <div class="rounded-3xl bg-burgundy text-cream-light p-6 shadow-xl border-2 border-champagne/60 space-y-4 relative overflow-hidden">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-champagne/40 text-champagne-light text-[10px] font-bold uppercase tracking-wider">
                        <i data-lucide="handshake" class="w-3 h-3"></i>
                        <span><?php echo esc_html( (string) kjs_home( 'b2b_badge' ) ); ?></span>
                    </div>

                    <h2 class="font-serif text-xl font-extrabold text-white leading-snug">
                        <?php echo esc_html( (string) kjs_home( 'b2b_title' ) ); ?>
                    </h2>

                    <p class="text-xs text-cream/90 leading-relaxed">
                        <?php echo esc_html( (string) kjs_home( 'b2b_text' ) ); ?>
                    </p>

                    <div class="space-y-2.5 pt-1">
                        <button type="button" onclick="openB2BSheet(<?php echo esc_attr( wp_json_encode( (string) kjs_home( 'b2b_btn_1' ) ) ); ?>)" class="w-full py-3.5 px-4 rounded-2xl bg-cream-light text-burgundy font-bold text-xs flex items-center justify-between shadow active:scale-[0.98] transition-all">
                            <span class="flex items-center gap-2">
                                <i data-lucide="store" class="w-4 h-4 text-burgundy"></i>
                                <?php echo esc_html( (string) kjs_home( 'b2b_btn_1' ) ); ?>
                            </span>
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>

                        <button type="button" onclick="openB2BSheet(<?php echo esc_attr( wp_json_encode( (string) kjs_home( 'b2b_btn_2' ) ) ); ?>)" class="w-full py-3.5 px-4 rounded-2xl bg-white/15 hover:bg-white/20 text-white border border-champagne/50 font-semibold text-xs flex items-center justify-between active:scale-[0.98] transition-all">
                            <span class="flex items-center gap-2">
                                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-champagne-light"></i>
                                <?php echo esc_html( (string) kjs_home( 'b2b_btn_2' ) ); ?>
                            </span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-champagne-light"></i>
                        </button>

                        <button type="button" onclick="openB2BSheet(<?php echo esc_attr( wp_json_encode( (string) kjs_home( 'b2b_btn_3' ) ) ); ?>)" class="w-full py-3.5 px-4 rounded-2xl bg-forest text-white border border-white/20 font-semibold text-xs flex items-center justify-between shadow active:scale-[0.98] transition-all">
                            <span class="flex items-center gap-2">
                                <i data-lucide="ship" class="w-4 h-4 text-champagne-light"></i>
                                <?php echo esc_html( (string) kjs_home( 'b2b_btn_3' ) ); ?>
                            </span>
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </section>
