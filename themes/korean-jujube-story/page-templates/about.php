<?php
/**
 * Template Name: Về chúng tôi
 * Template Post Type: page
 *
 * About page — centered open letter + orchard/factory images.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m            = kjs_get_about_meta();
$company      = trim( (string) ( $m['letter_company'] ?: kjs_get_option( 'company_name' ) ) );
$orchard_fb   = 'https://images.unsplash.com/photo-1596591606975-97ee5cef3a1e?auto=format&fit=crop&w=1400&q=85';
$factory_fb   = 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1400&q=85';
$orchard_url  = kjs_about_img_url( $m['orchard_image_id'], 'large', $orchard_fb );
$factory_url  = kjs_about_img_url( $m['factory_image_id'], 'large', $factory_fb );
$letter_paras = preg_split( "/\n\s*\n/", trim( (string) $m['letter_body'] ) );
if ( ! is_array( $letter_paras ) || ! $letter_paras ) {
	$letter_paras = array( (string) $m['letter_body'] );
}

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
		<div class="kjs-about-letter__body">
			<?php foreach ( $letter_paras as $para ) : ?>
				<?php if ( '' !== trim( (string) $para ) ) : ?>
				<p><?php echo esc_html( trim( (string) $para ) ); ?></p>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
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

<section class="kjs-page-section kjs-about-gallery" aria-label="<?php echo esc_attr__( 'Hình ảnh vùng trồng và nhà máy', 'korean-jujube-story' ); ?>">
	<figure class="kjs-about-gallery__item">
		<div class="kjs-about-gallery__frame">
			<img
				src="<?php echo esc_url( $orchard_url ); ?>"
				alt="<?php echo esc_attr( (string) $m['orchard_alt'] ); ?>"
				loading="lazy"
				decoding="async"
			>
		</div>
		<?php if ( $m['orchard_caption'] ) : ?>
		<figcaption><?php echo esc_html( (string) $m['orchard_caption'] ); ?></figcaption>
		<?php endif; ?>
	</figure>
	<figure class="kjs-about-gallery__item">
		<div class="kjs-about-gallery__frame">
			<img
				src="<?php echo esc_url( $factory_url ); ?>"
				alt="<?php echo esc_attr( (string) $m['factory_alt'] ); ?>"
				loading="lazy"
				decoding="async"
			>
		</div>
		<?php if ( $m['factory_caption'] ) : ?>
		<figcaption><?php echo esc_html( (string) $m['factory_caption'] ); ?></figcaption>
		<?php endif; ?>
	</figure>
</section>
<?php
$html = ob_get_clean();
kjs_render_page_shell(
	static function () use ( $html ): void {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
);
get_footer();
