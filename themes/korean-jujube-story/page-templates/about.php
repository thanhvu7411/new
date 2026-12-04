<?php
/**
 * Template Name: Về chúng tôi
 * Template Post Type: page
 *
 * About page — centered open letter + orchard/factory galleries with lightbox.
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

ob_start();
?>
<header class="kjs-page-header p-6">
	<div class="kjs-page-header__eyebrow">
		<span class="kjs-page-header__rule"></span>
		<span><?php echo esc_html__( 'Thương hiệu', 'korean-jujube-story' ); ?></span>
	</div>
	<h1 class="kjs-page-header__title font-serif"><?php echo esc_html__( 'Về chúng tôi', 'korean-jujube-story' ); ?></h1>
</header>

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

<?php
$sections = array(
	array(
		'title' => (string) $m['orchard_title'],
		'items' => $orchard,
		'slug'  => 'orchard',
	),
	array(
		'title' => (string) $m['factory_title'],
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
	<?php if ( $sec['title'] ) : ?>
	<header class="kjs-about-gallery-sec__head">
		<h2 class="kjs-about-gallery-sec__title font-serif"><?php echo esc_html( $sec['title'] ); ?></h2>
	</header>
	<?php endif; ?>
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
