<?php
$block   = get_block_start('text-with-content');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$h_style  =  $block['h-style'] ?? 'h2';
$button_style =  'btn '.$block['button-style'];
$white_text = get_field('white_text') ? 'text-white' : null;

// Block fields
$row_style   = get_field('row_style');
$row_two = $row_style === 'Two Column';
$row_one = $row_style === 'One Column';

$contact_details   = get_field('contact_details');
$row_res = $contact_details === 'Research Laboratories';
$row_man = $contact_details === 'Manufacture Facility';
$address = get_field('address', 'option');
$address_secondary = get_field('address_secondary', 'option');

$heading   = get_field('tc_heading');
$subheading   = get_field('subheading');
$text      = get_field('tc_text');
$image   = get_field('tc_image');
$button    = get_field('tc_button');
$video_link    = get_field('youtube_video');
$image_position    = get_field('tc_image_position');
$image_display    = get_field('image_display') ? 'picture-object-contain' : 'object-cover';
$right = $image_position === 'Right' || $image_position === 'right';
$textOrder  = $right ? 'order-1' : 'order-1 xl:order-2';
$imageOrder = $right ? 'order-2' : 'order-2 xl:order-1';

$extend_image = get_field('extend_image');

$image_bg_pos = '';
$text_padding = $extend_image ? 'py-10 xl:py-50' : 'py-5';
if ($extend_image) {
    $image_bg_pos = $right ? 'xl:absolute top-0 left-0 w-full h-full' : 'xl:absolute top-0 right-0 w-full h-full';
}

$bleed = '';
if ($extend_image) {
  $bleed = $right
    // image in RIGHT column: align left edge to column start, extend right
    ? ' xl:w-[50vw] xl:max-w-none xl:justify-self-start'
    // image in LEFT column: align right edge to column end, extend left
    : ' xl:w-[50vw] xl:max-w-none xl:justify-self-end';
}

if ($row_one && $text): ?>
<div class="text-with-content container mx-auto">
    <!-- overflow-visible so bleed isn't clipped -->
    <div class="grid gap-10 grid-cols-1 mx-auto lg:max-w-85/100">
        <div class="self-center" data-aos="fade-up" data-aos-delay="200">
            <div class="flex flex-col lg:flex-row justify-between lg:items-center">
                <div>
                    <?php if ($heading): ?>
                    <<?= $h_tag; ?> class="<?= $h_style; ?>style mb-5"><?= $heading; ?></<?= $h_tag; ?>>
                    <?php endif; ?>
                    <?= $subheading ? '<h3 class="text-accent">'.$subheading.'</h3>' : null; ?>
                </div>
                <?= $button ? '<div class="mb-5 lg:mb-0">'.get_button($button, $button_style).'</div>' : null; ?>
            </div>
            <hr class="bg-white h-[2px]">
        </div>

        <?php if ($image): ?>
        <div class="full-image image relative<?= $bleed ?>" data-aos="<?= $right ? 'fade-left' : 'fade-right' ?>"
            data-aos-delay="200">
            <?= $video_link ? '<a class="play-btn js-video-lightbox" href="'.esc_url($video_link).'" data-type="video" aria-label="Play video"></a>' : '' ?>
            <?= get_custom_image($image, $image_display.' '.$image_bg_pos) ?>
        </div>
        <?php endif; ?>

        <div class="grid gap-10 grid-cols-1 lg:grid-cols-[8fr_4fr] self-center" data-aos="fade-up" data-aos-delay="200">
            <?= $text ? '<div class="text">'.$text.'</div>' : null; ?>
            <?php if($row_res || $row_man): ?>
            <div class="address-container">
                <?php 
                echo $row_res ? '<div class="address">'.get_address($address, true).'</div>' : null;
                echo $row_man ? '<div class="address">'.get_address($address_secondary, true).'</div>' : null; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php elseif($text): ?>
<div class="overflow-hidden">
    <div class="text-with-content container mx-auto">
        <!-- overflow-visible so bleed isn't clipped -->
        <div class="grid gap-14 grid-cols-1 <?= !$image ? 'xl:grid-cols-1 xl:w-6/12' : 'xl:grid-cols-2' ?>">
            <div class="<?= $textOrder ?> <?= $text_padding ?>" data-aos="fade-up" data-aos-delay="200">
                <?php if ($heading): ?>
                <<?= $h_tag; ?> class="<?= $h_style; ?>style mb-0"><?= $heading; ?></<?= $h_tag; ?>>
                <?php endif; ?>
                <?= $subheading ? '<h3 class="'.(!$white_text ? 'text-accent' : '').'">'.$subheading.'</h3>' : null; ?>
                <?= $text ? '<div class="mt-4">'.$text.'</div>' : null; ?>
                <?= $button ? '<div class="mt-6">'.get_button($button, $button_style).'</div>' : null; ?>
            </div>

            <?php if ($image): ?>
            <div class="<?= $imageOrder ?> image relative<?= $bleed ?>"
                data-aos="<?= $right ? 'fade-left' : 'fade-right' ?>" data-aos-delay="200">
                <?= $video_link ? '<a class="play-btn js-video-lightbox" href="'.esc_url($video_link).'" data-type="video" aria-label="Play video"></a>' : '' ?>
                <?= get_custom_image($image, $image_display.' '.$image_bg_pos) ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif;

echo get_block_end();