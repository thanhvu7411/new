<?php
/**
 * Template Name: Dự án Siêu Phong Shop
 * Template Post Type: page
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$projects = sps_latest_posts( 'portfolio', 48 );
$featured = array_slice( $projects, 0, 4 );
$rest     = array_slice( $projects, 4 );
?>
<main class="inner-page list-page">
	<section class="section"><div class="container">
		<div class="section-head"><h1><span class="accent">Dự án</span> đã thực hiện</h1></div>
		<?php if ( $featured ) : ?>
			<?php sps_render_project_mosaic( $featured ); ?>
		<?php else : ?>
			<p class="list-empty">Chưa có dự án.</p>
		<?php endif; ?>
		<?php if ( $rest ) : ?>
			<div class="project-list-grid">
				<?php foreach ( $rest as $project ) : ?>
					<?php sps_render_project_card( $project, false, true ); ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div></section>
</main>
<?php
get_footer();
