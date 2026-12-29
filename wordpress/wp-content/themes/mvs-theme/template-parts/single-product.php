<?php
/**
 * Шаблон страницы товара (WooCommerce).
 * Название, галерея, цена, наличие, описание, характеристики, кнопка обращения.
 */
?>

<main id="primary" class="site-main mvs-single-product">
	<div class="container">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php global $product; ?>
			<?php if ( ! $product ) { $product = wc_get_product( get_the_ID() ); } ?>
			<?php if ( ! $product ) { wp_die( __( 'Товар не найден', 'mvs-theme' ) ); } ?>

			<?php
			// Простые хлебные крошки (не зависят от WooCommerce)
			$current_cat = '';
			$current_cat_link = '';
			$cats = get_the_terms( get_the_ID(), 'product_cat' );
			if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
				$cats = array_values( $cats );
				$current_cat = $cats[0]->name;
				$term_link = get_term_link( $cats[0] );
				if ( ! is_wp_error( $term_link ) ) {
					$current_cat_link = $term_link;
				}
			}
			// Статус наличия в нормальном виде
			$stock_status = $product->get_stock_status();
			$stock_label = 'Под заказ';
			if ( $stock_status === 'instock' ) {
				$stock_label = 'В наличии';
			} elseif ( $stock_status === 'outofstock' ) {
				$stock_label = 'Нет в наличии';
			}
			// Данные галереи
			$featured_image_id = get_post_thumbnail_id();
			$attachment_ids  = $product->get_gallery_image_ids();
			?>

			<nav class="mvs-single-product__breadcrumbs" aria-label="Навигация">
				<ol class="mvs-breadcrumbs">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Главная</a></li>
					<li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Каталог</a></li>
					<?php if ( $current_cat ) : ?>
						<li><a href="<?php echo esc_url( $current_cat_link ); ?>"><?php echo esc_html( $current_cat ); ?></a></li>
					<?php endif; ?>
					<li><?php the_title(); ?></li>
				</ol>
			</nav>

			<div class="mvs-single-product__grid">
				<!-- Галерея -->
				<div class="mvs-single-product__gallery-wrap">
					<div class="mvs-single-product__gallery">
						<?php
						// Основное изображение
						if ( $featured_image_id ) : ?>
							<div class="mvs-single-product__gallery__main">
								<figure class="mvs-product-gallery__wrapper">
									<div class="mvs-product-gallery__image">
										<a href="<?php echo esc_url( wp_get_attachment_image_url( $featured_image_id, 'full' ) ); ?>" class="mvs-product-gallery__zoom" aria-label="Увеличить фото">
											<?php echo wp_get_attachment_image( $featured_image_id, 'mvs-single-product', false, array( 'class' => 'mvs-product-gallery__image' ) ); ?>
										</a>
									</div>
								</figure>
							</div>
						<?php else : ?>
							<span class="mvs-single-product__gallery-placeholder">Фотография товара (заглушка)</span>
						<?php endif; ?>

						<?php if ( ! empty( $attachment_ids ) ) : ?>
							<div class="mvs-single-product__gallery__thumbnails">
								<?php $first = true; foreach ( $attachment_ids as $attachment_id ) : ?>
									<div class="mvs-single-product__gallery__thumbnail<?php echo ( $attachment_id === $featured_image_id || $first ) ? ' mvs-active' : ''; ?>" data-image-id="<?php echo esc_attr( $attachment_id ); ?>">
									<?php $first = false; ?>
										<img src="<?php echo esc_url( wp_get_attachment_image_url( $attachment_id, 'thumbnail' ) ); ?>" alt="<?php echo esc_attr( get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ); ?>" data-full="<?php echo esc_url( wp_get_attachment_image_url( $attachment_id, 'full' ) ); ?>" data-mvs-single="<?php echo esc_url( wp_get_attachment_image_url( $attachment_id, 'mvs-single-product' ) ); ?>">
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- Информация -->
				<div class="mvs-single-product__info">
					<h1 class="mvs-single-product__title"><?php the_title(); ?></h1>
					<?php if ( (float) $product->get_price() > 0 ) : ?>
						<p class="mvs-product__price mvs-single-product__price">
							<?php echo wp_kses_post( $product->get_price_html() ); ?>
						</p>
					<?php else : ?>
						<p class="mvs-single-product__status">Цена по запросу</p>
					<?php endif; ?>
					<p class="mvs-single-product__status">
						Статус наличия: <?php echo esc_html( $stock_label ); ?>
					</p>
					<div class="mvs-single-product__attrs-wrap">
						<?php
						$attrs = array(
							"Производитель" => get_post_meta( get_the_ID(), "brand", true ),
							"Модель" => get_post_meta( get_the_ID(), "model", true ),
							"Объём двигателя" => get_post_meta( get_the_ID(), "engine_volume", true ),
							"Тип двигателя" => get_post_meta( get_the_ID(), "engine_type", true ),
							"Трансмиссия" => get_post_meta( get_the_ID(), "transmission", true ),
							"Количество передач" => get_post_meta( get_the_ID(), "gears", true ),
							"Охлаждение" => get_post_meta( get_the_ID(), "cooling", true ),
							"Тип запуска" => get_post_meta( get_the_ID(), "starter", true ),
							"Год выпуска" => get_post_meta( get_the_ID(), "year", true ),
						);
						$has_attrs = false;
						foreach ( $attrs as $val ) { if ( $val ) { $has_attrs = true; break; } }
						// Дополнительные характеристики
						$extra_attrs = get_post_meta( get_the_ID(), "mvs_extra_attrs", true );
						if ( ! is_array( $extra_attrs ) ) { $extra_attrs = array(); }
						$has_extra = false;
						foreach ( $extra_attrs as $ea ) {
							if ( ! empty( $ea["name"] ) && ! empty( $ea["value"] ) ) { $has_extra = true; break; }
						}
						if ( $has_attrs || $has_extra ) {
							echo "<h3>Технические характеристики</h3><ul class=\"mvs-single-product__attrs\">";
							foreach ( $attrs as $label => $val ) {
								if ( $val ) {
									echo "<li class=\"mvs-single-product__attr\"><strong>" . esc_html( $label ) . ":</strong> " . esc_html( $val ) . "</li>";
								}
							}
							foreach ( $extra_attrs as $ea ) {
								if ( ! empty( $ea["name"] ) && ! empty( $ea["value"] ) ) {
									echo "<li class=\"mvs-single-product__attr\"><strong>" . esc_html( $ea["name"] ) . ":</strong> " . esc_html( $ea["value"] ) . "</li>";
								}
							}
							echo "</ul>";
						} else {
							echo "<p class=\"mvs-single-product__status\">Характеристики будут добавлены позднее.</p>";
						}
						?>
					</div>
					<a href="#mvs-form" class="mvs-btn mvs-btn--primary mvs-single-product__btn" data-mvs-product="<?php echo esc_js( $product->get_name() ); ?>">Обратиться по поводу товара</a>
				</div>
			</div>

			<div class="mvs-single-product__description-wrap">
				<h2>Описание</h2>
				<?php the_content(); ?>
				<?php if ( ! get_the_content() ) : ?>
					<p class="mvs-single-product__status">Описание будет добавлено позднее.</p>
				<?php endif; ?>
			</div>

		<?php endwhile; ?>
	</div>
</main>

<!-- Lightbox для увеличения изображения -->
<div class="mvs-product-lightbox" id="mvs-product-lightbox" aria-hidden="true">
	<button class="mvs-product-lightbox__close" aria-label="Закрыть">×</button>
	<div class="mvs-product-lightbox__image-wrap">
		<img class="mvs-product-lightbox__image" src="" alt="">
	</div>
</div>

<?php get_template_part( "template-parts/form" ); ?>
