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
			<?php if ( function_exists( 'wc_get_products' ) ) : ?>
			<a href="<?php echo esc_url( mvs_shop_url() ); ?>">Каталог</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( mvs_info_url( 'about' ) ); ?>">О магазине</a>
			<a href="<?php echo esc_url( mvs_info_url( 'contacts' ) ); ?>">Контакты</a>
		</nav>
		<div class="mvs-header__phone">
			<?php mvs_phone_link(); ?>
		</div>
	</div>
</header>
