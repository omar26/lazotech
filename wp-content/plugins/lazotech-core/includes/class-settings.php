<?php
/** Central settings screen. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

final class LazoTech_Settings {
	private const FIELDS = array(
		'hero_text' => array( 'Texto principal', 'textarea' ),
		'email' => array( 'Correo comercial', 'email' ),
		'phone' => array( 'Teléfono', 'text' ),
		'whatsapp' => array( 'WhatsApp con código de país', 'text' ),
		'location' => array( 'Ubicación', 'text' ),
		'metric_projects' => array( 'Métrica: proyectos', 'text' ),
		'metric_clients' => array( 'Métrica: clientes', 'text' ),
		'metric_technologies' => array( 'Métrica: tecnologías', 'text' ),
		'metric_support' => array( 'Métrica: soporte', 'text' ),
		'linkedin' => array( 'LinkedIn', 'url' ),
		'facebook' => array( 'Facebook', 'url' ),
	);

	public static function init(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'admin_init', array( self::class, 'register' ) );
	}
	public static function menu(): void {
		add_menu_page( 'LazoTech', 'LazoTech', 'manage_options', 'lazotech-settings', array( self::class, 'render' ), 'dashicons-superhero-alt', 3 );
	}
	public static function register(): void {
		register_setting( 'lazotech_options', 'lazotech_options_marker', array( 'sanitize_callback' => '__return_null' ) );
		foreach ( self::FIELDS as $key => $field ) {
			$sanitize = 'url' === $field[1] ? 'esc_url_raw' : ( 'email' === $field[1] ? 'sanitize_email' : ( 'textarea' === $field[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
			register_setting( 'lazotech_options', 'lazotech_' . $key, array( 'sanitize_callback' => $sanitize, 'default' => '' ) );
		}
	}
	public static function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) { return; }
		?>
		<div class="wrap"><h1>Configuración de LazoTech</h1><p>Administra aquí los datos globales. Los servicios, proyectos, tecnologías y testimonios tienen sus propios menús.</p>
		<?php if ( isset( $_GET['seeded'] ) ) : ?><div class="notice notice-success"><p>Contenido inicial creado o actualizado correctamente.</p></div><?php endif; ?>
		<form method="post" action="options.php"><?php settings_fields( 'lazotech_options' ); ?><table class="form-table" role="presentation">
		<?php foreach ( self::FIELDS as $key => $field ) : $value = get_option( 'lazotech_' . $key, '' ); ?><tr><th scope="row"><label for="lazotech_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field[0] ); ?></label></th><td><?php if ( 'textarea' === $field[1] ) : ?><textarea class="large-text" rows="4" id="lazotech_<?php echo esc_attr( $key ); ?>" name="lazotech_<?php echo esc_attr( $key ); ?>"><?php echo esc_textarea( $value ); ?></textarea><?php else : ?><input class="regular-text" type="<?php echo esc_attr( $field[1] ); ?>" id="lazotech_<?php echo esc_attr( $key ); ?>" name="lazotech_<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>"><?php endif; ?></td></tr><?php endforeach; ?>
		</table><?php submit_button( 'Guardar configuración' ); ?></form>
		<hr><h2>Contenido inicial</h2><p>Crea los servicios, proyectos y tecnologías demostrativos sin duplicarlos.</p><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="lazotech_seed_content"><?php wp_nonce_field( 'lazotech_seed' ); ?><?php submit_button( 'Crear contenido inicial', 'secondary' ); ?></form></div>
		<?php
	}
}
