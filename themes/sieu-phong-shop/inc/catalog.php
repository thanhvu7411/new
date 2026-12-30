<?php
/**
 * Brand page, product archive filters, and catalog queries.
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SPS_BRANDS_TEMPLATE = 'page-templates/brands.php';
const SPS_CATALOG_PER_PAGE = 32;

function sps_brands_page_url(): string {
	return sps_page_url( 'thuong-hieu' );
}

function sps_ensure_brands_page(): void {
	sps_ensure_page( 'Thương hiệu', 'thuong-hieu', SPS_BRANDS_TEMPLATE );
	sps_point_brand_menu();
}
add_action( 'init', 'sps_ensure_brands_page', 27 );

function sps_point_brand_menu(): void {
	$menu = wp_get_nav_menu_object( 'Menu shop' );
	if ( ! $menu ) {
		return;
	}
	$items = wp_get_nav_menu_items( (int) $menu->term_id );
	if ( ! is_array( $items ) ) {
		return;
	}
	$url = sps_brands_page_url();
	foreach ( $items as $item ) {
		if ( 'Thương Hiệu' !== $item->title ) {
			continue;
		}
		$current = untrailingslashit( (string) $item->url );
		if ( $current === untrailingslashit( $url ) ) {
			return;
		}
		if ( false === strpos( (string) $item->url, '#thuong-hieu' ) && false === strpos( (string) $item->url, '/thuong-hieu' ) ) {
			return;
		}
		wp_update_nav_menu_item(
			(int) $menu->term_id,
			(int) $item->ID,
			array(
				'menu-item-title'     => $item->title,
				'menu-item-url'       => $url,
				'menu-item-type'      => 'custom',
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => (int) $item->menu_item_parent,
				'menu-item-position'  => (int) $item->menu_order,
			)
		);
		return;
	}
}

/**
 * @return array<int,WP_Term>
 */
function sps_product_brands( bool $hide_empty = false ): array {
	if ( ! taxonomy_exists( 'product_brand' ) ) {
		return array();
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_brand',
			'hide_empty' => $hide_empty,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);
	return is_array( $terms ) ? $terms : array();
}

function sps_brand_logo_id( WP_Term $term ): int {
	return absint( get_term_meta( $term->term_id, 'thumbnail_id', true ) );
}

/**
 * @return array<int,WP_Term>
 */
/**
 * Category cards for the shop page, matching the homepage grid.
 * Empty categories stay visible.
 *
 * @return array<int,array{label:string,slug:string,image:string}>
 */
function sps_shop_category_cards(): array {
	return sps_category_cards_for_parent( 0 );
}

/**
 * @return array<string,array{label:string,image:string}>
 */
function sps_home_category_lookup(): array {
	$lookup = array();
	$home   = function_exists( 'sps_home' ) ? sps_home( 'categories', array() ) : array();
	if ( ! is_array( $home ) ) {
		return $lookup;
	}
	foreach ( $home as $cat ) {
		if ( ! is_array( $cat ) ) {
			continue;
		}
		$slug = isset( $cat['slug'] ) ? sanitize_title( (string) $cat['slug'] ) : '';
		if ( '' === $slug || isset( $lookup[ $slug ] ) ) {
			continue;
		}
		$lookup[ $slug ] = array(
			'label' => isset( $cat['label'] ) ? trim( (string) $cat['label'] ) : '',
			'image' => sps_image_url( isset( $cat['image_id'] ) ? $cat['image_id'] : 0, isset( $cat['image'] ) ? (string) $cat['image'] : '' ),
		);
	}
	return $lookup;
}

/**
 * @return array<int,array{label:string,slug:string,image:string}>
 */
function sps_category_cards_for_parent( int $parent_id ): array {
	$lookup = sps_home_category_lookup();
	$cards  = array();
	if ( 0 === $parent_id && $lookup ) {
		foreach ( $lookup as $slug => $home ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );
			if ( ! $term instanceof WP_Term ) {
				continue;
			}
			$cards[] = sps_category_card( $term, $home );
		}
		return $cards;
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'parent'     => $parent_id,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);
	if ( ! is_array( $terms ) ) {
		return array();
	}
	foreach ( $terms as $term ) {
		if ( ! $term instanceof WP_Term || 'chua-phan-loai' === $term->slug ) {
			continue;
		}
		$home    = isset( $lookup[ $term->slug ] ) ? $lookup[ $term->slug ] : array( 'label' => '', 'image' => '' );
		$cards[] = sps_category_card( $term, $home );
	}
	return $cards;
}

/**
 * @param array{label:string,image:string} $home Homepage card overrides.
 * @return array{label:string,slug:string,image:string,logo:bool}
 */
function sps_category_card( WP_Term $term, array $home ): array {
	$image = isset( $home['image'] ) ? (string) $home['image'] : '';
	if ( '' === $image ) {
		$thumb = absint( get_term_meta( $term->term_id, 'thumbnail_id', true ) );
		$image = $thumb ? (string) wp_get_attachment_image_url( $thumb, 'medium' ) : '';
	}
	$logo = false;
	if ( '' === $image && function_exists( 'sps_logo_url' ) ) {
		$image = sps_logo_url();
		$logo  = '' !== $image;
	}
	$label = isset( $home['label'] ) && '' !== $home['label'] ? (string) $home['label'] : $term->name;
	return array(
		'label' => $label,
		'slug'  => $term->slug,
		'image' => $image,
		'logo'  => $logo,
	);
}

function sps_product_parent_category_slug(): string {
	$product_id = get_the_ID();
	if ( $product_id < 1 ) {
		return '';
	}
	$terms = wp_get_post_terms( $product_id, 'product_cat' );
	if ( ! is_array( $terms ) ) {
		return '';
	}
	foreach ( $terms as $term ) {
		if ( ! $term instanceof WP_Term || 'chua-phan-loai' === $term->slug ) {
			continue;
		}
		$parent = $term;
		while ( $parent instanceof WP_Term && (int) $parent->parent > 0 ) {
			$next = get_term( (int) $parent->parent, 'product_cat' );
			if ( ! $next instanceof WP_Term ) {
				break;
			}
			$parent = $next;
		}
		if ( $parent instanceof WP_Term ) {
			return $parent->slug;
		}
	}
	return '';
}

function sps_category_grid_parent_id(): int {
	if ( ! is_product_category() ) {
		return 0;
	}
	$term = get_queried_object();
	if ( ! $term instanceof WP_Term ) {
		return 0;
	}
	$children = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'parent'     => (int) $term->term_id,
			'fields'     => 'ids',
		)
	);
	if ( is_array( $children ) && $children ) {
		return (int) $term->term_id;
	}
	return 0;
}

function sps_product_cat_admin_screen(): bool {
	if ( ! is_admin() || ! function_exists( 'get_current_screen' ) ) {
		return false;
	}
	$screen = get_current_screen();
	return $screen && 'edit-product_cat' === $screen->id;
}

function sps_product_cat_description_kses( string $description, string $taxonomy = '' ): string {
	if ( 'product_cat' === $taxonomy ) {
		return wp_kses_post( $description );
	}
	return wp_filter_kses( $description );
}
remove_filter( 'pre_term_description', 'wp_filter_kses' );
add_filter( 'pre_term_description', 'sps_product_cat_description_kses', 10, 2 );

function sps_product_cat_admin_assets( string $hook ): void {
	if ( ! in_array( $hook, array( 'edit-tags.php', 'term.php' ), true ) || ! sps_product_cat_admin_screen() ) {
		return;
	}
	wp_enqueue_editor();
	wp_enqueue_media();
	wp_enqueue_style( 'sps-admin', SPS_THEME_URI . '/assets/css/admin.css', array(), SPS_THEME_VERSION );
}
add_action( 'admin_enqueue_scripts', 'sps_product_cat_admin_assets' );

function sps_render_product_cat_editor(): void {
	if ( ! sps_product_cat_admin_screen() ) {
		return;
	}
	$content = '';
	$term_id = isset( $_GET['tag_ID'] ) ? absint( $_GET['tag_ID'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $term_id > 0 ) {
		$term = get_term( $term_id, 'product_cat' );
		if ( $term instanceof WP_Term ) {
			$content = (string) $term->description;
		}
	}
	echo '<div id="sps-cat-editor" hidden>';
	wp_editor(
		$content,
		'spscatdescription',
		array(
			'textarea_name' => 'description',
			'textarea_rows' => 12,
			'media_buttons' => true,
			'teeny'         => false,
			'quicktags'     => true,
		)
	);
	echo '</div>';
	?>
	<script>
	(function () {
		var host = document.getElementById('sps-cat-editor');
		var wrap = document.querySelector('.term-description-wrap');
		if (!host || !wrap) {
			return;
		}
		var plain = wrap.querySelector('textarea[name="description"]');
		if (plain) {
			plain.removeAttribute('name');
			plain.hidden = true;
		}
		var cell = wrap.querySelector('td') || wrap;
		cell.insertBefore(host, cell.firstChild);
		host.hidden = false;
		function saveEditor() {
			if (window.tinymce) {
				window.tinymce.triggerSave();
			}
		}
		document.addEventListener('submit', function (event) {
			if (event.target && (event.target.id === 'edittag' || event.target.id === 'addtag')) {
				saveEditor();
			}
		}, true);
		if (window.jQuery) {
			window.jQuery(document).ajaxSuccess(function (event, xhr, settings) {
				var data = settings && settings.data ? String(settings.data) : '';
				if (data.indexOf('action=add-tag') === -1 || data.indexOf('taxonomy=product_cat') === -1) {
					return;
				}
				var editor = window.tinymce && window.tinymce.get('spscatdescription');
				if (editor) {
					editor.setContent('');
				}
				var area = document.getElementById('spscatdescription');
				if (area) {
					area.value = '';
				}
			});
		}
	})();
	</script>
	<?php
}
add_action( 'admin_footer', 'sps_render_product_cat_editor' );

function sps_category_description_html( WP_Term $term ): string {
	$raw = trim( (string) $term->description );
	if ( '' === $raw ) {
		return '';
	}
	$html = wp_kses_post( $raw );
	if ( $html === wp_strip_all_tags( $html ) ) {
		$html = wpautop( $html );
	}
	return $html;
}

function sps_render_category_description(): void {
	if ( ! is_product_category() ) {
		return;
	}
	$term = get_queried_object();
	if ( ! $term instanceof WP_Term ) {
		return;
	}
	$html = sps_category_description_html( $term );
	if ( '' === $html ) {
		return;
	}
	echo '<section class="sps-cat-desc" data-sps-cat-desc>';
	echo '<div class="sps-cat-desc-body">' . $html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<button type="button" class="sps-cat-desc-more" data-sps-cat-desc-more hidden>Xem thêm</button>';
	echo '</section>';
}

function sps_render_shop_category_grid(): void {
	$parent_id = sps_category_grid_parent_id();
	$cards     = sps_category_cards_for_parent( $parent_id );
	if ( ! $cards ) {
		return;
	}
	$current = '';
	$skip    = '';
	if ( is_product_category() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$current = $term->slug;
			if ( 0 === $parent_id ) {
				$skip = $term->slug;
			}
		}
	} elseif ( is_product() ) {
		$current = sps_product_parent_category_slug();
	}
	echo '<div class="sps-shop-cats">';
	echo '<div class="cat-grid">';
	foreach ( $cards as $card ) {
		if ( '' !== $skip && $skip === $card['slug'] ) {
			continue;
		}
		$active = $current === $card['slug'] ? ' is-active' : '';
		echo '<a class="cat-item' . esc_attr( $active ) . '" href="' . esc_url( sps_term_url( $card['slug'] ) ) . '">';
		if ( '' !== $card['image'] ) {
			$img_class = ! empty( $card['logo'] ) ? ' class="is-logo"' : '';
			echo '<img' . $img_class . ' src="' . esc_url( $card['image'] ) . '" alt="' . esc_attr( $card['label'] ) . '">';
		}
		echo '<span>' . esc_html( $card['label'] ) . '</span>';
		echo '</a>';
	}
	echo '</div></div>';
}

function sps_archive_categories(): array {
	$parent = 0;
	if ( is_product_category() ) {
		$current = get_queried_object();
		if ( $current instanceof WP_Term ) {
			$children = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'hide_empty' => true,
					'parent'     => (int) $current->term_id,
				)
			);
			if ( is_array( $children ) && $children ) {
				return $children;
			}
			$parent = (int) $current->parent;
		}
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => $parent,
		)
	);
	if ( ! is_array( $terms ) ) {
		return array();
	}
	return array_values(
		array_filter(
			$terms,
			static function ( $term ) {
				return $term instanceof WP_Term && 'chua-phan-loai' !== $term->slug;
			}
		)
	);
}

/**
 * @return array<int,array{taxonomy:string,label:string,terms:array<int,WP_Term>}>
 */
function sps_filter_attributes(): array {
	if ( ! function_exists( 'wc_get_attribute_taxonomies' ) ) {
		return array();
	}
	$groups = array();
	foreach ( wc_get_attribute_taxonomies() as $attribute ) {
		$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );
		if ( ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => true,
			)
		);
		if ( ! is_array( $terms ) || ! $terms ) {
			continue;
		}
		$groups[] = array(
			'taxonomy' => $taxonomy,
			'label'    => $attribute->attribute_label ? $attribute->attribute_label : $attribute->attribute_name,
			'terms'    => $terms,
		);
	}
	return $groups;
}

/**
 * @param mixed $raw Raw slug list.
 * @return array<int,string>
 */
function sps_catalog_slugs( $raw ): array {
	if ( is_string( $raw ) ) {
		$raw = preg_split( '/\s*,\s*/', $raw );
	}
	if ( ! is_array( $raw ) ) {
		return array();
	}
	$slugs = array();
	foreach ( $raw as $slug ) {
		$slug = sanitize_title( (string) $slug );
		if ( '' !== $slug ) {
			$slugs[] = $slug;
		}
	}
	return array_values( array_unique( $slugs ) );
}

/**
 * @param mixed $raw Raw price.
 */
function sps_catalog_price( $raw ): string {
	if ( is_array( $raw ) || '' === trim( (string) $raw ) ) {
		return '';
	}
	$price = (float) wc_format_decimal( (string) $raw );
	return $price > 0 ? (string) $price : '';
}

/**
 * @return array{min:float,max:float}
 */
function sps_catalog_price_bounds(): array {
	global $wpdb;
	$min = (float) $wpdb->get_var( "SELECT MIN(CAST(meta_value AS DECIMAL(20,2))) FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_price' AND pm.meta_value <> '' AND p.post_type = 'product' AND p.post_status = 'publish'" );
	$max = (float) $wpdb->get_var( "SELECT MAX(CAST(meta_value AS DECIMAL(20,2))) FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_price' AND pm.meta_value <> '' AND p.post_type = 'product' AND p.post_status = 'publish'" );
	return array(
		'min' => $min,
		'max' => $max,
	);
}

/**
 * Render up to 5 filter choices, with the rest behind Xem thêm.
 *
 * @param array<int,array{value:string,label:string,count:string,checked:bool}> $choices Choices.
 */
function sps_render_filter_choices( string $name, array $choices ): void {
	$limit = 5;
	$extra = count( $choices ) > $limit;
	$open  = false;
	foreach ( $choices as $index => $choice ) {
		if ( $index >= $limit && ! empty( $choice['checked'] ) ) {
			$open = true;
			break;
		}
	}
	echo '<div class="sps-filter-choices' . ( $extra && ! $open ? ' is-collapsed' : '' ) . '" data-sps-filter-choices>';
	foreach ( $choices as $index => $choice ) {
		$hidden = $extra && ! $open && $index >= $limit;
		echo '<label' . ( $hidden ? ' hidden' : '' ) . '>';
		printf(
			'<input type="checkbox" name="%1$s" value="%2$s" %3$s>',
			esc_attr( $name ),
			esc_attr( $choice['value'] ),
			checked( ! empty( $choice['checked'] ), true, false )
		);
		echo '<span>' . esc_html( $choice['label'] ) . '</span>';
		echo '<small>' . esc_html( $choice['count'] ) . '</small>';
		echo '</label>';
	}
	if ( $extra ) {
		echo '<button type="button" class="sps-filter-more" data-sps-filter-more>' . ( $open ? 'Thu gọn' : 'Xem thêm' ) . '</button>';
	}
	echo '</div>';
}

/**
 * @param array<string,mixed> $source Request source.
 * @return array{brands:array<int,string>,attrs:array<string,array<int,string>>,paged:int,context:string,term:string,min_price:string,max_price:string}
 */
function sps_catalog_request( array $source ): array {
	$attrs = array();
	foreach ( sps_filter_attributes() as $group ) {
		$key = 'attr_' . $group['taxonomy'];
		if ( isset( $source[ $key ] ) ) {
			$attrs[ $group['taxonomy'] ] = sps_catalog_slugs( $source[ $key ] );
		} elseif ( isset( $source['attr'][ $group['taxonomy'] ] ) ) {
			$attrs[ $group['taxonomy'] ] = sps_catalog_slugs( $source['attr'][ $group['taxonomy'] ] );
		}
	}
	$context = isset( $source['context'] ) ? sanitize_key( (string) $source['context'] ) : '';
	$term    = isset( $source['term'] ) ? sanitize_title( (string) $source['term'] ) : '';
	if ( '' === $context ) {
		if ( is_product_category() ) {
			$queried = get_queried_object();
			$context = 'product_cat';
			$term    = $queried instanceof WP_Term ? $queried->slug : '';
		} elseif ( is_tax( 'product_brand' ) ) {
			$queried = get_queried_object();
			$context = 'product_brand';
			$term    = $queried instanceof WP_Term ? $queried->slug : '';
		} else {
			$context = 'shop';
		}
	}
	$brands = isset( $source['brand'] ) ? sps_catalog_slugs( $source['brand'] ) : array();
	if ( ! $brands && 'product_brand' === $context && '' !== $term && empty( $source['filtered'] ) ) {
		$brands = array( $term );
	}
	$min_price = isset( $source['min_price'] ) ? sps_catalog_price( $source['min_price'] ) : '';
	$max_price = isset( $source['max_price'] ) ? sps_catalog_price( $source['max_price'] ) : '';
	if ( '' !== $min_price && '' !== $max_price && (float) $min_price > (float) $max_price ) {
		$swap      = $min_price;
		$min_price = $max_price;
		$max_price = $swap;
	}
	return array(
		'brands'    => $brands,
		'attrs'     => $attrs,
		'paged'     => isset( $source['paged'] ) ? max( 1, absint( $source['paged'] ) ) : max( 1, (int) get_query_var( 'paged' ) ),
		'context'   => $context,
		'term'      => $term,
		'min_price' => $min_price,
		'max_price' => $max_price,
	);
}

/**
 * @param array{brands:array<int,string>,attrs:array<string,array<int,string>>,paged:int,context:string,term:string} $request Request.
 * @return array<string,mixed>
 */
function sps_catalog_query_args( array $request ): array {
	$tax_query = array( 'relation' => 'AND' );
	if ( 'product_cat' === $request['context'] && '' !== $request['term'] ) {
		$tax_query[] = array(
			'taxonomy'         => 'product_cat',
			'field'            => 'slug',
			'terms'            => array( $request['term'] ),
			'include_children' => true,
		);
	}
	if ( $request['brands'] ) {
		$tax_query[] = array(
			'taxonomy' => 'product_brand',
			'field'    => 'slug',
			'terms'    => $request['brands'],
			'operator' => 'IN',
		);
	}
	foreach ( $request['attrs'] as $taxonomy => $slugs ) {
		if ( ! $slugs || ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}
		$tax_query[] = array(
			'taxonomy' => $taxonomy,
			'field'    => 'slug',
			'terms'    => $slugs,
			'operator' => 'IN',
		);
	}
	$args = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'posts_per_page'      => SPS_CATALOG_PER_PAGE,
		'paged'               => $request['paged'],
		'ignore_sticky_posts' => true,
	);
	if ( count( $tax_query ) > 1 ) {
		$args['tax_query'] = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
	}
	$min_price = isset( $request['min_price'] ) ? (string) $request['min_price'] : '';
	$max_price = isset( $request['max_price'] ) ? (string) $request['max_price'] : '';
	if ( '' !== $min_price || '' !== $max_price ) {
		$price_query = array(
			'key'  => '_price',
			'type' => 'NUMERIC',
		);
		if ( '' !== $min_price && '' !== $max_price ) {
			$price_query['value']   = array( (float) $min_price, (float) $max_price );
			$price_query['compare'] = 'BETWEEN';
		} elseif ( '' !== $min_price ) {
			$price_query['value']   = (float) $min_price;
			$price_query['compare'] = '>=';
		} else {
			$price_query['value']   = (float) $max_price;
			$price_query['compare'] = '<=';
		}
		$args['meta_query'] = array( $price_query ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	}
	return $args;
}

/**
 * @param array{brands:array<int,string>,attrs:array<string,array<int,string>>,paged:int,context:string,term:string} $request Request.
 */
function sps_catalog_base_url( array $request ): string {
	if ( 'product_cat' === $request['context'] && '' !== $request['term'] ) {
		return sps_term_url( $request['term'] );
	}
	if ( 'product_brand' === $request['context'] && '' !== $request['term'] ) {
		$link = get_term_link( $request['term'], 'product_brand' );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return sps_shop_url();
}

/**
 * @param array{brands:array<int,string>,attrs:array<string,array<int,string>>,paged:int,context:string,term:string} $request Request.
 */
function sps_catalog_page_url( array $request, int $page ): string {
	$args = array();
	if ( $request['brands'] && ! ( 'product_brand' === $request['context'] && array( $request['term'] ) === $request['brands'] ) ) {
		$args['brand'] = $request['brands'];
	}
	foreach ( $request['attrs'] as $taxonomy => $slugs ) {
		if ( $slugs ) {
			$args[ 'attr_' . $taxonomy ] = implode( ',', $slugs );
		}
	}
	if ( ! empty( $request['min_price'] ) ) {
		$args['min_price'] = $request['min_price'];
	}
	if ( ! empty( $request['max_price'] ) ) {
		$args['max_price'] = $request['max_price'];
	}
	if ( $page > 1 ) {
		$args['paged'] = $page;
	}
	$url = sps_catalog_base_url( $request );
	return $args ? add_query_arg( $args, $url ) : $url;
}

/**
 * @param array{brands:array<int,string>,attrs:array<string,array<int,string>>,paged:int,context:string,term:string} $request Request.
 */
function sps_render_catalog_results( array $request ): void {
	$query = new WP_Query( sps_catalog_query_args( $request ) );
	$total = (int) $query->found_posts;
	$pages = (int) $query->max_num_pages;
	if ( $pages > 0 && $request['paged'] > $pages ) {
		$request['paged'] = $pages;
		$query            = new WP_Query( sps_catalog_query_args( $request ) );
		$total            = (int) $query->found_posts;
		$pages            = (int) $query->max_num_pages;
	}
	echo '<p class="sps-catalog-count" data-sps-catalog-count>' . esc_html( sprintf( '%d sản phẩm', $total ) ) . '</p>';
	if ( $query->have_posts() ) {
		echo '<div class="prod-row sps-archive-grid">';
		while ( $query->have_posts() ) {
			$query->the_post();
			$product = wc_get_product( get_the_ID() );
			if ( $product instanceof WC_Product ) {
				sps_render_product_card( $product );
			}
		}
		echo '</div>';
		wp_reset_postdata();
	} else {
		echo '<p class="sps-empty">Không có sản phẩm phù hợp bộ lọc.</p>';
	}
	sps_render_catalog_pagination( $request, $pages );
}

/**
 * @param array{brands:array<int,string>,attrs:array<string,array<int,string>>,paged:int,context:string,term:string} $request Request.
 */
function sps_render_catalog_pagination( array $request, int $pages ): void {
	if ( $pages < 2 ) {
		return;
	}
	$page = $request['paged'];
	echo '<nav class="sps-pagination" data-sps-catalog-pages aria-label="Phân trang sản phẩm">';
	for ( $i = 1; $i <= $pages; $i++ ) {
		printf(
			'<a class="page-numbers%1$s" data-page="%2$d" href="%3$s">%2$d</a>',
			$i === $page ? ' current' : '',
			$i,
			esc_url( sps_catalog_page_url( $request, $i ) )
		);
	}
	echo '</nav>';
}

function sps_ajax_catalog(): void {
	check_ajax_referer( 'sps_catalog', 'nonce' );
	$source             = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$source['filtered'] = '1';
	$request            = sps_catalog_request( is_array( $source ) ? $source : array() );
	ob_start();
	sps_render_catalog_results( $request );
	wp_send_json_success(
		array(
			'html'  => (string) ob_get_clean(),
			'paged' => $request['paged'],
		)
	);
}
add_action( 'wp_ajax_sps_catalog', 'sps_ajax_catalog' );
add_action( 'wp_ajax_nopriv_sps_catalog', 'sps_ajax_catalog' );

function sps_catalog_per_page( $query ): void {
	if ( is_admin() || ! $query instanceof WP_Query || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'product' ) || $query->is_tax( get_object_taxonomies( 'product' ) ) ) {
		$query->set( 'posts_per_page', SPS_CATALOG_PER_PAGE );
	}
}
add_action( 'pre_get_posts', 'sps_catalog_per_page' );

function sps_loop_shop_per_page(): int {
	return SPS_CATALOG_PER_PAGE;
}
add_filter( 'loop_shop_per_page', 'sps_loop_shop_per_page', 20 );

/**
 * Keep a catalog page available when the product query still has that page.
 *
 * @param bool     $preempt  Whether to short-circuit 404 handling.
 * @param WP_Query $wp_query Main query.
 */
function sps_catalog_keep_paged_archive( $preempt, $wp_query ) {
	if ( $preempt || ! $wp_query instanceof WP_Query || ! $wp_query->is_main_query() ) {
		return $preempt;
	}
	if ( ! $wp_query->is_post_type_archive( 'product' ) && ! $wp_query->is_tax( get_object_taxonomies( 'product' ) ) ) {
		return $preempt;
	}
	$source = wp_unslash( $_GET ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( ! is_array( $source ) ) {
		$source = array();
	}
	$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ), isset( $source['paged'] ) ? absint( $source['paged'] ) : 1 );
	if ( $paged < 2 ) {
		return $preempt;
	}
	$source['paged'] = $paged;
	$request         = sps_catalog_request( $source );
	$catalog         = new WP_Query( sps_catalog_query_args( $request ) );
	if ( (int) $catalog->found_posts > 0 ) {
		return true;
	}
	return $preempt;
}
add_filter( 'pre_handle_404', 'sps_catalog_keep_paged_archive', 10, 2 );
