<?php
/**
 * Λειτουργίες και ορισμοί
 */

// Προσθέστε υποστήριξη θέματος
add_theme_support('post-thumbnails');
add_theme_support('title-tag');
add_theme_support('custom-logo');

// Καταχωρήστε μενού
register_nav_menus(array(
    'primary' => __('Primary Menu', 'psychologist'),
    'footer' => __('Footer Menu', 'psychologist'),
));

// Ενσωματώστε στυλ και σενάρια
function psychologist_scripts() {
    // Προσθέστε Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600&family=Raleway:wght@300;400;500;600&display=swap');
    wp_enqueue_style('psychologist-style', get_stylesheet_uri());
    wp_enqueue_script('psychologist-main', get_template_directory_uri() . '/js/main.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'psychologist_scripts');

// Προσαρμοσμένο μήκος απόσπασματος
function psychologist_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'psychologist_excerpt_length');

// Αφαιρέστε προεπιλεγμένα μεγέθη εικόνας
add_filter('intermediate_image_sizes_advanced', function() {
    return array();
});

// Καταχωρήστε περιοχές γραφημάτων
register_sidebar(array(
    'name'          => 'Footer Widget 1',
    'id'            => 'footer-1',
    'before_widget' => '<div id="%1$s" class="widget %2$s">',
    'after_widget'  => '</div>',
    'before_title'  => '<h3 class="widget-title">',
    'after_title'   => '</h3>',
));

register_sidebar(array(
    'name'          => 'Footer Widget 2',
    'id'            => 'footer-2',
    'before_widget' => '<div id="%1$s" class="widget %2$s">',
    'after_widget'  => '</div>',
    'before_title'  => '<h3 class="widget-title">',
    'after_title'   => '</h3>',
));

register_sidebar(array(
    'name'          => 'Footer Widget 3',
    'id'            => 'footer-3',
    'before_widget' => '<div id="%1$s" class="widget %2$s">',
    'after_widget'  => '</div>',
    'before_title'  => '<h3 class="widget-title">',
    'after_title'   => '</h3>',
));
