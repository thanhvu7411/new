<?php
/**
 * Product archives — homepage-style heading, category filters, 4-col grid.
 *
 * @package Korean_Jujube_Story
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

/**
 * Ensure we have a product loop even if the main query stayed on the page object.
 *
 * @return WP_Query|null
 */
$kjs_product_query = null;
$kjs_needs_products = false;
if ( is_shop() || is_product_taxonomy() ) {
	if ( ! have_posts() ) {
		$kjs_needs_products = true;
	} else {
		// Shop page can leave the Page object in the main query — force a product loop.
		$kjs_needs_products = ( 'product' !== get_post_type() );
	}
}
if ( $kjs_needs_products ) {
	$args = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'ignore_sticky_posts' => 1,
		'posts_per_page'      => (int) apply_filters( 'loop_shop_per_page', 12 ),
		'paged'               => max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) ),
	);
	if ( is_product_taxonomy() ) {
		$term = get_queried_object();
		if ( $term && ! empty( $term->taxonomy ) ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => $term->taxonomy,
					'field'    => 'term_id',
					'terms'    => (int) $term->term_id,
				),
			);
		}
	}
	$kjs_product_query = new WP_Query( $args );
	if ( $kjs_product_query->have_posts() ) {
		$GLOBALS['wp_query'] = $kjs_product_query; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		wc_setup_loop(
			array(
				'columns'      => 4,
				'name'         => 'products',
				'is_shortcode' => false,
				'is_paginated' => true,
				'total'        => (int) $kjs_product_query->found_posts,
				'total_pages'  => (int) $kjs_product_query->max_num_pages,
				'per_page'     => (int) $kjs_product_query->get( 'posts_per_page' ),
				'current_page' => (int) max( 1, $kjs_product_query->get( 'paged' ) ),
			)
		);
	}
}

ob_start();
?>
<section class="kjs-shop-archive">
	<header class="kjs-shop-archive__header">
		<div class="kjs-shop-archive__intro">
			<div class="kjs-shop-archive__eyebrow">
				<span class="kjs-shop-archive__rule"></span>
				<span><?php echo esc_html__( 'Danh mục chính ngạch', 'korean-jujube-story' ); ?></span>
			</div>
			<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
				<h1 class="kjs-shop-archive__title font-serif"><?php woocommerce_page_title(); ?></h1>
			<?php endif; ?>
			<?php do_action( 'woocommerce_archive_description' ); ?>
			<?php if ( ! term_description() && is_shop() ) : ?>
				<p class="kjs-shop-archive__desc">
					<?php echo esc_html__( 'Tập trung chuyên sâu vào dòng Táo đỏ Hàn Quốc Boeun nguyên bản và các bộ quà tặng sức khỏe sang trọng, minh bạch nguồn gốc trên từng bao bì.', 'korean-jujube-story' ); ?>
				</p>
			<?php endif; ?>
		</div>
		<?php kjs_render_shop_category_filter(); ?>
	</header>

	<div class="kjs-shop-archive__loop" data-kjs-shop-loop>
		<?php if ( woocommerce_product_loop() ) : ?>
			<?php
			woocommerce_product_loop_start();
			if ( wc_get_loop_prop( 'total' ) || have_posts() ) {
				while ( have_posts() ) {
					the_post();
					do_action( 'woocommerce_shop_loop' );
					wc_get_template_part( 'content', 'product' );
				}
			}
			woocommerce_product_loop_end();
			woocommerce_pagination();
			?>
		<?php else : ?>
			<?php do_action( 'woocommerce_no_products_found' ); ?>
		<?php endif; ?>
	</div>
</section>
<?php
$archive_html = ob_get_clean();

if ( $kjs_product_query instanceof WP_Query ) {
	wp_reset_postdata();
}
?>

<div class="kjs-desktop">
	<div class="kjs-wc-shell">
		<?php echo $archive_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>

<div class="kjs-mobile">
	<div class="kjs-mobile-shell">
		<?php get_template_part( 'template-parts/mobile', 'header' ); ?>
		<main id="mobile-scroll-area" class="flex-1 overflow-y-auto no-scrollbar pb-24">
			<div class="kjs-wc-shell kjs-wc-shell--mobile px-4 pt-5 pb-6">
				<?php echo $archive_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<?php get_template_part( 'template-parts/mobile', 'footer' ); ?>
		</main>
		<?php get_template_part( 'template-parts/mobile', 'overlays' ); ?>
	</div>
</div>

<?php
get_footer( 'shop' );
