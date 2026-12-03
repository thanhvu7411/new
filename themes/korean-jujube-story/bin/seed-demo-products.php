<?php
/**
 * CLI seeder — run from site root:
 *   php wp-content/themes/korean-jujube-story/bin/seed-demo-products.php
 *
 * @package Korean_Jujube_Story
 */

error_reporting( E_ERROR | E_PARSE );

$root = dirname( __DIR__, 4 ); // .../public_html/taohanquoc when in theme/bin
if ( ! file_exists( $root . '/wp-load.php' ) ) {
	$root = dirname( __DIR__, 5 );
}
if ( ! file_exists( $root . '/wp-load.php' ) ) {
	fwrite( STDERR, "Cannot find wp-load.php\n" );
	exit( 1 );
}

define( 'WP_USE_THEMES', false );
require $root . '/wp-load.php';

if ( ! function_exists( 'kjs_seed_demo_products' ) ) {
	require_once get_template_directory() . '/inc/woocommerce-demo.php';
}

$result = kjs_seed_demo_products();
echo 'created=' . (int) $result['created'] . "\n";
echo 'skipped=' . (int) $result['skipped'] . "\n";
if ( ! empty( $result['errors'] ) ) {
	echo "errors:\n";
	foreach ( $result['errors'] as $err ) {
		echo '- ' . $err . "\n";
	}
	exit( 1 );
}
echo "ok\n";
