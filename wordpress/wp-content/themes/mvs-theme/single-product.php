<?php
if ( ! function_exists( 'wc_get_products' ) ) { return; }
/**
 * Шаблон страницы товара (WooCommerce).
 * Гарантирует доступность $product и выводит 404, если товара нет.
 * Подключает общую шапку и подвал темы.
 */
global $product;
if ( ! $product ) {
    $product = wc_get_product( get_the_ID() );
}
if ( ! $product ) {
    wp_die( __( "Товар не найден", "mvs-theme" ) );
}

get_header();

get_template_part( "template-parts/single-product" );

get_footer();

