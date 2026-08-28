<?php
/** Idempotent starter content. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

final class LazoTech_Seeder {
	public static function init(): void { add_action( 'admin_post_lazotech_seed_content', array( self::class, 'run' ) ); }
	public static function run(): void {
		if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'No autorizado.' ); }
		check_admin_referer( 'lazotech_seed' );
		self::seed();
		wp_safe_redirect( add_query_arg( array( 'page' => 'lazotech-settings', 'seeded' => '1' ), admin_url( 'admin.php' ) ) ); exit;
	}
	private static function insert( string $type, string $title, string $excerpt, array $meta = array(), string $content = '' ): int {
		$existing = get_page_by_path( sanitize_title( $title ), OBJECT, $type );
		if ( $existing ) { return (int) $existing->ID; }
		$id = wp_insert_post( array( 'post_type' => $type, 'post_status' => 'publish', 'post_title' => $title, 'post_excerpt' => $excerpt, 'post_content' => $content ?: $excerpt ) );
		if ( ! is_wp_error( $id ) ) { foreach ( $meta as $key => $value ) { update_post_meta( $id, $key, $value ); } return (int) $id; }
		return 0;
	}
	public static function seed(): void {
		$services = array(
			array( 'Software a medida', 'Sistemas web, móviles y de escritorio adaptados a procesos reales de tu empresa.', '⌨' ),
			array( 'Aplicaciones web y móviles', 'Experiencias rápidas, accesibles y seguras para clientes y equipos de campo.', '▣' ),
			array( 'Sistemas ERP', 'Integramos ventas, compras, inventarios y gestión en una plataforma confiable.', '▦' ),
			array( 'Automatización', 'Reducimos tareas repetitivas y conectamos datos entre tus herramientas.', '⚙' ),
			array( 'Datos y dashboards', 'Convertimos información dispersa en indicadores claros para decidir mejor.', '▥' ),
			array( 'Ciberseguridad', 'Evaluamos aplicaciones mediante pentesting autorizado y prácticas defensivas.', '◇' ),
		);
		foreach ( $services as $item ) { self::insert( 'lt_service', $item[0], $item[1], array( '_lt_icon' => $item[2] ) ); }
		$projects = array(
			array( 'GENESIS PRO', 'ERP de escritorio para ventas, compras, inventarios, bancos y gestión empresarial.', 'ERP de escritorio' ),
			array( 'Py-Café', 'Plataforma web para asistencia técnica, indicadores y gestión de productores agrarios.', 'Plataforma web' ),
			array( 'Coffee-Project', 'Aplicación móvil offline/online para captura y sincronización de información en campo.', 'Aplicación móvil' ),
			array( 'AgroCoffeeSW', 'Arquitectura empresarial moderna para trazabilidad y operación del sector agrícola.', 'Software empresarial' ),
		);
		foreach ( $projects as $item ) { self::insert( 'lt_project', $item[0], $item[1], array( '_lt_type' => $item[2] ), '<h2>El desafío</h2><p>Digitalizar procesos críticos y disponer de información confiable.</p><h2>La solución</h2><p>' . esc_html( $item[1] ) . '</p><h2>Resultados</h2><p>Mejor trazabilidad, menos trabajo manual y decisiones respaldadas por datos.</p>' ); }
		foreach ( array( 'Laravel', 'Vue.js', '.NET', 'C#', 'Svelte', 'TypeScript', 'MySQL', 'PostgreSQL', 'Docker', 'AWS', 'Power BI', 'AppSheet' ) as $technology ) { self::insert( 'lt_technology', $technology, '' ); }
		self::insert( 'lt_testimonial', 'Cliente de proyecto', 'LazoTech entendió nuestras necesidades y convirtió procesos complejos en una solución clara y confiable.', array( '_lt_role' => 'Testimonio demostrativo · reemplazar en administración' ) );
		$defaults = array( 'hero_text' => 'Creamos sistemas web, móviles y de escritorio que automatizan procesos, integran información y ayudan a las empresas a crecer con seguridad.', 'email' => get_option( 'admin_email' ), 'phone' => '+51 999 999 999', 'whatsapp' => '51999999999', 'location' => 'Perú', 'metric_projects' => '10+', 'metric_clients' => '8+', 'metric_technologies' => '15+', 'metric_support' => '24/7' );
		foreach ( $defaults as $key => $value ) { if ( '' === get_option( 'lazotech_' . $key, '' ) ) { update_option( 'lazotech_' . $key, $value ); } }
	}
}
