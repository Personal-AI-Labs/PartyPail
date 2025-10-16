<?php
// functions.php

function partypail_scripts() {
    // Enqueue the main stylesheet
    wp_enqueue_style(
        'partypail-style',
        get_template_directory_uri() . '/assets/css/main.css',
        [],
        '1.0'
    );
    // Enqueue the woocommerce stylesheet
    wp_enqueue_style(
        'partypail-woocommerce-style',
        get_template_directory_uri() . '/assets/css/woocommerce.css',
        [],
        '1.0'
    );

}
add_action( 'wp_enqueue_scripts', 'partypail_scripts' );

function partypail_add_woocommerce_support() {
    add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'partypail_add_woocommerce_support' );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

function partypail_register_menus() {
    register_nav_menus(
        array(
            'primary_menu' => __( 'Primary Menu', 'partypail' ),
        )
    );
}
add_action( 'init', 'partypail_register_menus' );