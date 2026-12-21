<?php

// Includes
require_once 'inc/disable-comments.php';
require_once 'inc/disable-patterns.php';
require_once 'inc/wpsl-settings.php';



// Including some custom CSS for the WPSL map. I will add this to "Additional CSS" in the theme when I'm done
function willow_enqueue_map_styles() {
    $rel_path = '/assets/styles/map.css';
    $file     = get_stylesheet_directory() . $rel_path;

    wp_enqueue_style(
        'willow-map',
        get_stylesheet_directory_uri() . $rel_path,
        array(),
        file_exists( $file ) ? filemtime( $file ) : null
    );
}
add_action( 'wp_enqueue_scripts', 'willow_enqueue_map_styles' );