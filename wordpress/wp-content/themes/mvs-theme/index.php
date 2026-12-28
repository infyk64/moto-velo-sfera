<?php
/**
 * Файл заглушки для блочной темы mvs-theme.
 * Полные шаблоны: front-page.php, single.php, page.php, archive.php, search.php
 */

get_header();
?>
<main id="primary" class="site-main">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			get_template_part( "template-parts/content", get_post_type() );
		endwhile;
	else :
		get_template_part( "template-parts/content", "none" );
	endif;
	?>
</main>
<?php
get_footer();
