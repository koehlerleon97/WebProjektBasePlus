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
        <header class="border-bottom">
            <?php get_template_part('template-parts/header'); ?>
        </header>

        <main>
            <?php
            // Der WordPress Loop (Wichtig, damit WP die Seite erkennt)
            while ( have_posts() ) : the_post();

                // 1. Prüfung: Haben wir SCF Sektionen angelegt?
                if( have_rows('landing_page_sections') ):

                    // 2. Die Schleife durch alle Sektionen
                    while( have_rows('landing_page_sections') ): the_row();

                        // HIER war der Fehler: Jetzt korrekt mit get_sub_field!
                        $section_type = get_sub_field('section_type');

                        if($section_type) {
                            // Lädt die Komponente aus template-parts/sections/ (z.B. hero.php)
                            get_template_part('template-parts/sections/' . $section_type);
                        }

                    endwhile;

                else:
                    // 3. Dein gewünschter Fallback, wenn keine Sektionen da sind
                    echo '<div class="container text-center py-5"><p>Keine Sektionen definiert. Bitte im Admin Sektionen hinzufügen.</p></div>';
                endif;

            endwhile;
            ?>
        </main>

        <!-- Footer Bereich (Exakt wie in deiner index.php) -->
        <?php wp_footer(); ?>
        <footer class="">
            <?php get_template_part('template-parts/footer'); ?>
        </footer>

    </div> <!-- Ende von container-max -->

</body>
</html>