<?php
/**
 * Header — desktop + mobile chrome (same on every page).
 *
 * @package Korean_Jujube_Story
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="kjs-desktop">
	<?php get_template_part( 'template-parts/desktop', 'header' ); ?>
</div>
