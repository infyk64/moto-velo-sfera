<?php
/**
 * Функции темы mvs-theme.
 */

if ( ! defined( "ABSPATH" ) ) {
	exit;
}

/**
 * Данные подбора техники (кэшируются глобально после загрузки WooCommerce).
 */
$mvs_brands  = array();
$mvs_models  = array();
$mvs_years   = array();

function mvs_collect_selector_data() {
	global $mvs_brands, $mvs_models, $mvs_years;
	if ( ! function_exists( "wc_get_products" ) ) {
		return;
	}
	$products = wc_get_products( array( "limit" => -1, "return" => "ids" ) );
	foreach ( $products as $pid ) {
		$brand  = get_post_meta( $pid, "brand",  true );
		$model  = get_post_meta( $pid, "model",  true );
		$year   = get_post_meta( $pid, "year",   true );
		if ( $brand ) { $mvs_brands[ $brand ] = $brand; }
		if ( $brand && $model ) {
			$mvs_models[ $brand ][ $model ] = $model;
		}
		if ( $brand && $model && $year ) {
			$key = $brand . "|" . $model;
			$mvs_years[ $key ][ $year ] = (string) $year;
		}
	}
}
add_action( "init", "mvs_collect_selector_data" );

/**
 * Поддержка темы.
 */
function mvs_theme_setup() {
	add_theme_support( "title-tag" );
	add_theme_support( "post-thumbnails" );
	add_theme_support( "html5", array( "search-form", "gallery", "caption", "style", "script" ) );
	add_theme_support( "responsive-embeds" );
	add_theme_support( "editor-styles" );
	add_theme_support( "woocommerce" );

	register_nav_menus( array(
		"primary" => __( "Основное меню", "mvs-theme" ),
		"footer"  => __( "Меню подвала", "mvs-theme" ),
	) );

	add_image_size( "mvs-card", 600, 450, true );
	add_image_size( "mvs-single-product", 800, 800, false );
}
add_action( "after_setup_theme", "mvs_theme_setup" );

/**
 * Регистрация стилей и скриптов.
 */
function mvs_theme_enqueue() {
	global $mvs_brands, $mvs_models, $mvs_years;

	wp_enqueue_style(
		"mvs-theme",
		get_template_directory_uri() . "/style.css",
		array(),
		"1.0.0"
	);

	wp_enqueue_script(
		"mvs-selector",
		get_template_directory_uri() . "/assets/js/selector.js",
		array( "jquery" ),
		"1.0.0",
		true
	);

	wp_localize_script(
		"mvs-selector",
		"mvsData",
		array(
			"brands" => array_values( $mvs_brands ),
			"models" => array_map( "array_values", $mvs_models ),
			"years"  => $mvs_years,
		)
	);
}
add_action( "wp_enqueue_scripts", "mvs_theme_enqueue" );

define( "MVS_THEME_VERSION", "1.0.0" );

/* ============================================
   Мета-бокс технических характеристик товара
   ============================================ */

define( "MVS_META_PREFIX", "mvs_" );

// Список стандартных характеристик: meta_key => метка
$mvs_standard_attrs = array(
	"brand"        => "Производитель",
	"model"        => "Модель",
	"engine_volume"=> "Объём двигателя (см³)",
	"engine_type"  => "Тип двигателя",
	"transmission" => "Трансмиссия",
	"gears"        => "Количество передач",
	"cooling"      => "Система охлаждения",
	"starter"      => "Тип запуска",
	"year"         => "Год выпуска",
);

/**
 * Регистрация мета-бокса на странице редактирования товара.
 */
function mvs_add_product_meta_box() {
	add_meta_box(
		"mvs_product_attributes",
		__( "Технические характеристики", "mvs-theme" ),
		"mvs_render_product_meta_box",
		"product",
		"side",
		"default"
	);
}
add_action( "add_meta_boxes", "mvs_add_product_meta_box" );

/**
 * Рендеринг формы мета-бокса.
 */
function mvs_render_product_meta_box( $post ) {
	wp_nonce_field( "mvs_save_product_attributes", "mvs_attr_nonce" );

	global $mvs_standard_attrs;

	// Стандартные характеристики
	echo "<table class=\"form-table mvs-attrs-table\">";
	foreach ( $mvs_standard_attrs as $meta_key => $label ) {
		$value = get_post_meta( $post->ID, $meta_key, true );
		echo "<tr>";
		echo "<th><label for=\"mvs_attr_{$meta_key}\">" . esc_html( $label ) . "</label></th>";
		echo "<td>";
		echo "<input type=\"text\" id=\"mvs_attr_{$meta_key}\" name=\"mvs_attr[{$meta_key}]\" value=\"" . esc_attr( $value ) . "\" class=\"regular-text\" />";
		echo "</td>";
		echo "</tr>";
	}
	echo "</table>";

	// Дополнительные характеристики (пары название—значение)
	$extra_attrs = get_post_meta( $post->ID, "mvs_extra_attrs", true );
	if ( ! is_array( $extra_attrs ) ) {
		$extra_attrs = array();
	}
	?>
	<h3><?php esc_html_e( "Дополнительные характеристики", "mvs-theme" ); ?></h3>
	<p><?php esc_html_e( "Добавьте произвольные пары \"Название — значение\".", "mvs-theme" ); ?></p>
	<table class="form-table mvs-extra-attrs-table" id="mvs-extra-attrs-table">
		<thead>
			<tr>
				<th><?php esc_html_e( "Название", "mvs-theme" ); ?></th>
				<th><?php esc_html_e( "Значение", "mvs-theme" ); ?></th>
				<th class="mvs-extra-remove-col"><?php esc_html_e( "Удалить", "mvs-theme" ); ?></th>
			</tr>
		</thead>
		<tbody id="mvs-extra-attrs-tbody">
			<?php
			$i = 0;
			foreach ( $extra_attrs as $attr ) {
				$name  = isset( $attr["name"] )  ? $attr["name"]  : "";
				$value = isset( $attr["value"] ) ? $attr["value"] : "";
				?>
				<tr class="mvs-extra-attr-row" data-index="<?php echo intval( $i ); ?>">
					<td><input type="text" name="mvs_extra_attrs[<?php echo intval( $i ); ?>][name]" value="<?php echo esc_attr( $name ); ?>" class="regular-text" placeholder="<?php esc_attr_e( "Название", "mvs-theme" ); ?>" /></td>
					<td><input type="text" name="mvs_extra_attrs[<?php echo intval( $i ); ?>][value]" value="<?php echo esc_attr( $value ); ?>" class="regular-text" placeholder="<?php esc_attr_e( "Значение", "mvs-theme" ); ?>" /></td>
					<td class="mvs-extra-remove-col"><button type="button" class="button mvs-remove-extra-attr"><?php esc_html_e( "Удалить", "mvs-theme" ); ?></button></td>
				</tr>
				<?php
				$i++;
			}
			?>
		</tbody>
	</table>
	<button type="button" class="button button-primary" id="mvs-add-extra-attr"><?php esc_html_e( "Добавить характеристику", "mvs-theme" ); ?></button>
	<template id="mvs-extra-attr-template">
		<tr class="mvs-extra-attr-row" data-index="__INDEX__">
			<td><input type="text" name="mvs_extra_attrs[__INDEX__][name]" value="" class="regular-text" placeholder="<?php esc_attr_e( "Название", "mvs-theme" ); ?>" /></td>
			<td><input type="text" name="mvs_extra_attrs[__INDEX__][value]" value="" class="regular-text" placeholder="<?php esc_attr_e( "Значение", "mvs-theme" ); ?>" /></td>
			<td class="mvs-extra-remove-col"><button type="button" class="button mvs-remove-extra-attr"><?php esc_html_e( "Удалить", "mvs-theme" ); ?></button></td>
		</tr>
	</template>
	<?php
}

/**
 * Сохранение мета-полей товара.
 */
function mvs_save_product_attributes( $post_id ) {
	// Проверка автосохранения
	if ( defined( "DOING_AUTOSAVE" ) && DOING_AUTOSAVE ) {
		return;
	}

	// Проверка nonce
	if ( ! isset( $_POST["mvs_attr_nonce"] ) || ! wp_verify_nonce( $_POST["mvs_attr_nonce"], "mvs_save_product_attributes" ) ) {
		return;
	}

	// Проверка прав
	if ( ! current_user_can( "edit_post", $post_id ) ) {
		return;
	}

	// Проверка типа записи
	if ( "product" !== get_post_type( $post_id ) ) {
		return;
	}

	global $mvs_standard_attrs;

	// Сохранение стандартных характеристик
	foreach ( $mvs_standard_attrs as $meta_key => $label ) {
		$value = "";
		if ( isset( $_POST["mvs_attr"][ $meta_key ] ) ) {
			$value = sanitize_text_field( wp_unslash( $_POST["mvs_attr"][ $meta_key ] ) );
		}

		if ( "" === $value ) {
			delete_post_meta( $post_id, $meta_key );
		} else {
			update_post_meta( $post_id, $meta_key, $value );
		}
	}

	// Сохранение дополнительных характеристик
	$extra_attrs = array();
	if ( isset( $_POST["mvs_extra_attrs"] ) && is_array( $_POST["mvs_extra_attrs"] ) ) {
		foreach ( $_POST["mvs_extra_attrs"] as $attr ) {
			$name  = isset( $attr["name"] )  ? sanitize_text_field( wp_unslash( $attr["name"] ) )  : "";
			$value = isset( $attr["value"] ) ? sanitize_text_field( wp_unslash( $attr["value"] ) ) : "";
			if ( "" !== $name && "" !== $value ) {
				$extra_attrs[] = array( "name" => $name, "value" => $value );
			}
		}
	}

	if ( empty( $extra_attrs ) ) {
		delete_post_meta( $post_id, "mvs_extra_attrs" );
	} else {
		update_post_meta( $post_id, "mvs_extra_attrs", $extra_attrs );
	}
}
add_action( "save_post_product", "mvs_save_product_attributes" );

/**
 * Стили для мета-бокса в админке.
 */
function mvs_admin_meta_box_styles() {
	$screen = get_current_screen();
	if ( ! $screen || "product" !== $screen->id ) {
		return;
	}
	?>
	<style>
		.mvs-attrs-table td input.regular-text { max-width: 100%; }
		.mvs-extra-attrs-table { width: 100%; border-collapse: collapse; margin-top: 12px; }
		.mvs-extra-attrs-table th,
		.mvs-extra-attrs-table td { border: 1px solid #dcdde1; padding: 6px 8px; text-align: left; }
		.mvs-extra-attrs-table th { background: #f1f2f3; font-weight: 600; }
		.mvs-extra-attrs-table td input.regular-text { width: 100%; box-sizing: border-box; }
		.mvs-extra-remove-col { width: 70px; text-align: center; }
		.mvs-extra-remove-col .button { font-size: 11px; padding: 4px 8px; }
		#mvs-add-extra-attr { margin-top: 10px; }
		.mvs-extra-attr-row td input { margin: 0; }
	</style>
	<?php
}
add_action( "admin_head", "mvs_admin_meta_box_styles" );

/**
 * JS для динамического добавления/удаления дополнительных характеристик.
 */
function mvs_admin_meta_box_script() {
	$screen = get_current_screen();
	if ( ! $screen || "product" !== $screen->id ) {
		return;
	}
	?>
	<script>
	(function(){
		var tpl = document.getElementById( "mvs-extra-attr-template" );
		var tbody = document.getElementById( "mvs-extra-attrs-tbody" );
		var addBtn = document.getElementById( "mvs-add-extra-attr" );
		if ( !tpl || !tbody || !addBtn ) return;

		var nextIndex = tbody.querySelectorAll( ".mvs-extra-attr-row" ).length;

		addBtn.addEventListener( "click", function( e ) {
			e.preventDefault();
			var index = nextIndex++;
			var html = tpl.innerHTML.replace( /__INDEX__/g, index );
			var tr = document.createElement( "tr" );
			tr.innerHTML = html;
			tr.className = "mvs-extra-attr-row";
			tr.setAttribute( "data-index", index );
			tbody.appendChild( tr );
			bindRemove( tr.querySelector( ".mvs-remove-extra-attr" ) );
		});

		function bindRemove( btn ) {
			btn.addEventListener( "click", function( e ) {
				e.preventDefault();
				var row = btn.closest( ".mvs-extra-attr-row" );
				if ( row ) row.remove();
			});
		}

		tbody.querySelectorAll( ".mvs-remove-extra-attr" ).forEach( bindRemove );
	})();
	</script>
	<?php
}
add_action( "admin_footer", "mvs_admin_meta_box_script" );
