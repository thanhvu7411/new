<?php
/**
 * Product archive and category archive.
 *
 * @package Sieu_Phong_Shop
 */

defined( 'ABSPATH' ) || exit;

get_header();

$request    = sps_catalog_request( wp_unslash( $_GET ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$brands     = sps_product_brands( true );
$attributes = sps_filter_attributes();
?>
<main class="sps-archive">
	<section class="section"><div class="container">
		<div class="prod-head">
			<h1><?php woocommerce_page_title(); ?></h1>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Về trang chủ</a>
		</div>
		<?php if ( is_shop() || is_product_category() ) : ?>
			<?php sps_render_shop_category_grid(); ?>
		<?php endif; ?>
		<div class="sps-catalog" data-sps-catalog data-context="<?php echo esc_attr( $request['context'] ); ?>" data-term="<?php echo esc_attr( $request['term'] ); ?>">
			<aside class="sps-filters">
				<h2>Bộ lọc</h2>
				<form data-sps-filter>
					<?php if ( $brands ) : ?>
						<fieldset>
							<legend>Thương hiệu</legend>
							<?php foreach ( $brands as $brand ) : ?>
								<label>
									<input type="checkbox" name="brand[]" value="<?php echo esc_attr( $brand->slug ); ?>" <?php checked( in_array( $brand->slug, $request['brands'], true ) ); ?>>
									<span><?php echo esc_html( $brand->name ); ?></span>
									<small><?php echo esc_html( (string) $brand->count ); ?></small>
								</label>
							<?php endforeach; ?>
						</fieldset>
					<?php endif; ?>
					<?php foreach ( $attributes as $group ) : ?>
						<fieldset>
							<legend><?php echo esc_html( $group['label'] ); ?></legend>
							<?php foreach ( $group['terms'] as $term ) : ?>
								<?php $selected = isset( $request['attrs'][ $group['taxonomy'] ] ) ? $request['attrs'][ $group['taxonomy'] ] : array(); ?>
								<label>
									<input type="checkbox" name="attr[<?php echo esc_attr( $group['taxonomy'] ); ?>][]" value="<?php echo esc_attr( $term->slug ); ?>" <?php checked( in_array( $term->slug, $selected, true ) ); ?>>
									<span><?php echo esc_html( $term->name ); ?></span>
									<small><?php echo esc_html( (string) $term->count ); ?></small>
								</label>
							<?php endforeach; ?>
						</fieldset>
					<?php endforeach; ?>
					<button type="button" class="sps-filter-reset" data-sps-filter-reset>Xóa lọc</button>
				</form>
			</aside>
			<div class="sps-catalog-main" data-sps-catalog-results>
				<?php sps_render_catalog_results( $request ); ?>
			</div>
		</div>
	</div></section>
</main>
<?php
get_footer();
