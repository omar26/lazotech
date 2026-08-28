<?php
/** Content types and metadata. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

final class LazoTech_Content {
	private const TYPES = array(
		'lt_service' => array( 'Servicios', 'Servicio', 'dashicons-admin-tools', true ),
		'lt_project' => array( 'Proyectos', 'Proyecto', 'dashicons-portfolio', true ),
		'lt_technology' => array( 'Tecnologías', 'Tecnología', 'dashicons-editor-code', false ),
		'lt_testimonial' => array( 'Testimonios', 'Testimonio', 'dashicons-format-quote', false ),
	);

	public static function init(): void {
		add_action( 'init', array( self::class, 'register_types' ) );
		add_action( 'add_meta_boxes', array( self::class, 'meta_boxes' ) );
		add_action( 'save_post', array( self::class, 'save_meta' ) );
	}

	public static function register_types(): void {
		foreach ( self::TYPES as $slug => $config ) {
			register_post_type( $slug, array(
				'labels' => array( 'name' => $config[0], 'singular_name' => $config[1], 'add_new_item' => 'Añadir ' . strtolower( $config[1] ), 'edit_item' => 'Editar ' . strtolower( $config[1] ) ),
				'public' => true,
				'show_in_rest' => true,
				'has_archive' => $config[3],
				'rewrite' => array( 'slug' => sanitize_title( $config[0] ) ),
				'menu_icon' => $config[2],
				'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
				'menu_position' => 21,
			) );
		}
	}

	public static function meta_boxes(): void {
		add_meta_box( 'lt_service_data', 'Presentación', array( self::class, 'service_box' ), 'lt_service', 'side' );
		add_meta_box( 'lt_project_data', 'Datos del proyecto', array( self::class, 'project_box' ), 'lt_project', 'side' );
		add_meta_box( 'lt_testimonial_data', 'Datos del cliente', array( self::class, 'testimonial_box' ), 'lt_testimonial', 'side' );
	}

	private static function nonce(): void { wp_nonce_field( 'lt_save_meta', 'lt_meta_nonce' ); }
	private static function field( int $post_id, string $key, string $label, string $type = 'text' ): void {
		$value = get_post_meta( $post_id, $key, true );
		printf( '<p><label for="%1$s"><strong>%2$s</strong></label><input class="widefat" type="%3$s" id="%1$s" name="%1$s" value="%4$s"></p>', esc_attr( $key ), esc_html( $label ), esc_attr( $type ), esc_attr( $value ) );
	}
	public static function service_box( WP_Post $post ): void { self::nonce(); self::field( $post->ID, '_lt_icon', 'Símbolo o emoji' ); }
	public static function project_box( WP_Post $post ): void { self::nonce(); self::field( $post->ID, '_lt_type', 'Tipo de solución' ); self::field( $post->ID, '_lt_url', 'URL pública', 'url' ); }
	public static function testimonial_box( WP_Post $post ): void { self::nonce(); self::field( $post->ID, '_lt_role', 'Cargo y empresa' ); }

	public static function save_meta( int $post_id ): void {
		if ( ! isset( $_POST['lt_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lt_meta_nonce'] ) ), 'lt_save_meta' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_autosave( $post_id ) ) { return; }
		foreach ( array( '_lt_icon', '_lt_type', '_lt_role' ) as $key ) {
			if ( isset( $_POST[ $key ] ) ) { update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ); }
		}
		if ( isset( $_POST['_lt_url'] ) ) { update_post_meta( $post_id, '_lt_url', esc_url_raw( wp_unslash( $_POST['_lt_url'] ) ) ); }
	}
}

