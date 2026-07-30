<?php
/**
 * Template Name: Landing Page Builder
 *
 * Master template for landing pages.
 * Provides the core HTML structure (Wrapper & Body).
 *
 * @package Klinika
 * @version 1.1
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body class="bg-light">
    <div class="container-max px-0">

        <header>
            <?php get_template_part('template-parts/header'); ?>
        </header>

        <main>
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) : the_post();

                    // Flexible Content: Loop through sections
                    if ( have_rows('landing_page_sections') ) :
                        while ( have_rows('landing_page_sections') ) : the_row();
                            $layout_name = get_row_layout();
                            if ( $layout_name ) {
                                get_template_part('template-parts/sections/' . $layout_name);
                            }
                        endwhile;
                    else :
                        // Fallback if no sections are defined
                        echo '<div class="container text-center py-5"><p>No sections defined. Please add sections in the admin.</p></div>';
                    endif;

                endwhile;
            endif;
            ?>
        </main>

        <footer>
            <?php get_template_part('template-parts/footer'); ?>
        </footer>

    </div> <!-- .container-max -->

    <?php wp_footer(); ?>
</body>
</html>