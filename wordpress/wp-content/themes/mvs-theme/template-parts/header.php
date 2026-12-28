<?php
/**
 * Шапка сайта (светлая, горизонтальная).
 * Логотип слева, навигация по центру, телефон справа.
 */
?>
<header class="mvs-header">
	<div class="container mvs-header__inner">
		<div class="mvs-logo">Мото-<span>Вело</span> Сфера</div>
		<nav class="mvs-nav" aria-label="Основная навигация">
			<a href="<?php echo esc_url( home_url( "/" ) ); ?>">Главная</a>
			<a href="<?php echo esc_url( home_url( "/shop/" ) ); ?>">Каталог</a>
			<a href="<?php echo esc_url( home_url( "/about/" ) ); ?>">О магазине</a>
			<a href="<?php echo esc_url( home_url( "/contacts/" ) ); ?>">Контакты</a>
		</nav>
		<div class="mvs-header__phone">
			<a href="tel:+70000000000">+7 (000) 000-00-00</a>
		</div>
	</div>
</header>
