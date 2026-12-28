<?php
/**
 * Single project.
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$post_id = (int) get_the_ID();
	$image   = get_the_post_thumbnail_url( $post_id, 'full' );
	$place   = sps_project_place( $post_id );
	$gallery = sps_project_gallery_ids( $post_id );
	$related = array();
	foreach ( sps_latest_posts( 'portfolio', 4 ) as $item ) {
		if ( (int) $item->ID !== $post_id ) {
			$related[] = $item;
		}
	}
	$related = array_slice( $related, 0, 3 );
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
				<p class="inner-lead"><?php echo sps_icon( 'location-dot' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $place ); ?></p>
			<?php endif; ?>
			<div class="actions">
				<a class="btn btn-blue" href="<?php echo esc_url( sps_page_url( 'lien-he' ) ); ?>">Liên hệ tư vấn</a>
				<a class="btn btn-white" href="<?php echo esc_url( sps_page_url( 'du-an' ) ); ?>">Tất cả dự án</a>
			</div>
		</div>
	</section>
	<section class="section"><div class="container project-single-layout">
		<article <?php post_class( 'project-single-article' ); ?>>
			<nav class="project-crumb" aria-label="Đường dẫn">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a>
				<span>/</span>
				<a href="<?php echo esc_url( sps_page_url( 'du-an' ) ); ?>">Dự án</a>
				<span>/</span>
				<span><?php the_title(); ?></span>
			</nav>
			<div class="project-single-content">
				<?php echo wp_kses_post( wpautop( sps_project_intro_html( $post_id ) ) ); ?>
			</div>
			<?php if ( $gallery ) : ?>
				<div class="project-gallery">
					<div class="section-head left"><h2>Hình ảnh</h2></div>
					<div class="project-gallery-grid">
						<?php foreach ( $gallery as $attachment_id ) : ?>
							<?php $url = wp_get_attachment_image_url( $attachment_id, 'large' ); ?>
							<?php if ( $url ) : ?>
								<a class="project-gallery-item" href="<?php echo esc_url( wp_get_attachment_image_url( $attachment_id, 'full' ) ); ?>" target="_blank" rel="noopener">
									<?php echo wp_get_attachment_image( $attachment_id, 'large' ); ?>
								</a>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</article>
		<aside class="project-single-aside">
			<div class="project-info-card">
				<h2>Thông tin dự án</h2>
				<ul>
					<li><span>Công trình</span><b><?php the_title(); ?></b></li>
					<?php if ( $place ) : ?>
						<li><span>Địa điểm</span><b><?php echo esc_html( $place ); ?></b></li>
					<?php endif; ?>
					<?php if ( sps_header_hotlines() ) : ?>
						<li><span>Hotline</span><b>
							<?php foreach ( sps_header_hotlines() as $index => $phone ) : ?>
								<?php echo $index ? '<br>' : ''; ?>
								<a href="<?php echo esc_url( sps_tel_href( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
							<?php endforeach; ?>
						</b></li>
					<?php endif; ?>
				</ul>
				<a class="btn btn-blue" href="<?php echo esc_url( sps_page_url( 'lien-he' ) ); ?>">Yêu cầu tư vấn</a>
			</div>
		</aside>
	</div></section>
	<?php if ( $related ) : ?>
		<section class="section project-related"><div class="container">
			<div class="section-head left"><h2><span class="accent">Dự án</span> khác</h2></div>
			<div class="project-list-grid">
				<?php foreach ( $related as $project ) : ?>
					<?php sps_render_project_card( $project, false, true ); ?>
				<?php endforeach; ?>
			</div>
		</div></section>
	<?php endif; ?>
</main>
	<?php
endwhile;

get_footer();
