<?php
/**
 * Plugin Name: LazoTech Core
 * Description: Gestión de servicios, proyectos, tecnologías, testimonios, opciones y contactos de LazoTech.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Author: LazoTech
 * Text Domain: lazotech-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LT_CORE_VERSION', '1.0.0' );
define( 'LT_CORE_PATH', plugin_dir_path( __FILE__ ) );

require_once LT_CORE_PATH . 'includes/class-content.php';
require_once LT_CORE_PATH . 'includes/class-settings.php';
require_once LT_CORE_PATH . 'includes/class-contact.php';
require_once LT_CORE_PATH . 'includes/class-seeder.php';

function lazotech_core_boot(): void {
	LazoTech_Content::init();
	LazoTech_Settings::init();
	LazoTech_Contact::init();
	LazoTech_Seeder::init();
}
add_action( 'plugins_loaded', 'lazotech_core_boot' );

function lazotech_core_activate(): void {
	LazoTech_Content::register_types();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'lazotech_core_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

