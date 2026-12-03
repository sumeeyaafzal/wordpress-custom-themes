<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
function bs_theme_setup() {
    load_theme_textdomain( 'booster-starter', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    register_nav_menus( array( 'primary' => __( 'Primary Menu', 'booster-starter' ) ) );
}
add_action( 'after_setup_theme', 'bs_theme_setup' );
function bs_enqueue_assets() {
    wp_enqueue_style( 'booster-starter', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'bs_enqueue_assets' );
function bs_elementor_locations( $manager ) { $manager->register_all_core_location(); }
add_action( 'elementor/theme/register_locations', 'bs_elementor_locations' );
function bs_location( $location ) {
    return function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( $location );
}
