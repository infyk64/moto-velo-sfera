<?php
/**
 * Блок функционального подбора техники.
 * Логика: марка -> фильтрация моделей -> модель -> год -> переход в каталог.
 * Данные берутся из WooCommerce (мета-поля brand/model/year), когда они появятся.
 */
?>
<section class="mvs-selector-block" style="padding:48px 0; background:#fff;">
	<div class="container">
		<h2 style="margin-top:0;">Подбор техники</h2>
		<p style="color:#6b7280; max-width:700px;">
			Выберите марку, модель и год — мы покажем подходящие товары в каталоге.
			Данные будут подтянуты из WooCommerce (мета-поля brand/model/year).
		</p>
		<form class="mvs-selector-form" id="mvs-selector-form" method="get" action="<?php echo esc_url( home_url( "/shop/" ) ); ?>">
			<div class="mvs-selector" style="margin-bottom:24px;">
				<div>
					<label for="brand">Марка</label>
					<select id="brand" name="brand" data-mvs-brand>
						<option value="">Выберите марку</option>
						<?php
						// Марки формируются из реальных товаров (meta brand), если они есть.
						$brands = array();
						$products = wc_get_products( array( "limit" => -1, "return" => "ids" ) );
						foreach ( $products as $pid ) {
							$brand = get_post_meta( $pid, "brand", true );
							if ( $brand ) { $brands[ $brand ] = $brand; }
						}
						if ( empty( $brands ) ) {
							echo "<option value=\"\">Данные товаров пока не загружены</option>";
						} else {
							foreach ( $brands as $b ) {
								echo "<option value=\"" . esc_attr( $b ) . "\">" . esc_html( $b ) . "</option>";
							}
						}
						?>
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
					<select id="year" name="year" data-mvs-year disabled>
						<option value="">Сначала выберите модель</option>
					</select>
				</div>
			</div>
			<button type="submit" class="mvs-btn mvs-btn--primary">Найти технику</button>
		</form>
	</div>
</section>
