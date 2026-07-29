<?php
/**
 * Component: Hero Section
 * Diese Datei wird dynamisch geladen, wenn section_type == 'hero'
 */

// Daten aus dem Sub-Feld des Repeaters holen
$title = get_sub_field('hero_title');
$subtitle = get_sub_field('hero_subtitle');
$button_text = get_sub_field('hero_button_text');
$button_url = get_sub_field('hero_button_url');
?>

<section class="section-padding bg-white">
    <div class="container py-5 text-center">
        <h1 class="display-4 fw-bold text-primary"><?php echo esc_html($title); ?></h1>
        <p class="lead text-secondary"><?php echo esc_html($subtitle); ?></p>
        <?php if($button_text): ?>
            <a href="<?php echo esc_url($button_url); ?>" class="btn btn-primary btn-lg">
                <?php echo esc_html($button_text); ?>
            </a>
        <?php endif; ?>
    </div>
</section>