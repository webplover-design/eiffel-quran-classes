<?php
function eiffel_quran_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'eiffel_quran_setup' );

function eiffel_quran_assets() {
    wp_enqueue_style( 'eiffel-quran-style', get_stylesheet_uri(), array(), '1.1.7' );
    wp_enqueue_script( 'eiffel-quran-script', get_theme_file_uri( 'assets/theme.js' ), array(), '1.1.5', true );
}
add_action( 'wp_enqueue_scripts', 'eiffel_quran_assets' );
