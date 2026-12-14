<?php
/**
 * Desktop homepage sections — driven by `_kjs_homepage` meta.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_img     = kjs_home_img_url( kjs_home( 'hero_image_id' ), 'large', 'https://images.unsplash.com/photo-1596591606975-97ee5cef3a1e?auto=format&fit=crop&w=1200&q=85' );
$hero_cap_img = kjs_home_img_url( kjs_home( 'hero_caption_img_id' ), 'thumbnail', '' );
$certs_vid    = kjs_home_img_url( kjs_home( 'certs_video_image_id' ), 'large', 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=900&q=80' );
$certs_yt     = function_exists( 'kjs_youtube_embed_url' ) ? kjs_youtube_embed_url( (string) kjs_home( 'certs_video_youtube' ) ) : '';

$journey_fb = array(
	1 => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=700&q=80',
	2 => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=700&q=80',
	3 => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=700&q=80',
	4 => 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=700&q=80',
);

$value_bg = array(
	1 => 'bg-forest-light text-forest border-forest/15',
	2 => 'bg-burgundy-soft text-burgundy border-burgundy/15',
	3 => 'bg-amber-50 text-champagne-dark border-champagne/30',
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
    <section class="relative overflow-hidden bg-cream-light border-b border-champagne/20">
        <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(#7B1E26 1px, transparent 1px); background-size: 24px 24px;"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-24 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-7 text-left">
                    <?php if ( kjs_home( 'hero_badge' ) ) : ?>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-forest-light border border-forest/20 text-forest text-xs font-semibold tracking-wider uppercase">
                        <span class="w-2 h-2 rounded-full bg-forest animate-pulse"></span>
                        <span><?php echo esc_html( (string) kjs_home( 'hero_badge' ) ); ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="space-y-3">
                        <p class="font-script text-3xl sm:text-4xl text-burgundy/90 font-semibold">
                            <?php echo esc_html( (string) kjs_home( 'hero_script' ) ); ?>
                        </p>
                        <h1 class="font-serif text-4xl sm:text-5xl lg:text-[54px] font-extrabold text-burgundy leading-[1.15] tracking-tight">
                            <?php echo nl2br( esc_html( (string) kjs_home( 'hero_title' ) ) ); ?>
                        </h1>
                    </div>

                    <p class="text-base sm:text-lg text-stone-700 leading-relaxed max-w-xl pt-1 font-normal">
                        <?php echo esc_html( (string) kjs_home( 'hero_text' ) ); ?>
                    </p>

                    <div class="pt-3">
                        <a href="<?php echo esc_url( (string) kjs_home( 'hero_cta_anchor' ) ); ?>" class="inline-flex items-center gap-3 px-8 py-4 rounded-full bg-burgundy hover:bg-burgundy-dark text-white font-semibold text-base shadow-lg shadow-burgundy/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group">
                            <span><?php echo esc_html( (string) kjs_home( 'hero_cta_label' ) ); ?></span>
                            <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white bg-forest-light aspect-[4/3] sm:aspect-[16/11] lg:aspect-[5/4]">
                        <img src="<?php echo esc_url( $hero_img ); ?>"
                             alt="<?php echo esc_attr( (string) kjs_home( 'hero_script' ) ); ?>"
                             class="w-full h-full object-cover object-center">

                        <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/15 to-transparent"></div>

                        <?php if ( kjs_home_hero_seal_visible() ) : ?>
                        <div class="absolute top-5 left-5 bg-cream-light/95 backdrop-blur-md px-4 py-2.5 rounded-2xl shadow-lg border border-champagne/40 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-burgundy flex items-center justify-center text-white font-serif font-bold text-sm">
                                KJS
                            </div>
                            <div>
                                <?php if ( kjs_home( 'hero_seal_title' ) ) : ?>
                                <div class="text-xs font-extrabold text-burgundy tracking-wider"><?php echo esc_html( (string) kjs_home( 'hero_seal_title' ) ); ?></div>
                                <?php endif; ?>
                                <?php if ( kjs_home( 'hero_seal_sub' ) ) : ?>
                                <div class="text-[11px] text-forest font-medium"><?php echo esc_html( (string) kjs_home( 'hero_seal_sub' ) ); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ( kjs_home_hero_caption_visible() ) : ?>
                        <div class="absolute bottom-5 left-5 right-5 bg-cream-light/95 backdrop-blur-md p-4 sm:p-5 rounded-2xl border border-champagne/40 shadow-lg flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <?php if ( $hero_cap_img ) : ?>
                                <img src="<?php echo esc_url( $hero_cap_img ); ?>"
                                     alt=""
                                     class="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover border-2 border-champagne shrink-0">
                                <?php endif; ?>
                                <?php if ( kjs_home( 'hero_caption_label' ) || kjs_home( 'hero_caption_text' ) ) : ?>
                                <div class="min-w-0">
                                    <?php if ( kjs_home( 'hero_caption_label' ) ) : ?>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-champagne-dark block"><?php echo esc_html( (string) kjs_home( 'hero_caption_label' ) ); ?></span>
                                    <?php endif; ?>
                                    <?php if ( kjs_home( 'hero_caption_text' ) ) : ?>
                                    <p class="text-xs sm:text-sm font-semibold text-stone-800 leading-snug">
                                        <?php echo esc_html( (string) kjs_home( 'hero_caption_text' ) ); ?>
                                    </p>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php if ( kjs_home( 'hero_pill' ) ) : ?>
                            <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full bg-burgundy text-white text-xs font-semibold shrink-0">
                                <?php echo esc_html( (string) kjs_home( 'hero_pill' ) ); ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="core-values" class="relative z-20 -mt-6 sm:-mt-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-soft border border-champagne/30 p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 divide-y md:divide-y-0 md:divide-x divide-champagne/25">
                <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
                <div class="flex items-start gap-4 <?php echo 1 === $i ? 'pt-2 md:pt-0' : 'pt-6 md:pt-0 md:pl-8'; ?>">
                    <div class="w-12 h-12 rounded-2xl <?php echo esc_attr( $value_bg[ $i ] ); ?> flex items-center justify-center shrink-0 border">
                        <?php echo kjs_fa_icon_html( (string) kjs_home( "value_{$i}_icon" ), 'text-2xl' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </div>
                    <div>
                        <h2 class="font-serif font-bold text-lg text-burgundy"><?php echo esc_html( (string) kjs_home( "value_{$i}_title" ) ); ?></h2>
                        <p class="text-sm text-stone-600 mt-1 leading-relaxed">
                            <?php echo esc_html( (string) kjs_home( "value_{$i}_text" ) ); ?>
                        </p>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <section id="journey" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="kjs-journey-head text-center max-w-6xl mx-auto mb-14 space-y-3">
            <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-forest bg-forest-light px-4 py-1.5 rounded-full">
                <?php echo esc_html( (string) kjs_home( 'journey_badge' ) ); ?>
            </span>
            <h2 class="font-serif text-3xl sm:text-4xl font-extrabold text-burgundy">
                <?php echo esc_html( (string) kjs_home( 'journey_title' ) ); ?>
            </h2>
            <p class="text-stone-600 text-base leading-relaxed">
                <?php echo esc_html( (string) kjs_home( 'journey_desc' ) ); ?>
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7 relative">
            <?php for ( $i = 1; $i <= 4; $i++ ) :
				$jimg = kjs_home_img_url( kjs_home( "journey_{$i}_image_id" ), 'large', $journey_fb[ $i ] );
				?>
            <div class="group bg-white rounded-3xl overflow-hidden shadow-card hover:shadow-xl border border-champagne/25 transition-all duration-300 flex flex-col">
                <div class="relative h-52 overflow-hidden">
                    <img src="<?php echo esc_url( $jimg ); ?>"
                         alt="<?php echo esc_attr( (string) kjs_home( "journey_{$i}_title" ) ); ?>"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-3.5 left-3.5 bg-burgundy text-white font-serif font-bold text-sm px-3.5 py-1 rounded-full shadow-md">
                        <?php echo esc_html( sprintf( '%02d', $i ) ); ?>
                    </div>
                    <span class="absolute bottom-3 left-3 bg-black/60 backdrop-blur-sm text-white text-[11px] font-medium px-2.5 py-1 rounded-lg">
                        <?php echo esc_html( (string) kjs_home( "journey_{$i}_place" ) ); ?>
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="font-serif font-bold text-xl text-burgundy mb-2"><?php echo esc_html( (string) kjs_home( "journey_{$i}_title" ) ); ?></h3>
                        <p class="text-sm text-stone-600 leading-relaxed">
                            <?php echo esc_html( (string) kjs_home( "journey_{$i}_text" ) ); ?>
                        </p>
                    </div>
                    <?php if ( 3 === $i ) : ?>
                    <div class="pt-3 border-t border-cream-dark flex items-center justify-between text-xs font-semibold">
                        <span class="text-forest flex items-center gap-1.5">
                            <?php echo kjs_fa_icon_html( (string) kjs_home( "journey_{$i}_icon" ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( (string) kjs_home( "journey_{$i}_foot" ) ); ?>
                        </span>
                        <a href="#certifications" class="text-burgundy underline hover:text-burgundy-dark">Xem hồ sơ →</a>
                    </div>
                    <?php else : ?>
                    <div class="pt-3 border-t border-cream-dark flex items-center gap-2 text-xs font-semibold text-forest">
                        <?php echo kjs_fa_icon_html( (string) kjs_home( "journey_{$i}_icon" ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        <span><?php echo esc_html( (string) kjs_home( "journey_{$i}_foot" ) ); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </section>

    <?php
	$kjs_home_products_context = 'desktop';
	include get_theme_file_path( 'template-parts/home/products.php' );
	?>

    <section id="certifications" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14 space-y-3">
            <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-burgundy bg-burgundy-soft px-4 py-1.5 rounded-full">
                <?php echo esc_html( (string) kjs_home( 'certs_badge' ) ); ?>
            </span>
            <h2 class="font-serif text-3xl sm:text-4xl font-extrabold text-burgundy">
                <?php echo esc_html( (string) kjs_home( 'certs_title' ) ); ?>
            </h2>
            <p class="text-stone-600 text-base">
                <?php echo esc_html( (string) kjs_home( 'certs_desc' ) ); ?>
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">
            <div class="lg:col-span-5 flex flex-col">
                <div class="bg-white rounded-3xl p-4 sm:p-5 shadow-card border border-champagne/30 flex-1 flex flex-col justify-between">
                    <div
                        class="relative rounded-2xl overflow-hidden aspect-video lg:aspect-[4/3] bg-stone-900 group cursor-pointer"
                        data-kjs-youtube="<?php echo esc_url( $certs_yt ); ?>"
                        onclick="typeof openVideoModal==='function'&&openVideoModal(this.getAttribute('data-kjs-youtube')||'')"
                    >
                        <img src="<?php echo esc_url( $certs_vid ); ?>"
                             alt="<?php echo esc_attr( (string) kjs_home( 'certs_video_title' ) ); ?>"
                             class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-black/30"></div>

                        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between text-white">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-burgundy border border-white/40 flex items-center justify-center text-[10px] font-bold">KJS</div>
                                <span class="text-xs sm:text-sm font-medium line-clamp-1 drop-shadow">
                                    <?php echo esc_html( (string) kjs_home( 'certs_video_title' ) ); ?>
                                </span>
                            </div>
                        </div>

                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-16 h-12 rounded-2xl bg-red-600 group-hover:bg-burgundy text-white flex items-center justify-center shadow-xl group-hover:scale-110 transition-all">
                                <i data-lucide="play" class="w-7 h-7 fill-current ml-0.5"></i>
                            </div>
                        </div>

                        <div class="absolute bottom-3.5 left-3.5 bg-black/75 text-white text-xs px-3 py-1.5 rounded-lg flex items-center gap-2">
                            <i data-lucide="video" class="w-3.5 h-3.5 text-champagne-light"></i>
                            <span><?php echo esc_html( (string) kjs_home( 'certs_video_note' ) ); ?></span>
                        </div>
                    </div>

                    <div class="mt-5 p-4 rounded-2xl bg-cream border border-champagne/30 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-forest flex items-center gap-1.5">
                                <i data-lucide="qr-code" class="w-4 h-4"></i> Thông tin lô hàng hiện tại
                            </span>
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-forest text-white">Đang lưu hành</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs text-stone-700 pt-1">
                            <div><span class="text-stone-500">Mã lô (Batch):</span> <strong class="text-burgundy"><?php echo esc_html( (string) kjs_home( 'certs_batch_code' ) ); ?></strong></div>
                            <div><span class="text-stone-500">Vùng nguyên liệu:</span> <strong><?php echo esc_html( (string) kjs_home( 'certs_batch_region' ) ); ?></strong></div>
                            <div><span class="text-stone-500">Ngày thu hoạch:</span> <strong><?php echo esc_html( (string) kjs_home( 'certs_batch_harvest' ) ); ?></strong></div>
                            <div><span class="text-stone-500">Ngày nhập khẩu:</span> <strong><?php echo esc_html( (string) kjs_home( 'certs_batch_import' ) ); ?></strong></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col justify-between space-y-4">
                <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
                <div class="bg-white rounded-2xl p-5 shadow-card border border-champagne/25 hover:border-burgundy/40 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl <?php echo esc_attr( $doc_bg[ $i ] ); ?> flex items-center justify-center shrink-0">
                            <i data-lucide="<?php echo esc_attr( $doc_icons[ $i ] ); ?>" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-bold text-base text-stone-900"><?php echo esc_html( (string) kjs_home( "certs_doc_{$i}_title" ) ); ?></h3>
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-forest-light text-forest"><?php echo esc_html( (string) kjs_home( "certs_doc_{$i}_badge" ) ); ?></span>
                            </div>
                            <p class="text-xs text-stone-600 mt-1">
                                <?php echo esc_html( (string) kjs_home( "certs_doc_{$i}_text" ) ); ?>
                            </p>
                            <?php
							kjs_echo_cert_doc_issuer_code(
								(string) kjs_home( "certs_doc_{$i}_issuer" ),
								(string) kjs_home( "certs_doc_{$i}_code" ),
								(string) kjs_home( "certs_doc_{$i}_meta" )
							);
							?>
                        </div>
                    </div>
                    <button type="button" onclick="openDocModal('<?php echo esc_js( $doc_keys[ $i ] ); ?>')" class="shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-cream hover:bg-burgundy text-burgundy hover:text-white border border-burgundy/25 text-xs font-semibold transition-colors">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                        <span>Xem bản gốc</span>
                    </button>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <section id="b2b-section" class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl bg-burgundy overflow-hidden shadow-2xl border-2 border-champagne/50 p-8 sm:p-12 lg:p-16 text-cream-light">
            <div class="absolute top-0 right-0 w-72 h-72 bg-champagne/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-forest/25 rounded-full blur-3xl translate-y-1/2 -translate-x-1/3 pointer-events-none"></div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-champagne/40 text-champagne-light text-xs font-bold uppercase tracking-widest">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        <span><?php echo esc_html( (string) kjs_home( 'b2b_badge' ) ); ?></span>
                    </div>

                    <h2 class="font-serif text-3xl sm:text-4xl font-extrabold text-white leading-tight">
                        <?php echo esc_html( (string) kjs_home( 'b2b_title' ) ); ?>
                    </h2>

                    <p class="text-base sm:text-lg text-cream/90 leading-relaxed">
                        <?php echo esc_html( (string) kjs_home( 'b2b_text' ) ); ?>
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                        <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/15">
                            <div class="text-champagne-light font-serif font-bold text-xl"><?php echo esc_html( (string) kjs_home( "b2b_stat_{$i}_value" ) ); ?></div>
                            <div class="text-xs text-cream/90 mt-1"><?php echo esc_html( (string) kjs_home( "b2b_stat_{$i}_text" ) ); ?></div>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-cream-light text-stone-800 rounded-2xl p-6 sm:p-8 shadow-xl border border-champagne/50 space-y-4">
                        <h3 class="font-serif font-bold text-xl text-burgundy"><?php echo esc_html( (string) kjs_home( 'b2b_box_title' ) ); ?></h3>
                        <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                            <?php echo esc_html( (string) kjs_home( 'b2b_box_text' ) ); ?>
                        </p>

                        <div class="space-y-3 pt-2">
                            <button type="button" onclick="openB2BModal(<?php echo esc_attr( wp_json_encode( (string) kjs_home( 'b2b_btn_1' ) ) ); ?>)" class="w-full flex items-center justify-between px-5 py-3.5 rounded-xl bg-burgundy hover:bg-burgundy-dark text-white font-semibold text-sm shadow-md transition-all group">
                                <span class="flex items-center gap-2.5">
                                    <i data-lucide="store" class="w-4 h-4 text-champagne-light"></i>
                                    <?php echo esc_html( (string) kjs_home( 'b2b_btn_1' ) ); ?>
                                </span>
                                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                            </button>

                            <button type="button" onclick="openB2BModal(<?php echo esc_attr( wp_json_encode( (string) kjs_home( 'b2b_btn_2' ) ) ); ?>)" class="w-full flex items-center justify-between px-5 py-3.5 rounded-xl bg-cream hover:bg-cream-dark text-burgundy border border-burgundy/30 font-semibold text-sm transition-all group">
                                <span class="flex items-center gap-2.5">
                                    <i data-lucide="file-spreadsheet" class="w-4 h-4 text-burgundy"></i>
                                    <?php echo esc_html( (string) kjs_home( 'b2b_btn_2' ) ); ?>
                                </span>
                                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                            </button>

                            <button type="button" onclick="openB2BModal(<?php echo esc_attr( wp_json_encode( (string) kjs_home( 'b2b_btn_3' ) ) ); ?>)" class="w-full flex items-center justify-between px-5 py-3.5 rounded-xl bg-forest hover:bg-forest-dark text-white font-semibold text-sm shadow-sm transition-all group">
                                <span class="flex items-center gap-2.5">
                                    <i data-lucide="ship" class="w-4 h-4 text-champagne-light"></i>
                                    <?php echo esc_html( (string) kjs_home( 'b2b_btn_3' ) ); ?>
                                </span>
                                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
