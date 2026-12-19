<?php
/**
 * JamSession theme functions.
 */

defined( 'ABSPATH' ) || exit;

function jamsession_enqueue_styles() {
    wp_enqueue_style(
        'jamsession-style',
        get_stylesheet_uri(),
        array( 'astra-theme-css' ),
        wp_get_theme()->get( 'Version' )
    );
}

add_action( 'wp_enqueue_scripts', 'jamsession_enqueue_styles', 20 );