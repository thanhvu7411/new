<?php
/**
 * Default page — standalone content (no shared marketing partials).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

ob_start();
while ( have_posts() ) {
	the_post();
	?>
	<header class="kjs-page-header p-6">
		<div class="kjs-page-header__eyebrow">
			<span class="kjs-page-header__rule"></span>
			<span><?php echo esc_html__( 'Trang thông tin', 'korean-jujube-story' ); ?></span>
		</div>
		<h1 class="kjs-page-header__title font-serif"><?php the_title(); ?></h1>
	</header>
	<section class="kjs-page-section">
		<div class="kjs-single-post__panel" style="max-width:100%">
			<div class="kjs-article-content entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
	<?php
}
$html = ob_get_clean();

kjs_render_page_shell(
	static function () use ( $html ): void {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
);

get_footer();
