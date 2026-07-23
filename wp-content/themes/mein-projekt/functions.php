<?php
/**
 * Diese Funktion lädt unser CSS in das WordPress-System.
 */
function my_theme_scripts() {
    // Wir laden die kompilierten CSS-Datei aus deinem assets Ordner
    wp_enqueue_style(
        'my-theme-bootstrap',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        filemtime(get_template_directory() . '/assets/css/main.css') // Verhindert Caching-Probleme
    );
}

add_action('wp_enqueue_scripts', 'my_theme_scripts');