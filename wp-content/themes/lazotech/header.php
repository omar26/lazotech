<?php /** @package LazoTech */ ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenido"><?php esc_html_e( 'Saltar al contenido', 'lazotech' ); ?></a>
<header class="site-header" id="inicio">
	<div class="container site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="LazoTech - Inicio">
			<?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
				<span class="brand__mark" aria-hidden="true">L</span><span>LazoTech</span>
			<?php endif; ?>
		</a>
		<button class="nav-toggle" aria-expanded="false" aria-controls="site-navigation"><span></span><span></span><span></span><span class="screen-reader-text">Menú</span></button>
		<nav class="site-nav" id="site-navigation" aria-label="Navegación principal">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'site-nav__list', 'fallback_cb' => 'lazotech_fallback_menu' ) ); ?>
			<a class="button button--small" href="#contacto">Solicitar propuesta</a>
		</nav>
	</div>
</header>

