<?php
/**
 * Page editor UX: template-aware metaboxes, pinned header, hide content editor.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom page templates that replace the content editor with theme fields.
 *
 * @return array<string,string> template slug => metabox HTML id
 */
function kjs_page_content_metabox_map(): array {
	return array(
		'page-templates/homepage.php' => 'kjs_homepage_fields',
		'page-templates/about.php'    => 'kjs_about_fields',
		'page-templates/journey.php'  => 'kjs_products_page_fields',
		'page-templates/contact.php'  => 'kjs_contact_fields',
		'page-templates/b2b.php'      => 'kjs_b2b_fields',
	);
}

/**
 * Whether a template slug is a KJS content-metabox template.
 */
function kjs_is_kjs_content_template( string $template ): bool {
	$template = trim( $template );
	return '' !== $template && isset( kjs_page_content_metabox_map()[ $template ] );
}

/**
 * Whether the page header panel should show for a template.
 */
function kjs_page_header_shows_for_template( string $template ): bool {
	$template = trim( $template );
	return 'page-templates/homepage.php' !== $template;
}

/**
 * Current page template slug for admin screens (saved or request).
 */
function kjs_admin_current_page_template( ?WP_Post $post = null ): string {
	if ( ! $post instanceof WP_Post ) {
		$post = get_post();
	}
	if ( $post instanceof WP_Post && 'page' === $post->post_type ) {
		$tpl = (string) get_page_template_slug( $post->ID );
		if ( '' !== $tpl ) {
			return $tpl;
		}
	}
	if ( isset( $_GET['page_template'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return sanitize_text_field( wp_unslash( (string) $_GET['page_template'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	return '';
}

/**
 * Register all template content metaboxes on every page edit screen.
 * Visibility is toggled in admin JS by selected template.
 */
function kjs_register_all_page_content_metaboxes(): void {
	$post = get_post();
	if ( ! $post instanceof WP_Post || 'page' !== $post->post_type ) {
		return;
	}

	$boxes = array(
		array(
			'id'       => 'kjs_homepage_fields',
			'title'    => __( 'Nội dung trang chủ', 'korean-jujube-story' ),
			'callback' => 'kjs_render_homepage_metabox',
		),
		array(
			'id'       => 'kjs_about_fields',
			'title'    => __( 'Nội dung Về chúng tôi', 'korean-jujube-story' ),
			'callback' => 'kjs_render_about_metabox',
		),
		array(
			'id'       => 'kjs_products_page_fields',
			'title'    => __( 'Nội dung trang Sản phẩm', 'korean-jujube-story' ),
			'callback' => 'kjs_render_products_page_metabox',
		),
		array(
			'id'       => 'kjs_contact_fields',
			'title'    => __( 'Nội dung trang Liên hệ', 'korean-jujube-story' ),
			'callback' => 'kjs_render_contact_metabox',
		),
		array(
			'id'       => 'kjs_b2b_fields',
			'title'    => __( 'Nội dung Hợp tác B2B', 'korean-jujube-story' ),
			'callback' => 'kjs_render_b2b_metabox',
		),
	);

	foreach ( $boxes as $box ) {
		if ( ! is_callable( $box['callback'] ) ) {
			continue;
		}
		add_meta_box(
			$box['id'],
			$box['title'],
			$box['callback'],
			'page',
			'normal',
			'high',
			array(
				'__block_editor_compatible_meta_box' => true,
			)
		);
	}
}
add_action( 'add_meta_boxes_page', 'kjs_register_all_page_content_metaboxes', 5 );

/**
 * Remove the movable page-header metabox (replaced by pinned after-title panel).
 */
function kjs_unregister_movable_page_header_metabox(): void {
	remove_meta_box( 'kjs_page_header_fields', 'page', 'normal' );
}
add_action( 'add_meta_boxes_page', 'kjs_unregister_movable_page_header_metabox', 99 );

/**
 * Pinned page-header panel — directly under the title, not sortable.
 *
 * @param WP_Post $post Post.
 */
function kjs_render_pinned_page_header_panel( $post ): void {
	if ( ! $post instanceof WP_Post || 'page' !== $post->post_type ) {
		return;
	}
	if ( ! function_exists( 'kjs_render_page_header_metabox' ) ) {
		return;
	}

	$tpl     = kjs_admin_current_page_template( $post );
	$hidden  = kjs_page_header_shows_for_template( $tpl ) ? '' : ' hidden';
	$classes = 'postbox kjs-pinned-header-panel' . $hidden;
	?>
	<div id="kjs_page_header_panel" class="<?php echo esc_attr( $classes ); ?>" data-kjs-page-header-panel>
		<div class="postbox-header">
			<h2 class="hndle"><?php echo esc_html__( 'Nội dung page header', 'korean-jujube-story' ); ?></h2>
		</div>
		<div class="inside">
			<?php kjs_render_page_header_metabox( $post ); ?>
		</div>
	</div>
	<?php
}
add_action( 'edit_form_after_title', 'kjs_render_pinned_page_header_panel', 5 );

/**
 * Enqueue page-editor UX assets on all page screens.
 *
 * @param string $hook Hook.
 */
function kjs_page_editor_admin_assets( string $hook ): void {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'page' !== $screen->post_type ) {
		return;
	}

	$post = get_post();
	$tpl  = $post instanceof WP_Post ? kjs_admin_current_page_template( $post ) : '';

	wp_enqueue_media();
	wp_enqueue_editor();
	wp_enqueue_style(
		'kjs-home-meta',
		KJS_THEME_URI . '/assets/css/home-meta.css',
		array(),
		KJS_THEME_VERSION
	);
	wp_enqueue_script(
		'kjs-home-meta',
		KJS_THEME_URI . '/assets/js/home-meta.js',
		array( 'jquery' ),
		KJS_THEME_VERSION,
		true
	);

	wp_enqueue_style(
		'kjs-page-editor-admin',
		KJS_THEME_URI . '/assets/css/page-editor-admin.css',
		array( 'kjs-home-meta' ),
		KJS_THEME_VERSION
	);
	wp_enqueue_script(
		'kjs-page-editor-admin',
		KJS_THEME_URI . '/assets/js/page-editor-admin.js',
		array( 'jquery', 'kjs-home-meta' ),
		KJS_THEME_VERSION,
		true
	);
	wp_localize_script(
		'kjs-page-editor-admin',
		'kjsPageEditor',
		array(
			'initialTemplate' => $tpl,
			'metaboxMap'      => kjs_page_content_metabox_map(),
			'homepageTpl'     => 'page-templates/homepage.php',
		)
	);

	// FA picker for homepage + about fields (always available; boxes toggle by template).
	if ( function_exists( 'kjs_enqueue_fontawesome' ) ) {
		kjs_enqueue_fontawesome();
	}
	wp_enqueue_style(
		'kjs-admin-options',
		KJS_THEME_URI . '/assets/css/admin-options.css',
		array( 'kjs-fontawesome' ),
		KJS_THEME_VERSION
	);
	wp_enqueue_script(
		'kjs-admin-options',
		KJS_THEME_URI . '/assets/js/admin-options.js',
		array( 'jquery' ),
		KJS_THEME_VERSION,
		true
	);
	wp_localize_script(
		'kjs-admin-options',
		'kjsAdminOptions',
		array(
			'iconsUrl' => KJS_THEME_URI . '/assets/vendor/fontawesome/icons-solid.json',
			'noIcons'  => __( 'Không tìm thấy icon.', 'korean-jujube-story' ),
		)
	);
	add_action( 'admin_footer', 'kjs_admin_render_fa_modal' );
}
add_action( 'admin_enqueue_scripts', 'kjs_page_editor_admin_assets', 20 );

/**
 * Initial body class so editor is hidden before JS runs (when needed).
 *
 * @param string $classes Classes.
 */
function kjs_page_editor_admin_body_class( string $classes ): string {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'page' !== $screen->post_type ) {
		return $classes;
	}
	$post = get_post();
	$tpl  = $post instanceof WP_Post ? kjs_admin_current_page_template( $post ) : '';
	if ( kjs_is_kjs_content_template( $tpl ) ) {
		$classes .= ' kjs-page-hide-editor';
	}
	return $classes;
}
add_filter( 'admin_body_class', 'kjs_page_editor_admin_body_class' );

/**
 * Hide inactive content metaboxes on first paint.
 *
 * @param string[] $classes Classes.
 * @param string   $box_id  Metabox id to keep visible for current template.
 * @return string[]
 */
function kjs_page_content_metabox_visibility_classes( array $classes, string $box_id ): array {
	$classes = array_values( array_diff( $classes, array( 'closed' ) ) );
	$post    = get_post();
	$tpl     = $post instanceof WP_Post ? kjs_admin_current_page_template( $post ) : '';
	$map     = kjs_page_content_metabox_map();
	$active  = isset( $map[ $tpl ] ) ? $map[ $tpl ] : '';
	if ( $box_id !== $active ) {
		$classes[] = 'kjs-metabox-hidden';
	}
	return $classes;
}

/**
 * @param string[] $classes Classes.
 * @return string[]
 */
function kjs_homepage_fields_visibility_classes( array $classes ): array {
	return kjs_page_content_metabox_visibility_classes( $classes, 'kjs_homepage_fields' );
}
/**
 * @param string[] $classes Classes.
 * @return string[]
 */
function kjs_about_fields_visibility_classes( array $classes ): array {
	return kjs_page_content_metabox_visibility_classes( $classes, 'kjs_about_fields' );
}
/**
 * @param string[] $classes Classes.
 * @return string[]
 */
function kjs_products_fields_visibility_classes( array $classes ): array {
	return kjs_page_content_metabox_visibility_classes( $classes, 'kjs_products_page_fields' );
}
/**
 * @param string[] $classes Classes.
 * @return string[]
 */
function kjs_contact_fields_visibility_classes( array $classes ): array {
	return kjs_page_content_metabox_visibility_classes( $classes, 'kjs_contact_fields' );
}
add_filter( 'postbox_classes_page_kjs_homepage_fields', 'kjs_homepage_fields_visibility_classes' );
add_filter( 'postbox_classes_page_kjs_about_fields', 'kjs_about_fields_visibility_classes' );
add_filter( 'postbox_classes_page_kjs_products_page_fields', 'kjs_products_fields_visibility_classes' );
add_filter( 'postbox_classes_page_kjs_contact_fields', 'kjs_contact_fields_visibility_classes' );
/**
 * @param string[] $classes Classes.
 * @return string[]
 */
function kjs_b2b_fields_visibility_classes( array $classes ): array {
	return kjs_page_content_metabox_visibility_classes( $classes, 'kjs_b2b_fields' );
}
add_filter( 'postbox_classes_page_kjs_b2b_fields', 'kjs_b2b_fields_visibility_classes' );
