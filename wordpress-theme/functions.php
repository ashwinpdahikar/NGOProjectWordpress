<?php
function national_crs_scripts() {
    // Enqueue styles
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css');
    wp_enqueue_style('jquery-ui', get_template_directory_uri() . '/assets/css/jquery-ui.min.css');
    wp_enqueue_style('animate', get_template_directory_uri() . '/assets/css/animate.css');
    wp_enqueue_style('css-plugins', get_template_directory_uri() . '/assets/css/css-plugin-collections.css');
    wp_enqueue_style('menuzord', get_template_directory_uri() . '/assets/css/menuzord-skins/menuzord-rounded-boxed.css');
    wp_enqueue_style('style-main', get_template_directory_uri() . '/assets/css/style-main.css');
    wp_enqueue_style('preloader', get_template_directory_uri() . '/assets/css/preloader.css');
    wp_enqueue_style('custom-margin', get_template_directory_uri() . '/assets/css/custom-bootstrap-margin-padding.css');
    wp_enqueue_style('responsive', get_template_directory_uri() . '/assets/css/responsive.css');
    wp_enqueue_style('theme-color', get_template_directory_uri() . '/assets/css/colors/theme-skin-orange.css');
    wp_enqueue_style('font-awesome', 'https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css');

    // Revolution Slider
    wp_enqueue_style('rev-settings', get_template_directory_uri() . '/assets/js/revolution-slider/css/settings.css');
    wp_enqueue_style('rev-layers', get_template_directory_uri() . '/assets/js/revolution-slider/css/layers.css');
    wp_enqueue_style('rev-navigation', get_template_directory_uri() . '/assets/js/revolution-slider/css/navigation.css');

    // Enqueue scripts
    wp_enqueue_script('jquery');
    wp_enqueue_script('jquery-ui', get_template_directory_uri() . '/assets/js/jquery-ui.min.js', array('jquery'), null, true);
    wp_enqueue_script('bootstrap-js', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'), null, true);
    wp_enqueue_script('jquery-plugins', get_template_directory_uri() . '/assets/js/jquery-plugin-collection.js', array('jquery'), null, true);

    // Revolution Slider scripts
    wp_enqueue_script('rev-tools', get_template_directory_uri() . '/assets/js/revolution-slider/js/jquery.themepunch.tools.min.js', array('jquery'), null, true);
    wp_enqueue_script('rev-revolution', get_template_directory_uri() . '/assets/js/revolution-slider/js/jquery.themepunch.revolution.min.js', array('jquery'), null, true);

    wp_enqueue_script('custom-js', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'national_crs_scripts');

// Add theme support
function national_crs_setup() {
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'national-crs'),
    ));
}
add_action('after_setup_theme', 'national_crs_setup');

// Custom post types
function create_custom_post_types() {
    // News post type
    register_post_type('news', array(
        'labels' => array(
            'name' => 'News',
            'singular_name' => 'News Item',
        ),
        'public' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-media-text',
    ));

    // Patient post type
    register_post_type('patient', array(
        'labels' => array(
            'name' => 'Patients',
            'singular_name' => 'Patient',
        ),
        'public' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-groups',
    ));

    // Project post type
    register_post_type('project', array(
        'labels' => array(
            'name' => 'Projects',
            'singular_name' => 'Project',
        ),
        'public' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-portfolio',
    ));
}
add_action('init', 'create_custom_post_types');
?>