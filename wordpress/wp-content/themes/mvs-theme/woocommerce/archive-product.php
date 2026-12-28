<?php
/**
 * Шаблон каталога (архив товаров WooCommerce).
 * Карточки в стиле mvs-card, 4 колонки, без корзины.
 */
get_header(); ?>

<main id="primary" class="site-main" style="padding:64px 0;">
	<div class="container">
		<h1 style="margin-top:0;">Каталог</h1>
		<p style="color:#6b7280; margin-bottom:32px;">Все товары магазина. Выберите категорию или перейдите в карточку.</p>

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
					<a href="<?php echo esc_url( get_permalink() ); ?>" class="mvs-card" style="text-decoration:none; color:inherit;">
						<div class="mvs-card__img" style="background:#f2f2f2; aspect-ratio:4/3; display:flex; align-items:center; justify-content:center; color:#9ca3af; font-size:0.9rem;">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( "mvs-card", array( "style" => "width:100%; height:100%; object-fit:cover;" ) ); ?>
							<?php else : ?>
								Фото (заглушка)
							<?php endif; ?>
						</div>
						<div class="mvs-card__body">
							<h3 class="mvs-card__title"><?php the_title(); ?></h3>
							<?php if ( $show_price ) : ?>
								<p class="mvs-product__price" style="margin:8px 0 0;"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
							<?php endif; ?>
							<p class="mvs-card__meta" style="margin-top:4px;"><?php echo wp_kses_post( wc_get_product_category_list( get_the_ID(), ", " ) ); ?></p>
							<span class="mvs-btn mvs-btn--primary" style="margin-top:12px; display:inline-block; padding:8px 16px; font-size:0.9rem;">Подробнее</span>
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
