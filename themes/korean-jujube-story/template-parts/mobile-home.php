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
$journey_fb = array(
	1 => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=600&q=80',
	2 => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=600&q=80',
	3 => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=600&q=80',
	4 => 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=600&q=80',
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

                <?php if ( kjs_home_filled( 'hero_script' ) || kjs_home_filled( 'hero_title' ) || kjs_home_filled( 'hero_text' ) || kjs_home_filled( 'hero_cta_label' ) ) : ?>
                <div class="mt-5 space-y-3 text-left">
                    <?php if ( kjs_home_filled( 'hero_script' ) ) : ?>
                    <p class="font-script text-2xl text-burgundy font-semibold leading-none">
                        <?php echo esc_html( (string) kjs_home( 'hero_script' ) ); ?>
                    </p>
                    <?php endif; ?>
                    <?php if ( kjs_home_filled( 'hero_title' ) ) : ?>
                    <h1 class="font-serif text-[28px] font-extrabold text-burgundy leading-[1.18] tracking-tight">
                        <?php echo nl2br( esc_html( (string) kjs_home( 'hero_title' ) ) ); ?>
                    </h1>
                    <?php endif; ?>
                    <?php if ( kjs_home_filled( 'hero_text' ) ) : ?>
                    <p class="text-[13px] text-stone-700 leading-relaxed pt-0.5">
                        <?php echo esc_html( (string) kjs_home( 'hero_text' ) ); ?>
                    </p>
                    <?php endif; ?>

                    <?php if ( kjs_home_filled( 'hero_cta_label' ) ) : ?>
                    <div class="pt-2">
                        <a href="<?php echo esc_url( function_exists( 'kjs_home_hero_cta_url' ) ? kjs_home_hero_cta_url() : (string) kjs_home( 'hero_cta_anchor' ) ); ?>" class="w-full py-3.5 px-5 rounded-full bg-burgundy hover:bg-burgundy-dark active:scale-[0.98] text-white font-semibold text-sm shadow-lg shadow-burgundy/25 flex items-center justify-center gap-2 transition-all no-underline">
                            <span><?php echo esc_html( (string) kjs_home( 'hero_cta_label' ) ); ?></span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </section>

            <?php
			$value_indexes = array();
			for ( $i = 1; $i <= 3; $i++ ) {
				if ( kjs_home_filled( "value_{$i}_title" ) || kjs_home_filled( "value_{$i}_text" ) ) {
					$value_indexes[] = $i;
				}
			}
			if ( $value_indexes ) :
				?>
            <section class="px-4 py-2">
                <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-champagne/30 grid grid-cols-3 gap-2 text-center divide-x divide-champagne/25">
                    <?php foreach ( $value_indexes as $pos => $i ) : ?>
                    <div class="flex flex-col items-center px-1 <?php echo $pos > 0 ? 'pl-2' : ''; ?>">
                        <div class="w-9 h-9 rounded-xl <?php echo 1 === $i ? 'bg-forest-light text-forest' : ( 2 === $i ? 'bg-burgundy-soft text-burgundy' : 'bg-amber-50 text-champagne-dark' ); ?> flex items-center justify-center mb-1.5">
                            <?php echo kjs_fa_icon_html( (string) kjs_home( "value_{$i}_icon" ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>
                        <?php if ( kjs_home_filled( "value_{$i}_title" ) ) : ?>
                        <span class="text-[11px] font-bold text-burgundy leading-tight"><?php echo esc_html( (string) kjs_home( "value_{$i}_title" ) ); ?></span>
                        <?php endif; ?>
                        <?php if ( kjs_home_filled( "value_{$i}_text" ) ) : ?>
                        <span class="text-[9px] text-stone-500 mt-0.5 leading-tight line-clamp-2"><?php echo esc_html( wp_trim_words( (string) kjs_home( "value_{$i}_text" ), 4, '' ) ); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
			<?php endif; ?>

            <section id="sec-journey" class="px-4 py-7">
                <?php if ( kjs_home_filled( 'journey_badge' ) || kjs_home_filled( 'journey_title' ) || kjs_home_filled( 'journey_desc' ) ) : ?>
                <div class="kjs-journey-head text-center max-w-6xl mx-auto mb-8 space-y-2">
                    <?php if ( kjs_home_filled( 'journey_badge' ) ) : ?>
                    <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-forest bg-forest-light px-4 py-1.5 rounded-full">
                        <?php echo esc_html( (string) kjs_home( 'journey_badge' ) ); ?>
                    </span>
                    <?php endif; ?>
                    <?php if ( kjs_home_filled( 'journey_title' ) ) : ?>
                    <h2 class="font-serif text-2xl font-extrabold text-burgundy m-0">
                        <?php echo esc_html( (string) kjs_home( 'journey_title' ) ); ?>
                    </h2>
                    <?php endif; ?>
                    <?php if ( kjs_home_filled( 'journey_desc' ) ) : ?>
                    <p class="text-sm text-stone-600 leading-relaxed m-0">
                        <?php echo esc_html( (string) kjs_home( 'journey_desc' ) ); ?>
                    </p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <?php
				$journey_cert_href = '#sec-certs';
				$journey_show_text = false;
				include get_theme_file_path( 'template-parts/home/journey-grid.php' );
				?>
            </section>

            <?php
			$kjs_home_products_context = 'mobile';
			include get_theme_file_path( 'template-parts/home/products.php' );
			?>

            <?php
			get_template_part(
				'template-parts/certs/section',
				null,
				array(
					'source'        => 'home',
					'layout'        => 'mobile',
					'section_id'    => 'sec-certs',
					'trigger'       => 'sheet',
				)
			);
			?>

            <?php if ( kjs_home_filled( 'b2b_badge' ) || kjs_home_filled( 'b2b_title' ) || kjs_home_filled( 'b2b_text' ) || kjs_home_filled( 'b2b_btn_1' ) || kjs_home_filled( 'b2b_btn_2' ) || kjs_home_filled( 'b2b_btn_3' ) ) : ?>
            <section id="sec-b2b" class="px-4 py-3">
                <div class="rounded-3xl bg-burgundy text-cream-light p-6 shadow-xl border-2 border-champagne/60 space-y-4 relative overflow-hidden">
                    <?php if ( kjs_home_filled( 'b2b_badge' ) ) : ?>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-champagne/40 text-champagne-light text-[10px] font-bold uppercase tracking-wider">
                        <i data-lucide="handshake" class="w-3 h-3"></i>
                        <span><?php echo esc_html( (string) kjs_home( 'b2b_badge' ) ); ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if ( kjs_home_filled( 'b2b_title' ) ) : ?>
                    <h2 class="font-serif text-xl font-extrabold text-white leading-snug">
                        <?php echo esc_html( (string) kjs_home( 'b2b_title' ) ); ?>
                    </h2>
                    <?php endif; ?>

                    <?php if ( kjs_home_filled( 'b2b_text' ) ) : ?>
                    <p class="text-xs text-cream/90 leading-relaxed">
                        <?php echo esc_html( (string) kjs_home( 'b2b_text' ) ); ?>
                    </p>
                    <?php endif; ?>

                    <div class="space-y-2.5 pt-1">
                        <?php if ( kjs_home_filled( 'b2b_btn_1' ) ) : ?>
                        <button type="button" onclick="openB2BSheet(<?php echo esc_attr( wp_json_encode( (string) kjs_home( 'b2b_btn_1' ) ) ); ?>)" class="w-full py-3.5 px-4 rounded-2xl bg-cream-light text-burgundy font-bold text-xs flex items-center justify-between shadow active:scale-[0.98] transition-all">
                            <span class="flex items-center gap-2">
                                <i data-lucide="store" class="w-4 h-4 text-burgundy"></i>
                                <?php echo esc_html( (string) kjs_home( 'b2b_btn_1' ) ); ?>
                            </span>
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>
                        <?php endif; ?>

                        <?php if ( kjs_home_filled( 'b2b_btn_2' ) ) : ?>
                        <button type="button" onclick="openB2BSheet(<?php echo esc_attr( wp_json_encode( (string) kjs_home( 'b2b_btn_2' ) ) ); ?>)" class="w-full py-3.5 px-4 rounded-2xl bg-white/15 hover:bg-white/20 text-white border border-champagne/50 font-semibold text-xs flex items-center justify-between active:scale-[0.98] transition-all">
                            <span class="flex items-center gap-2">
                                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-champagne-light"></i>
                                <?php echo esc_html( (string) kjs_home( 'b2b_btn_2' ) ); ?>
                            </span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-champagne-light"></i>
                        </button>
                        <?php endif; ?>

                        <?php if ( kjs_home_filled( 'b2b_btn_3' ) ) : ?>
                        <button type="button" onclick="openB2BSheet(<?php echo esc_attr( wp_json_encode( (string) kjs_home( 'b2b_btn_3' ) ) ); ?>)" class="w-full py-3.5 px-4 rounded-2xl bg-forest text-white border border-white/20 font-semibold text-xs flex items-center justify-between shadow active:scale-[0.98] transition-all">
                            <span class="flex items-center gap-2">
                                <i data-lucide="ship" class="w-4 h-4 text-champagne-light"></i>
                                <?php echo esc_html( (string) kjs_home( 'b2b_btn_3' ) ); ?>
                            </span>
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
            <?php endif; ?>
