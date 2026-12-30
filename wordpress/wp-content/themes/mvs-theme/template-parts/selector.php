<?php
global $mvs_brands;
if ( ! function_exists( 'wc_get_products' ) || empty( $mvs_brands ) ) {
	return;
}
?>
<section class="mvs-selector-block">
	<div class="container">
		<h2 class="mvs-selector__title">Подбор техники</h2>
		<p class="mvs-selector__desc">
			Выберите марку, модель и год — мы покажем подходящие товары в каталоге.
		</p>
		<form class="mvs-selector-form" id="mvs-selector-form" method="get" action="<?php echo esc_url( mvs_shop_url() ); ?>">
			<?php echo wc_query_string_form_fields( mvs_shop_url(), array(), '', true ); ?>
			<div class="mvs-selector" style="margin-bottom:24px;">
				<div>
					<label for="brand">Марка</label>
					<select id="brand" name="brand" data-mvs-brand>
						<option value="">Выберите марку</option>
						<?php foreach ( $mvs_brands as $brand ) : ?>
							<option value="<?php echo esc_attr( $brand ); ?>"><?php echo esc_html( $brand ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div>
					<label for="model">Модель</label>
					<select id="model" name="model" data-mvs-model disabled>
						<option value="">Сначала выберите марку</option>
					</select>
				</div>
				<div>
					<label for="year">Год выпуска</label>
					<select id="year" name="mvs_year" data-mvs-year disabled>
						<option value="">Сначала выберите модель</option>
					</select>
				</div>
			</div>
			<button type="submit" class="mvs-btn mvs-btn--primary">Найти технику</button>
		</form>
	</div>
</section>
