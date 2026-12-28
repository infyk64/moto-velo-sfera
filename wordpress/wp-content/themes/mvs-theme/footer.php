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
				<p>Адрес: г. Москва, ул. Примерная, д. 1<br>
				Телефон: +7 (000) 000-00-00<br>
				Email: info@example.com</p>
			</div>
			<div>
				<h3>Навигация</h3>
				<p>
					<a href="<?php echo esc_url( home_url( "/" ) ); ?>">Главная</a><br>
					<a href="<?php echo esc_url( home_url( "/shop/" ) ); ?>">Каталог</a><br>
					<a href="<?php echo esc_url( home_url( "/about/" ) ); ?>">О магазине</a><br>
					<a href="<?php echo esc_url( home_url( "/contacts/" ) ); ?>">Контакты</a>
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
