<?php

// laat de style.css op
function barca_forum_scripts() {
    wp_enqueue_style( 'barca-main-style', get_stylesheet_uri(), array(), '1.3.0' );
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css' );
}
add_action( 'wp_enqueue_scripts', 'barca_forum_scripts' );
// laat navigatie op
function register_barca_menus() {
    register_nav_menus( array( 'primary-menu' => 'Primary Menu' ) );
}
add_action( 'init', 'register_barca_menus' );


function barca_disable_bbp_completely() {
    // kijkt of we logged in zijn en geen conflicten zijn met bbpress en uiltimate member
    if ( function_exists( 'is_um_page' ) && is_um_page() ) {
        
        remove_filter( 'template_include', 'bbp_template_include', 10 );
        
        add_filter( 'bbp_is_bcc', '__return_false' );
        add_filter( 'bbp_is_forum_archive', '__return_false' );
        
        remove_all_filters( 'the_content', 10 );
        add_filter( 'the_content', 'the_content' ); 
    }
}
add_action( 'wp', 'barca_disable_bbp_completely', 1 );

// kijkt of juiste url is 
add_filter( 'login_url', function($url) {
    return (function_exists('um_get_core_page_url')) ? um_get_core_page_url('login') : home_url('/login/');
}, 999 );

add_filter( 'register_url', function($url) {
    return (function_exists('um_get_core_page_url')) ? um_get_core_page_url('register') : home_url('/register/');
}, 999 );

add_theme_support( 'bbpress' );