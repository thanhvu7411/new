<?php
/**
 * Theme options — giao diện tab hiện đại (kiểu lamda-extra).
 *
 * Tab đầu: Thông tin chung + vị trí menu chính / footer.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KJS_OPTIONS_KEY  = 'kjs_theme_options';
const KJS_OPTIONS_SLUG = 'kjs-theme-options';

/**
 * Default site identity (khớp nội dung HTML gốc).
 *
 * @return array<string,string>
 */
function kjs_default_options(): array {
	return array(
		'site_name'    => 'KOREAN JUJUBE STORY',
		'logo_id'      => '',
		'intro'        => 'Từ vùng trồng Hàn Quốc đến sản phẩm hoàn chỉnh tại Việt Nam. Cam kết nhập khẩu chính ngạch và minh bạch chất lượng trên từng lô hàng.',
		'company_name' => 'CÔNG TY TNHH TM DV 2N VINA',
		'tax_id'       => '0317274151',
		'address'      => '212 Trương Công Định, P. Tân Bình, TP.HCM',
		'email'        => 'koreadriedjujubes@gmail.com',
		'hotline'      => '0938 850 258',
		'website'      => 'https://taodohanquoc.vn',
		'tagline'      => 'Từ vùng trồng Hàn Quốc đến sản phẩm hoàn chỉnh tại Việt Nam',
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
 * @return string
 */
function kjs_get_option( string $key ): string {
	$opts = kjs_get_options();
	return isset( $opts[ $key ] ) ? (string) $opts[ $key ] : '';
}

/**
 * Logo URL from media ID, or empty.
 */
function kjs_get_logo_url( string $size = 'full' ): string {
	$id = absint( kjs_get_option( 'logo_id' ) );
	if ( $id < 1 ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $id, $size );
	return is_string( $url ) ? $url : '';
}

/**
 * Digits-only hotline for tel: links.
 */
function kjs_hotline_tel(): string {
	return preg_replace( '/\D+/', '', kjs_get_option( 'hotline' ) ) ?: '';
}

/**
 * Initials from site name words (e.g. "KOREAN JUJUBE STORY" → "KJS").
 */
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
 * Homepage section URL that works from any page.
 *
 * @param string $hash Section id with or without leading #.
 */
function kjs_section_url( string $hash ): string {
	$hash = ltrim( $hash, '#' );
	return home_url( '/#' . $hash );
}

/**
 * Make hash-only menu links resolve to the homepage when not already there,
 * and optionally attach a close-overlay onclick for mobile/drawer contexts.
 *
 * @param array<string,string> $atts Link attributes.
 * @return array<string,string>
 */
function kjs_nav_link_attributes( array $atts ): array {
	if ( ! empty( $atts['href'] ) && isset( $atts['href'][0] ) && '#' === $atts['href'][0] ) {
		if ( ! is_page_template( 'page-templates/homepage.php' ) ) {
			$atts['href'] = home_url( '/' ) . $atts['href'];
		}
	}
	$close = isset( $GLOBALS['kjs_nav_close_js'] ) ? (string) $GLOBALS['kjs_nav_close_js'] : '';
	if ( '' !== $close ) {
		$atts['onclick'] = $close;
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'kjs_nav_link_attributes' );

/**
 * Register menus + options page.
 */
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

/**
 * Appearance → Giao diện KJS
 */
function kjs_register_options_page(): void {
	add_theme_page(
		__( 'Giao diện KJS', 'korean-jujube-story' ),
		__( 'Giao diện KJS', 'korean-jujube-story' ),
		'edit_theme_options',
		KJS_OPTIONS_SLUG,
		'kjs_render_options_page'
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
	$input    = is_array( $input ) ? $input : array();
	$out      = array();

	$out['site_name']    = isset( $input['site_name'] ) ? sanitize_text_field( (string) $input['site_name'] ) : $defaults['site_name'];
	$out['logo_id']      = isset( $input['logo_id'] ) ? (string) absint( $input['logo_id'] ) : '';
	$out['intro']        = isset( $input['intro'] ) ? sanitize_textarea_field( (string) $input['intro'] ) : $defaults['intro'];
	$out['company_name'] = isset( $input['company_name'] ) ? sanitize_text_field( (string) $input['company_name'] ) : $defaults['company_name'];
	$out['tax_id']       = isset( $input['tax_id'] ) ? sanitize_text_field( (string) $input['tax_id'] ) : $defaults['tax_id'];
	$out['address']      = isset( $input['address'] ) ? sanitize_text_field( (string) $input['address'] ) : $defaults['address'];
	$out['email']        = isset( $input['email'] ) ? sanitize_email( (string) $input['email'] ) : $defaults['email'];
	$out['hotline']      = isset( $input['hotline'] ) ? sanitize_text_field( (string) $input['hotline'] ) : $defaults['hotline'];
	$out['website']      = isset( $input['website'] ) ? esc_url_raw( (string) $input['website'] ) : $defaults['website'];
	$out['tagline']      = isset( $input['tagline'] ) ? sanitize_text_field( (string) $input['tagline'] ) : $defaults['tagline'];

	if ( '' === $out['site_name'] ) {
		$out['site_name'] = $defaults['site_name'];
	}

	return $out;
}

function kjs_enqueue_options_assets( string $hook ): void {
	if ( 'appearance_page_' . KJS_OPTIONS_SLUG !== $hook ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style(
		'kjs-admin-options',
		KJS_THEME_URI . '/assets/css/admin-options.css',
		array(),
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
			'justSaved'   => isset( $_GET['settings-updated'] ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			'chooseLogo'  => __( 'Chọn logo', 'korean-jujube-story' ),
			'useLogo'     => __( 'Dùng ảnh này', 'korean-jujube-story' ),
			'removeLabel' => __( 'Xóa logo', 'korean-jujube-story' ),
		)
	);
}

/**
 * Render admin page.
 */
function kjs_render_options_page(): void {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$tabs = array(
		'general' => array(
			'label' => __( 'Thông tin chung', 'korean-jujube-story' ),
			'icon'  => 'i-info',
		),
		'menus'   => array(
			'label' => __( 'Menu', 'korean-jujube-story' ),
			'icon'  => 'i-menu',
		),
	);

	$active = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! isset( $tabs[ $active ] ) ) {
		$active = 'general';
	}

	$form_id = 'kjs-options-form';
	$opts    = kjs_get_options();
	$logo_id = absint( $opts['logo_id'] );
	$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'medium' ) : '';
	?>
	<div class="wrap kjs-admin-wrap">
		<main class="kjs-admin">
			<?php kjs_admin_render_svg_sprite(); ?>
			<section class="kjs-hero">
				<div class="kjs-brand">
					<div class="kjs-brand-mark" aria-hidden="true">KJS</div>
					<div>
						<h1><?php echo esc_html__( 'Giao diện Korean Jujube Story', 'korean-jujube-story' ); ?></h1>
						<p><?php echo esc_html__( 'Thông tin website hiển thị trên header và footer.', 'korean-jujube-story' ); ?></p>
					</div>
				</div>
				<div class="kjs-hero-meta">
					<span class="kjs-pill"><span class="kjs-dot"></span><?php echo esc_html__( 'Theme đang hoạt động', 'korean-jujube-story' ); ?></span>
					<span class="kjs-pill"><?php echo esc_html( 'v' . KJS_THEME_VERSION ); ?></span>
				</div>
			</section>

			<nav class="kjs-tabs" role="tablist" aria-label="<?php echo esc_attr__( 'Thiết lập giao diện', 'korean-jujube-story' ); ?>">
				<?php foreach ( $tabs as $key => $tab ) : ?>
					<?php
					$url = add_query_arg(
						array(
							'page' => KJS_OPTIONS_SLUG,
							'tab'  => $key,
						),
						admin_url( 'themes.php' )
					);
					$is_active = ( $active === $key );
					?>
					<a href="<?php echo esc_url( $url ); ?>" class="kjs-tab<?php echo $is_active ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>">
						<svg class="kjs-tab-icon" aria-hidden="true"><use href="#<?php echo esc_attr( $tab['icon'] ); ?>"/></svg>
						<?php echo esc_html( $tab['label'] ); ?>
					</a>
				<?php endforeach; ?>
			</nav>

			<?php if ( 'menus' === $active ) : ?>
				<section class="kjs-card">
					<header class="kjs-card-header">
						<div class="kjs-card-icon"><svg aria-hidden="true"><use href="#i-menu"/></svg></div>
						<div>
							<h2><?php echo esc_html__( 'Vị trí menu', 'korean-jujube-story' ); ?></h2>
							<p><?php echo esc_html__( 'Gán menu WordPress vào header (chính) và footer.', 'korean-jujube-story' ); ?></p>
						</div>
					</header>
					<div class="kjs-card-body">
						<div class="kjs-note">
							<svg aria-hidden="true"><use href="#i-info"/></svg>
							<div>
								<p><?php echo esc_html__( 'Theme đã đăng ký hai vị trí:', 'korean-jujube-story' ); ?></p>
								<ul>
									<li><strong><?php echo esc_html__( 'Menu chính (header)', 'korean-jujube-story' ); ?></strong> — <?php echo esc_html__( 'thanh điều hướng desktop / drawer mobile', 'korean-jujube-story' ); ?></li>
									<li><strong><?php echo esc_html__( 'Menu footer', 'korean-jujube-story' ); ?></strong> — <?php echo esc_html__( 'hàng liên kết dưới chân trang', 'korean-jujube-story' ); ?></li>
								</ul>
								<p>
									<a class="button button-primary" href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>">
										<?php echo esc_html__( 'Mở Giao diện → Menu', 'korean-jujube-story' ); ?>
									</a>
								</p>
							</div>
						</div>
						<?php
						$locations = get_nav_menu_locations();
						$menus     = wp_get_nav_menus();
						?>
						<div class="kjs-grid-2">
							<div class="kjs-field">
								<span class="kjs-label"><?php echo esc_html__( 'Đang gán — Menu chính', 'korean-jujube-story' ); ?></span>
								<p class="kjs-help"><?php echo esc_html( kjs_menu_location_label( $locations, $menus, 'primary' ) ); ?></p>
							</div>
							<div class="kjs-field">
								<span class="kjs-label"><?php echo esc_html__( 'Đang gán — Menu footer', 'korean-jujube-story' ); ?></span>
								<p class="kjs-help"><?php echo esc_html( kjs_menu_location_label( $locations, $menus, 'footer' ) ); ?></p>
							</div>
						</div>
					</div>
				</section>
			<?php else : ?>
				<form id="<?php echo esc_attr( $form_id ); ?>" action="options.php" method="post">
					<?php settings_fields( 'kjs_theme_options_group' ); ?>

					<section class="kjs-card">
						<header class="kjs-card-header">
							<div class="kjs-card-icon"><svg aria-hidden="true"><use href="#i-info"/></svg></div>
							<div>
								<h2><?php echo esc_html__( 'Thông tin chung', 'korean-jujube-story' ); ?></h2>
								<p><?php echo esc_html__( 'Các trường này hiển thị trên header và footer.', 'korean-jujube-story' ); ?></p>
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

							<div class="kjs-field kjs-logo-field">
								<span class="kjs-label"><?php echo esc_html__( 'Logo', 'korean-jujube-story' ); ?></span>
								<input type="hidden" id="kjs-logo-id" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[logo_id]" value="<?php echo esc_attr( (string) $logo_id ); ?>">
								<div class="kjs-logo-preview" id="kjs-logo-preview">
									<?php if ( $logo_url ) : ?>
										<img src="<?php echo esc_url( $logo_url ); ?>" alt="">
									<?php else : ?>
										<span class="kjs-logo-placeholder"><?php echo esc_html__( 'Chưa chọn logo — header dùng biểu tượng mặc định', 'korean-jujube-story' ); ?></span>
									<?php endif; ?>
								</div>
								<p class="kjs-logo-actions">
									<button type="button" class="button" id="kjs-logo-upload"><?php echo esc_html__( 'Chọn / đổi logo', 'korean-jujube-story' ); ?></button>
									<button type="button" class="button-link-delete" id="kjs-logo-remove" <?php disabled( ! $logo_id ); ?>><?php echo esc_html__( 'Xóa logo', 'korean-jujube-story' ); ?></button>
								</p>
							</div>

							<label class="kjs-field">
								<span class="kjs-label"><?php echo esc_html__( 'Giới thiệu ngắn', 'korean-jujube-story' ); ?></span>
								<textarea class="large-text" rows="3" name="<?php echo esc_attr( KJS_OPTIONS_KEY ); ?>[intro]"><?php echo esc_textarea( $opts['intro'] ); ?></textarea>
								<span class="kjs-help"><?php echo esc_html__( 'Đoạn mô tả dưới thương hiệu ở footer.', 'korean-jujube-story' ); ?></span>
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
						</div>
					</section>
				</form>
			<?php endif; ?>
		</main>

		<?php if ( 'general' === $active ) : ?>
			<div class="kjs-savebar">
				<button type="submit" form="<?php echo esc_attr( $form_id ); ?>" class="button button-primary button-hero">
					<?php echo esc_html__( 'Lưu cài đặt', 'korean-jujube-story' ); ?>
				</button>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * @param array<string,int> $locations Menu locations.
 * @param WP_Term[]         $menus     Menus.
 */
function kjs_menu_location_label( array $locations, array $menus, string $location ): string {
	if ( empty( $locations[ $location ] ) ) {
		return __( 'Chưa gán menu', 'korean-jujube-story' );
	}
	$menu_id = (int) $locations[ $location ];
	foreach ( $menus as $menu ) {
		if ( (int) $menu->term_id === $menu_id ) {
			return $menu->name;
		}
	}
	return __( 'Chưa gán menu', 'korean-jujube-story' );
}

function kjs_admin_render_svg_sprite(): void {
	?>
	<svg aria-hidden="true" style="position:absolute;width:0;height:0;overflow:hidden">
		<symbol id="i-info" viewBox="0 0 24 24"><path fill="currentColor" d="M11 10h2v8h-2v-8Zm0-4h2v2h-2V6Zm1-4a10 10 0 1 0 10 10A10 10 0 0 0 12 2Z"/></symbol>
		<symbol id="i-menu" viewBox="0 0 24 24"><path fill="currentColor" d="M4 6h16v2H4V6Zm0 5h16v2H4v-2Zm0 5h16v2H4v-2Z"/></symbol>
		<symbol id="i-check" viewBox="0 0 24 24"><path fill="currentColor" d="m9.2 16.2-4.4-4.4 1.4-1.4 3 3 8.6-8.6 1.4 1.4-10 10Z"/></symbol>
	</svg>
	<?php
}

/**
 * Primary nav markup. Falls back to homepage section links if no menu.
 *
 * @param string $context desktop|mobile|drawer|inner-mobile.
 */
function kjs_render_primary_nav( string $context = 'desktop' ): void {
	// Drawer closes + scrolls via home.js click delegation (desktop hash → sec-*).
	$close_js = 'mobile' === $context
		? 'toggleMobileMenu()'
		: ( 'inner-mobile' === $context ? 'toggleInnerMobileMenu()' : '' );

	$fallback = static function () use ( $context, $close_js ): void {
		$items = array(
			array( __( 'Trang chủ', 'korean-jujube-story' ), home_url( '/' ), true ),
			array( __( 'Về chúng tôi', 'korean-jujube-story' ), kjs_section_url( 'core-values' ), false ),
			array( __( 'Hành trình & Chất lượng', 'korean-jujube-story' ), kjs_section_url( 'journey' ), false ),
			array( __( 'Sản phẩm', 'korean-jujube-story' ), kjs_section_url( 'products' ), false ),
			array( __( 'Chứng nhận & Truy xuất', 'korean-jujube-story' ), kjs_section_url( 'certifications' ), false ),
			array( __( 'Hợp tác B2B', 'korean-jujube-story' ), kjs_section_url( 'b2b-section' ), false ),
			array( __( 'Liên hệ', 'korean-jujube-story' ), kjs_section_url( 'footer' ), false ),
		);

		if ( in_array( $context, array( 'mobile', 'drawer', 'inner-mobile' ), true ) ) {
			echo '<ul class="kjs-mobile-nav space-y-2">';
			foreach ( $items as $i => $item ) {
				[ $label, $url, $current ] = $item;
				$cls = $current
					? 'block px-3 py-2 rounded-lg font-semibold text-burgundy bg-burgundy-soft'
					: 'block px-3 py-2 rounded-lg text-stone-700 hover:bg-cream';
				$on  = $close_js ? ' onclick="' . esc_attr( $close_js ) . '"' : '';
				printf(
					'<li><a href="%s" class="%s"%s>%s</a></li>',
					esc_url( $url ),
					esc_attr( $cls ),
					$on, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above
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
			'depth'          => 1,
		)
	);

	$GLOBALS['kjs_nav_close_js'] = '';
}

/**
 * Footer policy / link menu.
 */
function kjs_render_footer_nav(): void {
	if ( ! has_nav_menu( 'footer' ) ) {
		return;
	}
	wp_nav_menu(
		array(
			'theme_location' => 'footer',
			'container'      => false,
			'menu_class'     => 'kjs-footer-nav flex flex-wrap justify-center sm:justify-start gap-x-5 gap-y-2',
			'fallback_cb'    => false,
			'depth'          => 1,
		)
	);
}
