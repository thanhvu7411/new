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

	// Catalog: 4 products / row, no default sorting UI.
	add_filter( 'loop_shop_per_page', static fn() => 12 );
	add_filter( 'loop_shop_columns', static fn() => 4 );
	add_filter( 'woocommerce_product_thumbnails_columns', static fn() => 4 );
	add_filter( 'woocommerce_output_related_products_args', static function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	} );

	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	remove_action( 'woocommerce_after_shop_loop', 'woocommerce_catalog_ordering', 10 );

	// Always show products on the shop page (not category tiles).
	add_filter( 'pre_option_woocommerce_shop_page_display', static fn() => '' );
	add_filter( 'pre_option_woocommerce_category_archive_display', static fn() => '' );

	// Custom homepage-style cards own markup/hooks.
	remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
	remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
	remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
	remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
	remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
	remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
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
 * Category filter pills (homepage-style) for shop / product archives.
 */
function kjs_render_shop_category_filter(): void {
	if ( ! is_shop() && ! is_product_taxonomy() ) {
		return;
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
		)
	);
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return;
	}

	$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	$current  = 'all';
	if ( is_product_category() ) {
		$obj = get_queried_object();
		if ( $obj && ! empty( $obj->slug ) ) {
			$current = (string) $obj->slug;
		}
	}
	?>
	<div class="kjs-shop-filters" id="category-tabs" role="navigation" aria-label="<?php echo esc_attr__( 'Lọc danh mục', 'korean-jujube-story' ); ?>">
		<a href="<?php echo esc_url( $shop_url ); ?>" class="kjs-cat-btn<?php echo 'all' === $current ? ' is-active' : ''; ?>" data-cat="all">
			<?php echo esc_html__( 'Tất cả', 'korean-jujube-story' ); ?>
		</a>
		<?php foreach ( $terms as $term ) : ?>
			<?php
			// Skip uncategorized.
			if ( 'uncategorized' === $term->slug ) {
				continue;
			}
			?>
			<a href="<?php echo esc_url( get_term_link( $term ) ); ?>" class="kjs-cat-btn<?php echo $current === $term->slug ? ' is-active' : ''; ?>" data-cat="<?php echo esc_attr( $term->slug ); ?>">
				<?php echo esc_html( $term->name ); ?>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Badge text for loop cards.
 */
function kjs_product_loop_badge( WC_Product $product ): string {
	if ( $product->is_on_sale() ) {
		return __( 'Khuyến mãi', 'korean-jujube-story' );
	}
	if ( $product->is_featured() ) {
		return __( 'Nổi bật', 'korean-jujube-story' );
	}
	$cats = get_the_terms( $product->get_id(), 'product_cat' );
	if ( $cats && ! is_wp_error( $cats ) ) {
		return (string) $cats[0]->name;
	}
	return __( 'Nhập khẩu chính ngạch', 'korean-jujube-story' );
}

/**
 * Normalized cart lines for sidebar panels.
 *
 * @return array<int,array<string,mixed>>
 */
function kjs_wc_cart_lines(): array {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return array();
	}
	$lines = array();
	foreach ( WC()->cart->get_cart() as $key => $cart_item ) {
		$product = $cart_item['data'] ?? null;
		if ( ! $product instanceof WC_Product ) {
			continue;
		}
		$product_id = $product->get_id();
		$region     = kjs_get_product_meta( $product_id, '_kjs_region' );
		$spec       = kjs_get_product_meta( $product_id, '_kjs_spec' );
		$meta_bits  = array_filter( array( $region, $spec ) );
		$image_id   = $product->get_image_id();
		$image      = $image_id ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : wc_placeholder_img_src( 'thumbnail' );

		$lines[] = array(
			'key'           => (string) $key,
			'name'          => $product->get_name(),
			'url'           => get_permalink( $product->get_id() ),
			'image'         => $image ? (string) $image : '',
			'meta'          => implode( ' · ', $meta_bits ),
			'qty'           => (int) $cart_item['quantity'],
			'subtotal_html' => WC()->cart->get_product_subtotal( $product, (int) $cart_item['quantity'] ),
		);
	}
	return $lines;
}

/**
 * Cart panel markup for fragments / initial render.
 */
function kjs_get_cart_panel_html( string $context = 'desktop' ): string {
	ob_start();
	get_template_part( 'template-parts/cart', 'panel', array( 'context' => $context ) );
	return (string) ob_get_clean();
}

function kjs_get_cart_total_html(): string {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return '0đ';
	}
	return wp_kses_post( WC()->cart->get_cart_subtotal() );
}

/**
 * Keep header cart badges + sidebar panels in sync after AJAX add-to-cart.
 *
 * @param array<string,string> $fragments Fragments.
 * @return array<string,string>
 */
function kjs_wc_cart_fragments( array $fragments ): array {
	$count = (string) kjs_wc_cart_count();
	$fragments['span#cart-badge']        = '<span id="cart-badge" class="inline-flex items-center justify-center w-5 h-5 text-[11px] font-bold text-white bg-burgundy rounded-full">' . esc_html( $count ) . '</span>';
	$fragments['span#mobile-cart-badge'] = '<span id="mobile-cart-badge" class="absolute top-1.5 right-1 min-w-[16px] h-4 px-1 rounded-full bg-burgundy text-white text-[10px] font-bold flex items-center justify-center shadow-xs">' . esc_html( $count ) . '</span>';

	$desktop = kjs_get_cart_panel_html( 'desktop' );
	$mobile  = kjs_get_cart_panel_html( 'mobile' );
	$total   = kjs_get_cart_total_html();

	$fragments['div#cart-items-container']   = '<div id="cart-items-container" class="flex-1 overflow-y-auto p-5 space-y-4">' . $desktop . '</div>';
	$fragments['div#mobile-cart-items']      = '<div id="mobile-cart-items" class="flex-1 overflow-y-auto py-3 space-y-3 no-scrollbar">' . $mobile . '</div>';
	$fragments['span#cart-total']            = '<span id="cart-total" class="font-serif font-extrabold text-xl text-burgundy">' . $total . '</span>';
	$fragments['span#mobile-cart-total']     = '<span id="mobile-cart-total" class="font-serif font-extrabold text-lg text-burgundy">' . $total . '</span>';

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'kjs_wc_cart_fragments' );

/**
 * AJAX: set cart item quantity (delta or absolute).
 */
function kjs_ajax_update_cart_item(): void {
	check_ajax_referer( 'kjs_cart', 'nonce' );
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		wp_send_json_error( array( 'message' => 'No cart' ), 400 );
	}

	$key   = isset( $_POST['cart_key'] ) ? wc_clean( wp_unslash( (string) $_POST['cart_key'] ) ) : '';
	$qty   = isset( $_POST['qty'] ) ? (int) $_POST['qty'] : null;
	$delta = isset( $_POST['delta'] ) ? (int) $_POST['delta'] : null;

	$cart = WC()->cart->get_cart();
	if ( ! $key || ! isset( $cart[ $key ] ) ) {
		wp_send_json_error( array( 'message' => 'Item not found' ), 404 );
	}

	$current = (int) $cart[ $key ]['quantity'];
	if ( null !== $delta ) {
		$qty = $current + $delta;
	}
	if ( null === $qty ) {
		$qty = $current;
	}
	$qty = max( 0, $qty );

	if ( $qty <= 0 ) {
		WC()->cart->remove_cart_item( $key );
	} else {
		WC()->cart->set_quantity( $key, $qty, true );
	}

	WC()->cart->calculate_totals();

	ob_start();
	woocommerce_mini_cart(); // ensure session flush side-effects.
	ob_end_clean();

	wp_send_json_success(
		array(
			'fragments' => apply_filters( 'woocommerce_add_to_cart_fragments', array() ),
			'count'     => kjs_wc_cart_count(),
		)
	);
}
add_action( 'wp_ajax_kjs_update_cart_item', 'kjs_ajax_update_cart_item' );
add_action( 'wp_ajax_nopriv_kjs_update_cart_item', 'kjs_ajax_update_cart_item' );

/**
 * Front scripts for cart drawer.
 */
function kjs_enqueue_wc_cart_script(): void {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	wp_enqueue_script(
		'kjs-wc-cart',
		KJS_THEME_URI . '/assets/js/wc-cart.js',
		array( 'jquery', 'kjs-home' ),
		KJS_THEME_VERSION,
		true
	);
	wp_localize_script(
		'kjs-wc-cart',
		'kjsCart',
		array(
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'nonce'       => wp_create_nonce( 'kjs_cart' ),
			'checkoutUrl' => wc_get_checkout_url(),
			'cartUrl'     => wc_get_cart_url(),
			'wcAjaxUrl'   => class_exists( 'WC_AJAX' ) ? WC_AJAX::get_endpoint( '%%endpoint%%' ) : '',
			'i18n'        => array(
				'empty'   => __( 'Giỏ hàng đang trống.', 'korean-jujube-story' ),
				'updating'=> __( 'Đang cập nhật…', 'korean-jujube-story' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'kjs_enqueue_wc_cart_script', 30 );
