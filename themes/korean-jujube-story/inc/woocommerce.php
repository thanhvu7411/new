<?php
/**
 * WooCommerce — theme support, product metabox, templates helpers.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Product info meta keys.
 *
 * @return array<string,array{label:string,default:string,type:string}>
 */
function kjs_product_meta_fields(): array {
	return array(
		'_kjs_origin'  => array(
			'label'   => __( 'Xuất xứ', 'korean-jujube-story' ),
			'default' => 'Hàn Quốc',
			'type'    => 'text',
		),
		'_kjs_region'  => array(
			'label'   => __( 'Vùng trồng', 'korean-jujube-story' ),
			'default' => '',
			'type'    => 'text',
		),
		'_kjs_spec'    => array(
			'label'   => __( 'Quy cách', 'korean-jujube-story' ),
			'default' => '',
			'type'    => 'text',
		),
		'_kjs_feature' => array(
			'label'   => __( 'Đặc điểm', 'korean-jujube-story' ),
			'default' => '',
			'type'    => 'textarea',
		),
	);
}

/**
 * @param int    $product_id Product ID.
 * @param string $key        Meta key.
 */
function kjs_get_product_meta( int $product_id, string $key ): string {
	$fields = kjs_product_meta_fields();
	$raw    = get_post_meta( $product_id, $key, true );
	if ( ( '' === $raw || null === $raw ) && isset( $fields[ $key ]['default'] ) && '' !== $fields[ $key ]['default'] ) {
		return (string) $fields[ $key ]['default'];
	}
	return is_string( $raw ) ? $raw : '';
}

function kjs_woocommerce_setup(): void {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	// Compact catalog.
	add_filter( 'loop_shop_per_page', static fn() => 12 );
	add_filter( 'loop_shop_columns', static fn() => 3 );
	add_filter( 'woocommerce_product_thumbnails_columns', static fn() => 4 );
	add_filter( 'woocommerce_output_related_products_args', static function ( $args ) {
		$args['posts_per_page'] = 3;
		$args['columns']        = 3;
		return $args;
	} );

	// Custom card markup owns its own links.
	remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
}

/**
 * Enqueue WooCommerce styles.
 */
function kjs_woocommerce_assets(): void {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	wp_enqueue_style(
		'kjs-woocommerce',
		KJS_THEME_URI . '/assets/css/woocommerce.css',
		array( 'kjs-theme' ),
		KJS_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'kjs_woocommerce_assets', 20 );

/**
 * Cart count for header badge.
 */
function kjs_wc_cart_count(): int {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return 0;
	}
	return (int) WC()->cart->get_cart_contents_count();
}

function kjs_wc_cart_url(): string {
	return function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
}

/**
 * Metabox.
 */
function kjs_register_product_metabox(): void {
	add_meta_box(
		'kjs_product_info',
		__( 'Thông tin sản phẩm (KJS)', 'korean-jujube-story' ),
		'kjs_render_product_metabox',
		'product',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'kjs_register_product_metabox' );

/**
 * @param WP_Post $post Post.
 */
function kjs_render_product_metabox( $post ): void {
	wp_nonce_field( 'kjs_product_meta_save', 'kjs_product_meta_nonce' );
	$fields = kjs_product_meta_fields();
	echo '<div class="kjs-product-metabox" style="display:grid;gap:12px;padding-top:6px">';
	foreach ( $fields as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		if ( ( '' === $value || null === $value ) && '' !== $field['default'] ) {
			$value = $field['default'];
		}
		$value = is_string( $value ) ? $value : '';
		echo '<p style="margin:0">';
		echo '<label for="' . esc_attr( $key ) . '" style="display:block;font-weight:600;margin-bottom:4px">' . esc_html( $field['label'] ) . '</label>';
		if ( 'textarea' === $field['type'] ) {
			printf(
				'<textarea class="widefat" rows="3" id="%1$s" name="%1$s">%2$s</textarea>',
				esc_attr( $key ),
				esc_textarea( $value )
			);
		} else {
			printf(
				'<input type="text" class="widefat" id="%1$s" name="%1$s" value="%2$s"%3$s>',
				esc_attr( $key ),
				esc_attr( $value ),
				'_kjs_origin' === $key ? ' placeholder="Hàn Quốc"' : ''
			);
		}
		echo '</p>';
	}
	echo '<p class="description" style="margin:0">' . esc_html__( 'Các field này hiển thị cố định ngay dưới tiêu đề sản phẩm trên trang chi tiết.', 'korean-jujube-story' ) . '</p>';
	echo '</div>';
}

/**
 * @param int $post_id Post ID.
 */
function kjs_save_product_metabox( int $post_id ): void {
	if ( ! isset( $_POST['kjs_product_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kjs_product_meta_nonce'] ) ), 'kjs_product_meta_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( 'product' !== get_post_type( $post_id ) ) {
		return;
	}

	foreach ( kjs_product_meta_fields() as $key => $field ) {
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( 'textarea' === $field['type'] ) {
			$value = sanitize_textarea_field( (string) $raw );
		} else {
			$value = sanitize_text_field( (string) $raw );
		}
		if ( '_kjs_origin' === $key && '' === $value ) {
			$value = 'Hàn Quốc';
		}
		update_post_meta( $post_id, $key, $value );
	}
}
add_action( 'save_post_product', 'kjs_save_product_metabox' );

/**
 * Default origin when creating a product.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post.
 * @param bool    $update  Updating.
 */
function kjs_product_default_origin( int $post_id, $post, bool $update ): void {
	if ( $update || 'product' !== $post->post_type ) {
		return;
	}
	if ( '' === (string) get_post_meta( $post_id, '_kjs_origin', true ) ) {
		update_post_meta( $post_id, '_kjs_origin', 'Hàn Quốc' );
	}
}
add_action( 'wp_insert_post', 'kjs_product_default_origin', 20, 3 );

/**
 * Specs block under product title (priority 6; title is 5).
 */
function kjs_render_product_specs_under_title(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$id     = $product->get_id();
	$fields = kjs_product_meta_fields();
	$rows   = array();
	foreach ( $fields as $key => $field ) {
		$val = kjs_get_product_meta( $id, $key );
		if ( '' === $val ) {
			continue;
		}
		$rows[] = array(
			'label' => $field['label'],
			'value' => $val,
		);
	}
	if ( ! $rows ) {
		return;
	}
	echo '<div class="kjs-product-specs" aria-label="' . esc_attr__( 'Thông tin sản phẩm', 'korean-jujube-story' ) . '">';
	foreach ( $rows as $row ) {
		echo '<div class="kjs-product-specs__row">';
		echo '<span class="kjs-product-specs__label">' . esc_html( $row['label'] ) . '</span>';
		echo '<span class="kjs-product-specs__value">' . esc_html( $row['value'] ) . '</span>';
		echo '</div>';
	}
	echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'kjs_render_product_specs_under_title', 6 );

/**
 * Compact specs for archive cards.
 */
function kjs_render_loop_product_specs(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$id     = $product->get_id();
	$origin = kjs_get_product_meta( $id, '_kjs_origin' );
	$region = kjs_get_product_meta( $id, '_kjs_region' );
	$spec   = kjs_get_product_meta( $id, '_kjs_spec' );
	$bits   = array_filter( array( $origin, $region, $spec ) );
	if ( ! $bits ) {
		return;
	}
	echo '<p class="kjs-loop-specs">' . esc_html( implode( ' · ', $bits ) ) . '</p>';
}
add_action( 'woocommerce_after_shop_loop_item_title', 'kjs_render_loop_product_specs', 8 );

/**
 * Keep header cart badges in sync after AJAX add-to-cart.
 *
 * @param array<string,string> $fragments Fragments.
 * @return array<string,string>
 */
function kjs_wc_cart_fragments( array $fragments ): array {
	$count = (string) kjs_wc_cart_count();
	$fragments['span#cart-badge']        = '<span id="cart-badge" class="inline-flex items-center justify-center w-5 h-5 text-[11px] font-bold text-white bg-burgundy rounded-full">' . esc_html( $count ) . '</span>';
	$fragments['span#mobile-cart-badge'] = '<span id="mobile-cart-badge" class="absolute top-1.5 right-1 min-w-[16px] h-4 px-1 rounded-full bg-burgundy text-white text-[10px] font-bold flex items-center justify-center shadow-xs">' . esc_html( $count ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'kjs_wc_cart_fragments' );
