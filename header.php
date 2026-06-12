<?php
/**
 * Header template.
 *
 * @package TanHukuk
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
	<div class="site-header__inner">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<span class="site-logo__name">Tan Hukuk</span>
			<span class="site-logo__tagline">Avukatlık Bürosu</span>
		</a>

		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
			<span class="screen-reader-text"><?php esc_html_e( 'Menüyü Aç/Kapat', 'tan-hukuk' ); ?></span>
			<span></span>
			<span></span>
			<span></span>
		</button>

		<nav id="primary-navigation" class="primary-navigation" aria-label="<?php esc_attr_e( 'Ana Menü', 'tan-hukuk' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => 'tan_hukuk_primary_menu_fallback',
				)
			);
			?>
		</nav>
	</div>
</header>
