<?php
/**
 * Общая форма заявки.
 * Ошибки и введённые значения восстанавливаются по одноразовому transient-токену.
 */
$mvs_lead_status = isset( $_GET["mvs_lead"] ) ? sanitize_key( wp_unslash( $_GET["mvs_lead"] ) ) : "";
$mvs_form_errors = array();
$mvs_form_values = array(
	"name"     => "",
	"phone"    => "",
	"interest" => "",
	"comment"  => "",
);

if ( "error" === $mvs_lead_status && isset( $_GET["mvs_lead_token"] ) ) {
	$mvs_token = sanitize_text_field( wp_unslash( $_GET["mvs_lead_token"] ) );
	if ( preg_match( "/^[a-z0-9]{32}$/", $mvs_token ) ) {
		$mvs_saved_form = get_transient( "mvs_lead_form_" . $mvs_token );
		if ( is_array( $mvs_saved_form ) ) {
			$mvs_form_errors = isset( $mvs_saved_form["errors"] ) && is_array( $mvs_saved_form["errors"] ) ? $mvs_saved_form["errors"] : array();
			$mvs_form_values = isset( $mvs_saved_form["values"] ) && is_array( $mvs_saved_form["values"] ) ? array_merge( $mvs_form_values, $mvs_saved_form["values"] ) : $mvs_form_values;
			delete_transient( "mvs_lead_form_" . $mvs_token );
		}
	}
}

$mvs_categories = mvs_lead_categories();
$mvs_item = is_singular( 'product' ) && function_exists( 'wc_get_product' ) ? wc_get_product( get_queried_object_id() ) : false;
$mvs_lead_message = "";
if ( 'busy' === $mvs_lead_status ) {
	$mvs_form_errors['form'] = 'Слишком много попыток. Попробуйте через минуту.';
} elseif ( "success" === $mvs_lead_status ) {
	$mvs_lead_message = "<p style='color:#16a34a; font-weight:700; margin:0 0 16px;'>Заявка принята. Мы свяжемся с вами в ближайшее время.</p>";
} elseif ( "error" === $mvs_lead_status && empty( $mvs_form_errors ) ) {
	$mvs_lead_message = "<p style='color:#dc2626; font-weight:700; margin:0 0 16px;'>Не удалось отправить заявку. Проверьте данные и попробуйте ещё раз.</p>";
}
?>
<section class="mvs-form-block" style="padding:64px 0; background:#f2f2f2;">
	<div class="container">
		<h2 style="margin-top:0;">Помочь с выбором?</h2>
		<p style="color:#6b7280; max-width:700px;">
			Оставьте номер телефона. Обсудим ваши задачи, подберём модель и уточним наличие.
		</p>
		<form class="mvs-form" id="mvs-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php?action=mvs_submit_lead' ) ); ?>" style="max-width:600px;">
			<?php wp_nonce_field( "mvs_submit_lead", "mvs_lead_nonce" ); ?>
			<div style="position:absolute; left:-9999px; opacity:0;">
				<label for="mvs-honeypot">Оставьте это поле пустым</label>
				<input type="text" id="mvs-honeypot" name="mvs_honeypot" tabindex="-1" autocomplete="off">
			</div>
			<?php if ( ! empty( $mvs_form_errors['form'] ) ) : ?>
				<p role="alert"><?php echo esc_html( $mvs_form_errors['form'] ); ?></p>
			<?php endif; ?>
			<?php if ( $mvs_item ) : ?>
				<input type="hidden" name="product_id" value="<?php echo esc_attr( $mvs_item->get_id() ); ?>">
				<p>Товар <strong><?php echo esc_html( $mvs_item->get_name() ); ?></strong></p>
				<a id="choice" href="#variant" data-current="<?php echo (int)($mvs_form_values["variation_id"] ?? 0); ?>"></a>
			<?php endif; ?>
			<?php echo $mvs_lead_message; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div style="margin-bottom:16px;">
				<label for="mvs-name" style="display:block; font-weight:600; margin-bottom:8px;">Имя</label>
				<input type="text" id="mvs-name" name="name" placeholder="Ваше имя" required minlength="2" maxlength="50" value="<?php echo esc_attr( $mvs_form_values["name"] ); ?>"
					style="width:100%; padding:12px 16px; border:1px solid #e5e7eb; border-radius:8px; font-size:1rem;">
				<?php if ( ! empty( $mvs_form_errors["name"] ) ) : ?>
					<p class="mvs-form__error" role="alert"><?php echo esc_html( $mvs_form_errors["name"] ); ?></p>
				<?php endif; ?>
			</div>
			<div style="margin-bottom:16px;">
				<label for="mvs-phone" style="display:block; font-weight:600; margin-bottom:8px;">Телефон</label>
				<input type="tel" maxlength="25" autocomplete="tel" id="mvs-phone" name="phone" placeholder="+7 (000) 000-00-00" required value="<?php echo esc_attr( $mvs_form_values["phone"] ); ?>"
					style="width:100%; padding:12px 16px; border:1px solid #e5e7eb; border-radius:8px; font-size:1rem;">
				<?php if ( ! empty( $mvs_form_errors["phone"] ) ) : ?>
					<p class="mvs-form__error" role="alert"><?php echo esc_html( $mvs_form_errors["phone"] ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( ! $mvs_item ) : ?>
			<div style="margin-bottom:16px;">
				<label for="mvs-interest" style="display:block; font-weight:600; margin-bottom:8px;">Интересующая техника</label>
				<select id="mvs-interest" name="interest" required
					style="width:100%; padding:12px 16px; border:1px solid #e5e7eb; border-radius:8px; font-size:1rem;">
					<option value="">Выберите категорию</option>
					<?php foreach ( $mvs_categories as $mvs_category ) : ?>
						<option value="<?php echo esc_attr( $mvs_category ); ?>" <?php selected( $mvs_form_values["interest"], $mvs_category ); ?>><?php echo esc_html( $mvs_category ); ?></option>
					<?php endforeach; ?>
				</select>
				<?php if ( ! empty( $mvs_form_errors["interest"] ) ) : ?>
					<p class="mvs-form__error" role="alert"><?php echo esc_html( $mvs_form_errors["interest"] ); ?></p>
				<?php endif; ?>
			</div>
			<?php endif; ?>
			<div style="margin-bottom:24px;">
				<label for="mvs-comment" style="display:block; font-weight:600; margin-bottom:8px;">Комментарий</label>
				<textarea id="mvs-comment" name="comment" rows="4" maxlength="1000" placeholder="Ваш вопрос или комментарий"
					style="width:100%; padding:12px 16px; border:1px solid #e5e7eb; border-radius:8px; font-size:1rem; resize:vertical;"><?php echo esc_textarea( $mvs_form_values["comment"] ); ?></textarea>
				<?php if ( ! empty( $mvs_form_errors["comment"] ) ) : ?>
					<p class="mvs-form__error" role="alert"><?php echo esc_html( $mvs_form_errors["comment"] ); ?></p>
				<?php endif; ?>
			</div>
			<button type="submit" class="mvs-btn mvs-btn--primary">Отправить заявку</button>
		</form>
	</div>
</section>
