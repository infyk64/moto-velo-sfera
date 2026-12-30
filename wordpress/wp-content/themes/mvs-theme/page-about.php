<?php
/**
 * Шаблон страницы «О магазине».
 */
get_header(); ?>

<main id="primary" class="site-main" style="padding:64px 0;">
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

			<section class="mvs-about-info" style="margin-top:48px;">
				<div class="mvs-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap:32px;">
					<div class="mvs-card" style="text-align:center;">
						<h3 style="margin:0 0 8px;">Каталог мототехники</h3>
						<p style="color:#6b7280; margin:0;">Мопеды, дорожные мотоциклы, эндуро, питбайки, скутеры, электроскутеры.</p>
					</div>
					<div class="mvs-card" style="text-align:center;">
						<h3 style="margin:0 0 8px;">Заявки покупателей</h3>
						<p style="color:#6b7280; margin:0;">Оставьте заявку — мы подберем подходящую технику.</p>
					</div>
					<div class="mvs-card" style="text-align:center;">
						<h3 style="margin:0 0 8px;">Консультации</h3>
						<p style="color:#6b7280; margin:0;">Поможем с выбором марки, модели и года выпуска.</p>
					</div>
				</div>
			</section>

		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>
