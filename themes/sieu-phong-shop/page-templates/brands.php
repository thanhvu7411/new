<?php
/**
 * Template Name: Thương hiệu Siêu Phong Shop
 * Template Post Type: page
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$brands = sps_product_brands( false );
?>
<main class="inner-page list-page">
	<section class="section"><div class="container">
		<div class="section-head">
			<p class="eyebrow">Sản phẩm chính hãng</p>
			<h1><span class="accent">Thương hiệu</span> sản phẩm</h1>
		</div>
		<?php if ( $brands ) : ?>
			<div class="sps-brand-grid">
				<?php foreach ( $brands as $brand ) : ?>
					<?php
					$link = get_term_link( $brand );
					$logo = sps_brand_logo_id( $brand );
					if ( is_wp_error( $link ) ) {
						continue;
					}
					?>
					<a class="sps-brand-card" href="<?php echo esc_url( $link ); ?>">
						<span class="sps-brand-logo">
							<?php
							if ( $logo ) {
								echo wp_get_attachment_image( $logo, 'medium', false, array( 'alt' => $brand->name ) );
							} else {
								echo esc_html( function_exists( 'mb_substr' ) ? mb_substr( $brand->name, 0, 1, 'UTF-8' ) : substr( $brand->name, 0, 1 ) );
							}
							?>
						</span>
						<strong><?php echo esc_html( $brand->name ); ?></strong>
						<small><?php echo esc_html( sprintf( '%d sản phẩm', (int) $brand->count ) ); ?></small>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="list-empty">Chưa có thương hiệu.</p>
		<?php endif; ?>
	</div></section>
</main>
<?php
get_footer();
