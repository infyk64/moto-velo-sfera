<?php
/**
 * Шапка сайта (светлая, горизонтальная).
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( "charset" ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="mvs-header">
	<div class="container mvs-header__inner">
		<div class="mvs-logo">
			<a href="<?php echo esc_url( home_url( "/" ) ); ?>" class="mvs-logo__link">
				<img class="mvs-logo__img" src="<?php echo esc_url( get_template_directory_uri() . "/assets/images/logo.jpg" ); ?>" alt="Мото-Вело Сфера" width="40" height="40">
				<span class="mvs-logo__text">Мото-<span>Вело</span> Сфера</span>
			</a>
		</div>
		<button class="mvs-menu-toggle" aria-label="Открыть меню" aria-expanded="false">
			<span class="mvs-menu-toggle__line"></span>
			<span class="mvs-menu-toggle__line"></span>
			<span class="mvs-menu-toggle__line"></span>
		</button>
		<nav class="mvs-nav" aria-label="Основная навигация">
			<a href="<?php echo esc_url( home_url( "/" ) ); ?>">Главная</a>
			<a href="<?php echo esc_url( home_url( "/shop/" ) ); ?>">Каталог</a>
			<a href="<?php echo esc_url( home_url( "/about/" ) ); ?>">О магазине</a>
			<a href="<?php echo esc_url( home_url( "/contacts/" ) ); ?>">Контакты</a>
		</nav>
		<div class="mvs-header__phone">
			<a href="tel:+70000000000">+7 (000) 000-00-00</a>
		</div>
		<nav class="mvs-nav-mobile" aria-label="Мобильное навигационное меню">
			<ul class="mvs-nav-mobile__list">
				<li><a href="<?php echo esc_url( home_url( "/" ) ); ?>">Главная</a></li>
				<li><a href="<?php echo esc_url( home_url( "/shop/" ) ); ?>">Каталог</a></li>
				<li><a href="<?php echo esc_url( home_url( "/about/" ) ); ?>">О магазине</a></li>
				<li><a href="<?php echo esc_url( home_url( "/contacts/" ) ); ?>">Контакты</a></li>
			</ul>
		</nav>
	</div>
</header>
