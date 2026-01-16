<?php


// Enqueue styles and scripts
function ihaworker_enqueue_assets() {
    // Load style.css
    wp_enqueue_style(
        'style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );

wp_enqueue_style(
        'bootstrap',
        get_template_directory_uri() . '/assets/css/bootstrap.min.css',
        array(),
        filemtime(get_template_directory() . '/assets/css/bootstrap.min.css'),
        'all'
    );    

wp_enqueue_script('boostrap-js', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js',array('jquery'), time(), true);

}
add_action('wp_enqueue_scripts', 'ihaworker_enqueue_assets');

// Register navigation menu
function iha_register_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'ihaworker'),
    ));
}
add_action('after_setup_theme', 'ihaworker_register_menus');
