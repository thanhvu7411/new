<?php
/**
 * One-shot demo product seeder for Korean Jujube Story.
 *
 * Run via: php wp-content/themes/korean-jujube-story/bin/seed-demo-products.php
 * or trigger once with ?kjs_seed_products=1 as admin.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<int,array<string,mixed>>
 */
function kjs_demo_products_data(): array {
	return array(
		array(
			'name'        => 'Táo đỏ sấy khô Hàn Quốc 500g',
			'slug'        => 'tao-do-say-kho-han-quoc-500g',
			'price'       => '335000',
			'cat'         => 'tao-do-say-kho',
			'label'       => 'chu-luc-ban-chay',
			'origin'      => 'Hàn Quốc',
			'region'      => 'Boeun (Chungbuk)',
			'spec'        => 'Túi zip đứng 500g',
			'feature'     => '100% táo đỏ tự nhiên, không thêm đường, không chất bảo quản',
			'short'       => 'Chủ lực · Bán chạy — táo đỏ Boeun nguyên bản.',
			'image'       => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=900&q=80',
			'description' => 'Táo đỏ sấy khô nhập khẩu chính ngạch từ vùng trồng Boeun, Hàn Quốc. Thịt dày, vị ngọt tự nhiên, phù hợp ăn liền hoặc hầm canh dưỡng nhan.',
		),
		array(
			'name'        => 'Hộp quà Táo đỏ cao cấp 1kg',
			'slug'        => 'hop-qua-tao-do-cao-cap-1kg',
			'price'       => '750000',
			'cat'         => 'hop-qua-cao-cap',
			'label'       => 'qua-bieu-cao-cap',
			'origin'      => 'Hàn Quốc',
			'region'      => 'Boeun (Tuyển chọn size đại)',
			'spec'        => 'Hộp cứng sang trọng 1kg (2 túi x 500g)',
			'feature'     => 'Trái to đồng đều, thịt dày dẻo ngọt, kèm túi xách quà biếu',
			'short'       => 'Quà biếu cao cấp — hộp cứng + túi xách.',
			'image'       => 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=900&q=80',
			'description' => 'Bộ quà tặng táo đỏ tuyển size đại, đóng hộp cứng sang trọng, đầy đủ nhãn phụ tiếng Việt và hồ sơ truy xuất lô hàng.',
		),
		array(
			'name'        => 'Set Quà Sức Khỏe Táo Đỏ Boeun 750g',
			'slug'        => 'set-qua-suc-khoe-tao-do-boeun-750g',
			'price'       => '590000',
			'cat'         => 'hop-qua-cao-cap',
			'label'       => 'mau-moi',
			'origin'      => 'Hàn Quốc',
			'region'      => 'Boeun (Chungbuk)',
			'spec'        => 'Hộp quà thiết kế 750g',
			'feature'     => 'Không tẩm đường, giữ nguyên hương thơm tự nhiên, đủ nhãn phụ',
			'short'       => 'Mẫu mới — set quà sức khỏe.',
			'image'       => 'https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=900&q=80',
			'description' => 'Set quà sức khỏe táo đỏ Boeun 750g, không tẩm đường, phù hợp biếu tặng người thân và đối tác.',
		),
		array(
			'name'        => 'Combo Táo Đỏ Boeun & Trà Táo Thái Lát',
			'slug'        => 'combo-tao-do-boeun-tra-tao-thai-lat',
			'price'       => '480000',
			'sale_price'  => '422000',
			'cat'         => 'combo-suc-khoe',
			'label'       => '',
			'origin'      => 'Hàn Quốc',
			'region'      => 'Boeun (Chungbuk)',
			'spec'        => 'Túi 500g + Hũ trà táo sấy giòn 200g',
			'feature'     => 'Tiện lợi pha trà dưỡng nhan, hầm canh bồi bổ sức khỏe gia đình',
			'short'       => 'Combo tiết kiệm — táo đỏ + trà táo.',
			'image'       => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=900&q=80',
			'description' => 'Combo tiện lợi gồm táo đỏ sấy khô 500g và trà táo thái lát 200g — dùng pha trà hoặc nấu canh hàng ngày.',
		),
	);
}

/**
 * Ensure product categories exist; return slug => term_id.
 *
 * @return array<string,int>
 */
function kjs_ensure_demo_categories(): array {
	$map = array(
		'tao-do-say-kho'  => 'Táo đỏ sấy khô',
		'hop-qua-cao-cap' => 'Hộp quà cao cấp',
		'combo-suc-khoe'  => 'Combo sức khỏe',
	);
	$out = array();
	foreach ( $map as $slug => $name ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			$created = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
			if ( ! is_wp_error( $created ) ) {
				$out[ $slug ] = (int) $created['term_id'];
			}
		} else {
			$out[ $slug ] = (int) $term->term_id;
		}
	}
	return $out;
}

/**
 * Sideload remote image as product thumbnail.
 */
function kjs_sideload_product_image( string $url, int $product_id, string $desc ): int {
	if ( ! function_exists( 'media_sideload_image' ) ) {
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}
	$existing = get_post_thumbnail_id( $product_id );
	if ( $existing ) {
		return (int) $existing;
	}
	$id = media_sideload_image( $url, $product_id, $desc, 'id' );
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	set_post_thumbnail( $product_id, (int) $id );
	return (int) $id;
}

/**
 * Seed demo products. Idempotent by product slug.
 *
 * @return array{created:int,skipped:int,errors:string[]}
 */
function kjs_seed_demo_products(): array {
	if ( ! class_exists( 'WC_Product_Simple' ) ) {
		return array(
			'created' => 0,
			'skipped' => 0,
			'errors'  => array( 'WooCommerce not active' ),
		);
	}

	$cats    = kjs_ensure_demo_categories();
	$created = 0;
	$skipped = 0;
	$errors  = array();

	foreach ( kjs_demo_products_data() as $item ) {
		$existing = get_page_by_path( $item['slug'], OBJECT, 'product' );
		if ( $existing ) {
			++$skipped;
			continue;
		}

		try {
			$product = new WC_Product_Simple();
			$product->set_name( $item['name'] );
			$product->set_slug( $item['slug'] );
			$product->set_status( 'publish' );
			$product->set_catalog_visibility( 'visible' );
			$product->set_description( $item['description'] );
			$product->set_short_description( $item['short'] );
			$product->set_regular_price( $item['price'] );
			if ( ! empty( $item['sale_price'] ) ) {
				$product->set_sale_price( $item['sale_price'] );
				$product->set_price( $item['sale_price'] );
			} else {
				$product->set_price( $item['price'] );
			}
			$product->set_manage_stock( false );
			$product->set_stock_status( 'instock' );
			$product->set_sold_individually( false );

			if ( ! empty( $cats[ $item['cat'] ] ) ) {
				$product->set_category_ids( array( $cats[ $item['cat'] ] ) );
			}

			$product_id = $product->save();
			if ( ! $product_id ) {
				$errors[] = 'Failed saving ' . $item['slug'];
				continue;
			}

			update_post_meta( $product_id, '_kjs_origin', $item['origin'] );
			update_post_meta( $product_id, '_kjs_region', $item['region'] );
			update_post_meta( $product_id, '_kjs_spec', $item['spec'] );
			update_post_meta( $product_id, '_kjs_feature', $item['feature'] );

			if ( ! empty( $item['label'] ) && taxonomy_exists( 'product_label' ) ) {
				if ( function_exists( 'kjs_ensure_product_label_terms' ) ) {
					kjs_ensure_product_label_terms();
				}
				wp_set_object_terms( $product_id, array( $item['label'] ), 'product_label', false );
			}

			kjs_sideload_product_image( $item['image'], $product_id, $item['name'] );
			++$created;
		} catch ( Throwable $e ) {
			$errors[] = $item['slug'] . ': ' . $e->getMessage();
		}
	}

	update_option( 'kjs_demo_products_seeded', gmdate( 'c' ), false );

	return compact( 'created', 'skipped', 'errors' );
}
