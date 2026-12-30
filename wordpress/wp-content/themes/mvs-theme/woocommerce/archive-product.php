<?php get_header(); ?>
<main class="container collection archive-list">
<h1><?php echo is_search() ? 'Поиск по каталогу' : esc_html(woocommerce_page_title(false)); ?></h1>
<?php get_template_part("template-parts/filters"); ?>
<?php if (have_posts()) : ?>
<div class="line"><?php woocommerce_result_count(); woocommerce_catalog_ordering(); ?></div>
<div class="machines">
<?php while (have_posts()) : the_post();
$item = wc_get_product(get_the_ID());
if ($item) { get_template_part('template-parts/card',null,array('item'=>$item)); }
endwhile; ?>
</div>
<?php woocommerce_pagination(); else : ?>
<p>Подходящих моделей пока нет. Оставьте заявку, и мы уточним наличие.</p>
<a class="mvs-btn mvs-btn--primary" href="<?php echo esc_url(home_url('/#mvs-form')); ?>">Оставить заявку</a>
<?php endif; ?>
</main>
<?php get_footer(); ?>
