<?php
/**
 * Product archive and category archive.
 *
 * @package Sieu_Phong_Shop
 */

defined( 'ABSPATH' ) || exit;

get_header();

$request      = sps_catalog_request( wp_unslash( $_GET ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$brands       = sps_product_brands( true );
$attributes   = sps_filter_attributes();
$price_bounds = sps_catalog_price_bounds();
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
							<?php
							$brand_choices = array();
							foreach ( $brands as $brand ) {
								$brand_choices[] = array(
									'value'   => $brand->slug,
									'label'   => $brand->name,
									'count'   => (string) $brand->count,
									'checked' => in_array( $brand->slug, $request['brands'], true ),
								);
							}
							sps_render_filter_choices( 'brand[]', $brand_choices );
							?>
						</fieldset>
					<?php endif; ?>
					<?php foreach ( $attributes as $group ) : ?>
						<fieldset>
							<legend><?php echo esc_html( $group['label'] ); ?></legend>
							<?php
							$selected      = isset( $request['attrs'][ $group['taxonomy'] ] ) ? $request['attrs'][ $group['taxonomy'] ] : array();
							$attr_choices  = array();
							foreach ( $group['terms'] as $term ) {
								$attr_choices[] = array(
									'value'   => $term->slug,
									'label'   => $term->name,
									'count'   => (string) $term->count,
									'checked' => in_array( $term->slug, $selected, true ),
								);
							}
							sps_render_filter_choices( 'attr[' . $group['taxonomy'] . '][]', $attr_choices );
							?>
						</fieldset>
					<?php endforeach; ?>
					<fieldset class="sps-price-filter">
						<legend>Khoảng giá</legend>
						<label>
							<span>Từ</span>
							<input type="number" name="min_price" min="0" step="1000" inputmode="numeric" placeholder="<?php echo esc_attr( $price_bounds['min'] ? (string) (int) $price_bounds['min'] : '0' ); ?>" value="<?php echo esc_attr( $request['min_price'] ); ?>">
						</label>
						<label>
							<span>Đến</span>
							<input type="number" name="max_price" min="0" step="1000" inputmode="numeric" placeholder="<?php echo esc_attr( $price_bounds['max'] ? (string) (int) $price_bounds['max'] : '0' ); ?>" value="<?php echo esc_attr( $request['max_price'] ); ?>">
						</label>
					</fieldset>
					<button type="button" class="sps-filter-reset" data-sps-filter-reset>Xóa lọc</button>
				</form>
			</aside>
			<div class="sps-catalog-main" data-sps-catalog-results>
				<?php sps_render_catalog_results( $request ); ?>
			</div>
		</div>
		<?php sps_render_category_description(); ?>
	</div></section>
</main>
<?php
get_footer();
