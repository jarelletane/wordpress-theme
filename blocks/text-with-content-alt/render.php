<?php
$block   = get_block_start('text-with-content-alt');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$button_style =  'btn btn-on-white '.$block['button-style'];

// Block fields
$heading   = get_field('tc_heading');
$text      = get_field('tc_text');
$image   = get_field('tc_image');
$image_alt   = get_field('image_alt');
$button    = get_field('tc_button');
$image_position    = get_field('tc_image_position');
$image_display    = get_field('image_display') ? 'picture-object-contain' : 'object-cover rounded-2xl';
$right = $image_position === 'Right' || $image_position === 'right';
$textOrder  = $right ? 'order-1 xl:pe-10' : 'order-1 xl:order-2';
$imageOrder = $right ? 'order-2 xl:ps-10' : 'order-2 xl:order-1';

if ($text): ?>
<div class="text-with-content-alt pt-[87px]">
    <div class="container mx-auto">
        <?php
        if ($text || $button): ?>
        <div class="grid gap-0 grid-cols-1 <?= !$image ? 'xl:grid-cols-1 xl:w-1/2 xl:mx-auto' : 'xl:grid-cols-2' ?>">
            <div class="<?= $textOrder ?> self-center column-1 text-white py-15" data-aos="fade-up"
                data-aos-delay="200">
                <div class="<?= !$image ? 'text-center' : null ?> relative">
                    <?php if ($heading): ?>
                    <<?= $h_tag; ?> class="h2style mb-4 text-white w-border <?= !$image ? 'center' : null ?>">
                        <?= $heading; ?>
                    </<?= $h_tag; ?>>
                    <?php endif; ?>

                    <?php if ($text): ?>
                    <div><?= $text; ?></div>
                    <?php endif; ?>
                </div>

                <?php if ($button): ?>
                <div class="mt-6 relative">
                    <?= get_button($button, $button_style); ?>
                </div>
                <?php endif; ?>
            </div>
            <?php
            echo $image
            ? '<div class="' . $imageOrder . ' image relative column-2" data-aos="fade-left" data-aos-delay="200">'
                .($image_alt ? '<div class="image-alt absolute top-[-87px] left-0 z-9 w-[346px] h-[142px] object-contain">'.get_custom_image($image_alt).'</div>' : null)
                . get_custom_image($image, $image_display)
                . '</div>'
            : '';
            ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif;

echo get_block_end();