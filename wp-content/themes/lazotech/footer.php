<?php /** @package LazoTech */ ?>
<footer class="site-footer">
	<div class="container footer-grid">
		<div><a class="brand brand--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="brand__mark">L</span><span>LazoTech</span></a><p>Tecnología que conecta y transforma negocios.</p></div>
		<div><h2>Servicios</h2><a href="#servicios">Software a medida</a><a href="#servicios">Aplicaciones web y móviles</a><a href="#servicios">Automatización y datos</a></div>
		<div><h2>Contacto</h2><a href="mailto:<?php echo esc_attr( lazotech_option( 'email', 'hola@lazotech.pe' ) ); ?>"><?php echo esc_html( lazotech_option( 'email', 'hola@lazotech.pe' ) ); ?></a><a href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', lazotech_option( 'phone' ) ) ); ?>"><?php echo esc_html( lazotech_option( 'phone', '+51 999 999 999' ) ); ?></a><span><?php echo esc_html( lazotech_option( 'location', 'Perú' ) ); ?></span></div>
	</div>
	<div class="container site-footer__bottom"><span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> LazoTech.</span><span>Ingeniería de software con propósito.</span></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

