<?php
/**
 * Default page — marketing chrome + article panel.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

kjs_render_page_shell(
	static function (): void {
		while ( have_posts() ) {
			the_post();
			$kjs_page_eyebrow = __( 'Trang thông tin', 'korean-jujube-story' );
			$kjs_page_title   = get_the_title();
			$kjs_page_desc    = '';
			get_template_part( 'template-parts/page', 'header' );
			?>
			<section class="kjs-page-section">
				<div class="kjs-single-post__panel" style="max-width:100%">
					<div class="kjs-article-content entry-content">
						<?php the_content(); ?>
					</div>
				</div>
			</section>
			<?php
		}
	}
);

get_footer();
