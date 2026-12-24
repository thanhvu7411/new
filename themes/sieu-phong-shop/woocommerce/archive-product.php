<?php
/**
 * Product archive and category archive.
 *
 * @package Sieu_Phong_Shop
 */

defined( 'ABSPATH' ) || exit;

get_header();

$request    = sps_catalog_request( wp_unslash( $_GET ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$categories = sps_archive_categories();
$brands     = sps_product_brands( true );
$attributes = sps_filter_attributes();
$current_cat = ( 'product_cat' === $request['context'] ) ? $request['term'] : '';
?>
<main class="sps-archive">
	<section class="section"><div class="container">
		<div class="prod-head">
			<h1><?php woocommerce_page_title(); ?></h1>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Về trang chủ</a>
		</div>
		<?php if ( is_shop() ) : ?>
			<?php sps_render_shop_category_grid(); ?>
		<?php elseif ( $categories ) : ?>
			<nav class="sps-cat-strip" aria-label="Danh mục sản phẩm">
				<a class="sps-cat-chip<?php echo '' === $current_cat ? ' is-active' : ''; ?>" href="<?php echo esc_url( sps_shop_url() ); ?>">Tất cả</a>
				<?php foreach ( $categories as $category ) : ?>
					<?php
					$link = get_term_link( $category );
					if ( is_wp_error( $link ) ) {
						continue;
					}
					$thumb = absint( get_term_meta( $category->term_id, 'thumbnail_id', true ) );
					?>
					<a class="sps-cat-chip<?php echo $current_cat === $category->slug ? ' is-active' : ''; ?>" href="<?php echo esc_url( $link ); ?>">
						<?php if ( $thumb ) : ?>
							<?php echo wp_get_attachment_image( $thumb, 'thumbnail', false, array( 'alt' => '' ) ); ?>
						<?php endif; ?>
						<span><?php echo esc_html( $category->name ); ?></span>
					</a>
				<?php endforeach; ?>
			</nav>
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
