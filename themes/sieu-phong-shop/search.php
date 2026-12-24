<?php
/**
 * Product search results.
 *
 * @package Sieu_Phong_Shop
 */

get_header();
$products = array();
if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( get_the_ID() ) : null;
		if ( $product ) {
			$products[] = $product;
		}
	}
}
?>
<main class="sps-archive">
	<section class="section"><div class="container">
		<div class="prod-head"><h1>Kết quả: <?php echo esc_html( get_search_query() ); ?></h1></div>
		<?php if ( $products ) : ?>
			<?php sps_render_product_row( $products ); ?>
		<?php else : ?>
			<p class="sps-empty">Không tìm thấy sản phẩm.</p>
		<?php endif; ?>
	</div></section>
</main>
<?php
get_footer();
