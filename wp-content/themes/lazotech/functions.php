<?php
/**
 * LazoTech theme bootstrap.
 *
 * @package LazoTech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LAZOTECH_THEME_VERSION', '1.0.0' );

function lazotech_setup(): void {
	load_theme_textdomain( 'lazotech', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 52, 'width' => 220, 'flex-height' => true, 'flex-width' => true ) );
	register_nav_menus( array( 'primary' => __( 'Menú principal', 'lazotech' ), 'footer' => __( 'Menú del pie', 'lazotech' ) ) );
}
add_action( 'after_setup_theme', 'lazotech_setup' );

function lazotech_assets(): void {
	wp_enqueue_style( 'lazotech-main', get_template_directory_uri() . '/assets/css/main.css', array(), LAZOTECH_THEME_VERSION );
	wp_enqueue_script( 'lazotech-main', get_template_directory_uri() . '/assets/js/main.js', array(), LAZOTECH_THEME_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'lazotech_assets' );

function lazotech_option( string $key, string $fallback = '' ): string {
	$value = get_option( 'lazotech_' . $key, $fallback );
	return is_scalar( $value ) ? (string) $value : $fallback;
}

function lazotech_posts( string $type, int $limit = 6 ): WP_Query {
	return new WP_Query(
		array(
			'post_type'      => $type,
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		)
	);
}

function lazotech_fallback_menu(): void {
	echo '<ul class="site-nav__list">';
	foreach ( array( 'servicios' => 'Servicios', 'proyectos' => 'Proyectos', 'proceso' => 'Cómo trabajamos', 'contacto' => 'Contacto' ) as $anchor => $label ) {
		printf( '<li><a href="%1$s#%2$s">%3$s</a></li>', esc_url( home_url( '/' ) ), esc_attr( $anchor ), esc_html( $label ) );
	}
	echo '</ul>';
}

function lazotech_excerpt( int $words = 22 ): string {
	return wp_trim_words( get_the_excerpt() ?: wp_strip_all_tags( get_the_content() ), $words );
}

function lazotech_schema(): void {
	if ( ! is_front_page() ) {
		return;
	}
	$data = array(
		'@context' => 'https://schema.org',
		'@type' => 'ProfessionalService',
		'name' => get_bloginfo( 'name' ),
		'url' => home_url( '/' ),
		'description' => get_bloginfo( 'description' ),
		'email' => lazotech_option( 'email' ),
		'telephone' => lazotech_option( 'phone' ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( array_filter( $data ) ) . '</script>';
}
add_action( 'wp_head', 'lazotech_schema', 20 );

