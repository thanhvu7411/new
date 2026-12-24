<?php
/**
 * Template Name: Trang chủ Siêu Phong
 * Template Post Type: page
 *
 * Assign this template to a Page, then set that Page as Settings → Reading → Homepage.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

?>
<main>
<section class="hero">
	<img class="bg" src="<?php echo esc_url( sp_home_image( 'hero_image' ) ); ?>" alt="<?php echo esc_attr( sp_home( 'hero_title' ) ); ?>">
	<div class="overlay" aria-hidden="true"></div>
	<div class="container">
		<h1><?php echo esc_html( sp_home( 'hero_title' ) ); ?></h1>
		<p class="sub"><?php echo esc_html( sp_home( 'hero_sub' ) ); ?></p>
		<div class="actions">
			<a class="btn btn-blue" href="<?php echo esc_url( sp_home_link( (string) sp_home( 'hero_btn1_url' ) ) ); ?>"><?php echo esc_html( sp_home( 'hero_btn1_label' ) ); ?></a>
			<a class="btn btn-white" href="<?php echo esc_url( sp_home_link( (string) sp_home( 'hero_btn2_url' ) ) ); ?>"><?php echo esc_html( sp_home( 'hero_btn2_label' ) ); ?></a>
		</div>
	</div>
</section>

<section class="section" id="gioi-thieu"><div class="container about-grid">
	<div class="about-left">
		<div class="about-media">
			<img class="tall" src="<?php echo esc_url( sp_home_image( 'about_image_tall' ) ); ?>" alt="">
			<div class="year-badge"><span><?php echo esc_html( sp_home( 'about_year_label' ) ); ?></span><b><?php echo esc_html( sp_home( 'about_year' ) ); ?></b></div>
		</div>
		<div class="about-quote">
			<blockquote class="quote"><?php echo esc_html( sp_home( 'about_quote' ) ); ?></blockquote>
			<div class="actions" style="display:flex;gap:14px;flex-wrap:wrap">
				<a class="btn btn-blue" href="<?php echo esc_url( sp_home_link( (string) sp_home( 'about_btn1_url' ) ) ); ?>"><?php echo esc_html( sp_home( 'about_btn1_label' ) ); ?></a>
				<a class="btn btn-outline" href="<?php echo esc_url( sp_home_link( (string) sp_home( 'about_btn2_url' ) ) ); ?>"><?php echo esc_html( sp_home( 'about_btn2_label' ) ); ?></a>
			</div>
		</div>
	</div>
	<div class="about-text">
		<p class="eyebrow" style="color:var(--ink);text-transform:none;letter-spacing:0;font-size:20px"><?php echo esc_html( sp_home( 'about_eyebrow' ) ); ?></p>
		<h2><span class="accent"><?php echo esc_html( sp_home( 'about_title' ) ); ?></span></h2>
		<p><?php echo esc_html( sp_home( 'about_text' ) ); ?></p>
		<div class="stats">
			<div><b data-count><?php echo esc_html( sp_home( 'about_stat1_num' ) ); ?></b><span><?php echo esc_html( sp_home( 'about_stat1_label' ) ); ?></span></div>
			<div><b data-count><?php echo esc_html( sp_home( 'about_stat2_num' ) ); ?></b><span><?php echo esc_html( sp_home( 'about_stat2_label' ) ); ?></span></div>
		</div>
		<img class="about-red" src="<?php echo esc_url( sp_home_image( 'about_image_red' ) ); ?>" alt="">
	</div>
</div></section>

<section class="section" id="san-pham" style="padding-top:0"><div class="container">
	<div class="section-head"><h2><span class="accent"><?php echo esc_html( sp_home( 'solutions_accent' ) ); ?></span> <?php echo esc_html( sp_home( 'solutions_rest' ) ); ?></h2></div>
	<div class="cards4">
		<?php
		$sol_anchors = function_exists( 'sp_product_section_anchors' ) ? sp_product_section_anchors() : array();
		for ( $i = 1; $i <= 4; $i++ ) :
			$sol_href = sp_page_url( 'san-pham' );
			if ( isset( $sol_anchors[ $i ] ) ) {
				$sol_href .= '#' . $sol_anchors[ $i ];
			}
			?>
			<a class="sol-card-link" href="<?php echo esc_url( $sol_href ); ?>">
				<figure class="sol-card">
					<img src="<?php echo esc_url( sp_home_image( "sol_{$i}_image" ) ); ?>" alt="<?php echo esc_attr( wp_strip_all_tags( (string) sp_home( "sol_{$i}_title" ) ) ); ?>">
					<figcaption>
						<h3><?php echo nl2br( esc_html( (string) sp_home( "sol_{$i}_title" ) ) ); ?></h3>
					</figcaption>
				</figure>
			</a>
		<?php endfor; ?>
	</div>
</div></section>

<section class="why section">
	<img class="bg" src="<?php echo esc_url( sp_home_image( 'why_image' ) ); ?>" alt="">
	<div class="container">
		<p class="eyebrow" style="color:#cfeeff"><?php echo esc_html( sp_home( 'why_eyebrow' ) ); ?></p>
		<h2><?php echo nl2br( esc_html( (string) sp_home( 'why_title' ) ) ); ?></h2>
		<div class="why-grid">
			<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
				<article class="why-card">
					<?php
					$why_media = 'image' === (string) sp_home( "why_{$i}_media" ) ? 'image' : 'icon';
					$why_image = 'image' === $why_media ? sp_home_image( "why_{$i}_image" ) : '';
					if ( $why_image ) :
						?>
						<img src="<?php echo esc_url( $why_image ); ?>" alt="">
					<?php else : ?>
						<?php echo sp_icon( (string) sp_home( "why_{$i}_icon", 'circle-check' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php endif; ?>
					<h3><?php echo esc_html( sp_home( "why_{$i}_title" ) ); ?></h3>
				</article>
			<?php endfor; ?>
		</div>
	</div>
</section>

<?php $home_projects = sp_latest_posts( 'portfolio', 4 ); ?>
<?php if ( $home_projects ) : ?>
<section class="section" id="du-an"><div class="container">
	<?php sp_render_project_mosaic( $home_projects ); ?>
	<div class="center"><a class="btn btn-blue" href="<?php echo esc_url( sp_page_url( 'du-an' ) ); ?>">Xem tất cả dự án</a></div>
</div></section>
<?php endif; ?>

<?php $home_news = sp_latest_posts( 'post', 6 ); ?>
<?php if ( $home_news ) : ?>
<section class="section" id="tin-tuc" style="padding-top:0"><div class="container">
	<div class="section-head"><h2><span class="accent"><?php echo esc_html( sp_home( 'news_accent' ) ); ?></span> <?php echo esc_html( sp_home( 'news_rest' ) ); ?></h2></div>
	<div class="news-slider" data-news-slider>
		<button class="news-slider-btn news-slider-prev" type="button" aria-label="Tin trước"><?php echo sp_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<div class="news-slider-viewport">
			<div class="news-slider-track">
				<?php foreach ( $home_news as $news_post ) : ?>
					<?php sp_render_news_card( $news_post ); ?>
				<?php endforeach; ?>
			</div>
		</div>
		<button class="news-slider-btn news-slider-next" type="button" aria-label="Tin tiếp"><?php echo sp_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</div>
	<div class="center"><a class="btn btn-blue" href="<?php echo esc_url( sp_page_url( 'tin-tuc' ) ); ?>"><?php echo esc_html( sp_home( 'news_all_label' ) ); ?></a></div>
</div></section>
<?php endif; ?>

<section class="brands" id="thuong-hieu"><div class="watermark"><?php echo esc_html( sp_home( 'brand_watermark' ) ); ?></div><div class="container">
	<div class="brand-orbit">
		<?php
		$center = sp_home_center_brand_id();
		$childs = array_values(
			array_filter(
				sp_home_child_brand_ids(),
				static function ( $brand_id ) use ( $center ) {
					return (int) $brand_id !== $center;
				}
			)
		);
		$inner_count = count( $childs ) > 8 ? 4 : 0;
		sp_render_orbit_ring( array_slice( $childs, $inner_count ), 'brand-ring-outer' );
		sp_render_orbit_ring( array_slice( $childs, 0, $inner_count ), 'brand-ring-inner' );
		$center_logo  = $center ? sp_brand_logo_url( $center ) : '';
		$center_title = $center ? get_the_title( $center ) : 'Wilo';
		$center_link  = $center ? get_permalink( $center ) : '';
		?>
		<?php if ( $center_link ) : ?>
			<a class="bo-center" href="<?php echo esc_url( $center_link ); ?>">
				<?php if ( $center_logo ) : ?>
					<img src="<?php echo esc_url( $center_logo ); ?>" alt="<?php echo esc_attr( $center_title ); ?>">
				<?php else : ?>
					<i class="brand-text"><?php echo esc_html( $center_title ); ?></i>
				<?php endif; ?>
			</a>
		<?php else : ?>
			<span class="bo-center"><img src="<?php echo esc_url( sp_home_image( 'brand_center_image' ) ); ?>" alt="Wilo"></span>
		<?php endif; ?>
	</div>
</div></section>

<section class="quote-sec section" id="bao-gia">
	<img class="bg" src="<?php echo esc_url( sp_home_image( 'quote_image' ) ); ?>" alt="">
	<div class="container quote-grid">
		<div>
			<p class="eyebrow" style="color:#cfeeff"><?php echo esc_html( sp_home( 'quote_eyebrow' ) ); ?></p>
			<h2><?php echo nl2br( esc_html( (string) sp_home( 'quote_title' ) ) ); ?></h2>
			<p><?php echo esc_html( sp_home( 'quote_text' ) ); ?></p>
		</div>
		<div class="form-card">
			<h3><?php echo esc_html( sp_home( 'quote_form_title' ) ); ?></h3>
			<?php echo sp_render_quote_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<p class="form-note"><?php echo esc_html( sp_home( 'quote_form_note' ) ); ?></p>
		</div>
	</div>
</section>
</main>
<?php
get_footer();
