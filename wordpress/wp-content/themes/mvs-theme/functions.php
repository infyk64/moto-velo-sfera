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
require_once __DIR__ . '/inc/store.php';
require_once __DIR__ . '/inc/pages.php';
$mvs_brands  = array();
$mvs_models  = array();
$mvs_years   = array();

function mvs_collect_selector_data() {
	global $mvs_brands, $mvs_models, $mvs_years;

	$cached = get_transient( "mvs_selector_v2" );
	if ( is_array( $cached ) ) {
		$mvs_brands = isset( $cached["brands"] ) ? $cached["brands"] : array();
		$mvs_models = isset( $cached["models"] ) ? $cached["models"] : array();
		$mvs_years  = isset( $cached["years"] )  ? $cached["years"]  : array();
		return;
	}

	if ( ! function_exists( "wc_get_products" ) ) {
		return;
	}
	$products = wc_get_products( array( "limit" => -1, "status" => "publish", "visibility" => "catalog", "return" => "ids" ) );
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

	set_transient( "mvs_selector_v2", array(
		"brands" => $mvs_brands,
		"models" => $mvs_models,
		"years"  => $mvs_years,
	), HOUR_IN_SECONDS );
}


function mvs_filter_catalog_by_selector( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( ! $query->is_post_type_archive( "product" ) && ! $query->is_tax( "product_cat" ) && ! $query->is_tax( "product_tag" ) ) {
		return;
	}

	$meta_query = array( "relation" => "AND" );

	if ( ! empty( $_GET["brand"] ) ) {
		$meta_query[] = array(
			"key"     => "brand",
			"value"   => sanitize_text_field( wp_unslash( $_GET["brand"] ) ),
			"compare" => "=",
		);
	}
	if ( ! empty( $_GET["model"] ) ) {
		$meta_query[] = array(
			"key"     => "model",
			"value"   => sanitize_text_field( wp_unslash( $_GET["model"] ) ),
			"compare" => "=",
		);
	}
	if ( ! empty( $_GET["mvs_year"] ) ) {
		$meta_query[] = array(
			"key"     => "year",
			"value"   => sanitize_text_field( wp_unslash( $_GET["mvs_year"] ) ),
			"compare" => "=",
		);
	}

	if ( count( $meta_query ) > 1 ) {
		$existing = $query->get( "meta_query" );
		if ( $existing ) {
			$meta_query[] = $existing;
		}
		$query->set( "meta_query", $meta_query );
	}
}
add_action( "pre_get_posts", "mvs_filter_catalog_by_selector" );

function mvs_invalidate_selector_cache( $post_id ) {
	if ( defined( "DOING_AUTOSAVE" ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( get_post_type( $post_id ) !== "product" ) {
		return;
	}
	delete_transient( "mvs_selector_v2" );
}
add_action( "save_post_product", "mvs_invalidate_selector_cache", 99 );
add_action( "before_delete_post", "mvs_invalidate_selector_cache" );
add_action( "woocommerce_update_product", "mvs_invalidate_selector_cache" );
add_action( "woocommerce_new_product", "mvs_invalidate_selector_cache" );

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
		"1.2.2"
	);

	wp_enqueue_script(
		"mvs-selector",
		get_template_directory_uri() . "/assets/js/selector.js",
		array(),
		"1.2.2",
		true
	);

	if ( ! is_front_page() || ! function_exists( 'wc_get_products' ) ) {
		return;
	}
	mvs_collect_selector_data();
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

define( "MVS_THEME_VERSION", "1.2.2" );

/* ============================================
   Мета-бокс технических характеристик товара
   ============================================ */

/**
 * Регистрация типа записи "Заявка" для хранения заявок.
 */
function mvs_register_lead_cpt() {
	register_post_type( "mvs_lead", array(
		"labels" => array(
			"name"          => "Заявки",
			"singular_name" => "Заявка",
		),
		"public"        => false,
		"show_ui"       => true,
		"show_in_menu"  => true,
		"supports"      => array( "title", "editor" ),
		"menu_icon"     => "dashicons-email",
		"capability_type" => "post",
	) );
}
add_action( "init", "mvs_register_lead_cpt" );

/**
 * Проверяет данные формы заявки.
 *
 * @param array $values Нормализованные значения формы.
 * @return array Массив ошибок по полям.
 */
function mvs_lead_categories() {
	return array( 'Мопеды', 'Дорожные мотоциклы', 'Эндуро', 'Питбайки', 'Скутеры', 'Электроскутеры' );
}

function mvs_validate_lead( $values ) {
	$errors = array();
	$name = isset( $values["name"] ) ? trim( $values["name"] ) : "";
	$phone = isset( $values["phone"] ) ? trim( $values["phone"] ) : "";
	$interest = isset( $values["interest"] ) ? $values["interest"] : "";
	$comment = isset( $values["comment"] ) ? $values["comment"] : "";

	preg_match_all( "/./us", $name, $name_chars );
	$name_length = count( $name_chars[0] );
	if ( "" === $name ) {
		$errors["name"] = "Укажите имя.";
	} elseif ( $name_length < 2 || $name_length > 50 || ! preg_match( "/^[\p{L}\s'-]+$/u", $name ) ) {
		$errors["name"] = "Имя должно содержать от 2 до 50 символов: только буквы, пробелы, дефис или апостроф.";
	}

	$phone_digits = preg_replace( "/\D+/", "", $phone );
	$phone_length = strlen( $phone_digits );
	if ( "" === $phone ) {
		$errors["phone"] = "Укажите телефон.";
	} elseif ( $phone_length < 7 || $phone_length > 15 || ! preg_match( "/^[+0-9() .-]+$/", $phone ) ) {
		$errors["phone"] = "Телефон должен содержать от 7 до 15 цифр.";
	}

	if ( empty( $values['product_id'] ) && ! in_array( $interest, mvs_lead_categories(), true ) ) {
		$errors["interest"] = "Выберите категорию техники из списка.";
	}

	preg_match_all( "/./us", $comment, $comment_chars );
	if ( count( $comment_chars[0] ) > 1000 ) {
		$errors["comment"] = "Комментарий не должен превышать 1000 символов.";
	}

	return $errors;
}

/**
 * Серверная обработка формы заявки (хранение в БД).
 */
function mvs_handle_lead_form() {
	$referer = remove_query_arg( array( 'mvs_lead', 'mvs_lead_token' ), wp_get_referer() ?: home_url() );

	if ( ! isset( $_POST["mvs_lead_nonce"] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST["mvs_lead_nonce"] ) ), "mvs_submit_lead" ) ) {
		wp_safe_redirect( add_query_arg( "mvs_lead", "error", $referer ) . '#mvs-form' );
		exit;
	}

	// Honeypot: если скрытое поле заполнено — это бот, отбрасываем заявку молча.
	if ( isset( $_POST["mvs_honeypot"] ) && "" !== sanitize_text_field( wp_unslash( $_POST["mvs_honeypot"] ) ) ) {
		wp_safe_redirect( add_query_arg( "mvs_lead", "success", $referer ) . '#mvs-form' );
		exit;
	}

	// Rate limiting: не чаще 1 заявки в 60 секунд с одного IP.
	$ip   = isset( $_SERVER["REMOTE_ADDR"] ) ? sanitize_text_field( wp_unslash( $_SERVER["REMOTE_ADDR"] ) ) : "unknown";
	$key  = "mvs_lead_rate_" . md5( $ip );
	$last = (int) get_transient( $key );
	$now  = time();
	$attempt_key = $key . '_attempts';
	$attempts = (int) get_transient( $attempt_key );
	if ( $attempts >= 12 ) {
		wp_safe_redirect( add_query_arg( 'mvs_lead', 'busy', $referer ) . '#mvs-form' );
		exit;
	}
	set_transient( $attempt_key, $attempts + 1, MINUTE_IN_SECONDS );

	$name     = isset( $_POST["name"] ) && is_string( $_POST["name"] ) ? sanitize_text_field( wp_unslash( $_POST["name"] ) ) : "";
	$phone    = isset( $_POST["phone"] ) && is_string( $_POST["phone"] ) ? sanitize_text_field( wp_unslash( $_POST["phone"] ) ) : "";
	$interest = isset( $_POST["interest"] ) && is_string( $_POST["interest"] ) ? sanitize_text_field( wp_unslash( $_POST["interest"] ) ) : "";
	$comment  = isset( $_POST["comment"] ) && is_string( $_POST["comment"] ) ? sanitize_textarea_field( wp_unslash( $_POST["comment"] ) ) : "";

	$values = array(
		"name"     => $name,
		"phone"    => $phone,
		"interest" => $interest,
		"comment"  => $comment,
	);
	$product_id = filter_var( $_POST['product_id'] ?? 0, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
	$product = $product_id && function_exists( 'wc_get_product' ) ? wc_get_product( $product_id ) : false;
	$product_url = '';
	if ( $product && 'publish' === $product->get_status() ) {
		$values['product_id'] = $product_id;
		$interest = $values['interest'] = $product->get_name();
		$product_url = $product->get_permalink();
	}
	$errors = mvs_validate_lead( $values );
	$variation_id = (int)($_POST['variation_id'] ?? 0);
	if ($variation_id || ($product && method_exists($product,'is_type') && $product->is_type('variable'))) {
		$v = $variation_id && $product ? wc_get_product($variation_id) : false;
		if (!$v || !$v->is_type('variation') || $v->get_parent_id() !== $product_id || $v->get_status() !== 'publish') {
			$errors['form']='Выберите доступную расцветку в карточке товара.';
		} else {
			$interest .= ' — ' . mvs_variant_label($v);
			$values['variation_id']=$variation_id;
			$product_url=$v->get_permalink();
		}
	}
	if ( isset( $_POST['product_id'] ) && ! $product_url ) {
		$errors['form'] = 'Товар недоступен. Обновите страницу или свяжитесь с магазином по телефону.';
	}
	if ( $last && $now - $last < MINUTE_IN_SECONDS ) {
		$errors['form'] = 'Заявка уже принята. Для новой заявки подождите минуту.';
	}

	if ( ! empty( $errors ) ) {
		$token = strtolower( wp_generate_password( 32, false, false ) );
		set_transient(
			"mvs_lead_form_" . $token,
			array(
				"errors" => $errors,
				"values" => $values,
			),
			5 * MINUTE_IN_SECONDS
		);
		$redirect_url = add_query_arg(
			array(
				"mvs_lead"       => "error",
				"mvs_lead_token" => $token,
			),
			$referer
		);
		wp_safe_redirect( $redirect_url . '#mvs-form' );
		exit;
	}

	$lead_id = wp_insert_post( array(
		"post_type"    => "mvs_lead",
		"post_title"   => $name . " — " . $phone,
		"post_content" => "Имя: " . $name . "\nТелефон: " . $phone . "\nИнтерес: " . $interest . ( $product_url ? "\nТовар #" . $product_id . " " . $product_url : "" ) . "\nКомментарий: " . $comment,
		"post_status"  => "publish",
	) );

	if ( $lead_id && ! is_wp_error( $lead_id ) ) {
		set_transient( $key, time(), MINUTE_IN_SECONDS );
		if ( $product_url ) {
			if ($variation_id) update_post_meta($lead_id,'mvs_variation_id',$variation_id);
			update_post_meta( $lead_id, 'mvs_lead_product_id', $product_id );
			update_post_meta( $lead_id, 'mvs_lead_product_url', $product_url );
		}
		update_post_meta( $lead_id, "mvs_lead_name", $name );
		update_post_meta( $lead_id, "mvs_lead_phone", $phone );
		update_post_meta( $lead_id, "mvs_lead_interest", $interest );
		update_post_meta( $lead_id, "mvs_lead_comment", $comment );
		wp_safe_redirect( add_query_arg( "mvs_lead", "success", $referer ) . '#mvs-form' );
	} else {
		wp_safe_redirect( add_query_arg( "mvs_lead", "error", $referer ) . '#mvs-form' );
	}
	exit;
}
add_action( "admin_post_mvs_submit_lead", "mvs_handle_lead_form" );
add_action( "admin_post_nopriv_mvs_submit_lead", "mvs_handle_lead_form" );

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
			if ( ! is_array( $attr ) ) {
				continue;
			}
			if ( ! array_key_exists( "name", $attr ) || ! array_key_exists( "value", $attr ) ) {
				continue;
			}
			if ( ! is_string( $attr["name"] ) || ! is_string( $attr["value"] ) ) {
				continue;
			}
			$name  = sanitize_text_field( wp_unslash( $attr["name"] ) );
			$value = sanitize_text_field( wp_unslash( $attr["value"] ) );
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

require_once __DIR__ . '/inc/showroom.php';

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script('mvs-dropdowns', get_template_directory_uri() . '/assets/js/dropdowns.js', ['mvs-showroom'], MVS_THEME_VERSION, true);
});
