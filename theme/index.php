<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body class="bg-light"> <!-- Nutzt das Bootstrap bg-light (dein F4F4F1) -->

    <!-- Der Haupt-Wrapper für die gesamte Website -->
    <div class="container-max">

        <!-- Header Bereich -->
        <header class="py-3 border-bottom mb-4">
            <?php get_template_part('template-parts/header'); ?>
        </header>

        <main>
            <!-- Sektion 1: Hero / Intro -->
            <section class="section-padding text-center">
                <div class="py-5 bg-white shadow-sm rounded-3">
                    <h1 class="display-4 fw-bold text-primary">
                        WebProjectBasePlus
                    </h1>
                    <p class="lead text-secondary">
                        Professionelles Design-System mit Bootstrap & SCSS.
                    </p>
                </div>
            </section>

            <!-- Sektion 2: Content Bereich -->
            <section class="section-padding">
                <div class="row g-4">
                    <!-- Beispiel Card 1 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Brand Identity</h5>
                                <p class="card-text text-muted">
                                    Die Farben wurden direkt in das Bootstrap-Kernsystem integriert.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Beispiel Card 2 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Responsive Design</h5>
                                <p class="card-text text-muted">
                                    Optimiert für 1920px, aber voll responsiv für mobile Endgeräte.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Beispiel Card 3 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Clean Code</h5>
                                <p class="card-text text-muted">
                                    Kein unnötiger Schnickschnack – sauber strukturiert für Production.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer Bereich -->
        <footer class="py-4 mt-5 border-top text-center text-muted">
            <small>&copy; <?php echo date("Y"); ?> WebProjectBasePlus. All rights reserved.</small>
        </footer>

    </div> <!-- Ende container-max -->

    <?php wp_footer(); ?>
</body>
</html>