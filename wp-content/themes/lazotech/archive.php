<?php get_header(); ?>
<main id="contenido" class="page-main container"><div class="section-heading"><span class="eyebrow">LazoTech</span><h1><?php the_archive_title(); ?></h1><?php the_archive_description( '<div>', '</div>' ); ?></div><div class="card-grid services-grid">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?><article class="service-card"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html( lazotech_excerpt() ); ?></p><a href="<?php the_permalink(); ?>">Ver detalle →</a></article><?php endwhile; the_posts_pagination(); else : ?><p>No hay contenido publicado.</p><?php endif; ?>
</div></main>
<?php get_footer(); ?>
