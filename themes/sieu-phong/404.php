<?php
/**
 * 404.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="sp-page"><div class="container">
	<h1 class="entry-title"><?php echo esc_html__( 'Không tìm thấy trang', 'sieu-phong' ); ?></h1>
	<p><a class="btn btn-blue" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Về trang chủ', 'sieu-phong' ); ?></a></p>
</div></main>
<?php
get_footer();
