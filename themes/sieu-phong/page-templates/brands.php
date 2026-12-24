<?php
/**
 * Template Name: Thương hiệu Siêu Phong
 * Template Post Type: page
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$brands = sp_published_brands();
?>
<main class="inner-page list-page">
	<section class="section"><div class="container">
		<div class="section-head"><h1><span class="accent">Thương hiệu</span> phân phối</h1></div>
		<?php if ( $brands ) : ?>
			<div class="brand-list-grid">
				<?php foreach ( $brands as $brand ) : ?>
					<?php
					$logo = sp_brand_logo_url( (int) $brand->ID );
					$name = get_the_title( $brand );
					?>
					<a class="brand-list-card" href="<?php echo esc_url( get_permalink( $brand ) ); ?>">
						<span class="brand-list-logo">
							<?php if ( $logo ) : ?>
								<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( $name ); ?>">
							<?php else : ?>
								<b><?php echo esc_html( $name ); ?></b>
							<?php endif; ?>
						</span>
						<span class="brand-list-name"><?php echo esc_html( $name ); ?></span>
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
