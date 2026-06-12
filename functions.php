<?php
/**
 * Tan Hukuk theme functions.
 *
 * @package TanHukuk
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function tan_hukuk_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Ana Menü', 'tan-hukuk' ),
		)
	);
}
add_action( 'after_setup_theme', 'tan_hukuk_setup' );

function tan_hukuk_enqueue_assets() {
	$theme = wp_get_theme();

	wp_enqueue_style(
		'tan-hukuk-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&family=Playfair+Display:wght@400;500;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'tan-hukuk-style',
		get_stylesheet_uri(),
		array(),
		$theme->get( 'Version' )
	);

	wp_enqueue_script(
		'tan-hukuk-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		$theme->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'tan_hukuk_enqueue_assets' );

function tan_hukuk_primary_menu_fallback() {
	$items = array(
		array( 'label' => 'Ana Sayfa', 'url' => home_url( '/' ) ),
		array( 'label' => 'Hakkımızda', 'url' => home_url( '/hakkimizda/' ) ),
		array( 'label' => 'Ekibimiz', 'url' => home_url( '/ekibimiz/' ) ),
		array( 'label' => 'Çalışma Alanlarımız', 'url' => home_url( '/calisma-alanlarimiz/' ) ),
		array( 'label' => 'Makaleler', 'url' => home_url( '/makaleler/' ) ),
		array( 'label' => 'İletişim', 'url' => home_url( '/iletisim/' ) ),
	);

	echo '<ul class="primary-menu">';
	foreach ( $items as $index => $item ) {
		$class = 0 === $index ? ' class="current-menu-item"' : '';
		printf(
			'<li%s><a href="%s">%s</a></li>',
			$class,
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}

function tan_hukuk_icon( $name ) {
	$icons = array(
		'scales'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v18M5 7h14M7 7l-4 8h8L7 7Zm10 0-4 8h8l-4-8ZM9 21h6"/></svg>',
		'document' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h7l5 5v13H7V3Zm7 0v5h5M10 12h6M10 16h6"/></svg>',
		'users'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 19v-2a4 4 0 0 0-8 0v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6 8v-2a3 3 0 0 0-2-2.83M6 14.17A3 3 0 0 0 4 17v2"/></svg>',
		'home'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 11 9-8 9 8M5 10v11h14V10M9 21v-6h6v6"/></svg>',
		'landmark' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10h16M6 10v9M10 10v9M14 10v9M18 10v9M3 21h18M12 3l8 5H4l8-5Z"/></svg>',
		'gavel'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 5 5 5M5 14l5 5M13 6l-8 8 5 5 8-8-5-5ZM14 18l5 5M2 22h7"/></svg>',
		'phone'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3.09 5.18 2 2 0 0 1 5.05 3h3a2 2 0 0 1 2 1.72c.12.91.33 1.8.63 2.65a2 2 0 0 1-.45 2.11L9 10.7a16 16 0 0 0 4.3 4.3l1.22-1.22a2 2 0 0 1 2.11-.45c.85.3 1.74.51 2.65.63A2 2 0 0 1 22 16.92Z"/></svg>',
		'mail'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4V5Zm0 2 8 6 8-6"/></svg>',
		'pin'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s7-5.3 7-12a7 7 0 1 0-14 0c0 6.7 7 12 7 12Zm0-9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}
