<?php
/**
 * Encabezado principal del tema Marine Digital
 * @package MarineDigital
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header>
    <nav aria-label="<?php esc_attr_e('Menú principal', 'marine-digital'); ?>">
        <div class="site-branding">
            <a href="<?php echo esc_url( home_url('/') ); ?>" class="site-title">
                Marine Digital
            </a>
        </div>
        <?php
        wp_nav_menu([
            'theme_location' => 'menu_principal',
            'container'      => false,
            'menu_class'     => 'menu-principal',
            'fallback_cb'    => false,
            'depth'          => 2,
        ]);
        ?>
    </nav>
</header>
