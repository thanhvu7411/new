<?php
/**
 * Template Name: Liên hệ Siêu Phong Shop
 * Template Post Type: page
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$zalo_lines = preg_split( '/\r\n|\r|\n/', sps_get_option( 'zalo_list' ) );
if ( ! is_array( $zalo_lines ) ) {
	$zalo_lines = array();
}
$map_addr   = sps_get_option( 'showroom' );
$map_url    = sps_map_embed_url( $map_addr, sps_contact( 'map_url' ) );

$cards = array(
	array( 'icon' => 'location-dot', 'title' => 'Văn phòng', 'text' => sps_get_option( 'office' ), 'href' => '' ),
	array( 'icon' => 'store', 'title' => 'Showroom', 'text' => sps_get_option( 'showroom' ), 'href' => '' ),
	array( 'icon' => 'map-location-dot', 'title' => 'Chi nhánh', 'text' => sps_get_option( 'branch' ), 'href' => '' ),
	array( 'icon' => 'phone', 'title' => 'Hotline', 'text' => sps_get_option( 'footer_hotline' ), 'href' => sps_tel_href( sps_get_option( 'hotline_1' ) ) ),
	array( 'icon' => 'envelope', 'title' => 'Email', 'text' => sps_get_option( 'email' ), 'href' => sps_get_option( 'email' ) ? 'mailto:' . sps_get_option( 'email' ) : '' ),
);
?>
<main class="inner-page">
	<section class="inner-hero">
		<?php if ( sps_contact_image( 'hero_image' ) ) : ?>
			<img class="bg" src="<?php echo esc_url( sps_contact_image( 'hero_image' ) ); ?>" alt="">
		<?php endif; ?>
		<div class="container">
			<p class="eyebrow"><?php echo esc_html( sps_contact( 'hero_eyebrow' ) ); ?></p>
			<h1><?php echo esc_html( sps_contact( 'hero_title' ) ); ?></h1>
			<?php if ( sps_contact( 'hero_text' ) ) : ?>
				<p class="inner-lead"><?php echo esc_html( sps_contact( 'hero_text' ) ); ?></p>
			<?php endif; ?>
			<div class="actions">
				<?php if ( sps_get_option( 'hotline_1' ) ) : ?>
					<a class="btn btn-blue" href="<?php echo esc_url( sps_tel_href( sps_get_option( 'hotline_1' ) ) ); ?>"><?php echo esc_html( sps_get_option( 'hotline_1' ) ); ?></a>
				<?php endif; ?>
				<?php if ( sps_get_option( 'hotline_2' ) ) : ?>
					<a class="btn btn-white" href="<?php echo esc_url( sps_tel_href( sps_get_option( 'hotline_2' ) ) ); ?>"><?php echo esc_html( sps_get_option( 'hotline_2' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="section"><div class="container">
		<div class="section-head left"><h2><?php echo esc_html( sps_contact( 'info_title' ) ); ?></h2></div>
		<div class="contact-cards">
			<?php foreach ( $cards as $card ) : ?>
				<?php if ( '' === trim( (string) $card['text'] ) ) { continue; } ?>
				<article class="contact-card">
					<?php echo sps_icon( $card['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<h3><?php echo esc_html( $card['title'] ); ?></h3>
					<?php if ( $card['href'] ) : ?>
						<p><a href="<?php echo esc_url( $card['href'] ); ?>"><?php echo esc_html( $card['text'] ); ?></a></p>
					<?php else : ?>
						<p><?php echo esc_html( $card['text'] ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div></section>

	<section class="section contact-main" style="padding-top:0"><div class="container contact-layout">
		<div>
			<h2>Hotline Zalo Sale</h2>
			<ul class="zalo-list">
				<?php foreach ( $zalo_lines as $line ) : ?>
					<?php
					$line = trim( (string) $line );
					if ( '' === $line ) {
						continue;
					}
					$tel = sps_tel_href( $line );
					?>
					<li>
						<?php echo sps_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( $tel ) : ?>
							<a href="<?php echo esc_url( $tel ); ?>"><?php echo esc_html( $line ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $line ); ?>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( sps_get_option( 'hotline_1' ) || sps_get_option( 'hotline_2' ) ) : ?>
				<p class="contact-hotline-note">
					<?php echo esc_html( sps_get_option( 'hotline_label' ) ); ?>:
					<?php if ( sps_get_option( 'hotline_1' ) ) : ?>
						<a href="<?php echo esc_url( sps_tel_href( sps_get_option( 'hotline_1' ) ) ); ?>"><?php echo esc_html( sps_get_option( 'hotline_1' ) ); ?></a>
					<?php endif; ?>
					<?php if ( sps_get_option( 'hotline_2' ) ) : ?>
						· <a href="<?php echo esc_url( sps_tel_href( sps_get_option( 'hotline_2' ) ) ); ?>"><?php echo esc_html( sps_get_option( 'hotline_2' ) ); ?></a>
					<?php endif; ?>
				</p>
			<?php endif; ?>
		</div>
		<div class="contact-form-card">
			<h3><?php echo esc_html( sps_contact( 'form_title' ) ); ?></h3>
			<?php echo sps_render_lamda_form( absint( sps_contact( 'form_id' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( sps_contact( 'form_note' ) ) : ?>
				<p class="form-note"><?php echo esc_html( sps_contact( 'form_note' ) ); ?></p>
			<?php endif; ?>
		</div>
	</div></section>

	<?php if ( $map_url ) : ?>
		<section class="contact-map"><div class="container">
			<h2><?php echo esc_html( sps_contact( 'map_title' ) ); ?></h2>
			<iframe title="<?php echo esc_attr( sps_contact( 'map_title' ) ); ?>" src="<?php echo esc_url( $map_url ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		</div></section>
	<?php endif; ?>
</main>
<?php
get_footer();
