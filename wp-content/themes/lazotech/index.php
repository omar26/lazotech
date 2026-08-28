<?php
/** @package LazoTech */
get_header();
?>
<main id="contenido" class="page-main container prose">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>><h1><?php the_title(); ?></h1><?php the_content(); ?></article>
	<?php endwhile; else : ?><h1>No se encontró contenido</h1><?php endif; ?>
</main>
<?php get_footer(); ?>

