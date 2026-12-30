<?php
$item = $args['item'];
$id = $item->get_id();
$specs = array_filter(array(get_post_meta($id,'year',true), get_post_meta($id,'engine_volume',true) ? get_post_meta($id,'engine_volume',true).' см³' : '', get_post_meta($id,'cooling',true)));
?>
<article class="unit"><a class="machine" href="<?php echo esc_url($item->get_permalink()); ?>">
 <?php echo wp_kses_post($item->get_image('mvs-card')); ?>
 <small><?php echo esc_html(mvs_stock_label($item)); ?></small>
 <h3><?php echo esc_html($item->get_name()); ?></h3>
 <p><?php echo esc_html(implode(' · ',$specs)); ?></p>
 <strong><?php echo (float)$item->get_price()>0 ? wp_kses_post($item->get_price_html()) : 'Цена по запросу'; ?></strong>
</a><?php mvs_buttons($item); ?></article>
