<?php
$footer_logo = get_field('footer_logo', 'option');
$opening_hours = get_field('opening_hours', 'option');
$address_secondary = get_field('address_secondary', 'option');

$phone = get_field('phone', 'option');
$facsimile = get_field('facsimile', 'option');
$phone_alt = get_field('phone_alt', 'option');
$email = get_field('email', 'option');
$abn = get_field('abn', 'option');
$phone_clean = preg_replace('/\s+/', '', $phone);

$footer_logos_left = get_field('footer_logos_left', 'option');
$accreditations = get_field('accreditations', 'option');
$footer_text = get_field('footer_text', 'option');

$credit = get_field('credit', 'option');
$footer_logo = get_field('footer_logo', 'option');
$button_text_header = get_field('button_text_header', 'option');

$modals = get_field('modals', 'option');
?>

</main>

</div>
</div>

<footer>
    <div class="footer-top bg-brand py-4">
        <div
            class="container py-5 grid gap-6 grid-cols-1 xl:[grid-template-columns:repeat(auto-fit,minmax(300px,1fr))]">
            <?php 
            $total = is_array($footer_logos_left) ? count($footer_logos_left) : 0;
            if(!empty($footer_logos_left)) { ?>
            <div class="footer-col order-4 lg:order-1 footer-logos-left lg:p-4">
                <div class="flex flex-col lg:flex-row lg:items-center">
                    <?php 
                    $count = 1;
                    foreach($footer_logos_left as $logo) {
                        $show_border = $total != $count;
                        echo $logo ? '<div class="my-4 '.($show_border ? 'lg:border-r-2 border-secondary lg:pr-5' : 'lg:ps-5').'">'.get_custom_image($logo).'</div>' : null;
                    $count++; } ?>
                </div>
                <?php echo $credit ? '<p class="small text-white">'.$credit.'</p>' : null; 
                if(is_array($accreditations)): ?>
                <div class="mt-15">
                    <h4 class="h3style text-white">Accreditations</h4>
                    <div class="flex items-center mb-10">
                        <?php
                    foreach($accreditations as $image) {
                        echo $image ? '<div class="my-3 mr-4">'.get_custom_image($image).'</div>' : null;
                    } ?>
                    </div>
                </div>
                <?php endif;
                echo $phone ? '<a href="tel:'.$phone_clean.'" class="flex justify-center lg:justify-start items-center !no-underline font-black text-[26px] xl:text-[46px] text-white"><img width="52" height="52"  src="'.esc_url( get_theme_file_uri('src/assets/images/phone-icon-circle.svg') ).'"><span class="ms-5">'.$phone.'</span></a>' : null; ?>
            </div>
            <?php
            } ?>
            <div class="footer-col order-3 lg:order-4 contact-details lg:p-4">
                <?php 
                echo $footer_text ? '<div class="footer-text text-white mb-10">'.$footer_text.'</div>' : null;
                echo $button_text_header ? '<div class="mb-10"><a class="btn btn-accent large inline-block footer-button" href="tel:'.$phone_clean.'">'.$button_text_header.'</a></div>' : null;
                echo get_social_links() ? '<div class="social-media mb-5">'.get_social_links().'</div>' : null; ?>
            </div>
        </div>
    </div>
    <div class="footer-bottom-container bg-brand text-white">
        <div class="container">
            <div class="footer-credits flex-col lg:flex-row flex items-center justify-start">
                <?php
                if ( has_nav_menu('footer-bottom') ) {
                    wp_nav_menu([
                        'theme_location'  => 'footer-bottom',
                        'container'       => 'nav',
                        'container_class' => 'footer footer-bottom d-inline-block py-2 lg:py-0',
                        'items_wrap'      => '%3$s', // only output <li> items
                        'depth'           => 1,
                        'link_before'     => '', 
                        'link_after'      => ''
                    ]);
                }
                ?>
                <p>© <?php echo date("Y").' by ',get_bloginfo('name'); ?></p>
                <p>Website by <a href="https://wordpress-theme.com.au/" target="_blank">wordpress-theme</a></p>
            </div>
        </div>
    </div>

</footer>

<?php wp_footer(); ?>

<div class="back-to-top"></div>

<?php if ($modals): ?>
<script src="https://js-ap1.hsforms.net/forms/embed/442264175.js" defer></script>

<?php foreach ($modals as $modal):
    $form_id = $modal['form_id'] ?? null;
    $id = $form_id ? sanitize_title($form_id) : null;
    $content = $modal['content'] ?? null;
  ?>
<div id="<?= $id ?>" class="hidden !max-w-full !w-full">
    <div class="mx-auto bg-white p-8 rounded-2xl shadow-lg text-center !max-w-full !w-full">
        <?= $content ?>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>



</body>

</html>