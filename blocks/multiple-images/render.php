<?php
$block   = get_block_start('multiple-images');
echo $block['html'];
$number  = $block['number'];
$h_tag  =  $block['h-tag'];
$h_style  =  $block['h-style'] ?? 'h2';
$button_style =  'btn '.$block['button-style'];
$color_white = get_field('white_text') ? ' text-white' : null;

// Block fields
$row_style   = get_field('row_style');
$row_sticky = $row_style === 'Sticky Heading';
$row_stacked = $row_style === 'Stacked Items';
$row_stacked_right = $row_style === 'Stacked Items (Right)';
$heading   = get_field('heading');
$subheading   = get_field('subheading');
$text      = get_field('text');
$image_with_link   = get_field('image_with_link');

$column_width = $row_stacked_right ? 'lg:grid-cols-2' : 'lg:grid-cols-[4fr_8fr]';
$column_order_1 = $row_stacked_right ? 'order-2' : 'order-1';
$column_order_2 = $row_stacked_right ? 'order-1' : 'order-2 flex flex-col justify-between';

if ($row_stacked || $row_stacked_right): ?>
<div class="text-with-content container mx-auto<?php echo $color_white; ?>">
    <?php if ($heading): ?>
    <<?= $h_tag; ?> class="h2style mb-0">
        <?= $heading; ?>
    </<?= $h_tag; ?>>
    <?php endif; 
        echo $subheading ? '<h3 class="text-accent">'.$subheading.'</h3>' : null;
        if ($text): ?>
    <div class="mt-4"><?= $text; ?></div>
    <?php endif; ?>
    <hr class="bg-black my-8 h-[2px]">

    <?php if(!empty($image_with_link)): ?>
    <div class="multi-image">
        <?php 
            $count = 1;
            $total = is_array($image_with_link) ? count($image_with_link) : 0;
            foreach($image_with_link as $item) {
                    $image = $item['image'] ?? null;
                    $image_style = $item['image_style'] === true ? 'object-contain aspect-video bg-white px-10' : 'object-cover aspect-video';
                    $title = $item['title'] ?? null;
                    $text = $item['text'] ?? null;
                    $link = $item['link'] ?? null; ?>
        <div class="grid gap-10 lg:gap-15 grid-cols-1 <?php echo $column_width; ?>" data-aos="fade-left"
            data-aos-delay="200">
            <div class="<?php echo $column_order_1; ?>">
                <?php echo $image ? '<div class="image">'.get_custom_image($image, $image_style).'</div>' : null; ?>
            </div>
            <div class="<?php echo $column_order_2; ?>">
                <div>
                    <?php
                  echo $title ? '<h3>'.$title.'</h3>' : null;
                  echo $text ? '<div class="text mt-5">'.$text.'</div>' : null; ?>
                </div>

                <?php echo $link ? '<div class="mt-10">'.get_button($link, $button_style).'</div>' : null; ?>
            </div>
        </div>
        <?php echo $count != $total ? '<hr class="bg-black my-12 h-[2px]">' : null; ?>
        <?php $count++; } ?>
    </div>
    <?php endif;?>

</div>
<?php else: ?>
<div class="text-with-content container mx-auto<?php echo $color_white; ?>">
    <hr class="bg-black my-8 h-[2px]">
    <div class="grid gap-10 lg:gap-30 grid-cols-1 lg:grid-cols-2 mt-15">
        <div class="relative" data-aos="fade-up" data-aos-delay="200">
            <div class="sticky top-[140px]">
                <?php if ($heading): ?>
                <<?= $h_tag; ?> class="h2style mb-0">
                    <?= $heading; ?>
                </<?= $h_tag; ?>>
                <?php endif; 
                
                echo $subheading ? '<h3 class="text-accent">'.$subheading.'</h3>' : null;

                if ($text): ?>
                <div class="mt-4"><?= $text; ?></div>
                <?php endif; ?>
            </div>
        </div>
        <?php if(!empty($image_with_link)): ?>
        <div class="multi-image">
            <?php 
            $count = 1;
            foreach($image_with_link as $item) {
                    $image = $item['image'] ?? null;
                    $title = $item['title'] ?? null;
                    $text = $item['text'] ?? null;
                    $link = $item['link'] ?? null;
                    if(!$text):
                    ?>
            <div class="pb-20" data-aos="fade-left" data-aos-delay="<?php echo $count; ?>00">
                <?php 
                        echo $image ? '<div class="image pb-5">'.get_custom_image($image).'</div>' : null;
                        echo '<div class="lg:flex justify-between items-center">';
                        echo $title ? '<h3 class="mb-5 lg:mb-0">'.$title.'</h3>' : null;
                        echo $link ? get_button($link, $button_style) : null;
                        echo '</div>'; ?>
            </div>
            <?php else: ?>
            <div class="pb-20" data-aos="fade-left" data-aos-delay="<?php echo $count; ?>00">
                <?php 
                        echo $image ? '<div class="image pb-5">'.get_custom_image($image).'</div>' : null;
                        echo $title ? '<h3>'.$title.'</h3>' : null;
                        echo $text ? '<div class="text">'.$text.'</div>' : null;
                        echo $link ? get_button($link, $button_style) : null; ?>
            </div>
            <?php 
            endif;   
                $count++; } ?>
        </div>
        <?php endif;?>
    </div>
</div>
<?php 
endif;

echo get_block_end();