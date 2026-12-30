<?php
/**
 * Главная страница.
 * Структура: шапка -> hero -> подбор техники -> категории -> популярные товары -> контакты -> форма заявки -> подвал.
 */
get_header();
?>

<main id="primary" class="site-main">

	<?php get_template_part( "template-parts/hero" ); ?>

	<?php get_template_part( "template-parts/selector" ); ?>

	<?php get_template_part( "template-parts/categories" ); ?>

	<?php get_template_part( "template-parts/products" ); ?>

	<?php get_template_part( "template-parts/benefits" ); ?>
	<?php get_template_part( "template-parts/contacts" ); ?>

	<?php get_template_part( "template-parts/form" ); ?>

</main>

<?php
get_footer();
