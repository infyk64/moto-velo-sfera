<?php get_header(); ?>
<main id="primary" class="site-main">
	<div class="container">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<header class="entry-header">
					<h1 style="margin-top:0;"><?php the_title(); ?></h1>
				</header>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
	<?php get_template_part( 'template-parts/contacts' ); ?>
</main>
<?php get_footer(); ?>
