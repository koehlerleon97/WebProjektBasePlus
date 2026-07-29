<?php
/**
 * Komponente: Hero Section
 * Beschreibung: Dynamische Hero-Sektion für die Startseite/Stages.
 * Logik: Wird via SCF (Secure Custom Fields) gesteuert.
 *
 * @version 1.1
 */

// --- Daten-Extraktion aus SCF Fields ---

// Text-Inhalte
$hero_title        = get_sub_field('hero_title');
$hero_scroll_info  = get_sub_field('hero_scroll_info');

// Media & Assets
$hero_image        = get_sub_field('hero_image');

// Call-to-Action (CTA)
$hero_button_text  = get_sub_field('hero_button_text');
$hero_button_url   = get_sub_field('hero_button_url');

/**
 * Hinweis zur Struktur:
 * Die 'hero_bullets' sind ein verschachtelter Repeater und werden
 * innerhalb des HTML-Loops direkt verarbeitet.
 */
?>

<section class="hero-section position-relative overflow-hidden d-flex align-items-center">

    <!-- Hintergrund-Element: Dekorativer Pfad (Z-Index 0 für Layering) -->
    <div class="hero-background-path z-0"></div>

    <div class="container position-relative z-1">
        <div class="row align-items-center g-md-5">

            <!--
                Content-Spalte (Text & Listen)
                Responsive Logik:
                - Mobile: Zweite Spalte (Order-2), um das Bild oben anzuzeigen.
                - Desktop: Erste Spalte (Order-md-1) für Standard-Layout.
            -->
            <div class="col-12 col-md-6 order-2 order-md-1 text-start hero-text-column">

                <?php if ( $hero_title ) : ?>
                    <h1 class="hero-title fw-bold">
                        <?php echo nl2br(esc_html($hero_title)); ?>
                    </h1>
                <?php endif; ?>

                <?php if ( have_rows('hero_bullets') ) : ?>
                    <ul class="hero-bullets list-unstyled w-auto">
                        <?php while ( have_rows('hero_bullets') ) : the_row();
                            $bullet_text = get_sub_field('bullet_text');
                            if ( $bullet_text ) : ?>
                                <li class="d-flex align-items-start">
                                    <span class="bullet-icon me-3">✓</span>
                                    <span class="bullet-text"><?php echo esc_html($bullet_text); ?></span>
                                </li>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    </ul>
                <?php endif; ?>

                <?php if ( $hero_button_url && $hero_button_text ) : ?>
                    <div class="hero-btn-container text-start">
                        <a href="<?php echo esc_url($hero_button_url); ?>" class="btn-brand btn-lg fw-semibold shadow-sm">
                            <?php echo esc_html($hero_button_text); ?>
                        </a>
                    </div>
                <?php endif; ?>

                <!-- Desktop Scroll-Indikator -->
                <?php if ( $hero_scroll_info ) : ?>
                    <div class="scroll-info d-none d-md-flex align-items-center">
                        <div class="scroll-circle d-flex align-items-center justify-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-chevron-double-down" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M1.646 6.646a.5.5 0 0 1 .708 0L8 12.293l5.646-5.647a.5.5 0 0 1 .708 .708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                                <path fill-rule="evenodd" d="M1.646 2.646a.5.5 0 0 1 .708 0L8 8.293l5.646-5.647a.5.5 0 0 1 .708 .708l-6 6a.5.5 0 0 1 0-.708z"/>
                            </svg>
                        </div>
                        <span class="scroll-text"><?php echo esc_html($hero_scroll_info); ?></span>
                    </div>
                <?php endif; ?>

            </div>

            <!--
                Media-Spalte (Hero-Bild)
                Responsive Logik:
                - Mobile: Erste Spalte (Order-1), um visuelle Priorität zu haben.
                - Desktop: Zweite Spalte (Order-md-2).
            -->
            <div class="col-12 col-md-6 order-1 order-md-2 text-start text-md-end">
                <?php if ( $hero_image ) : ?>
                    <img src="<?php echo esc_url($hero_image); ?>" alt="<?php echo esc_attr($hero_title); ?>" class="hero-design-img">
                <?php else : ?>
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded-3 ratio ratio-4x3" style="max-width: 500px;">
                        <span>Kein Bild ausgewählt</span>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ( $hero_scroll_info ) : ?>
                <!-- Mobile Scroll-Indikator: Zentriert unter dem Bild für bessere User Experience -->
                <div class="col-12 d-flex d-md-none justify-content-center p-0 order-3">
                    <div class="scroll-info d-flex flex-column align-items-center text-center w-100">
                        <div class="scroll-circle d-flex align-items-center justify-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-double-down" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M1.646 6.646a.5.5 0 0 1 .708 0L8 12.293l5.646-5.647a.5.5 0 0 1 .708 .708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                                <path fill-rule="evenodd" d="M1.646 2.646a.5.5 0 0 1 .708 0L8 8.293l5.646-5.647a.5.5 0 0 1 .708 .708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                            </svg>
                        </div>
                        <span class="scroll-text"><?php echo esc_html($hero_scroll_info); ?></span>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>