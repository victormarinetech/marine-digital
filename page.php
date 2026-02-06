<?php
/**
 * Plantilla para páginas estáticas (page.php) de Marine Digital
 * @package MarineDigital
 */
get_header();
?>
<main class="main-content">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article class="single-post">
            <h1 class="single-post-title"><?php the_title(); ?></h1>
            <div class="single-post-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
