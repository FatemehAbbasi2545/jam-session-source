<?php
/**
 * JamSession Theme Functions.
 */

defined( 'ABSPATH' ) || exit;


/**
 * 01. Theme Setup
 */

function jamsession_setup() {

    register_nav_menus( array(
        'jamsession-primary' => 'JamSession Primary Menu',
    ) );
}

add_action(
    'after_setup_theme',
    'jamsession_setup'
);


/**
 * 02. Theme Styles
 */

function jamsession_enqueue_styles() {

    $theme_uri = get_stylesheet_directory_uri();
    $version   = wp_get_theme()->get( 'Version' );

    // Design System Tokens.

    wp_enqueue_style(
        'jamsession-tokens',
        $theme_uri . '/assets/css/tokens.css',
        array( 'astra-theme-css' ),
        $version
    );

    // Fonts.

    wp_enqueue_style(
        'jamsession-fonts',
        $theme_uri . '/assets/css/fonts.css',
        array( 'jamsession-tokens' ),
        $version
    );

    // Base Styles.

    wp_enqueue_style(
        'jamsession-base',
        $theme_uri . '/assets/css/base.css',
        array( 'jamsession-fonts' ),
        $version
    );

    // Typography.

    wp_enqueue_style(
        'jamsession-typography',
        $theme_uri . '/assets/css/typography.css',
        array( 'jamsession-base' ),
        $version
    );

    // Layout System.

    wp_enqueue_style(
        'jamsession-layout',
        $theme_uri . '/assets/css/layout.css',
        array( 'jamsession-typography' ),
        $version
    );

    // Shared UI Components.

    wp_enqueue_style(
        'jamsession-components',
        $theme_uri . '/assets/css/components.css',
        array( 'jamsession-layout' ),
        $version
    );

    // Masthead and Navigation.

    wp_enqueue_style(
        'jamsession-header',
        $theme_uri . '/assets/css/header.css',
        array( 'jamsession-components' ),
        $version
    );

    // Main Stylesheet Dependencies.

    $dependencies = array(
        'jamsession-header',
    );

    // Homepage Styles.

    if ( is_front_page() ) {

        wp_enqueue_style(
            'jamsession-homepage',
            $theme_uri . '/assets/css/homepage.css',
            array( 'jamsession-components' ),
            $version
        );

        $dependencies[] = 'jamsession-homepage';
    }

    // Main Theme Stylesheet.

    wp_enqueue_style(
        'jamsession-style',
        get_stylesheet_uri(),
        $dependencies,
        $version
    );
}

add_action(
    'wp_enqueue_scripts',
    'jamsession_enqueue_styles',
    20
);


/**
 * 03. Theme Scripts
 */

function jamsession_enqueue_scripts() {

    $theme_uri = get_stylesheet_directory_uri();
    $version   = wp_get_theme()->get( 'Version' );

    wp_enqueue_script(
        'jamsession-navigation',
        $theme_uri . '/assets/js/navigation.js',
        array(),
        $version,
        true
    );
}

add_action(
    'wp_enqueue_scripts',
    'jamsession_enqueue_scripts',
    20
);


/**
 * 04. Custom Masthead
 */

function jamsession_render_masthead() {

    get_template_part(
        'template-parts/header/masthead'
    );
}


/**
 * 05. Astra Header Integration
 */

function jamsession_replace_astra_header() {

    remove_all_actions( 'astra_header' );

    add_action(
        'astra_header',
        'jamsession_render_masthead',
        10
    );
}

add_action(
    'wp',
    'jamsession_replace_astra_header',
    100
);