<?php
/**
 * Funciones principales del tema Marine Digital
 * @package MarineDigital
 */

// Evitar acceso directo
if ( ! defined( 'ABSPATH' ) ) exit;

// Cargar estilos y scripts
function marinedigital_enqueue_assets() {
    // CSS principal
    wp_enqueue_style(
        'marinedigital-style',
        get_stylesheet_uri(),
        [],
        '1.0'
    );
    // JS principal (vacío por defecto, preparado para futuro)
    wp_enqueue_script(
        'marinedigital-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'marinedigital_enqueue_assets' );

// Soporte para funcionalidades del tema
function marinedigital_theme_setup() {
    // Soporte para <title>
    add_theme_support( 'title-tag' );
    // Soporte para imágenes destacadas
    add_theme_support( 'post-thumbnails' );
    // Soporte para logo personalizado
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 80,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => [ 'site-title', 'site-description' ],
    ] );
    // Soporte para HTML5
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    // Registrar menús
    register_nav_menus([
        'menu_principal' => __( 'Menú Principal', 'marine-digital' ),
        'menu_footer'    => __( 'Menú Footer', 'marine-digital' ),
    ]);
}
add_action( 'after_setup_theme', 'marinedigital_theme_setup' );

// Limpiar el head de WordPress para mejor SEO y rendimiento
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );


// === Personalizador: Ubicación y tamaño del logo en el hero ===
function marinedigital_customize_register($wp_customize) {
    // Opción de ubicación
    $wp_customize->add_section('hero_logo_section', [
        'title'    => __('Logo en Hero', 'marine-digital'),
        'priority' => 30,
    ]);
    $wp_customize->add_setting('hero_logo_position', [
        'default'   => 'left',
        'transport' => 'refresh',
    ]);
    $wp_customize->add_control('hero_logo_position', [
        'label'    => __('Ubicación del logo en el hero', 'marine-digital'),
        'section'  => 'hero_logo_section',
        'type'     => 'select',
        'choices'  => [
            'left'   => __('Izquierda', 'marine-digital'),
            'top'    => __('Arriba', 'marine-digital'),
            'center' => __('Centrado', 'marine-digital'),
        ],
    ]);
    // Opción de tamaño
    $wp_customize->add_setting('hero_logo_size', [
        'default'   => 64,
        'transport' => 'refresh',
    ]);
    $wp_customize->add_control('hero_logo_size', [
        'label'    => __('Tamaño del logo (px)', 'marine-digital'),
        'section'  => 'hero_logo_section',
        'type'     => 'number',
        'input_attrs' => [
            'min' => 32,
            'max' => 256,
            'step'=> 1,
        ],
    ]);
}
add_action('customize_register', 'marinedigital_customize_register');
function marinedigital_insert_mock_data() {
    // Categorías base
    $categories = [
        'Educación Digital',
        'Tecnología Educativa',
        'Inteligencia Artificial en Educación',
        'Recursos para Docentes',
        'Innovación Pedagógica',
        'Opinión y Análisis',
    ];
    foreach ($categories as $cat) {
        if (!term_exists($cat, 'category')) {
            wp_insert_term($cat, 'category');
        }
    }

    // Artículos de ejemplo
    $posts = [
        [
            'title' => 'Cómo la tecnología está transformando la educación actual',
            'cat' => 'Educación Digital',
            'excerpt' => 'Descubre cómo las nuevas herramientas digitales están revolucionando el aprendizaje en todos los niveles educativos.',
            'content' => "La tecnología ha cambiado radicalmente la forma en que los estudiantes acceden al conocimiento.\n\nDesde plataformas interactivas hasta recursos multimedia, el aula moderna se apoya en soluciones digitales para potenciar el aprendizaje.\n\nAdemás, la conectividad global permite compartir ideas y proyectos entre instituciones de todo el mundo.",
        ],
        [
            'title' => 'Herramientas digitales esenciales para docentes en 2026',
            'cat' => 'Tecnología Educativa',
            'excerpt' => 'Las mejores apps y plataformas para facilitar la labor docente y mejorar la experiencia educativa.',
            'content' => "En 2026, los docentes cuentan con una variedad de herramientas digitales que simplifican la gestión del aula.\n\nDesde sistemas de evaluación automatizada hasta plataformas colaborativas, la tecnología es aliada fundamental.\n\nLa formación continua en competencias digitales es clave para el éxito educativo.",
        ],
        [
            'title' => 'IA en el aula: usos reales más allá de la moda',
            'cat' => 'Inteligencia Artificial en Educación',
            'excerpt' => 'Aplicaciones prácticas de la inteligencia artificial en la educación actual y futura.',
            'content' => "La inteligencia artificial permite personalizar el aprendizaje y detectar necesidades específicas de cada estudiante.\n\nLos sistemas adaptativos y los asistentes virtuales son solo el comienzo de una revolución educativa.\n\nEl reto está en integrar la IA de forma ética y responsable en el aula.",
        ],
        [
            'title' => '5 recursos digitales que todo docente debería conocer',
            'cat' => 'Recursos para Docentes',
            'excerpt' => 'Una selección de recursos digitales imprescindibles para la enseñanza moderna.',
            'content' => "Existen recursos digitales que facilitan la planificación, evaluación y motivación de los estudiantes.\n\nHerramientas como bancos de actividades, generadores de quizzes y plataformas de gamificación son tendencia.\n\nLa clave está en elegir los recursos que mejor se adapten a las necesidades del grupo.",
        ],
        [
            'title' => 'Innovar en educación sin perder el enfoque pedagógico',
            'cat' => 'Innovación Pedagógica',
            'excerpt' => 'Cómo equilibrar la innovación tecnológica con los principios pedagógicos fundamentales.',
            'content' => "La innovación educativa debe estar siempre alineada con los objetivos pedagógicos.\n\nNo basta con incorporar tecnología, es necesario reflexionar sobre su impacto en el aprendizaje.\n\nEl docente innovador es aquel que adapta las herramientas a su contexto y necesidades.",
        ],
    ];
    foreach ($posts as $mock) {
        if (!post_exists($mock['title'])) {
            $cat_id = get_cat_ID($mock['cat']);
            $post_id = wp_insert_post([
                'post_title'   => $mock['title'],
                'post_content' => $mock['content'],
                'post_excerpt' => $mock['excerpt'],
                'post_status'  => 'publish',
                'post_category'=> [$cat_id],
            ]);
            // Imagen destacada placeholder
            if ($post_id && !has_post_thumbnail($post_id)) {
                $img_url = 'https://via.placeholder.com/600x350?text=Marine+Digital';
                $img_id = marinedigital_insert_placeholder_image($img_url, $post_id);
                if ($img_id) {
                    set_post_thumbnail($post_id, $img_id);
                }
            }
        }
    }
}

// Helper para insertar imagen placeholder como adjunto
function marinedigital_insert_placeholder_image($url, $post_id) {
    $img = wp_remote_get($url);
    if (is_wp_error($img)) return false;
    $image_data = wp_remote_retrieve_body($img);
    $filename = 'marine-digital-placeholder-' . $post_id . '.jpg';
    $upload = wp_upload_bits($filename, null, $image_data);
    if (!$upload['error']) {
        $wp_filetype = wp_check_filetype($filename, null);
        $attachment = [
            'post_mime_type' => $wp_filetype['type'],
            'post_title'     => sanitize_file_name($filename),
            'post_content'   => '',
            'post_status'    => 'inherit',
        ];
        $attach_id = wp_insert_attachment($attachment, $upload['file'], $post_id);
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attach_data = wp_generate_attachment_metadata($attach_id, $upload['file']);
        wp_update_attachment_metadata($attach_id, $attach_data);
        return $attach_id;
    }
    return false;
}

// Ejecutar mock data solo una vez al activar el tema
add_action('after_switch_theme', 'marinedigital_insert_mock_data');
