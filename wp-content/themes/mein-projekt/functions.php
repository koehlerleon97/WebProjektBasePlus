<?php
/**
 * Theme Functions
 *
 * Core logic, asset enqueuing, and Vite integration.
 *
 * @package Klinika
 * @version 1.1
 */

/* --------------------------------------------------------------------------
 * 1. CONFIGURATION
 * -------------------------------------------------------------------------- */

define( 'FT_IS_DEV', getenv('WORDPRESS_DEBUG') === 'true' );

/* --------------------------------------------------------------------------
 * 2. ASSETS ENQUEUE
 * -------------------------------------------------------------------------- */

function ft_enqueue_theme_assets() {

    if ( FT_IS_DEV ) {
        // Development Mode: Vite Server (HMR)
        wp_enqueue_script('ft-vite-client', 'http://localhost:5173/@vite/client', array(), null, true);
        wp_enqueue_script('ft-theme-js-dev', 'http://localhost:5173/src/js/main.js', array(), null, true);

    } else {
        // Production Mode: Build Assets
        $style_file = '/dist/assets/style.css';
        $style_path = get_template_directory_uri() . $style_file;
        $style_abs_path = get_template_directory() . $style_file;

        if ( file_exists( $style_abs_path ) ) {
            wp_enqueue_style(
                'ft-theme-style-prod',
                $style_path,
                array(),
                filemtime( $style_abs_path )
            );
        }

        $js_file = '/dist/assets/main.js';
        $js_path = get_template_directory_uri() . $js_file;
        $js_abs_path = get_template_directory() . $js_file;

        if ( file_exists( $js_abs_path ) ) {
            wp_enqueue_script(
                'ft-theme-js-prod',
                $js_path,
                array(),
                filemtime( $js_abs_path ),
                true
            );
        }
    }
}
add_action('wp_enqueue_scripts', 'ft_enqueue_theme_assets');

/* --------------------------------------------------------------------------
 * 3. VITE MODULE SUPPORT
 * -------------------------------------------------------------------------- */

add_filter('script_loader_tag', 'ft_add_type_module_to_vite_scripts', 10, 3);

function ft_add_type_module_to_vite_scripts($tag, $handle, $src) {
    $vite_handles = array('ft-theme-js-dev', 'ft-vite-client');

    if ( in_array($handle, $vite_handles) ) {
        $tag = '<script type="module" src="' . esc_url($src) . '"></script>';
    }

    return $tag;
}