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
			'default' => '',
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
	$raw = get_post_meta( $product_id, $key, true );
	return is_string( $raw ) ? $raw : '';
}

/**
 * Shop archive URL (Cửa hàng).
 */
function kjs_shop_url(): string {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$url = wc_get_page_permalink( 'shop' );
		if ( is_string( $url ) && $url ) {
			return $url;
		}
	}
	return home_url( '/cua-hang/' );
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

	// Shop archive display title.
	add_filter(
		'woocommerce_page_title',
		static function ( $title ) {
			if ( function_exists( 'is_shop' ) && is_shop() && ! is_search() && ! is_product_taxonomy() ) {
				return __( 'Cửa hàng', 'korean-jujube-story' );
			}
			return $title;
		}
	);
	add_filter(
		'document_title_parts',
		static function ( $parts ) {
			if ( function_exists( 'is_shop' ) && is_shop() && ! is_search() && ! is_product_taxonomy() ) {
				$parts['title'] = __( 'Cửa hàng', 'korean-jujube-story' );
			}
			return $parts;
		}
	);

	// VND display: 282.800đ (symbol after amount, lowercase đ).
	add_filter(
		'woocommerce_currency_symbol',
		static function ( $symbol, $currency ) {
			if ( 'VND' === $currency ) {
				return 'đ';
			}
			return $symbol;
		},
		10,
		2
	);
	add_filter(
		'woocommerce_price_format',
		static function ( $format ) {
			return '%2$s%1$s';
		}
	);

	// Custom homepage-style cards own markup/hooks.
	remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
	remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
	remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
	remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
	remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
	remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

	// Single product: custom badge (nhãn nổi bật / % giảm) instead of Woo "Giảm giá".
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
	add_action( 'woocommerce_before_single_product_summary', 'kjs_show_single_product_badge', 10 );

	// Single product: stacked Mô tả + Đánh giá instead of tabs.
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
	add_action( 'woocommerce_after_single_product_summary', 'kjs_output_product_detail_sections', 10 );

	add_action( 'woocommerce_before_add_to_cart_button', 'kjs_buy_now_hidden_fields' );
	add_action( 'woocommerce_after_add_to_cart_button', 'kjs_render_buy_now_button' );
}

/**
 * Hidden fields so Buy now still posts add-to-cart + nonce.
 */
function kjs_buy_now_hidden_fields(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	echo '<input type="hidden" name="add-to-cart" value="' . esc_attr( (string) $product->get_id() ) . '">';
	wp_nonce_field( 'kjs_buy_now', 'kjs_buy_now_nonce' );
}

/**
 * Buy-now button on single product — checkout with this product only.
 */
function kjs_render_buy_now_button(): void {
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return;
	}
	echo '<button type="submit" name="kjs_buy_now" value="1" class="kjs-buy-now button">' . esc_html__( 'Mua nhanh', 'korean-jujube-story' ) . '</button>';
}

/**
 * @return bool
 */
function kjs_is_buy_now_request(): bool {
	if ( empty( $_REQUEST['kjs_buy_now'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return false;
	}
	$nonce = isset( $_REQUEST['kjs_buy_now_nonce'] ) ? sanitize_text_field( wp_unslash( (string) $_REQUEST['kjs_buy_now_nonce'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return (bool) wp_verify_nonce( $nonce, 'kjs_buy_now' );
}

/**
 * Empty cart before Woo adds the buy-now item so checkout is for this product only.
 */
function kjs_buy_now_prepare_cart(): void {
	if ( ! kjs_is_buy_now_request() ) {
		return;
	}
	if ( function_exists( 'WC' ) && WC()->cart ) {
		WC()->cart->empty_cart();
	}
}
add_action( 'wp_loaded', 'kjs_buy_now_prepare_cart', 15 );

/**
 * @param string $url Redirect URL after add to cart.
 */
function kjs_buy_now_redirect_checkout( $url ) {
	if ( ! kjs_is_buy_now_request() ) {
		return $url;
	}
	if ( function_exists( 'WC' ) && WC()->cart && ! WC()->cart->is_empty() ) {
		return wc_get_checkout_url();
	}
	return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'kjs_buy_now_redirect_checkout' );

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

	wp_enqueue_script(
		'kjs-wc-product-card-equalize',
		KJS_THEME_URI . '/assets/js/wc-product-card-equalize.js',
		array(),
		KJS_THEME_VERSION,
		true
	);

	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) ) {
		wp_enqueue_script(
			'kjs-wc-archive-ajax',
			KJS_THEME_URI . '/assets/js/wc-archive-ajax.js',
			array( 'kjs-wc-product-card-equalize' ),
			KJS_THEME_VERSION,
			true
		);
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_script(
			'kjs-wc-gallery-thumbs',
			KJS_THEME_URI . '/assets/js/wc-gallery-thumbs.js',
			array( 'jquery', 'wc-flexslider', 'wc-single-product' ),
			KJS_THEME_VERSION,
			true
		);
	}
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
 * Default Nhãn nổi bật terms.
 *
 * @return array<string,string> slug => name
 */
function kjs_product_label_terms(): array {
	return array(
		'chu-luc-ban-chay' => 'Chủ lực · Bán chạy',
		'qua-bieu-cao-cap'  => 'Quà biếu cao cấp',
		'mau-moi'           => 'Mẫu mới',
	);
}

/**
 * Register product_label taxonomy + seed fixed terms.
 */
function kjs_register_product_label_taxonomy(): void {
	$labels = array(
		'name'          => __( 'Nhãn nổi bật', 'korean-jujube-story' ),
		'singular_name' => __( 'Nhãn nổi bật', 'korean-jujube-story' ),
		'search_items'  => __( 'Tìm nhãn', 'korean-jujube-story' ),
		'all_items'     => __( 'Tất cả nhãn', 'korean-jujube-story' ),
		'edit_item'     => __( 'Sửa nhãn', 'korean-jujube-story' ),
		'update_item'   => __( 'Cập nhật nhãn', 'korean-jujube-story' ),
		'add_new_item'  => __( 'Thêm nhãn', 'korean-jujube-story' ),
		'new_item_name' => __( 'Tên nhãn mới', 'korean-jujube-story' ),
		'menu_name'     => __( 'Nhãn nổi bật', 'korean-jujube-story' ),
	);

	register_taxonomy(
		'product_label',
		array( 'product' ),
		array(
			'labels'            => $labels,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => false,
			'show_in_rest'      => true,
			'hierarchical'      => false,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'nhan-noi-bat' ),
			'meta_box_cb'       => 'kjs_product_label_meta_box',
		)
	);

	kjs_ensure_product_label_terms();

	if ( '1.4.8' !== get_option( 'kjs_product_label_rewrite_ver' ) ) {
		flush_rewrite_rules( false );
		update_option( 'kjs_product_label_rewrite_ver', '1.4.8', false );
	}
}
add_action( 'init', 'kjs_register_product_label_taxonomy', 20 );

/**
 * Ensure the three preset label terms exist.
 */
function kjs_ensure_product_label_terms(): void {
	if ( ! taxonomy_exists( 'product_label' ) ) {
		return;
	}
	foreach ( kjs_product_label_terms() as $slug => $name ) {
		if ( ! term_exists( $slug, 'product_label' ) ) {
			wp_insert_term( $name, 'product_label', array( 'slug' => $slug ) );
		}
	}
}

/**
 * Single-select radio metabox for product_label (badge is one label).
 *
 * @param WP_Post $post Post.
 */
function kjs_product_label_meta_box( $post ): void {
	$terms    = get_terms(
		array(
			'taxonomy'   => 'product_label',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);
	$selected = 0;
	$current  = get_the_terms( $post->ID, 'product_label' );
	if ( $current && ! is_wp_error( $current ) ) {
		$selected = (int) $current[0]->term_id;
	}

	wp_nonce_field( 'kjs_product_label_save', 'kjs_product_label_nonce' );
	echo '<div id="taxonomy-product_label" class="categorydiv">';
	echo '<ul class="categorychecklist form-no-clear" style="margin:0">';
	echo '<li><label class="selectit"><input type="radio" name="kjs_product_label" value="0"' . checked( $selected, 0, false ) . '> ' . esc_html__( '— Không chọn —', 'korean-jujube-story' ) . '</label></li>';
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			printf(
				'<li><label class="selectit"><input type="radio" name="kjs_product_label" value="%1$d"%2$s> %3$s</label></li>',
				(int) $term->term_id,
				checked( $selected, (int) $term->term_id, false ),
				esc_html( $term->name )
			);
		}
	}
	echo '</ul></div>';
}

/**
 * Persist product_label radio selection.
 *
 * @param int $post_id Post ID.
 */
function kjs_save_product_label( int $post_id ): void {
	if ( ! isset( $_POST['kjs_product_label_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kjs_product_label_nonce'] ) ), 'kjs_product_label_save' ) ) {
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
	if ( ! isset( $_POST['kjs_product_label'] ) ) {
		return;
	}
	$term_id = (int) $_POST['kjs_product_label'];
	if ( $term_id > 0 ) {
		wp_set_object_terms( $post_id, array( $term_id ), 'product_label', false );
	} else {
		wp_set_object_terms( $post_id, array(), 'product_label', false );
	}
}
add_action( 'save_post_product', 'kjs_save_product_label' );

/**
 * Product info fields — rendered directly under the product title.
 *
 * @param WP_Post $post Post.
 */
function kjs_render_product_metabox_after_title( $post ): void {
	if ( ! $post instanceof WP_Post || 'product' !== $post->post_type ) {
		return;
	}

	wp_nonce_field( 'kjs_product_meta_save', 'kjs_product_meta_nonce' );
	$fields = kjs_product_meta_fields();
	echo '<div id="kjs_product_info" class="postbox" style="margin-top:16px">';
	echo '<div class="postbox-header"><h2 class="hndle">' . esc_html__( 'Thông tin sản phẩm', 'korean-jujube-story' ) . '</h2></div>';
	echo '<div class="inside"><div class="kjs-product-metabox" style="display:grid;gap:12px">';
	foreach ( $fields as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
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
				'<input type="text" class="widefat" id="%1$s" name="%1$s" value="%2$s">',
				esc_attr( $key ),
				esc_attr( $value )
			);
		}
		echo '</p>';
	}
	echo '</div></div></div>';
}
add_action( 'edit_form_after_title', 'kjs_render_product_metabox_after_title' );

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
		update_post_meta( $post_id, $key, $value );
	}
}
add_action( 'save_post_product', 'kjs_save_product_metabox' );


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
 * Description + Reviews as consecutive full-width sections (no tabs).
 */
function kjs_output_product_detail_sections(): void {
	global $product, $post;

	if ( ! $product instanceof WC_Product || ! $post instanceof WP_Post ) {
		return;
	}

	$has_description = '' !== trim( (string) $post->post_content );
	$show_reviews    = comments_open() || get_comments_number();

	if ( ! $has_description && ! $show_reviews ) {
		return;
	}

	echo '<div class="kjs-single-product__sections">';

	if ( $has_description ) {
		echo '<section class="kjs-single-product__section kjs-single-product__description" id="tab-description" aria-labelledby="kjs-desc-heading">';
		echo '<h2 id="kjs-desc-heading" class="kjs-single-product__section-title">' . esc_html__( 'Mô tả', 'korean-jujube-story' ) . '</h2>';
		echo '<div class="kjs-article-content entry-content">';
		the_content();
		echo '</div>';
		echo '</section>';
	}

	if ( $show_reviews ) {
		$reviews_title = sprintf(
			/* translators: %s: reviews count */
			esc_html__( 'Đánh giá (%s)', 'korean-jujube-story' ),
			esc_html( (string) $product->get_review_count() )
		);
		echo '<section class="kjs-single-product__section kjs-single-product__reviews" id="reviews" aria-labelledby="kjs-reviews-heading">';
		echo '<h2 id="kjs-reviews-heading" class="kjs-single-product__section-title">' . $reviews_title . '</h2>';
		comments_template();
		echo '</section>';
	}

	echo '</div>';
}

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
 * Sale discount percent (0 if not on sale / invalid).
 */
function kjs_product_sale_percent( WC_Product $product ): int {
	if ( ! $product->is_on_sale() ) {
		return 0;
	}

	if ( $product->is_type( 'variable' ) ) {
		$regular = (float) $product->get_variation_regular_price( 'min', true );
		$sale    = (float) $product->get_variation_sale_price( 'min', true );
	} else {
		$regular = (float) $product->get_regular_price();
		$sale    = (float) $product->get_sale_price();
	}

	if ( $regular <= 0 || $sale < 0 || $sale >= $regular ) {
		return 0;
	}

	return (int) max( 1, round( ( ( $regular - $sale ) / $regular ) * 100 ) );
}

/**
 * Badge text for archive cards — product_label, else "Tiết kiệm X%" when on sale.
 */
function kjs_product_loop_badge( WC_Product $product ): string {
	$labels = get_the_terms( $product->get_id(), 'product_label' );
	if ( $labels && ! is_wp_error( $labels ) && ! empty( $labels[0]->name ) ) {
		return (string) $labels[0]->name;
	}

	$pct = kjs_product_sale_percent( $product );
	if ( $pct > 0 ) {
		return sprintf(
			/* translators: %d: discount percent */
			__( 'Tiết kiệm %d%%', 'korean-jujube-story' ),
			$pct
		);
	}

	return '';
}

/**
 * Badge markup — archive cards + single product gallery (same look).
 */
function kjs_render_product_badge( WC_Product $product ): void {
	$badge = kjs_product_loop_badge( $product );
	if ( '' === $badge ) {
		return;
	}
	echo '<span class="kjs-product-badge">' . esc_html( $badge ) . '</span>';
}

/**
 * Sale / current price spans — Tailwind utilities on Woo amount markup.
 *
 * @param string $html Price HTML fragment.
 */
function kjs_decorate_price_amount_spans( string $html ): string {
	if ( '' === trim( $html ) ) {
		return $html;
	}

	$html = str_replace( array( '<bdi>', '</bdi>' ), '', $html );

	$highlight = 'text-xl font-extrabold text-burgundy';

	$html = preg_replace_callback(
		'/(<span class="woocommerce-Price-amount amount)([^"]*)(">)/',
		static function ( array $m ) use ( $highlight ) {
			if ( false !== strpos( $m[2], 'text-xl' ) ) {
				return $m[0];
			}
			$extra = trim( $m[2] . ' ' . $highlight );
			return $m[1] . ' ' . esc_attr( $extra ) . $m[3];
		},
		$html
	);

	if ( is_string( $html ) && false !== strpos( $html, '<del' ) ) {
		$html = preg_replace_callback(
			'/<(del\b[^>]*)>(.*?)<\/del>/s',
			static function ( array $m ) {
				$inner = preg_replace(
					'/\s*(?:text-xl|font-extrabold|text-burgundy)\b/',
					'',
					$m[2]
				);
				return '<' . $m[1] . '>' . $inner . '</del>';
			},
			$html
		);
	}

	return is_string( $html ) ? $html : '';
}

/**
 * Wrap WooCommerce price HTML in shared .kjs-price markup for consistent sale/regular styling.
 *
 * @param string $html Raw price HTML.
 * @param string $size Optional size modifier: sm|md|lg.
 */
function kjs_wrap_product_price_html( string $html, string $size = '' ): string {
	$html = trim( $html );
	if ( '' === $html ) {
		return '';
	}
	$html = kjs_decorate_price_amount_spans( $html );
	if ( false !== strpos( $html, 'kjs-price' ) ) {
		return $html;
	}
	$size_class = in_array( $size, array( 'sm', 'md', 'lg' ), true ) ? ' kjs-price--' . $size : '';
	return '<span class="kjs-price' . esc_attr( $size_class ) . '">' . $html . '</span>';
}

/**
 * @param WC_Product $product Product.
 * @param string     $size    sm|md|lg.
 */
function kjs_get_product_price_html( WC_Product $product, string $size = 'md' ): string {
	$html = $product->get_price_html();
	if ( false !== strpos( $html, 'kjs-price' ) && '' !== $size ) {
		$html = preg_replace(
			'/class="kjs-price(\s[^"]*)?"/',
			'class="kjs-price kjs-price--' . esc_attr( $size ) . '$1"',
			$html,
			1
		);
		return $html ? $html : kjs_wrap_product_price_html( $product->get_price_html(), $size );
	}
	if ( false !== strpos( $html, 'kjs-price' ) ) {
		return $html;
	}
	return kjs_wrap_product_price_html( $html, $size );
}

/**
 * @param WC_Product $product Product.
 * @param string     $size    sm|md|lg.
 */
function kjs_render_product_price( WC_Product $product, string $size = 'md' ): void {
	echo wp_kses_post( kjs_get_product_price_html( $product, $size ) );
}

/**
 * @param string     $price   Price HTML.
 * @param WC_Product $product Product.
 */
function kjs_filter_product_price_html( string $price, WC_Product $product ): string {
	unset( $product );
	return kjs_wrap_product_price_html( $price, 'md' );
}
add_filter( 'woocommerce_get_price_html', 'kjs_filter_product_price_html', 20, 2 );

/**
 * @hooked woocommerce_before_single_product_summary
 */
function kjs_show_single_product_badge(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	kjs_render_product_badge( $product );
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
			'subtotal_html' => kjs_wrap_product_price_html(
				WC()->cart->get_product_subtotal( $product, (int) $cart_item['quantity'] ),
				'sm'
			),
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
