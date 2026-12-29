<?php
/**
 * Шаблон каталога (архив товаров WooCommerce).
 * Карточки в стиле mvs-card, 4 колонки, без корзины.
 */
get_header(); ?>

<main id="primary" class="site-main">
	<div class="container">
		<h1 class="mvs-catalog__title">Каталог</h1>
		<p class="mvs-catalog__desc">Все товары магазина. Выберите категорию или перейдите в карточку.</p>

		<div class="mvs-grid" id="mvs-catalog-grid">
			<?php
			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();
					global $product;
					if ( ! $product ) { $product = wc_get_product( get_the_ID() ); }
					$price = $product->get_price();
					$show_price = ( $price !== "" && (float) $price > 0 );
					?>
					<a href="<?php echo esc_url( get_permalink() ); ?>" class="mvs-card">
						<div class="mvs-card__img">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( "mvs-card", array( "style" => "width:100%; height:100%; object-fit:cover;", "alt" => esc_attr( get_post_meta( get_post_thumbnail_id(), "_wp_attachment_image_alt", true ) ?: the_title_attribute( array( "echo" => false ) ) ) ) ); ?>
							<?php else : ?>
								Фото (заглушка)
							<?php endif; ?>
						</div>
						<div class="mvs-card__body">
							<h3 class="mvs-card__title"><?php the_title(); ?></h3>
							<?php if ( $show_price ) : ?>
								<p class="mvs-product__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
							<?php endif; ?>
							<p class="mvs-card__meta"><?php echo wp_kses_post( wc_get_product_category_list( get_the_ID(), ", " ) ); ?></p>
							<span class="mvs-btn mvs-btn--primary">Подробнее</span>
						</div>
					</a>
					<?php
				endwhile;
			else :
				echo "<p style=\"grid-column:1/-1; color:#6b7280;\">Товаров пока нет.</p>";
			endif;
			?>
		</div>

		<?php woocommerce_pagination(); ?>
	</div>
</main>

<?php get_footer(); ?>
