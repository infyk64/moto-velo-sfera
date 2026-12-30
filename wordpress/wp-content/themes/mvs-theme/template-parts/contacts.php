<section id="mvs-contacts" class="mvs-contacts">
	<div class="container">
		<h2><?php echo is_front_page() ? 'Контакты' : 'Как нас найти'; ?></h2>
		<div class="mvs-contacts__grid">
			<div><?php get_template_part( 'template-parts/store-details' ); ?></div>
			<?php if ( mvs_store_value( 'address' ) ) : ?>
				<div class="mvs-contacts__map">
					<iframe loading="lazy" title="Магазин на Яндекс Картах" src="<?php echo esc_url( 'https://yandex.ru/map-widget/v1/?z=17&text=' . rawurlencode(mvs_store_value('address')) ); ?>"></iframe>
					<a class="mvs-btn mvs-btn--primary" href="<?php echo esc_url( 'https://yandex.ru/maps/?text=' . rawurlencode( mvs_store_value( 'address' ) ) ); ?>">Открыть в Яндекс Картах</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
