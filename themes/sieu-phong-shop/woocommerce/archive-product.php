<?php
/**
 * Product archive and category archive.
 *
 * @package Sieu_Phong_Shop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main class="sps-archive">
	<section class="section"><div class="container">
		<div class="prod-head">
			<h1><?php woocommerce_page_title(); ?></h1>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Về trang chủ</a>
		</div>
		<?php if ( woocommerce_product_loop() ) : ?>
			<?php sps_render_product_row( array_filter( array_map( 'wc_get_product', wp_list_pluck( $GLOBALS['wp_query']->posts, 'ID' ) ) ) ); ?>
			<div class="sps-pagination"><?php woocommerce_pagination(); ?></div>
		<?php else : ?>
			<p class="sps-empty">Chưa có sản phẩm trong mục này.</p>
		<?php endif; ?>
	</div></section>
</main>
<?php
get_footer();
