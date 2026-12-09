<?php
/**
 * Physiora theme setup.
 * Note: the demo ships as a single-page app rendered by index.php
 * (front-page template). Its <title> is hardcoded in the template, so
 * title-tag support is intentionally NOT enabled (avoids a duplicate title).
 * The header nav in the template is the demo's own router nav.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_setup_theme', function () {
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 260, 'flex-height' => true, 'flex-width' => true ) );
    add_theme_support( 'responsive-embeds' );
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'physiora' ),
    ) );
} );

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'physiora-style', get_stylesheet_uri(), array(), '1.0.0' );
} );
