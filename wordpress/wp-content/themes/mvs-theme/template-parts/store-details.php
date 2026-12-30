<p>
	<?php echo esc_html( mvs_store_value( 'address' ) ); ?><br>
	<?php echo esc_html( mvs_store_value( 'hours' ) ); ?><br>
	<?php mvs_phone_link(); ?><br>
	<?php mvs_phone_link( 'second' ); ?>
	<?php if ( mvs_store_value( 'email' ) ) : ?>
		<br><a href="mailto:<?php echo esc_attr( mvs_store_value( 'email' ) ); ?>"><?php echo esc_html( mvs_store_value( 'email' ) ); ?></a>
	<?php endif; ?>
</p>
