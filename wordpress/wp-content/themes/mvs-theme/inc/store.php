<?php
defined( 'ABSPATH' ) || exit;

function mvs_store_fields() {
	return array(
		'phone' => array( 'Телефон', '+7 (8512) 70-15-00' ),
		'second' => array( 'Дополнительный телефон', '+7 (902) 955-15-00' ),
		'address' => array( 'Адрес', '414056, Астрахань, Ленинский район, ул. Татищева, 43Б, 1 этаж' ),
		'hours' => array( 'Режим работы', 'Пн–сб с 09:00 до 17:00, воскресенье — выходной' ),
		'email' => array( 'Email', '' ),
	);
}

function mvs_store_value( $key ) {
	return get_option( 'mvs_store_' . $key, mvs_store_fields()[ $key ][1] );
}

add_action( 'admin_init', function () {
	add_settings_section( 'mvs_store', 'Контакты магазина', '__return_false', 'general' );
	foreach ( mvs_store_fields() as $key => $field ) {
		$id = 'mvs_store_' . $key;
		register_setting( 'general', $id, array(
			'sanitize_callback' => 'email' === $key ? 'sanitize_email' : 'sanitize_text_field',
		) );
		add_settings_field( $id, $field[0], function () use ( $key, $id ) {
			printf( '<input class="regular-text" name="%1$s" id="%1$s" value="%2$s">',
				esc_attr( $id ), esc_attr( mvs_store_value( $key ) ) );
		}, 'general', 'mvs_store', array( 'label_for' => $id ) );
	}
} );

function mvs_phone_link( $key = 'phone' ) {
	$phone = mvs_store_value( $key );
	if ( $phone ) {
		printf( '<a href="tel:%s">%s</a>', esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ), esc_html( $phone ) );
	}
}

function mvs_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/#mvs-form' );
}

function mvs_stock_label( $product ) {
	if ( $product->get_meta("mvs_stock_unconfirmed") || ($product->is_type("variation") && get_post_meta($product->get_parent_id(),"mvs_stock_unconfirmed",true)) ) { return "Уточнить наличие"; }
	$labels = array( 'instock' => 'В наличии', 'outofstock' => 'Нет в наличии', 'onbackorder' => 'Под заказ' );
	return $labels[ $product->get_stock_status() ] ?? 'Уточнить наличие';
}

add_action( 'admin_notices', function () {
	if ( ! function_exists( 'wc_get_products' ) && current_user_can( 'activate_plugins' ) ) {
		echo '<div class="notice notice-warning"><p>Для показа каталога и подбора техники активируйте WooCommerce.</p></div>';
	}
} );
