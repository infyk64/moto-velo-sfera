<?php
/**
 * Каталог товаров (mvs-card, 4 колонки, без корзины).
 */
$products = wc_get_products( array( "limit" => -1, "orderby" => "menu_order title", "order" => "ASC", "status" => "publish" ) );
if ( ! empty( $products ) ) : ?>
	<div class="mvs-grid" id="mvs-catalog-grid">
		<?php foreach ( $products as $product ) :
			$price = $product->get_price();
			$show_price = ( $price !== "" && (float) $price > 0 );
		?>
			<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="mvs-card" style="text-decoration:none; color:inherit;">
				<div class="mvs-card__img" style="background:#f2f2f2; aspect-ratio:4/3; display:flex; align-items:center; justify-content:center; color:#9ca3af; font-size:0.9rem;">
					<?php if ( has_post_thumbnail( $product->get_id() ) ) : ?>
						<?php echo wp_get_attachment_image( get_post_thumbnail_id( $product->get_id() ), "mvs-card", false, array( "style" => "width:100%; height:100%; object-fit:cover;" ) ); ?>
					<?php else : ?>
						Фото (заглушка)
					<?php endif; ?>
				</div>
				<div class="mvs-card__body">
					<h3 class="mvs-card__title"><?php echo esc_html( $product->get_name() ); ?></h3>
					<?php if ( $show_price ) : ?>
						<p class="mvs-product__price" style="margin:8px 0 0;"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
					<?php endif; ?>
					<p class="mvs-card__meta" style="margin-top:4px;"><?php echo esc_html( wc_get_product_category_list( $product->get_id(), ", " ) ); ?></p>
					<span class="mvs-btn mvs-btn--primary" style="margin-top:12px; display:inline-block; padding:8px 16px; font-size:0.9rem;">Подробнее</span>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
<?php else : ?>
	<p style="grid-column:1/-1; color:#6b7280;">Товаров пока нет.</p>
<?php endif; ?>
