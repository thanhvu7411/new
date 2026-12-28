<?php
/**
 * Brand single page fields, Excel price import, and quote form.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SP_BRAND_META_KEY       = '_sp_brand';
const SP_BRAND_PRICES_KEY     = '_sp_brand_prices';
const SP_BRAND_QUOTE_FORM_OPT = 'sp_brand_quote_form_id';
const SP_BRAND_QUOTE_SLUG     = 'bao-gia-thuong-hieu-sieu-phong';

/**
 * @return array<string,string>
 */
function sp_brand_defaults(): array {
	return array(
		'hero_eyebrow'     => '',
		'hero_title'       => '',
		'hero_text'        => '',
		'hero_image_id'    => '',
		'hero_btn1_label'  => 'Xem bảng giá',
		'hero_btn1_url'    => '#bang-gia',
		'hero_btn2_label'  => 'Yêu cầu báo giá',
		'hero_btn2_url'    => '#yeu-cau-bao-gia',
		'hl_1_value'       => '',
		'hl_1_label'       => '',
		'hl_2_value'       => '',
		'hl_2_label'       => '',
		'hl_3_value'       => '',
		'hl_3_label'       => '',
		'hl_4_value'       => '',
		'hl_4_label'       => '',
		'intro_eyebrow'    => 'Giới thiệu',
		'intro_title'      => '',
		'intro_text'       => '',
		'intro_image_id'   => '',
		'price_eyebrow'    => 'Danh mục sản phẩm & giá bán',
		'price_title'      => '',
		'price_text'       => 'Dùng ô tìm kiếm để lọc nhanh theo model, công suất hoặc điện áp.',
		'price_note'       => 'Giá bán chưa bao gồm VAT. Giá cần được xác nhận lại tại thời điểm đặt hàng.',
		'industry_eyebrow' => 'Ngành nghề ứng dụng',
		'industry_title'   => 'Một thương hiệu – nhiều ứng dụng',
		'industries'       => '',
		'quote_eyebrow'    => 'Tư vấn & báo giá',
		'quote_title'      => 'Chọn đúng model cho ứng dụng của bạn.',
		'quote_text'       => 'Để lại thông tin, đội ngũ Siêu Phong sẽ liên hệ tư vấn và báo giá.',
	);
}

/**
 * @return array<string,string>
 */
function sp_get_brand_meta( int $post_id ): array {
	$stored = get_post_meta( $post_id, SP_BRAND_META_KEY, true );
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	$meta = array_merge( sp_brand_defaults(), array_map( 'strval', $stored ) );
	if ( '' === $meta['hero_title'] ) {
		$meta['hero_title'] = get_the_title( $post_id );
	}
	if ( '' === $meta['intro_title'] ) {
		$meta['intro_title'] = get_the_title( $post_id );
	}
	if ( '' === $meta['price_title'] ) {
		$meta['price_title'] = 'Tra cứu model ' . get_the_title( $post_id );
	}
	if ( '' === $meta['hero_eyebrow'] ) {
		$meta['hero_eyebrow'] = get_the_title( $post_id );
	}
	return $meta;
}

/**
 * Keep in-page anchors on the brand page. Other links use the homepage helper.
 */
function sp_brand_link( string $url ): string {
	$url = trim( $url );
	if ( '' !== $url && '#' === $url[0] ) {
		return $url;
	}
	return sp_home_link( $url );
}

function sp_brand_meta( int $post_id, string $key ): string {
	$meta = sp_get_brand_meta( $post_id );
	return isset( $meta[ $key ] ) ? (string) $meta[ $key ] : '';
}

/**
 * @return array<int,array<string,string>>
 */
function sp_get_brand_prices( int $post_id ): array {
	$rows = get_post_meta( $post_id, SP_BRAND_PRICES_KEY, true );
	return is_array( $rows ) ? $rows : array();
}

/**
 * @return string[]
 */
function sp_brand_price_columns(): array {
	return array( 'stt', 'model', 'power', 'flow_m3h', 'flow_lpm', 'head', 'dn', 'voltage', 'price', 'origin', 'catalogue' );
}

/**
 * @return array<string,string>
 */
function sp_brand_price_labels(): array {
	return array(
		'stt'       => 'STT',
		'model'     => 'Model bơm',
		'power'     => 'Công suất (kW)',
		'flow_m3h'  => 'Lưu lượng (m3/h)',
		'flow_lpm'  => 'Lưu lượng (lít/phút)',
		'head'      => 'Cột áp (m)',
		'dn'        => 'Đường kính DN (mm)',
		'voltage'   => 'Điện áp (V)',
		'price'     => 'Giá bán chưa VAT',
		'origin'    => 'Xuất xứ',
		'catalogue' => 'Catalogue',
	);
}

function sp_brand_normalize_header( string $header ): string {
	$header = str_replace( array( "\r", "\n", "\t" ), ' ', $header );
	$header = preg_replace( '/\s+/', ' ', $header );
	$header = is_string( $header ) ? trim( $header ) : '';
	if ( function_exists( 'mb_strtolower' ) ) {
		$header = mb_strtolower( $header, 'UTF-8' );
	} else {
		$header = strtolower( $header );
	}
	// LiteSpeed iconv drops Vietnamese letters, so map them directly.
	$header = strtr(
		$header,
		array(
			'à' => 'a',
			'á' => 'a',
			'ạ' => 'a',
			'ả' => 'a',
			'ã' => 'a',
			'â' => 'a',
			'ầ' => 'a',
			'ấ' => 'a',
			'ậ' => 'a',
			'ẩ' => 'a',
			'ẫ' => 'a',
			'ă' => 'a',
			'ằ' => 'a',
			'ắ' => 'a',
			'ặ' => 'a',
			'ẳ' => 'a',
			'ẵ' => 'a',
			'è' => 'e',
			'é' => 'e',
			'ẹ' => 'e',
			'ẻ' => 'e',
			'ẽ' => 'e',
			'ê' => 'e',
			'ề' => 'e',
			'ế' => 'e',
			'ệ' => 'e',
			'ể' => 'e',
			'ễ' => 'e',
			'ì' => 'i',
			'í' => 'i',
			'ị' => 'i',
			'ỉ' => 'i',
			'ĩ' => 'i',
			'ò' => 'o',
			'ó' => 'o',
			'ọ' => 'o',
			'ỏ' => 'o',
			'õ' => 'o',
			'ô' => 'o',
			'ồ' => 'o',
			'ố' => 'o',
			'ộ' => 'o',
			'ổ' => 'o',
			'ỗ' => 'o',
			'ơ' => 'o',
			'ờ' => 'o',
			'ớ' => 'o',
			'ợ' => 'o',
			'ở' => 'o',
			'ỡ' => 'o',
			'ù' => 'u',
			'ú' => 'u',
			'ụ' => 'u',
			'ủ' => 'u',
			'ũ' => 'u',
			'ư' => 'u',
			'ừ' => 'u',
			'ứ' => 'u',
			'ự' => 'u',
			'ử' => 'u',
			'ữ' => 'u',
			'ỳ' => 'y',
			'ý' => 'y',
			'ỵ' => 'y',
			'ỷ' => 'y',
			'ỹ' => 'y',
			'đ' => 'd',
		)
	);
	$header = preg_replace( '/[^a-z0-9]+/', ' ', $header );
	return is_string( $header ) ? trim( $header ) : '';
}

function sp_brand_header_key( string $header ): string {
	$key = sp_brand_normalize_header( $header );
	$map = array(
		'stt'                 => 'stt',
		'model bom'           => 'model',
		'model'               => 'model',
		'cong suat kw'        => 'power',
		'cong suat'           => 'power',
		'luu luong m3 h'      => 'flow_m3h',
		'luu luong m3'        => 'flow_m3h',
		'luu luong lit phut'  => 'flow_lpm',
		'luu luong lit'       => 'flow_lpm',
		'cot ap met'          => 'head',
		'cot ap m'            => 'head',
		'cot ap'              => 'head',
		'duong kinh dn mm'    => 'dn',
		'duong kinh dn'       => 'dn',
		'dien ap v'           => 'voltage',
		'dien ap'             => 'voltage',
		'gia ban chua vat'    => 'price',
		'gia ban'             => 'price',
		'xuat xu'             => 'origin',
		'catalogue'           => 'catalogue',
		'bao gia'             => 'quote',
	);
	return isset( $map[ $key ] ) ? $map[ $key ] : '';
}

function sp_xlsx_col_index( string $cell_ref ): int {
	$letters = preg_replace( '/[^A-Z]/', '', strtoupper( $cell_ref ) );
	$letters = is_string( $letters ) ? $letters : '';
	$index   = 0;
	$length  = strlen( $letters );
	for ( $i = 0; $i < $length; $i++ ) {
		$index = ( $index * 26 ) + ( ord( $letters[ $i ] ) - 64 );
	}
	return max( 0, $index - 1 );
}

/**
 * @return array<int,string>
 */
function sp_xlsx_shared_strings( ZipArchive $zip ): array {
	$xml = $zip->getFromName( 'xl/sharedStrings.xml' );
	if ( ! is_string( $xml ) || '' === $xml ) {
		return array();
	}
	$doc = simplexml_load_string( $xml );
	if ( ! $doc ) {
		return array();
	}
	$strings = array();
	foreach ( $doc->si as $si ) {
		$text = '';
		if ( isset( $si->t ) ) {
			$text = (string) $si->t;
		} else {
			foreach ( $si->r as $run ) {
				$text .= (string) $run->t;
			}
		}
		$strings[] = $text;
	}
	return $strings;
}

function sp_xlsx_first_sheet_path( ZipArchive $zip ): string {
	$workbook = $zip->getFromName( 'xl/workbook.xml' );
	$rels     = $zip->getFromName( 'xl/_rels/workbook.xml.rels' );
	if ( ! is_string( $workbook ) || ! is_string( $rels ) ) {
		return 'xl/worksheets/sheet1.xml';
	}
	$book = simplexml_load_string( $workbook );
	$rel  = simplexml_load_string( $rels );
	if ( ! $book || ! $rel || ! isset( $book->sheets->sheet[0] ) ) {
		return 'xl/worksheets/sheet1.xml';
	}
	$attrs = $book->sheets->sheet[0]->attributes( 'http://schemas.openxmlformats.org/officeDocument/2006/relationships' );
	$rid   = $attrs ? (string) $attrs['id'] : '';
	foreach ( $rel->Relationship as $relationship ) {
		if ( (string) $relationship['Id'] === $rid ) {
			$target = (string) $relationship['Target'];
			$target = ltrim( $target, '/' );
			if ( 0 !== strpos( $target, 'xl/' ) ) {
				$target = 'xl/' . $target;
			}
			return $target;
		}
	}
	return 'xl/worksheets/sheet1.xml';
}

/**
 * @param string[] $shared Shared strings.
 */
function sp_xlsx_cell_value( SimpleXMLElement $cell, array $shared ): string {
	$type = (string) $cell['t'];
	if ( 's' === $type ) {
		$idx = isset( $cell->v ) ? (int) $cell->v : -1;
		return isset( $shared[ $idx ] ) ? (string) $shared[ $idx ] : '';
	}
	if ( 'inlineStr' === $type ) {
		if ( isset( $cell->is->t ) ) {
			return (string) $cell->is->t;
		}
		$text = '';
		if ( isset( $cell->is->r ) ) {
			foreach ( $cell->is->r as $run ) {
				$text .= (string) $run->t;
			}
		}
		return $text;
	}
	if ( isset( $cell->v ) ) {
		return (string) $cell->v;
	}
	return '';
}

/**
 * @return array<int,array<string,string>>|WP_Error
 */
function sp_brand_parse_xlsx( string $path ) {
	if ( ! class_exists( 'ZipArchive' ) ) {
		return new WP_Error( 'sp_xlsx_zip', 'Máy chủ chưa bật ZipArchive nên chưa đọc được file Excel.' );
	}
	$zip = new ZipArchive();
	if ( true !== $zip->open( $path ) ) {
		return new WP_Error( 'sp_xlsx_open', 'Không mở được file Excel.' );
	}
	$shared = sp_xlsx_shared_strings( $zip );
	$sheet  = $zip->getFromName( sp_xlsx_first_sheet_path( $zip ) );
	$zip->close();
	if ( ! is_string( $sheet ) || '' === $sheet ) {
		return new WP_Error( 'sp_xlsx_sheet', 'File Excel không có sheet dữ liệu.' );
	}
	$doc = simplexml_load_string( $sheet );
	if ( ! $doc || ! isset( $doc->sheetData->row ) ) {
		return new WP_Error( 'sp_xlsx_rows', 'File Excel không có dòng dữ liệu.' );
	}

	$grid = array();
	foreach ( $doc->sheetData->row as $row ) {
		$line = array();
		foreach ( $row->c as $cell ) {
			$line[ sp_xlsx_col_index( (string) $cell['r'] ) ] = sp_xlsx_cell_value( $cell, $shared );
		}
		$grid[] = $line;
	}
	if ( ! $grid ) {
		return new WP_Error( 'sp_xlsx_empty', 'File Excel trống.' );
	}

	$header_map = array();
	foreach ( $grid[0] as $col => $label ) {
		$key = sp_brand_header_key( (string) $label );
		if ( '' !== $key && 'quote' !== $key ) {
			$header_map[ (int) $col ] = $key;
		}
	}
	if ( ! in_array( 'model', $header_map, true ) ) {
		return new WP_Error( 'sp_xlsx_header', 'Hàng đầu cần có cột Model bơm, giống file mẫu BẢNG GIÁ WILO.' );
	}

	$rows = array();
	$count = count( $grid );
	for ( $i = 1; $i < $count; $i++ ) {
		if ( count( $rows ) >= 2000 ) {
			break;
		}
		$item = array();
		foreach ( sp_brand_price_columns() as $column ) {
			$item[ $column ] = '';
		}
		foreach ( $header_map as $col => $key ) {
			$item[ $key ] = isset( $grid[ $i ][ $col ] ) ? trim( (string) $grid[ $i ][ $col ] ) : '';
		}
		foreach ( array( 'power', 'flow_m3h', 'flow_lpm', 'head', 'voltage', 'stt' ) as $spec ) {
			if ( '' !== $item[ $spec ] && is_numeric( $item[ $spec ] ) ) {
				$item[ $spec ] = sp_brand_format_spec( $item[ $spec ] );
			}
		}
		if ( '' === $item['model'] ) {
			continue;
		}
		if ( '' === $item['stt'] ) {
			$item['stt'] = (string) ( count( $rows ) + 1 );
		}
		$rows[] = $item;
	}
	if ( ! $rows ) {
		return new WP_Error( 'sp_xlsx_norows', 'Không thấy dòng model nào trong file Excel.' );
	}
	return $rows;
}

function sp_brand_format_price( string $price ): string {
	$raw = trim( $price );
	if ( '' === $raw ) {
		return '';
	}
	$normalized = str_replace( array( ' ', ',', '.' ), '', $raw );
	if ( preg_match( '/^\d+$/', $normalized ) ) {
		return number_format( (float) $normalized, 0, ',', '.' ) . ' ₫';
	}
	if ( is_numeric( $raw ) ) {
		return number_format( (float) $raw, 0, ',', '.' ) . ' ₫';
	}
	return $raw;
}

/**
 * First number in a spec, used only to sort filter options.
 */
function sp_brand_spec_sort_number( string $value ): ?float {
	$normalized = str_replace( ',', '.', $value );
	if ( ! preg_match( '/-?\d+(?:\.\d+)?/', $normalized, $match ) ) {
		return null;
	}
	return (float) $match[0];
}

/**
 * Distinct non-empty price values, numeric ones first.
 *
 * @param array<int,array<string,string>> $prices Price rows.
 * @return string[]
 */
function sp_brand_price_filter_values( array $prices, string $column ): array {
	$values = array();
	foreach ( $prices as $row ) {
		$value = isset( $row[ $column ] ) ? sp_brand_format_spec( trim( (string) $row[ $column ] ) ) : '';
		if ( '' !== $value ) {
			$values[ $value ] = $value;
		}
	}
	$values = array_values( $values );
	usort(
		$values,
		static function ( string $left, string $right ): int {
			$left_number  = sp_brand_spec_sort_number( $left );
			$right_number = sp_brand_spec_sort_number( $right );
			if ( null !== $left_number && null !== $right_number && $left_number !== $right_number ) {
				return $left_number <=> $right_number;
			}
			return strnatcasecmp( $left, $right );
		}
	);
	return $values;
}

function sp_brand_format_spec( string $value ): string {
	$value = trim( $value );
	if ( '' === $value || ! is_numeric( $value ) ) {
		return $value;
	}
	$number = (float) $value;
	$text   = rtrim( rtrim( number_format( $number, 4, '.', '' ), '0' ), '.' );
	return '' === $text ? '0' : $text;
}

/**
 * @return string[]
 */
function sp_brand_industry_list( string $text ): array {
	$lines = preg_split( '/\r\n|\r|\n/', $text );
	$out   = array();
	if ( ! is_array( $lines ) ) {
		return $out;
	}
	foreach ( $lines as $line ) {
		$line = trim( (string) $line );
		if ( '' !== $line ) {
			$out[] = $line;
		}
	}
	return $out;
}

function sp_register_brand_metabox(): void {
	add_meta_box(
		'sp-brand',
		__( 'Nội dung thương hiệu', 'sieu-phong' ),
		'sp_render_brand_metabox',
		'brand',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sp_register_brand_metabox' );

function sp_render_brand_metabox( WP_Post $post ): void {
	$meta   = sp_get_brand_meta( (int) $post->ID );
	$prices = sp_get_brand_prices( (int) $post->ID );
	$image  = absint( $meta['hero_image_id'] );
	$url    = $image ? wp_get_attachment_image_url( $image, 'medium' ) : '';
	wp_nonce_field( 'sp_save_brand', 'sp_brand_nonce' );
	?>
	<div class="sp-home-meta" data-sp-brand-meta data-post-id="<?php echo esc_attr( (string) $post->ID ); ?>">
		<p>Các field này hiện trên trang chi tiết thương hiệu. Ảnh chọn từ Thư viện Media.</p>
		<section class="sp-home-sec">
			<h3>Hero</h3>
			<?php
			sp_brand_admin_text( 'hero_eyebrow', 'Nhãn nhỏ', $meta );
			sp_brand_admin_text( 'hero_title', 'Tiêu đề', $meta );
			sp_brand_admin_area( 'hero_text', 'Mô tả', $meta );
			?>
			<p>Ảnh hero trên trang chi tiết lấy từ ảnh đại diện của thương hiệu.</p>
			<div class="sp-field" data-sp-image-field>
				<span class="sp-label">Ảnh dự phòng</span>
				<input type="hidden" name="sp_brand[hero_image_id]" value="<?php echo esc_attr( (string) $image ); ?>" data-sp-image-id>
				<div class="sp-image-preview" data-sp-image-preview>
					<?php if ( $url ) : ?>
						<img src="<?php echo esc_url( $url ); ?>" alt="">
					<?php endif; ?>
				</div>
				<button type="button" class="button" data-sp-image-pick>Chọn ảnh</button>
				<button type="button" class="button-link" data-sp-image-clear>Bỏ ảnh</button>
			</div>
			<?php
			sp_brand_admin_text( 'hero_btn1_label', 'Nút 1', $meta );
			sp_brand_admin_text( 'hero_btn1_url', 'Link nút 1', $meta );
			sp_brand_admin_text( 'hero_btn2_label', 'Nút 2', $meta );
			sp_brand_admin_text( 'hero_btn2_url', 'Link nút 2', $meta );
			?>
		</section>
		<section class="sp-home-sec">
			<h3>4 điểm nổi bật</h3>
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<?php sp_brand_admin_text( "hl_{$i}_value", 'Điểm ' . $i . ' — số liệu', $meta ); ?>
				<?php sp_brand_admin_text( "hl_{$i}_label", 'Điểm ' . $i . ' — nhãn', $meta ); ?>
			<?php endfor; ?>
		</section>
		<section class="sp-home-sec">
			<h3>Giới thiệu ngắn</h3>
			<?php
			sp_brand_admin_text( 'intro_eyebrow', 'Nhãn nhỏ', $meta );
			sp_brand_admin_text( 'intro_title', 'Tiêu đề', $meta );
			sp_brand_admin_area( 'intro_text', 'Nội dung', $meta );
			$intro_image = absint( $meta['intro_image_id'] );
			$intro_url   = $intro_image ? wp_get_attachment_image_url( $intro_image, 'medium' ) : '';
			?>
			<div class="sp-field" data-sp-image-field>
				<span class="sp-label">Ảnh bên phải</span>
				<input type="hidden" name="sp_brand[intro_image_id]" value="<?php echo esc_attr( (string) $intro_image ); ?>" data-sp-image-id>
				<div class="sp-image-preview" data-sp-image-preview>
					<?php if ( $intro_url ) : ?>
						<img src="<?php echo esc_url( $intro_url ); ?>" alt="">
					<?php endif; ?>
				</div>
				<button type="button" class="button" data-sp-image-pick>Chọn ảnh</button>
				<button type="button" class="button-link" data-sp-image-clear>Bỏ ảnh</button>
			</div>
		</section>
		<section class="sp-home-sec">
			<h3>Bảng giá</h3>
			<?php
			sp_brand_admin_text( 'price_eyebrow', 'Nhãn nhỏ', $meta );
			sp_brand_admin_text( 'price_title', 'Tiêu đề', $meta );
			sp_brand_admin_area( 'price_text', 'Mô tả', $meta );
			sp_brand_admin_area( 'price_note', 'Ghi chú dưới bảng', $meta );
			?>
			<p><strong>Đang có <?php echo esc_html( (string) count( $prices ) ); ?> dòng giá.</strong> Nhập file Excel .xlsx với hàng tiêu đề giống mẫu: STT, Model bơm, Công suất (Kw), Lưu lượng (m3/h), Lưu lượng (lít/phút), Cột áp (met), Đường kính DN (mm), Điện áp (V), Giá bán chưa VAT, Xuất xứ, Catalogue, Báo giá. Lần nhập mới sẽ thay toàn bộ bảng giá của thương hiệu này.</p>
			<p>
				<input type="file" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" data-sp-brand-xlsx>
				<button type="button" class="button button-primary" data-sp-brand-import>Nhập bảng giá</button>
				<span data-sp-brand-import-status></span>
			</p>
		</section>
		<section class="sp-home-sec">
			<h3>Ngành nghề</h3>
			<?php
			sp_brand_admin_text( 'industry_eyebrow', 'Nhãn nhỏ', $meta );
			sp_brand_admin_text( 'industry_title', 'Tiêu đề', $meta );
			sp_brand_admin_area( 'industries', 'Mỗi dòng một ngành nghề', $meta );
			?>
		</section>
		<section class="sp-home-sec">
			<h3>Yêu cầu báo giá</h3>
			<?php
			sp_brand_admin_text( 'quote_eyebrow', 'Nhãn nhỏ', $meta );
			sp_brand_admin_text( 'quote_title', 'Tiêu đề', $meta );
			sp_brand_admin_area( 'quote_text', 'Mô tả', $meta );
			?>
			<p>Form lấy từ Forms liên hệ của lamda-extra. Khi khách bấm Yêu cầu báo giá trên một dòng, trang cuộn xuống form và điền Model quan tâm. Dữ liệu gửi được lưu trong Phản hồi từ forms.</p>
		</section>
	</div>
	<?php
}

/**
 * @param array<string,string> $meta Meta.
 */
function sp_brand_admin_text( string $key, string $label, array $meta ): void {
	printf(
		'<label class="sp-field"><span class="sp-label">%1$s</span><input type="text" class="large-text" name="sp_brand[%2$s]" value="%3$s"></label>',
		esc_html( $label ),
		esc_attr( $key ),
		esc_attr( isset( $meta[ $key ] ) ? (string) $meta[ $key ] : '' )
	);
}

/**
 * @param array<string,string> $meta Meta.
 */
function sp_brand_admin_area( string $key, string $label, array $meta ): void {
	printf(
		'<label class="sp-field"><span class="sp-label">%1$s</span><textarea class="large-text" rows="4" name="sp_brand[%2$s]">%3$s</textarea></label>',
		esc_html( $label ),
		esc_attr( $key ),
		esc_textarea( isset( $meta[ $key ] ) ? (string) $meta[ $key ] : '' )
	);
}

function sp_save_brand_meta( int $post_id ): void {
	if ( ! isset( $_POST['sp_brand_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sp_brand_nonce'] ) ), 'sp_save_brand' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['sp_brand'] ) || ! is_array( $_POST['sp_brand'] ) ) {
		return;
	}
	$raw  = wp_unslash( $_POST['sp_brand'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$out  = array();
	$areas = array( 'hero_text', 'intro_text', 'price_text', 'price_note', 'industries', 'quote_text' );
	$links = array( 'hero_btn1_url', 'hero_btn2_url' );
	foreach ( sp_brand_defaults() as $key => $default ) {
		$value = isset( $raw[ $key ] ) ? (string) $raw[ $key ] : '';
		if ( 'hero_image_id' === $key || 'intro_image_id' === $key ) {
			$out[ $key ] = (string) absint( $value );
		} elseif ( in_array( $key, $areas, true ) ) {
			$out[ $key ] = sanitize_textarea_field( $value );
		} elseif ( in_array( $key, $links, true ) ) {
			$out[ $key ] = sp_sanitize_link( $value );
		} else {
			$out[ $key ] = sanitize_text_field( $value );
		}
	}
	update_post_meta( $post_id, SP_BRAND_META_KEY, $out );
}
add_action( 'save_post_brand', 'sp_save_brand_meta' );

function sp_brand_admin_assets( string $hook ): void {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'brand' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'sp-admin', SP_THEME_URI . '/assets/css/admin.css', array(), SP_THEME_VERSION );
	wp_enqueue_script( 'sp-admin', SP_THEME_URI . '/assets/js/admin.js', array( 'jquery' ), SP_THEME_VERSION, true );
	wp_enqueue_script( 'sp-brand-admin', SP_THEME_URI . '/assets/js/brand-admin.js', array(), SP_THEME_VERSION, true );
	wp_localize_script(
		'sp-brand-admin',
		'spBrandAdmin',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'sp_import_brand_prices' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'sp_brand_admin_assets' );

function sp_ajax_import_brand_prices(): void {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'sp_import_brand_prices' ) ) {
		wp_send_json_error( array( 'message' => 'Phiên làm việc hết hạn. Tải lại trang rồi nhập lại.' ), 403 );
	}
	$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
	if ( $post_id < 1 || 'brand' !== get_post_type( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		wp_send_json_error( array( 'message' => 'Không có quyền nhập bảng giá cho thương hiệu này.' ), 403 );
	}
	if ( empty( $_FILES['file']['tmp_name'] ) || ! is_uploaded_file( $_FILES['file']['tmp_name'] ) ) {
		wp_send_json_error( array( 'message' => 'Chọn file Excel .xlsx trước khi nhập.' ), 400 );
	}
	$name = isset( $_FILES['file']['name'] ) ? (string) $_FILES['file']['name'] : '';
	if ( 'xlsx' !== strtolower( pathinfo( $name, PATHINFO_EXTENSION ) ) ) {
		wp_send_json_error( array( 'message' => 'Chỉ nhận file .xlsx giống mẫu bảng giá.' ), 400 );
	}
	$rows = sp_brand_parse_xlsx( (string) $_FILES['file']['tmp_name'] );
	if ( is_wp_error( $rows ) ) {
		wp_send_json_error( array( 'message' => $rows->get_error_message() ), 400 );
	}
	update_post_meta( $post_id, SP_BRAND_PRICES_KEY, $rows );
	wp_send_json_success(
		array(
			'message' => 'Đã nhập ' . count( $rows ) . ' dòng giá.',
			'count'   => count( $rows ),
		)
	);
}
add_action( 'wp_ajax_sp_import_brand_prices', 'sp_ajax_import_brand_prices' );

/**
 * Brand quote form ID.
 */
function sp_get_brand_quote_form_id(): int {
	$id = absint( get_option( SP_BRAND_QUOTE_FORM_OPT, 0 ) );
	if ( $id > 0 && 'lamda_form' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) {
		return $id;
	}
	return 0;
}

/**
 * Create the brand quote form once.
 */
function sp_ensure_brand_quote_form(): int {
	$existing = sp_get_brand_quote_form_id();
	if ( $existing > 0 ) {
		sp_require_quote_email( $existing );
		return $existing;
	}
	if ( ! class_exists( 'Lamda_Extra_Forms' ) || ! post_type_exists( 'lamda_form' ) ) {
		return 0;
	}
	$found = get_posts(
		array(
			'post_type'      => 'lamda_form',
			'post_status'    => 'publish',
			'name'           => SP_BRAND_QUOTE_SLUG,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( $found ) {
		update_option( SP_BRAND_QUOTE_FORM_OPT, (int) $found[0], false );
		sp_require_quote_email( (int) $found[0] );
		return (int) $found[0];
	}

	$form_id = wp_insert_post(
		array(
			'post_type'   => 'lamda_form',
			'post_status' => 'publish',
			'post_title'  => 'Báo giá thương hiệu — Siêu Phong',
			'post_name'   => SP_BRAND_QUOTE_SLUG,
		),
		true
	);
	if ( is_wp_error( $form_id ) || ! $form_id ) {
		return 0;
	}

	$config           = Lamda_Extra_Forms::get_default_form_config();
	$config['fields'] = array(
		array(
			'id'       => 'f_brand',
			'type'     => 'hidden',
			'label'    => 'Thương hiệu',
			'name'         => 'thuonghieu',
			'required'     => false,
			'value_source' => 'custom',
			'value'        => '',
		),
		array(
			'id'             => 'f_model',
			'type'           => 'text',
			'label'          => 'Model quan tâm',
			'name'           => 'model',
			'required'       => false,
			'placeholder'    => 'Model quan tâm',
			'label_position' => 'top',
		),
		array(
			'id'      => 'f_row_name',
			'type'    => 'layout_12_12',
			'columns' => array(
				array(
					array(
						'id'             => 'f_name',
						'type'           => 'text',
						'label'          => 'Họ và tên',
						'name'           => 'hoten',
						'required'       => true,
						'placeholder'    => 'Họ và tên',
						'label_position' => 'top',
					),
				),
				array(
					array(
						'id'             => 'f_phone',
						'type'           => 'tel',
						'label'          => 'Số điện thoại',
						'name'           => 'phone',
						'required'       => true,
						'placeholder'    => 'Số điện thoại',
						'label_position' => 'top',
					),
				),
			),
		),
		array(
			'id'             => 'f_email',
			'type'           => 'email',
			'label'          => 'Email',
			'name'           => 'email',
			'required'       => true,
			'placeholder'    => 'Email',
			'label_position' => 'top',
		),
		array(
			'id'             => 'f_need',
			'type'           => 'textarea',
			'label'          => 'Ứng dụng / yêu cầu kỹ thuật',
			'name'           => 'nhucau',
			'required'       => false,
			'placeholder'    => 'Ứng dụng, lưu lượng, cột áp...',
			'label_position' => 'top',
		),
		array(
			'id'    => 'f_submit',
			'type'  => 'submit',
			'label' => 'GỬI YÊU CẦU BÁO GIÁ',
			'name'  => 'submit',
		),
	);
	$config['messages'] = array(
		'success'    => 'Đã gửi yêu cầu báo giá. Chúng tôi sẽ liên hệ sớm.',
		'error'      => 'Chưa gửi được. Vui lòng thử lại.',
		'validation' => 'Kiểm tra họ tên, số điện thoại và email rồi gửi lại.',
	);
	$to = sp_get_option( 'email' );
	if ( ! is_email( $to ) ) {
		$to = (string) get_option( 'admin_email' );
	}
	$config['mail'] = array(
		'to'       => $to,
		'subject'  => 'Báo giá {thuonghieu}: {model}',
		'body'     => "Thương hiệu: {thuonghieu}\nModel: {model}\nHọ tên: {hoten}\nĐiện thoại: {phone}\nEmail: {email}\nNhu cầu:\n{nhucau}\n",
		'from'     => '',
		'reply_to' => '{email}',
	);
	$config['design'] = array(
		'accent'        => '#1c8dc8',
		'bg'            => '#ffffff',
		'bg_opacity'    => 100,
		'backdrop_blur' => 0,
		'border'        => '#d5e6f0',
		'border_width'  => 1,
		'button'        => '#1c8dc8',
		'input_bg'      => '#ffffff',
		'label'         => '#17313f',
		'radius'        => 9,
	);
	Lamda_Extra_Forms::save_form_config( (int) $form_id, $config );
	update_option( SP_BRAND_QUOTE_FORM_OPT, (int) $form_id, false );
	sp_require_quote_email( (int) $form_id );
	return (int) $form_id;
}
add_action( 'wp_loaded', 'sp_ensure_brand_quote_form' );

function sp_render_brand_quote_form( int $post_id ): string {
	$form_id = sp_ensure_brand_quote_form();
	if ( $form_id < 1 || ! shortcode_exists( 'lamda_form' ) ) {
		if ( current_user_can( 'edit_theme_options' ) ) {
			return '<p>Chưa có form báo giá. Bật plugin lamda-extra rồi mở lại trang này.</p>';
		}
		return '';
	}
	$html = do_shortcode( '[lamda_form id="' . $form_id . '"]' );
	$brand = get_the_title( $post_id );
	$html  = preg_replace(
		'/(<input[^>]*name="thuonghieu"[^>]*value=")[^"]*(")/',
		'$1' . esc_attr( $brand ) . '$2',
		$html,
		1
	);
	return is_string( $html ) ? $html : '';
}

function sp_enqueue_brand_assets(): void {
	if ( ! is_singular( 'brand' ) ) {
		return;
	}
	wp_enqueue_style( 'sp-brand', SP_THEME_URI . '/assets/css/brand.css', array( 'sp-style' ), SP_THEME_VERSION );
	wp_enqueue_script( 'sp-brand', SP_THEME_URI . '/assets/js/brand.js', array(), SP_THEME_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'sp_enqueue_brand_assets', 20 );
