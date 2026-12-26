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

                    <?php if ( kjs_home_filled( 'hero_script' ) || kjs_home_filled( 'hero_title' ) ) : ?>
                    <div class="space-y-3">
                        <?php if ( kjs_home_filled( 'hero_script' ) ) : ?>
                        <p class="font-script text-3xl sm:text-4xl text-burgundy/90 font-semibold">
                            <?php echo esc_html( (string) kjs_home( 'hero_script' ) ); ?>
                        </p>
                        <?php endif; ?>
                        <?php if ( kjs_home_filled( 'hero_title' ) ) : ?>
                        <h1 class="font-serif text-4xl sm:text-5xl lg:text-[54px] font-extrabold text-burgundy leading-[1.15] tracking-tight">
                            <?php echo nl2br( esc_html( (string) kjs_home( 'hero_title' ) ) ); ?>
                        </h1>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <?php if ( kjs_home_filled( 'hero_text' ) ) : ?>
                    <p class="text-base sm:text-lg text-stone-700 leading-relaxed max-w-xl pt-1 font-normal">
                        <?php echo esc_html( (string) kjs_home( 'hero_text' ) ); ?>
                    </p>
                    <?php endif; ?>

                    <?php if ( kjs_home_filled( 'hero_cta_label' ) ) : ?>
                    <div class="pt-3">
                        <a href="<?php echo esc_url( function_exists( 'kjs_home_hero_cta_url' ) ? kjs_home_hero_cta_url() : (string) kjs_home( 'hero_cta_anchor' ) ); ?>" class="inline-flex items-center gap-3 px-8 py-4 rounded-full bg-burgundy hover:bg-burgundy-dark text-white font-semibold text-base shadow-lg shadow-burgundy/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group">
                            <span><?php echo esc_html( (string) kjs_home( 'hero_cta_label' ) ); ?></span>
                            <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                    <?php endif; ?>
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

    <?php
	$value_indexes = array();
	for ( $i = 1; $i <= 3; $i++ ) {
		if ( kjs_home_filled( "value_{$i}_title" ) || kjs_home_filled( "value_{$i}_text" ) ) {
			$value_indexes[] = $i;
		}
	}
	if ( $value_indexes ) :
		?>
    <section id="core-values" class="relative z-20 -mt-6 sm:-mt-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-soft border border-champagne/30 p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 divide-y md:divide-y-0 md:divide-x divide-champagne/25">
                <?php foreach ( $value_indexes as $pos => $i ) : ?>
                <div class="flex items-start gap-4 <?php echo 0 === $pos ? 'pt-2 md:pt-0' : 'pt-6 md:pt-0 md:pl-8'; ?>">
                    <div class="w-12 h-12 rounded-2xl <?php echo esc_attr( $value_bg[ $i ] ); ?> flex items-center justify-center shrink-0 border">
                        <?php echo kjs_fa_icon_html( (string) kjs_home( "value_{$i}_icon" ), 'text-2xl' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </div>
                    <div>
                        <?php if ( kjs_home_filled( "value_{$i}_title" ) ) : ?>
                        <h2 class="font-serif font-bold text-lg text-burgundy"><?php echo esc_html( (string) kjs_home( "value_{$i}_title" ) ); ?></h2>
                        <?php endif; ?>
                        <?php if ( kjs_home_filled( "value_{$i}_text" ) ) : ?>
                        <p class="text-sm text-stone-600 mt-1 leading-relaxed">
                            <?php echo esc_html( (string) kjs_home( "value_{$i}_text" ) ); ?>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
	<?php endif; ?>

    <section id="journey" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if ( kjs_home_filled( 'journey_badge' ) || kjs_home_filled( 'journey_title' ) || kjs_home_filled( 'journey_desc' ) ) : ?>
        <div class="kjs-journey-head text-center max-w-6xl mx-auto mb-14 space-y-3">
            <?php if ( kjs_home_filled( 'journey_badge' ) ) : ?>
            <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-forest bg-forest-light px-4 py-1.5 rounded-full">
                <?php echo esc_html( (string) kjs_home( 'journey_badge' ) ); ?>
            </span>
            <?php endif; ?>
            <?php if ( kjs_home_filled( 'journey_title' ) ) : ?>
            <h2 class="font-serif text-3xl sm:text-4xl font-extrabold text-burgundy">
                <?php echo esc_html( (string) kjs_home( 'journey_title' ) ); ?>
            </h2>
            <?php endif; ?>
            <?php if ( kjs_home_filled( 'journey_desc' ) ) : ?>
            <p class="text-stone-600 text-base leading-relaxed">
                <?php echo esc_html( (string) kjs_home( 'journey_desc' ) ); ?>
            </p>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php
		$journey_cert_href = '#certifications';
		include get_theme_file_path( 'template-parts/home/journey-grid.php' );
		?>
    </section>

    <?php
	$kjs_home_products_context = 'desktop';
	include get_theme_file_path( 'template-parts/home/products.php' );
	?>

    <?php
	get_template_part(
		'template-parts/certs/section',
		null,
		array(
			'source'  => 'home',
			'layout'  => 'desktop',
			'trigger' => 'modal',
		)
	);
	?>

    <?php
	$b2b_has = kjs_home_filled( 'b2b_badge' ) || kjs_home_filled( 'b2b_title' ) || kjs_home_filled( 'b2b_text' )
		|| kjs_home_filled( 'b2b_box_title' ) || kjs_home_filled( 'b2b_box_text' )
		|| kjs_home_filled( 'b2b_btn_1' ) || kjs_home_filled( 'b2b_btn_2' ) || kjs_home_filled( 'b2b_btn_3' );
	for ( $i = 1; $i <= 3 && ! $b2b_has; $i++ ) {
		$b2b_has = kjs_home_filled( "b2b_stat_{$i}_value" ) || kjs_home_filled( "b2b_stat_{$i}_text" );
	}
	if ( $b2b_has ) :
		?>
    <section id="b2b-section" class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl bg-burgundy overflow-hidden shadow-2xl border-2 border-champagne/50 p-8 sm:p-12 lg:p-16 text-cream-light">
            <div class="absolute top-0 right-0 w-72 h-72 bg-champagne/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-forest/25 rounded-full blur-3xl translate-y-1/2 -translate-x-1/3 pointer-events-none"></div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <?php if ( kjs_home_filled( 'b2b_badge' ) ) : ?>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-champagne/40 text-champagne-light text-xs font-bold uppercase tracking-widest">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        <span><?php echo esc_html( (string) kjs_home( 'b2b_badge' ) ); ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if ( kjs_home_filled( 'b2b_title' ) ) : ?>
                    <h2 class="font-serif text-3xl sm:text-4xl font-extrabold text-white leading-tight">
                        <?php echo esc_html( (string) kjs_home( 'b2b_title' ) ); ?>
                    </h2>
                    <?php endif; ?>

                    <?php if ( kjs_home_filled( 'b2b_text' ) ) : ?>
                    <p class="text-base sm:text-lg text-cream/90 leading-relaxed">
                        <?php echo esc_html( (string) kjs_home( 'b2b_text' ) ); ?>
                    </p>
                    <?php endif; ?>

                    <?php
					$b2b_stats = array();
					for ( $i = 1; $i <= 3; $i++ ) {
						if ( kjs_home_filled( "b2b_stat_{$i}_value" ) || kjs_home_filled( "b2b_stat_{$i}_text" ) ) {
							$b2b_stats[] = $i;
						}
					}
					if ( $b2b_stats ) :
						?>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                        <?php foreach ( $b2b_stats as $i ) : ?>
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/15">
                            <?php if ( kjs_home_filled( "b2b_stat_{$i}_value" ) ) : ?>
                            <div class="text-champagne-light font-serif font-bold text-xl"><?php echo esc_html( (string) kjs_home( "b2b_stat_{$i}_value" ) ); ?></div>
                            <?php endif; ?>
                            <?php if ( kjs_home_filled( "b2b_stat_{$i}_text" ) ) : ?>
                            <div class="text-xs text-cream/90 mt-1"><?php echo esc_html( (string) kjs_home( "b2b_stat_{$i}_text" ) ); ?></div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
					<?php endif; ?>
                </div>

                <?php if ( kjs_home_filled( 'b2b_box_title' ) || kjs_home_filled( 'b2b_box_text' ) || kjs_home_filled( 'b2b_btn_1' ) || kjs_home_filled( 'b2b_btn_2' ) || kjs_home_filled( 'b2b_btn_3' ) ) : ?>
                <div class="lg:col-span-5">
                    <div class="bg-cream-light text-stone-800 rounded-2xl p-6 sm:p-8 shadow-xl border border-champagne/50 space-y-4">
                        <?php if ( kjs_home_filled( 'b2b_box_title' ) ) : ?>
                        <h3 class="font-serif font-bold text-xl text-burgundy"><?php echo esc_html( (string) kjs_home( 'b2b_box_title' ) ); ?></h3>
                        <?php endif; ?>
                        <?php if ( kjs_home_filled( 'b2b_box_text' ) ) : ?>
                        <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                            <?php echo esc_html( (string) kjs_home( 'b2b_box_text' ) ); ?>
                        </p>
                        <?php endif; ?>

                        <div class="space-y-3 pt-2">
                            <?php if ( kjs_home_filled( 'b2b_btn_1' ) ) : ?>
                            <button type="button" onclick="openB2BModal(<?php echo esc_attr( wp_json_encode( (string) kjs_home( 'b2b_btn_1' ) ) ); ?>)" class="w-full flex items-center justify-between px-5 py-3.5 rounded-xl bg-burgundy hover:bg-burgundy-dark text-white font-semibold text-sm shadow-md transition-all group">
                                <span class="flex items-center gap-2.5">
                                    <i data-lucide="store" class="w-4 h-4 text-champagne-light"></i>
                                    <?php echo esc_html( (string) kjs_home( 'b2b_btn_1' ) ); ?>
                                </span>
                                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                            </button>
                            <?php endif; ?>

                            <?php if ( kjs_home_filled( 'b2b_btn_2' ) ) : ?>
                            <button type="button" onclick="openB2BModal(<?php echo esc_attr( wp_json_encode( (string) kjs_home( 'b2b_btn_2' ) ) ); ?>)" class="w-full flex items-center justify-between px-5 py-3.5 rounded-xl bg-cream hover:bg-cream-dark text-burgundy border border-burgundy/30 font-semibold text-sm transition-all group">
                                <span class="flex items-center gap-2.5">
                                    <i data-lucide="file-spreadsheet" class="w-4 h-4 text-burgundy"></i>
                                    <?php echo esc_html( (string) kjs_home( 'b2b_btn_2' ) ); ?>
                                </span>
                                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                            </button>
                            <?php endif; ?>

                            <?php if ( kjs_home_filled( 'b2b_btn_3' ) ) : ?>
                            <button type="button" onclick="openB2BModal(<?php echo esc_attr( wp_json_encode( (string) kjs_home( 'b2b_btn_3' ) ) ); ?>)" class="w-full flex items-center justify-between px-5 py-3.5 rounded-xl bg-forest hover:bg-forest-dark text-white font-semibold text-sm shadow-sm transition-all group">
                                <span class="flex items-center gap-2.5">
                                    <i data-lucide="ship" class="w-4 h-4 text-champagne-light"></i>
                                    <?php echo esc_html( (string) kjs_home( 'b2b_btn_3' ) ); ?>
                                </span>
                                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
	<?php endif; ?>
