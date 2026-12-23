<?php

function halden_enqueue_assets()
{
    // Bootstrap CSS
    // wp_enqueue_style(
    //     'bootstrap',
    //     get_template_directory_uri() . '/assets/bootstrap/css/bootstrap.min.css'
    // );

    // Main Theme CSS
    wp_enqueue_style(
        'halden-style',
        get_stylesheet_uri(),
        array('bootstrap'),
        '1.0'
    );

    // Bootstrap JS
    // wp_enqueue_script(
    //     'bootstrap',
    //     get_template_directory_uri() . '/assets/bootstrap/js/bootstrap.bundle.min.js',
    //     array(),
    //     '5.3.3',
    //     true
    // );

    // Custom JS
    wp_enqueue_script(
        'halden-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0',
        true
    );
}

add_action('wp_enqueue_scripts', 'halden_enqueue_assets');

// Register Menu
function halden_register_menu() {

    register_nav_menus(array(
        'primary-menu' => __('Primary Menu', 'halden'),
    ));

}

add_action('after_setup_theme', 'halden_register_menu');
