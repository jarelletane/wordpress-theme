<?php
$block   = get_block_start('logo-slider');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$button_style =  'btn '.$block['button-style'];

// Block fields
$heading   = get_field('heading');
$text   = get_field('text');
$button   = get_field('button');
$logos   = get_field('logos');

if ($heading || $text): ?>
<div class="logo-slider container mx-auto">
    <div class="mx-auto w-full xl:w-[45%] mb-20" data-aos="fade-right" data-aos-delay="200">
        <div class="grid gap-10 grid-cols-1 lg:grid-cols-[8fr_4fr] items-center">
            <div class="text-center lg:text-start">
                <?php if ($heading): ?>
                <<?= $h_tag; ?> class="h2style mb-0">
                    <?= $heading; ?>
                </<?= $h_tag; ?>>
                <?php endif;
            echo $text ? '<div class="text">'.$text.'</div>' : null; ?>
            </div>

            <?php echo $button ? '<div class="flex justify-center lg:justify-end">'.get_button($button, $button_style).'</div>' : null; ?>
        </div>
    </div>
    <?php if(!empty($logos)): ?>
    <div class="swiper logos-swiper mt-10">
        <div class="swiper-wrapper">
            <?php 
        foreach($logos as $logo) {
            ?>
            <div class="swiper-slide">
                <div><?php echo get_custom_image($logo); ?></div>
            </div>
            <?php } ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>
    <?php endif; ?>


</div>
<?php endif;

echo get_block_end();