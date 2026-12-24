<?php
/**
 * Template Name: Liên hệ Siêu Phong
 * Template Post Type: page
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$zalo_lines = preg_split( '/\r\n|\r|\n/', sp_get_option( 'zalo_list' ) );
$map_key    = sp_contact( 'map_address_key' );
$map_addr   = sp_get_option( $map_key ? $map_key : 'address_showroom' );
if ( '' === $map_addr ) {
	$map_addr = sp_get_option( 'address_office' );
}
$map_url = sp_map_embed_url( sp_contact( 'map_url' ), $map_addr );

$cards = array(
	array(
		'icon'  => 'location-dot',
		'title' => 'Văn phòng',
		'text'  => sp_get_option( 'address_office' ),
		'href'  => '',
	),
	array(
		'icon'  => 'store',
		'title' => 'Showroom',
		'text'  => sp_get_option( 'address_showroom' ),
		'href'  => '',
	),
	array(
		'icon'  => 'map-location-dot',
		'title' => 'Chi nhánh',
		'text'  => sp_get_option( 'address_branch' ),
		'href'  => '',
	),
	array(
		'icon'  => 'phone',
		'title' => 'Hotline',
		'text'  => sp_get_option( 'footer_hotline' ),
		'href'  => sp_tel_href( sp_get_option( 'hotline_1' ) ),
	),
	array(
		'icon'  => 'envelope',
		'title' => 'Email',
		'text'  => sp_get_option( 'email' ),
		'href'  => sp_get_option( 'email' ) ? 'mailto:' . sp_get_option( 'email' ) : '',
	),
);
?>
<main class="inner-page">
	<section class="inner-hero">
		<?php if ( sp_contact_image( 'hero_image' ) ) : ?>
			<img class="bg" src="<?php echo esc_url( sp_contact_image( 'hero_image' ) ); ?>" alt="">
		<?php endif; ?>
		<div class="container">
			<p class="eyebrow"><?php echo esc_html( sp_contact( 'hero_eyebrow' ) ); ?></p>
			<h1><?php echo esc_html( sp_contact( 'hero_title' ) ); ?></h1>
			<?php if ( sp_contact( 'hero_text' ) ) : ?>
				<p class="inner-lead"><?php echo esc_html( sp_contact( 'hero_text' ) ); ?></p>
			<?php endif; ?>
			<div class="actions">
				<?php if ( sp_get_option( 'hotline_1' ) ) : ?>
					<a class="btn btn-blue" href="<?php echo esc_url( sp_tel_href( sp_get_option( 'hotline_1' ) ) ); ?>"><?php echo esc_html( sp_get_option( 'hotline_1' ) ); ?></a>
				<?php endif; ?>
				<?php if ( sp_get_option( 'hotline_2' ) ) : ?>
					<a class="btn btn-white" href="<?php echo esc_url( sp_tel_href( sp_get_option( 'hotline_2' ) ) ); ?>"><?php echo esc_html( sp_get_option( 'hotline_2' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="section"><div class="container">
		<div class="section-head left"><h2><?php echo esc_html( sp_contact( 'info_title' ) ); ?></h2></div>
		<div class="contact-cards">
			<?php foreach ( $cards as $card ) : ?>
				<?php if ( '' === trim( (string) $card['text'] ) ) : ?>
					<?php continue; ?>
				<?php endif; ?>
				<article class="contact-card">
					<?php echo sp_icon( $card['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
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
					$tel = sp_tel_href( $line );
					?>
					<li>
						<?php echo sp_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( $tel ) : ?>
							<a href="<?php echo esc_url( $tel ); ?>"><?php echo esc_html( $line ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $line ); ?>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( sp_get_option( 'hotline_1' ) || sp_get_option( 'hotline_2' ) ) : ?>
				<p class="contact-hotline-note">
					<?php echo esc_html( sp_get_option( 'hotline_label' ) ); ?>:
					<?php if ( sp_get_option( 'hotline_1' ) ) : ?>
						<a href="<?php echo esc_url( sp_tel_href( sp_get_option( 'hotline_1' ) ) ); ?>"><?php echo esc_html( sp_get_option( 'hotline_1' ) ); ?></a>
					<?php endif; ?>
					<?php if ( sp_get_option( 'hotline_2' ) ) : ?>
						· <a href="<?php echo esc_url( sp_tel_href( sp_get_option( 'hotline_2' ) ) ); ?>"><?php echo esc_html( sp_get_option( 'hotline_2' ) ); ?></a>
					<?php endif; ?>
				</p>
			<?php endif; ?>
		</div>
		<div class="contact-form-card">
			<h3><?php echo esc_html( sp_contact( 'form_title' ) ); ?></h3>
			<?php echo sp_render_quote_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( sp_contact( 'form_note' ) ) : ?>
				<p class="form-note"><?php echo esc_html( sp_contact( 'form_note' ) ); ?></p>
			<?php endif; ?>
		</div>
	</div></section>

	<?php if ( $map_url ) : ?>
		<section class="contact-map"><div class="container">
			<h2><?php echo esc_html( sp_contact( 'map_title' ) ); ?></h2>
			<iframe title="<?php echo esc_attr( sp_contact( 'map_title' ) ); ?>" src="<?php echo esc_url( $map_url ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		</div></section>
	<?php endif; ?>
</main>
<?php
get_footer();
