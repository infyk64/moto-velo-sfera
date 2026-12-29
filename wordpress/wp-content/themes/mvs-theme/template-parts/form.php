<?php
/**
 * Общая форма заявки (имя, телефон, интересующая техника, комментарий).
 * Серверная обработка через admin-post.php с nonce-защитой.
 */
?>
<section class="mvs-form-block" style="padding:64px 0; background:#f2f2f2;">
	<div class="container">
		<h2 style="margin-top:0;">Оставить заявку</h2>
		<p style="color:#6b7280; max-width:700px;">
			Заполните форму — мы свяжемся с вами в ближайшее время.
		</p>
		<form class="mvs-form" id="mvs-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php?action=mvs_submit_lead' ) ); ?>" style="max-width:600px;">
			<?php wp_nonce_field( "mvs_submit_lead", "mvs_lead_nonce" ); ?>
			<div style="margin-bottom:16px;">
				<label for="mvs-name" style="display:block; font-weight:600; margin-bottom:8px;">Имя</label>
				<input type="text" id="mvs-name" name="name" placeholder="Ваше имя" required
					style="width:100%; padding:12px 16px; border:1px solid #e5e7eb; border-radius:8px; font-size:1rem;">
			</div>
			<div style="margin-bottom:16px;">
				<label for="mvs-phone" style="display:block; font-weight:600; margin-bottom:8px;">Телефон</label>
				<input type="tel" id="mvs-phone" name="phone" placeholder="+7 (000) 000-00-00" required
					style="width:100%; padding:12px 16px; border:1px solid #e5e7eb; border-radius:8px; font-size:1rem;">
			</div>
			<div style="margin-bottom:16px;">
				<label for="mvs-interest" style="display:block; font-weight:600; margin-bottom:8px;">Интересующая техника</label>
				<input type="text" id="mvs-interest" name="interest" placeholder="Например: мопед, эндуро"
					style="width:100%; padding:12px 16px; border:1px solid #e5e7eb; border-radius:8px; font-size:1rem;">
			</div>
			<div style="margin-bottom:24px;">
				<label for="mvs-comment" style="display:block; font-weight:600; margin-bottom:8px;">Комментарий</label>
				<textarea id="mvs-comment" name="comment" rows="4" placeholder="Ваш вопрос или комментарий"
					style="width:100%; padding:12px 16px; border:1px solid #e5e7eb; border-radius:8px; font-size:1rem; resize:vertical;"></textarea>
			</div>
			<button type="submit" class="mvs-btn mvs-btn--primary">Отправить заявку</button>
		</form>
	</div>
</section>
