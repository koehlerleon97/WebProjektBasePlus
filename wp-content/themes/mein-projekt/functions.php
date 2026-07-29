<?php

/**
 * 1. CONFIGURATION / CONSTANTS
 * Wir bestimmen einmalig ganz oben, in welchem Modus wir arbeiten.
 */
// Wir nutzen die Umgebungsvariable aus Docker.
// Falls sie nicht existiert, ist is_dev standardmäßig false.
define( 'FT_IS_DEV', getenv('WORDPRESS_DEBUG') === 'true' );

/**
 * 2. ASSETS ENQUEUE
 * Steuert die Verbindung zwischen WordPress und Vite.
 */
function ft_enqueue_theme_assets() {

    if ( FT_IS_DEV ) {
        // --- DEVELOPMENT MODE (Vite Server) ---

        // Vite Client für Hot Module Replacement (HMR)
        wp_enqueue_script('ft-vite-client', 'http://localhost:5173/@vite/client', array(), null, true);

        // Haupt-JS Datei vom Vite-Server
        wp_enqueue_script(
            'ft-theme-js-dev',
            'http://localhost:5173/src/js/main.js',
            array(),
            null,
            true
        );

    } else {
        // --- PRODUCTION MODE (Build-Dateien) ---

        // CSS aus dem Dist-Ordner (mit Cache-Busting via filemtime)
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

        // JS aus dem Dist-Ordner (mit Cache-Busting via filemtime)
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

/**
 * 3. VITE MODULE SUPPORT
 * Fügt das Attribut type="module" zu den Vite-Scripts hinzu.
 */
add_filter('script_loader_tag', 'ft_add_type_module_to_vite_scripts', 10, 3);

function ft_add_type_module_to_vite_scripts($tag, $handle, $src) {
    // Wir prüfen nur unsere eigenen Handles
    $vite_handles = array('ft-theme-js-dev', 'ft-vite-client');

    if ( in_array($handle, $vite_handles) ) {
        $tag = '<script type="module" src="' . esc_url($src) . '"></script>';
    }

    return $tag;
}
