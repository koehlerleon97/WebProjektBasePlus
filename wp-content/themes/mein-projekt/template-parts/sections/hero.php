<?php
/**
 * Component: Hero Section
 *
 * Dynamic hero section managed via SCF (Secure Custom Fields).
 *
 * @version 1.2
 */

// 1. Data Extraction
$hero_title        = get_sub_field('hero_title');
$hero_scroll_info  = get_sub_field('hero_scroll_info');
$hero_image        = get_sub_field('hero_image');
$hero_button_text  = get_sub_field('hero_button_text');
$hero_button_url   = get_sub_field('hero_button_url');
?>

<section class="hero-section position-relative overflow-hidden d-flex align-items-center">

    <!-- Decorative Background -->
    <div class="hero-background-path z-0"></div>

    <div class="container position-relative z-1">
        <div class="row align-items-center g-md-5">

            <!-- Content Column -->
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

                <!-- Desktop Scroll Indicator -->
                <?php if ( $hero_scroll_info ) : ?>
                    <div class="scroll-info d-none d-md-flex align-items-center">
                        <div class="scroll-icon-wrapper">
                            <?php
                                $icon_path_desktop = get_template_directory() . '/assets/images/icon_scroll-aYXYbB03.svg';
                                if ( file_exists( $icon_path_desktop ) ) {
                                    echo file_get_contents( $icon_path_desktop );
                                } else {
                                    echo '<svg width="22" height="22" viewBox="0 0 16 16" fill="currentColor"><path d="M1.646 6.646a.5.5 0 0 1 .708 0L8 12.293l5.646-5.647a.5.5 0 0 1 .708 .708l-6 6a.5.5 0 0 1 0-.708z"/></svg>';
                                }
                            ?>
                        </div>
                        <span class="scroll-text"><?php echo esc_html($hero_scroll_info); ?></span>
                    </div>
                <?php endif; ?>

            </div>

            <!-- Media Column (Hero Image) -->
            <div class="col-12 col-md-6 order-1 order-md-2 text-start text-md-end">
                <?php if ( $hero_image ) : ?>
                    <img src="<?php echo esc_url($hero_image); ?>" alt="<?php echo esc_attr($hero_title); ?>" class="hero-design-img">
                <?php else : ?>
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded-3 ratio ratio-4x3" style="max-width: 500px;">
                        <span>No image selected</span>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ( $hero_scroll_info ) : ?>
                <!-- Mobile Scroll Indicator -->
                <div class="col-12 d-flex d-md-none justify-content-center p-0 order-3">
                    <div class="scroll-info d-flex flex-column align-items-center text-center w-100">
                        <div class="scroll-icon-wrapper">
                            <?php
                                $icon_path_mobile = get_template_directory() . '/assets/images/icon_scroll-aYXYbB03.svg';
                                if ( file_exists( $icon_path_mobile ) ) {
                                    echo file_get_contents( $icon_path_mobile );
                                } else {
                                    echo '<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><path d="M1.646 6.646a.5.5 0 0 1 .708 0L8 12.293l5.646-5.647a.5.5 0 0 1 .708 .708l-6 6a.5.5 0 0 1 0-.708z"/></svg>';
                                }
                            ?>
                        </div>
                        <span class="scroll-text"><?php echo esc_html($hero_scroll_info); ?></span>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>