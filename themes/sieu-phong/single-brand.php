<?php
/**
 * Single brand.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$post_id    = (int) get_the_ID();
	$meta       = sp_get_brand_meta( $post_id );
	$prices     = sp_get_brand_prices( $post_id );
	$hero_url = has_post_thumbnail( $post_id ) ? (string) get_the_post_thumbnail_url( $post_id, 'large' ) : '';
	if ( ! $hero_url ) {
		$hero_image = absint( $meta['hero_image_id'] );
		$hero_url   = $hero_image ? (string) wp_get_attachment_image_url( $hero_image, 'large' ) : '';
	}
	$intro_image = absint( $meta['intro_image_id'] );
	$intro_url   = $intro_image ? wp_get_attachment_image_url( $intro_image, 'large' ) : '';
	if ( ! $intro_url ) {
		$hero_image = absint( $meta['hero_image_id'] );
		$intro_url  = $hero_image ? (string) wp_get_attachment_image_url( $hero_image, 'large' ) : $hero_url;
	}
	$industries = sp_brand_industry_list( $meta['industries'] );
	$labels     = sp_brand_price_labels();
	$voltages = array();
	foreach ( $prices as $row ) {
		$voltage = isset( $row['voltage'] ) ? trim( (string) $row['voltage'] ) : '';
		if ( '' !== $voltage ) {
			$voltages[ $voltage ] = $voltage;
		}
	}
	$powers     = sp_brand_price_filter_values( $prices, 'power' );
	$flows_m3   = sp_brand_price_filter_values( $prices, 'flow_m3h' );
	$flows_lpm  = array();
	foreach ( $prices as $row ) {
		$flow_m3  = isset( $row['flow_m3h'] ) ? sp_brand_format_spec( trim( (string) $row['flow_m3h'] ) ) : '';
		$flow_lpm = isset( $row['flow_lpm'] ) ? sp_brand_format_spec( trim( (string) $row['flow_lpm'] ) ) : '';
		if ( '' === $flow_m3 && '' !== $flow_lpm ) {
			$flows_lpm[ $flow_lpm ] = $flow_lpm;
		}
	}
	$flows_lpm = array_values( $flows_lpm );
	usort(
		$flows_lpm,
		static function ( string $left, string $right ): int {
			$left_number  = sp_brand_spec_sort_number( $left );
			$right_number = sp_brand_spec_sort_number( $right );
			if ( null !== $left_number && null !== $right_number && $left_number !== $right_number ) {
				return $left_number <=> $right_number;
			}
			return strnatcasecmp( $left, $right );
		}
	);
	?>
<main class="brand-page">
	<section class="brand-hero">
		<div class="container brand-hero-grid">
			<div>
				<p class="eyebrow"><?php echo esc_html( $meta['hero_eyebrow'] ); ?></p>
				<h1><?php echo esc_html( $meta['hero_title'] ); ?></h1>
				<?php if ( $meta['hero_text'] ) : ?>
					<p class="brand-lead"><?php echo esc_html( $meta['hero_text'] ); ?></p>
				<?php endif; ?>
				<div class="brand-actions">
					<?php if ( $meta['hero_btn1_label'] ) : ?>
						<a class="btn btn-blue" href="<?php echo esc_url( sp_brand_link( $meta['hero_btn1_url'] ) ); ?>"><?php echo esc_html( $meta['hero_btn1_label'] ); ?></a>
					<?php endif; ?>
					<?php if ( $meta['hero_btn2_label'] ) : ?>
						<a class="btn btn-outline" href="<?php echo esc_url( sp_brand_link( $meta['hero_btn2_url'] ) ); ?>"><?php echo esc_html( $meta['hero_btn2_label'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>
			<div class="brand-hero-media">
				<?php if ( $hero_url ) : ?>
					<img src="<?php echo esc_url( $hero_url ); ?>" alt="<?php echo esc_attr( $meta['hero_title'] ); ?>">
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="brand-highlights">
		<div class="container brand-hl-grid">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<?php if ( $meta[ "hl_{$i}_value" ] || $meta[ "hl_{$i}_label" ] ) : ?>
					<div class="brand-hl">
						<b><?php echo esc_html( $meta[ "hl_{$i}_value" ] ); ?></b>
						<span><?php echo esc_html( $meta[ "hl_{$i}_label" ] ); ?></span>
					</div>
				<?php endif; ?>
			<?php endfor; ?>
		</div>
	</section>

	<section class="brand-intro section" id="gioi-thieu-thuong-hieu">
		<div class="container brand-intro-grid<?php echo $intro_url ? '' : ' brand-intro-grid--text'; ?>">
			<div class="brand-intro-copy">
				<p class="eyebrow"><?php echo esc_html( $meta['intro_eyebrow'] ); ?></p>
				<h2><?php echo esc_html( $meta['intro_title'] ); ?></h2>
				<?php if ( $meta['intro_text'] ) : ?>
					<p class="brand-lead"><?php echo nl2br( esc_html( $meta['intro_text'] ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( $intro_url ) : ?>
				<div class="brand-intro-media">
					<img src="<?php echo esc_url( $intro_url ); ?>" alt="<?php echo esc_attr( $meta['intro_title'] ); ?>">
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="brand-prices section" id="bang-gia">
		<div class="container">
			<p class="eyebrow"><?php echo esc_html( $meta['price_eyebrow'] ); ?></p>
			<h2><?php echo esc_html( $meta['price_title'] ); ?></h2>
			<?php if ( $meta['price_text'] ) : ?>
				<p class="brand-lead"><?php echo esc_html( $meta['price_text'] ); ?></p>
			<?php endif; ?>
			<?php if ( $prices ) : ?>
				<div class="brand-price-toolbar">
					<label class="screen-reader-text" for="sp-brand-search">Tìm model</label>
					<input id="sp-brand-search" type="search" placeholder="Tìm model, công suất hoặc điện áp..." data-sp-brand-search>
					<label class="screen-reader-text" for="sp-brand-voltage">Điện áp</label>
					<select id="sp-brand-voltage" data-sp-brand-voltage>
						<option value="">Tất cả điện áp</option>
						<?php foreach ( $voltages as $voltage ) : ?>
							<option value="<?php echo esc_attr( $voltage ); ?>"><?php echo esc_html( $voltage ); ?> V</option>
						<?php endforeach; ?>
					</select>
					<label class="screen-reader-text" for="sp-brand-power">Công suất</label>
					<select id="sp-brand-power" data-sp-brand-power>
						<option value="">Tất cả công suất</option>
						<?php foreach ( $powers as $power ) : ?>
							<option value="<?php echo esc_attr( $power ); ?>"><?php echo esc_html( $power ); ?> kW</option>
						<?php endforeach; ?>
					</select>
					<label class="screen-reader-text" for="sp-brand-flow">Lưu lượng</label>
					<select id="sp-brand-flow" data-sp-brand-flow>
						<option value="">Tất cả lưu lượng</option>
						<?php if ( $flows_m3 ) : ?>
							<optgroup label="m3/h">
								<?php foreach ( $flows_m3 as $flow ) : ?>
									<option value="<?php echo esc_attr( 'm3:' . $flow ); ?>"><?php echo esc_html( $flow ); ?> m3/h</option>
								<?php endforeach; ?>
							</optgroup>
						<?php endif; ?>
						<?php if ( $flows_lpm ) : ?>
							<optgroup label="lít/phút">
								<?php foreach ( $flows_lpm as $flow ) : ?>
									<option value="<?php echo esc_attr( 'lpm:' . $flow ); ?>"><?php echo esc_html( $flow ); ?> lít/phút</option>
								<?php endforeach; ?>
							</optgroup>
						<?php endif; ?>
					</select>
					<p class="brand-price-count" data-sp-brand-count><?php echo esc_html( (string) count( $prices ) ); ?> / <?php echo esc_html( (string) count( $prices ) ); ?> model</p>
				</div>
				<div class="brand-table-wrap">
					<table class="brand-table">
						<thead>
							<tr>
								<?php foreach ( $labels as $column => $label ) : ?>
									<th<?php echo in_array( $column, array( 'power', 'flow_m3h', 'flow_lpm', 'head', 'dn', 'voltage' ), true ) ? ' class="brand-spec"' : ''; ?>><?php echo esc_html( $label ); ?></th>
								<?php endforeach; ?>
								<th>Báo giá</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $prices as $row ) : ?>
								<?php
								$model    = isset( $row['model'] ) ? (string) $row['model'] : '';
								$voltage  = isset( $row['voltage'] ) ? (string) $row['voltage'] : '';
								$power    = isset( $row['power'] ) ? sp_brand_format_spec( trim( (string) $row['power'] ) ) : '';
								$flow_m3  = isset( $row['flow_m3h'] ) ? sp_brand_format_spec( trim( (string) $row['flow_m3h'] ) ) : '';
								$flow_lpm = isset( $row['flow_lpm'] ) ? sp_brand_format_spec( trim( (string) $row['flow_lpm'] ) ) : '';
								$search   = strtolower( implode( ' ', array_map( 'strval', $row ) ) );
								?>
								<tr data-sp-brand-row data-voltage="<?php echo esc_attr( $voltage ); ?>" data-power="<?php echo esc_attr( $power ); ?>" data-flow-m3="<?php echo esc_attr( $flow_m3 ); ?>" data-flow-lpm="<?php echo esc_attr( $flow_lpm ); ?>" data-search="<?php echo esc_attr( $search ); ?>">
									<?php foreach ( sp_brand_price_columns() as $column ) : ?>
										<?php
										$value = isset( $row[ $column ] ) ? (string) $row[ $column ] : '';
										if ( in_array( $column, array( 'power', 'flow_m3h', 'flow_lpm', 'head' ), true ) ) {
											$value = sp_brand_format_spec( $value );
										}
										?>
										<td<?php echo 'model' === $column ? ' class="brand-model"' : ''; ?><?php echo 'price' === $column ? ' class="brand-price"' : ''; ?><?php echo in_array( $column, array( 'power', 'flow_m3h', 'flow_lpm', 'head', 'dn', 'voltage' ), true ) ? ' class="brand-spec"' : ''; ?>>
											<?php
											if ( 'price' === $column ) {
												echo esc_html( sp_brand_format_price( $value ) );
											} elseif ( 'catalogue' === $column && preg_match( '#^https?://#i', $value ) ) {
												printf( '<a href="%1$s" target="_blank" rel="noopener">Xem Catalogue</a>', esc_url( $value ) );
											} else {
												echo esc_html( $value );
											}
											?>
										</td>
									<?php endforeach; ?>
									<td>
										<button type="button" class="brand-quote-btn" data-sp-quote-model="<?php echo esc_attr( $model ); ?>">Yêu cầu báo giá</button>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
				<p class="brand-price-empty" data-sp-brand-empty hidden>Không có model phù hợp.</p>
			<?php else : ?>
				<p class="brand-lead">Chưa có bảng giá. Nhập file Excel trong trang sửa thương hiệu.</p>
			<?php endif; ?>
			<?php if ( $meta['price_note'] ) : ?>
				<p class="brand-note"><?php echo esc_html( $meta['price_note'] ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $industries ) : ?>
		<section class="brand-industries section" id="nganh-nghe">
			<div class="container">
				<p class="eyebrow"><?php echo esc_html( $meta['industry_eyebrow'] ); ?></p>
				<h2><?php echo esc_html( $meta['industry_title'] ); ?></h2>
				<div class="brand-industry-grid">
					<?php foreach ( $industries as $industry ) : ?>
						<div class="brand-industry"><?php echo sp_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $industry ); ?></span></div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="brand-quote section" id="yeu-cau-bao-gia" data-sp-brand-name="<?php echo esc_attr( get_the_title() ); ?>">
		<div class="container brand-quote-grid">
			<div>
				<p class="eyebrow"><?php echo esc_html( $meta['quote_eyebrow'] ); ?></p>
				<h2><?php echo esc_html( $meta['quote_title'] ); ?></h2>
				<?php if ( $meta['quote_text'] ) : ?>
					<p class="brand-lead"><?php echo esc_html( $meta['quote_text'] ); ?></p>
				<?php endif; ?>
			</div>
			<div class="brand-quote-card">
				<h3>Gửi yêu cầu báo giá</h3>
				<?php echo sp_render_brand_quote_form( $post_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</section>
</main>
	<?php
endwhile;

get_footer();
