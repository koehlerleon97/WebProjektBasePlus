<?php
/**
 * Component: Picture Next to Text
 *
 * A two-column grid component.
 * Mobile: Image first (centered), then text.
 * Desktop: Image left, text right.
 *
 * @version 3.0
 */

// 1. Data Extraction from SCF Fields
$pic_heading     = get_sub_field('pic_heading');
$pic_description = get_sub_field('pic_description');
$pic_image       = get_sub_field('pic_image');
$pic_alt_tag     = get_sub_field('pic_alt_tag');
$pic_btn_text    = get_sub_field('pic_button_text');
$pic_btn_url     = get_sub_field('pic_button_url');

// 2. Image & Alt Tag Processing
$final_img_url = '';
$final_alt    = $pic_alt_tag;

if (!empty($pic_image)) {
    if (is_array($pic_image)) {
        $final_img_url = $pic_image['url'];
        // Fallback to Medialibrary Alt if custom alt is empty
        if (empty($final_alt)) {
            $final_alt = $pic_image['alt'];
        }
    } else {
        $final_img_url = $pic_image;
    }
}
?>

<section class="picture-next-to-text py-5">
    <div class="container">
        <div class="row align-items-start">

            <!--
                Column 1: Image
                Mobile: Order-1 (Top) | Desktop: Order-md-1 (Left)
            -->
            <div class="pic-text-left-column col-12 col-md-6 order-1 order-md-1">
                <?php if (!empty($final_img_url)) : ?>
                    <div class="pic-image-wrapper">
                        <img src="<?php echo esc_url($final_img_url); ?>"
                             alt="<?php echo esc_attr($final_alt); ?>"
                             class="img-fluid pic-img-custom"
                             loading="lazy">
                    </div>
                <?php else : ?>
                    <div class="bg-light ratio ratio-4x3 rounded d-flex align-items-center justify-content-center">
                        <span class="text-muted">Kein Bild geladen</span>
                    </div>
                <?php endif; ?>
            </div>

            <!--
                Column 2: Content
                Mobile: Order-2 (Bottom) | Desktop: Order-md-2 (Right)
            -->
            <div class="pic-text-right-column col-12 col-md-6 order-2 order-md-2 pic-content">
                <?php if ($pic_heading) : ?>
                    <h2 class="pic-heading"><?php echo esc_html($pic_heading); ?></h2>
                <?php endif; ?>

                <?php if ($pic_description) : ?>
                    <div class="pic-text">
                        <?php echo $pic_description; ?>
                    </div>
                <?php endif; ?>

                <?php if ($pic_btn_text && $pic_btn_url) : ?>
                    <div class="pic-cta">
                        <a href="<?php echo esc_url($pic_btn_url); ?>" class="btn-brand">
                            <?php echo esc_html($pic_btn_text); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

        </div> <!-- .row -->
    </div> <!-- .container -->
</section>