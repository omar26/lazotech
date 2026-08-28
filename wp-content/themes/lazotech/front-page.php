<?php
/** Homepage template. @package LazoTech */
get_header();
$whatsapp = preg_replace( '/\D+/', '', lazotech_option( 'whatsapp', lazotech_option( 'phone' ) ) );
?>
<main id="contenido">
	<section class="hero">
		<div class="hero__glow"></div>
		<div class="container hero__grid">
			<div class="hero__copy">
				<span class="eyebrow">Desarrollo de software · Datos · Seguridad</span>
				<h1>Tecnología que <span>conecta y transforma</span> negocios.</h1>
				<p><?php echo esc_html( lazotech_option( 'hero_text', 'Creamos sistemas web, móviles y de escritorio que automatizan procesos, integran información y ayudan a las empresas a crecer con seguridad.' ) ); ?></p>
				<div class="hero__actions"><a class="button" href="#contacto">Solicitar una propuesta</a><a class="button button--outline" href="#proyectos">Ver proyectos</a></div>
				<ul class="trust-list"><li>Seguridad desde el diseño</li><li>Soluciones escalables</li><li>Resultados medibles</li></ul>
			</div>
			<div class="hero-visual" aria-label="Panel tecnológico ilustrativo">
				<div class="code-window"><div class="window-dots"><i></i><i></i><i></i></div><pre><code>&lt;LazoTech&gt;
  soluciones: {
    web: "escalable",
    datos: "conectados",
    seguridad: true
  }
&lt;/LazoTech&gt;</code></pre></div>
				<div class="dashboard-card"><span>Rendimiento</span><strong>+42%</strong><svg viewBox="0 0 220 68" role="img" aria-label="Tendencia ascendente"><path d="M3 60 L35 48 L67 53 L100 31 L132 38 L165 15 L215 5"/></svg></div>
			</div>
		</div>
		<div class="container metrics">
			<?php foreach ( array( array( 'projects', '10+', 'Proyectos completados' ), array( 'clients', '8+', 'Clientes satisfechos' ), array( 'technologies', '15+', 'Tecnologías dominadas' ), array( 'support', '24/7', 'Soporte planificado' ) ) as $metric ) : ?>
			<div><strong><?php echo esc_html( lazotech_option( 'metric_' . $metric[0], $metric[1] ) ); ?></strong><span><?php echo esc_html( $metric[2] ); ?></span></div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="section" id="servicios">
		<div class="container"><div class="section-heading"><span class="eyebrow">Lo que hacemos</span><h2>Soluciones <span>diseñadas</span> para tu negocio</h2><p>Integramos estrategia, experiencia de usuario e ingeniería para resolver necesidades reales.</p></div>
		<div class="card-grid services-grid">
		<?php $services = lazotech_posts( 'lt_service', 6 ); if ( $services->have_posts() ) : while ( $services->have_posts() ) : $services->the_post(); ?>
			<article class="service-card"><span class="card-icon" aria-hidden="true"><?php echo esc_html( get_post_meta( get_the_ID(), '_lt_icon', true ) ?: '⌁' ); ?></span><h3><?php the_title(); ?></h3><p><?php echo esc_html( lazotech_excerpt() ); ?></p><a href="<?php the_permalink(); ?>" aria-label="Ver <?php the_title_attribute(); ?>">Conocer más →</a></article>
		<?php endwhile; wp_reset_postdata(); else : ?>
			<p class="empty-note">Activa LazoTech Core y crea el contenido inicial para mostrar servicios.</p>
		<?php endif; ?>
		</div></div>
	</section>

	<section class="section section--dark" id="proyectos">
		<div class="container"><div class="section-heading section-heading--light"><span class="eyebrow">Portafolio</span><h2>Proyectos <span>destacados</span></h2><p>Productos creados para digitalizar operaciones, trabajar con datos y tomar mejores decisiones.</p></div>
		<div class="projects-grid">
		<?php $projects = lazotech_posts( 'lt_project', 4 ); if ( $projects->have_posts() ) : while ( $projects->have_posts() ) : $projects->the_post(); ?>
			<article class="project-card"><a href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large' ); else : ?><div class="project-placeholder"><span><?php echo esc_html( mb_substr( get_the_title(), 0, 2 ) ); ?></span></div><?php endif; ?><div class="project-card__body"><span class="project-type"><?php echo esc_html( get_post_meta( get_the_ID(), '_lt_type', true ) ?: 'Software a medida' ); ?></span><h3><?php the_title(); ?></h3><p><?php echo esc_html( lazotech_excerpt( 18 ) ); ?></p><span class="text-link">Ver proyecto →</span></div></a></article>
		<?php endwhile; wp_reset_postdata(); endif; ?>
		</div></div>
	</section>

	<section class="section" id="proceso"><div class="container"><div class="section-heading"><span class="eyebrow">Método transparente</span><h2>Así <span>trabajamos</span></h2></div><ol class="process-list"><li><strong>01</strong><h3>Descubrimiento</h3><p>Entendemos objetivos, usuarios y procesos.</p></li><li><strong>02</strong><h3>Planificación</h3><p>Definimos alcance, arquitectura y entregas.</p></li><li><strong>03</strong><h3>Desarrollo</h3><p>Construimos con calidad y seguridad.</p></li><li><strong>04</strong><h3>Validación</h3><p>Probamos, capacitamos y desplegamos.</p></li><li><strong>05</strong><h3>Evolución</h3><p>Medimos, damos soporte y mejoramos.</p></li></ol></div></section>

	<section class="section section--ink"><div class="container"><div class="section-heading section-heading--light"><span class="eyebrow">Stack moderno</span><h2>Tecnologías que <span>dominamos</span></h2></div><div class="tech-list">
	<?php $tech = lazotech_posts( 'lt_technology', 12 ); if ( $tech->have_posts() ) : while ( $tech->have_posts() ) : $tech->the_post(); ?><span><?php the_title(); ?></span><?php endwhile; wp_reset_postdata(); endif; ?>
	</div></div></section>

	<section class="section"><div class="container"><div class="section-heading"><span class="eyebrow">Confianza</span><h2>Lo que dicen <span>nuestros clientes</span></h2></div><div class="testimonials-grid">
	<?php $testimonials = lazotech_posts( 'lt_testimonial', 3 ); if ( $testimonials->have_posts() ) : while ( $testimonials->have_posts() ) : $testimonials->the_post(); ?><blockquote><p>“<?php echo esc_html( lazotech_excerpt( 40 ) ); ?>”</p><footer><strong><?php the_title(); ?></strong><span><?php echo esc_html( get_post_meta( get_the_ID(), '_lt_role', true ) ); ?></span></footer></blockquote><?php endwhile; wp_reset_postdata(); endif; ?>
	</div></div></section>

	<section class="contact-section" id="contacto"><div class="container contact-grid"><div><span class="eyebrow">Hablemos</span><h2>Construyamos tu próxima solución</h2><p>Cuéntanos qué proceso deseas mejorar. Te responderemos con una ruta clara, sin humo tecnológico.</p><?php if ( $whatsapp ) : ?><a class="whatsapp-link" href="https://wa.me/<?php echo esc_attr( $whatsapp ); ?>" target="_blank" rel="noopener">Conversar por WhatsApp →</a><?php endif; ?></div><div class="contact-form-wrap"><?php echo do_shortcode( '[lazotech_contact_form]' ); ?></div></div></section>
</main>
<?php get_footer(); ?>
