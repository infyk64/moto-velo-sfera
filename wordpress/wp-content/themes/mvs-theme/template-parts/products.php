<?php
if (!function_exists('wc_get_products')) { return; }
$items = wc_get_products(array('limit'=>4,'status'=>'publish','visibility'=>'catalog','orderby'=>'date','order'=>'DESC'));
if (!$items) { return; }
?>
<section class="container collection"><div class="line"><h2>Новинки</h2><a href="<?php echo esc_url(mvs_shop_url()); ?>">Весь каталог ↗</a></div>
<div class="machines">
<?php foreach ($items as $item) { get_template_part('template-parts/card',null,array('item'=>$item)); } ?>
</div></section>
