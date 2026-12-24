<?php
/**
 * Template Name: Trang chủ Siêu Phong Shop
 * Template Post Type: page
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$categories = sps_home( 'categories', array() );
$brands     = sps_home( 'brands', array() );
$news_items = sps_home( 'news', array() );
$posts      = get_posts(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 7,
	)
);
$commit_icons = array( 1 => 'shield-halved', 2 => 'award', 3 => 'truck', 4 => 'headset' );
?>
<main>
<section class="hero hero-shop">
	<img class="bg" src="<?php echo esc_url( sps_home_image( 'hero_image' ) ); ?>" alt="<?php echo esc_attr( sps_home( 'hero_title' ) ); ?>">
	<div class="container">
		<h1><?php echo esc_html( sps_home( 'hero_title' ) ); ?></h1>
		<p class="sub" style="text-transform:uppercase"><?php echo esc_html( sps_home( 'hero_sub' ) ); ?></p>
		<a class="btn btn-white" href="<?php echo esc_url( sps_link( (string) sps_home( 'hero_btn_url' ) ) ); ?>"><?php echo esc_html( sps_home( 'hero_btn' ) ); ?></a>
	</div>
</section>

<section class="section" id="danh-muc" style="padding-bottom:40px"><div class="container">
	<div class="prod-head"><h2><?php echo esc_html( sps_home( 'cat_title' ) ); ?></h2></div>
	<div class="cat-grid">
		<?php foreach ( $categories as $cat ) : ?>
			<?php $img = sps_image_url( isset( $cat['image_id'] ) ? $cat['image_id'] : 0, isset( $cat['image'] ) ? $cat['image'] : '' ); ?>
			<a class="cat-item" href="<?php echo esc_url( sps_term_url( isset( $cat['slug'] ) ? $cat['slug'] : '' ) ); ?>">
				<?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $cat['label'] ); ?>"><?php endif; ?>
				<span><?php echo esc_html( $cat['label'] ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
</div></section>

<section class="section" id="san-pham" style="padding-top:20px"><div class="container">
	<div class="prod-head"><h2><?php echo esc_html( sps_home( 'new_title' ) ); ?></h2><a href="<?php echo esc_url( sps_shop_url() ); ?>"><?php echo esc_html( sps_home( 'new_all' ) ); ?></a></div>
	<?php sps_render_product_row( sps_home_products( '', '', 5 ) ); ?>
</div></section>

<section class="brands" id="thuong-hieu" style="padding:26px 0"><div class="container">
	<div class="brand-row">
		<?php foreach ( $brands as $brand ) : ?>
			<?php $img = sps_image_url( isset( $brand['image_id'] ) ? $brand['image_id'] : 0, isset( $brand['image'] ) ? $brand['image'] : '' ); ?>
			<?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( isset( $brand['alt'] ) ? $brand['alt'] : '' ); ?>"><?php endif; ?>
		<?php endforeach; ?>
	</div>
</div></section>

<section class="section" style="padding-top:30px"><div class="container">
	<div class="prod-row with-banner">
		<div class="promo-banner"><img src="<?php echo esc_url( sps_home_image( 'promo_image' ) ); ?>" alt="<?php echo esc_attr( sps_home( 'promo_alt' ) ); ?>"></div>
		<?php
		foreach ( sps_query_products( array( 'limit' => 5, 'on_sale' => true ) ) as $product ) {
			sps_render_product_card( $product );
		}
		?>
	</div>
</div></section>

<?php $home_tabs = sps_home_tabs(); ?>
<?php if ( $home_tabs ) : ?>
<section class="section shop-band"><div class="container">
	<div class="prod-head sps-tab-head">
		<div class="tabs" role="tablist" data-sps-tabs>
			<?php foreach ( $home_tabs as $index => $tab ) : ?>
				<button type="button" class="<?php echo 0 === $index ? 'is-active' : ''; ?>" data-tab="<?php echo esc_attr( (string) $index ); ?>" role="tab" aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"><?php echo esc_html( $tab['label'] ); ?></button>
			<?php endforeach; ?>
		</div>
		<a class="sps-tab-all" href="<?php echo esc_url( sps_shop_url() ); ?>"><?php echo esc_html( sps_home( 'new_all' ) ); ?></a>
	</div>
	<?php foreach ( $home_tabs as $index => $tab ) : ?>
		<div class="sps-tab-panel" data-panel="<?php echo esc_attr( (string) $index ); ?>" <?php echo 0 === $index ? '' : 'hidden'; ?>>
			<?php
			$tab_products = sps_home_products( 'product_cat', $tab['slug'], sps_home_tab_count(), false );
			if ( $tab_products ) {
				sps_render_product_slider( $tab_products );
			} else {
				echo '<p class="sps-empty">Chưa có sản phẩm trong danh mục này.</p>';
			}
			?>
		</div>
	<?php endforeach; ?>
</div></section>
<?php endif; ?>

<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
<section class="section" style="padding-top:0"><div class="container">
	<div class="prod-row with-banner">
		<div class="promo-banner"><img src="<?php echo esc_url( sps_home_image( 'brand_' . $i . '_image' ) ); ?>" alt="<?php echo esc_attr( sps_home( 'brand_' . $i . '_alt' ) ); ?>"></div>
		<?php
		foreach ( sps_home_products( 'product_brand', (string) sps_home( 'brand_' . $i . '_slug' ), 5 ) as $product ) {
			sps_render_product_card( $product );
		}
		?>
	</div>
</div></section>
<?php endfor; ?>

<section class="section" id="tin-tuc" style="padding-top:0"><div class="container">
	<div class="prod-head"><h2><?php echo esc_html( sps_home( 'news_title' ) ); ?></h2></div>
	<div class="news7">
		<?php
		$shown = 0;
		foreach ( $posts as $post ) {
			$thumb = get_the_post_thumbnail_url( $post, 'medium_large' );
			if ( ! $thumb && isset( $news_items[ $shown ] ) ) {
				$thumb = sps_image_url( $news_items[ $shown ]['image_id'], $news_items[ $shown ]['image'] );
			}
			?>
			<article>
				<?php if ( $thumb ) : ?><img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $post ) ); ?>"><?php endif; ?>
				<h3><?php echo esc_html( get_the_title( $post ) ); ?></h3>
				<a href="<?php echo esc_url( get_permalink( $post ) ); ?>">Xem thêm <?php echo sps_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</article>
			<?php
			$shown++;
		}
		for ( $i = $shown; $i < 7; $i++ ) {
			$row = isset( $news_items[ $i ] ) ? $news_items[ $i ] : $news_items[0];
			$img = sps_image_url( $row['image_id'], $row['image'] );
			$url = ( '#' === $row['url'] || '' === $row['url'] ) ? sps_page_url( 'tin-tuc' ) : sps_link( $row['url'] );
			?>
			<article>
				<?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $row['title'] ); ?>"><?php endif; ?>
				<h3><?php echo esc_html( $row['title'] ); ?></h3>
				<a href="<?php echo esc_url( $url ); ?>">Xem thêm <?php echo sps_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</article>
			<?php
		}
		?>
	</div>
</div></section>

<?php $slides = sps_home_review_slides(); ?>
<section class="review-band" id="y-kien"><div class="container">
	<div class="testimonial review-slider" data-sps-review-slider>
		<span class="review-quote-mark" aria-hidden="true"><svg viewBox="0 0 36 22" width="36" height="22"><path fill="currentColor" d="M8 0h9.2L10.4 22H1.2L8 0zm17.2 0H34.4L27.6 22h-9.2L25.2 0z"/></svg></span>
		<div class="review-slider-track">
			<?php foreach ( $slides as $index => $slide ) : ?>
				<div class="review-slide<?php echo 0 === $index ? ' is-active' : ''; ?>">
					<?php sps_render_review_slide( $slide ); ?>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="review-slider-foot">
			<a class="review-more" href="<?php echo esc_url( sps_reviews_page_url() ); ?>"><?php echo esc_html( sps_home( 'reviews_label' ) ); ?></a>
			<div class="dots" data-sps-review-dots>
				<?php foreach ( $slides as $index => $slide ) : ?>
					<button type="button" class="<?php echo 0 === $index ? 'on' : ''; ?>" data-slide="<?php echo esc_attr( (string) $index ); ?>" aria-label="<?php echo esc_attr( 'Ý kiến ' . ( $index + 1 ) ); ?>"></button>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div></section>

<section class="section" style="padding-top:48px"><div class="container">
	<div class="commit">
		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
			<div>
				<?php echo sps_icon( $commit_icons[ $i ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div>
					<h3><?php echo esc_html( sps_home( 'commit_' . $i . '_title' ) ); ?></h3>
					<p><?php echo esc_html( sps_home( 'commit_' . $i . '_text' ) ); ?></p>
				</div>
			</div>
		<?php endfor; ?>
	</div>
</div></section>

<section class="stats-band">
	<img class="bg" src="<?php echo esc_url( sps_home_image( 'stats_image' ) ); ?>" alt="">
	<div class="container">
		<div>
			<h2><?php echo esc_html( sps_home( 'stats_title' ) ); ?></h2>
			<p><?php echo esc_html( sps_home( 'stats_text' ) ); ?></p>
		</div>
		<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
			<div class="stat"><b data-sps-count><?php echo esc_html( sps_home( 'stat_' . $i . '_num' ) ); ?></b><span><?php echo esc_html( sps_home( 'stat_' . $i . '_label' ) ); ?></span></div>
		<?php endfor; ?>
	</div>
</section>
</main>
<?php
get_footer();
