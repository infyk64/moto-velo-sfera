<?php
defined( 'ABSPATH' ) || exit;

function mvs_info_pages() {
	return array( 'about' => 'О магазине', 'contacts' => 'Контакты' );
}

function mvs_info_url( $slug ) {
	$page = get_page_by_path( $slug, OBJECT, array( 'page' ) );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return home_url( '/#mvs-' . $slug );
}

function mvs_missing_pages() {
	return array_filter( mvs_info_pages(), function ( $slug ) {
		return ! get_page_by_path( $slug, OBJECT, array( 'page' ) );
	}, ARRAY_FILTER_USE_KEY );
}

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'publish_pages' ) ) {
		return;
	}
	$missing = mvs_missing_pages();
	if ( ! $missing ) {
		return;
	}
	?>
	<div class="notice notice-info">
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mvs_create_pages">
			<?php wp_nonce_field( 'mvs_create_pages' ); ?>
			<p>Мото-Вело Сфера. В меню пока используются разделы главной страницы.
			Создать отдельные страницы «<?php echo esc_html( implode( '» и «', $missing ) ); ?>»?</p>
			<p><button class="button button-primary">Создать и опубликовать</button></p>
		</form>
	</div>
	<?php
} );

add_action( 'admin_post_mvs_create_pages', function () {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'publish_pages' ) ) {
		wp_die( 'Недостаточно прав.' );
	}
	check_admin_referer( 'mvs_create_pages' );
	foreach ( mvs_missing_pages() as $slug => $title ) {
		$id = wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_name'   => $slug,
			'post_title'  => $title,
		), true );
		if ( is_wp_error( $id ) ) {
			wp_die( esc_html( $id->get_error_message() ) );
		}
	}
	wp_safe_redirect( admin_url( 'edit.php?post_type=page' ) );
	exit;
} );
