<?php
/**
 * Шаблон страницы.
 */
get_header(); ?>

<main id="primary" class="site-main">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			if ( is_shop() || "shop" === get_post_field( "post_name", get_the_ID() ) ) {
				get_template_part( "template-parts/catalog" );
			} else {
				the_content();
			}
		endwhile;
	else :
		echo "<p>Нет контента.</p>";
	endif;
	?>
</main>

<?php get_footer(); ?>
