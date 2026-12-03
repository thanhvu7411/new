<?php
/**
 * Shared marketing page header.
 *
 * Expected vars (set before get_template_part):
 * - $kjs_page_eyebrow (string)
 * - $kjs_page_title (string)
 * - $kjs_page_desc (string, optional)
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow = isset( $kjs_page_eyebrow ) ? (string) $kjs_page_eyebrow : '';
$title   = isset( $kjs_page_title ) ? (string) $kjs_page_title : get_the_title();
$desc    = isset( $kjs_page_desc ) ? (string) $kjs_page_desc : '';
?>
<header class="kjs-page-header p-6">
	<?php if ( $eyebrow ) : ?>
	<div class="kjs-page-header__eyebrow">
		<span class="kjs-page-header__rule"></span>
		<span><?php echo esc_html( $eyebrow ); ?></span>
	</div>
	<?php endif; ?>
	<h1 class="kjs-page-header__title font-serif"><?php echo esc_html( $title ); ?></h1>
	<?php if ( $desc ) : ?>
	<p class="kjs-page-header__desc"><?php echo esc_html( $desc ); ?></p>
	<?php endif; ?>
</header>
