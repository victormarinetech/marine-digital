<?php
/**
 * Plantilla para archivos (categorías, etiquetas, etc.) de Marine Digital
 * @package MarineDigital
 */
get_header();
?>
<main class="main-content">
    <h1>
        <?php the_archive_title(); ?>
    </h1>
    <?php if ( have_posts() ) : ?>
        <div class="post-list">
            <?php while ( have_posts() ) : the_post(); ?>
                <article class="post-card">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail( 'medium', ['alt' => get_the_title()] ); ?>
                        </a>
                    <?php endif; ?>
                    <h2 class="post-card-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <div class="post-card-meta">
                        <?php echo get_the_date(); ?> | <?php the_author(); ?>
                    </div>
                    <div>
                        <?php the_excerpt(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p><?php _e( 'No se encontraron publicaciones.', 'marine-digital' ); ?></p>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
