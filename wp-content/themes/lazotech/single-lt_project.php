<?php get_header(); ?>
<main id="contenido">
	<?php while ( have_posts() ) : the_post(); ?>
	<section class="single-hero"><div class="container"><span class="eyebrow">Caso de éxito</span><h1><?php the_title(); ?></h1><p><?php echo esc_html( lazotech_excerpt( 32 ) ); ?></p></div></section>
	<article class="container prose single-content"><?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large', array( 'class' => 'single-cover' ) ); endif; ?><?php the_content(); ?></article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
