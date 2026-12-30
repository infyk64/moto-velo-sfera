<form class="filters" action="<?php echo esc_url(mvs_shop_url()); ?>">
<?php echo wc_query_string_form_fields(mvs_shop_url(),[],'',true);
foreach (['s','model','mvs_year','orderby'] as $key) {
 if (!empty($_GET[$key])) printf('<input type="hidden" name="%s" value="%s">',$key,esc_attr(sanitize_text_field(wp_unslash($_GET[$key]))));
}
if (!empty($_GET['s'])) echo '<input type="hidden" name="post_type" value="product">';
wp_dropdown_categories(['taxonomy'=>'product_cat','name'=>'product_cat','value_field'=>'slug','show_option_all'=>'Все категории','selected'=>get_query_var('product_cat'),'hierarchical'=>true]);
?>
<input name="brand" placeholder="Марка" aria-label="Марка" value="<?php echo esc_attr(sanitize_text_field(wp_unslash($_GET['brand']??''))); ?>">
<?php foreach(['cc'=>'Объём от, см³','min_price'=>'Цена от','max_price'=>'Цена до'] as $key=>$label) : ?>
<input type="number" min="0" name="<?php echo esc_attr($key); ?>" placeholder="<?php echo esc_attr($label); ?>" aria-label="<?php echo esc_attr($label); ?>" value="<?php echo esc_attr(isset($_GET[$key]) && $_GET[$key]!=='' ? absint($_GET[$key]) : ''); ?>">
<?php endforeach; ?>
<label><input type="checkbox" name="mvs_stock" <?php checked(isset($_GET['mvs_stock'])); ?>> В наличии</label>
<button class="mvs-btn mvs-btn--primary">Показать</button><a href="<?php echo esc_url(mvs_shop_url()); ?>">Сбросить</a></form>
