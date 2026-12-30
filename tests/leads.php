<?php
// php tests/leads.php — изолированная проверка без БД и WordPress.
if ( PHP_SAPI !== 'cli' ) { exit; }
define( 'ABSPATH', __DIR__ );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'HOUR_IN_SECONDS', 3600 );
$theme = dirname( __DIR__ ) . '/wordpress/wp-content/themes/mvs-theme';
foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $theme ) ) as $file ) {
	if ( $file->getExtension() === 'php' ) {
		token_get_all( file_get_contents( $file->getPathname() ), TOKEN_PARSE );
	}
}
echo "PHP parse OK\n";
function add_action() {}
function wp_get_referer() { return '/shop/item'; }
function remove_query_arg( $args, $url ) { return $url; }
function wp_unslash( $v ) { return $v; }
function sanitize_text_field( $v ) { return trim( $v ); }
function wp_verify_nonce() { return true; }
function get_transient( $key ) { return $GLOBALS['cache'][ $key ] ?? false; }
function set_transient( $key, $value ) { $GLOBALS['cache'][ $key ] = $value; }
function wp_generate_password() { return str_repeat( 'a', 32 ); }
function add_query_arg( $key, $value, $url = '' ) {
	return is_array( $key ) ? $value . '?' . http_build_query( $key ) : $url . '?' . $key . '=' . $value;
}
class Redirect extends Exception {}
function wp_safe_redirect( $url ) { throw new Redirect( $url ); }
function wp_insert_post( $data ) { $GLOBALS['posts'][] = $data; return 1; }
function is_wp_error() { return false; }
function update_post_meta( $id, $key, $v ) { $GLOBALS['meta'][ $key ] = $v; }
function wc_get_product( $id ) {
	if ( 42 !== $id ) { return false; }
	return new class {
		function get_id() { return 42; }
		function get_name() { return 'Kayo K1'; }
		function get_permalink() { return '/shop/kayo'; }
		function get_status() { return 'publish'; }
	};
}
function check_result( $ok, $label ) {
	if ( ! $ok ) { throw new Exception( $label ); }
	echo "OK $label\n";
}
function submit_form( $expected ) {
	try { mvs_handle_lead_form(); }
	catch ( Redirect $redirect ) {
		check_result( str_contains( $redirect->getMessage(), "mvs_lead=$expected" ) && str_ends_with( $redirect->getMessage(), '#mvs-form' ), $expected );
	}
}
require $theme . '/functions.php';
$_POST = array( 'mvs_lead_nonce' => 'test', 'name' => 'Иван', 'phone' => '123', 'product_id' => '42' );
submit_form( 'error' );
$_POST['phone'] = '+7 (999) 123-45-67';
submit_form( 'success' );
check_result( $meta['mvs_lead_product_id'] === 42 && $meta['mvs_lead_interest'] === 'Kayo K1' && $meta['mvs_lead_product_url'] === '/shop/kayo', 'product metadata' );
submit_form( 'error' );
check_result( count( $posts ) === 1, 'duplicate blocked' );
$cache = array();
$_POST['product_id'] = '999';
submit_form( 'error' );
unset( $_POST['product_id'] );
submit_form( 'error' );
$_POST['interest'] = 'Питбайки';
submit_form( 'success' );
check_result( count( $posts ) === 2 && $meta['mvs_lead_interest'] === 'Питбайки', 'general form' );

function is_singular() { return $GLOBALS['single']; }
function get_queried_object_id() { return 42; }
function esc_attr( $v ) { return htmlspecialchars( $v ); }
function esc_html( $v ) { return htmlspecialchars( $v ); }
function esc_textarea( $v ) { return htmlspecialchars( $v ); }
function esc_url( $v ) { return $v; }
function admin_url( $v ) { return $v; }
function wp_nonce_field() {}
function selected() {}
foreach ( array( true, false ) as $single ) {
	ob_start();
	include $theme . '/template-parts/form.php';
	$html = ob_get_clean();
	check_result( $single === str_contains( $html, 'name="product_id" value="42"' ) &&
		$single === str_contains( $html, 'Kayo K1' ) &&
		$single !== str_contains( $html, 'name="interest"' ), $single ? 'product form' : 'category form' );
}
function wc_get_products( $args ) {
	$GLOBALS['queries']++;
	return array( 42 );
}
function get_post_meta( $id, $key ) {
	return array( 'brand' => 'Kayo', 'model' => 'K1', 'year' => '2025' )[ $key ];
}
$queries = 0;
mvs_collect_selector_data();
mvs_collect_selector_data();
check_result( $queries === 1 && $mvs_years['Kayo|K1'][2025] === '2025', 'selector cache' );

define( 'OBJECT', 'OBJECT' );
function get_page_by_path( $slug ) { return $GLOBALS['pages'][ $slug ] ?? null; }
function get_permalink( $page ) { return '/?page_id=' . $page->ID; }
function home_url( $path ) { return $path; }
check_result( count( mvs_missing_pages() ) === 2 && mvs_info_url( 'contacts' ) === '/#mvs-contacts', 'fresh site' );
$pages['contacts'] = (object) array( 'ID' => 17, 'post_status' => 'publish' );
$pages['about'] = (object) array( 'ID' => 19, 'post_status' => 'draft' );
check_result( ! mvs_missing_pages() && mvs_info_url( 'contacts' ) === '/?page_id=17' && mvs_info_url( 'about' ) === '/#mvs-about', 'published and draft pages' );
