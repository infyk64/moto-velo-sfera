<?php
/**
 * Секция категорий мототехники (шесть утверждённых категорий).
 */
?>
<section class="mvs-categories">
	<div class="container">
		<h2 style="color:#1a1a1a;">Категории</h2>
		<p style="color:#6b7280; margin-top:0;">Выберите категорию, чтобы увидеть товары.</p>
		<div class="mvs-grid" id="mvs-categories-grid">
			<?php
			$cats = array(
				array( "slug" => "moped",    "name" => "Мопеды" ),
				array( "slug" => "road",     "name" => "Дорожные мотоциклы" ),
				array( "slug" => "enduro",   "name" => "Эндуро" ),
				array( "slug" => "pitbike",  "name" => "Питбайки" ),
				array( "slug" => "scooter",  "name" => "Скутеры" ),
				array( "slug" => "electric", "name" => "Электроскутеры" ),
			);
			foreach ( $cats as $cat ) {
				$url = home_url( "/shop/?product_cat=" . $cat["slug"] );
				echo "<a href=\"" . esc_url( $url ) . "\" class=\"mvs-card\">";
				echo "<div class=\"mvs-card__img\"></div>";
				echo "<div class=\"mvs-card__body\">";
				echo "<h3 class=\"mvs-card__title\">" . esc_html( $cat["name"] ) . "</h3>";
				echo "<p class=\"mvs-card__meta\">Категория</p>";
				echo "</div></a>";
			}
			?>
		</div>
	</div>
</section>
