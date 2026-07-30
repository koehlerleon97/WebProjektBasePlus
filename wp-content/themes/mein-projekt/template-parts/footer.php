<?php
/**
 * Template Part: Footer
 *
 * Renders footer links and copyright from SCF options.
 *
 * @package Klinika
 * @version 1.1
 */

// Data Extraction (SCF Options)
$imprint_text        = get_field('impressum_link_text', 'options') ?: 'Imprint';
$imprint_url         = get_field('impressum_url', 'options') ?: '#';
$privacy_policy_text = get_field('datenschutz_link_text', 'options') ?: 'Contact';
$privacy_policy_url  = get_field('datenschutz_url', 'options') ?: '#';
?>

<footer class="site-footer">
    <div class="container-max d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 w-100">

        <span class="footer-copyright text-start d-block w-100">
            &copy; <?php echo date('Y'); ?> Baseplus DIGITAL MEDIA GmbH
        </span>

        <div class="footer-socials d-flex flex-row gap-4 justify-content-start justify-content-md-end w-100">
            <a href="<?php echo esc_url($imprint_url); ?>">
                <?php echo esc_html($imprint_text); ?>
            </a>
            <a href="<?php echo esc_url($privacy_policy_url); ?>">
                <?php echo esc_html($privacy_policy_text); ?>
            </a>
        </div>

    </div>
</footer>