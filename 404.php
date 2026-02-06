<?php
/**
 * Plantilla para errores 404 de Marine Digital
 * @package MarineDigital
 */
get_header();
?>
<main class="main-content" style="text-align:center;">
    <h1>404</h1>
    <p><?php _e('Lo sentimos, la página que buscas no existe.', 'marine-digital'); ?></p>
    <a href="<?php echo esc_url( home_url('/') ); ?>" class="button">
        <?php _e('Volver al inicio', 'marine-digital'); ?>
    </a>
</main>
<?php get_footer(); ?>
