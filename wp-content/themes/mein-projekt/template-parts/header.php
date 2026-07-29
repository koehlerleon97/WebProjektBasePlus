<?php
/**
 * Template Part: Header (Klinika Design)
 * 
 * Steuert die responsive Umschaltung zwischen Desktop-Layout (ab ca. 825px) 
 * und der kompakten 390px Mobile-Ansicht via Bootstrap-Utilities.
 */

    // Custom Fields aus der globalen SCF-Optionenseite auslesen
    $phone_number  = get_field('header_phone_number', 'options');
    $email_address = get_field('header_email_address', 'options'); 
    $button_text   = get_field('header_button_text', 'options');
    $button_url    = get_field('header_button_url', 'options');

    // Lokale Fallbacks zur Absicherung des Layouts bei leerer Datenbank
    $phone_number  = $phone_number ?: '+49 00 000 000 0';
    $email_address = $email_address ?: 'info@klinika.de';
    $button_text   = $button_text  ?: 'Kontakt';
    $button_url    = $button_url   ?: '#';
?>
<header class="site-header">
    <div class="container-max d-flex justify-content-between align-items-center">

        <!-- LOGO -->
        <div class="header-logo">
            <a href="<?php echo esc_url(home_url()); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-BlAWoC89.svg" alt="Klinika Logo">
            </a>
        </div>

        <!-- DESKTOP ACTIONS (Ausgeblendet auf Mobilgeräten) -->
        <div class="header-actions d-none d-md-flex align-items-center">
            
            <!-- Regex bereinigt Leerzeichen aus dem SCF-String für ein natives Wählen am Smartphone -->
            <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone_number)); ?>" class="header-phone d-flex align-items-center me-4">
                <span class="me-2 d-flex align-items-center">
                    <svg xmlns="http://w3.org" fill="currentColor" class="bi bi-telephone" viewBox="0 0 16 16">
                        <path d="M3.654 1.328a.678.678 0 0 0-.58-.363H1.5A1.5 1.5 0 0 0 0 2.508c0 2.85 1.37 5.52 3.82 7.97 2.45 2.45 5.12 3.82 7.97 3.82a1.5 1.5 0 0 0 1.487-1.5V11.23a.678.678 0 0 0-.363-.58l-2.17-1.01a.678.678 0 0 0-.81.18l-.942 1.134c-1.696-.867-3.084-2.254-3.95-3.95l1.135-.942a.679.679 0 0 0 .18-.81L3.654 1.328z"/>
                    </svg>
                </span>
                <span><?php echo esc_html($phone_number); ?></span>
            </a>

            <a href="<?php echo esc_url($button_url); ?>" class="btn-brand">
                <?php echo esc_html($button_text); ?>
            </a>
        </div>

        <!-- MOBILE ACTIONS (Sichtbar auf kleinen Bildschirmen laut XD-Schnitt) -->
        <div class="header-mobile-actions d-flex d-md-none align-items-center">
            
            <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone_number)); ?>" class="mobile-icon-btn mobile-icon-btn--phone me-2" title="Anrufen">
                <svg xmlns="http://w3.org" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M3.654 1.328a.678.678 0 0 0-.58-.363H1.5A1.5 1.5 0 0 0 0 2.508c0 2.85 1.37 5.52 3.82 7.97 2.45 2.45 5.12 3.82 7.97 3.82a1.5 1.5 0 0 0 1.487-1.5V11.23a.678.678 0 0 0-.363-.58l-2.17-1.01a.678.678 0 0 0-.81.18l-.942 1.134c-1.696-.867-3.084-2.254-3.95-3.95l1.135-.942a.679.679 0 0 0 .18-.81L3.654 1.328z"/>
                </svg>
            </a>

            <a href="mailto:<?php echo esc_attr($email_address); ?>" class="mobile-icon-btn mobile-icon-btn--email" title="E-Mail schreiben">
                <svg xmlns="http://w3.org" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/>
                </svg>
            </a>

        </div>

    </div>
</header>
