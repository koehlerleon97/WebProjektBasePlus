<?php
/**
 * Template Name: Landing Page Builder
 *
 * Dies ist das Master-Template für deine Landing Pages.
 * Es stellt die korrekte HTML-Struktur (Wrapper & Body) wieder her.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?> <!-- Lädt dein Bootstrap & CSS -->
</head>

<body class="bg-light"> <!-- Nutzt das Bootstrap bg-template aus deiner index.php -->

    <!-- Der Haupt-Wrapper (Identisch mit deiner index.php) -->
    <div class="container-max px-0">

        <!-- Header Bereich (Exakt wie in deiner index.php) -->
        <header>
            <?php get_template_part('template-parts/header'); ?>
        </header>

    <main>
        <?php
        // Der WordPress Loop (Wichtig, damit WP die Seite erkennt)
        while ( have_posts() ) : the_post();

            // 1. Prüfung: Haben wir Flexiblen Inhalt angelegt?
            if( have_rows('landing_page_sections') ):

                // 2. Die Schleife durch alle Sektionen
                while( have_rows('landing_page_sections') ): the_row();

                    // KORREKTUR: Holt den Layout-Namen (z. B. 'hero') aus dem Flexiblen Inhalt
                    $layout_name = get_row_layout();

                    if($layout_name) {
                        // Lädt die Komponente aus template-parts/sections/ (sucht nach hero.php)
                        get_template_part('template-parts/sections/' . $layout_name);
                    }

                endwhile;

            else:
                // 3. Fallback, wenn keine Sektionen da sind
                echo '<div class="container text-center py-5"><p>Keine Sektionen definiert. Bitte im Admin Sektionen hinzufügen.</p></div>';
            endif;

        endwhile;
        ?>
    </main>

        <!-- Footer Bereich (Exakt wie in deiner index.php) -->
        <footer class="">
            <?php get_template_part('template-parts/footer'); ?>
        </footer>
        
    </div> <!-- Ende von container-max -->
    
    <?php wp_footer(); ?>
</body>
</html>