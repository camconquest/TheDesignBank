<?php

// jQuery
function update_jQuery()
{
    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js', array(), '3.7.1', true);
}
add_action('wp_enqueue_scripts', 'update_jQuery');

function exercise_theme_assets()
{
    // Bootstrap 5 CSS (full file path)
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        array(),
        '5.3.3'
    );

    // Custom styles - loaded after bootstrap as these take priority
    wp_enqueue_style(
        'exercise-style',
        get_stylesheet_uri(),
        array('bootstrap-css'),
        '1.0'
    );

    // Vite compiled CSS
    $compiled_css = get_template_directory() . '/styles/main.min.css';
    wp_enqueue_style(
        'exercise-main',
        get_template_directory_uri() . '/styles/main.min.css',
        array('bootstrap-css', 'exercise-style'),
        file_exists($compiled_css) ? filemtime($compiled_css) : '1.0'
    );

    // Bootstrap 5 JS Bundle (full file path)
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.3',
        true
    );
}
add_action('wp_enqueue_scripts', 'exercise_theme_assets');

// Registering nav menus
function register_theme_menus()
{
    register_nav_menus(array(
        'header_nav' => __('Header Navigation'),
        'footer_nav' => __('Footer Navigation')
    ));
}
add_action('init', 'register_theme_menus');
