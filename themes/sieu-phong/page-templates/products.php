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

	<nav class="product-jump" aria-label="Dịch vụ">
		<div class="container product-jump-row">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<a href="#<?php echo esc_attr( $anchors[ $i ] ); ?>"><?php echo esc_html( wp_strip_all_tags( str_replace( array( "\r\n", "\n", "\r" ), ' ', (string) $meta['sections'][ $i ]['title'] ) ) ); ?></a>
			<?php endfor; ?>
		</div>
	</nav>

	<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
		<?php
		$section   = $meta['sections'][ $i ];
		$image_url = sp_products_image_url( $section['image'] );
		if ( '' === $image_url ) {
			$image_url = sp_home_image( "sol_{$i}_image" );
		}
		?>
		<section class="product-service" id="<?php echo esc_attr( $anchors[ $i ] ); ?>">
			<div class="container">
				<div class="product-service-grid<?php echo 0 === $i % 2 ? ' is-flip' : ''; ?>">
					<div class="product-service-media">
						<?php if ( $image_url ) : ?>
							<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( wp_strip_all_tags( (string) $section['title'] ) ); ?>">
						<?php endif; ?>
					</div>
					<div class="product-service-copy">
						<h2><?php echo nl2br( esc_html( (string) $section['title'] ) ); ?></h2>
						<p><?php echo esc_html( (string) $section['text'] ); ?></p>
						<a class="btn btn-blue" href="<?php echo esc_url( sp_home_link( (string) sp_get_option( 'quote_url' ) ) ); ?>">Liên hệ tư vấn</a>
					</div>
				</div>

				<?php if ( ! empty( $section['brand_ids'] ) ) : ?>
					<div class="product-block">
						<h3>Thương hiệu</h3>
						<div class="product-brands">
							<?php foreach ( $section['brand_ids'] as $brand_id ) : ?>
								<?php
								$brand_id = (int) $brand_id;
								$logo     = sp_brand_logo_url( $brand_id );
								$title    = get_the_title( $brand_id );
								?>
								<a href="<?php echo esc_url( get_permalink( $brand_id ) ); ?>">
									<?php if ( $logo ) : ?>
										<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( $title ); ?>">
									<?php else : ?>
										<span><?php echo esc_html( $title ); ?></span>
									<?php endif; ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<div class="product-block">
					<h3>Sản phẩm</h3>
					<div class="product-shots">
						<?php foreach ( $section['images'] as $shot_id ) : ?>
							<?php
							$shot_url = sp_products_image_url( $shot_id );
							if ( '' === $shot_url ) {
								continue;
							}
							$shot_alt = (string) get_post_meta( (int) $shot_id, '_wp_attachment_image_alt', true );
							if ( '' === $shot_alt ) {
								$shot_alt = wp_strip_all_tags( (string) $section['title'] );
							}
							?>
							<figure>
								<img src="<?php echo esc_url( $shot_url ); ?>" alt="<?php echo esc_attr( $shot_alt ); ?>">
							</figure>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
	<?php endfor; ?>
</main>
<?php
get_footer();
