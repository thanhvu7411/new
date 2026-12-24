<?php
/**
 * Single project.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$post_id = (int) get_the_ID();
	$image   = get_the_post_thumbnail_url( $post_id, 'full' );
	$place   = sp_project_place( $post_id );
	$gallery = sp_project_gallery_ids( $post_id );
	$related = sp_related_projects( $post_id, 3 );
	$phone_1 = sp_get_option( 'hotline_1' );
	$phone_2 = sp_get_option( 'hotline_2' );
	?>
<main class="inner-page project-single">
	<section class="inner-hero project-hero">
		<?php if ( $image ) : ?>
			<img class="bg" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
		<?php endif; ?>
		<div class="container">
			<p class="eyebrow">Dự án</p>
			<h1><?php the_title(); ?></h1>
			<?php if ( $place ) : ?>
				<p class="inner-lead"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <?php echo esc_html( $place ); ?></p>
			<?php endif; ?>
			<div class="actions">
				<a class="btn btn-blue" href="<?php echo esc_url( sp_page_url( 'lien-he' ) ); ?>">Liên hệ tư vấn</a>
				<a class="btn btn-white" href="<?php echo esc_url( sp_page_url( 'du-an' ) ); ?>">Tất cả dự án</a>
			</div>
		</div>
	</section>

	<section class="section"><div class="container project-single-layout">
		<article <?php post_class( 'project-single-article' ); ?>>
			<nav class="project-crumb" aria-label="Đường dẫn">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a>
				<span>/</span>
				<a href="<?php echo esc_url( sp_page_url( 'du-an' ) ); ?>">Dự án</a>
				<span>/</span>
				<span><?php the_title(); ?></span>
			</nav>
			<div class="entry-content project-single-content">
				<?php echo apply_filters( 'the_content', sp_project_intro_html( $post_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</article>
		<aside class="project-single-aside">
			<div class="project-info-card">
				<h2>Thông tin dự án</h2>
				<ul>
					<li>
						<span>Công trình</span>
						<b><?php the_title(); ?></b>
					</li>
					<?php if ( $place ) : ?>
						<li>
							<span>Địa điểm</span>
							<b><?php echo esc_html( $place ); ?></b>
						</li>
					<?php endif; ?>
					<?php if ( $phone_1 ) : ?>
						<li>
							<span>Hotline</span>
							<b><a href="<?php echo esc_url( sp_tel_href( $phone_1 ) ); ?>"><?php echo esc_html( $phone_1 ); ?></a></b>
						</li>
					<?php endif; ?>
					<?php if ( $phone_2 ) : ?>
						<li>
							<span>Hotline</span>
							<b><a href="<?php echo esc_url( sp_tel_href( $phone_2 ) ); ?>"><?php echo esc_html( $phone_2 ); ?></a></b>
						</li>
					<?php endif; ?>
				</ul>
				<a class="btn btn-blue" href="<?php echo esc_url( sp_page_url( 'lien-he' ) ); ?>">Yêu cầu tư vấn</a>
			</div>
		</aside>
	</div></section>

	<?php if ( $gallery ) : ?>
		<section class="section project-gallery" data-sp-gallery>
			<div class="container">
				<div class="section-head left"><h2>Hình ảnh</h2></div>
				<div class="project-gallery-grid">
					<?php foreach ( $gallery as $index => $attachment_id ) : ?>
						<?php
						$url  = wp_get_attachment_image_url( $attachment_id, 'large' );
						$full = wp_get_attachment_image_url( $attachment_id, 'full' );
						if ( ! $url ) {
							continue;
						}
						$alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
						if ( ! is_string( $alt ) || '' === $alt ) {
							$alt = get_the_title();
						}
						?>
						<button type="button" class="project-gallery-item" data-sp-gallery-open data-full="<?php echo esc_url( $full ? $full : $url ); ?>" data-alt="<?php echo esc_attr( $alt ); ?>" aria-label="<?php echo esc_attr( 'Xem ảnh ' . ( $index + 1 ) ); ?>">
							<img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $alt ); ?>">
						</button>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="sp-lightbox" data-sp-lightbox hidden>
				<button type="button" class="sp-lightbox-close" data-sp-lightbox-close aria-label="Đóng ảnh"><?php echo sp_icon( 'xmark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				<button type="button" class="sp-lightbox-nav sp-lightbox-prev" data-sp-lightbox-prev aria-label="Ảnh trước"><?php echo sp_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				<img src="" alt="" data-sp-lightbox-image>
				<button type="button" class="sp-lightbox-nav sp-lightbox-next" data-sp-lightbox-next aria-label="Ảnh sau"><?php echo sp_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $related ) : ?>
		<section class="section project-related"><div class="container">
			<div class="section-head left"><h2><span class="accent">Dự án</span> khác</h2></div>
			<div class="project-list-grid">
				<?php foreach ( $related as $project ) : ?>
					<?php sp_render_project_card( $project, false, true ); ?>
				<?php endforeach; ?>
			</div>
		</div></section>
	<?php endif; ?>

	<section class="inner-cta"><div class="container inner-cta-row">
		<div>
			<h2>Cần giải pháp máy bơm cho công trình?</h2>
			<p>Siêu Phong tư vấn máy bơm PCCC, cấp nước và tăng áp theo đúng lưu lượng, cột áp của công trình.</p>
		</div>
		<a class="btn btn-white" href="<?php echo esc_url( sp_tel_href( $phone_1 ) ); ?>"><?php echo esc_html( $phone_1 ? $phone_1 : 'Liên hệ' ); ?></a>
	</div></section>
</main>
	<?php
endwhile;

get_footer();
