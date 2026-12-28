<?php
/**
 * Секция популярных товаров WooCommerce (4 карточки в ряд).
 */
?>
<section class="mvs-products">
	<div class="container">
		<h2 style="margin-top:0;">Популярные товары</h2>
		<p style="color:#6b7280; margin-top:0;">Товары WooCommerce с ценой и наличием.</p>
		<div class="mvs-grid" id="mvs-products-grid">
			<?php
			$products = wc_get_products( array( "limit" => 4, "orderby" => "date", "order" => "DESC" ) );
			if ( empty( $products ) ) {
				echo "<p style=\"grid-column:1/-1; color:#6b7280;\">Пока нет товаров в каталоге.</p>";
			} else {
				foreach ( $products as $product ) {
					echo "<div class=\"mvs-card\">";
					echo "<div class=\"mvs-card__img\" style=\"background:#f2f2f2; aspect-ratio:4/3; display:flex; align-items:center; justify-content:center; color:#9ca3af; font-size:0.9rem;\">";
					if ( has_post_thumbnail( $product->get_id() ) ) {
						echo get_the_post_thumbnail( $product->get_id(), "mvs-card", array( "style" => "width:100%; height:100%; object-fit:cover;" ) );
					} else {
						echo "Фото (заглушка)";
					}
					echo "</div>";
					echo "<div class=\"mvs-card__body\">";
					echo "<h3 class=\"mvs-card__title\">" . esc_html( $product->get_name() ) . "</h3>";
					echo "<p class=\"mvs-product__price\">" . wp_kses_post( $product->get_price_html() ) . "</p>";
					echo "<p class=\"mvs-card__meta\">" . esc_html( $product->get_stock_status() ) . "</p>";
					echo "<a href=\"" . esc_url( $product->get_permalink() ) . "\" class=\"mvs-btn mvs-btn--primary\" style=\"margin-top:8px;\">Подробнее</a>";
					echo "</div></div>";
				}
			}
			?>
		</div>
	</div>
</section>
