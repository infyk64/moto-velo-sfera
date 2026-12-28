<?php
/**
 * Шаблон страницы «Контакты» (заглушка карты, каналы связи).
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
		<?php endwhile; ?>
	</div>

	<section class="mvs-contacts-detail" style="padding:64px 0;">
		<div class="container">
			<div class="mvs-contacts__grid" style="gap:48px;">
				<div class="mvs-contact-info">
					<h2 style="margin-top:0;">Связаться с нами</h2>
					<div style="margin-bottom:24px;">
						<h3 style="margin:0 0 8px;">Адрес магазина</h3>
						<p style="margin:0; color:#6b7280;">г. Москва, ул. Примерная, д. 1</p>
					</div>
					<div style="margin-bottom:24px;">
						<h3 style="margin:0 0 8px;">Часы работы</h3>
						<p style="margin:0; color:#6b7280;">пн–сб, 10:00–20:00; вс — выходной</p>
					</div>
					<div style="margin-bottom:24px;">
						<h3 style="margin:0 0 8px;">Телефон</h3>
						<p style="margin:0; color:#6b7280;"><a href="tel:+70000000000" style="color:#22c55e;">+7 (000) 000-00-00</a></p>
					</div>
					<div style="margin-bottom:24px;">
						<h3 style="margin:0 0 8px;">Email</h3>
						<p style="margin:0; color:#6b7280;"><a href="mailto:info@example.com" style="color:#22c55e;">info@example.com</a></p>
					</div>
					<div style="margin-bottom:0;">
						<h3 style="margin:0 0 8px;">Мессенджеры</h3>
						<p style="margin:0; color:#6b7280;">Telegram, WhatsApp — каналы связи пока в режиме заглушек.</p>
					</div>
				</div>
				<div class="mvs-contact-map">
					<div style="background:#f2f2f2; border-radius:12px; height:320px; display:flex; align-items:center; justify-content:center; color:#6b7280; text-align:center; padding:24px;">
						<h3 style="margin:0 0 8px;">Карта (заглушка)</h3>
						<p style="margin:0;">Область для карты будет добавлена после получения реальных данных.</p>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
