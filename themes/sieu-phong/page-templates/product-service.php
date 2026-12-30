<?php
/**
 * Template Name: Chi tiết dịch vụ Siêu Phong
 * Template Post Type: page
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$page_id = (int) get_the_ID();
$section = sp_get_product_service_meta( $page_id );
$index   = sp_product_service_index_from_page( $page_id );
$content = (string) get_post_field( 'post_content', $page_id );
?>
<main class="inner-page products-page product-service-page">
	<?php if ( $index < 1 ) : ?>
		<section class="section"><div class="container">
			<p>Không tìm thấy nội dung dịch vụ.</p>
			<p><a class="btn btn-blue" href="<?php echo esc_url( sp_page_url( 'san-pham' ) ); ?>">Xem các dịch vụ</a></p>
		</div></section>
	<?php else : ?>
		<?php
		$image_url = sp_products_image_url( $section['image'] );
		if ( '' === $image_url ) {
			$image_url = sp_home_image( "sol_{$index}_image" );
		}
		$title      = (string) $section['title'];
		$short_text = trim( (string) $section['text'] );
		$plain      = trim( (string) preg_replace( '/\s+/', ' ', wp_strip_all_tags( $content ) ) );
		$show_lead  = '' !== $short_text && $plain !== $short_text;
		$show_body  = '' !== trim( $content );
		?>
		<section class="product-service">
			<div class="container">
				<p class="product-service-back"><a href="<?php echo esc_url( sp_page_url( 'san-pham' ) ); ?>">Tất cả dịch vụ</a></p>
				<div class="product-service-grid">
					<div class="product-service-media">
						<?php if ( $image_url ) : ?>
							<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( sp_product_plain_title( $title ) ); ?>">
						<?php endif; ?>
					</div>
					<div class="product-service-copy">
						<h1><?php echo nl2br( esc_html( $title ) ); ?></h1>
						<?php if ( $show_lead ) : ?>
							<p><?php echo esc_html( $short_text ); ?></p>
						<?php endif; ?>
						<a class="btn btn-blue" href="<?php echo esc_url( sp_home_link( (string) sp_get_option( 'quote_url' ) ) ); ?>">Liên hệ tư vấn</a>
					</div>
				</div>

				<?php if ( ! empty( $section['brand_ids'] ) ) : ?>
					<div class="product-block">
						<h2>Thương hiệu</h2>
						<div class="product-brands">
							<?php foreach ( $section['brand_ids'] as $brand_id ) : ?>
								<?php
								$brand_id = (int) $brand_id;
								$logo     = sp_brand_logo_url( $brand_id );
								$brand    = get_the_title( $brand_id );
								?>
								<a href="<?php echo esc_url( get_permalink( $brand_id ) ); ?>">
									<?php if ( $logo ) : ?>
										<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( $brand ); ?>">
									<?php else : ?>
										<span><?php echo esc_html( $brand ); ?></span>
									<?php endif; ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<div class="product-block">
					<h2>Sản phẩm</h2>
					<div class="product-shots">
						<?php foreach ( $section['images'] as $shot_id ) : ?>
							<?php
							$shot_url = sp_products_image_url( $shot_id );
							if ( '' === $shot_url ) {
								continue;
							}
							$shot_alt = (string) get_post_meta( (int) $shot_id, '_wp_attachment_image_alt', true );
							if ( '' === $shot_alt ) {
								$shot_alt = sp_product_plain_title( $title );
							}
							?>
							<figure>
								<img src="<?php echo esc_url( $shot_url ); ?>" alt="<?php echo esc_attr( $shot_alt ); ?>">
							</figure>
						<?php endforeach; ?>
					</div>
				</div>

				<?php if ( $show_body ) : ?>
					<div class="product-block product-service-content entry-content">
						<?php echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
