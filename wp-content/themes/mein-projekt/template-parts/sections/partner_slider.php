<?php
/**
 * Component: Partner Slider
 * Description: Horizontal logo carousel with manual Alt-Tag override and Medialibrary fallback.
 *
 * @version 1.1
 */

$partner_repeater = 'partner_items';
?>

<section class="partner-slider-section overflow-hidden">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="swiper partner-slider-swiper">
                    <div class="swiper-wrapper">

                        <?php if ( have_rows( $partner_repeater ) ) : ?>
                            <?php while ( have_rows( $partner_repeater ) ) : the_row();

                                $partner_logo = get_sub_field('partner_logo');
                                $custom_alt  = get_sub_field('partner_alt_tag');

                                if ( !empty($partner_logo) ) :
                                    // Data Extraction (Handle Array or URL)
                                    if ( is_array($partner_logo) ) {
                                        $img_url = $partner_logo['url'];
                                        $medialib_alt = $partner_logo['alt'];
                                    } else {
                                        $img_url = $partner_logo;
                                        $medialib_alt = '';
                                    }

                                    // Accessibility Logic: Manual Override > Medialibrary Alt > Empty
                                    $final_alt = !empty($custom_alt) ? $custom_alt : $medialib_alt;
                                    ?>

                                    <div class="swiper-slide d-flex align-items-center">
                                        <div class="partner-slide-item">
                                            <img src="<?php echo esc_url($img_url); ?>"
                                                 alt="<?php echo esc_attr($final_alt); ?>"
                                                 class="img-fluid"
                                                 loading="lazy">
                                        </div>
                                    </div>

                                <?php endif;
                            endwhile; ?>
                        <?php else : ?>
                            <div class="swiper-slide">
                                <div class="bg-light p-5 rounded text-muted text-center">
                                    No partners configured.
                                </div>
                            </div>
                        <?php endif; ?>

                    </div> <!-- .swiper-wrapper -->

                    <div class="swiper-pagination"></div>
                </div> <!-- .swiper -->
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container -->
</section>