<main class="container collection">
<?php while(have_posts()): the_post();
$p=wc_get_product(get_the_ID());
if (!$p) continue;
$images=array_unique(array_filter(array_merge([$p->get_image_id()],$p->get_gallery_image_ids())));
$main=$images ? wp_get_attachment_image_url(reset($images),'full') : wc_placeholder_img_src();
$variants=[];
if ($p->is_type('variable')) foreach($p->get_children() as $id){
 $v=wc_get_product($id);
 if (!$v || $v->get_status()!=='publish') continue;
 $variants[$id]=[mvs_variant_label($v),wp_get_attachment_image_url($v->get_image_id(),'full') ?: $main,mvs_price($v),mvs_stock_label($v)];
}
?>
<a href="<?php echo esc_url(mvs_shop_url()); ?>">← Каталог</a>
<div class="detail">
<div><button id="enlarge" aria-label="Увеличить фото"><img src="<?php echo esc_url($main); ?>" alt="<?php echo esc_attr($p->get_name()); ?>"></button>
<div class="thumbs"><?php foreach($images as $id): ?>
<button aria-label="Показать фото" data-photo="<?php echo esc_url(wp_get_attachment_image_url($id,'full')); ?>"><?php echo wp_get_attachment_image($id,'thumbnail'); ?></button>
<?php endforeach; ?></div>
<dialog id="zoom"><form method="dialog"><button aria-label="Закрыть">×</button></form><img alt=""></dialog></div>
<section><h1><?php the_title(); ?></h1>
<p id="stock"><?php echo esc_html(mvs_stock_label($p)); ?></p>
<h2 id="cost"><?php echo mvs_price($p); ?></h2>
<?php if ($variants): ?>
<label>Цвет и комплектация
<select id="variant" name="variation_id" form="mvs-form" required>
<?php foreach([0=>['Выберите вариант',$main,mvs_price($p),mvs_stock_label($p)]]+$variants as $id=>$row): ?>
<option value="<?php echo $id ? (int)$id : ''; ?>" data-info="<?php echo esc_attr(wp_json_encode($row)); ?>"><?php echo esc_html($row[0]); ?></option>
<?php endforeach; ?></select></label>
<?php endif; ?>
<a class="mvs-btn mvs-btn--primary" href="#mvs-form">Уточнить наличие ↘</a>
<?php mvs_buttons($p); ?>
<dl><?php foreach(mvs_specs($p) as $k=>$val): ?>
<div><dt><?php echo esc_html($k); ?></dt><dd><?php echo esc_html($val); ?></dd></div>
<?php endforeach; ?></dl></section></div>
<?php the_content();
$related=wc_get_related_products($p->get_id(),4);
if ($related): ?>
<h2>Похожие модели</h2><div class="machines">
<?php foreach($related as $id){
 $item=wc_get_product($id);
 if ($item && $item->is_visible()) get_template_part('template-parts/card',null,['item'=>$item]);
} ?></div>
<?php endif; endwhile; ?></main>
<?php get_template_part('template-parts/form'); ?>
