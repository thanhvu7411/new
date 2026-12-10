<?php
/**
 * Template Name: Hợp tác B2B
 * Template Post Type: page
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$m = kjs_get_b2b_meta();

ob_start();
kjs_render_page_header(
	array(
		'eyebrow' => __( 'Đối tác kinh doanh', 'korean-jujube-story' ),
		'title'   => __( 'Hợp tác B2B', 'korean-jujube-story' ),
		'desc'    => trim( (string) $m['intro'] ),
	)
);
?>

<section class="kjs-page-section kjs-b2b-page space-y-12 sm:space-y-16">
	<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
		<?php kjs_render_b2b_section( $m, $i ); ?>
	<?php endfor; ?>
</section>

<?php
$html = ob_get_clean();
kjs_render_page_shell(
	static function () use ( $html ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
);

kjs_render_b2b_form_templates( $m );

get_footer();