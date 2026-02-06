
<?php
/**
 * Página de inicio premium para Marine Digital
 * @package MarineDigital
 */
get_header();
?>


<?php
$logo_position = get_theme_mod('hero_logo_position', 'left');
$logo_size = intval(get_theme_mod('hero_logo_size', 64));
?>
<section class="hero">
    <?php if ($logo_position === 'top') : ?>
        <div class="hero-inner hero-logo-top">
            <div class="hero-logo" style="margin-bottom:1.2rem; text-align:center;">
                <?php if ( has_custom_logo() ) {
                    $logo_id = get_theme_mod('custom_logo');
                    $logo_html = wp_get_attachment_image($logo_id, 'full', false, [
                        'class' => 'custom-logo',
                        'style' => 'height:' . $logo_size . 'px;width:' . $logo_size . 'px;object-fit:contain;border-radius:8px;background:#fff;box-shadow:0 2px 8px rgba(26,54,93,0.10);'
                    ]);
                    echo $logo_html;
                } else {
                    echo '<img src="https://via.placeholder.com/80x80?text=Logo" alt="Logo Marine Digital" style="height:' . $logo_size . 'px;width:' . $logo_size . 'px;border-radius:8px;background:#fff;box-shadow:0 2px 8px rgba(26,54,93,0.10);object-fit:contain;">';
                } ?>
            </div>
            <div class="hero-content">
                <h1 class="hero-title">Marine Digital</h1>
                <p class="hero-subtitle">Innovación y tecnología para la educación</p>
                <div class="hero-cta">
                    <a href="<?php echo esc_url( get_permalink( get_option('page_for_posts') ) ); ?>" class="btn">Explorar artículos</a>
                    <a href="#recursos" class="btn btn-secondary">Ver recursos</a>
                </div>
            </div>
        </div>
    <?php elseif ($logo_position === 'center') : ?>
        <div class="hero-inner hero-logo-center" style="flex-direction:column;align-items:center;">
            <div class="hero-logo" style="margin-bottom:1.2rem; text-align:center;">
                <?php if ( has_custom_logo() ) {
                    $logo_id = get_theme_mod('custom_logo');
                    $logo_html = wp_get_attachment_image($logo_id, 'full', false, [
                        'class' => 'custom-logo',
                        'style' => 'height:' . $logo_size . 'px;width:' . $logo_size . 'px;object-fit:contain;border-radius:8px;background:#fff;box-shadow:0 2px 8px rgba(26,54,93,0.10);'
                    ]);
                    echo $logo_html;
                } else {
                    echo '<img src="https://via.placeholder.com/80x80?text=Logo" alt="Logo Marine Digital" style="height:' . $logo_size . 'px;width:' . $logo_size . 'px;border-radius:8px;background:#fff;box-shadow:0 2px 8px rgba(26,54,93,0.10);object-fit:contain;">';
                } ?>
            </div>
            <div class="hero-content" style="text-align:center;">
                <h1 class="hero-title">Marine Digital</h1>
                <p class="hero-subtitle">Innovación y tecnología para la educación</p>
                <div class="hero-cta">
                    <a href="<?php echo esc_url( get_permalink( get_option('page_for_posts') ) ); ?>" class="btn">Explorar artículos</a>
                    <a href="#recursos" class="btn btn-secondary">Ver recursos</a>
                </div>
            </div>
        </div>
    <?php else : ?>
        <div class="hero-inner">
            <div class="hero-logo" style="text-align:center;">
                <?php if ( has_custom_logo() ) {
                    $logo_id = get_theme_mod('custom_logo');
                    $logo_html = wp_get_attachment_image($logo_id, 'full', false, [
                        'class' => 'custom-logo',
                        'style' => 'height:' . $logo_size . 'px;width:' . $logo_size . 'px;object-fit:contain;border-radius:8px;background:#fff;box-shadow:0 2px 8px rgba(26,54,93,0.10);'
                    ]);
                    echo $logo_html;
                } else {
                    echo '<img src="https://via.placeholder.com/80x80?text=Logo" alt="Logo Marine Digital" style="height:' . $logo_size . 'px;width:' . $logo_size . 'px;border-radius:8px;background:#fff;box-shadow:0 2px 8px rgba(26,54,93,0.10);object-fit:contain;">';
                } ?>
            </div>
            <div class="hero-content">
                <h1 class="hero-title">Marine Digital</h1>
                <p class="hero-subtitle">Innovación y tecnología para la educación</p>
                <div class="hero-cta">
                    <a href="<?php echo esc_url( get_permalink( get_option('page_for_posts') ) ); ?>" class="btn">Explorar artículos</a>
                    <a href="#recursos" class="btn btn-secondary">Ver recursos</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<section class="focus-grid">
    <h2 class="section-title">Áreas de enfoque</h2>
    <div class="focus-cards">
        <div class="focus-card">
            <span class="focus-icon">📚</span>
            <h3>Educación Digital</h3>
        </div>
        <div class="focus-card">
            <span class="focus-icon">💻</span>
            <h3>Tecnología Educativa</h3>
        </div>
        <div class="focus-card">
            <span class="focus-icon">🤖</span>
            <h3>IA en Educación</h3>
        </div>
        <div class="focus-card">
            <span class="focus-icon">🧑‍🏫</span>
            <h3>Recursos para Docentes</h3>
        </div>
    </div>
</section>

<main class="main-content">
    <section class="latest-posts">
        <h2 class="section-title">Últimos artículos</h2>
        <div class="post-list">
            <?php
            $latest_args = [
                'posts_per_page' => 6,
                'post_status' => 'publish',
            ];
            $latest_query = new WP_Query($latest_args);
            if ($latest_query->have_posts()) :
                while ($latest_query->have_posts()) : $latest_query->the_post();
                    $cat = get_the_category();
                    ?>
                    <article class="post-card">
                        <a href="<?php the_permalink(); ?>">
                            <?php if ( has_post_thumbnail() ) {
                                the_post_thumbnail('medium', ['alt' => get_the_title()]);
                            } else {
                                echo '<img src="https://via.placeholder.com/400x250?text=Marine+Digital" alt="Placeholder">';
                            } ?>
                        </a>
                        <div class="post-card-meta">
                            <?php if ($cat) echo esc_html($cat[0]->name); ?>
                        </div>
                        <h3 class="post-card-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <div>
                            <?php the_excerpt(); ?>
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata();
            else : ?>
                <p><?php _e('No se encontraron publicaciones.', 'marine-digital'); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="featured-post">
        <h2 class="section-title">Artículo destacado</h2>
        <?php
        $featured_args = [
            'posts_per_page' => 1,
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC',
        ];
        $featured_query = new WP_Query($featured_args);
        if ($featured_query->have_posts()) : $featured_query->the_post(); ?>
            <article class="featured-post-card">
                <a href="<?php the_permalink(); ?>">
                    <?php if ( has_post_thumbnail() ) {
                        the_post_thumbnail('large', ['alt' => get_the_title()]);
                    } else {
                        echo '<img src="https://via.placeholder.com/600x350?text=Marine+Digital" alt="Placeholder">';
                    } ?>
                </a>
                <div class="featured-post-meta">
                    <?php $cat = get_the_category(); if ($cat) echo esc_html($cat[0]->name); ?>
                </div>
                <h3 class="featured-post-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h3>
                <div class="featured-post-excerpt">
                    <?php the_excerpt(); ?>
                </div>
            </article>
        <?php wp_reset_postdata(); endif; ?>
    </section>

    <section class="newsletter-block">
        <h2 class="section-title">Newsletter</h2>
        <div class="newsletter-content">
            <p>Ideas prácticas y tecnología para transformar tu aula</p>
            <form action="#" method="post">
                <input type="email" name="newsletter_email" placeholder="Tu correo electrónico" required>
                <button type="submit" class="btn">Suscribirme</button>
            </form>
        </div>
    </section>
</main>
<?php get_footer(); ?>
