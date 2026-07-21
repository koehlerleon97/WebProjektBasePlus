<?php
function mein_projekt_assets() {
    // Hier war der Fehler! Es muss wp_enqueue_style heißen, nicht strength!
    wp_enqueue_style('mein-projekt-style', get_stylesheet_uri(), array(), '1.0');
}
add_action('wp_enqueue_scripts', 'mein_projekt_assets');