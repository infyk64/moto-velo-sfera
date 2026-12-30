<?php
if ( ! function_exists( 'wc_get_products' ) ) { return; }
/**
 * Каталог товаров (mvs-card, 4 колонки, без корзины).
 */
if ( have_posts() ) : ?>
	<div class="mvs-grid" id="mvs-catalog-grid">
		<?php while ( have_posts() ) : the_post();
			global $product;
			$product = wc_get_product( get_the_ID() );
					if ( ! $product ) { continue; }
			$price = $product->get_price();
			$show_price = ( $price !== "" && (float) $price > 0 );
		?>
			<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="mvs-card">
				<div class="mvs-card__img">
					<?php if ( has_post_thumbnail( $product->get_id() ) ) : ?>
						<?php echo wp_get_attachment_image( get_post_thumbnail_id( $product->get_id() ), "mvs-card", false, array( "style" => "width:100%; height:100%; object-fit:cover;", "alt" => esc_attr( get_post_meta( get_post_thumbnail_id( $product->get_id() ), "_wp_attachment_image_alt", true ) ?: $product->get_name() ) ) ); ?>
					<?php else : ?>
						Фото пока нет
					<?php endif; ?>
				</div>
				<div class="mvs-card__body">
					<h3 class="mvs-card__title"><?php echo esc_html( $product->get_name() ); ?></h3>
					<?php if ( $show_price ) : ?>
						<p class="mvs-product__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
					<?php else : ?>
								<p class="mvs-product__price">Цена по запросу</p>
							<?php endif; ?>
							<p class="mvs-card__meta"><?php echo esc_html( mvs_stock_label( $product ) ); ?></p>
					<p class="mvs-card__meta"><?php echo esc_html( wc_get_product_category_list( $product->get_id(), ", " ) ); ?></p>
					<span class="mvs-btn mvs-btn--primary">Подробнее</span>
				</div>
			</a>
		<?php endwhile; ?>
	</div>
	<?php woocommerce_pagination(); ?>
<?php else : ?>
	<p class="mvs-catalog__empty">Товаров пока нет.</p>
<?php endif; ?>
