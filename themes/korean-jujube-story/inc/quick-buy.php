<?php
/**
 * Quick buy popup — checkout fields + one-product WooCommerce order.
 *
 * Opening or closing the popup never touches the shopper cart.
 * Submitting builds a real order for the chosen product and quantity only,
 * then restores the cart that existed before checkout ran.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Boot hooks once WooCommerce is available.
 */
function kjs_quick_buy_setup(): void {
	add_action( 'wp_enqueue_scripts', 'kjs_quick_buy_assets', 40 );
	add_action( 'wp_footer', 'kjs_quick_buy_render_popup', 5 );
	add_action( 'wp_ajax_kjs_quick_buy_product', 'kjs_ajax_quick_buy_product' );
	add_action( 'wp_ajax_nopriv_kjs_quick_buy_product', 'kjs_ajax_quick_buy_product' );
	add_action( 'wp_ajax_kjs_quick_buy_wards', 'kjs_ajax_quick_buy_wards' );
	add_action( 'wp_ajax_nopriv_kjs_quick_buy_wards', 'kjs_ajax_quick_buy_wards' );
	add_action( 'wp_ajax_kjs_quick_buy_order', 'kjs_ajax_quick_buy_order' );
	add_action( 'wp_ajax_nopriv_kjs_quick_buy_order', 'kjs_ajax_quick_buy_order' );
}

/**
 * Front assets for the popup.
 */
function kjs_quick_buy_assets(): void {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	wp_enqueue_style(
		'kjs-quick-buy',
		KJS_THEME_URI . '/assets/css/quick-buy.css',
		array( 'kjs-theme', 'kjs-woocommerce' ),
		KJS_THEME_VERSION
	);

	wp_enqueue_script(
		'kjs-quick-buy',
		KJS_THEME_URI . '/assets/js/quick-buy.js',
		array( 'kjs-home' ),
		KJS_THEME_VERSION,
		true
	);

	$gateways = kjs_quick_buy_gateway_choices();
	$shipping = kjs_quick_buy_shipping_choices();

	wp_localize_script(
		'kjs-quick-buy',
		'kjsQuickBuy',
		array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'nonce'      => wp_create_nonce( 'kjs_quick_buy' ),
			'provinces'  => kjs_quick_buy_provinces(),
			'gateways'   => $gateways,
			'shipping'   => $shipping,
			'terms'      => kjs_quick_buy_terms_payload(),
			'i18n'       => array(
				'title'          => __( 'Mua nhanh', 'korean-jujube-story' ),
				'qty'            => __( 'Số lượng', 'korean-jujube-story' ),
				'decrease'       => __( 'Giảm', 'korean-jujube-story' ),
				'increase'       => __( 'Tăng', 'korean-jujube-story' ),
				'purchase'       => __( 'Thông tin mua hàng', 'korean-jujube-story' ),
				'payment'        => __( 'Thanh toán', 'korean-jujube-story' ),
				'shipping'       => __( 'Vận chuyển', 'korean-jujube-story' ),
				'submit'         => __( 'Đặt hàng', 'korean-jujube-story' ),
				'submitting'     => __( 'Đang đặt hàng…', 'korean-jujube-story' ),
				'thanks'         => __( 'Cảm ơn bạn đã đặt hàng!', 'korean-jujube-story' ),
				'close'          => __( 'Đóng', 'korean-jujube-story' ),
				'loading'        => __( 'Đang tải sản phẩm…', 'korean-jujube-story' ),
				'loadError'      => __( 'Không tải được sản phẩm. Vui lòng thử lại.', 'korean-jujube-story' ),
				'needVariation'  => __( 'Vui lòng chọn phân loại sản phẩm trước khi mua nhanh.', 'korean-jujube-story' ),
				'selectProvince' => __( 'Chọn Tỉnh/Thành phố', 'korean-jujube-story' ),
				'selectWard'     => __( 'Chọn Xã/Phường', 'korean-jujube-story' ),
				'required'       => __( 'Vui lòng điền các thông tin bắt buộc.', 'korean-jujube-story' ),
				'orderError'     => __( 'Không đặt được hàng. Vui lòng kiểm tra thông tin và thử lại.', 'korean-jujube-story' ),
			),
		)
	);
}

/**
 * Province list from the Vietnam address plugin when present.
 *
 * @return array<int,array{code:string,label:string}>
 */
function kjs_quick_buy_provinces(): array {
	$out = array();
	if ( class_exists( 'VN_Address_Data' ) ) {
		foreach ( VN_Address_Data::get_instance()->get_provinces_new() as $province ) {
			if ( empty( $province['code'] ) ) {
				continue;
			}
			$out[] = array(
				'code'  => (string) $province['code'],
				'label' => trim( (string) ( $province['type'] ?? '' ) . ' ' . (string) ( $province['name'] ?? '' ) ),
			);
		}
	}
	return $out;
}

/**
 * Enabled payment gateways the checkout page already offers.
 *
 * @return array<int,array{id:string,title:string,description:string}>
 */
function kjs_quick_buy_gateway_choices(): array {
	$out = array();
	if ( ! function_exists( 'WC' ) || ! WC()->payment_gateways() ) {
		return $out;
	}
	foreach ( WC()->payment_gateways()->get_available_payment_gateways() as $gateway ) {
		$out[] = array(
			'id'          => (string) $gateway->id,
			'title'       => wp_strip_all_tags( (string) $gateway->get_title() ),
			'description' => wp_strip_all_tags( (string) $gateway->get_description() ),
		);
	}
	return $out;
}

/**
 * Shipping methods currently offered for a Vietnam destination.
 * The live store uses free shipping; rates are resolved again at order time.
 *
 * @return array<int,array{id:string,label:string}>
 */
function kjs_quick_buy_shipping_choices(): array {
	if ( ! function_exists( 'WC' ) || ! WC()->shipping() ) {
		return array();
	}

	$zones = WC_Shipping_Zones::get_zones();
	$zone  = WC_Shipping_Zones::get_zone( 0 );
	$methods = array();
	if ( $zone ) {
		$methods = array_merge( $methods, $zone->get_shipping_methods( true ) );
	}
	foreach ( $zones as $zone_data ) {
		if ( empty( $zone_data['shipping_methods'] ) || ! is_array( $zone_data['shipping_methods'] ) ) {
			continue;
		}
		foreach ( $zone_data['shipping_methods'] as $method ) {
			$methods[] = $method;
		}
	}

	$out  = array();
	$seen = array();
	foreach ( $methods as $method ) {
		if ( ! is_object( $method ) || empty( $method->enabled ) || 'yes' !== $method->enabled ) {
			continue;
		}
		$id = $method->get_rate_id();
		if ( isset( $seen[ $id ] ) ) {
			continue;
		}
		$seen[ $id ] = true;
		$out[]       = array(
			'id'    => (string) $id,
			'label' => wp_strip_all_tags( (string) $method->get_title() ),
		);
	}
	return $out;
}

/**
 * Terms checkbox copy when WooCommerce checkout requires it.
 *
 * @return array{required:bool,text:string}
 */
function kjs_quick_buy_terms_payload(): array {
	$required = function_exists( 'wc_terms_and_conditions_checkbox_enabled' ) && wc_terms_and_conditions_checkbox_enabled();
	$text     = '';
	if ( $required ) {
		$text = wp_strip_all_tags( wc_replace_policy_page_link_placeholders( wc_get_terms_and_conditions_checkbox_text() ) );
	}
	return array(
		'required' => (bool) $required,
		'text'     => $text,
	);
}

/**
 * Popup markup. One fixed overlay for desktop and mobile.
 */
function kjs_quick_buy_render_popup(): void {
	if ( ! class_exists( 'WooCommerce' ) || is_admin() ) {
		return;
	}
	get_template_part( 'template-parts/quick', 'buy' );
}

/**
 * Product payload for the popup.
 */
function kjs_ajax_quick_buy_product(): void {
	check_ajax_referer( 'kjs_quick_buy', 'nonce' );

	$product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
	$product      = $variation_id ? wc_get_product( $variation_id ) : wc_get_product( $product_id );

	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		wp_send_json_error( array( 'message' => __( 'Sản phẩm này hiện không mua được.', 'korean-jujube-story' ) ), 400 );
	}

	$parent = $product->is_type( 'variation' ) ? wc_get_product( $product->get_parent_id() ) : $product;
	$image_id = $product->get_image_id();
	if ( ! $image_id && $parent instanceof WC_Product ) {
		$image_id = $parent->get_image_id();
	}
	// Intermediate sizes were never generated on this store, so thumbnail URLs 404.
	$image = $image_id ? wp_get_attachment_image_url( $image_id, 'large' ) : '';
	if ( ! $image && $image_id ) {
		$image = wp_get_attachment_image_url( $image_id, 'full' );
	}
	if ( ! $image ) {
		$image = wc_placeholder_img_src( 'woocommerce_thumbnail' );
	}

	$max = $product->get_max_purchase_quantity();
	if ( $max < 1 ) {
		$max = 99;
	}

	wp_send_json_success(
		array(
			'id'           => $parent instanceof WC_Product ? $parent->get_id() : $product->get_id(),
			'variation_id' => $product->is_type( 'variation' ) ? $product->get_id() : 0,
			'name'         => html_entity_decode( wp_specialchars_decode( $product->get_name(), ENT_QUOTES ), ENT_QUOTES, 'UTF-8' ),
			'image'        => $image ? (string) $image : '',
			'price_html'   => function_exists( 'kjs_get_product_price_html' ) ? kjs_get_product_price_html( $product, 'md' ) : $product->get_price_html(),
			'price'        => (float) wc_get_price_to_display( $product ),
			'price_html_unit' => wc_price( wc_get_price_to_display( $product ) ),
			'min'          => max( 1, (int) $product->get_min_purchase_quantity() ),
			'max'          => (int) $max,
			'needs_shipping' => $product->needs_shipping(),
			'gateways'     => kjs_quick_buy_gateway_choices(),
		)
	);
}

/**
 * Wards for a province. Uses the address plugin when it is active.
 */
function kjs_ajax_quick_buy_wards(): void {
	check_ajax_referer( 'kjs_quick_buy', 'nonce' );
	$province = isset( $_POST['province'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['province'] ) ) : '';
	$wards    = array();

	if ( $province && class_exists( 'VN_Address_Data' ) ) {
		foreach ( VN_Address_Data::get_instance()->get_wards_new( $province ) as $ward ) {
			if ( empty( $ward['code'] ) ) {
				continue;
			}
			$wards[] = array(
				'code' => (string) $ward['code'],
				'name' => (string) ( $ward['name'] ?? '' ),
				'type' => (string) ( $ward['type'] ?? '' ),
			);
		}
	}

	wp_send_json_success( array( 'wards' => $wards ) );
}

/**
 * Create a WooCommerce order for the popup product only.
 */
function kjs_ajax_quick_buy_order(): void {
	check_ajax_referer( 'kjs_quick_buy', 'nonce' );

	if ( ! function_exists( 'WC' ) || ! WC()->cart || ! WC()->checkout() ) {
		wp_send_json_error( array( 'message' => __( 'Không khởi tạo được thanh toán.', 'korean-jujube-story' ) ), 500 );
	}

	$posted = kjs_quick_buy_posted_fields();
	$errors = kjs_quick_buy_validate_fields( $posted );
	if ( $errors ) {
		wp_send_json_error(
			array(
				'message' => __( 'Vui lòng kiểm tra lại thông tin đặt hàng.', 'korean-jujube-story' ),
				'fields'  => $errors,
			),
			400
		);
	}

	$product = $posted['variation_id'] ? wc_get_product( $posted['variation_id'] ) : wc_get_product( $posted['product_id'] );
	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		wp_send_json_error( array( 'message' => __( 'Sản phẩm này hiện không mua được.', 'korean-jujube-story' ) ), 400 );
	}
	if ( ! $product->has_enough_stock( $posted['quantity'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Số lượng vượt quá tồn kho.', 'korean-jujube-story' ) ), 400 );
	}

	$snapshot = kjs_quick_buy_snapshot_cart();
	$redirect = '';
	$failure  = '';

	try {
		WC()->cart->empty_cart( false );

		$variation = array();
		$parent_id = $product->get_id();
		$variation_id = 0;
		if ( $product->is_type( 'variation' ) ) {
			$variation_id = $product->get_id();
			$parent_id    = $product->get_parent_id();
			$variation    = $product->get_variation_attributes();
		}

		$added = WC()->cart->add_to_cart( $parent_id, $posted['quantity'], $variation_id, $variation );
		if ( ! $added ) {
			throw new Exception( __( 'Không thêm được sản phẩm vào đơn.', 'korean-jujube-story' ) );
		}

		kjs_quick_buy_apply_customer( $posted );
		WC()->cart->calculate_totals();

		if ( WC()->cart->needs_shipping() ) {
			WC()->cart->calculate_shipping();
			$packages = WC()->shipping()->get_packages();
			$chosen   = array();
			foreach ( $packages as $index => $package ) {
				$rates = isset( $package['rates'] ) ? $package['rates'] : array();
				if ( ! $rates ) {
					continue;
				}
				$rate_id = $posted['shipping_method'];
				if ( ! $rate_id || ! isset( $rates[ $rate_id ] ) ) {
					$rate_id = (string) key( $rates );
				}
				$chosen[ $index ] = $rate_id;
			}
			if ( $chosen ) {
				WC()->session->set( 'chosen_shipping_methods', $chosen );
			}
			WC()->cart->calculate_totals();
		}

		$available = WC()->payment_gateways()->get_available_payment_gateways();
		if ( empty( $available[ $posted['payment_method'] ] ) ) {
			throw new Exception( __( 'Phương thức thanh toán không khả dụng.', 'korean-jujube-story' ) );
		}

		$order_id = WC()->checkout()->create_order(
			array(
				'billing_first_name'  => $posted['first_name'],
				'billing_last_name'   => $posted['last_name'],
				'billing_company'     => '',
				'billing_country'     => 'VN',
				'billing_address_1'   => $posted['address_1'],
				'billing_address_2'   => $posted['address_2'],
				'billing_city'        => $posted['ward_name'],
				'billing_state'       => '',
				'billing_postcode'    => '',
				'billing_phone'       => $posted['phone'],
				'billing_email'       => $posted['email'],
				'shipping_first_name' => $posted['first_name'],
				'shipping_last_name'  => $posted['last_name'],
				'shipping_company'    => '',
				'shipping_country'    => 'VN',
				'shipping_address_1'  => $posted['address_1'],
				'shipping_address_2'  => $posted['address_2'],
				'shipping_city'       => $posted['ward_name'],
				'shipping_state'      => '',
				'shipping_postcode'   => '',
				'order_comments'      => '',
				'shipping_method'     => WC()->session ? (array) WC()->session->get( 'chosen_shipping_methods' ) : array(),
				'payment_method'      => $posted['payment_method'],
			)
		);

		if ( is_wp_error( $order_id ) ) {
			throw new Exception( $order_id->get_error_message() );
		}

		$order = wc_get_order( $order_id );
		if ( ! $order instanceof WC_Order ) {
			throw new Exception( __( 'Không tạo được đơn hàng.', 'korean-jujube-story' ) );
		}

		kjs_quick_buy_save_address_meta( $order, $posted );
		$order->set_payment_method( $available[ $posted['payment_method'] ] );
		$order->save();

		$result = $available[ $posted['payment_method'] ]->process_payment( $order->get_id() );
		if ( empty( $result['result'] ) || 'success' !== $result['result'] ) {
			$order->update_status( 'failed', __( 'Thanh toán mua nhanh không thành công.', 'korean-jujube-story' ) );
			throw new Exception( __( 'Thanh toán không thành công. Vui lòng thử lại.', 'korean-jujube-story' ) );
		}

		$redirect = ! empty( $result['redirect'] ) ? (string) $result['redirect'] : $order->get_checkout_order_received_url();
	} catch ( Exception $e ) {
		$failure = $e->getMessage();
	}

	kjs_quick_buy_restore_cart( $snapshot );

	if ( $failure || ! $redirect ) {
		wp_send_json_error(
			array(
				'message' => $failure ? $failure : __( 'Không đặt được hàng.', 'korean-jujube-story' ),
			),
			400
		);
	}

	wp_send_json_success(
		array(
			'redirect' => $redirect,
		)
	);
}

/**
 * @return array<string,mixed>
 */
function kjs_quick_buy_posted_fields(): array {
	$read = static function ( string $key ): string {
		return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( (string) $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	};

	return array(
		'product_id'      => isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0, // phpcs:ignore WordPress.Security.NonceVerification.Missing
		'variation_id'    => isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0, // phpcs:ignore WordPress.Security.NonceVerification.Missing
		'quantity'        => max( 1, isset( $_POST['quantity'] ) ? absint( $_POST['quantity'] ) : 1 ), // phpcs:ignore WordPress.Security.NonceVerification.Missing
		'first_name'      => $read( 'first_name' ),
		'last_name'       => $read( 'last_name' ),
		'phone'           => $read( 'phone' ),
		'email'           => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( (string) $_POST['email'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
		'address_1'       => $read( 'address_1' ),
		'address_2'       => $read( 'address_2' ),
		'province'        => $read( 'province' ),
		'ward_code'       => $read( 'ward_code' ),
		'ward_name'       => $read( 'ward_name' ),
		'payment_method'  => $read( 'payment_method' ),
		'shipping_method' => $read( 'shipping_method' ),
		'terms'           => ! empty( $_POST['terms'] ), // phpcs:ignore WordPress.Security.NonceVerification.Missing
	);
}

/**
 * @param array<string,mixed> $posted Posted fields.
 * @return array<string,string>
 */
function kjs_quick_buy_validate_fields( array $posted ): array {
	$errors = array();
	$need   = array(
		'first_name'     => __( 'Vui lòng nhập tên.', 'korean-jujube-story' ),
		'last_name'      => __( 'Vui lòng nhập họ.', 'korean-jujube-story' ),
		'email'          => __( 'Vui lòng nhập địa chỉ email.', 'korean-jujube-story' ),
		'address_1'      => __( 'Vui lòng nhập địa chỉ.', 'korean-jujube-story' ),
		'payment_method' => __( 'Vui lòng chọn phương thức thanh toán.', 'korean-jujube-story' ),
	);
	foreach ( $need as $key => $message ) {
		if ( '' === (string) $posted[ $key ] ) {
			$errors[ $key ] = $message;
		}
	}
	if ( $posted['email'] && ! is_email( $posted['email'] ) ) {
		$errors['email'] = __( 'Địa chỉ email không hợp lệ.', 'korean-jujube-story' );
	}
	if ( kjs_quick_buy_provinces() ) {
		if ( '' === $posted['province'] ) {
			$errors['province'] = __( 'Vui lòng chọn Tỉnh/Thành phố.', 'korean-jujube-story' );
		}
		if ( '' === $posted['ward_code'] ) {
			$errors['ward_code'] = __( 'Vui lòng chọn Xã/Phường.', 'korean-jujube-story' );
		} elseif ( class_exists( 'VN_Address_Data' ) ) {
			$ward_name = VN_Address_Data::get_instance()->get_ward_new_name( $posted['province'], $posted['ward_code'] );
			if ( '' === $ward_name ) {
				$errors['ward_code'] = __( 'Vui lòng chọn Xã/Phường hợp lệ.', 'korean-jujube-story' );
			}
		}
	}
	$terms = kjs_quick_buy_terms_payload();
	if ( ! empty( $terms['required'] ) && empty( $posted['terms'] ) ) {
		$errors['terms'] = __( 'Vui lòng đồng ý với điều khoản.', 'korean-jujube-story' );
	}
	if ( empty( $posted['product_id'] ) ) {
		$errors['product_id'] = __( 'Thiếu sản phẩm.', 'korean-jujube-story' );
	}
	return $errors;
}

/**
 * @param array<string,mixed> $posted Posted fields.
 */
function kjs_quick_buy_apply_customer( array $posted ): void {
	if ( ! WC()->customer ) {
		return;
	}
	$customer = WC()->customer;
	$customer->set_billing_first_name( $posted['first_name'] );
	$customer->set_billing_last_name( $posted['last_name'] );
	$customer->set_billing_country( 'VN' );
	$customer->set_billing_address_1( $posted['address_1'] );
	$customer->set_billing_address_2( $posted['address_2'] );
	$customer->set_billing_city( $posted['ward_name'] );
	$customer->set_billing_phone( $posted['phone'] );
	$customer->set_billing_email( $posted['email'] );
	$customer->set_shipping_first_name( $posted['first_name'] );
	$customer->set_shipping_last_name( $posted['last_name'] );
	$customer->set_shipping_country( 'VN' );
	$customer->set_shipping_address_1( $posted['address_1'] );
	$customer->set_shipping_address_2( $posted['address_2'] );
	$customer->set_shipping_city( $posted['ward_name'] );
	$customer->save();
}

/**
 * Persist Vietnam address meta the same way block checkout does.
 *
 * @param WC_Order            $order  Order.
 * @param array<string,mixed> $posted Posted fields.
 */
function kjs_quick_buy_save_address_meta( WC_Order $order, array $posted ): void {
	if ( '' === $posted['province'] ) {
		return;
	}

	$province_name = '';
	$ward_name     = $posted['ward_name'];
	if ( class_exists( 'VN_Address_Data' ) ) {
		$data          = VN_Address_Data::get_instance();
		$province_name = (string) $data->get_province_new_name( $posted['province'] );
		$resolved      = (string) $data->get_ward_new_name( $posted['province'], $posted['ward_code'] );
		if ( '' !== $resolved ) {
			$ward_name = $resolved;
		}
	}

	foreach ( array( 'billing', 'shipping' ) as $group ) {
		$order->update_meta_data( '_wc_' . $group . '/vn-address/province', $posted['province'] );
		$order->update_meta_data( '_wc_' . $group . '/vn-address/ward', $ward_name );
		$order->update_meta_data( '_wc_' . $group . '/vn-address/ward-code', $posted['ward_code'] );
		$order->update_meta_data( '_' . $group . '_province', $posted['province'] );
		$order->update_meta_data( '_' . $group . '_province_name', $province_name );
		$order->update_meta_data( '_' . $group . '_ward', $posted['ward_code'] );
		$order->update_meta_data( '_' . $group . '_ward_name', $ward_name );
	}
	$order->update_meta_data( '_address_structure', 'new' );
	$order->update_meta_data( '_kjs_quick_buy', 'yes' );
	$order->save();
}

/**
 * @return array<int,array<string,mixed>>
 */
function kjs_quick_buy_snapshot_cart(): array {
	$snapshot = array();
	if ( ! WC()->cart ) {
		return $snapshot;
	}
	foreach ( WC()->cart->get_cart() as $item ) {
		$snapshot[] = array(
			'product_id'     => isset( $item['product_id'] ) ? (int) $item['product_id'] : 0,
			'variation_id'   => isset( $item['variation_id'] ) ? (int) $item['variation_id'] : 0,
			'quantity'       => isset( $item['quantity'] ) ? (int) $item['quantity'] : 0,
			'variation'      => isset( $item['variation'] ) && is_array( $item['variation'] ) ? $item['variation'] : array(),
			'cart_item_data' => kjs_quick_buy_cart_item_data( $item ),
		);
	}
	return $snapshot;
}

/**
 * @param array<string,mixed> $item Cart item.
 * @return array<string,mixed>
 */
function kjs_quick_buy_cart_item_data( array $item ): array {
	$skip = array(
		'key',
		'product_id',
		'variation_id',
		'variation',
		'quantity',
		'data',
		'data_hash',
		'line_tax_data',
		'line_subtotal',
		'line_subtotal_tax',
		'line_total',
		'line_tax',
	);
	$data = array();
	foreach ( $item as $key => $value ) {
		if ( in_array( $key, $skip, true ) ) {
			continue;
		}
		$data[ $key ] = $value;
	}
	return $data;
}

/**
 * @param array<int,array<string,mixed>> $snapshot Cart snapshot.
 */
function kjs_quick_buy_restore_cart( array $snapshot ): void {
	if ( ! WC()->cart ) {
		return;
	}
	WC()->cart->empty_cart( false );
	foreach ( $snapshot as $item ) {
		if ( empty( $item['product_id'] ) || empty( $item['quantity'] ) ) {
			continue;
		}
		WC()->cart->add_to_cart(
			(int) $item['product_id'],
			(int) $item['quantity'],
			(int) $item['variation_id'],
			is_array( $item['variation'] ) ? $item['variation'] : array(),
			is_array( $item['cart_item_data'] ) ? $item['cart_item_data'] : array()
		);
	}
	WC()->cart->calculate_totals();
	if ( WC()->session ) {
		WC()->cart->set_session();
	}
}
