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

$why_icons = array(
	1 => '<path d="M12 3v3M6 21h12M8 21v-6h8v6M5 10h14l-7-4z"/>',
	2 => '<path d="M12 21s-7-4.6-9.3-9A5.4 5.4 0 0 1 12 6a5.4 5.4 0 0 1 9.3 6C19 16.4 12 21 12 21z"/>',
	3 => '<path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z M9 12l2 2 4-4"/>',
	4 => '<path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M19.1 4.9L17 7M7 17l-2.1 2.1"/>',
	5 => '<path d="M12 12h.01M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10z"/>',
);

$quote_status = isset( $_GET['bao-gia'] ) ? sanitize_key( wp_unslash( $_GET['bao-gia'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$form_id      = absint( sp_get_option( 'quote_form_id' ) );
$use_lamda    = $form_id > 0 && shortcode_exists( 'lamda_form' );
?>
<main>
<section class="hero">
	<img class="bg" src="<?php echo esc_url( sp_home_image( 'hero_image' ) ); ?>" alt="<?php echo esc_attr( sp_home( 'hero_title' ) ); ?>">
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
	<div class="about-media">
		<img class="tall" src="<?php echo esc_url( sp_home_image( 'about_image_tall' ) ); ?>" alt="">
		<img class="small" src="<?php echo esc_url( sp_home_image( 'about_image_small' ) ); ?>" alt="">
		<div class="year-badge"><b><?php echo esc_html( sp_home( 'about_year' ) ); ?></b><span><?php echo esc_html( sp_home( 'about_year_label' ) ); ?></span></div>
	</div>
	<div class="about-text">
		<p class="eyebrow" style="color:var(--ink);text-transform:none;letter-spacing:0;font-size:20px"><?php echo esc_html( sp_home( 'about_eyebrow' ) ); ?></p>
		<h2><span class="accent"><?php echo esc_html( sp_home( 'about_title' ) ); ?></span></h2>
		<p><?php echo esc_html( sp_home( 'about_text' ) ); ?></p>
		<div class="stats">
			<div><b><?php echo esc_html( sp_home( 'about_stat1_num' ) ); ?></b><span><?php echo esc_html( sp_home( 'about_stat1_label' ) ); ?></span></div>
			<div><b><?php echo esc_html( sp_home( 'about_stat2_num' ) ); ?></b><span><?php echo esc_html( sp_home( 'about_stat2_label' ) ); ?></span></div>
		</div>
	</div>
	<div class="about-quote">
		<blockquote class="quote"><?php echo esc_html( sp_home( 'about_quote' ) ); ?></blockquote>
		<div class="actions" style="display:flex;gap:14px;flex-wrap:wrap">
			<a class="btn btn-blue" href="<?php echo esc_url( sp_home_link( (string) sp_home( 'about_btn1_url' ) ) ); ?>"><?php echo esc_html( sp_home( 'about_btn1_label' ) ); ?></a>
			<a class="btn btn-outline" href="<?php echo esc_url( sp_home_link( (string) sp_home( 'about_btn2_url' ) ) ); ?>"><?php echo esc_html( sp_home( 'about_btn2_label' ) ); ?></a>
		</div>
	</div>
	<img class="about-red" src="<?php echo esc_url( sp_home_image( 'about_image_red' ) ); ?>" alt="">
</div></section>

<section class="section" id="san-pham" style="padding-top:0"><div class="container">
	<div class="section-head"><h2><span class="accent"><?php echo esc_html( sp_home( 'solutions_accent' ) ); ?></span> <?php echo esc_html( sp_home( 'solutions_rest' ) ); ?></h2></div>
	<div class="cards4">
		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
			<figure class="sol-card">
				<img src="<?php echo esc_url( sp_home_image( "sol_{$i}_image" ) ); ?>" alt="<?php echo esc_attr( wp_strip_all_tags( (string) sp_home( "sol_{$i}_title" ) ) ); ?>">
				<figcaption>
					<h3><?php echo nl2br( esc_html( (string) sp_home( "sol_{$i}_title" ) ) ); ?></h3>
					<p><?php echo esc_html( sp_home( "sol_{$i}_text" ) ); ?></p>
				</figcaption>
			</figure>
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
					<svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $why_icons[ $i ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
					<h3><?php echo esc_html( sp_home( "why_{$i}_title" ) ); ?></h3>
				</article>
			<?php endfor; ?>
		</div>
	</div>
</section>

<section class="section" id="du-an"><div class="container">
	<div class="project-grid">
		<figure class="project project-main">
			<img src="<?php echo esc_url( sp_home_image( 'project_1_image' ) ); ?>" alt="<?php echo esc_attr( sp_home( 'project_1_title' ) ); ?>">
			<figcaption>
				<small><?php echo esc_html( sp_home( 'project_1_place' ) ); ?></small>
				<h3><?php echo esc_html( sp_home( 'project_1_title' ) ); ?></h3>
				<a class="more" href="<?php echo esc_url( sp_home_link( (string) sp_home( 'project_1_url' ) ) ); ?>">Xem chi tiết &#8594;</a>
			</figcaption>
		</figure>
		<div class="project-side">
			<figure class="project">
				<img src="<?php echo esc_url( sp_home_image( 'project_2_image' ) ); ?>" alt="<?php echo esc_attr( sp_home( 'project_2_title' ) ); ?>">
				<figcaption><small><?php echo esc_html( sp_home( 'project_2_place' ) ); ?></small><h3><?php echo esc_html( sp_home( 'project_2_title' ) ); ?></h3></figcaption>
			</figure>
			<div class="project-row">
				<?php for ( $i = 3; $i <= 4; $i++ ) : ?>
					<figure class="project">
						<img src="<?php echo esc_url( sp_home_image( "project_{$i}_image" ) ); ?>" alt="<?php echo esc_attr( sp_home( "project_{$i}_title" ) ); ?>">
						<figcaption><small><?php echo esc_html( sp_home( "project_{$i}_place" ) ); ?></small><h3><?php echo esc_html( sp_home( "project_{$i}_title" ) ); ?></h3></figcaption>
					</figure>
				<?php endfor; ?>
			</div>
		</div>
	</div>
</div></section>

<section class="section" id="tin-tuc" style="padding-top:0"><div class="container">
	<div class="section-head"><h2><span class="accent"><?php echo esc_html( sp_home( 'news_accent' ) ); ?></span> <?php echo esc_html( sp_home( 'news_rest' ) ); ?></h2></div>
	<div class="news3">
		<?php
		$rendered_posts = false;
		if ( '1' === (string) sp_home( 'news_use_posts' ) ) {
			$news_query = new WP_Query(
				array(
					'post_type'           => 'post',
					'posts_per_page'      => 3,
					'ignore_sticky_posts' => true,
				)
			);
			if ( $news_query->have_posts() ) {
				$rendered_posts = true;
				while ( $news_query->have_posts() ) {
					$news_query->the_post();
					$thumb = get_the_post_thumbnail_url( get_the_ID(), 'large' );
					?>
					<article class="news-card">
						<?php if ( $thumb ) : ?><img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>"><?php endif; ?>
						<h3><?php the_title(); ?></h3>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
						<a href="<?php the_permalink(); ?>">Xem Thêm &#8594;</a>
					</article>
					<?php
				}
				wp_reset_postdata();
			}
		}
		if ( ! $rendered_posts ) {
			for ( $i = 1; $i <= 3; $i++ ) {
				?>
				<article class="news-card">
					<img src="<?php echo esc_url( sp_home_image( "news_{$i}_image" ) ); ?>" alt="<?php echo esc_attr( sp_home( "news_{$i}_title" ) ); ?>">
					<h3><?php echo esc_html( sp_home( "news_{$i}_title" ) ); ?></h3>
					<p><?php echo esc_html( sp_home( "news_{$i}_text" ) ); ?></p>
					<a href="<?php echo esc_url( sp_home_link( (string) sp_home( "news_{$i}_url" ) ) ); ?>">Xem Thêm &#8594;</a>
				</article>
				<?php
			}
		}
		?>
	</div>
	<div class="center"><a class="btn btn-blue" href="<?php echo esc_url( sp_home_link( (string) sp_home( 'news_all_url' ) ) ); ?>"><?php echo esc_html( sp_home( 'news_all_label' ) ); ?></a></div>
</div></section>

<section class="brands" id="thuong-hieu"><div class="watermark"><?php echo esc_html( sp_home( 'brand_watermark' ) ); ?></div><div class="container">
	<div class="brand-orbit">
		<?php
		$brands = sp_home( 'brands', array() );
		if ( is_array( $brands ) ) {
			foreach ( $brands as $brand ) {
				$label = isset( $brand['label'] ) ? (string) $brand['label'] : '';
				$color = isset( $brand['color'] ) ? (string) $brand['color'] : '';
				$x     = isset( $brand['x'] ) ? (string) $brand['x'] : '50';
				$y     = isset( $brand['y'] ) ? (string) $brand['y'] : '50';
				$img   = '';
				if ( ! empty( $brand['image_id'] ) ) {
					$img = sp_image_url( $brand['image_id'], '' );
				} elseif ( ! empty( $brand['image'] ) ) {
					$img = sp_image_url( 0, (string) $brand['image'] );
				}
				echo '<span class="bo" style="--x:' . esc_attr( $x ) . '%;--y:' . esc_attr( $y ) . '%">';
				if ( $img ) {
					printf( '<img src="%1$s" alt="%2$s">', esc_url( $img ), esc_attr( $label ) );
				} else {
					printf( '<i class="brand-text %1$s">%2$s</i>', esc_attr( $color ), esc_html( $label ) );
				}
				echo '</span>';
			}
		}
		?>
		<span class="bo-center"><img src="<?php echo esc_url( sp_home_image( 'brand_center_image' ) ); ?>" alt="Wilo"></span>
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
		<?php if ( $use_lamda ) : ?>
			<div class="form-card"><?php echo do_shortcode( '[lamda_form id="' . $form_id . '"]' ); ?></div>
		<?php else : ?>
			<form class="form-card" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<h3><?php echo esc_html( sp_home( 'quote_form_title' ) ); ?></h3>
				<?php if ( 'ok' === $quote_status ) : ?>
					<p class="sp-quote-status">Đã gửi yêu cầu. Chúng tôi sẽ liên hệ sớm.</p>
				<?php elseif ( in_array( $quote_status, array( 'loi', 'thieu' ), true ) ) : ?>
					<p class="sp-quote-status">Chưa gửi được. Kiểm tra họ tên và số điện thoại rồi gửi lại.</p>
				<?php endif; ?>
				<input type="hidden" name="action" value="sp_quote">
				<?php wp_nonce_field( 'sp_quote', 'sp_quote_nonce' ); ?>
				<div class="form-row"><div class="field"><input type="text" name="ho-ten" placeholder="Họ &amp; tên" required></div><div class="field"><input type="text" name="cong-ty" placeholder="Tên công ty"></div></div>
				<div class="field"><input type="email" name="email" placeholder="Email"></div>
				<div class="field"><input type="tel" name="dien-thoai" placeholder="Số điện thoại" required></div>
				<div class="field"><textarea name="nhu-cau" rows="3" placeholder="Bạn đang có nhu cầu ..."></textarea></div>
				<button class="btn btn-white" type="submit">GỬI YÊU CẦU</button>
				<p class="form-note"><?php echo esc_html( sp_home( 'quote_form_note' ) ); ?></p>
			</form>
		<?php endif; ?>
	</div>
</section>
</main>
<?php
get_footer();
