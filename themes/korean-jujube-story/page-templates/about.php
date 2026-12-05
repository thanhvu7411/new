<?php
/**
 * Template Name: Về chúng tôi
 * Template Post Type: page
 *
 * About page — letter, mission, values, milestones, galleries, promises, CTA.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m           = kjs_get_about_meta();
$company     = trim( (string) ( $m['letter_company'] ?: kjs_get_option( 'company_name' ) ) );
$orchard_fb  = 'https://images.unsplash.com/photo-1596591606975-97ee5cef3a1e?auto=format&fit=crop&w=1400&q=85';
$factory_fb  = 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1400&q=85';
$orchard     = kjs_about_gallery_items( $m['orchard_ids'], $orchard_fb );
$factory     = kjs_about_gallery_items( $m['factory_ids'], $factory_fb );
$letter_html = kjs_about_letter_html( (string) $m['letter_body'] );
$shop_url    = function_exists( 'kjs_shop_url' ) ? kjs_shop_url() : home_url( '/cua-hang/' );
$contact     = get_page_by_path( 'lien-he' );
$contact_url = $contact ? get_permalink( $contact ) : home_url( '/lien-he/' );
$cta1_url    = trim( (string) $m['cta_btn_1_url'] ) !== '' ? (string) $m['cta_btn_1_url'] : $shop_url;
$cta2_url    = trim( (string) $m['cta_btn_2_url'] ) !== '' ? (string) $m['cta_btn_2_url'] : $contact_url;

ob_start();
kjs_render_page_header(
	array(
		'eyebrow' => __( 'Thương hiệu', 'korean-jujube-story' ),
		'title'   => __( 'Về chúng tôi', 'korean-jujube-story' ),
		'desc'    => __( 'Câu chuyện từ vườn táo Boeun đến bàn ăn Việt Nam — minh bạch nguồn gốc trên từng lô hàng.', 'korean-jujube-story' ),
	)
);
?>

<section class="kjs-page-section kjs-about-letter">
	<article class="kjs-about-letter__card">
		<?php if ( $m['letter_eyebrow'] ) : ?>
		<span class="kjs-about-letter__eyebrow"><?php echo esc_html( (string) $m['letter_eyebrow'] ); ?></span>
		<?php endif; ?>
		<?php if ( $m['letter_title'] ) : ?>
		<h2 class="kjs-about-letter__title font-serif"><?php echo esc_html( (string) $m['letter_title'] ); ?></h2>
		<?php endif; ?>
		<?php if ( $letter_html ) : ?>
		<div class="kjs-about-letter__body">
			<?php echo $letter_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
		<?php endif; ?>
		<footer class="kjs-about-letter__sign">
			<?php if ( $m['letter_signoff'] ) : ?>
			<p class="kjs-about-letter__signoff"><?php echo esc_html( (string) $m['letter_signoff'] ); ?></p>
			<?php endif; ?>
			<?php if ( $m['letter_signature'] ) : ?>
			<p class="kjs-about-letter__signature"><?php echo esc_html( (string) $m['letter_signature'] ); ?></p>
			<?php endif; ?>
			<?php if ( $company ) : ?>
			<p class="kjs-about-letter__company"><?php echo esc_html( $company ); ?></p>
			<?php endif; ?>
		</footer>
	</article>
</section>

<?php if ( $m['mission_title'] || $m['mission_text'] ) : ?>
<section class="kjs-page-section kjs-about-mission">
	<div class="kjs-about-mission__inner">
		<?php if ( $m['mission_badge'] ) : ?>
		<span class="kjs-about-kicker"><?php echo esc_html( (string) $m['mission_badge'] ); ?></span>
		<?php endif; ?>
		<?php if ( $m['mission_title'] ) : ?>
		<h2 class="kjs-about-mission__title font-serif"><?php echo esc_html( (string) $m['mission_title'] ); ?></h2>
		<?php endif; ?>
		<?php if ( $m['mission_text'] ) : ?>
		<p class="kjs-about-mission__text"><?php echo esc_html( (string) $m['mission_text'] ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<section class="kjs-page-section kjs-about-values">
	<header class="kjs-about-sec-head">
		<?php if ( $m['values_badge'] ) : ?>
		<span class="kjs-about-kicker"><?php echo esc_html( (string) $m['values_badge'] ); ?></span>
		<?php endif; ?>
		<?php if ( $m['values_title'] ) : ?>
		<h2 class="kjs-about-sec-head__title font-serif"><?php echo esc_html( (string) $m['values_title'] ); ?></h2>
		<?php endif; ?>
		<?php if ( $m['values_desc'] ) : ?>
		<p class="kjs-about-sec-head__desc"><?php echo esc_html( (string) $m['values_desc'] ); ?></p>
		<?php endif; ?>
	</header>
	<div class="kjs-about-values__grid">
		<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
			<?php if ( ! $m[ "value_{$i}_title" ] && ! $m[ "value_{$i}_text" ] ) { continue; } ?>
		<article class="kjs-about-value">
			<span class="kjs-about-value__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
			<?php if ( $m[ "value_{$i}_title" ] ) : ?>
			<h3 class="kjs-about-value__title font-serif"><?php echo esc_html( (string) $m[ "value_{$i}_title" ] ); ?></h3>
			<?php endif; ?>
			<?php if ( $m[ "value_{$i}_text" ] ) : ?>
			<p class="kjs-about-value__text"><?php echo esc_html( (string) $m[ "value_{$i}_text" ] ); ?></p>
			<?php endif; ?>
		</article>
		<?php endfor; ?>
	</div>
</section>

<section class="kjs-page-section kjs-about-miles">
	<header class="kjs-about-sec-head">
		<?php if ( $m['milestones_badge'] ) : ?>
		<span class="kjs-about-kicker"><?php echo esc_html( (string) $m['milestones_badge'] ); ?></span>
		<?php endif; ?>
		<?php if ( $m['milestones_title'] ) : ?>
		<h2 class="kjs-about-sec-head__title font-serif"><?php echo esc_html( (string) $m['milestones_title'] ); ?></h2>
		<?php endif; ?>
		<?php if ( $m['milestones_desc'] ) : ?>
		<p class="kjs-about-sec-head__desc"><?php echo esc_html( (string) $m['milestones_desc'] ); ?></p>
		<?php endif; ?>
	</header>
	<ol class="kjs-about-miles__list">
		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
			<?php if ( ! $m[ "mile_{$i}_title" ] && ! $m[ "mile_{$i}_text" ] ) { continue; } ?>
		<li class="kjs-about-mile">
			<?php if ( $m[ "mile_{$i}_year" ] ) : ?>
			<span class="kjs-about-mile__year"><?php echo esc_html( (string) $m[ "mile_{$i}_year" ] ); ?></span>
			<?php endif; ?>
			<div class="kjs-about-mile__body">
				<?php if ( $m[ "mile_{$i}_title" ] ) : ?>
				<h3 class="kjs-about-mile__title font-serif"><?php echo esc_html( (string) $m[ "mile_{$i}_title" ] ); ?></h3>
				<?php endif; ?>
				<?php if ( $m[ "mile_{$i}_text" ] ) : ?>
				<p class="kjs-about-mile__text"><?php echo esc_html( (string) $m[ "mile_{$i}_text" ] ); ?></p>
				<?php endif; ?>
			</div>
		</li>
		<?php endfor; ?>
	</ol>
</section>

<?php
$sections = array(
	array(
		'title' => (string) $m['orchard_title'],
		'desc'  => (string) $m['orchard_desc'],
		'items' => $orchard,
		'slug'  => 'orchard',
	),
	array(
		'title' => (string) $m['factory_title'],
		'desc'  => (string) $m['factory_desc'],
		'items' => $factory,
		'slug'  => 'factory',
	),
);
foreach ( $sections as $sec ) :
	if ( ! $sec['items'] ) {
		continue;
	}
	?>
<section class="kjs-page-section kjs-about-gallery-sec" id="about-<?php echo esc_attr( $sec['slug'] ); ?>">
	<header class="kjs-about-gallery-sec__head">
		<?php if ( $sec['title'] ) : ?>
		<h2 class="kjs-about-gallery-sec__title font-serif"><?php echo esc_html( $sec['title'] ); ?></h2>
		<?php endif; ?>
		<?php if ( $sec['desc'] ) : ?>
		<p class="kjs-about-gallery-sec__desc"><?php echo esc_html( $sec['desc'] ); ?></p>
		<?php endif; ?>
	</header>
	<div class="kjs-about-gallery-grid" data-kjs-lightbox-gallery>
		<?php foreach ( $sec['items'] as $item ) : ?>
		<a
			class="kjs-about-gallery-grid__item"
			href="<?php echo esc_url( $item['full'] ); ?>"
			data-kjs-lightbox
			data-alt="<?php echo esc_attr( $item['alt'] ); ?>"
		>
			<img
				src="<?php echo esc_url( $item['thumb'] ); ?>"
				alt="<?php echo esc_attr( $item['alt'] ); ?>"
				loading="lazy"
				decoding="async"
			>
		</a>
		<?php endforeach; ?>
	</div>
</section>
	<?php
endforeach;
?>

<section class="kjs-page-section kjs-about-promises">
	<header class="kjs-about-sec-head">
		<?php if ( $m['promise_badge'] ) : ?>
		<span class="kjs-about-kicker"><?php echo esc_html( (string) $m['promise_badge'] ); ?></span>
		<?php endif; ?>
		<?php if ( $m['promise_title'] ) : ?>
		<h2 class="kjs-about-sec-head__title font-serif"><?php echo esc_html( (string) $m['promise_title'] ); ?></h2>
		<?php endif; ?>
		<?php if ( $m['promise_desc'] ) : ?>
		<p class="kjs-about-sec-head__desc"><?php echo esc_html( (string) $m['promise_desc'] ); ?></p>
		<?php endif; ?>
	</header>
	<div class="kjs-about-promises__grid">
		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
			<?php if ( ! $m[ "promise_{$i}_title" ] && ! $m[ "promise_{$i}_text" ] ) { continue; } ?>
		<article class="kjs-about-promise">
			<span class="kjs-about-promise__mark" aria-hidden="true">✓</span>
			<div>
				<?php if ( $m[ "promise_{$i}_title" ] ) : ?>
				<h3 class="kjs-about-promise__title"><?php echo esc_html( (string) $m[ "promise_{$i}_title" ] ); ?></h3>
				<?php endif; ?>
				<?php if ( $m[ "promise_{$i}_text" ] ) : ?>
				<p class="kjs-about-promise__text"><?php echo esc_html( (string) $m[ "promise_{$i}_text" ] ); ?></p>
				<?php endif; ?>
			</div>
		</article>
		<?php endfor; ?>
	</div>
</section>

<?php if ( $m['cta_title'] || $m['cta_text'] ) : ?>
<section class="kjs-page-section kjs-about-cta">
	<div class="kjs-about-cta__inner">
		<?php if ( $m['cta_title'] ) : ?>
		<h2 class="kjs-about-cta__title font-serif"><?php echo esc_html( (string) $m['cta_title'] ); ?></h2>
		<?php endif; ?>
		<?php if ( $m['cta_text'] ) : ?>
		<p class="kjs-about-cta__text"><?php echo esc_html( (string) $m['cta_text'] ); ?></p>
		<?php endif; ?>
		<div class="kjs-about-cta__actions">
			<?php if ( $m['cta_btn_1'] ) : ?>
			<a class="kjs-about-cta__btn kjs-about-cta__btn--primary" href="<?php echo esc_url( $cta1_url ); ?>"><?php echo esc_html( (string) $m['cta_btn_1'] ); ?></a>
			<?php endif; ?>
			<?php if ( $m['cta_btn_2'] ) : ?>
			<a class="kjs-about-cta__btn kjs-about-cta__btn--ghost" href="<?php echo esc_url( $cta2_url ); ?>"><?php echo esc_html( (string) $m['cta_btn_2'] ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<div id="kjs-lightbox" class="kjs-lightbox" hidden>
	<button type="button" class="kjs-lightbox__close" data-kjs-lightbox-close aria-label="<?php echo esc_attr__( 'Đóng', 'korean-jujube-story' ); ?>">&times;</button>
	<button type="button" class="kjs-lightbox__nav kjs-lightbox__nav--prev" data-kjs-lightbox-prev aria-label="<?php echo esc_attr__( 'Ảnh trước', 'korean-jujube-story' ); ?>">&#10094;</button>
	<figure class="kjs-lightbox__figure">
		<img src="" alt="" data-kjs-lightbox-img>
		<figcaption data-kjs-lightbox-cap></figcaption>
	</figure>
	<button type="button" class="kjs-lightbox__nav kjs-lightbox__nav--next" data-kjs-lightbox-next aria-label="<?php echo esc_attr__( 'Ảnh sau', 'korean-jujube-story' ); ?>">&#10095;</button>
	<div class="kjs-lightbox__backdrop" data-kjs-lightbox-close></div>
</div>
<?php
$html = ob_get_clean();
kjs_render_page_shell(
	static function () use ( $html ): void {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
);
get_footer();
