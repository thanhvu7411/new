<?php
/**
 * Template Name: Sản phẩm Siêu Phong
 * Template Post Type: page
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$meta     = sp_get_products_meta( (int) get_the_ID() );
$anchors  = sp_product_section_anchors();
$hero_url = sp_products_image_url( $meta['hero_image'] );
$redirect = function_exists( 'sp_product_anchor_redirect_map' ) ? sp_product_anchor_redirect_map() : array();
?>
<main class="inner-page products-page">
	<section class="inner-hero">
		<?php if ( $hero_url ) : ?>
			<img class="bg" src="<?php echo esc_url( $hero_url ); ?>" alt="">
		<?php endif; ?>
		<div class="container">
			<p class="eyebrow"><?php echo esc_html( (string) $meta['hero_eyebrow'] ); ?></p>
			<h1><?php echo esc_html( (string) $meta['hero_title'] ); ?></h1>
			<?php if ( '' !== trim( (string) $meta['hero_text'] ) ) : ?>
				<p class="inner-lead"><?php echo esc_html( (string) $meta['hero_text'] ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="section products-services">
		<div class="container">
			<div class="cards4">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
					<?php
					$card      = function_exists( 'sp_product_service_listing_card' ) ? sp_product_service_listing_card( $i ) : $meta['sections'][ $i ];
					$image_url = sp_products_image_url( $card['image'] );
					if ( '' === $image_url ) {
						$image_url = sp_home_image( "sol_{$i}_image" );
					}
					$title = sp_product_plain_title( (string) $card['title'] );
					$url   = sp_product_service_url( $i );
					?>
					<a class="sol-card-link" href="<?php echo esc_url( $url ); ?>">
						<figure class="sol-card">
							<?php if ( $image_url ) : ?>
								<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $title ); ?>">
							<?php endif; ?>
							<figcaption>
								<h2><?php echo esc_html( $title ); ?></h2>
							</figcaption>
						</figure>
					</a>
				<?php endfor; ?>
			</div>
		</div>
	</section>
</main>
<?php if ( $redirect ) : ?>
<script>
(function () {
	var map = <?php echo wp_json_encode( $redirect ); ?>;
	var hash = (location.hash || '').replace(/^#/, '');
	if (hash && map[hash]) {
		location.replace(map[hash]);
	}
})();
</script>
<?php endif; ?>
<?php
get_footer();
