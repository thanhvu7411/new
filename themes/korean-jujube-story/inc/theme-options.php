<?php
/**
 * Theme options — menu cha «Tùy chỉnh» (Thông tin chung + Mobile).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KJS_OPTIONS_KEY  = 'kjs_theme_options';
const KJS_OPTIONS_SLUG = 'kjs-tuy-chinh';

/**
 * @return array<string,string>
 */
function kjs_default_options(): array {
	return array(
		'site_name'       => '',
		'logo_id'         => '',
		'logo_mobile_id'  => '',
		'logo_footer_id'  => '',
		'intro'           => '',
		'company_name'    => '',
		'tax_id'          => '',
		'address'         => '',
		'email'           => '',
		'hotline'         => '',
		'website'         => '',
		'tagline'         => '',
		'moit_registered' => '0',
		'moit_logo_id'    => '',
		'float_1_label'   => '',
		'float_1_icon'    => '',
		'float_1_url'     => '',
		'float_2_label'   => '',
		'float_2_icon'    => '',
		'float_2_url'     => '',
		'float_3_label'   => '',
		'float_3_icon'    => '',
		'float_3_url'     => '',
		'float_4_label'   => '',
		'float_4_icon'    => '',
		'float_4_url'     => '',
		'social_youtube'  => '',
		'social_facebook' => '',
		'social_instagram'=> '',
		'social_tiktok'   => '',
		'social_zalo'     => '',
	);
}

/**
 * Map legacy Lucide names → Font Awesome Free solid.
 *
 * @return array<string,string>
 */
function kjs_fa_icon_aliases(): array {
	return array(
		'home'             => 'house',
		'shopping-bag'     => 'bag-shopping',
		'shopping-cart'    => 'cart-shopping',
		'shield-check'     => 'shield-halved',
		'check-circle'     => 'circle-check',
		'check-circle-2'   => 'circle-check',
		'package'          => 'box',
		'package-check'    => 'box',
		'phone-call'       => 'phone',
		'mail'             => 'envelope',
		'map-pin'          => 'location-dot',
		'globe'            => 'globe',
		'info'             => 'circle-info',
		'x'                => 'xmark',
		'menu'             => 'bars',
		'search'           => 'magnifying-glass',
		'sprout'           => 'seedling',
		'file-check-2'     => 'file-circle-check',
		'file-check'       => 'file-circle-check',
		'thermometer-sun'  => 'temperature-high',
		'file-badge'       => 'file-shield',
		'flask-conical'    => 'flask',
		'scan-line'        => 'barcode',
		'trees'            => 'tree',
	);
}

/**
 * Normalize an icon slug to Font Awesome Free solid name.
 */
function kjs_normalize_fa_icon( string $icon, string $fallback = 'circle' ): string {
	$icon = strtolower( trim( $icon ) );
	$icon = preg_replace( '/^(fa[srb]?|fa-solid|fa-regular|fa-brands)\s+/', '', $icon ) ?: '';
	$icon = preg_replace( '/^fa-/', '', $icon ) ?: '';
	$icon = preg_replace( '/[^a-z0-9-]/', '', $icon ) ?: '';
	if ( '' === $icon ) {
		return $fallback;
	}
	$aliases = kjs_fa_icon_aliases();
	if ( isset( $aliases[ $icon ] ) ) {
		$icon = $aliases[ $icon ];
	}
	return $icon ?: $fallback;
}

/**
 * Markup for a Font Awesome solid icon.
 */
function kjs_fa_icon_html( string $icon, string $extra_class = '' ): string {
	$icon  = kjs_normalize_fa_icon( $icon );
	$class = trim( 'fa-solid fa-' . $icon . ' ' . $extra_class );
	return '<i class="' . esc_attr( $class ) . '" aria-hidden="true"></i>';
}

/**
 * Default float-item URLs (resolved at runtime).
 *
 * @return array<int,string>
 */
function kjs_default_float_urls(): array {
	return array(
		1 => home_url( '/san-pham/' ),
		2 => home_url( '/cua-hang/' ),
		3 => home_url( '/san-pham/#certifications' ),
		4 => home_url( '/hop-tac-b2b/' ),
	);
}

/**
 * @return array<string,string>
 */
function kjs_get_options(): array {
	$stored = get_option( KJS_OPTIONS_KEY, array() );
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	return array_merge( kjs_default_options(), array_map( 'strval', $stored ) );
}

/**
 * @param string $key Option key.
 */
function kjs_get_option( string $key ): string {
	$opts = kjs_get_options();
	return isset( $opts[ $key ] ) ? (string) $opts[ $key ] : '';
}

function kjs_get_logo_url( string $size = 'full' ): string {
	$id = absint( kjs_get_option( 'logo_id' ) );
	if ( $id < 1 ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $id, $size );
	return is_string( $url ) ? $url : '';
}

/**
 * Mobile logo — falls back to PC logo when empty.
 */
function kjs_get_mobile_logo_url( string $size = 'full' ): string {
	$id = absint( kjs_get_option( 'logo_mobile_id' ) );
	if ( $id > 0 ) {
		$url = wp_get_attachment_image_url( $id, $size );
		if ( is_string( $url ) && $url ) {
			return $url;
		}
	}
	return kjs_get_logo_url( $size );
}

/**
 * Footer logo — falls back to logo PC when not set.
 */
function kjs_get_footer_logo_url( string $size = 'medium' ): string {
	$id = absint( kjs_get_option( 'logo_footer_id' ) );
	if ( $id > 0 ) {
		$url = wp_get_attachment_image_url( $id, $size );
		if ( is_string( $url ) && $url ) {
			return $url;
		}
	}
	return kjs_get_logo_url( $size );
}

/**
 * Non-empty trimmed option value.
 */
function kjs_option_filled( string $key ): bool {
	return '' !== trim( kjs_get_option( $key ) );
}

/**
 * Copyright line for footer (year + optional site / company names).
 */
function kjs_footer_copyright_line(): string {
	$site    = trim( kjs_get_option( 'site_name' ) );
	$company = trim( kjs_get_option( 'company_name' ) );
	$line    = '© ' . gmdate( 'Y' );
	if ( $site ) {
		$line .= ' ' . $site;
	}
	if ( $company ) {
		$line .= ' — ' . $company;
	}
	return $line . '. ' . __( 'All rights reserved.', 'korean-jujube-story' );
}

function kjs_hotline_tel(): string {
	return preg_replace( '/\D+/', '', kjs_get_option( 'hotline' ) ) ?: '';
}

/**
 * Footer social + hotline chips (cột đầu footer).
 *
 * @return array<int,array{label:string,url:string,kind:string,icon:string}>
 */
function kjs_footer_social_items(): array {
	$items   = array();
	$hotline = trim( kjs_get_option( 'hotline' ) );
	$tel     = kjs_hotline_tel();
	if ( $hotline && $tel ) {
		$items[] = array(
			'label' => sprintf(
				/* translators: %s: hotline number */
				__( 'Hotline %s', 'korean-jujube-story' ),
				$hotline
			),
			'url'   => 'tel:' . $tel,
			'kind'  => 'lucide',
			'icon'  => 'phone-call',
		);
	}

	$socials = array(
		'social_youtube'   => array(
			'label' => 'YouTube',
			'fa'    => 'youtube',
		),
		'social_facebook'  => array(
			'label' => 'Facebook',
			'fa'    => 'facebook-f',
		),
		'social_instagram' => array(
			'label' => 'Instagram',
			'fa'    => 'instagram',
		),
		'social_tiktok'    => array(
			'label' => 'TikTok',
			'fa'    => 'tiktok',
		),
		'social_zalo'      => array(
			'label' => 'Zalo',
			'fa'    => '',
		),
	);

	foreach ( $socials as $key => $meta ) {
		$url = trim( kjs_get_option( $key ) );
		if ( '' === $url ) {
			continue;
		}
		if ( 'social_zalo' === $key && ! preg_match( '#^https?://#i', $url ) ) {
			$digits = preg_replace( '/\D+/', '', $url );
			$url    = $digits ? 'https://zalo.me/' . $digits : '';
		}
		if ( '' === $url ) {
			continue;
		}
		$items[] = array(
			'label' => $meta['label'],
			'url'   => $url,
			'kind'  => $meta['fa'] ? 'fa' : 'zalo',
			'icon'  => $meta['fa'],
		);
	}

	return $items;
}

/**
 * Whether footer brand column has social links to show.
 */
function kjs_footer_has_social(): bool {
	return count( kjs_footer_social_items() ) > 0;
}

/**
 * Zalo brand mark for footer (currentColor).
 */
function kjs_footer_zalo_svg(): string {
	return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 460.1 436.6" class="kjs-footer-social__zalo-svg" aria-hidden="true"><path fill="currentColor" d="M82.6 380.9c-1.8-.8-3.1-1.7-1-3.5 1.3-1 2.7-1.9 4.1-2.8 13.1-8.5 25.4-17.8 33.5-31.5 6.8-11.4 5.7-18.1-2.8-26.5C69 269.2 48.2 212.5 58.6 145.5 64.5 107.7 81.8 75 107 46.6c15.2-17.2 33.3-31.1 53.1-42.7 1.2-.7 2.9-.9 3.1-2.7-.4-1-1.1-.7-1.7-.7-33.7 0-67.4-.7-101 .2C28.3 1.7.5 26.6.6 62.3c.2 104.3 0 208.6 0 313 0 32.4 24.7 59.5 57 60.7 27.3 1.1 54.6.2 82 .1 2 .1 4 .2 6 .2H290c36 0 72 .2 108 0 33.4 0 60.5-27 60.5-60.3v-.6-58.5c0-1.4.5-2.9-.4-4.4-1.8.1-2.5 1.6-3.5 2.6-19.4 19.5-42.3 35.2-67.4 46.3-61.5 27.1-124.1 29-187.6 7.2-5.5-2-11.5-2.2-17.2-.8-8.4 2.1-16.7 4.6-25 7.1-24.4 7.6-49.3 11-74.8 6zm72.5-168.5c1.7-2.2 2.6-3.5 3.6-4.8 13.1-16.6 26.2-33.2 39.3-49.9 3.8-4.8 7.6-9.7 10-15.5 2.8-6.6-.2-12.8-7-15.2-3-.9-6.2-1.3-9.4-1.1-17.8-.1-35.7-.1-53.5 0-2.5 0-5 .3-7.4.9-5.6 1.4-9 7.1-7.6 12.8 1 3.8 4 6.8 7.8 7.7 2.4.6 4.9.9 7.4.8 10.8.1 21.7 0 32.5.1 1.2 0 2.7-.8 3.6 1-.9 1.2-1.8 2.4-2.7 3.5-15.5 19.6-30.9 39.3-46.4 58.9-3.8 4.9-5.8 10.3-3 16.3s8.5 7.1 14.3 7.5c4.6.3 9.3.1 14 .1 16.2 0 32.3.1 48.5-.1 8.6-.1 13.2-5.3 12.3-13.3-.7-6.3-5-9.6-13-9.7-14.1-.1-28.2 0-43.3 0zm116-52.6c-12.5-10.9-26.3-11.6-39.8-3.6-16.4 9.6-22.4 25.3-20.4 43.5 1.9 17 9.3 30.9 27.1 36.6 11.1 3.6 21.4 2.3 30.5-5.1 2.4-1.9 3.1-1.5 4.8.6 3.3 4.2 9 5.8 14 3.9 5-1.5 8.3-6.1 8.3-11.3.1-20 .2-40 0-60-.1-8-7.6-13.1-15.4-11.5-4.3.9-6.7 3.8-9.1 6.9zm69.3 37.1c-.4 25 20.3 43.9 46.3 41.3 23.9-2.4 39.4-20.3 38.6-45.6-.8-25-19.4-42.1-44.9-41.3-23.9.7-40.8 19.9-40 45.6zm-8.8-19.9c0-15.7.1-31.3 0-47 0-8-5.1-13-12.7-12.9-7.4.1-12.3 5.1-12.4 12.8-.1 4.7 0 9.3 0 14v79.5c0 6.2 3.8 11.6 8.8 12.9 6.9 1.9 14-2.2 15.8-9.1.3-1.2.5-2.4.4-3.7.2-15.5.1-31 .1-46.5z"/></svg>';
}

/**
 * Social row at bottom of footer column 1.
 */
function kjs_render_footer_social(): void {
	$items = kjs_footer_social_items();
	if ( ! $items ) {
		return;
	}
	?>
	<nav class="kjs-footer-social" aria-label="<?php echo esc_attr__( 'Kênh liên hệ & mạng xã hội', 'korean-jujube-story' ); ?>">
		<ul class="kjs-footer-social__list">
			<?php foreach ( $items as $item ) : ?>
			<li>
				<a
					class="kjs-footer-social__link"
					href="<?php echo esc_url( $item['url'] ); ?>"
					aria-label="<?php echo esc_attr( $item['label'] ); ?>"
					<?php echo 0 === strpos( $item['url'], 'tel:' ) ? '' : 'target="_blank" rel="noopener noreferrer"'; ?>
				>
					<span class="kjs-footer-social__icon" aria-hidden="true">
						<?php if ( 'lucide' === $item['kind'] ) : ?>
							<i data-lucide="<?php echo esc_attr( $item['icon'] ); ?>" class="w-4 h-4"></i>
						<?php elseif ( 'fa' === $item['kind'] ) : ?>
							<i class="fa-brands fa-<?php echo esc_attr( $item['icon'] ); ?>" aria-hidden="true"></i>
						<?php else : ?>
							<?php echo kjs_footer_zalo_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
						<?php endif; ?>
					</span>
				</a>
			</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
}

/**
 * Whether the footer Bộ Công Thương mark should render.
 */
function kjs_show_moit_badge(): bool {
	return '1' === kjs_get_option( 'moit_registered' );
}

/**
 * Theme-bundled Bộ Công Thương registration mark URL (transparent PNG).
 */
function kjs_moit_mark_default_url(): string {
	return KJS_THEME_URI . '/assets/images/vn-govt-mark.png';
}

/**
 * Bộ Công Thương mark URL — custom media if set, else bundled transparent mark.
 */
function kjs_moit_mark_url(): string {
	$id = absint( kjs_get_option( 'moit_logo_id' ) );
	if ( $id > 0 ) {
		$url = wp_get_attachment_image_url( $id, 'full' );
		if ( is_string( $url ) && $url ) {
			return $url;
		}
	}
	return kjs_moit_mark_default_url();
}

function kjs_site_initials( int $max = 3 ): string {
	$name = trim( kjs_get_option( 'site_name' ) );
	if ( '' === $name ) {
		return 'KJS';
	}
	$parts   = preg_split( '/\s+/u', $name ) ?: array();
	$letters = '';
	foreach ( $parts as $part ) {
		if ( '' === $part ) {
			continue;
		}
		$ch       = function_exists( 'mb_substr' ) ? mb_substr( $part, 0, 1 ) : substr( $part, 0, 1 );
		$letters .= function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $ch ) : strtoupper( $ch );
		if ( function_exists( 'mb_strlen' ) ? mb_strlen( $letters ) >= $max : strlen( $letters ) >= $max ) {
			break;
		}
	}
	return $letters ?: 'KJS';
}

/**
 * Four configurable float-menu items (+ Trang chủ rendered separately).
 *
 * @return array<int,array{label:string,icon:string,url:string}>
 */
function kjs_get_float_items(): array {
	$items = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$label = trim( kjs_get_option( "float_{$i}_label" ) );
		$icon  = trim( kjs_get_option( "float_{$i}_icon" ) );
		$url   = trim( kjs_get_option( "float_{$i}_url" ) );
		if ( '' === $label ) {
			continue;
		}
		$icon = kjs_normalize_fa_icon( $icon, 'circle' );
		if ( '' === $url ) {
			continue;
		}
		$items[] = array(
			'label' => $label,
			'icon'  => $icon,
			'url'   => $url,
		);
	}
	return $items;
}

/**
 * @param array<string,string> $atts Link attributes.
 * @return array<string,string>
 */
function kjs_nav_link_attributes( array $atts, $item = null ): array {
	$close = isset( $GLOBALS['kjs_nav_close_js'] ) ? (string) $GLOBALS['kjs_nav_close_js'] : '';
	if ( '' === $close ) {
		return $atts;
	}
	$has_children = is_object( $item ) && ! empty( $item->classes ) && in_array( 'menu-item-has-children', (array) $item->classes, true );
	if ( $has_children ) {
		return $atts;
	}
	$atts['onclick'] = $close;
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'kjs_nav_link_attributes', 10, 2 );

function kjs_options_bootstrap(): void {
	register_nav_menus(
		array(
			'primary' => __( 'Menu chính (header)', 'korean-jujube-story' ),
			'footer'  => __( 'Menu footer', 'korean-jujube-story' ),
		)
	);

	add_action( 'admin_menu', 'kjs_register_options_page' );
	add_action( 'admin_init', 'kjs_register_options_settings' );
	add_action( 'admin_enqueue_scripts', 'kjs_enqueue_options_assets' );
}
add_action( 'after_setup_theme', 'kjs_options_bootstrap', 20 );

function kjs_register_options_page(): void {
	add_menu_page(
		__( 'Tùy chỉnh', 'korean-jujube-story' ),
		__( 'Tùy chỉnh', 'korean-jujube-story' ),
		'edit_theme_options',
		KJS_OPTIONS_SLUG,
		'kjs_render_options_page',
		'dashicons-admin-customizer',
		3
	);
}

function kjs_register_options_settings(): void {
	register_setting(
		'kjs_theme_options_group',
		KJS_OPTIONS_KEY,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'kjs_sanitize_options',
			'default'           => kjs_default_options(),
		)
	);
}

/**
 * @param mixed $input Raw POST.
 * @return array<string,string>
 */
function kjs_sanitize_options( $input ): array {
	$defaults = kjs_default_options();
	$stored   = get_option( KJS_OPTIONS_KEY, array() );
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	$stored   = array_merge( $defaults, $stored );
	$input    = is_array( $input ) ? $input : array();
	$out      = $stored;

	$out['site_name']      = isset( $input['site_name'] ) ? sanitize_text_field( (string) $input['site_name'] ) : $stored['site_name'];
	$out['logo_id']         = isset( $input['logo_id'] ) ? (string) absint( $input['logo_id'] ) : $stored['logo_id'];
	$out['logo_mobile_id']  = isset( $input['logo_mobile_id'] ) ? (string) absint( $input['logo_mobile_id'] ) : $stored['logo_mobile_id'];
	$out['logo_footer_id']  = isset( $input['logo_footer_id'] ) ? (string) absint( $input['logo_footer_id'] ) : $stored['logo_footer_id'];
	$out['intro']          = isset( $input['intro'] ) ? sanitize_textarea_field( (string) $input['intro'] ) : $stored['intro'];
	$out['company_name']   = isset( $input['company_name'] ) ? sanitize_text_field( (string) $input['company_name'] ) : $stored['company_name'];
	$out['tax_id']         = isset( $input['tax_id'] ) ? sanitize_text_field( (string) $input['tax_id'] ) : $stored['tax_id'];
	$out['address']        = isset( $input['address'] ) ? sanitize_text_field( (string) $input['address'] ) : $stored['address'];
	$out['email']          = isset( $input['email'] ) ? sanitize_email( (string) $input['email'] ) : $stored['email'];
	$out['hotline']        = isset( $input['hotline'] ) ? sanitize_text_field( (string) $input['hotline'] ) : $stored['hotline'];
	$out['website']        = isset( $input['website'] ) ? esc_url_raw( (string) $input['website'] ) : $stored['website'];
	$out['tagline']        = isset( $input['tagline'] ) ? sanitize_text_field( (string) $input['tagline'] ) : $stored['tagline'];
	$out['moit_registered'] = ( isset( $input['moit_registered'] ) && '1' === (string) $input['moit_registered'] ) ? '1' : '0';
	$out['moit_logo_id']    = isset( $input['moit_logo_id'] ) ? (string) absint( $input['moit_logo_id'] ) : $stored['moit_logo_id'];
	$out['social_youtube']  = isset( $input['social_youtube'] ) ? esc_url_raw( (string) $input['social_youtube'] ) : '';
	$out['social_facebook'] = isset( $input['social_facebook'] ) ? esc_url_raw( (string) $input['social_facebook'] ) : '';
	$out['social_instagram']= isset( $input['social_instagram'] ) ? esc_url_raw( (string) $input['social_instagram'] ) : '';
	$out['social_tiktok']   = isset( $input['social_tiktok'] ) ? esc_url_raw( (string) $input['social_tiktok'] ) : '';
	$zalo_raw               = isset( $input['social_zalo'] ) ? trim( (string) $input['social_zalo'] ) : '';
	$out['social_zalo']     = ( '' !== $zalo_raw && ! preg_match( '#^https?://#i', $zalo_raw ) )
		? sanitize_text_field( $zalo_raw )
		: esc_url_raw( $zalo_raw );

	for ( $i = 1; $i <= 4; $i++ ) {
		$out[ "float_{$i}_label" ] = isset( $input[ "float_{$i}_label" ] ) ? sanitize_text_field( (string) $input[ "float_{$i}_label" ] ) : $stored[ "float_{$i}_label" ];
		$raw_icon                  = isset( $input[ "float_{$i}_icon" ] ) ? (string) $input[ "float_{$i}_icon" ] : (string) ( $stored[ "float_{$i}_icon" ] ?? '' );
		$out[ "float_{$i}_icon" ]  = '' !== trim( $raw_icon ) ? kjs_normalize_fa_icon( $raw_icon, 'circle' ) : '';
		$out[ "float_{$i}_url" ]   = isset( $input[ "float_{$i}_url" ] ) ? esc_url_raw( (string) $input[ "float_{$i}_url" ] ) : $stored[ "float_{$i}_url" ];
	}

	return $out;
}

function kjs_enqueue_options_assets( string $hook ): void {
	if ( 'toplevel_page_' . KJS_OPTIONS_SLUG !== $hook ) {
		return;
	}

	wp_enqueue_media();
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
			'justSaved'     => isset( $_GET['settings-updated'] ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			'chooseLogo'    => __( 'Chọn logo', 'korean-jujube-story' ),
			'useLogo'       => __( 'Dùng ảnh này', 'korean-jujube-story' ),
			'removeLabel'   => __( 'Xóa logo', 'korean-jujube-story' ),
			'iconsUrl'      => KJS_THEME_URI . '/assets/vendor/fontawesome/icons-solid.json',
			'pickIcon'      => __( 'Chọn icon Font Awesome', 'korean-jujube-story' ),
			'searchIcons'   => __( 'Tìm icon…', 'korean-jujube-story' ),
			'noIcons'       => __( 'Không tìm thấy icon.', 'korean-jujube-story' ),
			'clearIcon'     => __( 'Xóa', 'korean-jujube-story' ),
		)
	);
}

/**
 * Reusable Font Awesome icon picker field.
 *
 * @param string $name  Input name attribute.
 * @param string $value Current icon slug.
 * @param string $label Field label.
 */
function kjs_admin_fa_icon_picker( string $name, string $value, string $label = '' ): void {
	$value = kjs_normalize_fa_icon( $value, 'circle' );
	if ( '' === $label ) {
		$label = __( 'Icon (Font Awesome)', 'korean-jujube-story' );
	}
	?>
	<div class="kjs-field kjs-fa-picker" data-kjs-fa-picker>
		<span class="kjs-label"><?php echo esc_html( $label ); ?></span>
		<input type="hidden" class="kjs-fa-picker__input" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>">
		<div class="kjs-fa-picker__row">
			<button type="button" class="button kjs-fa-picker__trigger" aria-haspopup="dialog">
				<span class="kjs-fa-picker__preview"><?php echo kjs_fa_icon_html( $value ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="kjs-fa-picker__name"><?php echo esc_html( $value ); ?></span>
			</button>
			<button type="button" class="button kjs-fa-picker__clear"><?php echo esc_html__( 'Xóa', 'korean-jujube-story' ); ?></button>
		</div>
	</div>
	<?php
}

/**
 * Admin float-menu icon picker field.
 */
function kjs_admin_fa_icon_field( int $index, string $value ): void {
	kjs_admin_fa_icon_picker( KJS_OPTIONS_KEY . '[float_' . $index . '_icon]', $value );
}

/**
 * Shared FA modal markup (once per admin screen).
 */
function kjs_admin_render_fa_modal(): void {
	static $printed = false;
	if ( $printed ) {
		return;
	}
	$printed = true;
	?>
	<div id="kjs-fa-modal" class="kjs-fa-modal" hidden>
		<div class="kjs-fa-modal__backdrop" data-kjs-fa-close></div>
		<div class="kjs-fa-modal__panel" role="dialog" aria-modal="true" aria-labelledby="kjs-fa-modal-title">
			<header class="kjs-fa-modal__header">
				<h3 id="kjs-fa-modal-title"><?php echo esc_html__( 'Chọn icon Font Awesome', 'korean-jujube-story' ); ?></h3>
				<button type="button" class="button-link kjs-fa-modal__x" data-kjs-fa-close aria-label="<?php echo esc_attr__( 'Đóng', 'korean-jujube-story' ); ?>">&times;</button>
			</header>
			<div class="kjs-fa-modal__toolbar">
				<input type="search" id="kjs-fa-modal-search" class="regular-text" placeholder="<?php echo esc_attr__( 'Tìm icon…', 'korean-jujube-story' ); ?>" autocomplete="off">
				<span class="kjs-fa-modal__count" id="kjs-fa-modal-count"></span>
			</div>
			<div class="kjs-fa-modal__grid" id="kjs-fa-modal-grid" tabindex="0"></div>
		</div>
	</div>
	<?php
}

/**
 * Shared logo field markup for admin.
 */
function kjs_admin_logo_field( string $key, string $label, string $help, string $empty_msg ): void {
	$id      = absint( kjs_get_option( $key ) );
	$url     = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
	$uid     = 'kjs-' . str_replace( '_', '-', $key );
	$preview = $uid . '-preview';
	$upload  = $uid . '-upload';
	$remove  = $uid . '-remove';
	$input   = $uid . '-id';
	?>
	<div class="kjs-field kjs-logo-field" data-kjs-logo>
		<span class="kjs-label"><?php echo esc_html( $label ); ?></span>
		<?php if ( $help ) : ?>
			<span class="kjs-help"><?php echo esc_html( $help ); ?></span>
		<?php endif; ?>
		<input type="hidden" id="<?php echo esc_attr( $input ); ?>" class="kjs-logo-id-input" name="<?php echo esc_attr( KJS_OPTIONS_KEY . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( (string) $id ); ?>">
		<div class="kjs-logo-preview" id="<?php echo esc_attr( $preview ); ?>" data-empty="<?php echo esc_attr( $empty_msg ); ?>">
			<?php if ( $url ) : ?>
				<img src="<?php echo esc_url( $url ); ?>" alt="">
			<?php else : ?>
				<span class="kjs-logo-placeholder"><?php echo esc_html( $empty_msg ); ?></span>
			<?php endif; ?>
		</div>
		<p class="kjs-logo-actions">
			<button type="button" class="button kjs-logo-upload" id="<?php echo esc_attr( $upload ); ?>"><?php echo esc_html__( 'Chọn / đổi logo', 'korean-jujube-story' ); ?></button>
			<button type="button" class="button kjs-btn-danger kjs-logo-remove" id="<?php echo esc_attr( $remove ); ?>" <?php disabled( ! $id ); ?>><?php echo esc_html__( 'Xóa logo', 'korean-jujube-story' ); ?></button>
		</p>
	</div>
	<?php
}

function kjs_render_options_page(): void {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$tabs = array(
		'general' => array(
			'label' => __( 'Thông tin chung', 'korean-jujube-story' ),
			'icon'  => 'i-info',
		),
		'mobile'  => array(
			'label' => __( 'Mobile', 'korean-jujube-story' ),
			'icon'  => 'i-phone',
		),
	);

	$active = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! isset( $tabs[ $active ] ) ) {
		$active = 'general';
	}

	$form_id = 'kjs-options-form';
	$opts    = kjs_get_options();
	?>
	<div class="wrap kjs-admin-wrap">
		<main class="kjs-admin">
			<?php kjs_admin_render_svg_sprite(); ?>
			<section class="kjs-hero">
				<div class="kjs-brand">
					<?php
					$hero_icon = function_exists( 'get_site_icon_url' ) ? get_site_icon_url( 128 ) : '';
					if ( ! $hero_icon ) {
						$hero_icon = kjs_get_logo_url( 'thumbnail' );
					}
					?>
					<?php if ( $hero_icon ) : ?>
						<img class="kjs-brand-mark kjs-brand-mark--img" src="<?php echo esc_url( $hero_icon ); ?>" alt="" width="44" height="44" decoding="async">
					<?php else : ?>
						<div class="kjs-brand-mark" aria-hidden="true"><?php echo esc_html( kjs_site_initials() ); ?></div>
					<?php endif; ?>
					<div>
						<h1><?php echo esc_html__( 'Tùy chỉnh', 'korean-jujube-story' ); ?></h1>
						<p><?php echo esc_html__( 'Thông tin website, logo và menu float mobile.', 'korean-jujube-story' ); ?></p>
					</div>
				</div>
				<div class="kjs-hero-meta">
					<span class="kjs-pill"><span class="kjs-dot"></span><?php echo esc_html__( 'Theme đang hoạt động', 'korean-jujube-story' ); ?></span>
					<span class="kjs-pill"><?php echo esc_html( 'v' . KJS_THEME_VERSION ); ?></span>
				</div>
			</section>

			<nav class="kjs-tabs" role="tablist" aria-label="<?php echo esc_attr__( 'Tùy chỉnh', 'korean-jujube-story' ); ?>">
				<?php foreach ( $tabs as $key => $tab ) : ?>
					<?php
					$url       = add_query_arg(
						array(
							'page' => KJS_OPTIONS_SLUG,
							'tab'  => $key,
						),
						admin_url( 'admin.php' )
					);
					$is_active = ( $active === $key );
					?>
					<a href="<?php echo esc_url( $url ); ?>" class="kjs-tab<?php echo $is_active ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>">
						<svg class="kjs-tab-icon" aria-hidden="true"><use href="#<?php echo esc_attr( $tab['icon'] ); ?>"/></svg>
						<?php echo esc_html( $tab['label'] ); ?>
					</a>
				<?php endforeach; ?>
			</nav>

			<form id="<?php echo esc_attr( $form_id ); ?>" action="options.php" method="post">
				<?php settings_fields( 'kjs_theme_options_group' ); ?>

				<?php if ( 'mobile' === $active ) : ?>
					<section class="kjs-card">
						<header class="kjs-card-header">
							<div class="kjs-card-icon"><svg aria-hidden="true"><use href="#i-phone"/></svg></div>
							<div>
								<h2><?php echo esc_html__( 'Logo mobile', 'korean-jujube-story' ); ?></h2>
								<p><?php echo esc_html__( 'Để trống sẽ dùng logo PC (Thông tin chung).', 'korean-jujube-story' ); ?></p>
							</div>
						</header>
						<div class="kjs-card-body">
							<?php
							kjs_admin_logo_field(
								'logo_mobile_id',
								__( 'Logo mobile', 'korean-jujube-story' ),
								__( 'Hiển thị trên header mobile. Không chọn → mặc định theo logo PC.', 'korean-jujube-story' ),
								__( 'Chưa chọn — đang dùng logo header PC', 'korean-jujube-story' )
							);
							?>
							<?php // Keep PC fields in POST when saving from mobile tab. ?>
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[site_name]" value="<?php echo esc_attr( $opts['site_name'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[logo_id]" value="<?php echo esc_attr( $opts['logo_id'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[logo_footer_id]" value="<?php echo esc_attr( $opts['logo_footer_id'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[tagline]" value="<?php echo esc_attr( $opts['tagline'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[intro]" value="<?php echo esc_attr( $opts['intro'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[company_name]" value="<?php echo esc_attr( $opts['company_name'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[tax_id]" value="<?php echo esc_attr( $opts['tax_id'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[address]" value="<?php echo esc_attr( $opts['address'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[email]" value="<?php echo esc_attr( $opts['email'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[hotline]" value="<?php echo esc_attr( $opts['hotline'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[website]" value="<?php echo esc_attr( $opts['website'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[moit_registered]" value="<?php echo esc_attr( $opts['moit_registered'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[moit_logo_id]" value="<?php echo esc_attr( $opts['moit_logo_id'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[social_youtube]" value="<?php echo esc_attr( $opts['social_youtube'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[social_facebook]" value="<?php echo esc_attr( $opts['social_facebook'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[social_instagram]" value="<?php echo esc_attr( $opts['social_instagram'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[social_tiktok]" value="<?php echo esc_attr( $opts['social_tiktok'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[social_zalo]" value="<?php echo esc_attr( $opts['social_zalo'] ); ?>">
						</div>
					</section>

					<section class="kjs-card">
						<header class="kjs-card-header">
							<div class="kjs-card-icon"><svg aria-hidden="true"><use href="#i-menu"/></svg></div>
							<div>
								<h2><?php echo esc_html__( 'Float menu (5 mục)', 'korean-jujube-story' ); ?></h2>
								<p><?php echo esc_html__( 'Trang chủ cố định + 4 mục tùy chỉnh. Thanh cố định (fixed) dưới chân trang mobile.', 'korean-jujube-story' ); ?></p>
							</div>
						</header>
						<div class="kjs-card-body">
							<div class="kjs-note">
								<svg aria-hidden="true"><use href="#i-info"/></svg>
								<div>
									<p><strong><?php echo esc_html__( 'Mục 1 — Trang chủ', 'korean-jujube-story' ); ?></strong> — <?php echo esc_html__( 'luôn trỏ về trang chủ, không chỉnh tại đây.', 'korean-jujube-story' ); ?></p>
									<p><?php echo esc_html__( 'Chọn icon từ danh sách Font Awesome Free (solid).', 'korean-jujube-story' ); ?></p>
								</div>
							</div>

							<?php
							for ( $i = 1; $i <= 4; $i++ ) :
								$n = $i + 1;
								?>
								<div class="kjs-float-item">
									<h3 class="kjs-float-item__title"><?php echo esc_html( sprintf( /* translators: %d item number */ __( 'Mục %d', 'korean-jujube-story' ), $n ) ); ?></h3>
									<div class="kjs-grid-3">
										<label class="kjs-field">
											<span class="kjs-label"><?php echo esc_html__( 'Nhãn', 'korean-jujube-story' ); ?></span>
											<input type="text" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[float_<?php echo (int) $i; ?>_label]" value="<?php echo esc_attr( $opts[ "float_{$i}_label" ] ); ?>">
										</label>
										<?php kjs_admin_fa_icon_field( $i, (string) $opts[ "float_{$i}_icon" ] ); ?>
										<label class="kjs-field">
											<span class="kjs-label"><?php echo esc_html__( 'Liên kết', 'korean-jujube-story' ); ?></span>
											<input type="url" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[float_<?php echo (int) $i; ?>_url]" value="<?php echo esc_attr( $opts[ "float_{$i}_url" ] ); ?>" placeholder="https://">
										</label>
									</div>
								</div>
							<?php endfor; ?>
						</div>
					</section>
				<?php else : ?>
					<section class="kjs-card">
						<header class="kjs-card-header">
							<div class="kjs-card-icon"><svg aria-hidden="true"><use href="#i-info"/></svg></div>
							<div>
								<h2><?php echo esc_html__( 'Thông tin chung', 'korean-jujube-story' ); ?></h2>
								<p><?php echo esc_html__( 'Header chỉ hiển thị logo ảnh; footer dùng bố cục 4 cột.', 'korean-jujube-story' ); ?></p>
							</div>
						</header>
						<div class="kjs-card-body">
							<div class="kjs-grid-2">
								<label class="kjs-field">
									<span class="kjs-label"><?php echo esc_html__( 'Tên website', 'korean-jujube-story' ); ?></span>
									<input type="text" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[site_name]" value="<?php echo esc_attr( $opts['site_name'] ); ?>">
								</label>
								<label class="kjs-field">
									<span class="kjs-label"><?php echo esc_html__( 'Slogan ngắn (header)', 'korean-jujube-story' ); ?></span>
									<input type="text" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[tagline]" value="<?php echo esc_attr( $opts['tagline'] ); ?>">
								</label>
							</div>

							<?php
							kjs_admin_logo_field(
								'logo_id',
								__( 'Logo header (PC)', 'korean-jujube-story' ),
								__( 'Hiển thị trên header desktop — chỉ ảnh, không kèm tên website.', 'korean-jujube-story' ),
								__( 'Chưa chọn logo header PC', 'korean-jujube-story' )
							);
							kjs_admin_logo_field(
								'logo_footer_id',
								__( 'Logo footer', 'korean-jujube-story' ),
								__( 'Cột đầu footer. Để trống sẽ dùng logo header PC.', 'korean-jujube-story' ),
								__( 'Chưa chọn — dùng logo header PC khi có', 'korean-jujube-story' )
							);
							?>

							<label class="kjs-field">
								<span class="kjs-label"><?php echo esc_html__( 'Giới thiệu ngắn', 'korean-jujube-story' ); ?></span>
								<textarea class="large-text" rows="3" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[intro]"><?php echo esc_textarea( $opts['intro'] ); ?></textarea>
								<span class="kjs-help"><?php echo esc_html__( 'Đoạn mô tả cột đầu footer (ẩn nếu để trống).', 'korean-jujube-story' ); ?></span>
							</label>

							<label class="kjs-field">
								<span class="kjs-label"><?php echo esc_html__( 'Tên pháp nhân / công ty', 'korean-jujube-story' ); ?></span>
								<input type="text" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[company_name]" value="<?php echo esc_attr( $opts['company_name'] ); ?>">
							</label>

							<div class="kjs-grid-2">
								<label class="kjs-field">
									<span class="kjs-label"><?php echo esc_html__( 'MST', 'korean-jujube-story' ); ?></span>
									<input type="text" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[tax_id]" value="<?php echo esc_attr( $opts['tax_id'] ); ?>">
								</label>
								<label class="kjs-field">
									<span class="kjs-label"><?php echo esc_html__( 'Hotline', 'korean-jujube-story' ); ?></span>
									<input type="text" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[hotline]" value="<?php echo esc_attr( $opts['hotline'] ); ?>">
								</label>
							</div>

							<label class="kjs-field">
								<span class="kjs-label"><?php echo esc_html__( 'Địa chỉ', 'korean-jujube-story' ); ?></span>
								<input type="text" class="large-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[address]" value="<?php echo esc_attr( $opts['address'] ); ?>">
							</label>

							<div class="kjs-grid-2">
								<label class="kjs-field">
									<span class="kjs-label"><?php echo esc_html__( 'Email', 'korean-jujube-story' ); ?></span>
									<input type="email" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[email]" value="<?php echo esc_attr( $opts['email'] ); ?>">
								</label>
								<label class="kjs-field">
									<span class="kjs-label"><?php echo esc_html__( 'Website', 'korean-jujube-story' ); ?></span>
									<input type="url" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[website]" value="<?php echo esc_attr( $opts['website'] ); ?>" placeholder="https://">
								</label>
							</div>

							<div class="kjs-field">
								<span class="kjs-label"><?php echo esc_html__( 'Mạng xã hội (cột đầu footer)', 'korean-jujube-story' ); ?></span>
								<p class="description" style="margin:.35rem 0 .75rem"><?php echo esc_html__( 'Hotline lấy từ ô Hotline phía trên. Các ô dưới để trống thì ẩn trên web.', 'korean-jujube-story' ); ?></p>
								<div class="kjs-grid-2">
									<label class="kjs-field">
										<span class="kjs-label">YouTube</span>
										<input type="url" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[social_youtube]" value="<?php echo esc_attr( $opts['social_youtube'] ); ?>" placeholder="https://youtube.com/…">
									</label>
									<label class="kjs-field">
										<span class="kjs-label">Facebook</span>
										<input type="url" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[social_facebook]" value="<?php echo esc_attr( $opts['social_facebook'] ); ?>" placeholder="https://facebook.com/…">
									</label>
									<label class="kjs-field">
										<span class="kjs-label">Instagram</span>
										<input type="url" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[social_instagram]" value="<?php echo esc_attr( $opts['social_instagram'] ); ?>" placeholder="https://instagram.com/…">
									</label>
									<label class="kjs-field">
										<span class="kjs-label">TikTok</span>
										<input type="url" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[social_tiktok]" value="<?php echo esc_attr( $opts['social_tiktok'] ); ?>" placeholder="https://tiktok.com/@…">
									</label>
									<label class="kjs-field">
										<span class="kjs-label">Zalo</span>
										<input type="url" class="regular-text" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[social_zalo]" value="<?php echo esc_attr( $opts['social_zalo'] ); ?>" placeholder="https://zalo.me/… hoặc SĐT">
									</label>
								</div>
							</div>

							<label class="kjs-field kjs-field--check">
								<span class="kjs-label"><?php echo esc_html__( 'Đã đăng ký với bộ công thương?', 'korean-jujube-story' ); ?></span>
								<span class="kjs-check">
									<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[moit_registered]" value="0">
									<input type="checkbox" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[moit_registered]" value="1" <?php checked( $opts['moit_registered'], '1' ); ?>>
									<span><?php echo esc_html__( 'Hiển thị huy hiệu Bộ Công Thương trên footer', 'korean-jujube-story' ); ?></span>
								</span>
								<span class="kjs-help"><?php echo esc_html__( 'Bật khi website đã đăng ký với Bộ Công Thương. Tắt để ẩn khối này trên footer.', 'korean-jujube-story' ); ?></span>
							</label>

							<?php
							kjs_admin_logo_field(
								'moit_logo_id',
								__( 'Logo Bộ Công Thương', 'korean-jujube-story' ),
								__( 'Ảnh không nền (PNG trong suốt) hiển thị trên footer. Để trống = dùng logo mặc định của theme.', 'korean-jujube-story' ),
								__( 'Chưa chọn — đang dùng logo mặc định (không nền)', 'korean-jujube-story' )
							);
							?>

							<?php // Preserve mobile-tab fields when saving general tab (no duplicate logo_* — pickers above own the POST keys). ?>
							<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[logo_mobile_id]" value="<?php echo esc_attr( $opts['logo_mobile_id'] ); ?>">
							<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
								<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[float_<?php echo (int) $i; ?>_label]" value="<?php echo esc_attr( $opts[ "float_{$i}_label" ] ); ?>">
								<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[float_<?php echo (int) $i; ?>_icon]" value="<?php echo esc_attr( $opts[ "float_{$i}_icon" ] ); ?>">
								<input type="hidden" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[float_<?php echo (int) $i; ?>_url]" value="<?php echo esc_attr( $opts[ "float_{$i}_url" ] ); ?>">
							<?php endfor; ?>
						</div>
					</section>
				<?php endif; ?>
			</form>
		</main>

		<div class="kjs-savebar">
			<button type="submit" form="<?php echo esc_attr( $form_id ); ?>" class="button button-primary button-hero">
				<?php echo esc_html__( 'Lưu cài đặt', 'korean-jujube-story' ); ?>
			</button>
		</div>

		<?php kjs_admin_render_fa_modal(); ?>
	</div>
	<?php
}

function kjs_admin_render_svg_sprite(): void {
	?>
	<svg aria-hidden="true" style="position:absolute;width:0;height:0;overflow:hidden">
		<symbol id="i-info" viewBox="0 0 24 24"><path fill="currentColor" d="M11 10h2v8h-2v-8Zm0-4h2v2h-2V6Zm1-4a10 10 0 1 0 10 10A10 10 0 0 0 12 2Z"/></symbol>
		<symbol id="i-menu" viewBox="0 0 24 24"><path fill="currentColor" d="M4 6h16v2H4V6Zm0 5h16v2H4v-2Zm0 5h16v2H4v-2Z"/></symbol>
		<symbol id="i-phone" viewBox="0 0 24 24"><path fill="currentColor" d="M8 2h8a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Zm0 2v16h8V4H8Zm3 14h2v1h-2v-1Z"/></symbol>
		<symbol id="i-check" viewBox="0 0 24 24"><path fill="currentColor" d="m9.2 16.2-4.4-4.4 1.4-1.4 3 3 8.6-8.6 1.4 1.4-10 10Z"/></symbol>
	</svg>
	<?php
}

/**
 * @return array<int,array{0:string,1:string,2:bool}>
 */
function kjs_fallback_nav_items(): array {
	return array(
		array( __( 'Trang chủ', 'korean-jujube-story' ), home_url( '/' ), true ),
	);
}

/**
 * @param string $context desktop|mobile|drawer|inner-mobile.
 */
function kjs_render_primary_nav( string $context = 'desktop' ): void {
	$close_js = 'mobile' === $context
		? 'toggleMobileMenu()'
		: ( 'drawer' === $context
			? 'toggleDrawer(false)'
			: ( 'inner-mobile' === $context ? 'toggleInnerMobileMenu()' : '' ) );

	$fallback = static function () use ( $context, $close_js ): void {
		$items = kjs_fallback_nav_items();

		if ( in_array( $context, array( 'mobile', 'drawer', 'inner-mobile' ), true ) ) {
			echo '<ul class="kjs-mobile-nav space-y-2">';
			foreach ( $items as $item ) {
				[ $label, $url, $current ] = $item;
				$cls = $current
					? 'block px-3 py-2 rounded-lg font-semibold text-burgundy bg-burgundy-soft'
					: 'block px-3 py-2 rounded-lg text-stone-700 hover:bg-cream';
				$on  = $close_js ? ' onclick="' . esc_attr( $close_js ) . '"' : '';
				printf(
					'<li><a href="%s" class="%s"%s>%s</a></li>',
					esc_url( $url ),
					esc_attr( $cls ),
					$on, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					esc_html( $label )
				);
			}
			echo '</ul>';
			return;
		}
		?>
		<ul class="flex items-center justify-center gap-10 h-11 text-sm font-medium tracking-wide">
			<?php foreach ( $items as $item ) : ?>
				<?php [ $label, $url, $current ] = $item; ?>
				<li>
					<a href="<?php echo esc_url( $url ); ?>" class="<?php echo $current ? 'flex items-center gap-1.5 text-champagne-light font-semibold py-2 border-b-2 border-champagne' : 'hover:text-champagne-light transition-colors py-2'; ?>">
						<?php if ( $current ) : ?><i data-lucide="home" class="w-3.5 h-3.5"></i> <?php endif; ?>
						<?php echo esc_html( $label ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	};

	$GLOBALS['kjs_nav_close_js'] = $close_js;

	$menu_class = 'desktop' === $context
		? 'flex items-center justify-center gap-10 h-11 text-sm font-medium tracking-wide kjs-primary-nav'
		: 'kjs-mobile-nav space-y-2';

	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => $menu_class,
			'fallback_cb'    => $fallback,
			'depth'          => 0,
		)
	);

	$GLOBALS['kjs_nav_close_js'] = '';
}

function kjs_render_footer_nav( string $menu_class = '' ): void {
	if ( ! has_nav_menu( 'footer' ) ) {
		return;
	}
	if ( '' === $menu_class ) {
		$menu_class = 'kjs-footer-nav flex flex-wrap justify-center gap-x-5 gap-y-2';
	}
	wp_nav_menu(
		array(
			'theme_location' => 'footer',
			'container'      => false,
			'menu_class'     => $menu_class,
			'fallback_cb'    => false,
			'depth'          => 1,
		)
	);
}

/**
 * Fixed bottom float menu — Trang chủ + 4 mục tùy chỉnh.
 */
function kjs_render_mobile_float_nav(): void {
	$home    = trailingslashit( home_url( '/' ) );
	$items   = kjs_get_float_items();
	$is_home = is_front_page() || is_page_template( 'page-templates/homepage.php' );
	global $wp;
	$current = trailingslashit( home_url( $wp->request ? user_trailingslashit( $wp->request ) : '/' ) );
	?>
	<nav class="kjs-float-nav" aria-label="<?php echo esc_attr__( 'Menu nhanh mobile', 'korean-jujube-story' ); ?>">
		<a href="<?php echo esc_url( $home ); ?>" class="kjs-float-nav__item<?php echo $is_home ? ' is-active' : ''; ?>">
			<?php echo kjs_fa_icon_html( 'house', 'kjs-float-nav__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="kjs-float-nav__label"><?php echo esc_html__( 'Trang chủ', 'korean-jujube-story' ); ?></span>
		</a>
		<?php foreach ( $items as $item ) : ?>
			<?php
			$url    = trailingslashit( $item['url'] );
			$active = ( ! $is_home && untrailingslashit( $url ) === untrailingslashit( $current ) );
			?>
			<a href="<?php echo esc_url( $item['url'] ); ?>" class="kjs-float-nav__item<?php echo $active ? ' is-active' : ''; ?>">
				<?php echo kjs_fa_icon_html( $item['icon'], 'kjs-float-nav__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="kjs-float-nav__label"><?php echo esc_html( $item['label'] ); ?></span>
			</a>
		<?php endforeach; ?>
	</nav>
	<?php
}
