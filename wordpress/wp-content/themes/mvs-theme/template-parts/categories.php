<?php
$tiles = [];
if ( function_exists('wc_get_products') && taxonomy_exists('product_cat') ) {
    $terms = get_terms(['taxonomy'=>'product_cat','parent'=>0,'hide_empty'=>true]);
    foreach (is_wp_error($terms) ? [] : $terms as $term) {
        $url = get_term_link($term);
        if (is_wp_error($url)) continue;
        $found = wc_get_products([
            'status'=>'publish','category'=>[$term->slug],'visibility'=>'catalog',
            'limit'=>-1,
        ]);
        $sample = null;
        $photo = '';
        foreach ($found as $candidate) {
            if (!$candidate->is_visible() || !$candidate->is_in_stock()) continue;
            $sample = $candidate;
            $photo = wp_get_attachment_image($sample->get_image_id(),'woocommerce_thumbnail');
            if ($photo) break;
        }
        if ($sample) $tiles[] = [$term->name,$url,$photo,$sample->get_name()];
    }
}
?>
<section id="types" class="container collection">
 <div class="line"><h2>Выберите технику</h2>
 <?php if (function_exists('wc_get_products')) : ?><a href="<?php echo esc_url(mvs_shop_url()); ?>">Весь каталог ↗</a><?php endif; ?></div>
 <?php if (!$tiles) : ?>
 <p>Каталог пополняется. Узнать о моделях можно по телефону <?php mvs_phone_link(); ?></p>
 <?php else : ?>
 <div class="types">
 <?php foreach ($tiles as [$name,$url,$photo,$model]) : ?>
 <a href="<?php echo esc_url($url); ?>">
   <b><?php echo esc_html($name); ?></b>
   <?php echo wp_kses_post($photo); ?>
   <small><?php echo esc_html($model); ?></small>
   <span>Смотреть категорию ↗</span>
 </a>
 <?php endforeach; ?>
 </div>
 <?php endif; ?>
</section>
