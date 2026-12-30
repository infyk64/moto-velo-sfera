<?php
/**
 * Подвал сайта (тёмный, зелёная верхняя граница).
 */
?>
<footer class="mvs-footer">
	<div class="container">
		<div class="mvs-footer__grid">
			<div>
				<h3>Мото-Вело Сфера</h3>
				<p>Каталог мототехники и заявки покупателей.</p>
			</div>
			<div>
				<h3>Контакты</h3>
				<?php get_template_part( 'template-parts/store-details' ); ?>
			</div>
			<div>
				<h3>Навигация</h3>
				<p>
					<a href="<?php echo esc_url( home_url( "/" ) ); ?>">Главная</a><br>
					<?php if ( function_exists( 'wc_get_products' ) ) : ?>
					<a href="<?php echo esc_url( mvs_shop_url() ); ?>">Каталог</a><br>
					<?php endif; ?>
					<a href="<?php echo esc_url( mvs_info_url( 'about' ) ); ?>">О магазине</a><br>
					<a href="<?php echo esc_url( mvs_info_url( 'contacts' ) ); ?>">Контакты</a>
				</p>
			</div>
		</div>
		<div class="mvs-footer__bottom">
			<p>&copy; <?php echo esc_html( date( "Y" ) ); ?> Мото-Вело Сфера. Все права защищены.</p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
