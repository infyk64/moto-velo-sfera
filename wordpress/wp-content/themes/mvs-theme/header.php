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
	<?php if ( ! has_site_icon() ) : ?>
	<link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_template_directory_uri() . "/assets/images/speed.svg" ); ?>">
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="mvs-header">
	<div class="container mvs-header__inner">
		<div class="mvs-logo">
			<a href="<?php echo esc_url( home_url( "/" ) ); ?>" class="mvs-logo__link">
				<img class="mvs-logo__img" src="<?php echo esc_url( get_template_directory_uri() . "/assets/images/badge.webp" ); ?>" alt="Мото-Вело-Сфера" width="480" height="480">
			</a>
		</div>
		<button class="mvs-menu-toggle" aria-label="Открыть меню" aria-expanded="false">
			<span class="mvs-menu-toggle__line"></span>
			<span class="mvs-menu-toggle__line"></span>
			<span class="mvs-menu-toggle__line"></span>
		</button>
		<nav class="mvs-nav" aria-label="Основная навигация">
			<a href="<?php echo esc_url( home_url( "/" ) ); ?>">Главная</a>
			<?php if ( function_exists( 'wc_get_products' ) ) : ?>
			<a href="<?php echo esc_url( mvs_shop_url() ); ?>">Каталог</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( mvs_info_url( 'about' ) ); ?>">О магазине</a>
			<a href="<?php echo esc_url( mvs_info_url( 'contacts' ) ); ?>">Контакты</a>
		</nav>
		<?php if (function_exists('wc_get_products')) : ?>
		<form class="finder" role="search" action="<?php echo esc_url(home_url('/')); ?>">
			<input name="s" aria-label="Поиск по каталогу" placeholder="Поиск по каталогу" required value="<?php echo esc_attr(get_search_query(false)); ?>">
			<input type="hidden" name="post_type" value="product">
			<button aria-label="Найти"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="10" r="7"/><path d="M15 15L22 22"/></svg></button>
		</form>
		<?php endif; ?>
		<div class="mvs-header__phone">
			<?php mvs_phone_link(); ?>
		</div>
		<nav class="mvs-nav-mobile" aria-label="Мобильное навигационное меню">
			<button class="dismiss" aria-label="Закрыть меню">×</button><ul class="mvs-nav-mobile__list">
				<li><a href="<?php echo esc_url( home_url( "/" ) ); ?>">Главная</a></li>
				<?php if ( function_exists( 'wc_get_products' ) ) : ?>
				<li><a href="<?php echo esc_url( mvs_shop_url() ); ?>">Каталог</a></li>
				<?php endif; ?>
				<li><a href="<?php echo esc_url( mvs_info_url( 'about' ) ); ?>">О магазине</a></li>
				<li><a href="<?php echo esc_url( mvs_info_url( 'contacts' ) ); ?>">Контакты</a></li>
			</ul>
		</nav>
	</div>
</header>
