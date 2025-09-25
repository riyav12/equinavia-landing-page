<?php
// Enqueue styles and scripts
function mylanding_enqueue_assets() {
    // Google Fonts (change family if needed)
    wp_enqueue_style('mylanding-google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap', array(), null);


 // Enqueue script to fix admin bar accessibility issue
    wp_enqueue_script( 'fix-admin-bar-js', get_template_directory_uri() . '/assets/js/fix-admin-bar.js', array(), '1.0', true );

    // Main stylesheet
    wp_enqueue_style('mylanding-style', get_stylesheet_uri(), array(), filemtime(get_template_directory() . '/style.css'));

    // Custom CSS file
    wp_enqueue_style('mylanding-custom', get_template_directory_uri() . '/assets/css/custom.css', array('mylanding-style'), filemtime(get_template_directory() . '/assets/css/custom.css'));

    // ---- BEGIN SLIDER CODE ----
    // Enqueue Swiper CSS from CDN
    wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0.5' );

    // Enqueue Swiper JS from CDN
    wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.0.5', true );

    // Enqueue custom script to start the slider
    wp_enqueue_script( 'custom-swiper-init', get_template_directory_uri() . '/assets/js/custom-swiper-init.js', array('swiper-js'), '1.0', true );
    // ---- END SLIDER CODE ----

    // JS (for mobile menu toggle)
    wp_enqueue_script('mylanding-js', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), filemtime(get_template_directory() . '/assets/js/custom.js'), true);
}
add_action('wp_enqueue_scripts', 'mylanding_enqueue_assets');

// Theme setup: custom logo and menu
function mylanding_setup() {
    add_theme_support('title-tag');

    add_theme_support('custom-logo', array(
        'height' => 60,
        'width'  => 200,
        'flex-height' => true,
        'flex-width' => true,
    ));

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'my-landing'),
    ));
}
add_action('after_setup_theme', 'mylanding_setup');

// Inside the mylanding_enqueue_assets() function
    // Enqueue Material Symbols for FAQ icon
    wp_enqueue_style( 'material-symbols', 'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200' );

    // Enqueue custom script for FAQ accordion
    wp_enqueue_script( 'faq-accordion', get_template_directory_uri() . '/assets/js/faq-accordion.js', array(), '1.0', true );

    // Google Fonts (change family if needed)
wp_enqueue_style('mylanding-google-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600;700&display=swap', array(), null);


function equinavia_enqueue_styles() {
    wp_enqueue_style(
        'theme-main-style',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        filemtime(get_template_directory() . '/assets/css/main.css')
    );
}
add_action('wp_enqueue_scripts', 'equinavia_enqueue_styles');


add_filter('acf/settings/save_json', function( $path ) {
    return get_stylesheet_directory() . '/assets/acf-json';
});

add_filter('acf/settings/load_json', function( $paths ) {
    $paths[] = get_stylesheet_directory() . '/assets/acf-json';
    return $paths;
});

if( function_exists('acf_add_options_page') ) {
    acf_add_options_page(array(
        'page_title'    => 'Theme General Settings',
        'menu_title'    => 'Theme Settings',
        'menu_slug'     => 'theme-general-settings',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));
}


if( function_exists('acf_add_options_page') ) {
    acf_add_options_page(array(
        'page_title' => 'Footer Settings',
        'menu_title' => 'Footer Settings',
        'menu_slug'  => 'footer-settings',
        'capability' => 'edit_posts',
        'redirect'   => false
    ));
}