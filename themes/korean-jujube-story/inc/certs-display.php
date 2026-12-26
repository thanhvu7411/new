<?php
/**
 * Shared certification / traceability section rendering (home + products page).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<int,string>
 */
function kjs_cert_document_keys(): array {
	return array(
		1 => 'import',
		2 => 'orchard',
		3 => 'quality',
		4 => 'traceability',
	);
}

/**
 * @param int $index Doc index 1–4.
 */
function kjs_cert_doc_icon_name( int $index ): string {
	$icons = array(
		1 => 'file-check',
		2 => 'trees',
		3 => 'flask-conical',
		4 => 'scan-line',
	);
	return $icons[ $index ] ?? 'file-check';
}

/**
 * @param int $index Doc index 1–4.
 */
function kjs_cert_doc_icon_wrap_class( int $index ): string {
	$tones = array( 1 => 'burgundy', 2 => 'forest', 3 => 'champagne', 4 => 'burgundy' );
	$tone  = $tones[ $index ] ?? 'burgundy';
	if ( 'burgundy' === $tone ) {
		return 'bg-burgundy-soft text-burgundy';
	}
	if ( 'forest' === $tone ) {
		return 'bg-forest-light text-forest';
	}
	return 'bg-amber-50 text-champagne-dark';
}

/**
 * Section context for certs block (video, batch, headings).
 *
 * @param string $source `home` or `products`.
 * @return array<string,mixed>
 */
function kjs_get_cert_section_context( string $source ): array {
	$fallback_cover = 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=900&q=80';

	if ( 'products' === $source ) {
		$m     = kjs_get_products_page_meta();
		$cover = '';
		if ( (int) ( $m['video_cover_id'] ?? 0 ) > 0 ) {
			$cover = (string) wp_get_attachment_image_url( (int) $m['video_cover_id'], 'large' );
		}
		if ( '' === $cover ) {
			$cover = $fallback_cover;
		}
		$yt = function_exists( 'kjs_youtube_embed_url' ) ? kjs_youtube_embed_url( (string) ( $m['video_youtube'] ?? '' ) ) : '';

		return array(
			'badge'         => (string) ( $m['certs_badge'] ?? '' ),
			'title'         => (string) ( $m['certs_title'] ?? '' ),
			'desc'          => (string) ( $m['certs_desc'] ?? '' ),
			'video_title'   => (string) ( $m['video_title'] ?? '' ),
			'video_note'    => (string) ( $m['video_note'] ?? '' ),
			'video_cover'   => $cover,
			'youtube_embed' => $yt,
			'batches'       => kjs_get_cert_batches_from_meta( $m, 'batch_' ),
			'batch_code'    => (string) ( $m['batch_1_code'] ?? $m['batch_code'] ?? '' ),
			'batch_region'  => (string) ( $m['batch_1_region'] ?? $m['batch_region'] ?? '' ),
			'batch_harvest' => (string) ( $m['batch_1_harvest'] ?? $m['batch_harvest'] ?? '' ),
			'batch_import'  => (string) ( $m['batch_1_import'] ?? $m['batch_import'] ?? '' ),
		);
	}

	$cover_id = (int) kjs_home( 'certs_video_image_id' );
	$cover    = $cover_id > 0 ? (string) wp_get_attachment_image_url( $cover_id, 'large' ) : '';
	if ( '' === $cover ) {
		$cover = $fallback_cover;
	}
	$yt = function_exists( 'kjs_youtube_embed_url' ) ? kjs_youtube_embed_url( (string) kjs_home( 'certs_video_youtube' ) ) : '';

	return array(
		'badge'         => (string) kjs_home( 'certs_badge' ),
		'title'         => (string) kjs_home( 'certs_title' ),
		'desc'          => (string) kjs_home( 'certs_desc' ),
		'video_title'   => (string) kjs_home( 'certs_video_title' ),
		'video_note'    => (string) kjs_home( 'certs_video_note' ),
		'video_cover'   => $cover,
		'youtube_embed' => $yt,
		'batches'       => kjs_get_cert_batches_from_meta(
			array(
				'certs_batch_1_code'    => kjs_home( 'certs_batch_1_code' ),
				'certs_batch_1_region'  => kjs_home( 'certs_batch_1_region' ),
				'certs_batch_1_harvest' => kjs_home( 'certs_batch_1_harvest' ),
				'certs_batch_1_import'  => kjs_home( 'certs_batch_1_import' ),
				'certs_batch_2_code'    => kjs_home( 'certs_batch_2_code' ),
				'certs_batch_2_region'  => kjs_home( 'certs_batch_2_region' ),
				'certs_batch_2_harvest' => kjs_home( 'certs_batch_2_harvest' ),
				'certs_batch_2_import'  => kjs_home( 'certs_batch_2_import' ),
				'certs_batch_3_code'    => kjs_home( 'certs_batch_3_code' ),
				'certs_batch_3_region'  => kjs_home( 'certs_batch_3_region' ),
				'certs_batch_3_harvest' => kjs_home( 'certs_batch_3_harvest' ),
				'certs_batch_3_import'  => kjs_home( 'certs_batch_3_import' ),
			),
			'certs_batch_'
		),
		'batch_code'    => (string) kjs_home( 'certs_batch_1_code' ),
		'batch_region'  => (string) kjs_home( 'certs_batch_1_region' ),
		'batch_harvest' => (string) kjs_home( 'certs_batch_1_harvest' ),
		'batch_import'  => (string) kjs_home( 'certs_batch_1_import' ),
	);
}

/**
 * @param array<string,mixed> $meta   Meta.
 * @param string              $prefix Key prefix including trailing underscore pattern: batch_ or certs_batch_.
 * @return array<int,array{code:string,region:string,harvest:string,import:string}>
 */
function kjs_get_cert_batches_from_meta( array $meta, string $prefix ): array {
	$batches = array();
	for ( $i = 1; $i <= 3; $i++ ) {
		$batches[ $i ] = array(
			'code'    => (string) ( $meta[ $prefix . $i . '_code' ] ?? '' ),
			'region'  => (string) ( $meta[ $prefix . $i . '_region' ] ?? '' ),
			'harvest' => (string) ( $meta[ $prefix . $i . '_harvest' ] ?? '' ),
			'import'  => (string) ( $meta[ $prefix . $i . '_import' ] ?? '' ),
		);
	}
	return $batches;
}

/**
 * @param array{code?:string,region?:string,harvest?:string,import?:string} $batch Batch.
 */
function kjs_cert_batch_has_data( array $batch ): bool {
	return '' !== trim( (string) ( $batch['code'] ?? '' ) )
		|| '' !== trim( (string) ( $batch['region'] ?? '' ) )
		|| '' !== trim( (string) ( $batch['harvest'] ?? '' ) )
		|| '' !== trim( (string) ( $batch['import'] ?? '' ) );
}

/**
 * Echo filled lot rows only.
 *
 * @param array{code?:string,region?:string,harvest?:string,import?:string} $batch Batch.
 * @param string                                                           $code_class Class for the lot code.
 */
function kjs_cert_echo_batch_fields( array $batch, string $code_class = 'text-burgundy' ): void {
	$rows = array(
		'code'    => array( __( 'Mã lô:', 'korean-jujube-story' ), $code_class ),
		'region'  => array( __( 'Vùng nguyên liệu:', 'korean-jujube-story' ), '' ),
		'harvest' => array( __( 'Thu hoạch:', 'korean-jujube-story' ), '' ),
		'import'  => array( __( 'Nhập khẩu:', 'korean-jujube-story' ), '' ),
	);
	foreach ( $rows as $key => $row ) {
		$value = trim( (string) ( $batch[ $key ] ?? '' ) );
		if ( '' === $value ) {
			continue;
		}
		$class = $row[1] ? ' class="' . esc_attr( $row[1] ) . '"' : '';
		echo '<div><span class="text-stone-500">' . esc_html( $row[0] ) . '</span> <strong' . $class . '>' . esc_html( $value ) . '</strong></div>';
	}
}

/**
 * Whether a certification document has any list content.
 *
 * @param array<string,mixed> $doc Document.
 */
function kjs_cert_doc_has_content( array $doc ): bool {
	foreach ( array( 'title', 'badge', 'text', 'meta' ) as $key ) {
		if ( '' !== trim( (string) ( $doc[ $key ] ?? '' ) ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Four certification documents for list + modals.
 *
 * @param string $source `home` or `products`.
 * @return array<int,array<string,mixed>>
 */
function kjs_get_cert_documents( string $source ): array {
	$keys = kjs_cert_document_keys();
	$docs = array();

	for ( $i = 1; $i <= 4; $i++ ) {
		if ( 'products' === $source ) {
			$m    = kjs_get_products_page_meta();
			$key  = (string) ( $m[ "doc_{$i}_key" ] ?? $keys[ $i ] );
			$docs[] = array(
				'index' => $i,
				'key'   => '' !== $key ? $key : $keys[ $i ],
				'title' => (string) ( $m[ "doc_{$i}_title" ] ?? '' ),
				'badge' => (string) ( $m[ "doc_{$i}_badge" ] ?? '' ),
				'text'  => (string) ( $m[ "doc_{$i}_text" ] ?? '' ),
				'meta'  => (string) ( $m[ "doc_{$i}_meta" ] ?? '' ),
			);
		} else {
			$docs[] = array(
				'index' => $i,
				'key'   => $keys[ $i ],
				'title' => (string) kjs_home( "certs_doc_{$i}_title" ),
				'badge' => (string) kjs_home( "certs_doc_{$i}_badge" ),
				'text'  => (string) kjs_home( "certs_doc_{$i}_text" ),
				'meta'  => (string) kjs_home( "certs_doc_{$i}_meta" ),
			);
		}
	}

	return $docs;
}

/**
 * @param string $key     Modal key.
 * @param string $trigger `modal` or `sheet`.
 */
function kjs_cert_doc_open_onclick( string $key, string $trigger = 'modal' ): string {
	$key = esc_js( $key );
	if ( 'sheet' === $trigger ) {
		return "openDocBottomSheet('{$key}')";
	}
	return "typeof openDocModal==='function'&&openDocModal('{$key}')";
}