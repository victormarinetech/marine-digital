<?php
/**
 * Footer del tema Marine Digital
 * @package MarineDigital
 */
?>
<footer>
    <div>
        &copy; <?php echo date('Y'); ?> Marine Digital. <?php _e('Todos los derechos reservados.', 'marine-digital'); ?>
    </div>
    <?php
    wp_nav_menu([
        'theme_location' => 'menu_footer',
        'container'      => false,
        'menu_class'     => 'menu-footer',
        'fallback_cb'    => false,
        'depth'          => 1,
    ]);
    ?>
</footer>
<?php wp_footer(); ?>
</body>
</html>
