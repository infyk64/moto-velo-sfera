<?php
defined('ABSPATH') || exit;

function mvs_specs($p) {
 global $mvs_standard_attrs;
 $rows = [];
 foreach ($mvs_standard_attrs as $key=>$label) {
  $value = $p->get_meta($key);
  if (is_scalar($value) && strlen($value)) $rows[$label]=$value;
 }
 foreach ((array)$p->get_meta('mvs_extra_attrs') as $a) {
  if (!empty($a['name']) && isset($a['value'])) $rows[$a['name']]=$a['value'];
 }
 foreach ($p->get_attributes() as $a) {
  if ($a->get_visible()) $rows[wc_attribute_label($a->get_name(),$p)]=$p->get_attribute($a->get_name());
 }
 return $rows;
}

function mvs_price($p) {
 return (float)$p->get_price()>0 ? wp_kses_post($p->get_price_html()) : 'Цена по запросу';
}

function mvs_buttons($p) {
 $data=['id'=>$p->get_id(),'name'=>$p->get_name(),'url'=>$p->get_permalink(),
 'spec'=>['Цена'=>html_entity_decode(wp_strip_all_tags(mvs_price($p))), 'Наличие'=>mvs_stock_label($p)] + mvs_specs($p)];
 ?>
 <div class="save-tools" data-machine="<?php echo esc_attr(wp_json_encode($data)); ?>">
 <button type="button" data-set="fav">♡ В избранное</button>
 <button type="button" data-set="cmp">Сравнить</button></div>
 <?php
}

function mvs_variant_label($v) {
 return wp_strip_all_tags(wc_get_formatted_variation($v,true,false,false)) ?: $v->get_sku() ?: '#'.$v->get_id();
}

add_action('wp_enqueue_scripts',function(){
 wp_enqueue_script('mvs-showroom',get_template_directory_uri().'/assets/js/showroom.js',[],MVS_THEME_VERSION,true);
});
add_action('wp_footer',function(){
 if (!function_exists('wc_get_product')) return;
 echo '<aside class="saved-bar" hidden><button data-show="fav">Избранное</button><button data-show="cmp">Сравнение</button></aside>
 <dialog id="saved"><form method="dialog"><button aria-label="Закрыть">×</button></form><h2></h2><div></div><small>Сохранено в этом браузере. Актуальные цены и наличие смотрите в карточках.</small></dialog>';
});

add_action('woocommerce_product_query',function($q){
 $meta=$q->get('meta_query') ?: [];
 if (isset($_GET['mvs_stock'])) {
  $meta[]=['key'=>'_stock_status','value'=>'instock'];
  $meta[]=['relation'=>'OR',['key'=>'mvs_stock_unconfirmed','compare'=>'NOT EXISTS'],['key'=>'mvs_stock_unconfirmed','value'=>'1','compare'=>'!=']];
 }
 if (!empty($_GET['cc'])) $meta[]=['key'=>'engine_volume','value'=>absint($_GET['cc']),'compare'=>'>=','type'=>'NUMERIC'];
 $q->set('meta_query',$meta);
});

add_action('woocommerce_product_options_inventory_product_data',function(){
 
 woocommerce_wp_checkbox(['id'=>'mvs_stock_unconfirmed','label'=>'Уточнить наличие','cbvalue'=>'1']);
});
add_action('woocommerce_admin_process_product_object',function($p){
 $p->update_meta_data('mvs_stock_unconfirmed',isset($_POST['mvs_stock_unconfirmed'])?'1':'0');
});
