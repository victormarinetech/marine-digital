<?php
/**
 * Plantilla para entradas individuales (single.php) de Marine Digital
 * @package MarineDigital
 */
get_header();
?>

<main class="main-content">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article class="single-post" itemscope itemtype="http://schema.org/Article">
            <header>
                <h1 class="single-post-title" itemprop="headline"><?php the_title(); ?></h1>
                <div class="single-post-meta">
                    <?php echo get_the_date(); ?> | <?php the_author(); ?>
                </div>
            </header>
            <?php if ( has_post_thumbnail() ) : ?>
                <div>
                    <?php the_post_thumbnail( 'large', ['alt' => get_the_title(), 'itemprop' => 'image'] ); ?>
                </div>
            <?php endif; ?>
            <div class="single-post-content" itemprop="articleBody">
                <?php the_content(); ?>
            </div>
            <footer class="single-post-footer">
                <div class="cta-block">
                    <h3>Explora más recursos en Marine Digital</h3>
                    <a href="<?php echo esc_url( get_permalink( get_option('page_for_posts') ) ); ?>" class="btn">Ver artículos</a>
                </div>
            </footer>
        </article>
    <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
