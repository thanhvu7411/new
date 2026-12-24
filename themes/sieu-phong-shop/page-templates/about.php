<?php
/**
 * Template Name: Giới thiệu Siêu Phong Shop
 * Template Post Type: page
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$why_icons = array(
	1 => 'certificate',
	2 => 'hand-holding-heart',
	3 => 'screwdriver-wrench',
	4 => 'shield',
	5 => 'comments',
);
$pillars   = array(
	array( 'icon' => 'bullseye', 'title' => sps_about( 'mission_title' ), 'text' => sps_about( 'mission_text' ) ),
	array( 'icon' => 'eye', 'title' => sps_about( 'vision_title' ), 'text' => sps_about( 'vision_text' ) ),
	array( 'icon' => 'heart', 'title' => sps_about( 'value_title' ), 'text' => sps_about( 'value_text' ) ),
);
?>
<main class="inner-page">
	<section class="inner-hero">
		<?php if ( sps_about_image( 'hero_image' ) ) : ?>
			<img class="bg" src="<?php echo esc_url( sps_about_image( 'hero_image' ) ); ?>" alt="">
		<?php endif; ?>
		<div class="container">
			<p class="eyebrow"><?php echo esc_html( sps_about( 'hero_eyebrow' ) ); ?></p>
			<h1><?php echo esc_html( sps_about( 'hero_title' ) ); ?></h1>
			<?php if ( sps_about( 'hero_text' ) ) : ?>
				<p class="inner-lead"><?php echo esc_html( sps_about( 'hero_text' ) ); ?></p>
			<?php endif; ?>
			<div class="actions">
				<?php if ( sps_about( 'hero_btn1_label' ) ) : ?>
					<a class="btn btn-blue" href="<?php echo esc_url( sps_link( sps_about( 'hero_btn1_url' ) ) ); ?>"><?php echo esc_html( sps_about( 'hero_btn1_label' ) ); ?></a>
				<?php endif; ?>
				<?php if ( sps_about( 'hero_btn2_label' ) ) : ?>
					<a class="btn btn-white" href="<?php echo esc_url( sps_link( sps_about( 'hero_btn2_url' ) ) ); ?>"><?php echo esc_html( sps_about( 'hero_btn2_label' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="section about-story-section"><div class="container about-story">
		<div class="about-left">
			<div class="about-media">
				<?php if ( sps_about_image( 'story_image' ) ) : ?>
					<img class="tall" src="<?php echo esc_url( sps_about_image( 'story_image' ) ); ?>" alt="<?php echo esc_attr( sps_about( 'story_title' ) ); ?>">
				<?php endif; ?>
				<div class="year-badge"><span><?php echo esc_html( sps_about( 'year_label' ) ); ?></span><b><?php echo esc_html( sps_about( 'year' ) ); ?></b></div>
			</div>
			<?php if ( sps_about( 'story_quote' ) ) : ?>
				<div class="about-quote">
					<blockquote class="quote"><?php echo esc_html( sps_about( 'story_quote' ) ); ?></blockquote>
				</div>
			<?php endif; ?>
		</div>
		<div class="about-text">
			<p class="eyebrow"><?php echo esc_html( sps_about( 'story_eyebrow' ) ); ?></p>
			<h2><?php echo esc_html( sps_about( 'story_title' ) ); ?></h2>
			<?php if ( sps_about( 'story_text' ) ) : ?>
				<p><?php echo esc_html( sps_about( 'story_text' ) ); ?></p>
			<?php endif; ?>
			<?php if ( sps_about( 'story_text_2' ) ) : ?>
				<p><?php echo esc_html( sps_about( 'story_text_2' ) ); ?></p>
			<?php endif; ?>
			<div class="stats">
				<div><b><?php echo esc_html( sps_about( 'stat1_num' ) ); ?></b><span><?php echo esc_html( sps_about( 'stat1_label' ) ); ?></span></div>
				<div><b><?php echo esc_html( sps_about( 'stat2_num' ) ); ?></b><span><?php echo esc_html( sps_about( 'stat2_label' ) ); ?></span></div>
			</div>
			<?php if ( sps_about_image( 'story_side_image' ) ) : ?>
				<img class="about-red" src="<?php echo esc_url( sps_about_image( 'story_side_image' ) ); ?>" alt="">
			<?php endif; ?>
		</div>
	</div></section>

	<section class="section inner-pillars"><div class="container">
		<div class="pillar-grid">
			<?php foreach ( $pillars as $pillar ) : ?>
				<article class="pillar-card">
					<?php echo sps_icon( $pillar['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<h3><?php echo esc_html( $pillar['title'] ); ?></h3>
					<p><?php echo esc_html( $pillar['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div></section>

	<section class="why section">
		<?php if ( sps_about_image( 'why_image' ) ) : ?>
			<img class="bg" src="<?php echo esc_url( sps_about_image( 'why_image' ) ); ?>" alt="">
		<?php endif; ?>
		<div class="container">
			<p class="eyebrow" style="color:#cfeeff"><?php echo esc_html( sps_about( 'why_eyebrow' ) ); ?></p>
			<h2><?php echo nl2br( esc_html( sps_about( 'why_title' ) ) ); ?></h2>
			<div class="why-grid">
				<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
					<article class="why-card">
						<?php echo sps_icon( $why_icons[ $i ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<h3><?php echo esc_html( sps_about( 'why_' . $i . '_title' ) ); ?></h3>
					</article>
				<?php endfor; ?>
			</div>
		</div>
	</section>

	<section class="inner-cta"><div class="container inner-cta-row">
		<div>
			<h2><?php echo esc_html( sps_about( 'cta_title' ) ); ?></h2>
			<p><?php echo esc_html( sps_about( 'cta_text' ) ); ?></p>
		</div>
		<?php if ( sps_about( 'cta_label' ) ) : ?>
			<a class="btn btn-white" href="<?php echo esc_url( sps_link( sps_about( 'cta_url' ) ) ); ?>"><?php echo esc_html( sps_about( 'cta_label' ) ); ?></a>
		<?php endif; ?>
	</div></section>
</main>
<?php
get_footer();
